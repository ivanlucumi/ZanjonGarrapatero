@extends('layouts.admin')

@section('title', 'Editar Publicación')

@section('content')
<div class="admin-form-container">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <a href="{{ route('admin.publications.index') }}" class="btn btn-sm btn-outline-secondary mb-2">
                <i class="fa fa-arrow-left me-1" aria-hidden="true"></i> Volver a Publicaciones
            </a>
            <h2 class="h3 fw-bold text-dark mb-1">Editar: {{ $publication->title }}</h2>
            <p class="text-muted small mb-0">Toda modificación quedará registrada con fecha, usuario e IP en la bitácora de auditoría.</p>
        </div>
        @if($publication->trashed())
            <span class="badge bg-danger-subtle text-danger border border-danger px-3 py-2 rounded-pill">
                <i class="fa fa-archive me-1" aria-hidden="true"></i> En papelera / Histórico (Inactivo)
            </span>
        @endif
    </div>

    <form action="{{ route('admin.publications.update', $publication->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- 1. INFORMACIÓN Y TEXTO --}}
        <x-admin.form-card title="Contenido de la Publicación" icon="fa-newspaper-o" kicker="01 · Redacción & Categoría">
            <div class="row g-3">
                <div class="col-md-8">
                    <x-admin.input name="title" label="Título del Artículo" icon="fa-header" :value="$publication->title" required />
                </div>
                <div class="col-md-4">
                    @php
                        $selectedCategory = old('category', $publication->category);
                        $catNames = $categories->pluck('name')->all();
                    @endphp
                    <x-admin.select name="category" label="Categoría" icon="fa-tag" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->name }}" {{ $selectedCategory == $cat->name ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                        @if($selectedCategory && !in_array($selectedCategory, $catNames, true))
                            <option value="{{ $selectedCategory }}" selected>{{ $selectedCategory }}</option>
                        @endif
                    </x-admin.select>
                </div>
                <div class="col-12">
                    <x-admin.input name="summary" label="Resumen Ejecutivo (Bajada)" icon="fa-quote-left" :value="$publication->summary" />
                </div>
                <div class="col-12">
                    <x-admin.textarea name="content" label="Cuerpo Completo del Artículo" rows="8" required>{{ old('content', $publication->content) }}</x-admin.textarea>
                </div>
            </div>
        </x-admin.form-card>

        {{-- 2. MULTIMEDIA Y ANEXOS --}}
        <x-admin.form-card title="Multimedia, Anexos y Visibilidad" icon="fa-paperclip" kicker="02 · Archivos & Difusión">
            <div class="row g-3">
                <div class="col-md-7">
                    <x-admin.dropzone name="image_file" label="Reemplazar Imagen de Portada (Opcional)" accept="image/*" badge="Optimización WebP automática • Máx 10 MB" />
                </div>
                <div class="col-md-5">
                    <x-admin.input name="image_url" label="O bien, URL de imagen externa" icon="fa-link" :value="$publication->image_url" />
                    @if($publication->image_url)
                        <div class="small text-muted mt-1 text-truncate">
                            <span class="fw-semibold">Portada actual:</span> <code>{{ $publication->image_url }}</code>
                        </div>
                    @endif
                </div>

                <div class="col-12">
                    <x-admin.dropzone name="attachment_file" label="Reemplazar Documento Anexo (Opcional)" accept=".pdf,.doc,.docx,.xls,.xlsx,.zip" badge="Resolución, acta o anexo PDF • Máx 20 MB" />
                    @if($publication->attachment_url)
                        <div class="p-2 mt-2 bg-light rounded-3 border d-flex align-items-center justify-content-between">
                            <span class="small text-dark fw-medium">
                                <i class="fa fa-paperclip me-1 text-primary" aria-hidden="true"></i> Anexo actual: {{ $publication->attachment_name ?? basename($publication->attachment_url) }}
                            </span>
                            <a href="{{ $publication->attachment_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary py-0 px-2 small">
                                <i class="fa fa-external-link me-1" aria-hidden="true"></i> Ver anexo
                            </a>
                        </div>
                    @endif
                </div>

                <div class="col-md-4">
                    <label for="active_from" class="form-label fw-bold small text-dark">Visible Desde (Fecha)</label>
                    <input type="datetime-local" name="active_from" id="active_from" class="form-control rounded-3" value="{{ old('active_from', $publication->active_from ? $publication->active_from->format('Y-m-d\TH:i') : '') }}">
                </div>
                <div class="col-md-4" id="pubEndsAtWrap">
                    <label for="active_until" class="form-label fw-bold small text-dark">Visible Hasta (Opcional)</label>
                    <input type="datetime-local" name="active_until" id="active_until" class="form-control rounded-3" value="{{ old('active_until', $publication->active_until ? $publication->active_until->format('Y-m-d\TH:i') : '') }}">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <div class="w-100">
                        <x-admin.switch name="is_unlimited" label="Mostrar ilimitadamente" description="Sin fecha límite de vencimiento." :checked="$publication->active_until === null" />
                    </div>
                </div>
            </div>
        </x-admin.form-card>

        <x-admin.actions cancelUrl="{{ route('admin.publications.index') }}" submitText="Guardar Cambios" icon="fa-check" />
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
