@extends('layouts.admin')

@section('title', '¿Cómo nos organizamos? — Pilares de Gobierno')

@section('content')
<div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 0.72rem; padding: 3px 10px;">
                <i class="fa fa-th-large" aria-hidden="true"></i> Sección Nosotros
            </span>
            <span class="text-muted small">&bull; Pilares Fundamentales</span>
        </div>
        <h2 class="h3 fw-bold text-dark mb-1">¿Cómo nos organizamos?</h2>
        <p class="text-muted small mb-0">
            Administra los pilares y comités organizativos visibles en la página institucional Nosotros.
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.board.index') }}" class="btn btn-admin-outline">
            <i class="fa fa-sitemap me-1" aria-hidden="true"></i> Organigrama y Autoridades
        </a>
        <a href="{{ route('admin.pillars.create') }}" class="btn btn-admin-primary">
            <i class="fa fa-plus-circle me-1" aria-hidden="true"></i> Nuevo Pilar Organizativo
        </a>
    </div>
</div>

<!-- FILTROS -->
<div class="admin-card mb-4">
    <div class="admin-card-body py-3">
        <form method="GET" action="{{ route('admin.pillars.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fa fa-search text-muted" aria-hidden="true"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Buscar por título o descripción..." value="{{ $search }}">
                </div>
            </div>
            <div class="col-6 col-md-4">
                <select name="status" class="form-select">
                    <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Todos los estados</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Visibles en Nosotros</option>
                    <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Ocultos</option>
                    <option value="trashed" {{ $status === 'trashed' ? 'selected' : '' }}>Papelera (SoftDelete)</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-admin-primary flex-grow-1">Filtrar</button>
                @if($search || $status !== 'all')
                    <a href="{{ route('admin.pillars.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- LISTADO -->
<div class="admin-card">
    <div class="admin-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h3 class="admin-card-title mb-0">
            <i class="fa fa-list-alt text-primary" aria-hidden="true"></i>
            Pilares Registrados ({{ $pillars->total() }})
        </h3>
        <span class="text-muted small">
            <i class="fa fa-shield text-success me-1" aria-hidden="true"></i>Resguardo histórico activo (SoftDelete)
        </span>
    </div>
    <div class="admin-card-body p-0">
        <div class="table-responsive px-3 py-2">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 75px;">Orden</th>
                        <th>Pilar / Comité</th>
                        <th style="min-width: 260px;">Descripción</th>
                        <th>Estado</th>
                        <th class="text-end" style="min-width: 170px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $pillarIconMap = [
                            'diagram-3' => 'fa-sitemap',
                            'shield-check' => 'fa-shield',
                            'people' => 'fa-users',
                            'tree' => 'fa-tree',
                            'bank' => 'fa-university',
                            'compass' => 'fa-compass',
                            'music-note-beamed' => 'fa-music',
                            'book' => 'fa-book',
                        ];
                    @endphp
                    @forelse($pillars as $pillar)
                        @php
                            $rawIcon = $pillar->icon ?? '';
                            $faPillarIcon = str_starts_with($rawIcon, 'fa-')
                                ? $rawIcon
                                : ($pillarIconMap[preg_replace('/^bi-/', '', $rawIcon)] ?? 'fa-sitemap');
                        @endphp
                        <tr class="{{ $pillar->trashed() ? 'bg-light opacity-75' : '' }}">
                            <td class="text-center">
                                <span class="badge bg-secondary-subtle text-dark font-monospace">#{{ $pillar->sort_order }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-light border" style="width: 36px; height: 36px;">
                                        <i class="fa {{ $faPillarIcon }} text-primary" aria-hidden="true"></i>
                                    </span>
                                    <span class="fw-bold text-dark">{{ $pillar->title }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="small text-muted">{{ \Illuminate\Support\Str::limit($pillar->description, 110) }}</div>
                            </td>
                            <td>
                                @if($pillar->trashed())
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Inactivo (Papelera)</span>
                                @elseif($pillar->is_visible)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Visible</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Oculto</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1 align-items-center">
                                    @if(!$pillar->trashed())
                                        <form action="{{ route('admin.pillars.toggle-visibility', $pillar->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm {{ $pillar->is_visible ? 'btn-outline-warning' : 'btn-outline-success' }}" title="{{ $pillar->is_visible ? 'Ocultar pilar' : 'Hacer visible' }}" aria-label="{{ $pillar->is_visible ? 'Ocultar pilar' : 'Hacer visible' }}">
                                                <i class="fa {{ $pillar->is_visible ? 'fa-eye-slash' : 'fa-eye' }}" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                        <a href="{{ route('admin.pillars.edit', $pillar->id) }}" class="btn btn-sm btn-outline-primary" title="Editar pilar" aria-label="Editar pilar">
                                            <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
                                        </a>
                                        <form action="{{ route('admin.pillars.destroy', $pillar) }}" method="POST" class="d-inline js-confirm-delete" data-confirm-title="¿Inactivar pilar?" data-confirm-text="El pilar '{{ $pillar->title }}' se archivará mediante SoftDelete.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Inactivar pilar" aria-label="Inactivar pilar">
                                                <i class="fa fa-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.pillars.restore', $pillar->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-success" title="Restaurar pilar">
                                                <i class="fa fa-undo me-1" aria-hidden="true"></i>Restaurar
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fa fa-th-large fs-1 d-block mb-2" aria-hidden="true"></i>
                                No hay pilares registrados aún. Puedes crear el primero con el botón <strong>Nuevo Pilar Organizativo</strong>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pillars->hasPages())
            <div class="px-3 py-3 border-top">
                {{ $pillars->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
