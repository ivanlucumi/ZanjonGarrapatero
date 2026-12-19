@extends('layouts.index')

@section('title', $survey->title . ' | Encuesta Comunitaria')

@section('content')
<div class="page-header">
    <div class="wrap">
        <nav class="breadcrumbs" aria-label="Ruta de navegación">
            <a href="{{ route('index') }}"><i class="fa fa-home me-1" aria-hidden="true"></i>Inicio</a>
            <span>/</span>
            <span>Encuesta {{ $survey->survey_code }}</span>
        </nav>
        <div class="d-flex flex-wrap gap-2 mb-2">
            <span class="glass-pill glass-pill-gold"><i class="fa fa-barcode me-1" aria-hidden="true"></i> Código: {{ $survey->survey_code }}</span>
            <span class="glass-pill">{{ $survey->category }}</span>
            <span class="glass-pill">
                @if($survey->is_unlimited)
                    <i class="fa fa-refresh me-1" aria-hidden="true"></i> Vigencia ilimitada
                @else
                    <i class="fa fa-calendar me-1" aria-hidden="true"></i> {{ $survey->starts_at?->format('d/m/Y') ?? 'Inicio' }} &rarr; {{ $survey->ends_at?->format('d/m/Y') ?? 'Sin fin' }}
                @endif
            </span>
        </div>
        <h1 class="page-header-title serif">{{ $survey->title }}</h1>
        @if($survey->description)
            <p class="page-header-subtitle">{{ $survey->description }}</p>
        @endif
    </div>
</div>

<section class="section">
    <div class="wrap" style="max-width: 860px;">
        @if(session('success'))
            <div class="alert alert-success rounded-4 p-4 mb-4 shadow-sm">
                <h2 class="h5 fw-bold mb-1"><i class="fa fa-check-circle me-2" aria-hidden="true"></i>{{ session('success') }}</h2>
                <p class="mb-0 small">Su participación ha sido guardada con código <strong>{{ $survey->survey_code }}</strong> y fecha {{ now()->format('d/m/Y') }}.</p>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger rounded-4 p-3 mb-4">{{ session('error') }}</div>
        @endif

        @if(!$isAcceptingResponses)
            <div class="glass-card p-5 text-center">
                <i class="fa fa-lock fs-1 text-warning d-block mb-3" aria-hidden="true"></i>
                <h2 class="h4 fw-bold mb-2">Encuesta cerrada o fuera de vigencia</h2>
                <p class="text-muted mb-4">
                    Esta consulta ({{ $survey->survey_code }}) no se encuentra activa en este momento.
                </p>
                <a href="{{ route('index') }}" class="btn btn-main btn-water">Volver al inicio</a>
            </div>
        @else
            <div class="glass-card p-4 p-md-5">
                <form action="{{ route('surveys.public.submit', ['code' => $survey->survey_code ?: $survey->slug]) }}" method="POST">
                    @csrf
                    <input type="hidden" name="survey_id" value="{{ $survey->id }}">

                    @if ($errors->any())
                        <div class="alert alert-danger rounded-4 mb-4">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="respondent_name" class="form-label fw-bold small">Nombre completo (Opcional)</label>
                            <input type="text" name="respondent_name" id="respondent_name" class="form-control rounded-3" value="{{ old('respondent_name', auth()->user()?->name) }}" placeholder="Tu nombre">
                        </div>
                        <div class="col-md-6">
                            <label for="respondent_email" class="form-label fw-bold small">Correo electrónico (Opcional)</label>
                            <input type="email" name="respondent_email" id="respondent_email" class="form-control rounded-3" value="{{ old('respondent_email', auth()->user()?->email) }}" placeholder="correo@ejemplo.com">
                        </div>
                    </div>

                    @include('partials.survey-question-inputs', ['questions' => $survey->questions])

                    <div class="mb-4">
                        <label for="notes" class="form-label fw-bold small">Observaciones adicionales (Opcional)</label>
                        <textarea name="notes" id="notes" rows="2" class="form-control rounded-3" placeholder="Comentarios o aportes...">{{ old('notes') }}</textarea>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-main btn-water px-4">
                            <i class="fa fa-paper-plane me-2" aria-hidden="true"></i>Enviar Respuesta
                        </button>
                    </div>
                </form>
            </div>
        @endif
    </div>
</section>
@endsection
