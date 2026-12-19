<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreOrganizationPillarRequest;
use App\Http\Requests\Admin\UpdateOrganizationPillarRequest;
use App\Models\OrganizationPillar;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrganizationPillarController extends Controller
{
    /**
     * Display a listing of organizational pillars.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $status = $request->query('status', 'all');

        $query = OrganizationPillar::query()->with('creator');

        if ($status === 'trashed') {
            $query->onlyTrashed();
        } elseif ($status === 'inactive') {
            $query->where('is_visible', false);
        } elseif ($status === 'active') {
            $query->where('is_visible', true);
        } else {
            $query->withTrashed();
        }

        if ($search) {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $pillars = $query->ordered()->paginate(12)->withQueryString();

        return view('admin.pillars.index', [
            'pillars' => $pillars,
            'search' => $search,
            'status' => $status,
        ]);
    }

    /**
     * Show the form for creating a new organizational pillar.
     */
    public function create(): View
    {
        return view('admin.pillars.create');
    }

    /**
     * Store a newly created organizational pillar.
     */
    public function store(StoreOrganizationPillarRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $validated = $request->validated();

        $pillar = new OrganizationPillar;
        $pillar->title = $validated['title'];
        $pillar->description = $validated['description'];
        $pillar->icon = $validated['icon'];
        $pillar->sort_order = $validated['sort_order'] ?? 0;
        $pillar->is_visible = true;
        $pillar->created_by = $user->id;
        $pillar->save();

        AuditService::log(
            action: 'crear_pilar_organizativo',
            entity: $pillar,
            description: "Pilar organizativo '{$pillar->title}' publicado en ¿Cómo nos organizamos?.",
            properties: ['icon' => $pillar->icon, 'is_visible' => $pillar->is_visible]
        );

        return redirect()->route('admin.pillars.index')
            ->with('success', "Pilar '{$pillar->title}' publicado exitosamente.");
    }

    /**
     * Show the form for editing the specified organizational pillar.
     */
    public function edit(int $id): View
    {
        $pillar = OrganizationPillar::withTrashed()->findOrFail($id);

        return view('admin.pillars.edit', [
            'pillar' => $pillar,
        ]);
    }

    /**
     * Update the specified organizational pillar.
     */
    public function update(UpdateOrganizationPillarRequest $request, int $id): RedirectResponse
    {
        $pillar = OrganizationPillar::withTrashed()->findOrFail($id);
        $validated = $request->validated();

        $pillar->title = $validated['title'];
        $pillar->description = $validated['description'];
        $pillar->icon = $validated['icon'];
        $pillar->sort_order = $validated['sort_order'] ?? $pillar->sort_order;
        $pillar->save();

        AuditService::log(
            action: 'actualizar_pilar_organizativo',
            entity: $pillar,
            description: "Pilar organizativo '{$pillar->title}' actualizado.",
            properties: ['icon' => $pillar->icon, 'is_visible' => $pillar->is_visible]
        );

        return redirect()->route('admin.pillars.index')
            ->with('success', "Pilar '{$pillar->title}' actualizado correctamente.");
    }

    /**
     * Toggle visibility of the organizational pillar.
     */
    public function toggleVisibility(int $id): RedirectResponse
    {
        $pillar = OrganizationPillar::withTrashed()->findOrFail($id);
        $pillar->is_visible = ! $pillar->is_visible;
        $pillar->save();

        $stateText = $pillar->is_visible ? 'visible en ¿Cómo nos organizamos?' : 'oculto del portal público';

        AuditService::log(
            action: 'cambio_visibilidad_pilar',
            entity: $pillar,
            description: "Visibilidad del pilar '{$pillar->title}' cambiada a {$stateText}.",
            properties: ['is_visible' => $pillar->is_visible]
        );

        return back()->with('success', "El pilar ahora está {$stateText}.");
    }

    /**
     * Soft delete (inactivate) the organizational pillar.
     */
    public function destroy(OrganizationPillar $pillar): RedirectResponse
    {
        $title = $pillar->title;
        $pillar->delete();

        AuditService::log(
            action: 'inactivar_pilar_organizativo',
            entity: $pillar,
            description: "Pilar organizativo '{$title}' inactivado mediante SoftDelete.",
            properties: ['deleted_at' => now()->toDateTimeString()]
        );

        return back()->with('success', "Pilar '{$title}' inactivado (resguardado con SoftDelete).");
    }

    /**
     * Restore a soft-deleted organizational pillar.
     */
    public function restore(int $id): RedirectResponse
    {
        $pillar = OrganizationPillar::onlyTrashed()->findOrFail($id);
        $pillar->restore();

        AuditService::log(
            action: 'restaurar_pilar_organizativo',
            entity: $pillar,
            description: "Pilar organizativo '{$pillar->title}' restaurado desde histórico.",
            properties: ['restored_at' => now()->toDateTimeString()]
        );

        return back()->with('success', "Pilar '{$pillar->title}' restaurado.");
    }
}
