<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditService
{
    /**
     * Record an administrative audit action.
     *
     * @param  array<string, mixed>|null  $properties
     */
    public static function log(
        string $action,
        mixed $entity,
        string $description,
        ?array $properties = null,
        ?User $user = null
    ): AuditLog {
        /** @var User|null $currentUser */
        $currentUser = $user ?? Auth::user();

        $userName = $currentUser ? $currentUser->name : 'Sistema Autónomo';
        $userRole = $currentUser ? ($currentUser->role?->label() ?? 'Usuario') : 'Sistema';
        $userId = $currentUser?->id;

        $entityType = is_object($entity) ? class_basename($entity) : (string) $entity;
        $entityId = ($entity instanceof Model) ? $entity->getKey() : null;
        $entityTitle = null;

        if ($entity instanceof Model) {
            $entityTitle = $entity->title ?? $entity->name ?? (string) $entityId;
        } elseif (is_string($entity)) {
            $entityTitle = $entity;
        }

        $ipAddress = Request::ip() ?? '127.0.0.1';
        $userAgent = Request::userAgent() ?? 'Consola / Local';
        $originRoute = Request::route()?->getName() ?? 'web';
        $originUrl = Request::fullUrl();

        $mergedProperties = array_merge($properties ?? [], [
            'origin' => [
                'ip' => $ipAddress,
                'device' => self::describeUserAgent($userAgent),
                'route' => $originRoute,
                'url' => $originUrl,
                'method' => Request::method(),
            ],
        ]);

        return AuditLog::query()->create([
            'user_id' => $userId,
            'user_name' => $userName,
            'user_role' => $userRole,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'entity_title' => $entityTitle,
            'description' => $description,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'properties' => $mergedProperties,
            'created_at' => now(),
        ]);
    }

    /**
     * Build a human-readable browser and OS label from a User-Agent string.
     */
    public static function describeUserAgent(?string $userAgent): string
    {
        if (! $userAgent || $userAgent === 'Consola / Local') {
            return 'Consola / Sistema';
        }

        $browser = match (true) {
            str_contains($userAgent, 'Edg/') => 'Edge',
            str_contains($userAgent, 'OPR/') || str_contains($userAgent, 'Opera') => 'Opera',
            str_contains($userAgent, 'Chrome/') => 'Chrome',
            str_contains($userAgent, 'Firefox/') => 'Firefox',
            str_contains($userAgent, 'Safari/') && ! str_contains($userAgent, 'Chrome/') => 'Safari',
            str_contains($userAgent, 'Symfony') || str_contains($userAgent, 'Laravel') => 'Prueba / CLI',
            default => 'Navegador Web',
        };

        $os = match (true) {
            str_contains($userAgent, 'Windows') => 'Windows',
            str_contains($userAgent, 'iPhone') || str_contains($userAgent, 'iPad') => 'iOS',
            str_contains($userAgent, 'Android') => 'Android',
            str_contains($userAgent, 'Macintosh') || str_contains($userAgent, 'Mac OS') => 'macOS',
            str_contains($userAgent, 'Linux') => 'Linux',
            default => 'Dispositivo',
        };

        return "{$browser} · {$os}";
    }
}
