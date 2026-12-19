@extends('errors.layout')

@section('title', '404 · Página no encontrada')
@section('code', '404')
@section('badge', 'Página no encontrada')
@section('heading', 'No encontramos este camino en el territorio')
@section('message', 'La dirección que buscas no existe, cambió de lugar o fue retirada. Puedes regresar a la página principal del Consejo Comunitario Zanjón de Garrapatero para retomar tu recorrido.')

@push('styles')
<style>
    .compass-needle {
        transform-origin: 110px 96px;
        animation: compassNeedleSwing 3.4s ease-in-out infinite;
    }

    .river-ripple {
        transform-origin: 110px 158px;
        animation: riverRippleFlow 3.2s ease-out infinite;
    }

    .river-ripple-2 {
        animation-delay: 1.1s;
    }

    .river-ripple-3 {
        animation-delay: 2.2s;
    }

    @keyframes compassNeedleSwing {
        0%, 100% {
            transform: rotate(-22deg);
        }
        35% {
            transform: rotate(28deg);
        }
        65% {
            transform: rotate(-10deg);
        }
    }

    @keyframes riverRippleFlow {
        0% {
            transform: scaleX(0.75);
            opacity: 0.85;
        }
        100% {
            transform: scaleX(1.18);
            opacity: 0;
        }
    }
</style>
@endpush

@section('illustration')
<svg viewBox="0 0 220 200" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Brújula territorial animada sobre ondas del río">
    <!-- Subtle territorial map contours -->
    <path d="M24 148 Q68 134 110 148 T196 146" stroke="#1F3453" stroke-opacity="0.18" stroke-width="2" fill="none" />
    <path d="M32 162 Q76 150 112 162 T188 160" stroke="#f5cd6d" stroke-opacity="0.55" stroke-width="2.4" fill="none" />

    <!-- Animated river ripples -->
    <ellipse class="river-ripple" cx="110" cy="158" rx="64" ry="12" stroke="#1F3453" stroke-opacity="0.3" stroke-width="2" />
    <ellipse class="river-ripple river-ripple-2" cx="110" cy="158" rx="64" ry="12" stroke="#f5cd6d" stroke-width="2" />
    <ellipse class="river-ripple river-ripple-3" cx="110" cy="158" rx="64" ry="12" stroke="#1F3453" stroke-opacity="0.22" stroke-width="1.8" />

    <!-- Compass outer ring -->
    <circle cx="110" cy="96" r="56" fill="#ffffff" stroke="#1F3453" stroke-width="4" />
    <circle cx="110" cy="96" r="47" stroke="#f5cd6d" stroke-width="2.5" stroke-dasharray="6 5" />

    <!-- Cardinal markers -->
    <text x="110" y="61" text-anchor="middle" fill="#1F3453" font-size="11" font-weight="800" font-family="Manrope, sans-serif">N</text>
    <text x="110" y="138" text-anchor="middle" fill="#52617c" font-size="10" font-weight="700" font-family="Manrope, sans-serif">S</text>
    <text x="148" y="100" text-anchor="middle" fill="#52617c" font-size="10" font-weight="700" font-family="Manrope, sans-serif">E</text>
    <text x="72" y="100" text-anchor="middle" fill="#52617c" font-size="10" font-weight="700" font-family="Manrope, sans-serif">O</text>

    <!-- Animated compass needle -->
    <g class="compass-needle">
        <polygon points="110,64 118,96 110,104 102,96" fill="#f5cd6d" stroke="#1F3453" stroke-width="2" stroke-linejoin="round" />
        <polygon points="110,128 118,96 110,88 102,96" fill="#1F3453" stroke="#1F3453" stroke-width="2" stroke-linejoin="round" />
        <circle cx="110" cy="96" r="6" fill="#ffffff" stroke="#1F3453" stroke-width="2.5" />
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
