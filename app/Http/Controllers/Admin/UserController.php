<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserRoleRequest;
use App\Models\User;
use App\Services\AuditService;
use App\Services\LoginLockoutService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(protected LoginLockoutService $lockoutService) {}

    /**
     * List all users (Super Admin only).
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $roleFilter = $request->query('role');

        $users = User::query()
            ->when($search, function ($query, $search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('document_number', 'like', "%{$search}%")
                        ->orWhere('vereda', 'like', "%{$search}%");
                });
            })
            ->when($roleFilter, function ($query, $roleFilter): void {
                $query->where('role', $roleFilter);
            })
            ->withCount('surveyResponses')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => UserRole::cases(),
            'currentFilter' => $roleFilter,
            'search' => $search,
        ]);
    }

    /**
     * Update user role and territorial profile (Super Admin only).
     */
    public function updateRole(UpdateUserRoleRequest $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        $validated = $request->validated();

        if ($actor && $actor->is($user) && $validated['role'] !== $user->role->value) {
            AuditService::log(
                action: 'intento_cambio_rol_propio',
                entity: $user,
                description: "Intento bloqueado de modificar su propio rol para [{$user->email}].",
                properties: [
                    'current_role' => $user->role->value,
                    'attempted_role' => $validated['role'],
                ],
                user: $actor,
            );

            abort(403, 'Por seguridad, ningún usuario puede modificar su propio rol.');
        }

        $previousRole = $user->role->value;

        $user->update([
            'role' => $validated['role'],
            'vereda' => $validated['vereda'] ?? $user->vereda,
            'phone' => $validated['phone'] ?? $user->phone,
            'document_number' => $validated['document_number'] ?? $user->document_number,
        ]);

        if ($previousRole !== $user->role->value) {
            AuditService::log(
                action: 'cambio_rol_usuario',
                entity: $user,
                description: "Rol actualizado para [{$user->email}] de [{$previousRole}] a [{$user->role->value}].",
                properties: [
                    'previous_role' => $previousRole,
                    'new_role' => $user->role->value,
                ],
                user: $actor,
            );
        }

        return back()->with('success', "Perfil y permisos de '{$user->name}' actualizados a {$user->role->label()}.");
    }

    /**
     * Manually unlock a locked user account (Super Admin only).
     */
    public function unlock(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();

        if (! $actor || ! $actor->isSuperAdmin()) {
            AuditService::log(
                action: 'intento_desbloqueo_no_autorizado',
                entity: $user,
                description: "Intento no autorizado de desbloqueo de la cuenta [{$user->email}].",
                properties: [
                    'target_user_id' => $user->id,
                    'target_email' => $user->email,
                ],
                user: $actor,
            );

            abort(403, 'Acceso restringido: Solo el Superadministrador puede desbloquear cuentas.');
        }

        $this->lockoutService->unlockAccount($user, $actor, $request->ip());

        return back()->with('success', "La cuenta de '{$user->name}' ha sido desbloqueada correctamente.");
    }
}
