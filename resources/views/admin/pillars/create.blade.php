@extends('layouts.admin')

@section('title', 'Crear Pilar Organizativo')

@section('content')
<div class="admin-form-container">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <a href="{{ route('admin.pillars.index') }}" class="btn btn-sm btn-outline-secondary mb-2">
                <i class="fa fa-arrow-left me-1" aria-hidden="true"></i> Volver a ¿Cómo nos organizamos?
            </a>
            <h2 class="h3 fw-bold text-dark mb-1">Nuevo Pilar de Organización</h2>
            <p class="text-muted small mb-0">Se mostrará en la sección "¿Cómo nos organizamos?" de la página Nosotros.</p>
        </div>
    </div>

    <form action="{{ route('admin.pillars.store') }}" method="POST">
        @csrf

        <x-admin.form-card title="Información del Pilar o Comité" icon="fa-th-large" kicker="01 · Estructura & Publicación Automática">
            <div class="row g-3">
                <div class="col-md-6">
                    <x-admin.input name="title" label="Nombre del Pilar o Comité" icon="fa-font" placeholder="Ej. Junta de Gobierno, Guardia Cimarrona..." required />
                </div>
                <div class="col-md-4">
                    <x-admin.select name="icon" label="Ícono Representativo" icon="fa-star" required>
                        @foreach(\App\Models\OrganizationPillar::AVAILABLE_ICONS as $iconClass => $iconLabel)
                            <option value="{{ $iconClass }}" {{ old('icon', 'fa-sitemap') === $iconClass ? 'selected' : '' }}>{{ $iconLabel }}</option>
                        @endforeach
                    </x-admin.select>
                </div>
                <div class="col-md-2">
                    <x-admin.input name="sort_order" type="number" label="Orden" icon="fa-sort-numeric-asc" value="0" />
                </div>
                <div class="col-12">
                    <x-admin.textarea name="description" label="Descripción de Funciones" placeholder="Describe brevemente el rol de esta instancia o comité dentro del Consejo Comunitario..." rows="4" required />
                </div>
                <div class="col-12">
                    <div class="alert alert-success-subtle border border-success-subtle small mb-0">
                        <i class="fa fa-bolt text-success me-1" aria-hidden="true"></i>
                        Al guardar, el pilar se <strong>publicará automáticamente</strong> en la sección ¿Cómo nos organizamos?.
                    </div>
                </div>
            </div>
        </x-admin.form-card>

        <x-admin.actions cancelUrl="{{ route('admin.pillars.index') }}" submitText="Publicar Pilar" icon="fa-check-circle-o" />
    </form>
</div>
@endsection
