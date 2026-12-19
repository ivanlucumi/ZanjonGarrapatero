@extends('errors.layout')

@section('title', '503 · Sitio en mantenimiento')
@section('code', '503')
@section('badge', 'Sitio en mantenimiento')
@section('heading', 'Estamos mejorando nuestro portal')
@section('message', 'Realizamos labores de mantenimiento programado para ofrecer una mejor experiencia al Consejo Comunitario Zanjón de Garrapatero. Volveremos a estar en línea muy pronto.')

@push('styles')
<style>
    .sunrise-disc {
        transform-origin: 110px 124px;
        animation: sunriseLift 3.6s ease-in-out infinite;
    }

    .sunrise-rays {
        transform-origin: 110px 124px;
        animation: sunriseRaysGlow 3.6s ease-in-out infinite;
    }

    .maintenance-wave-1 {
        animation: maintenanceWaveShift 3.2s ease-in-out infinite;
    }

    .maintenance-wave-2 {
        animation: maintenanceWaveShiftReverse 3.8s ease-in-out infinite;
    }

    @keyframes sunriseLift {
        0%, 100% {
            transform: translateY(4px);
        }
        50% {
            transform: translateY(-6px);
        }
    }

    @keyframes sunriseRaysGlow {
        0%, 100% {
            opacity: 0.45;
            transform: scale(0.95);
        }
        50% {
            opacity: 1;
            transform: scale(1.06);
        }
    }

    @keyframes maintenanceWaveShift {
        0%, 100% {
            transform: translateX(-5px);
        }
        50% {
            transform: translateX(5px);
        }
    }

    @keyframes maintenanceWaveShiftReverse {
        0%, 100% {
            transform: translateX(5px);
        }
        50% {
            transform: translateX(-5px);
        }
    }
</style>
@endpush

@section('illustration')
<svg viewBox="0 0 220 200" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Amanecer dorado sobre ondas tranquilas de mantenimiento">
    <!-- Sun rays -->
    <g class="sunrise-rays" stroke="#f5cd6d" stroke-width="3.2" stroke-linecap="round">
        <line x1="110" y1="36" x2="110" y2="52" />
        <line x1="56" y1="62" x2="68" y2="74" />
        <line x1="164" y1="62" x2="152" y2="74" />
        <line x1="36" y1="108" x2="52" y2="108" />
        <line x1="168" y1="108" x2="184" y2="108" />
        <line x1="80" y1="45" x2="86" y2="60" />
        <line x1="140" y1="45" x2="134" y2="60" />
    </g>

    <!-- Rising Sun -->
    <g class="sunrise-disc">
        <path d="M68 126 A42 42 0 0 1 152 126 Z" fill="#f5cd6d" stroke="#1F3453" stroke-width="3" />
        <path d="M82 126 A28 28 0 0 1 138 126 Z" fill="#fef3d6" opacity="0.65" />
    </g>

    <!-- Horizon line -->
    <line x1="28" y1="126" x2="192" y2="126" stroke="#1F3453" stroke-width="3.5" stroke-linecap="round" />

    <!-- Tranquil maintenance waves -->
    <path class="maintenance-wave-1" d="M34 144 Q62 134 90 144 T146 144 T188 144" stroke="#1F3453" stroke-width="3" stroke-linecap="round" fill="none" />
    <path class="maintenance-wave-2" d="M44 160 Q72 150 100 160 T156 160 T180 160" stroke="#f5cd6d" stroke-width="3" stroke-linecap="round" fill="none" />
</svg>
@endsection

@section('actions')
<button class="err-btn err-btn-gold" type="button" onclick="window.location.reload()">
    Volver a comprobar
</button>
<a class="err-btn err-btn-secondary" href="{{ url('/') }}">
    Ir al Inicio
</a>
@endsection
