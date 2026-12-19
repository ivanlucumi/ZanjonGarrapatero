@extends('layouts.admin')

@section('title', 'Diligenciar Encuesta — ' . $survey->title)

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-xl-8">
        <div class="mb-4">
            <a href="{{ route('admin.surveys.index') }}" class="btn btn-sm btn-admin-outline mb-2">
                <i class="fa fa-arrow-left" aria-hidden="true"></i> Volver al Listado
            </a>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge bg-light text-primary border">{{ $survey->category }}</span>
                <span class="badge bg-light text-dark border"><i class="fa fa-map-marker" aria-hidden="true"></i> {{ $survey->target_vereda ?? 'Territorio Completo' }}</span>
            </div>
            <h2 class="h3 fw-bold text-dark mb-1">{{ $survey->title }}</h2>
            <p class="text-muted small mb-0">{{ $survey->description }}</p>
        </div>

        <div class="admin-card">
            <div class="admin-card-header bg-light-subtle">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa fa-user-circle text-primary fs-5" aria-hidden="true"></i>
                    <div>
                        <div class="fw-bold small text-dark">Comunero(a) Informante: {{ $user->name }}</div>
                        <div class="text-muted" style="font-size: 0.76rem;">Vereda: {{ $user->vereda ?? 'Zanjón de Garrapatero' }} &bull; Cédula: {{ $user->document_number ?? 'Comunero Censado' }}</div>
                    </div>
                </div>
            </div>

            <div class="admin-card-body p-4">
                <form action="{{ route('admin.surveys.submit', $survey) }}" method="POST">
                    @csrf
                    <input type="hidden" name="survey_id" value="{{ $survey->id }}">

                    @if ($errors->any())
                        <div class="alert alert-danger rounded-4">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @include('partials.survey-question-inputs', ['questions' => $survey->questions])

                    <div class="mb-4">
                        <label for="notes" class="form-label fw-bold small text-dark">
                            <i class="fa fa-commenting-o text-warning me-1" aria-hidden="true"></i>
                            Observaciones adicionales o sugerencias territoriales (Opcional):
                        </label>
                        <textarea name="notes" id="notes" rows="2" class="form-control rounded-3" placeholder="¿Desea agregar algún comentario para la Junta de Gobierno del Consejo?">{{ old('notes') }}</textarea>
                    </div>

                    <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                        <a href="{{ route('admin.surveys.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                            Cancelar
                        </a>
                        <button type="submit" class="btn-admin-gold px-4 py-2">
                            <i class="fa fa-paper-plane me-1" aria-hidden="true"></i> Registrar y Enviar Respuestas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
