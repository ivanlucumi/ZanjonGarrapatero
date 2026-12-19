<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Http\Controllers\Admin\UserController;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\LoginLockoutService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class LoginLockoutTest extends TestCase
{
    use RefreshDatabase;

    private const EXPECTED_LOCKOUT_MESSAGE = 'Por seguridad, el acceso de esta cuenta ha sido bloqueado temporalmente debido a varios intentos fallidos de inicio de sesión. Podrá intentar nuevamente en 5 minutos. Si considera que se trata de un error, comuníquese con el Superadministrador.';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.recaptcha.enabled' => false,
            'auth.login_max_attempts' => 5,
            'auth.login_lockout_minutes' => 5,
            'auth.login_ip_max_attempts' => 25,
            'auth.login_ip_decay_minutes' => 5,
        ]);

        RateLimiter::clear('login-ip:127.0.0.1');
        RateLimiter::clear('login-ip:203.0.113.10');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_first_four_failed_attempts_do_not_lock_account_and_successful_login_resets_counter(): void
    {
        $user = User::factory()->create([
            'email' => 'comunero1@zanjon.gov.co',
            'password' => bcrypt('ClaveValida123!'),
        ]);

        for ($attempt = 1; $attempt <= 4; $attempt++) {
            $response = $this->from('/login')->post('/login', [
                'email' => $user->email,
                'password' => 'ClaveIncorrecta',
            ]);

            $response->assertRedirect('/login');
            $response->assertSessionHasErrors('email');
            $this->assertGuest();

            $user->refresh();
            $this->assertSame($attempt, $user->failed_login_attempts);
            $this->assertFalse($user->isLocked());
            $this->assertNull($user->locked_until);
            $this->assertNotNull($user->last_failed_login_at);
        }

        // Valid login on 5th attempt succeeds and resets counter
        $loginResponse = $this->post('/login', [
            'email' => $user->email,
            'password' => 'ClaveValida123!',
        ]);

        $loginResponse->assertRedirect(route('admin.surveys.index'));
        $this->assertAuthenticatedAs($user);

        $user->refresh();
        $this->assertSame(0, $user->failed_login_attempts);
        $this->assertNull($user->locked_until);
    }

    public function test_fifth_consecutive_failure_locks_account_for_five_minutes_and_audits_without_passwords(): void
    {
        $now = Carbon::create(2026, 12, 16, 10, 0, 0);
        Carbon::setTestNow($now);

        $user = User::factory()->create([
            'email' => 'bloqueado@zanjon.gov.co',
            'password' => bcrypt('ClaveCorrecta#2026'),
        ]);

        for ($attempt = 1; $attempt <= 4; $attempt++) {
            $this->from('/login')->post('/login', [
                'email' => $user->email,
                'password' => 'SecretoErroneoNoLoguear',
            ])->assertRedirect('/login');
        }

        $fifthResponse = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'SecretoErroneoNoLoguear',
        ]);

        $fifthResponse->assertRedirect('/login');
        $fifthResponse->assertSessionHasErrors('email');
        $fifthResponse->assertSessionHas('error');
        $this->assertStringContainsString(self::EXPECTED_LOCKOUT_MESSAGE, (string) session('error'));
        $this->assertStringContainsString('Tiempo restante:', (string) session('error'));
        $this->assertGuest();

        $user->refresh();
        $this->assertSame(5, $user->failed_login_attempts);
        $this->assertTrue($user->isLocked());
        $this->assertTrue($user->locked_until->equalTo($now->copy()->addMinutes(5)));
        $this->assertSame(300, $user->lockoutRemainingSeconds());

        $this->assertSame(5, AuditLog::query()->where('action', 'intento_login_fallido')->count());
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'bloqueo_temporal_cuenta',
            'entity_type' => 'User',
            'entity_id' => $user->id,
        ]);

        // Ensure password is never leaked into audit logs
        $auditPayloads = AuditLog::query()->get()->map(
            fn (AuditLog $log): string => $log->description.' '.json_encode($log->properties)
        )->implode(' ');

        $this->assertStringNotContainsString('SecretoErroneoNoLoguear', $auditPayloads);
        $this->assertStringNotContainsString('ClaveCorrecta#2026', $auditPayloads);
    }

    public function test_correct_password_is_rejected_while_account_is_locked(): void
    {
        $now = Carbon::create(2026, 12, 16, 10, 0, 0);
        Carbon::setTestNow($now);

        $user = User::factory()->create([
            'email' => 'bloqueado2@zanjon.gov.co',
            'password' => bcrypt('ClaveValida999!'),
        ]);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->from('/login')->post('/login', [
                'email' => $user->email,
                'password' => 'ClaveMala',
            ]);
        }

        // Advance 2 minutes (still locked with 3 minutes remaining)
        Carbon::setTestNow($now->copy()->addMinutes(2));

        $webResponse = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'ClaveValida999!',
        ]);

        $webResponse->assertRedirect('/login');
        $webResponse->assertSessionHasErrors('email');
        $this->assertStringContainsString(self::EXPECTED_LOCKOUT_MESSAGE, (string) session('error'));
        $this->assertStringContainsString('3 min 0 s', (string) session('error'));
        $this->assertGuest();

        $jsonResponse = $this->postJson('/login', [
            'email' => $user->email,
            'password' => 'ClaveValida999!',
        ]);

        $jsonResponse->assertStatus(429);
        $this->assertGuest();
    }

    public function test_locking_one_account_does_not_lock_another_account(): void
    {
        $userA = User::factory()->create([
            'email' => 'usuario-a@zanjon.gov.co',
            'password' => bcrypt('ClaveUsuarioA!'),
        ]);

        $userB = User::factory()->create([
            'email' => 'usuario-b@zanjon.gov.co',
            'password' => bcrypt('ClaveUsuarioB!'),
        ]);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post('/login', [
                'email' => $userA->email,
                'password' => 'Incorrecta',
            ]);
        }

        $this->assertTrue($userA->fresh()->isLocked());
        $this->assertFalse($userB->fresh()->isLocked());

        $responseB = $this->post('/login', [
            'email' => $userB->email,
            'password' => 'ClaveUsuarioB!',
        ]);

        $responseB->assertRedirect(route('admin.surveys.index'));
        $this->assertAuthenticatedAs($userB);
    }

    public function test_after_five_minutes_expiry_login_succeeds_resets_counter_and_audits_auto_unlock(): void
    {
        $now = Carbon::create(2026, 12, 16, 11, 0, 0);
        Carbon::setTestNow($now);

        $user = User::factory()->create([
            'email' => 'expiracion@zanjon.gov.co',
            'password' => bcrypt('ClaveCorrecta#55'),
        ]);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post('/login', [
                'email' => $user->email,
                'password' => 'ClaveIncorrecta',
            ]);
        }

        $this->assertTrue($user->fresh()->isLocked());

        // Move time forward past the 5-minute lockout window
        Carbon::setTestNow($now->copy()->addMinutes(5)->addSecond());

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'ClaveCorrecta#55',
        ]);

        $response->assertRedirect(route('admin.surveys.index'));
        $this->assertAuthenticatedAs($user);

        $user->refresh();
        $this->assertSame(0, $user->failed_login_attempts);
        $this->assertNull($user->locked_until);
        $this->assertFalse($user->isLocked());

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'desbloqueo_automatico_cuenta',
            'entity_type' => 'User',
            'entity_id' => $user->id,
        ]);
    }

    public function test_non_super_admin_users_and_guests_cannot_unlock_accounts(): void
    {
        $lockedUser = User::factory()->create([
            'email' => 'objetivo@zanjon.gov.co',
        ]);
        $lockedUser->forceFill([
            'failed_login_attempts' => 5,
            'locked_until' => now()->addMinutes(5),
        ])->save();

        $admin = User::factory()->admin()->create();
        $usuario = User::factory()->usuario()->create();

        // Guest via HTTP is redirected to login and cannot unlock
        $guestResponse = $this->post(route('admin.users.unlock', $lockedUser));
        $guestResponse->assertRedirect(route('login'));
        $this->assertTrue($lockedUser->fresh()->isLocked());

        // Admin receives 403
        $adminResponse = $this->actingAs($admin)->post(route('admin.users.unlock', $lockedUser));
        $adminResponse->assertStatus(403);
        $this->assertTrue($lockedUser->fresh()->isLocked());

        // Usuario receives 403
        $usuarioResponse = $this->actingAs($usuario)->post(route('admin.users.unlock', $lockedUser));
        $usuarioResponse->assertStatus(403);
        $this->assertTrue($lockedUser->fresh()->isLocked());

        // Direct controller defense-in-depth check throws 403 and audits unauthorized unlock attempt
        $controller = app(UserController::class);
        $directRequest = Request::create("/admin/users/{$lockedUser->id}/unlock", 'POST');
        $directRequest->setUserResolver(static fn (): User => $admin);

        try {
            $controller->unlock($directRequest, $lockedUser);
            $this->fail('Expected HttpException 403 when non-SuperAdmin invokes UserController::unlock directly.');
        } catch (HttpException $exception) {
            $this->assertSame(403, $exception->getStatusCode());
        }

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'intento_desbloqueo_no_autorizado',
            'entity_type' => 'User',
            'entity_id' => $lockedUser->id,
            'user_id' => $admin->id,
        ]);
    }

    public function test_super_admin_can_manually_unlock_account_and_action_is_audited(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $lockedUser = User::factory()->create([
            'email' => 'desbloqueame@zanjon.gov.co',
            'password' => bcrypt('ClaveValida777!'),
        ]);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post('/login', [
                'email' => $lockedUser->email,
                'password' => 'ClaveMala',
            ]);
        }

        $this->assertTrue($lockedUser->fresh()->isLocked());

        $unlockResponse = $this->actingAs($superAdmin)
            ->from('/admin/users')
            ->post(route('admin.users.unlock', $lockedUser));

        $unlockResponse->assertRedirect('/admin/users');
        $unlockResponse->assertSessionHas('success');

        $lockedUser->refresh();
        $this->assertSame(0, $lockedUser->failed_login_attempts);
        $this->assertNull($lockedUser->locked_until);
        $this->assertFalse($lockedUser->isLocked());

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'desbloqueo_manual_cuenta',
            'entity_type' => 'User',
            'entity_id' => $lockedUser->id,
            'user_id' => $superAdmin->id,
        ]);

        // Log out SuperAdmin and confirm unlocked user can immediately authenticate
        $this->post('/logout');

        $loginResponse = $this->post('/login', [
            'email' => $lockedUser->email,
            'password' => 'ClaveValida777!',
        ]);

        $loginResponse->assertRedirect(route('admin.surveys.index'));
        $this->assertAuthenticatedAs($lockedUser);
    }

    public function test_lockout_columns_are_protected_from_mass_assignment_and_increment_atomically(): void
    {
        $user = User::factory()->create([
            'email' => 'atomico@zanjon.gov.co',
        ]);

        // Lockout columns must never be mass-assignable
        $user->fill([
            'failed_login_attempts' => 4,
            'locked_until' => now()->addHour(),
            'last_failed_login_at' => now(),
        ]);

        $this->assertSame(0, (int) $user->failed_login_attempts);
        $this->assertNull($user->locked_until);
        $this->assertNull($user->last_failed_login_at);

        $service = app(LoginLockoutService::class);

        for ($i = 1; $i <= 5; $i++) {
            $result = $service->recordFailedAttempt($user->email, '127.0.0.1');
            $this->assertSame($i, $result['attempts']);
            $this->assertSame($i === 5, $result['locked']);
        }

        // Subsequent concurrent/extra failure while locked does not increment past 5
        $extraResult = $service->recordFailedAttempt($user->email, '127.0.0.1');
        $this->assertTrue($extraResult['locked']);
        $this->assertSame(5, $extraResult['attempts']);
        $this->assertSame(5, $user->fresh()->failed_login_attempts);
    }

    public function test_failed_login_error_messages_do_not_reveal_whether_email_exists(): void
    {
        $existingUser = User::factory()->create([
            'email' => 'existe@zanjon.gov.co',
            'password' => bcrypt('ClaveValida!'),
        ]);

        $existingResponse = $this->from('/login')->post('/login', [
            'email' => $existingUser->email,
            'password' => 'ClaveErronea',
        ]);

        $existingResponse->assertRedirect('/login');
        $existingResponse->assertSessionHasErrors('email');
        $existingErrors = session('errors')->getBag('default')->get('email');

        $nonExistentResponse = $this->from('/login')->post('/login', [
            'email' => 'no-existe-jamas@zanjon.gov.co',
            'password' => 'ClaveErronea',
        ]);

        $nonExistentResponse->assertRedirect('/login');
        $nonExistentResponse->assertSessionHasErrors('email');
        $nonExistentErrors = session('errors')->getBag('default')->get('email');

        $this->assertNotEmpty($existingErrors);
        $this->assertSame($existingErrors, $nonExistentErrors);
    }

    public function test_shared_nat_ip_limiter_allows_other_legitimate_accounts_until_higher_ip_threshold(): void
    {
        $sharedIp = '203.0.113.10';

        $lockedAccount = User::factory()->create([
            'email' => 'nat-user-1@zanjon.gov.co',
            'password' => bcrypt('ClaveUser1!'),
        ]);

        $legitimateAccount = User::factory()->create([
            'email' => 'nat-user-2@zanjon.gov.co',
            'password' => bcrypt('ClaveUser2!'),
        ]);

        // 5 failed attempts lock Account 1 from shared NAT IP
        for ($i = 1; $i <= 5; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => $sharedIp])->post('/login', [
                'email' => $lockedAccount->email,
                'password' => 'ClaveMala',
            ]);
        }

        $this->assertTrue($lockedAccount->fresh()->isLocked());

        // Account 2 behind the same NAT IP can still log in cleanly
        $legitResponse = $this->withServerVariables(['REMOTE_ADDR' => $sharedIp])->post('/login', [
            'email' => $legitimateAccount->email,
            'password' => 'ClaveUser2!',
        ]);

        $legitResponse->assertRedirect(route('admin.surveys.index'));
        $this->assertAuthenticatedAs($legitimateAccount);

        $this->post('/logout');

        // Exhaust remaining IP attempts up to login_ip_max_attempts (25 total: 5 already used + 20 more)
        for ($i = 1; $i <= 20; $i++) {
            $this->withServerVariables(['REMOTE_ADDR' => $sharedIp])->post('/login', [
                'email' => "desconocido-{$i}@zanjon.gov.co",
                'password' => 'ClaveMala',
            ]);
        }

        // 26th request from the same IP is now blocked by the complementary IP-only limiter
        $ipBlockedResponse = $this->withServerVariables(['REMOTE_ADDR' => $sharedIp])->postJson('/login', [
            'email' => $legitimateAccount->email,
            'password' => 'ClaveUser2!',
        ]);

        $ipBlockedResponse->assertStatus(429);
        $this->assertGuest();
    }

    public function test_unauthenticated_limpiar_route_is_removed_and_admin_limpiar_is_super_admin_only(): void
    {
        $this->get('/limpiar')->assertStatus(404);

        $admin = User::factory()->admin()->create();
        $usuario = User::factory()->usuario()->create();
        $superAdmin = User::factory()->superAdmin()->create();

        $this->post('/admin/limpiar')->assertRedirect(route('login'));
        $this->actingAs($admin)->post('/admin/limpiar')->assertStatus(403);
        $this->actingAs($usuario)->post('/admin/limpiar')->assertStatus(403);

        // SuperAdmin cannot modify their own role
        $selfRoleResponse = $this->actingAs($superAdmin)->patch(route('admin.users.update-role', $superAdmin), [
            'role' => UserRole::Admin->value,
        ]);
        $selfRoleResponse->assertStatus(403);
        $this->assertSame(UserRole::SuperAdmin, $superAdmin->fresh()->role);
    }
}
