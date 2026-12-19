@extends('errors.layout')

@php
    $targetUrl = $redirectUrl ?? url('/');
@endphp

@section('title', '419 · Sesión Expirada')
@section('code', '419')
@section('badge', 'Sesión Expirada / Page Expired')
@section('heading', 'Tu sesión ha expirado')
@section('message', 'Por tu seguridad, la sesión se cerró automáticamente tras un periodo de inactividad o porque el token de seguridad caducó. Al ritmo de nuestros tambores te llevamos de vuelta al inicio para que puedas continuar.')

@push('styles')
<style>
    .drums-stage {
        position: relative;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .drum-wave {
        transform-origin: 110px 104px;
        animation: drumSoundWave 1.6s ease-out infinite;
    }

    .drum-wave-2 {
        animation-delay: 0.53s;
    }

    .drum-wave-3 {
        animation-delay: 1.06s;
    }

    .drum-head-main {
        transform-origin: 96px 96px;
        animation: drumheadBeatMain 0.8s ease-in-out infinite;
    }

    .drum-head-cununo {
        transform-origin: 158px 112px;
        animation: drumheadBeatCununo 0.8s ease-in-out infinite;
        animation-delay: 0.4s;
    }

    .drumstick-left {
        transform-origin: 54px 52px;
        animation: drumstickHitLeft 0.8s cubic-bezier(0.36, 0.07, 0.19, 0.97) infinite;
    }

    .drumstick-right {
        transform-origin: 164px 52px;
        animation: drumstickHitRight 0.8s cubic-bezier(0.36, 0.07, 0.19, 0.97) infinite;
        animation-delay: 0.4s;
    }

    .rhythm-spark-1 {
        animation: rhythmSpark 0.8s ease-out infinite;
    }

    .rhythm-spark-2 {
        animation: rhythmSpark 0.8s ease-out infinite;
        animation-delay: 0.4s;
    }

    @keyframes drumSoundWave {
        0% {
            transform: scale(0.76);
            opacity: 0.85;
        }
        100% {
            transform: scale(1.24);
            opacity: 0;
        }
    }

    @keyframes drumheadBeatMain {
        0%, 100% {
            transform: scaleY(1);
        }
        20% {
            transform: scaleY(0.92);
        }
        45% {
            transform: scaleY(1.03);
        }
    }

    @keyframes drumheadBeatCununo {
        0%, 100% {
            transform: scaleY(1);
        }
        20% {
            transform: scaleY(0.91);
        }
        45% {
            transform: scaleY(1.03);
        }
    }

    @keyframes drumstickHitLeft {
        0%, 100% {
            transform: rotate(-18deg);
        }
        22% {
            transform: rotate(12deg);
        }
        50% {
            transform: rotate(-12deg);
        }
    }

    @keyframes drumstickHitRight {
        0%, 100% {
            transform: rotate(18deg);
        }
        22% {
            transform: rotate(-14deg);
        }
        50% {
            transform: rotate(12deg);
        }
    }

    @keyframes rhythmSpark {
        0% {
            opacity: 0;
            transform: translateY(4px) scale(0.7);
        }
        25% {
            opacity: 1;
            transform: translateY(-4px) scale(1.05);
        }
        100% {
            opacity: 0;
            transform: translateY(-14px) scale(0.9);
        }
    }

    .err-countdown-box {
        background-color: rgba(31, 52, 83, 0.06);
        border: 1px solid rgba(31, 52, 83, 0.14);
        border-radius: 14px;
        padding: 0.85rem 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
    }

    .err-countdown-text {
        margin: 0;
        font-size: 0.88rem;
        font-weight: 600;
        color: #1F3453;
    }

    .err-countdown-seconds {
        display: inline-block;
        min-width: 1.15ch;
        font-weight: 800;
        color: #6d4c3d;
    }

    .err-progress-track {
        width: 100%;
        height: 7px;
        border-radius: 999px;
        background-color: rgba(31, 52, 83, 0.14);
        overflow: hidden;
    }

    .err-progress-fill {
        height: 100%;
        width: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #1F3453 0%, #f5cd6d 100%);
        transform-origin: left center;
        animation: redirectCountdownBar 4s linear forwards;
    }

    @keyframes redirectCountdownBar {
        from {
            transform: scaleX(1);
        }
        to {
            transform: scaleX(0);
        }
    }
</style>
@endpush

@section('illustration')
<div class="drums-stage">
    <svg viewBox="0 0 220 200" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Animación de tambores afrocolombianos tocando al ritmo">
        <!-- Expanding golden sound waves -->
        <circle class="drum-wave" cx="110" cy="104" r="66" stroke="#f5cd6d" stroke-width="2.5" stroke-dasharray="10 8" />
        <circle class="drum-wave drum-wave-2" cx="110" cy="104" r="66" stroke="#1F3453" stroke-opacity="0.35" stroke-width="2" />
        <circle class="drum-wave drum-wave-3" cx="110" cy="104" r="66" stroke="#eab949" stroke-width="2" stroke-dasharray="6 10" />

        <!-- Ground shadow -->
        <ellipse cx="112" cy="176" rx="72" ry="10" fill="#1F3453" fill-opacity="0.14" />

        <!-- Tambora / Bombo Afrocolombiano (Left Main Drum) -->
        <g>
            <!-- Wooden body -->
            <path d="M52 98 C50 132, 56 160, 62 170 L130 170 C136 160, 142 132, 140 98 Z" fill="#6d4c3d" stroke="#1F3453" stroke-width="2.5" />
            <!-- Wood grain highlights -->
            <path d="M68 106 L72 166" stroke="#8d6e63" stroke-width="2" stroke-linecap="round" opacity="0.65" />
            <path d="M96 108 L96 168" stroke="#4e342e" stroke-width="2" stroke-linecap="round" opacity="0.45" />
            <path d="M122 106 L118 166" stroke="#8d6e63" stroke-width="2" stroke-linecap="round" opacity="0.55" />
            <!-- Traditional rope lacing (tensores) -->
            <path d="M56 104 L70 166 L86 105 L102 166 L118 105 L132 166" stroke="#f5cd6d" stroke-width="2.4" stroke-linejoin="round" fill="none" />
            <!-- Bottom wooden hoop -->
            <path d="M60 164 Q96 175 132 164" stroke="#1F3453" stroke-width="4" stroke-linecap="round" fill="none" />
            <!-- Top drumhead (parche) -->
            <g class="drum-head-main">
                <ellipse cx="96" cy="96" rx="44" ry="14" fill="#fef3d6" stroke="#1F3453" stroke-width="2.8" />
                <ellipse cx="96" cy="96" rx="34" ry="9" fill="#f5cd6d" fill-opacity="0.32" />
            </g>
        </g>

        <!-- Cununo (Right Conical Afro-Colombian Drum) -->
        <g>
            <path d="M132 114 L142 172 L174 172 L184 114 Z" fill="#8d6e63" stroke="#1F3453" stroke-width="2.4" />
            <path d="M136 119 L148 168 L158 119 L168 168 L180 119" stroke="#f5cd6d" stroke-width="2" stroke-linejoin="round" fill="none" />
            <path d="M141 168 Q158 176 175 168" stroke="#1F3453" stroke-width="3.5" stroke-linecap="round" fill="none" />
            <g class="drum-head-cununo">
                <ellipse cx="158" cy="113" rx="26" ry="9.5" fill="#fef3d6" stroke="#1F3453" stroke-width="2.4" />
                <ellipse cx="158" cy="113" rx="18" ry="5.5" fill="#f5cd6d" fill-opacity="0.35" />
            </g>
        </g>

        <!-- Animated Drumsticks (Baquetas) -->
        <g class="drumstick-left">
            <line x1="40" y1="42" x2="92" y2="88" stroke="#4e342e" stroke-width="5" stroke-linecap="round" />
            <circle cx="94" cy="90" r="6" fill="#f5cd6d" stroke="#1F3453" stroke-width="2" />
        </g>

        <g class="drumstick-right">
            <line x1="184" y1="44" x2="152" y2="104" stroke="#4e342e" stroke-width="4.5" stroke-linecap="round" />
            <circle cx="150" cy="107" r="5.5" fill="#f5cd6d" stroke="#1F3453" stroke-width="2" />
        </g>

        <!-- Rhythmic musical pulse sparks -->
        <g class="rhythm-spark-1">
            <circle cx="96" cy="70" r="4" fill="#f5cd6d" />
            <path d="M84 64 L80 56 M108 64 L112 56" stroke="#1F3453" stroke-width="2.2" stroke-linecap="round" />
        </g>
        <g class="rhythm-spark-2">
            <circle cx="158" cy="86" r="3.5" fill="#eab949" />
            <path d="M148 82 L144 75 M168 82 L172 75" stroke="#1F3453" stroke-width="2" stroke-linecap="round" />
        </g>
    </svg>
</div>
@endsection

@section('extra')
<div class="err-countdown-box" role="status" aria-live="polite">
    <p class="err-countdown-text">
        Redirigiendo al inicio en <span class="err-countdown-seconds" id="redirectCountdown">4</span> segundos...
    </p>
    <div class="err-progress-track" aria-hidden="true">
        <div class="err-progress-fill"></div>
    </div>
</div>
@endsection

@section('actions')
<a class="err-btn err-btn-gold" href="{{ $targetUrl }}">
    Ir al Inicio ahora
</a>
@endsection

@push('scripts')
<script>
    (function () {
        var redirectUrl = @json($targetUrl);
        var secondsLeft = 4;
        var counterEl = document.getElementById('redirectCountdown');

        var interval = window.setInterval(function () {
            secondsLeft -= 1;
            if (counterEl && secondsLeft >= 0) {
                counterEl.textContent = String(secondsLeft);
            }
            if (secondsLeft <= 0) {
                window.clearInterval(interval);
                window.location.replace(redirectUrl);
            }
        }, 1000);
    })();
</script>
@endpush
