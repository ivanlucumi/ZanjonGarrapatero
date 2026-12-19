@extends('errors.layout')

@section('title', '500 · Error interno del servidor')
@section('code', '500')
@section('badge', 'Error interno del servidor')
@section('heading', 'Ocurrió un inconveniente técnico')
@section('message', 'Algo no salió como esperábamos en nuestro servidor. El equipo técnico ya trabaja para restablecer el funcionamiento normal. Por favor, intenta nuevamente en unos momentos.')

@push('styles')
<style>
    .gear-cw {
        transform-origin: 86px 110px;
        animation: gearRotateCW 7s linear infinite;
    }

    .gear-ccw {
        transform-origin: 146px 78px;
        animation: gearRotateCCW 5s linear infinite;
    }

    .repair-pulse {
        transform-origin: 118px 94px;
        animation: repairSparkPulse 2s ease-out infinite;
    }

    @keyframes gearRotateCW {
        from {
            transform: rotate(0deg);
        }
        to {
            transform: rotate(360deg);
        }
    }

    @keyframes gearRotateCCW {
        from {
            transform: rotate(360deg);
        }
        to {
            transform: rotate(0deg);
        }
    }

    @keyframes repairSparkPulse {
        0% {
            transform: scale(0.7);
            opacity: 0.9;
        }
        100% {
            transform: scale(1.65);
            opacity: 0;
        }
    }
</style>
@endpush

@section('illustration')
<svg viewBox="0 0 220 200" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Engranajes en movimiento con pulso de reparación técnica">
    <!-- Large Navy Gear -->
    <g class="gear-cw">
        <circle cx="86" cy="110" r="34" fill="#1F3453" stroke="#1F3453" stroke-width="3" />
        <g stroke="#1F3453" stroke-width="10" stroke-linecap="round">
            <line x1="86" y1="66" x2="86" y2="76" />
            <line x1="86" y1="144" x2="86" y2="154" />
            <line x1="42" y1="110" x2="52" y2="110" />
            <line x1="120" y1="110" x2="130" y2="110" />
            <line x1="55" y1="79" x2="62" y2="86" />
            <line x1="110" y1="134" x2="117" y2="141" />
            <line x1="117" y1="79" x2="110" y2="86" />
            <line x1="62" y1="134" x2="55" y2="141" />
        </g>
        <circle cx="86" cy="110" r="15" fill="#ffffff" stroke="#f5cd6d" stroke-width="3.5" />
    </g>

    <!-- Secondary Gold Gear -->
    <g class="gear-ccw">
        <circle cx="146" cy="78" r="22" fill="#f5cd6d" stroke="#1F3453" stroke-width="2.5" />
        <g stroke="#1F3453" stroke-width="7" stroke-linecap="round">
            <line x1="146" y1="48" x2="146" y2="55" />
            <line x1="146" y1="101" x2="146" y2="108" />
            <line x1="116" y1="78" x2="123" y2="78" />
            <line x1="169" y1="78" x2="176" y2="78" />
            <line x1="125" y1="57" x2="130" y2="62" />
            <line x1="162" y1="94" x2="167" y2="99" />
            <line x1="167" y1="57" x2="162" y2="62" />
            <line x1="130" y1="94" x2="125" y2="99" />
        </g>
        <circle cx="146" cy="78" r="9" fill="#1F3453" />
    </g>

    <!-- Diagnostic / repair pulse -->
    <circle class="repair-pulse" cx="118" cy="94" r="16" stroke="#eab949" stroke-width="2.8" />
    <circle cx="118" cy="94" r="4.5" fill="#f5cd6d" stroke="#1F3453" stroke-width="1.8" />
</svg>
@endsection

@section('actions')
<button class="err-btn err-btn-primary" type="button" onclick="window.location.reload()">
    Reintentar
</button>
<a class="err-btn err-btn-secondary" href="{{ url('/') }}">
    Volver al Inicio
</a>
@endsection
