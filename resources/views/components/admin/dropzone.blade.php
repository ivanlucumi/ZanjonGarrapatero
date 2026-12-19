@props([
    'name',
    'label',
    'accept' => '*/*',
    'badge' => 'Máx 10 MB',
    'current' => null,
    'currentUrl' => null,
    'required' => false,
])

<div class="mb-3">
    <label class="admin-label">
        <span>
            {{ $label }}
            @if($required)
                <span class="required-dot" title="Campo obligatorio">*</span>
            @endif
        </span>
        @if($current)
            <span class="admin-label-hint text-success">
                <i class="fa fa-check-circle-o me-1" aria-hidden="true"></i>Archivo actual cargado
            </span>
        @endif
    </label>

    <div class="admin-dropzone-box">
        <input 
            type="file" 
            name="{{ $name }}" 
            id="{{ $name }}" 
            class="admin-dropzone-input" 
            accept="{{ $accept }}"
            @if($required) required @endif
            {{ $attributes->except(['class']) }}
        >
        <div class="dz-icon">
            <i class="fa fa-cloud-upload" aria-hidden="true"></i>
        </div>
        <div class="dz-title">
            <span>Haz clic para explorar</span> o arrastra el archivo aquí
        </div>
        <span class="dz-badge">{{ $badge }}</span>

        @if($currentUrl)
            <div class="mt-2 small text-muted">
                Archivo actual: <a href="{{ $currentUrl }}" target="_blank" rel="noopener noreferrer" class="fw-semibold text-primary text-decoration-underline" style="pointer-events: auto; position: relative; z-index: 20;">Ver recurso</a>
            </div>
        @endif

        <div class="admin-dropzone-preview">
            <i class="fa fa-check-circle text-success" aria-hidden="true"></i>
            <span class="dz-filename">Archivo seleccionado</span>
        </div>
    </div>

    @error($name)
        <div class="text-danger small mt-1 fw-semibold">
            <i class="fa fa-exclamation-circle me-1" aria-hidden="true"></i>{{ $message }}
        </div>
    @enderror
</div>
