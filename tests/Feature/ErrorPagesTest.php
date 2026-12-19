<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_token_mismatch_exception_logs_out_authenticated_user_and_renders_419_view(): void
    {
        Route::middleware('web')->post('/_test/token-mismatch', function (): never {
            throw new TokenMismatchException('CSRF token mismatch.');
        });

        $user = User::factory()->create([
            'role' => UserRole::Usuario,
        ]);

        $this->actingAs($user)->withSession([
            'active_marker' => 'present',
        ]);

        $previousToken = session()->token();

        $response = $this->post('/_test/token-mismatch');

        $response->assertStatus(419);
        $response->assertViewIs('errors.419');
        $response->assertViewHas('redirectUrl', route('index'));
        $response->assertSee('419');
        $response->assertSee('Sesión Expirada');
        $response->assertSee('drums-stage');
        $response->assertSee('drumstick-left');
        $response->assertSee(route('index'), false);
        $response->assertSee('<svg', false);

        $this->assertGuest();
        $this->assertNull(session('active_marker'));
        $this->assertNotSame($previousToken, session()->token());
    }

    public function test_http_419_exception_logs_out_authenticated_user_and_renders_419_view(): void
    {
        Route::middleware('web')->get('/_test/abort-419', function (): never {
            abort(419, 'Page Expired');
        });

        $user = User::factory()->create([
            'role' => UserRole::SuperAdmin,
        ]);

        $response = $this->actingAs($user)->get('/_test/abort-419');

        $response->assertStatus(419);
        $response->assertViewIs('errors.419');
        $response->assertViewHas('redirectUrl', route('index'));
        $response->assertSee('419');
        $response->assertSee(route('index'), false);

        $this->assertGuest();
    }

    public function test_json_token_mismatch_returns_json_419_without_html_view(): void
    {
        Route::middleware('web')->post('/_test/token-mismatch-json', function (): never {
            throw new TokenMismatchException('CSRF token mismatch.');
        });

        $user = User::factory()->create([
            'role' => UserRole::Usuario,
        ]);

        $response = $this->actingAs($user)->postJson('/_test/token-mismatch-json');

        $response->assertStatus(419);
        $response->assertJsonStructure(['message']);
    }

    public function test_all_custom_error_views_render_with_code_and_spanish_explanation(): void
    {
        $errorViews = [
            '401' => 'Inicio de sesión requerido',
            '403' => 'Acceso restringido',
            '404' => 'Página no encontrada',
            '419' => 'Tu sesión ha expirado',
            '429' => 'Demasiadas solicitudes',
            '500' => 'Error interno del servidor',
            '503' => 'Sitio en mantenimiento',
        ];

        foreach ($errorViews as $code => $expectedSpanishHeading) {
            $data = $code === '419'
                ? ['redirectUrl' => route('index')]
                : [];

            $view = $this->view("errors.{$code}", $data);

            $view->assertSee($code);
            $view->assertSee($expectedSpanishHeading);
            $view->assertSee('<svg', false);
            $view->assertSee('Zanjón de Garrapatero');
        }
    }
}
