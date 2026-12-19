@extends('layouts.admin')

@section('title', 'Trazabilidad y Auditoría de Cambios')

@section('content')
<div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge-role badge-role-superadmin" style="font-size: 0.72rem; padding: 3px 10px;">
                <i class="fa fa-shield" aria-hidden="true"></i> Módulo Exclusivo
            </span>
            <span class="text-muted small">&bull; Super Administrador ("Ve Todo")</span>
        </div>
        <h2 class="h3 fw-bold text-dark mb-1">Bitácora de Auditoría y Trazabilidad de Cambios</h2>
        <p class="text-muted small mb-0">
            Registro inmutable de todas las acciones efectuadas en la plataforma: creación, edición, cambios de visibilidad e inactivaciones.
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.audit.logins') }}" class="btn btn-admin-outline">
            <i class="fa fa-key me-1" aria-hidden="true"></i> Ver Inicios de Sesión
        </a>
    </div>
</div>

<!-- FILTROS DE AUDITORÍA -->
<div class="admin-card mb-4">
    <div class="admin-card-body py-3">
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="{{ route('admin.audit.index') }}" class="btn btn-sm {{ !$stateGroup ? 'btn-admin-primary' : 'btn-admin-outline' }}">
                <i class="fa fa-list-ul me-1" aria-hidden="true"></i> Todos
            </a>
            <a href="{{ route('admin.audit.index', ['state_group' => 'published']) }}" class="btn btn-sm {{ $stateGroup === 'published' ? 'btn-admin-primary' : 'btn-admin-outline' }}">
                <i class="fa fa-plus-circle me-1" aria-hidden="true"></i> Publicados / Creados
            </a>
            <a href="{{ route('admin.audit.index', ['state_group' => 'activated']) }}" class="btn btn-sm {{ $stateGroup === 'activated' ? 'btn-admin-primary' : 'btn-admin-outline' }}">
                <i class="fa fa-eye me-1" aria-hidden="true"></i> Activados / Visibles
            </a>
            <a href="{{ route('admin.audit.index', ['state_group' => 'inactivated']) }}" class="btn btn-sm {{ $stateGroup === 'inactivated' ? 'btn-admin-primary' : 'btn-admin-outline' }}">
                <i class="fa fa-eye-slash me-1" aria-hidden="true"></i> Inactivados / Ocultos
            </a>
            <a href="{{ route('admin.audit.index', ['state_group' => 'updated']) }}" class="btn btn-sm {{ $stateGroup === 'updated' ? 'btn-admin-primary' : 'btn-admin-outline' }}">
                <i class="fa fa-pencil-square-o me-1" aria-hidden="true"></i> Actualizados
            </a>
        </div>
        <form method="GET" action="{{ route('admin.audit.index') }}" class="row g-2 align-items-center">
            @if($stateGroup)
                <input type="hidden" name="state_group" value="{{ $stateGroup }}">
            @endif
            <div class="col-12 col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fa fa-search text-muted" aria-hidden="true"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Buscar por quien publica, IP, navegador o elemento..." value="{{ $search }}">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="action" class="form-select">
                    <option value="">Todas las acciones...</option>
                    @foreach($actionTypes as $act)
                        <option value="{{ $act }}" {{ $action === $act ? 'selected' : '' }}>
                            {{ $act }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="entity_type" class="form-select">
                    <option value="">Todas las entidades...</option>
                    @foreach($entityTypes as $ent)
                        <option value="{{ $ent }}" {{ $entityType === $ent ? 'selected' : '' }}>
                            {{ $ent }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-admin-primary flex-grow-1">Filtrar</button>
                @if($search || $action || $entityType || $stateGroup)
                    <a href="{{ route('admin.audit.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- TABLA DE TRAZABILIDAD -->
<div class="admin-card">
    <div class="admin-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h3 class="admin-card-title mb-0">
            <i class="fa fa-history text-primary" aria-hidden="true"></i>
            Registros de Auditoría del Sistema ({{ $logs->total() }})
        </h3>
        <span class="text-muted small">
            <i class="fa fa-lock text-warning me-1" aria-hidden="true"></i>Quién publica, cuándo, qué activa/inactiva y desde dónde
        </span>
    </div>
    <div class="admin-card-body p-0">
        <div class="table-responsive px-3 py-2">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="min-width: 160px;">Cuándo Publica</th>
                        <th style="min-width: 170px;">Quién Publica</th>
                        <th>Estado / Acción</th>
                        <th>Contenido Afectado</th>
                        <th style="min-width: 240px;">Qué Publica / Activa / Inactiva</th>
                        <th style="min-width: 195px;">Desde Dónde lo Hace</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        @php
                            $props = $log->properties ?? [];
                            $origin = is_array($props['origin'] ?? null) ? $props['origin'] : [];
                            $deviceLabel = $origin['device'] ?? \App\Services\AuditService::describeUserAgent($log->user_agent);
                            $originRoute = $origin['route'] ?? null;
                            $isHiddenState = str_contains($log->action, 'inactivar') || str_contains(strtolower($log->description), 'oculto') || (($props['is_visible'] ?? null) === false);
                            $isActiveState = str_contains($log->action, 'restaurar') || str_contains(strtolower($log->description), 'visible') || (($props['is_visible'] ?? null) === true);

                            $stateLabel = match(true) {
                                str_contains($log->action, 'inactivar') => 'Inactivado',
                                str_contains($log->action, 'restaurar') => 'Activado / Restaurado',
                                str_contains($log->action, 'visibilidad') && $isHiddenState => 'Inactivado (Oculto)',
                                str_contains($log->action, 'visibilidad') && $isActiveState => 'Activado (Visible)',
                                str_contains($log->action, 'crear') => 'Publicado / Creado',
                                str_contains($log->action, 'actualizar') => 'Editado / Actualizado',
                                str_contains($log->action, 'login') => 'Inicio de Sesión',
                                default => $log->action,
                            };

                            $actionBadge = match(true) {
                                str_contains($log->action, 'inactivar') || (str_contains($log->action, 'visibilidad') && $isHiddenState) => 'bg-danger-subtle text-danger border-danger-subtle',
                                str_contains($log->action, 'crear') => 'bg-success-subtle text-success border-success-subtle',
                                str_contains($log->action, 'restaurar') || (str_contains($log->action, 'visibilidad') && $isActiveState) => 'bg-info-subtle text-info border-info-subtle',
                                str_contains($log->action, 'actualizar') => 'bg-primary-subtle text-primary border-primary-subtle',
                                str_contains($log->action, 'login') => 'bg-secondary-subtle text-dark border-secondary-subtle',
                                default => 'bg-light text-dark border'
                            };
                        @endphp
                        <tr>
                            <td>
                                <div class="fw-semibold text-dark small">
                                    <i class="fa fa-calendar me-1 text-muted" aria-hidden="true"></i>{{ $log->created_at->format('d/m/Y') }}
                                </div>
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    <i class="fa fa-clock-o me-1" aria-hidden="true"></i>{{ $log->created_at->format('H:i:s') }} &bull; {{ $log->created_at->diffForHumans() }}
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $log->user_name }}</div>
                                @if($log->user?->email)
                                    <div class="text-muted text-truncate" style="font-size: 0.72rem; max-width: 165px;" title="{{ $log->user->email }}">
                                        {{ $log->user->email }}
                                    </div>
                                @endif
                                <span class="badge bg-secondary-subtle text-secondary mt-1" style="font-size: 0.7rem;">
                                    {{ $log->user_role }}
                                </span>
                            </td>
                            <td>
                                <span class="badge border {{ $actionBadge }}" style="font-size: 0.74rem;">
                                    {{ $stateLabel }}
                                </span>
                                <div class="text-muted mt-1" style="font-size: 0.68rem;">
                                    <code>{{ $log->action }}</code>
                                </div>
                            </td>
                            <td>
                                @if($log->entity_type)
                                    <div class="small fw-semibold text-dark">{{ $log->entity_type }}</div>
                                    @if($log->entity_title)
                                        <div class="text-muted text-truncate" style="font-size: 0.75rem; max-width: 180px;" title="{{ $log->entity_title }}">
                                            #{{ $log->entity_id }}: {{ $log->entity_title }}
                                        </div>
                                    @endif
                                @else
                                    <span class="text-muted small">Global</span>
                                @endif
                            </td>
                            <td>
                                <div class="small text-dark">{{ $log->description }}</div>
                                @if(!empty($log->properties))
                                    <details class="mt-1">
                                        <summary class="text-muted small" style="cursor: pointer; font-size: 0.72rem;">
                                            <i class="fa fa-code me-1" aria-hidden="true"></i>Ver metadatos / propiedades
                                        </summary>
                                        <pre class="bg-light p-2 rounded-2 mt-1 mb-0 border small text-dark" style="font-size: 0.7rem; max-width: 380px; overflow-x: auto;">{{ json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                    </details>
                                @endif
                            </td>
                            <td>
                                <div class="small fw-semibold text-dark">
                                    <i class="fa fa-server me-1 text-primary" aria-hidden="true"></i>{{ $log->ip_address }}
                                </div>
                                <div class="text-dark" style="font-size: 0.73rem;">
                                    <i class="fa fa-laptop me-1 text-muted" aria-hidden="true"></i>{{ $deviceLabel }}
                                </div>
                                @if($originRoute)
                                    <div class="text-muted text-truncate" style="font-size: 0.69rem; max-width: 190px;" title="{{ $origin['url'] ?? $originRoute }}">
                                        <i class="fa fa-map-signs me-1" aria-hidden="true"></i>{{ $originRoute }}
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fa fa-ban fs-1 d-block mb-2" aria-hidden="true"></i>
                                No se encontraron registros de auditoría con los criterios especificados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="px-3 py-3 border-top">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
