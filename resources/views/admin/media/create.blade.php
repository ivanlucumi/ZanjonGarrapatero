@extends('layouts.admin')

@php
    $activeType = old('type', $defaultType ?? 'image');
    $isLockedType = in_array($defaultType ?? null, ['image', 'video'], true);
    $isVideoForm = $activeType === 'video';
    $formTitle = $isLockedType
        ? ($isVideoForm ? 'Publicar Nuevo Video Comunitario' : 'Subir Nueva Fotografía a Galería')
        : 'Registrar Fotografía o Video Comunitario';
    $backUrl = $isLockedType
        ? route('admin.media.index', ['type' => $activeType])
        : route('admin.media.index');
@endphp

@section('title', $formTitle)

@section('content')
<div class="admin-form-container">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <a href="{{ $backUrl }}" class="btn btn-sm btn-outline-secondary mb-2">
                <i class="fa fa-arrow-left me-1" aria-hidden="true"></i> Volver a {{ $isLockedType ? ($isVideoForm ? 'Videos Comunitarios' : 'Galería Fotográfica') : 'Multimedia' }}
            </a>
            <h2 class="h3 fw-bold text-dark mb-1">{{ $formTitle }}</h2>
            <p class="text-muted small mb-0">
                @if($isLockedType && $isVideoForm)
                    Formulario exclusivo para publicar videos (archivo MP4/WebM o enlace de YouTube/Vimeo).
                @elseif($isLockedType && !$isVideoForm)
                    Formulario exclusivo para subir fotografías de la galería institucional.
                @else
                    Alimenta las secciones de Galería fotográfica y Videos territoriales del portal oficial.
                @endif
            </p>
        </div>
    </div>

    <form action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- 1. DEFINICIÓN Y CLASIFICACIÓN --}}
        <x-admin.form-card title="Clasificación del Medio" icon="{{ $isVideoForm ? 'fa-video-camera' : 'fa-picture-o' }}" kicker="01 · Tipo & Categoría">
            <div class="row g-3">
                <div class="{{ $isLockedType ? 'col-md-12' : 'col-md-8' }}">
                    <x-admin.input name="title" label="Título del Contenido" icon="fa-font" placeholder="{{ $isVideoForm ? 'Ej. Encuentro Comunitario de Saberes Ancestrales' : 'Ej. Cosecha Tradicional de Cacao en la Vereda El Zanjón' }}" required />
                </div>
                @if($isLockedType)
                    <input type="hidden" name="type" value="{{ $activeType }}">
                @else
                    <div class="col-md-4">
                        <x-admin.select name="type" label="Tipo de Medio" icon="fa-video-camera" required>
                            <option value="image" {{ $activeType === 'image' ? 'selected' : '' }}>Fotografía (Galería)</option>
                            <option value="video" {{ $activeType === 'video' ? 'selected' : '' }}>Video Territorial (YouTube/MP4)</option>
                        </x-admin.select>
                    </div>
                @endif
                <div class="{{ ($isLockedType && !$isVideoForm) ? 'col-md-12' : 'col-md-6' }}">
                    <x-admin.select name="category" label="Categoría Temática" icon="fa-folder-o" required>
                        <option value="Territorio" {{ old('category') == 'Territorio' ? 'selected' : '' }}>Territorio y Paisajes</option>
                        <option value="Cultura" {{ old('category') == 'Cultura' ? 'selected' : '' }}>Cultura, Danza y Música</option>
                        <option value="Comunidad" {{ old('category') == 'Comunidad' ? 'selected' : '' }}>Vida Comunitaria y Familias</option>
                        <option value="Asambleas" {{ old('category') == 'Asambleas' ? 'selected' : '' }}>Asambleas y Encuentros</option>
                        <option value="Producción" {{ old('category') == 'Producción' ? 'selected' : '' }}>Agricultura y Saberes</option>
                    </x-admin.select>
                </div>
                @if(!$isLockedType || $isVideoForm)
                    <div class="col-md-6">
                        <x-admin.input name="duration" label="Duración del Video" icon="fa-clock-o" placeholder="Ej. 4:15 min" />
                    </div>
                @endif
            </div>
        </x-admin.form-card>

        {{-- 2. ARCHIVOS MULTIMEDIA --}}
        <x-admin.form-card title="{{ $isVideoForm ? 'Archivo de Video o Enlace YouTube / Vimeo' : 'Archivo Fotográfico o Enlace' }}" icon="fa-cloud-upload" kicker="02 · Carga & Enlace">
            <div class="row g-3">
                @if(!$isLockedType || !$isVideoForm)
                    <div class="{{ $isLockedType ? 'col-12' : 'col-md-6' }}">
                        <x-admin.dropzone name="image_file" label="Subir Fotografía (WebP Automático)" accept="image/*" badge="Nitidez optimizada • Máx 10 MB" />
                    </div>
                @endif
                @if(!$isLockedType || $isVideoForm)
                    <div class="{{ $isLockedType ? 'col-12' : 'col-md-6' }}">
                        <x-admin.dropzone name="video_file" label="Subir Video Directo (MP4 / WebM)" accept="video/mp4,video/webm,video/ogg,video/quicktime" badge="Límite estricto: 50 MB" />
                    </div>
                @endif
                <div class="col-12">
                    <x-admin.input name="file_url" label="{{ $isVideoForm ? 'O bien, enlace URL de video (YouTube, Vimeo o MP4)' : 'O bien, enlace URL externo de imagen' }}" icon="fa-link" placeholder="{{ $isVideoForm ? 'https://www.youtube.com/watch?v=... o https://vimeo.com/...' : 'https://ejemplo.com/fotografia.jpg' }}" />
                </div>
                @if(!$isLockedType || $isVideoForm)
                    <div class="col-md-7">
                        <x-admin.dropzone name="thumbnail_file" label="Portada de Respaldo Opcional (Videos)" accept="image/*" badge="Opcional • Los videos se reproducen automáticamente en silencio" />
                    </div>
                    <div class="col-md-5">
                        <x-admin.input name="thumbnail_url" label="O enlace URL de portada (Opcional)" icon="fa-link" placeholder="https://ejemplo.com/miniaturas/portada.jpg" />
                    </div>
                @endif
                <div class="col-12">
                    <x-admin.textarea name="caption" label="Pie de Foto / Reseña Descriptiva" placeholder="Contexto de la toma, autor de la fotografía o testimonio comunitario..." rows="3" />
                </div>
                <div class="col-12">
                    <div class="alert alert-success-subtle border border-success-subtle small mb-0">
                        <i class="fa fa-bolt text-success me-1" aria-hidden="true"></i>
                        Al guardar con el archivo o enlace, el contenido se <strong>publicará automáticamente</strong> en el portal.
                    </div>
                </div>
            </div>
        </x-admin.form-card>

        <x-admin.actions cancelUrl="{{ $backUrl }}" submitText="{{ $isLockedType ? ($isVideoForm ? 'Publicar Video' : 'Publicar Fotografía') : 'Publicar Multimedia' }}" icon="fa-check-circle-o" />
    </form>
</div>
@endsection
