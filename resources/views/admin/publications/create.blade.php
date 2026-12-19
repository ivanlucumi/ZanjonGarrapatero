@extends('layouts.admin')

@section('title', 'Crear Nueva Publicación')

@section('content')
<div class="admin-form-container">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <a href="{{ route('admin.publications.index') }}" class="btn btn-sm btn-outline-secondary mb-2">
                <i class="fa fa-arrow-left me-1" aria-hidden="true"></i> Volver a Publicaciones
            </a>
            <h2 class="h3 fw-bold text-dark mb-1">Redactar Noticia o Comunicado Territorial</h2>
            <p class="text-muted small mb-0">Esta información alimentará la sección de Actualidad del portal público.</p>
        </div>
    </div>

    <form action="{{ route('admin.publications.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- 1. INFORMACIÓN Y TEXTO --}}
        <x-admin.form-card title="Contenido de la Publicación" icon="fa-newspaper-o" kicker="01 · Redacción & Categoría">
            <div class="row g-3">
                <div class="col-md-8">
                    <x-admin.input name="title" label="Título del Artículo" icon="fa-header" placeholder="Ej. Convocatoria a la Gran Asamblea Extraordinaria de Comuneros" required />
                </div>
                <div class="col-md-4">
                    <x-admin.select name="category" label="Categoría" icon="fa-tag" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->name }}" {{ old('category') == $cat->name ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </x-admin.select>
                    <div class="mt-1 text-end">
                        <a href="{{ route('admin.publication-categories.index') }}" class="small text-decoration-none">
                            <i class="fa fa-plus-circle me-1" aria-hidden="true"></i>Crear o gestionar categorías
                        </a>
                    </div>
                </div>
                <div class="col-12">
                    <x-admin.input name="summary" label="Resumen Ejecutivo (Bajada)" icon="fa-quote-left" placeholder="Breve introducción para las tarjetas destacadas del portal (máx 300 caracteres)" />
                </div>
                <div class="col-12">
                    <x-admin.textarea name="content" label="Cuerpo Completo del Artículo" placeholder="Desarrollo completo de la noticia, acuerdos, declaraciones comunitarias..." rows="8" required />
                </div>
            </div>
        </x-admin.form-card>

        {{-- 2. MULTIMEDIA Y ANEXOS --}}
        <x-admin.form-card title="Multimedia, Anexos y Visibilidad" icon="fa-paperclip" kicker="02 · Archivos & Difusión">
            <div class="row g-3">
                <div class="col-md-7">
                    <x-admin.dropzone name="image_file" label="Imagen de Portada" accept="image/*" badge="Optimización WebP automática • Máx 10 MB" />
                </div>
                <div class="col-md-5">
                    <x-admin.input name="image_url" label="O bien, URL de imagen externa" icon="fa-link" placeholder="https://ejemplo.com/imagenes/asamblea.jpg" />
                </div>
                <div class="col-12">
                    <x-admin.dropzone name="attachment_file" label="Documento Anexo en PDF o Word (Opcional)" accept=".pdf,.doc,.docx,.xls,.xlsx,.zip" badge="Resolución, acta o comunicado oficial • Máx 20 MB" />
                </div>
                <div class="col-md-4">
                    <label for="active_from" class="form-label fw-bold small text-dark">Visible Desde (Fecha)</label>
                    <input type="datetime-local" name="active_from" id="active_from" class="form-control rounded-3" value="{{ old('active_from', now()->format('Y-m-d\TH:i')) }}">
                </div>
                <div class="col-md-4" id="pubEndsAtWrap">
                    <label for="active_until" class="form-label fw-bold small text-dark">Visible Hasta (Opcional)</label>
                    <input type="datetime-local" name="active_until" id="active_until" class="form-control rounded-3" value="{{ old('active_until') }}">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <div class="w-100">
                        <x-admin.switch name="is_unlimited" label="Mostrar ilimitadamente" description="Sin fecha límite de vencimiento." :checked="true" />
                    </div>
                </div>
                <div class="col-12">
                    <div class="alert alert-success-subtle border border-success-subtle small mb-0">
                        <i class="fa fa-bolt text-success me-1" aria-hidden="true"></i>
                        Al guardar, la publicación se <strong>publicará automáticamente</strong> según su fecha de inicio y vigencia.
                    </div>
                </div>
            </div>
        </x-admin.form-card>

        <x-admin.actions cancelUrl="{{ route('admin.publications.index') }}" submitText="Guardar y Publicar" icon="fa-paper-plane-o" />
    </form>
</div>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const unlimitedInput = document.querySelector('input[name="is_unlimited"][type="checkbox"]');
        const activeUntilInput = document.getElementById('active_until');
        const wrap = document.getElementById('pubEndsAtWrap');
        const sync = () => {
            if (!unlimitedInput || !activeUntilInput || !wrap) return;
            const isUnlimited = unlimitedInput.checked;
            activeUntilInput.disabled = isUnlimited;
            if (isUnlimited) activeUntilInput.value = '';
            wrap.style.opacity = isUnlimited ? '0.5' : '1';
        };
        unlimitedInput?.addEventListener('change', sync);
        sync();
    });
</script>
@endpush
@endsection
