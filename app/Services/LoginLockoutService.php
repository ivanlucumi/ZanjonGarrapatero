<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginLockoutService
{
    /**
     * Maximum consecutive failed login attempts before account lockout.
     */
    public function maxAttempts(): int
    {
        return max(1, (int) config('auth.login_max_attempts', 5));
    }

    /**
     * Account lockout duration in minutes.
     */
    public function lockoutMinutes(): int
    {
        return max(1, (int) config('auth.login_lockout_minutes', 5));
    }

    /**
     * Maximum failed login attempts per IP address (higher threshold for shared NAT networks).
     */
    public function ipMaxAttempts(): int
    {
        return max(1, (int) config('auth.login_ip_max_attempts', 25));
    }

    /**
     * Decay window in minutes for the complementary IP-only rate limiter.
     */
    public function ipDecayMinutes(): int
    {
        return max(1, (int) config('auth.login_ip_decay_minutes', 5));
    }

    /**
     * Build the complementary IP-only rate limiter key.
     */
    public function ipThrottleKey(string $ip): string
    {
        $normalizedIp = trim($ip);

        return 'login-ip:'.($normalizedIp !== '' ? $normalizedIp : '127.0.0.1');
    }

    /**
     * Check whether the given IP address has exceeded the complementary IP-only limit.
     */
    public function isIpRateLimited(string $ip): bool
    {
        return RateLimiter::tooManyAttempts($this->ipThrottleKey($ip), $this->ipMaxAttempts());
    }

    /**
     * Get the remaining seconds before the IP-only rate limiter resets.
     */
    public function ipAvailableIn(string $ip): int
    {
        return RateLimiter::availableIn($this->ipThrottleKey($ip));
    }

    /**
     * Increment the complementary IP-only rate limiter.
     */
    public function hitIpLimiter(string $ip): void
    {
        RateLimiter::hit($this->ipThrottleKey($ip), $this->ipDecayMinutes() * 60);
    }

    /**
     * Clear the complementary IP-only rate limiter for the given IP.
     */
    public function clearIpLimiter(string $ip): void
    {
        RateLimiter::clear($this->ipThrottleKey($ip));
    }

    /**
     * Evaluate account lockout state atomically before verifying credentials.
     *
     * Automatically unlocks and audits accounts whose lockout window has expired.
     *
     * @return array{locked: bool, remaining_seconds: int, user: ?User}
     */
    public function evaluateLockoutBeforeAttempt(string $email): array
    {
        $normalizedEmail = Str::lower(trim($email));

        return DB::transaction(function () use ($normalizedEmail): array {
            $user = User::query()
                ->whereRaw('LOWER(email) = ?', [$normalizedEmail])
                ->lockForUpdate()
                ->first();

            if (! $user) {
                return [
                    'locked' => false,
                    'remaining_seconds' => 0,
                    'user' => null,
                ];
            }

            if ($user->locked_until !== null) {
                if ($user->locked_until->isFuture()) {
                    return [
                        'locked' => true,
                        'remaining_seconds' => $user->lockoutRemainingSeconds(),
                        'user' => $user,
                    ];
                }

                $this->resetExpiredLockout($user);
            }

            return [
                'locked' => false,
                'remaining_seconds' => 0,
                'user' => $user,
            ];
        });
    }

    /**
     * Atomically record a failed login attempt and lock the account when reaching the threshold.
     *
     * @return array{locked: bool, remaining_seconds: int, attempts: int, user: ?User}
     */
    public function recordFailedAttempt(string $email, string $ip): array
    {
        $this->hitIpLimiter($ip);

        $normalizedEmail = Str::lower(trim($email));

        return DB::transaction(function () use ($normalizedEmail, $ip): array {
            $user = User::query()
                ->whereRaw('LOWER(email) = ?', [$normalizedEmail])
                ->lockForUpdate()
                ->first();

            if (! $user) {
                AuditService::log(
                    action: 'intento_login_fallido',
                    entity: 'Seguridad',
                    description: "Intento fallido de inicio de sesión para la credencial [{$normalizedEmail}].",
                    properties: [
                        'email' => $normalizedEmail,
                        'ip' => $ip,
                    ],
                );

                return [
                    'locked' => false,
                    'remaining_seconds' => 0,
                    'attempts' => 0,
                    'user' => null,
                ];
            }

            if ($user->locked_until !== null) {
                if ($user->locked_until->isFuture()) {
                    return [
                        'locked' => true,
                        'remaining_seconds' => $user->lockoutRemainingSeconds(),
                        'attempts' => (int) $user->failed_login_attempts,
                        'user' => $user,
                    ];
                }

                $this->resetExpiredLockout($user);
            }

            $attempts = ((int) $user->failed_login_attempts) + 1;
            $maxAttempts = $this->maxAttempts();
            $lockoutMinutes = $this->lockoutMinutes();
            $now = now();
            $lockedUntil = $attempts >= $maxAttempts
                ? $now->copy()->addMinutes($lockoutMinutes)
                : null;

            $user->forceFill([
                'failed_login_attempts' => $attempts,
                'last_failed_login_at' => $now,
                'locked_until' => $lockedUntil,
            ])->save();

            AuditService::log(
                action: 'intento_login_fallido',
                entity: $user,
                description: "Intento fallido de inicio de sesión ({$attempts}/{$maxAttempts}) para la cuenta [{$user->email}].",
                properties: [
                    'email' => $user->email,
                    'failed_login_attempts' => $attempts,
                    'max_attempts' => $maxAttempts,
                    'ip' => $ip,
                ],
            );

            if ($lockedUntil !== null) {
                AuditService::log(
                    action: 'bloqueo_temporal_cuenta',
                    entity: $user,
                    description: "Cuenta [{$user->email}] bloqueada temporalmente durante {$lockoutMinutes} minutos tras {$attempts} intentos fallidos consecutivos.",
                    properties: [
                        'email' => $user->email,
                        'failed_login_attempts' => $attempts,
                        'lockout_minutes' => $lockoutMinutes,
                        'locked_until' => $lockedUntil->toIso8601String(),
                        'ip' => $ip,
                    ],
                );
            }

            return [
                'locked' => $lockedUntil !== null,
                'remaining_seconds' => $lockedUntil !== null ? $user->lockoutRemainingSeconds() : 0,
                'attempts' => $attempts,
                'user' => $user,
            ];
        });
    }

    /**
     * Reset failed login counter and lockout timestamp upon successful authentication.
     */
    public function recordSuccessfulLogin(User $user): void
    {
        DB::transaction(function () use ($user): void {
            $lockedUser = User::query()
                ->whereKey($user->getKey())
                ->lockForUpdate()
                ->first();

            if (! $lockedUser) {
                return;
            }

            if ($lockedUser->failed_login_attempts > 0 || $lockedUser->locked_until !== null) {
                $lockedUser->forceFill([
                    'failed_login_attempts' => 0,
                    'locked_until' => null,
                ])->save();
            }
        });
    }

    /**
     * Manually unlock an account by a SuperAdmin and clear throttle keys.
     */
    public function unlockAccount(User $targetUser, User $actor, ?string $ip = null): void
    {
        DB::transaction(function () use ($targetUser, $actor, $ip): void {
            $lockedUser = User::query()
                ->whereKey($targetUser->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $previousAttempts = (int) $lockedUser->failed_login_attempts;
            $previousLockedUntil = $lockedUser->locked_until?->toIso8601String();

            $lockedUser->forceFill([
                'failed_login_attempts' => 0,
                'locked_until' => null,
            ])->save();

            if ($ip !== null && trim($ip) !== '') {
                $this->clearIpLimiter($ip);
                $legacyKey = Str::transliterate(Str::lower($lockedUser->email).'|'.$ip);
                RateLimiter::clear($legacyKey);
            }

            AuditService::log(
                action: 'desbloqueo_manual_cuenta',
                entity: $lockedUser,
                description: "El Superadministrador {$actor->name} desbloqueó manualmente la cuenta [{$lockedUser->email}].",
                properties: [
                    'target_user_id' => $lockedUser->id,
                    'target_email' => $lockedUser->email,
                    'previous_failed_attempts' => $previousAttempts,
                    'previous_locked_until' => $previousLockedUntil,
                ],
                user: $actor,
            );
        });
    }

    /**
     * Format the standardized Spanish lockout message without revealing account existence.
     */
    public function formatLockoutMessage(int $remainingSeconds = 0): string
    {
        $minutes = $this->lockoutMinutes();
        $baseMessage = "Por seguridad, el acceso de esta cuenta ha sido bloqueado temporalmente debido a varios intentos fallidos de inicio de sesión. Podrá intentar nuevamente en {$minutes} minutos. Si considera que se trata de un error, comuníquese con el Superadministrador.";

        if ($remainingSeconds > 0) {
            $mins = intdiv($remainingSeconds, 60);
            $secs = $remainingSeconds % 60;

            return "{$baseMessage} Tiempo restante: {$mins} min {$secs} s.";
        }

        return $baseMessage;
    }

    /**
     * Reset an expired lockout and record an automatic unlock audit event.
     */
    private function resetExpiredLockout(User $user): void
    {
        $previousAttempts = (int) $user->failed_login_attempts;
        $expiredLockedUntil = $user->locked_until?->toIso8601String();

        $user->forceFill([
            'failed_login_attempts' => 0,
            'locked_until' => null,
        ])->save();

        AuditService::log(
            action: 'desbloqueo_automatico_cuenta',
            entity: $user,
            description: "Desbloqueo automático de la cuenta [{$user->email}] tras expirar el bloqueo temporal.",
            properties: [
                'email' => $user->email,
                'previous_failed_attempts' => $previousAttempts,
                'expired_locked_until' => $expiredLockedUntil,
            ],
        );
    }
}
