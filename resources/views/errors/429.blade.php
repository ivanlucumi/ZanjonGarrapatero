@extends('errors.layout')

@section('title', '429 · Demasiadas solicitudes')
@section('code', '429')
@section('badge', 'Demasiadas solicitudes')
@section('heading', 'Tomemos una breve pausa')
@section('message', 'Has realizado demasiadas solicitudes en muy poco tiempo. Para proteger la estabilidad del portal, espera unos segundos y vuelve a intentarlo.')

@push('styles')
<style>
    .pause-wave {
        transform-origin: 110px 100px;
        animation: pauseWaveBreath 2.8s ease-out infinite;
    }

    .pause-wave-2 {
        animation-delay: 1.4s;
    }

    .sand-stream {
        animation: sandFlowPulse 1.4s linear infinite;
    }

    .hourglass-frame {
        transform-origin: 110px 100px;
        animation: hourglassTilt 4.8s ease-in-out infinite;
    }

    @keyframes pauseWaveBreath {
        0% {
            transform: scale(0.8);
            opacity: 0.78;
        }
        100% {
            transform: scale(1.24);
            opacity: 0;
        }
    }

    @keyframes sandFlowPulse {
        0% {
            stroke-dashoffset: 16;
        }
        100% {
            stroke-dashoffset: 0;
        }
    }

    @keyframes hourglassTilt {
        0%, 82%, 100% {
            transform: rotate(0deg);
        }
        91% {
            transform: rotate(10deg);
        }
    }
</style>
@endpush

@section('illustration')
<svg viewBox="0 0 220 200" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Reloj de arena animado con ondas de pausa rítmica">
    <!-- Rhythmic pause waves -->
    <circle class="pause-wave" cx="110" cy="100" r="64" stroke="#f5cd6d" stroke-width="2.5" stroke-dasharray="10 8" />
    <circle class="pause-wave pause-wave-2" cx="110" cy="100" r="64" stroke="#1F3453" stroke-opacity="0.28" stroke-width="2" />

    <!-- Hourglass -->
    <g class="hourglass-frame">
        <!-- Top and bottom caps -->
        <rect x="68" y="36" width="84" height="10" rx="5" fill="#1F3453" />
        <rect x="68" y="154" width="84" height="10" rx="5" fill="#1F3453" />

        <!-- Glass bulbs -->
        <path d="M78 46 H142 C142 74 122 92 110 100 C98 92 78 74 78 46 Z" fill="#ffffff" stroke="#1F3453" stroke-width="3" />
        <path d="M78 154 H142 C142 126 122 108 110 100 C98 108 78 126 78 154 Z" fill="#ffffff" stroke="#1F3453" stroke-width="3" />

        <!-- Upper sand -->
        <path d="M88 62 H132 C128 77 118 88 110 94 C102 88 92 77 88 62 Z" fill="#f5cd6d" />

        <!-- Falling sand stream -->
        <line class="sand-stream" x1="110" y1="98" x2="110" y2="144" stroke="#eab949" stroke-width="3.5" stroke-dasharray="4 4" stroke-linecap="round" />

        <!-- Lower sand mound -->
        <path d="M86 151 Q110 128 134 151 Z" fill="#f5cd6d" />
    </g>
</svg>
@endsection

@section('actions')
<button class="err-btn err-btn-gold" type="button" onclick="window.location.reload()">
    Reintentar ahora
</button>
<a class="err-btn err-btn-secondary" href="{{ url('/') }}">
    Volver al Inicio
</a>
@endsection
