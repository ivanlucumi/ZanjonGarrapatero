@props([
    'cancelUrl',
    'submitText' => 'Guardar Cambios',
    'cancelText' => 'Cancelar',
    'icon' => 'fa-check-circle-o',
])

<div class="admin-form-actions">
    <a href="{{ $cancelUrl }}" class="admin-btn-cancel">
        {{ $cancelText }}
    </a>
    <button type="submit" class="admin-btn-save">
        <i class="fa {{ $icon }} me-1" aria-hidden="true"></i> {{ $submitText }}
    </button>
</div>
