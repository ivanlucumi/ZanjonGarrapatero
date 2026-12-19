@extends('layouts.admin')

@section('title', 'Crear Nueva Encuesta Territorial')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-xl-10">
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
            <div>
                <a href="{{ route('admin.surveys.index') }}" class="btn btn-sm btn-admin-outline mb-2">
                    <i class="fa fa-arrow-left" aria-hidden="true"></i> Volver a Encuestas
                </a>
                <h2 class="h3 fw-bold text-dark mb-1">Diseño de Encuesta Comunitario</h2>
                <p class="text-muted small mb-0">Configuración de instrumento censal o consulta comunitaria para el Consejo.</p>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <h3 class="admin-card-title">
                    <i class="fa fa-list-alt text-warning" aria-hidden="true"></i>
                    Información General de la Encuesta
                </h3>
            </div>
            <div class="admin-card-body">
                <form action="{{ route('admin.surveys.store') }}" method="POST" id="survey-form">
                    @csrf

                    @if ($errors->any())
                        <div class="alert alert-danger rounded-4">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-8">
                            <label for="title" class="form-label fw-bold small text-dark">Título de la Encuesta <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control rounded-3" value="{{ old('title') }}" placeholder="Ej. Censo Demográfico y Vocación Productiva 2026" required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="category" class="form-label fw-bold small text-dark">Categoría Temática <span class="text-danger">*</span></label>
                            <select name="category" id="category" class="form-select rounded-3" required>
                                <option value="Censo Territorial" {{ old('category') == 'Censo Territorial' ? 'selected' : '' }}>Censo Territorial</option>
                                <option value="Proyectos Productivos" {{ old('category') == 'Proyectos Productivos' ? 'selected' : '' }}>Proyectos Productivos</option>
                                <option value="Salud y Bienestar" {{ old('category') == 'Salud y Bienestar' ? 'selected' : '' }}>Salud y Bienestar</option>
                                <option value="Identidad y Cultura Afro" {{ old('category') == 'Identidad y Cultura Afro' ? 'selected' : '' }}>Identidad y Cultura Afro</option>
                                <option value="Medio Ambiente y Agua" {{ old('category') == 'Medio Ambiente y Agua' ? 'selected' : '' }}>Medio Ambiente y Agua</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="target_vereda" class="form-label fw-bold small text-dark">Población Objetivo / Vereda</label>
                            <select name="target_vereda" id="target_vereda" class="form-select rounded-3">
                                <option value="">Todo el Territorio (Todas las veredas)</option>
                                <option value="Zanjón de Garrapatero" {{ old('target_vereda') == 'Zanjón de Garrapatero' ? 'selected' : '' }}>Zanjón de Garrapatero</option>
                                <option value="San Antonio" {{ old('target_vereda') == 'San Antonio' ? 'selected' : '' }}>San Antonio</option>
                                <option value="Dominguillo" {{ old('target_vereda') == 'Dominguillo' ? 'selected' : '' }}>Dominguillo</option>
                                <option value="La Toma" {{ old('target_vereda') == 'La Toma' ? 'selected' : '' }}>La Toma</option>
                                <option value="El Palmar" {{ old('target_vereda') == 'El Palmar' ? 'selected' : '' }}>El Palmar</option>
                            </select>
                            <div class="form-text small">Deja en blanco para que aplique a todos los comuneros del Consejo.</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="status" class="form-label fw-bold small text-dark">Estado Inicial <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-select rounded-3" required>
                                <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Activa (Comuneros pueden responder de inmediato)</option>
                                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Borrador (Oculta para comuneros)</option>
                                <option value="closed" {{ old('status') == 'closed' ? 'selected' : '' }}>Cerrada</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="survey_code" class="form-label fw-bold small text-dark">Código de Identificación (Para Link y Gráficas)</label>
                            <div class="input-group">
                                <input type="text" name="survey_code" id="survey_code" class="form-control rounded-start-3 font-monospace" value="{{ old('survey_code', \App\Models\Survey::generateUniqueCode()) }}" maxlength="32" required>
                                <button type="button" class="btn btn-outline-secondary" id="regenCodeBtn" title="Generar nuevo código" aria-label="Generar nuevo código">
                                    <i class="fa fa-refresh" aria-hidden="true"></i>
                                </button>
                            </div>
                            <div class="form-text small">Genera automáticamente el enlace dinámico <code>/encuestas/&lt;código&gt;</code>.</div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="starts_at" class="form-label fw-bold small text-dark">Vigencia Desde (Fecha)</label>
                            <input type="date" name="starts_at" id="starts_at" class="form-control rounded-3" value="{{ old('starts_at', now()->toDateString()) }}">
                        </div>

                        <div class="col-12 col-md-4" id="surveyEndsAtWrap">
                            <label for="ends_at" class="form-label fw-bold small text-dark">Vigencia Hasta (Opcional)</label>
                            <input type="date" name="ends_at" id="ends_at" class="form-control rounded-3" value="{{ old('ends_at') }}">
                        </div>

                        <div class="col-12 col-md-4 d-flex align-items-end">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" role="switch" id="survey_is_unlimited" name="is_unlimited" value="1" {{ old('is_unlimited', '1') ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold text-dark" for="survey_is_unlimited">
                                    Vigencia ilimitada
                                </label>
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label fw-bold small text-dark">Objetivo y Descripción</label>
                            <textarea name="description" id="description" rows="3" class="form-control rounded-3" placeholder="Explique a la comunidad el propósito de este censo o encuesta y la importancia de su participación.">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <!-- SEPARADOR -->
                    <div class="relief-divider">
                        <div class="relief-divider-dot"></div>
                    </div>

                    <!-- GESTIÓN DINÁMICA DE PREGUNTAS -->
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h4 class="h5 fw-bold text-dark mb-0">
                            <i class="fa fa-check-square-o text-warning me-2" aria-hidden="true"></i>
                            Cuestionario y Preguntas
                        </h4>
                        <button type="button" class="btn btn-sm btn-admin-outline" id="add-question-btn">
                            <i class="fa fa-plus-circle me-1" aria-hidden="true"></i> Añadir Pregunta
                        </button>
                    </div>

                    <div id="questions-container">
                        <!-- Pregunta 1 -->
                        <div class="question-row p-3 rounded-4 border bg-light-subtle mb-3" data-index="0">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge bg-primary">Pregunta 1</span>
                                <button type="button" class="btn btn-sm text-danger remove-question-btn" style="display: none;">
                                    <i class="fa fa-trash" aria-hidden="true"></i> Eliminar
                                </button>
                            </div>
                            <input type="hidden" name="questions[0][id]" value="q_1">
                            <div class="row g-2">
                                <div class="col-12 col-md-5">
                                    <label class="form-label small fw-semibold">Enunciado de la Pregunta</label>
                                    <input type="text" name="questions[0][label]" class="form-control rounded-3" placeholder="Ej. ¿Cuántas personas conforman su núcleo familiar?" required>
                                </div>
                                <div class="col-12 col-md-4">
                                    <label class="form-label small fw-semibold">Tipo de Respuesta</label>
                                    <select name="questions[0][type]" class="form-select rounded-3 question-type-select">
                                        <option value="number">Número</option>
                                        <option value="text" selected>Texto corto</option>
                                        <option value="textarea">Texto largo</option>
                                        <option value="email">Correo electrónico (Email)</option>
                                        <option value="tel">Teléfono</option>
                                        <option value="date">Fecha</option>
                                        <option value="url">Enlace web (URL)</option>
                                        <option value="select">Lista desplegable (Select)</option>
                                        <option value="radio">Selección única (Radio botón)</option>
                                        <option value="checkbox">Selección múltiple (Checkbox)</option>
                                    </select>
                                </div>
                                <div class="col-12 col-md-3">
                                    <label class="form-label small fw-semibold">¿Es obligatoria?</label>
                                    <select name="questions[0][required]" class="form-select rounded-3">
                                        <option value="1" selected>Obligatoria</option>
                                        <option value="0">Opcional</option>
                                    </select>
                                </div>
                                <div class="col-12 options-wrap d-none">
                                    <label class="form-label small fw-semibold text-primary">Opciones a escoger (una por línea o separadas por coma)</label>
                                    <textarea name="questions[0][options_text]" rows="2" class="form-control rounded-3" placeholder="Ej. Opción 1, Opción 2, Opción 3"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-end pt-4 border-top mt-4">
                        <a href="{{ route('admin.surveys.index') }}" class="btn btn-outline-secondary rounded-pill px-4 me-2">
                            Cancelar
                        </a>
                        <button type="submit" class="btn-admin-gold px-4">
                            <i class="fa fa-check-circle-o me-1" aria-hidden="true"></i> Publicar y Guardar Encuesta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('questions-container');
        const addBtn = document.getElementById('add-question-btn');
        const unlimitedCheck = document.getElementById('survey_is_unlimited');
        const endsAtInput = document.getElementById('ends_at');
        const endsAtWrap = document.getElementById('surveyEndsAtWrap');
        const regenBtn = document.getElementById('regenCodeBtn');
        const codeInput = document.getElementById('survey_code');
        let questionCounter = 1;

        const syncUnlimited = () => {
            if (!unlimitedCheck || !endsAtInput || !endsAtWrap) return;
            endsAtInput.disabled = unlimitedCheck.checked;
            if (unlimitedCheck.checked) endsAtInput.value = '';
            endsAtWrap.style.opacity = unlimitedCheck.checked ? '0.5' : '1';
        };
        unlimitedCheck?.addEventListener('change', syncUnlimited);
        syncUnlimited();

        regenBtn?.addEventListener('click', () => {
            if (!codeInput) return;
            const rand = Math.random().toString(36).substring(2, 8).toUpperCase();
            codeInput.value = `ENC-{{ now()->format('Y') }}-${rand}`;
        });

        const bindTypeSelects = (scope = document) => {
            scope.querySelectorAll('.question-type-select').forEach((sel) => {
                const toggleOptions = () => {
                    const row = sel.closest('.question-row');
                    const optionsWrap = row?.querySelector('.options-wrap');
                    if (!optionsWrap) return;
                    const needsOptions = ['select', 'radio', 'checkbox'].includes(sel.value);
                    optionsWrap.classList.toggle('d-none', !needsOptions);
                };
                sel.onchange = toggleOptions;
                toggleOptions();
            });
        };

        addBtn.addEventListener('click', function () {
            const index = questionCounter++;
            const div = document.createElement('div');
            div.className = 'question-row p-3 rounded-4 border bg-light-subtle mb-3';
            div.dataset.index = index;
            div.innerHTML = `
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="badge bg-primary">Pregunta ${index + 1}</span>
                    <button type="button" class="btn btn-sm text-danger remove-question-btn">
                        <i class="fa fa-trash" aria-hidden="true"></i> Eliminar
                    </button>
                </div>
                <input type="hidden" name="questions[${index}][id]" value="q_${index + 1}">
                <div class="row g-2">
                    <div class="col-12 col-md-5">
                        <label class="form-label small fw-semibold">Enunciado de la Pregunta</label>
                        <input type="text" name="questions[${index}][label]" class="form-control rounded-3" placeholder="Ej. Escriba aquí la pregunta comunitaria..." required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label small fw-semibold">Tipo de Respuesta</label>
                        <select name="questions[${index}][type]" class="form-select rounded-3 question-type-select">
                            <option value="text">Texto corto</option>
                            <option value="textarea">Texto largo</option>
                            <option value="email">Correo electrónico (Email)</option>
                            <option value="number">Número</option>
                            <option value="tel">Teléfono</option>
                            <option value="date">Fecha</option>
                            <option value="url">Enlace web (URL)</option>
                            <option value="select">Lista desplegable (Select)</option>
                            <option value="radio">Selección única (Radio botón)</option>
                            <option value="checkbox">Selección múltiple (Checkbox)</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label small fw-semibold">¿Es obligatoria?</label>
                        <select name="questions[${index}][required]" class="form-select rounded-3">
                            <option value="1" selected>Obligatoria</option>
                            <option value="0">Opcional</option>
                        </select>
                    </div>
                    <div class="col-12 options-wrap d-none">
                        <label class="form-label small fw-semibold text-primary">Opciones a escoger (una por línea o separadas por coma)</label>
                        <textarea name="questions[${index}][options_text]" rows="2" class="form-control rounded-3" placeholder="Ej. Opción 1, Opción 2, Opción 3"></textarea>
                    </div>
                </div>
            `;
            container.appendChild(div);
            attachRemoveEvents();
            bindTypeSelects(div);
        });

        function attachRemoveEvents() {
            container.querySelectorAll('.remove-question-btn').forEach(btn => {
                btn.onclick = function () {
                    const rows = container.querySelectorAll('.question-row');
                    if (rows.length > 1) {
                        this.closest('.question-row').remove();
                    } else {
                        alert('La encuesta debe tener al menos una pregunta.');
                    }
                };
            });
        }

        attachRemoveEvents();
        bindTypeSelects(container);
    });
</script>
@endpush
@endsection
