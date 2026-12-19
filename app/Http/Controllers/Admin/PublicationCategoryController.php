<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePublicationCategoryRequest;
use App\Http\Requests\Admin\UpdatePublicationCategoryRequest;
use App\Models\PublicationCategory;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class PublicationCategoryController extends Controller
{
    /**
     * Display a listing of Comunidad Informada categories.
     */
    public function index(): View
    {
        $categories = PublicationCategory::withTrashed()
            ->ordered()
            ->paginate(20);

        return view('admin.publication-categories.index', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created category.
     */
    public function store(StorePublicationCategoryRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $validated = $request->validated();

        $category = PublicationCategory::query()->create([
            'name' => trim($validated['name']),
            'slug' => Str::slug($validated['name']),
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_visible' => true,
            'created_by' => $user->id,
        ]);

        AuditService::log(
            action: 'crear_categoria_comunidad_informada',
            entity: $category,
            description: "Categoría '{$category->name}' creada en Comunidad Informada.",
            properties: ['slug' => $category->slug, 'is_visible' => $category->is_visible]
        );

        return back()->with('success', "Categoría '{$category->name}' creada y publicada exitosamente.");
    }

    /**
     * Update the specified category.
     */
    public function update(UpdatePublicationCategoryRequest $request, int $id): RedirectResponse
    {
        $category = PublicationCategory::withTrashed()->findOrFail($id);
        $validated = $request->validated();

        $category->name = trim($validated['name']);
        $category->slug = Str::slug($validated['name']);
        $category->sort_order = $validated['sort_order'] ?? $category->sort_order;
        $category->save();

        AuditService::log(
            action: 'actualizar_categoria_comunidad_informada',
            entity: $category,
            description: "Categoría '{$category->name}' actualizada en Comunidad Informada.",
            properties: ['slug' => $category->slug]
        );

        return back()->with('success', "Categoría '{$category->name}' actualizada correctamente.");
    }

    /**
     * Toggle visibility of the category.
     */
    public function toggleVisibility(int $id): RedirectResponse
    {
        $category = PublicationCategory::withTrashed()->findOrFail($id);
        $category->is_visible = ! $category->is_visible;
        $category->save();

        $stateText = $category->is_visible ? 'visible en Comunidad Informada' : 'oculta del portal público';

        AuditService::log(
            action: 'cambio_visibilidad_categoria',
            entity: $category,
            description: "Visibilidad de categoría '{$category->name}' cambiada a {$stateText}.",
            properties: ['is_visible' => $category->is_visible]
        );

        return back()->with('success', "La categoría ahora está {$stateText}.");
    }

    /**
     * Soft delete (inactivate) the category.
     */
    public function destroy(int $id): RedirectResponse
    {
        $category = PublicationCategory::query()->findOrFail($id);
        $name = $category->name;
        $category->delete();

        AuditService::log(
            action: 'inactivar_categoria_comunidad_informada',
            entity: $category,
            description: "Categoría '{$name}' inactivada mediante SoftDelete.",
            properties: ['deleted_at' => now()->toDateTimeString()]
        );

        return back()->with('success', "Categoría '{$name}' inactivada.");
    }

    /**
     * Restore a soft-deleted category.
     */
    public function restore(int $id): RedirectResponse
    {
        $category = PublicationCategory::onlyTrashed()->findOrFail($id);
        $category->restore();

        AuditService::log(
            action: 'restaurar_categoria_comunidad_informada',
            entity: $category,
            description: "Categoría '{$category->name}' restaurada desde histórico.",
            properties: ['restored_at' => now()->toDateTimeString()]
        );

        return back()->with('success', "Categoría '{$category->name}' restaurada.");
    }
}
