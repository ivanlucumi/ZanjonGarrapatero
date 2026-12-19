@extends('layouts.admin')

@section('title', 'Editar Pilar Organizativo')

@section('content')
<div class="admin-form-container">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <a href="{{ route('admin.pillars.index') }}" class="btn btn-sm btn-outline-secondary mb-2">
                <i class="fa fa-arrow-left me-1" aria-hidden="true"></i> Volver a ¿Cómo nos organizamos?
            </a>
            <h2 class="h3 fw-bold text-dark mb-1">Editar: {{ $pillar->title }}</h2>
            <p class="text-muted small mb-0">Toda modificación quedará registrada con fecha, usuario e IP en la bitácora de auditoría.</p>
        </div>
    </div>

    <form action="{{ route('admin.pillars.update', $pillar->id) }}" method="POST">
        @csrf
        @method('PUT')

        <x-admin.form-card title="Información del Pilar o Comité" icon="fa-th-large" kicker="01 · Estructura Organizativa">
            <div class="row g-3">
                <div class="col-md-6">
                    <x-admin.input name="title" label="Nombre del Pilar o Comité" icon="fa-font" :value="$pillar->title" required />
                </div>
                <div class="col-md-4">
                    <x-admin.select name="icon" label="Ícono Representativo" icon="fa-star" required>
                        @foreach(\App\Models\OrganizationPillar::AVAILABLE_ICONS as $iconClass => $iconLabel)
                            <option value="{{ $iconClass }}" {{ old('icon', $pillar->icon) === $iconClass ? 'selected' : '' }}>{{ $iconLabel }}</option>
                        @endforeach
                    </x-admin.select>
                </div>
                <div class="col-md-2">
                    <x-admin.input name="sort_order" type="number" label="Orden" icon="fa-sort-numeric-asc" :value="$pillar->sort_order" />
                </div>
                <div class="col-12">
                    <x-admin.textarea name="description" label="Descripción de Funciones" rows="4" required>{{ old('description', $pillar->description) }}</x-admin.textarea>
                </div>
            </div>
        </x-admin.form-card>

        <x-admin.actions cancelUrl="{{ route('admin.pillars.index') }}" submitText="Guardar Cambios" icon="fa-check" />
    </form>
</div>
@endsection
