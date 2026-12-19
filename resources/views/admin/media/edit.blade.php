@extends('layouts.admin')

@php
    $isVideoItem = $item->type === 'video';
    $backMediaUrl = route('admin.media.index', ['type' => $item->type]);
@endphp

@section('title', $isVideoItem ? 'Editar Video Comunitario' : 'Editar Fotografía de Galería')

@section('content')
<div class="admin-form-container">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <a href="{{ $backMediaUrl }}" class="btn btn-sm btn-outline-secondary mb-2">
                <i class="fa fa-arrow-left me-1" aria-hidden="true"></i> Volver a {{ $isVideoItem ? 'Videos Comunitarios' : 'Galería Fotográfica' }}
            </a>
            <h2 class="h3 fw-bold text-dark mb-1">Editar {{ $isVideoItem ? 'Video' : 'Fotografía' }}: {{ $item->title }}</h2>
            <p class="text-muted small mb-0">Toda modificación quedará registrada con fecha, usuario, estado e IP en la bitácora de auditoría.</p>
        </div>
        @if($item->trashed())
            <span class="badge bg-danger-subtle text-danger border border-danger px-3 py-2 rounded-pill">
                <i class="fa fa-archive me-1" aria-hidden="true"></i> En papelera / Histórico (Inactivo)
            </span>
        @endif
    </div>

    <form action="{{ route('admin.media.update', $item->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" name="type" value="{{ $item->type }}">

        {{-- 1. DEFINICIÓN Y CLASIFICACIÓN --}}
        <x-admin.form-card title="Clasificación del Medio" icon="{{ $isVideoItem ? 'fa-video-camera' : 'fa-picture-o' }}" kicker="01 · Tipo & Categoría">
            <div class="row g-3">
                <div class="col-12">
                    <x-admin.input name="title" label="Título del Contenido" icon="fa-font" :value="$item->title" required />
                </div>
                <div class="{{ $isVideoItem ? 'col-md-6' : 'col-12' }}">
                    <x-admin.select name="category" label="Categoría Temática" icon="fa-folder-o" required>
                        <option value="Territorio" {{ old('category', $item->category) == 'Territorio' ? 'selected' : '' }}>Territorio y Paisajes</option>
                        <option value="Cultura" {{ old('category', $item->category) == 'Cultura' ? 'selected' : '' }}>Cultura, Danza y Música</option>
                        <option value="Comunidad" {{ old('category', $item->category) == 'Comunidad' ? 'selected' : '' }}>Vida Comunitaria y Familias</option>
                        <option value="Asambleas" {{ old('category', $item->category) == 'Asambleas' ? 'selected' : '' }}>Asambleas y Encuentros</option>
                        <option value="Producción" {{ old('category', $item->category) == 'Producción' ? 'selected' : '' }}>Agricultura y Saberes</option>
                    </x-admin.select>
                </div>
                @if($isVideoItem)
                    <div class="col-md-6">
                        <x-admin.input name="duration" label="Duración (Videos)" icon="fa-clock-o" :value="$item->duration" placeholder="Ej. 4:15 min" />
                    </div>
                @endif
            </div>
        </x-admin.form-card>

        {{-- 2. ARCHIVOS MULTIMEDIA --}}
        <x-admin.form-card title="{{ $isVideoItem ? 'Archivo de Video o Enlace YouTube / Vimeo' : 'Archivo Fotográfico o Enlace' }}" icon="fa-cloud-upload" kicker="02 · Carga & Enlace">
            <div class="row g-3">
                @if($isVideoItem)
                    <div class="col-12">
                        <x-admin.dropzone name="video_file" label="Reemplazar Video Directo (Opcional)" accept="video/mp4,video/webm,video/ogg,video/quicktime" badge="Límite estricto: 50 MB" />
                    </div>
                @else
                    <div class="col-12">
                        <x-admin.dropzone name="image_file" label="Reemplazar Fotografía (Opcional)" accept="image/*" badge="Nitidez optimizada • Máx 10 MB" />
                    </div>
                @endif
                <div class="col-12">
                    <x-admin.input name="file_url" label="{{ $isVideoItem ? 'O bien, URL del Video (YouTube, Vimeo o MP4)' : 'O bien, URL de la Fotografía' }}" icon="fa-link" :value="$item->file_url" />
                    @if($item->file_url)
                        <div class="small text-muted mt-1 text-truncate">
                            <span class="fw-semibold">Recurso actual:</span> <code>{{ $item->file_url }}</code>
                        </div>
                    @endif
                </div>
                @if($isVideoItem)
                    <div class="col-md-7">
                        <x-admin.dropzone name="thumbnail_file" label="Portada de Respaldo Opcional (Videos)" accept="image/*" badge="Opcional • Los videos se reproducen automáticamente en silencio" />
                    </div>
                    <div class="col-md-5">
                        <x-admin.input name="thumbnail_url" label="O enlace URL de portada (Opcional)" icon="fa-link" :value="$item->thumbnail_url" />
                        @if($item->thumbnail_url)
                            <div class="small text-muted mt-1 text-truncate">
                                <span class="fw-semibold">Miniatura actual:</span> <code>{{ $item->thumbnail_url }}</code>
                            </div>
                        @endif
                    </div>
                @endif
                <div class="col-12">
                    <x-admin.textarea name="caption" label="Pie de Foto / Reseña Descriptiva" rows="3">{{ old('caption', $item->caption) }}</x-admin.textarea>
                </div>
            </div>
        </x-admin.form-card>

        <x-admin.actions cancelUrl="{{ $backMediaUrl }}" submitText="Guardar Cambios" icon="fa-check" />
    </form>
</div>
@endsection
