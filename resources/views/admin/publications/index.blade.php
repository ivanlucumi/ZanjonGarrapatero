@extends('layouts.admin')

@section('title', 'Gestión de Publicaciones y Noticias')

@section('content')
<div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 0.72rem; padding: 3px 10px;">
                <i class="fa fa-newspaper-o" aria-hidden="true"></i> CMS Territorial
            </span>
            <span class="text-muted small">&bull; Actualidad del Consejo Comunitario</span>
        </div>
        <h2 class="h3 fw-bold text-dark mb-1">Noticias, Comunicados y Publicaciones</h2>
        <p class="text-muted small mb-0">
            Administra las publicaciones del portal público. Controla la visibilidad y resguarda el histórico con SoftDeletes.
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.publication-categories.index') }}" class="btn btn-admin-outline">
            <i class="fa fa-tags me-1" aria-hidden="true"></i> Categorías (Noticias / Eventos / Comunicados)
        </a>
        <a href="{{ route('admin.publications.create') }}" class="btn btn-admin-primary">
            <i class="fa fa-plus-circle me-1" aria-hidden="true"></i> Nueva Publicación
        </a>
    </div>
</div>

<!-- FILTROS Y ESTADO -->
<div class="admin-card mb-4">
    <div class="admin-card-body py-3">
        <form method="GET" action="{{ route('admin.publications.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fa fa-search text-muted" aria-hidden="true"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Buscar por título, contenido o resumen..." value="{{ $search }}">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="status" class="form-select">
                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Todos los estados</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Visibles en portal</option>
                    <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Ocultos</option>
                    <option value="trashed" {{ $status === 'trashed' ? 'selected' : '' }}>Papelera (SoftDelete)</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="category" class="form-select">
                    <option value="">Todas las categorías</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->name }}" {{ $category === $cat->name ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-admin-primary flex-grow-1">Filtrar</button>
                @if($search || $status !== 'all' || $category)
                    <a href="{{ route('admin.publications.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- TABLA DE PUBLICACIONES -->
<div class="admin-card">
    <div class="admin-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h3 class="admin-card-title mb-0">
            <i class="fa fa-file-text-o text-primary" aria-hidden="true"></i>
            Listado de Artículos y Noticias ({{ $publications->total() }})
        </h3>
        <span class="text-muted small">
            <i class="fa fa-shield text-success me-1" aria-hidden="true"></i>Política de no borrado permanente activa (SoftDelete)
        </span>
    </div>
    <div class="admin-card-body p-0">
        <div class="table-responsive px-3 py-2">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="min-width: 250px;">Título y Categoría</th>
                        <th>Autor</th>
                        <th>Estado Portal</th>
                        <th>Fecha Publicación</th>
                        <th>Registro Histórico</th>
                        <th class="text-end" style="min-width: 220px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($publications as $pub)
                        <tr class="{{ $pub->trashed() ? 'bg-light opacity-75' : '' }}">
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if($pub->image_url)
                                        <img src="{{ $pub->image_url }}" alt="{{ $pub->title }}" class="rounded-3 object-fit-cover shadow-sm" style="width: 50px; height: 50px;">
                                    @else
                                        <div class="rounded-3 bg-secondary-subtle d-flex align-items-center justify-content-center text-muted" style="width: 50px; height: 50px;">
                                            <i class="fa fa-picture-o fs-5" aria-hidden="true"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-bold text-dark text-truncate" style="max-width: 320px;">{{ $pub->title }}</div>
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle" style="font-size: 0.7rem;">
                                            {{ $pub->category }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-semibold text-dark">{{ $pub->author->name ?? 'Equipo Comunitario' }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">{{ $pub->author->role?->label() ?? 'Editor' }}</div>
                            </td>
                            <td>
                                @if($pub->trashed())
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size: 0.75rem;">
                                        <i class="fa fa-archive me-1" aria-hidden="true"></i>Inactivo (Papelera)
                                    </span>
                                @elseif($pub->is_visible)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.75rem;">
                                        <i class="fa fa-eye me-1" aria-hidden="true"></i>Visible al Público
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle" style="font-size: 0.75rem;">
                                        <i class="fa fa-eye-slash me-1" aria-hidden="true"></i>Oculto
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="small text-dark">{{ $pub->published_at ? $pub->published_at->format('d/m/Y') : 'Borrador' }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">{{ $pub->created_at->diffForHumans() }}</div>
                            </td>
                            <td>
                                @if($pub->trashed())
                                    <span class="text-danger small" title="Inactivado el {{ $pub->deleted_at }}">
                                        <i class="fa fa-history" aria-hidden="true"></i> {{ $pub->deleted_at->format('d/m/Y H:i') }}
                                    </span>
                                @else
                                    <span class="text-success small">
                                        <i class="fa fa-check-circle-o" aria-hidden="true"></i> Activo en BD
                                    </span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1 align-items-center">
                                    @if(!$pub->trashed())
                                        <!-- Botón Visibilidad -->
                                        <form action="{{ route('admin.publications.toggle-visibility', $pub->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $pub->is_visible ? 'btn-outline-warning' : 'btn-outline-success' }}" title="{{ $pub->is_visible ? 'Ocultar del portal' : 'Hacer visible en portal' }}" aria-label="{{ $pub->is_visible ? 'Ocultar del portal' : 'Hacer visible en portal' }}">
                                                <i class="fa {{ $pub->is_visible ? 'fa-eye-slash' : 'fa-eye' }}" aria-hidden="true"></i>
                                            </button>
                                        </form>

                                        <!-- Botón Editar -->
                                        <a href="{{ route('admin.publications.edit', $pub->id) }}" class="btn btn-sm btn-outline-primary" title="Editar contenido" aria-label="Editar contenido">
                                            <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                        </a>

                                        <!-- Botón Inactivar (Soft Delete) -->
                                        <form action="{{ route('admin.publications.destroy', $pub) }}" method="POST" class="d-inline js-confirm-delete" data-confirm-title="¿Inactivar publicación?" data-confirm-text="La noticia '{{ $pub->title }}' pasará a histórico mediante SoftDelete y no se perderá su información.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Inactivar con SoftDelete" aria-label="Inactivar con SoftDelete">
                                                <i class="fa fa-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    @else
                                        <!-- Botón Restaurar -->
                                        <form action="{{ route('admin.publications.restore', $pub->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-success" title="Restaurar publicación desde papelera">
                                                <i class="fa fa-undo me-1" aria-hidden="true"></i> Restaurar
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fa fa-book fs-1 d-block mb-2" aria-hidden="true"></i>
                                No se encontraron publicaciones registradas con los criterios seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($publications->hasPages())
            <div class="px-3 py-3 border-top">
                {{ $publications->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
