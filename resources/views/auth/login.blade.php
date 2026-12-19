@extends('layouts.app')

@section('content')
<div class="wrap">
    <div class="login-split">
        {{-- Tarjeta Institucional de Presentación y Selección de Proyecto --}}
        <div class="login-hero-card">
            <div class="d-flex align-items-center gap-3 mb-4">
                <img src="{{ asset('logo/logo.webp') }}" alt="Logo Consejo Comunitario Zanjón de Garrapatero" width="56" height="56" class="brand-mark">
                <div>
                    <div class="serif h4 mb-0 text-white fw-bold">Zanjón de Garrapatero</div>
                    <small style="color: var(--brand-accent); letter-spacing: 0.12em;" class="text-uppercase fw-bold">Consejo Comunitario Afro</small>
                </div>
            </div>

            <h1 class="serif display-6 mb-3 text-white">Plataforma digital territorial</h1>
            <p class="mb-4" style="color: rgba(244, 241, 234, 0.88); line-height: 1.7;">
                Sistema de información, censo y memoria colectiva para la protección de los derechos étnicos y la autonomía de nuestras 8 veredas en el departamento del Cauca.
            </p>

            <div class="login-feature-item">
                <i class="fa fa-shield" aria-hidden="true"></i>
                <div>
                    <strong class="d-block text-white">Ley 70 de 1993</strong>
                    <small style="color: rgba(244, 241, 234, 0.75);">Garantía de derechos colectivos y titulación ancestral.</small>
                </div>
            </div>

            <div class="login-feature-item">
                <i class="fa fa-users" aria-hidden="true"></i>
                <div>
                    <strong class="d-block text-white">Censo y avales comunitarios</strong>
                    <small style="color: rgba(244, 241, 234, 0.75);">Atención transparente y sin intermediarios para las familias.</small>
                </div>
            </div>
        </div>

        {{-- Formulario Glassmorphism de Inicio de Sesión --}}
        <div>
            <div class="glass-card p-4 p-md-5">
                <div class="text-center mb-4">
                    <span class="glass-pill glass-pill-gold mb-2">Acceso seguro</span>
                    <h2 class="serif h3 mb-1" style="color: var(--brand-primary);">Ingreso al Sistema</h2>
                    <p class="small" style="color: var(--text-muted);">
                        Ingresa con tus credenciales institucionales o de afiliado
                    </p>
                </div>

                <form id="login-form" method="POST" action="{{ route('login') }}" novalidate>
                    @csrf

                    <div class="form-glass-group mb-3">
                        <label for="email" class="form-glass-label">{{ __('Correo Electrónico') }} <span class="text-danger">*</span></label>
                        <input id="email" type="email" class="form-glass-input @error('email') border-danger @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="tu.correo@ejemplo.com">

                        @error('email')
                            <div class="form-glass-feedback">
                                <strong>{{ $message }}</strong>
                            </div>
                        @enderror
                    </div>

                    <div class="form-glass-group mb-3">
                        <label for="password" class="form-glass-label">{{ __('Contraseña') }} <span class="text-danger">*</span></label>
                        <input id="password" type="password" class="form-glass-input @error('password') border-danger @enderror" name="password" required autocomplete="current-password" placeholder="••••••••">

                        @error('password')
                            <div class="form-glass-feedback">
                                <strong>{{ $message }}</strong>
                            </div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small" for="remember" style="color: var(--text-muted);">
                                {{ __('Recordarme en este equipo') }}
                            </label>
                        </div>

                        @if (Route::has('password.request'))
                            <a class="btn-link small" href="{{ route('password.request') }}">
                                {{ __('¿Olvidaste tu contraseña?') }}
                            </a>
                        @endif
                    </div>

                    {{-- Google reCAPTCHA v3 --}}
                    <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
                    @error('g-recaptcha-response')
                        <div class="form-glass-feedback mb-3 text-center">
                            <strong>{{ $message }}</strong>
                        </div>
                    @enderror

                    <button type="submit" class="btn btn-main w-100 justify-content-center py-3 fs-6">
                        <i class="fa fa-sign-in me-2" aria-hidden="true"></i> {{ __('Iniciar Sesión') }}
                    </button>

                    @if (config('services.recaptcha.enabled') && config('services.recaptcha.site_key'))
                        <div class="text-center mt-3 small text-muted" style="font-size: 0.75rem;">
                            <i class="fa fa-shield text-success me-1" aria-hidden="true"></i> Protegido por Google reCAPTCHA v3
                        </div>
                    @endif
                </form>

                @if (Route::has('register'))
                    <div class="text-center mt-3 small" style="color: var(--text-muted);">
                        ¿Aún no tienes registro?
                        <a href="{{ route('register') }}" class="btn-link ms-1 fw-bold">Solicitar afiliación comunitaria</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
@if (config('services.recaptcha.enabled') && config('services.recaptcha.site_key'))
<script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('login-form');
        const tokenInput = document.getElementById('g-recaptcha-response');
        const siteKey = @json(config('services.recaptcha.site_key'));

        if (!form || !tokenInput || !siteKey) {
            return;
        }

        let isSubmitting = false;

        form.addEventListener('submit', function (event) {
            if (isSubmitting) {
                return;
            }

            if (typeof grecaptcha === 'undefined') {
                return;
            }

            event.preventDefault();
            isSubmitting = true;

            grecaptcha.ready(function () {
                grecaptcha.execute(siteKey, { action: 'login' })
                    .then(function (token) {
                        tokenInput.value = token;
                        form.submit();
                    })
                    .catch(function () {
                        isSubmitting = false;
                        form.submit();
                    });
            });
        });
    });
</script>
@endif
@endpush
@endsection
