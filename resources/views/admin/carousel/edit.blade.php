@extends('layouts.admin')

@section('title', 'Editar Diapositiva del Carrusel')

@section('content')
<div class="admin-form-container">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <a href="{{ route('admin.carousel.index') }}" class="btn btn-sm btn-outline-secondary mb-2">
                <i class="fa fa-arrow-left me-1" aria-hidden="true"></i> Volver al Carrusel
            </a>
            <h2 class="h3 fw-bold text-dark mb-1">Editar: {{ $slide->title }}</h2>
            <p class="text-muted small mb-0">Toda modificación quedará registrada con fecha, usuario e IP en la bitácora de auditoría.</p>
        </div>
        @if($slide->trashed())
            <span class="badge bg-danger-subtle text-danger border border-danger px-3 py-2 rounded-pill">
                <i class="fa fa-archive me-1" aria-hidden="true"></i> En papelera / Histórico (Inactivo)
            </span>
        @endif
    </div>

    <form action="{{ route('admin.carousel.update', $slide->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- 1. CONTENIDO Y TEXTOS PRINCIPALES --}}
        <x-admin.form-card title="Contenido y Textos Principales" icon="fa-id-card-o" kicker="01 · Portada & Titulares">
            <div class="row g-3">
                <div class="col-md-8">
                    <x-admin.input name="title" label="Título Principal (H1/H2)" icon="fa-header" :value="$slide->title" required />
                </div>
                <div class="col-md-4">
                    <x-admin.select name="type" label="Tipo de Diapositiva" icon="fa-film" required>
                        <option value="image" {{ old('type', $slide->type) == 'image' ? 'selected' : '' }}>Foto / Imagen de Fondo</option>
                        <option value="video" {{ old('type', $slide->type) == 'video' ? 'selected' : '' }}>Video en Proyección</option>
                        <option value="none" {{ old('type', $slide->type) == 'none' ? 'selected' : '' }}>Editorial (Sin fondo)</option>
                    </x-admin.select>
                </div>
                <div class="col-md-12">
                    <x-admin.input name="badge_text" label="Texto de la Píldora Superior" icon="fa-tag" :value="$slide->badge_text" />
                </div>
                <div class="col-12">
                    <x-admin.textarea name="subtitle" label="Párrafo Descriptivo / Subtítulo" rows="3">{{ old('subtitle', $slide->subtitle) }}</x-admin.textarea>
                </div>
                <div class="col-md-4">
                    <x-admin.input name="starts_at" type="date" label="Fecha de Inicio (Define el orden)" icon="fa-calendar-o" :value="$slide->starts_at?->toDateString() ?? $slide->created_at?->toDateString()" />
                </div>
                <div class="col-md-4" id="carouselEndsAtWrap">
                    <x-admin.input name="ends_at" type="date" label="Fecha de Fin (Vigencia hasta)" icon="fa-calendar-times-o" :value="$slide->ends_at?->toDateString()" />
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <div class="w-100">
                        <x-admin.switch name="is_unlimited" label="Mostrar ilimitadamente" description="Sin fecha límite de vencimiento." :checked="$slide->is_unlimited ?? true" />
                    </div>
                </div>
            </div>
        </x-admin.form-card>

        {{-- 2. RECURSOS MULTIMEDIA --}}
        <x-admin.form-card title="Recurso Multimedia y Proyección" icon="fa-video-camera" kicker="02 · Medios & Publicación Automática">
            <div class="row g-3">
                <div class="col-md-7">
                    <x-admin.dropzone name="media_file" label="Reemplazar Archivo Multimedia (Opcional)" accept="image/*,video/mp4,video/webm,video/ogg" badge="Imágenes WebP auto-optimizadas • Videos máx 50 MB" />
                </div>
                <div class="col-md-5">
                    <x-admin.input name="media_url" label="O enlace URL de recurso" icon="fa-link" :value="$slide->media_url" />
                    @if($slide->media_url)
                        <div class="small text-muted mt-1 text-truncate">
                            <span class="fw-semibold">Recurso actual:</span> <code>{{ $slide->media_url }}</code>
                        </div>
                    @endif
                    <x-admin.input name="projection_title" label="Título para Modal de Pantalla Completa" icon="fa-arrows-alt" :value="$slide->projection_title" class="mt-2" />
                </div>
                <div class="col-md-7" id="carouselPosterFileWrap">
                    <x-admin.dropzone name="poster_file" label="Portada de Respaldo Opcional (Videos)" accept="image/*" badge="Opcional • Los videos se reproducen automáticamente en silencio" />
                </div>
                <div class="col-md-5" id="carouselPosterUrlWrap">
                    <x-admin.input name="poster_url" label="O enlace URL de portada (Opcional)" icon="fa-link" :value="$slide->poster_url" />
                    @if($slide->poster_url)
                        <div class="small text-muted mt-1 text-truncate">
                            <span class="fw-semibold">Poster actual:</span> <code>{{ $slide->poster_url }}</code>
                        </div>
                    @endif
                </div>
            </div>
        </x-admin.form-card>

        <x-admin.actions cancelUrl="{{ route('admin.carousel.index') }}" submitText="Guardar Cambios" icon="fa-check" />
    </form>
</div>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const unlimitedInput = document.querySelector('input[name="is_unlimited"][type="checkbox"]');
        const endsAtInput = document.querySelector('input[name="ends_at"]');
        const endsAtWrap = document.getElementById('carouselEndsAtWrap');
        const syncSchedule = () => {
            if (!unlimitedInput || !endsAtInput || !endsAtWrap) return;
            const isUnlimited = unlimitedInput.checked;
            endsAtInput.disabled = isUnlimited;
            endsAtWrap.style.opacity = isUnlimited ? '0.5' : '1';
        };
        unlimitedInput?.addEventListener('change', syncSchedule);
        syncSchedule();

        const typeSelect = document.querySelector('select[name="type"]');
        const posterFileWrap = document.getElementById('carouselPosterFileWrap');
        const posterUrlWrap = document.getElementById('carouselPosterUrlWrap');
        const syncPosterVisibility = () => {
            const isVideo = typeSelect?.value === 'video';
            if (posterFileWrap) posterFileWrap.classList.toggle('d-none', !isVideo);
            if (posterUrlWrap) posterUrlWrap.classList.toggle('d-none', !isVideo);
        };
        typeSelect?.addEventListener('change', syncPosterVisibility);
        syncPosterVisibility();
    });
</script>
@endpush
@endsection
