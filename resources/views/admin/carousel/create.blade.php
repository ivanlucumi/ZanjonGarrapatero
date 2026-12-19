@extends('layouts.admin')

@section('title', 'Crear Diapositiva del Carrusel')

@section('content')
<div class="admin-form-container">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <a href="{{ route('admin.carousel.index') }}" class="btn btn-sm btn-outline-secondary mb-2">
                <i class="fa fa-arrow-left me-1" aria-hidden="true"></i> Volver al Carrusel
            </a>
            <h2 class="h3 fw-bold text-dark mb-1">Nueva Diapositiva de Portada</h2>
            <p class="text-muted small mb-0">Configura la proyección multimedia y los textos que verán los usuarios en la página de inicio.</p>
        </div>
    </div>

    <form action="{{ route('admin.carousel.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- 1. CONTENIDO Y TEXTOS PRINCIPALES --}}
        <x-admin.form-card title="Contenido y Textos Principales" icon="fa-id-card-o" kicker="01 · Portada & Titulares">
            <div class="row g-3">
                <div class="col-md-8">
                    <x-admin.input name="title" label="Título Principal (H1/H2)" icon="fa-header" placeholder="Ej. Territorio que se reconoce, comunidad que avanza." required />
                </div>
                <div class="col-md-4">
                    <x-admin.select name="type" label="Tipo de Diapositiva" icon="fa-film" required>
                        <option value="image" {{ old('type') == 'image' ? 'selected' : '' }}>Foto / Imagen de Fondo</option>
                        <option value="video" {{ old('type') == 'video' ? 'selected' : '' }}>Video en Proyección</option>
                        <option value="none" {{ old('type') == 'none' ? 'selected' : '' }}>Editorial (Sin fondo)</option>
                    </x-admin.select>
                </div>
                <div class="col-md-12">
                    <x-admin.input name="badge_text" label="Texto de la Píldora Superior" icon="fa-tag" placeholder="Ej. Proyección · Imagen del Territorio" />
                </div>
                <div class="col-12">
                    <x-admin.textarea name="subtitle" label="Párrafo Descriptivo / Subtítulo" placeholder="Una presencia digital soberana para conectar memoria, organización, cultura y participación comunitaria..." rows="3" />
                </div>
                <div class="col-md-4">
                    <x-admin.input name="starts_at" type="date" label="Fecha de Inicio (Define el orden)" icon="fa-calendar-o" :value="now()->toDateString()" />
                </div>
                <div class="col-md-4" id="carouselEndsAtWrap">
                    <x-admin.input name="ends_at" type="date" label="Fecha de Fin (Vigencia hasta)" icon="fa-calendar-times-o" />
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <div class="w-100">
                        <x-admin.switch name="is_unlimited" label="Mostrar ilimitadamente" description="Sin fecha límite de vencimiento." :checked="true" />
                    </div>
                </div>
            </div>
        </x-admin.form-card>

        {{-- 2. RECURSOS MULTIMEDIA --}}
        <x-admin.form-card title="Recurso Multimedia y Proyección" icon="fa-video-camera" kicker="02 · Medios & Publicación Automática">
            <div class="row g-3">
                <div class="col-md-7">
                    <x-admin.dropzone name="media_file" label="Subir Archivo Multimedia (Foto o Video)" accept="image/*,video/mp4,video/webm,video/ogg" badge="Imágenes WebP auto-optimizadas • Videos máx 50 MB" />
                </div>
                <div class="col-md-5">
                    <x-admin.input name="media_url" label="O enlace URL de recurso externo" icon="fa-link" placeholder="https://ejemplo.com/media/fondo.webp" />
                    <x-admin.input name="projection_title" label="Título para Modal de Pantalla Completa" icon="fa-arrows-alt" placeholder="Ej. Paisaje y Cuencas Ancestrales" class="mt-2" />
                </div>
                <div class="col-md-7" id="carouselPosterFileWrap">
                    <x-admin.dropzone name="poster_file" label="Portada de Respaldo Opcional (Videos)" accept="image/*" badge="Opcional • Los videos se reproducen automáticamente en silencio" />
                </div>
                <div class="col-md-5" id="carouselPosterUrlWrap">
                    <x-admin.input name="poster_url" label="O enlace URL de portada (Opcional)" icon="fa-link" placeholder="https://ejemplo.com/media/poster.jpg" />
                </div>
                <div class="col-12">
                    <div class="alert alert-success-subtle border border-success-subtle small mb-0">
                        <i class="fa fa-bolt text-success me-1" aria-hidden="true"></i>
                        Al guardar con el archivo o enlace, la diapositiva se <strong>publicará automáticamente</strong> en el carrusel según su fecha de inicio y vigencia.
                    </div>
                </div>
            </div>
        </x-admin.form-card>

        <x-admin.actions cancelUrl="{{ route('admin.carousel.index') }}" submitText="Publicar en Carrusel" icon="fa-check-circle-o" />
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
