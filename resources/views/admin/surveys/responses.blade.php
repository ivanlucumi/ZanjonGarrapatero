@extends('layouts.admin')

@section('title', 'Resultados y Gráficas — ' . $survey->title)

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
    <div>
        <a href="{{ route('admin.surveys.index') }}" class="btn btn-sm btn-admin-outline mb-2">
            <i class="fa fa-arrow-left" aria-hidden="true"></i> Volver a Encuestas
        </a>
        <h2 class="h3 fw-bold text-dark mb-1">Resultados y Gráficas: {{ $survey->title }}</h2>
        <div class="d-flex align-items-center flex-wrap gap-2">
            <span class="badge bg-dark text-warning font-monospace">Código: {{ $survey->survey_code ?? $survey->slug }}</span>
            <span class="badge bg-light text-primary border">{{ $survey->category }}</span>
            <span class="badge bg-light text-dark border">{{ $survey->target_vereda ?? 'Todo el Territorio' }}</span>
            <span class="badge bg-success">{{ $responses->total() }} respuestas registradas</span>
        </div>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="{{ $survey->publicUrl() }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-admin-primary">
            <i class="fa fa-link me-1" aria-hidden="true"></i> Abrir Link Dinámico
        </a>
    </div>
</div>

<!-- FILTROS POR AÑO, MES Y DÍA -->
<div class="admin-card mb-4">
    <div class="admin-card-body py-3">
        <form method="GET" action="{{ route('admin.surveys.responses', $survey) }}" class="row g-2 align-items-end">
            <div class="col-4 col-md-3">
                <label for="filter_year" class="form-label small fw-bold mb-1">Año</label>
                <input type="number" name="year" id="filter_year" class="form-control" placeholder="Ej. {{ now()->year }}" value="{{ $year }}">
            </div>
            <div class="col-4 col-md-3">
                <label for="filter_month" class="form-label small fw-bold mb-1">Mes (1-12)</label>
                <input type="number" name="month" id="filter_month" class="form-control" min="1" max="12" placeholder="1 - 12" value="{{ $month }}">
            </div>
            <div class="col-4 col-md-3">
                <label for="filter_day" class="form-label small fw-bold mb-1">Día (1-31)</label>
                <input type="number" name="day" id="filter_day" class="form-control" min="1" max="31" placeholder="1 - 31" value="{{ $day }}">
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-admin-primary flex-grow-1">Filtrar Fecha</button>
                @if($year || $month || $day)
                    <a href="{{ route('admin.surveys.responses', $survey) }}" class="btn btn-outline-secondary">Limpiar</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- GRÁFICAS ESTADÍSTICAS -->
<div class="row g-4 mb-4">
    <div class="col-12 {{ !empty($chartData['questions']) ? 'col-lg-6' : '' }}">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <h3 class="admin-card-title mb-0">
                    <i class="fa fa-line-chart text-primary" aria-hidden="true"></i>
                    Respuestas por Fecha (Año / Mes / Día)
                </h3>
            </div>
            <div class="admin-card-body">
                @if(empty($chartData['timeline']['labels']))
                    <p class="text-muted small mb-0 text-center py-4">Sin datos suficientes para graficar la línea de tiempo.</p>
                @else
                    <canvas id="surveyTimelineChart" height="200"></canvas>
                @endif
            </div>
        </div>
    </div>

    @foreach($chartData['questions'] ?? [] as $qIndex => $qChart)
        <div class="col-12 col-lg-6">
            <div class="admin-card h-100">
                <div class="admin-card-header">
                    <h3 class="admin-card-title mb-0 small fw-bold">
                        <i class="fa fa-pie-chart text-warning" aria-hidden="true"></i>
                        {{ $qChart['label'] }}
                    </h3>
                </div>
                <div class="admin-card-body">
                    <canvas id="questionChart_{{ $qIndex }}" height="200"></canvas>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <h3 class="admin-card-title">
            <i class="fa fa-user-circle text-warning" aria-hidden="true"></i>
            Registros Censales Individuales ({{ $responses->total() }})
        </h3>
    </div>
    <div class="admin-card-body p-0">
        @if($responses->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="fa fa-inbox fs-1 d-block mb-2 text-secondary" aria-hidden="true"></i>
                Aún no se han recibido respuestas para esta encuesta con los filtros seleccionados.
            </div>
        @else
            <div class="table-responsive px-3 py-2">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Participante</th>
                            <th>Código Encuesta</th>
                            <th>Respuestas Capturadas</th>
                            <th>Observaciones</th>
                            <th>Año / Mes / Día</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($responses as $resp)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $resp->respondent_name ?: ($resp->user->name ?? 'Participante Público') }}</div>
                                    <div class="small text-muted">{{ $resp->respondent_email ?: ($resp->user->email ?? '') }}</div>
                                    @if($resp->user?->vereda)
                                        <span class="badge bg-light text-dark border mt-1">{{ $resp->user->vereda }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-dark text-warning font-monospace">{{ $resp->survey_code ?? $survey->survey_code }}</span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-1 small">
                                        @if(is_array($resp->answers))
                                            @foreach($resp->answers as $key => $val)
                                                <div>
                                                    <span class="text-muted fw-semibold">{{ $key }}:</span>
                                                    <span class="text-dark">{{ is_array($val) ? implode(', ', $val) : $val }}</span>
                                                </div>
                                            @endforeach
                                        @else
                                            <span class="text-muted">Sin datos</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="small text-secondary">{{ $resp->notes ?? '—' }}</span>
                                </td>
                                <td>
                                    <div class="fw-semibold small text-dark">
                                        {{ sprintf('%02d/%02d/%04d', $resp->response_day ?? $resp->created_at->day, $resp->response_month ?? $resp->created_at->month, $resp->response_year ?? $resp->created_at->year) }}
                                    </div>
                                    <div class="text-muted" style="font-size: 0.72rem;">
                                        Año {{ $resp->response_year ?? $resp->created_at->year }} &bull; Mes {{ $resp->response_month ?? $resp->created_at->month }} &bull; Día {{ $resp->response_day ?? $resp->created_at->day }}
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top">
                {{ $responses->links() }}
            </div>
        @endif
    </div>
</div>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    if (typeof Chart === 'undefined') return;

    const palette = ['#172d4d', '#ea580c', '#f5cd6d', '#0f766e', '#6d4c3d', '#2563eb', '#9333ea'];
    const timelineLabels = @json($chartData['timeline']['labels'] ?? []);
    const timelineData = @json($chartData['timeline']['data'] ?? []);

    const timelineCanvas = document.getElementById('surveyTimelineChart');
    if (timelineCanvas && timelineLabels.length > 0) {
        new Chart(timelineCanvas, {
            type: 'bar',
            data: {
                labels: timelineLabels,
                datasets: [{
                    label: 'Respuestas registradas',
                    data: timelineData,
                    backgroundColor: '#172d4d',
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    }

    const questionCharts = @json($chartData['questions'] ?? []);
    questionCharts.forEach((qChart, idx) => {
        const canvas = document.getElementById(`questionChart_${idx}`);
        if (!canvas) return;
        new Chart(canvas, {
            type: qChart.type === 'checkbox' ? 'bar' : 'doughnut',
            data: {
                labels: qChart.labels,
                datasets: [{
                    label: 'Selecciones',
                    data: qChart.data,
                    backgroundColor: qChart.labels.map((_, i) => palette[i % palette.length]),
                    borderRadius: 6,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom' } },
                ...(qChart.type === 'checkbox' ? { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } } : {})
            }
        });
    });
});
</script>
@endpush
@endsection
