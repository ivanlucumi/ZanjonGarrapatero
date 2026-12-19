@extends('layouts.admin')

@section('title', 'Categorías de Comunidad Informada')

@section('content')
<div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 0.72rem; padding: 3px 10px;">
                <i class="fa fa-tags" aria-hidden="true"></i> Comunidad Informada
            </span>
            <span class="text-muted small">&bull; Gestión de Categorías</span>
        </div>
        <h2 class="h3 fw-bold text-dark mb-1">Categorías de Comunidad Informada</h2>
        <p class="text-muted small mb-0">
            Crea, edita o inactiva categorías para organizar publicaciones (Noticias, Eventos, Comunicados y nuevas categorías).
        </p>
    </div>
    <div>
        <a href="{{ route('admin.publications.index') }}" class="btn btn-admin-outline">
            <i class="fa fa-newspaper-o me-1" aria-hidden="true"></i> Volver a Comunidad Informada
        </a>
    </div>
</div>

<!-- CREAR NUEVA CATEGORÍA -->
<div class="admin-card mb-4">
    <div class="admin-card-header">
        <h3 class="admin-card-title mb-0">
            <i class="fa fa-plus-circle text-success" aria-hidden="true"></i>
            Crear Nueva Categoría
        </h3>
    </div>
    <div class="admin-card-body">
        <form method="POST" action="{{ route('admin.publication-categories.store') }}" class="row g-3 align-items-end">
            @csrf
            <div class="col-12 col-md-6">
                <label for="cat_name" class="form-label fw-bold small text-dark">Nombre de la Categoría <span class="text-danger">*</span></label>
                <input type="text" name="name" id="cat_name" class="form-control rounded-3" placeholder="Ej. Proyectos Productivos, Asambleas, Convocatorias" required>
            </div>
            <div class="col-6 col-md-3">
                <label for="cat_sort" class="form-label fw-bold small text-dark">Orden</label>
                <input type="number" name="sort_order" id="cat_sort" class="form-control rounded-3" value="0" min="0">
            </div>
            <div class="col-6 col-md-3">
                <button type="submit" class="btn btn-admin-primary w-100">
                    <i class="fa fa-check-circle-o me-1" aria-hidden="true"></i> Crear Categoría
                </button>
            </div>
        </form>
    </div>
</div>

<!-- LISTADO DE CATEGORÍAS -->
<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="admin-card-title mb-0">
            <i class="fa fa-list-ul text-primary" aria-hidden="true"></i>
            Categorías Configuradas ({{ $categories->total() }})
        </h3>
    </div>
    <div class="admin-card-body p-0">
        <div class="table-responsive px-3 py-2">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 80px;">Orden</th>
                        <th>Nombre</th>
                        <th>Slug</th>
                        <th>Estado</th>
                        <th class="text-end" style="min-width: 240px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $cat)
                        <tr class="{{ $cat->trashed() ? 'bg-light opacity-75' : '' }}">
                            <td class="text-center">
                                <span class="badge bg-secondary-subtle text-dark font-monospace">#{{ $cat->sort_order }}</span>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.publication-categories.update', $cat->id) }}" class="d-flex gap-2 align-items-center">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="name" value="{{ $cat->name }}" class="form-control form-control-sm" style="max-width: 220px;" required>
                                    <input type="number" name="sort_order" value="{{ $cat->sort_order }}" class="form-control form-control-sm" style="max-width: 70px;" min="0">
                                    <button type="submit" class="btn btn-sm btn-outline-primary" title="Guardar cambios" aria-label="Guardar cambios">
                                        <i class="fa fa-floppy-o" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </td>
                            <td><code>{{ $cat->slug }}</code></td>
                            <td>
                                @if($cat->trashed())
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Inactiva (Papelera)</span>
                                @elseif($cat->is_visible)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Visible</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Oculta</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1 align-items-center">
                                    @if(!$cat->trashed())
                                        <form action="{{ route('admin.publication-categories.toggle-visibility', $cat->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $cat->is_visible ? 'btn-outline-warning' : 'btn-outline-success' }}" title="{{ $cat->is_visible ? 'Ocultar categoría' : 'Hacer visible' }}" aria-label="{{ $cat->is_visible ? 'Ocultar categoría' : 'Hacer visible' }}">
                                                <i class="fa {{ $cat->is_visible ? 'fa-eye-slash' : 'fa-eye' }}" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.publication-categories.destroy', $cat->id) }}" method="POST" class="d-inline js-confirm-delete" data-confirm-title="¿Inactivar categoría?" data-confirm-text="La categoría '{{ $cat->name }}' se archivará mediante SoftDelete.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Inactivar categoría" aria-label="Inactivar categoría">
                                                <i class="fa fa-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.publication-categories.restore', $cat->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-success">
                                                <i class="fa fa-undo me-1" aria-hidden="true"></i>Restaurar
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No hay categorías registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($categories->hasPages())
            <div class="px-3 py-3 border-top">{{ $categories->links() }}</div>
        @endif
    </div>
</div>
@endsection
