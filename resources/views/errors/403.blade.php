@extends('errors.layout')

@section('title', '403 · Acceso restringido')
@section('code', '403')
@section('badge', 'Acceso restringido')
@section('heading', 'No tienes permiso para acceder aquí')
@section('message', 'Esta sección está protegida y requiere autorizaciones específicas dentro del portal comunitario. Si consideras que deberías tener acceso, comunícate con la administración.')

@push('styles')
<style>
    .shield-aura {
        transform-origin: 110px 100px;
        animation: shieldAuraPulse 2.4s ease-out infinite;
    }

    .shield-aura-2 {
        animation-delay: 1.2s;
    }

    .shield-lock {
        transform-origin: 110px 102px;
        animation: shieldLockPulse 2.4s ease-in-out infinite;
    }

    @keyframes shieldAuraPulse {
        0% {
            transform: scale(0.88);
            opacity: 0.75;
        }
        100% {
            transform: scale(1.22);
            opacity: 0;
        }
    }

    @keyframes shieldLockPulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.06);
        }
    }
</style>
@endpush

@section('illustration')
<svg viewBox="0 0 220 200" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Escudo protector animado con pulso de candado">
    <!-- Protective aura rings -->
    <circle class="shield-aura" cx="110" cy="100" r="64" stroke="#f5cd6d" stroke-width="2.5" />
    <circle class="shield-aura shield-aura-2" cx="110" cy="100" r="64" stroke="#1F3453" stroke-opacity="0.3" stroke-width="2" />

    <!-- Protective Shield -->
    <path d="M110 28 L168 50 V98 C168 136 143 162 110 176 C77 162 52 136 52 98 V50 L110 28 Z" fill="#1F3453" stroke="#f5cd6d" stroke-width="4" stroke-linejoin="round" />
    <path d="M110 40 L156 58 V98 C156 128 136 150 110 162 C84 150 64 128 64 98 V58 L110 40 Z" fill="#162842" stroke="#f5cd6d" stroke-opacity="0.45" stroke-width="1.8" />

    <!-- Pulsing Padlock -->
    <g class="shield-lock">
        <path d="M93 94 V82 C93 72.6 100.6 65 110 65 C119.4 65 127 72.6 127 82 V94" stroke="#f5cd6d" stroke-width="5.5" stroke-linecap="round" />
        <rect x="84" y="92" width="52" height="40" rx="10" fill="#f5cd6d" stroke="#ffffff" stroke-width="2" />
        <circle cx="110" cy="109" r="5.5" fill="#1F3453" />
        <rect x="107.5" y="112" width="5" height="10" rx="2.5" fill="#1F3453" />
    </g>
</svg>
@endsection

@section('actions')
<a class="err-btn err-btn-primary" href="{{ url('/') }}">
    Volver al Inicio
</a>
<button class="err-btn err-btn-secondary" type="button" onclick="window.history.back()">
    Regresar atrás
</button>
@endsection
