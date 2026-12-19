<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSurveyRequest;
use App\Http\Requests\Admin\SubmitSurveyResponseRequest;
use App\Models\Survey;
use App\Models\SurveyResponse;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class SurveyController extends Controller
{
    /**
     * Display a listing of surveys.
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->isUsuario()) {
            $surveys = Survey::query()
                ->where('is_published', true)
                ->targetedFor($user->vereda)
                ->withCount('responses')
                ->latest()
                ->paginate(10);

            $myResponseSurveyIds = SurveyResponse::query()
                ->where('user_id', $user->id)
                ->pluck('survey_id')
                ->all();

            return view('admin.surveys.index', [
                'user' => $user,
                'surveys' => $surveys,
                'myResponseSurveyIds' => $myResponseSurveyIds,
            ]);
        }

        // SuperAdmin & Admin
        $surveys = Survey::query()
            ->with('creator')
            ->withCount('responses')
            ->latest()
            ->paginate(15);

        return view('admin.surveys.index', [
            'user' => $user,
            'surveys' => $surveys,
            'myResponseSurveyIds' => [],
        ]);
    }

    /**
     * Show form for creating a new survey (SuperAdmin & Admin).
     */
    public function create(): View
    {
        return view('admin.surveys.create');
    }

    /**
     * Store a newly created survey.
     */
    public function store(StoreSurveyRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validated();

        $survey = new Survey;
        $survey->title = $validated['title'];
        $survey->slug = Str::slug($validated['title']).'-'.Str::random(6);
        $rawCode = strtoupper(trim((string) ($validated['survey_code'] ?? '')));
        $survey->survey_code = $rawCode !== '' ? $rawCode : Survey::generateUniqueCode();
        $survey->category = $validated['category'];
        $survey->description = $validated['description'] ?? null;
        $survey->target_vereda = $validated['target_vereda'] ?? null;
        $survey->status = $validated['status'];
        $survey->is_published = true;
        $survey->is_unlimited = $request->boolean('is_unlimited', true);
        $survey->starts_at = $validated['starts_at'] ?? now()->toDateString();
        $survey->ends_at = $survey->is_unlimited ? null : ($validated['ends_at'] ?? null);
        $survey->questions = $this->normalizeQuestions($validated['questions']);
        $survey->created_by = $user->id;
        $survey->save();

        AuditService::log(
            action: 'crear_encuesta',
            entity: $survey,
            description: "Encuesta '{$survey->title}' ({$survey->survey_code}) creada con enlace dinámico.",
            properties: [
                'survey_code' => $survey->survey_code,
                'status' => $survey->status,
                'is_unlimited' => $survey->is_unlimited,
                'starts_at' => $survey->starts_at?->toDateString(),
                'ends_at' => $survey->ends_at?->toDateString(),
            ]
        );

        return redirect()->route('admin.surveys.index')
            ->with('success', "¡Encuesta '{$survey->title}' creada! Código: {$survey->survey_code}");
    }

    /**
     * Display survey structure and details.
     */
    public function show(Survey $survey): View
    {
        $survey->loadCount('responses');

        return view('admin.surveys.show', [
            'survey' => $survey,
        ]);
    }

    /**
     * Show the answering form for a survey (for comuneros/users).
     */
    public function showResponseForm(Request $request, Survey $survey): View|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $existingResponse = SurveyResponse::query()
            ->where('survey_id', $survey->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existingResponse) {
            return redirect()->route('admin.surveys.index')
                ->with('info', 'Usted ya ha diligenciado y registrado esta encuesta con anterioridad.');
        }

        if (! $survey->isActive()) {
            return redirect()->route('admin.surveys.index')
                ->with('error', 'Esta encuesta se encuentra cerrada o en borrador.');
        }

        return view('admin.surveys.respond', [
            'survey' => $survey,
            'user' => $user,
        ]);
    }

    /**
     * Store response submitted by a user.
     */
    public function submitResponse(SubmitSurveyResponseRequest $request, Survey $survey): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($survey->id !== (int) $request->validated('survey_id')) {
            abort(400, 'Identificador de encuesta inconsistente.');
        }

        if (! $survey->isActive()) {
            return redirect()->route('admin.surveys.index')->with('error', 'Esta encuesta está cerrada.');
        }

        // Avoid duplicate response
        $existing = SurveyResponse::query()
            ->where('survey_id', $survey->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            return redirect()->route('admin.surveys.index')
                ->with('info', 'Ya había registrado su respuesta para esta encuesta.');
        }

        $now = now();

        SurveyResponse::query()->create([
            'survey_id' => $survey->id,
            'survey_code' => $survey->survey_code,
            'user_id' => $user->id,
            'respondent_name' => $user->name,
            'respondent_email' => $user->email,
            'ip_address' => $request->ip(),
            'answers' => $request->validated('answers') ?? [],
            'notes' => $request->validated('notes'),
            'status' => 'submitted',
            'response_year' => $now->year,
            'response_month' => $now->month,
            'response_day' => $now->day,
            'responded_at' => $now,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', '¡Agradecemos su participación! Su respuesta ha sido registrada en el Censo Comunitario.');
    }

    /**
     * Display the public dynamic-route survey form by survey_code or slug.
     */
    public function showPublic(string $code): View
    {
        $survey = Survey::query()
            ->where('survey_code', $code)
            ->orWhere('slug', $code)
            ->firstOrFail();

        return view('pages.survey-public', [
            'survey' => $survey,
            'isAcceptingResponses' => $survey->isActive(),
        ]);
    }

    /**
     * Store a response submitted through the public dynamic survey link.
     */
    public function submitPublic(SubmitSurveyResponseRequest $request, string $code): RedirectResponse
    {
        $survey = Survey::query()
            ->where('survey_code', $code)
            ->orWhere('slug', $code)
            ->firstOrFail();

        if (! $survey->isActive() || $survey->id !== (int) $request->validated('survey_id')) {
            return back()->with('error', 'Esta encuesta se encuentra inactiva o fuera de su vigencia.');
        }

        $now = now();
        $user = $request->user();

        SurveyResponse::query()->create([
            'survey_id' => $survey->id,
            'survey_code' => $survey->survey_code,
            'user_id' => $user?->id,
            'respondent_name' => $request->validated('respondent_name') ?: $user?->name,
            'respondent_email' => $request->validated('respondent_email') ?: $user?->email,
            'ip_address' => $request->ip(),
            'answers' => $request->validated('answers') ?? [],
            'notes' => $request->validated('notes'),
            'status' => 'submitted',
            'response_year' => $now->year,
            'response_month' => $now->month,
            'response_day' => $now->day,
            'responded_at' => $now,
        ]);

        return redirect()->route('surveys.public.show', ['code' => $survey->survey_code ?: $survey->slug])
            ->with('success', '¡Respuesta registrada exitosamente! Gracias por participar.');
    }

    /**
     * List responses and chart analytics for a specific survey (SuperAdmin & Admin).
     */
    public function responses(Request $request, Survey $survey): View
    {
        $year = $request->query('year');
        $month = $request->query('month');
        $day = $request->query('day');

        $query = $survey->responses()->with('user');

        if ($year) {
            $query->where('response_year', (int) $year);
        }
        if ($month) {
            $query->where('response_month', (int) $month);
        }
        if ($day) {
            $query->where('response_day', (int) $day);
        }

        $allMatching = (clone $query)->get();
        $responses = $query->latest('id')->paginate(20)->withQueryString();

        $chartData = $this->buildSurveyChartData($survey, $allMatching);

        return view('admin.surveys.responses', [
            'survey' => $survey,
            'responses' => $responses,
            'chartData' => $chartData,
            'year' => $year,
            'month' => $month,
            'day' => $day,
        ]);
    }

    /**
     * Toggle survey status between active and closed (SuperAdmin & Admin).
     */
    public function toggleStatus(Survey $survey): RedirectResponse
    {
        $newStatus = $survey->status === 'active' ? 'closed' : 'active';
        $survey->update(['status' => $newStatus]);

        $message = $newStatus === 'active' ? 'Encuesta activada y abierta para respuestas.' : 'Encuesta inactivada / cerrada correctamente.';

        AuditService::log(
            action: $newStatus === 'active' ? 'activar_encuesta' : 'inactivar_encuesta',
            entity: $survey,
            description: "Encuesta '{$survey->title}' ({$survey->survey_code}) marcada como {$newStatus}.",
            properties: ['survey_code' => $survey->survey_code, 'status' => $newStatus]
        );

        return back()->with('success', $message);
    }

    /**
     * Normalize survey questions and parse comma/newline-separated options.
     *
     * @param  array<int, array<string, mixed>>  $questions
     * @return array<int, array<string, mixed>>
     */
    protected function normalizeQuestions(array $questions): array
    {
        return array_values(array_map(function (array $question, int $index): array {
            $options = [];
            if (! empty($question['options']) && is_array($question['options'])) {
                $options = array_values(array_filter(array_map('trim', $question['options']), static fn (string $v): bool => $v !== ''));
            } elseif (! empty($question['options_text']) && is_string($question['options_text'])) {
                $parts = preg_split('/[\r\n,]+/', $question['options_text']) ?: [];
                $options = array_values(array_filter(array_map('trim', $parts), static fn (string $v): bool => $v !== ''));
            }

            return [
                'id' => $question['id'] ?? 'q_'.($index + 1),
                'label' => $question['label'],
                'type' => $question['type'],
                'options' => $options,
                'required' => filter_var($question['required'] ?? true, FILTER_VALIDATE_BOOLEAN),
            ];
        }, $questions, array_keys($questions)));
    }

    /**
     * Build timeline and per-question chart datasets from survey responses.
     *
     * @param  Collection<int, SurveyResponse>  $responses
     * @return array<string, mixed>
     */
    protected function buildSurveyChartData(Survey $survey, Collection $responses): array
    {
        $timelineCounts = [];
        foreach ($responses as $resp) {
            $dateKey = ($resp->response_year && $resp->response_month && $resp->response_day)
                ? sprintf('%04d-%02d-%02d', $resp->response_year, $resp->response_month, $resp->response_day)
                : ($resp->created_at?->format('Y-m-d') ?? now()->format('Y-m-d'));
            $timelineCounts[$dateKey] = ($timelineCounts[$dateKey] ?? 0) + 1;
        }
        ksort($timelineCounts);

        $questionCharts = [];
        foreach (($survey->questions ?? []) as $q) {
            $type = $q['type'] ?? 'text';
            if (! in_array($type, ['select', 'radio', 'checkbox'], true)) {
                continue;
            }
            $qid = $q['id'] ?? '';
            $counts = [];
            foreach (($q['options'] ?? []) as $opt) {
                $counts[$opt] = 0;
            }
            foreach ($responses as $resp) {
                $ans = $resp->answers[$qid] ?? null;
                if ($ans === null || $ans === '') {
                    continue;
                }
                $values = is_array($ans) ? $ans : [$ans];
                foreach ($values as $val) {
                    $label = (string) $val;
                    $counts[$label] = ($counts[$label] ?? 0) + 1;
                }
            }
            $questionCharts[] = [
                'id' => $qid,
                'label' => $q['label'] ?? $qid,
                'type' => $type,
                'labels' => array_keys($counts),
                'data' => array_values($counts),
            ];
        }

        return [
            'timeline' => [
                'labels' => array_keys($timelineCounts),
                'data' => array_values($timelineCounts),
            ],
            'questions' => $questionCharts,
        ];
    }
}
