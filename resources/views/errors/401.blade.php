@extends('errors.layout')

@section('title', '401 · Inicio de sesión requerido')
@section('code', '401')
@section('badge', 'Inicio de sesión requerido')
@section('heading', 'Necesitas iniciar sesión para continuar')
@section('message', 'Para acceder a esta área debes autenticarte con tu cuenta autorizada del Consejo Comunitario Zanjón de Garrapatero.')

@push('styles')
<style>
    .gateway-pulse {
        transform-origin: 110px 102px;
        animation: gatewayLightPulse 2.6s ease-in-out infinite;
    }

    .key-float {
        transform-origin: 110px 112px;
        animation: keyGentleFloat 2.6s ease-in-out infinite;
    }

    @keyframes gatewayLightPulse {
        0%, 100% {
            opacity: 0.4;
            transform: scale(0.95);
        }
        50% {
            opacity: 0.95;
            transform: scale(1.06);
        }
    }

    @keyframes keyGentleFloat {
        0%, 100% {
            transform: translateY(0px) rotate(-6deg);
        }
        50% {
            transform: translateY(-8px) rotate(6deg);
        }
    }
</style>
@endpush

@section('illustration')
<svg viewBox="0 0 220 200" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Llave dorada y portal de acceso animado">
    <!-- Archway / Gateway -->
    <path d="M54 170 V94 C54 63 79 38 110 38 C141 38 166 63 166 94 V170 Z" fill="#1F3453" stroke="#f5cd6d" stroke-width="3.5" />
    <path class="gateway-pulse" d="M70 166 V96 C70 74 88 56 110 56 C132 56 150 74 150 96 V166 Z" fill="#f5cd6d" fill-opacity="0.22" />

    <!-- Threshold step -->
    <rect x="42" y="166" width="136" height="10" rx="5" fill="#1F3453" />

    <!-- Animated Golden Key -->
    <g class="key-float">
        <circle cx="90" cy="108" r="19" fill="#f5cd6d" stroke="#1F3453" stroke-width="3" />
        <circle cx="90" cy="108" r="7" fill="#1F3453" />
        <rect x="108" y="103" width="44" height="10" rx="4" fill="#f5cd6d" stroke="#1F3453" stroke-width="2.5" />
        <rect x="132" y="112" width="7" height="12" rx="2" fill="#f5cd6d" stroke="#1F3453" stroke-width="2" />
        <rect x="143" y="112" width="7" height="9" rx="2" fill="#f5cd6d" stroke="#1F3453" stroke-width="2" />
    </g>
</svg>
@endsection

@section('actions')
<a class="err-btn err-btn-gold" href="{{ url('/login') }}">
    Iniciar Sesión
</a>
<a class="err-btn err-btn-secondary" href="{{ url('/') }}">
    Volver al Inicio
</a>
@endsection
