<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\IntelligenceException;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\CareerRole;
use App\Models\LearningResource;
use App\Models\Project;
use App\Models\Recommendation;
use App\Services\Projects\ProjectAccessService;
use App\Services\Recommendations\RecommendationGenerationService;
use App\Support\ArabicCatalog;
use App\Support\ArabicMatching;
use App\Traits\AuditsActions;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class Sprint6RecommendationController extends Controller
{
    use AuditsActions;

    private const TYPES = ['project' => 'project', 'resource' => 'learning_resource', 'assessment' => 'assessment', 'role' => 'career_role'];

    public function index(Request $request): JsonResponse
    {
        $type = $request->validate(['type' => ['required', Rule::in(array_keys(self::TYPES))]])['type'];

        return $this->listing($request, $type);
    }

    public function saved(Request $request): JsonResponse
    {
        return $this->listing($request, 'saved');
    }

    public function hidden(Request $request): JsonResponse
    {
        return $this->listing($request, 'hidden');
    }

    private function listing(Request $request, string $tab): JsonResponse
    {
        $generation = null;
        if (! in_array($tab, ['saved', 'hidden'], true)
            && config('services.data_science.recommendations_enabled', false)) {
            try {
                $generation = app(RecommendationGenerationService::class)->ensureFresh($request->user());
            } catch (IntelligenceException $e) {
                return response()->json([
                    'code' => $e->codeName,
                    'status' => 'service_unavailable',
                    'message' => $e->getMessage(),
                ], $e->status === 422 ? 502 : $e->status);
            }
        }

        $query = Recommendation::withLatestRating()->where('user_id', $request->user()->id);
        if ($generation !== null) {
            $query->where('algorithm_version', 'recommendation-engine-v1');
        }
        if ($tab === 'saved' || $tab === 'hidden') {
            $query->where('status', $tab);
        } else {
            $query->where('type', self::TYPES[$tab])->where('eligibility_state', 'eligible')
                ->whereNotIn('status', ['hidden', 'expired'])
                ->whereNotExists(function ($suppression) {
                    $suppression->selectRaw('1')->from('recommendations as suppressed')
                        ->whereColumn('suppressed.user_id', 'recommendations.user_id')
                        ->whereColumn('suppressed.candidate_type', 'recommendations.candidate_type')
                        ->whereColumn('suppressed.candidate_id', 'recommendations.candidate_id')
                        ->where('suppressed.status', 'hidden')
                        ->where('suppressed.suppressed_until', '>', now());
                });
        }
        $query->where(function ($q) {
            $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
        });
        if (in_array($tab, ['saved', 'hidden'], true)) {
            $query->orderByDesc('generated_at');
        } else {
            $query->orderByRaw('CASE WHEN engine_rank IS NULL THEN 1 ELSE 0 END')
                ->orderBy('engine_rank')->orderByDesc('score')->orderByDesc('generated_at');
        }
        $page = $query->orderByDesc('id')->paginate(min(50, max(1, (int) $request->query('per_page', 12))));
        if ($generation === null && in_array($tab, ['resource', 'assessment', 'role'], true) && $page->total() === 0) {
            return response()->json(['code' => 'RECOMMENDATIONS_UNAVAILABLE', 'status' => 'service_unavailable', 'message' => 'This recommendation type has no active intelligence provider.'], 503);
        }
        $data = collect($page->items())->map(function (Recommendation $item, int $index) use ($request, $page, $tab) {
            $rank = in_array($tab, ['saved', 'hidden'], true) ? null : ($page->currentPage() - 1) * $page->perPage() + $index + 1;
            $card = $this->card($item, $request, $rank);

            return $card === null ? null : $card + ['rating' => $item->latestRating()];
        })->filter()->values()->all();

        $reasons = $data === [] ? (collect($generation['no_results']['reasons'] ?? [])->pluck('message')->all() ?: ['No eligible recommendations are available for this category.']) : [];
        $actions = $data === [] ? (collect($generation['no_results']['suggested_steps'] ?? [])->pluck('message')->all() ?: ['Review your career roadmap and complete skill evidence.']) : [];
        $arabic = ArabicMatching::fields(['limiting_reasons' => $reasons, 'next_actions' => $actions]);

        return response()->json([
            'data' => $data,
            ...$arabic,
            'meta' => ['current_page' => $page->currentPage(), 'last_page' => $page->lastPage(), 'total' => $page->total(), 'per_page' => $page->perPage()],
            'limiting_reasons' => $arabic['limiting_reasons_ar'] ?? $reasons,
            'next_actions' => $arabic['next_actions_ar'] ?? $actions,
        ]);
    }

    public function explanation(Request $request, int $recommendation): JsonResponse
    {
        $item = $this->owned($request, $recommendation);
        if ($this->card($item, $request) === null) {
            abort(404);
        }

        return response()->json(['data' => [
            'matched_skills' => $item->matched_skills ?? $item->skill_results ?? [],
            'gaps' => $item->gaps ?? [],
            'goal_relevance' => null,
            'limiting_factors' => $item->limiting_factors ?? [],
            ...ArabicMatching::fields(['limiting_factors' => $item->limiting_factors ?? []]),
            'score_components' => $item->weighted_contributions ?? $item->factors ?? [],
            'unmet_requirements' => $item->skill_results ?? [],
            'expected_growth' => [],
            'algorithm_version' => $item->algorithm_version,
            'config_version' => $item->configuration_version,
            'calculated_at' => $item->generated_at?->toIso8601String(),
            'configuration' => $item->engine_configuration,
        ]]);
    }

    public function event(Request $request, int $recommendation): JsonResponse
    {
        $data = $request->validate([
            'event_type' => ['required', Rule::in(['view', 'click', 'apply', 'save', 'hide', 'rating', 'restore'])],
            'version' => ['required', 'string', 'max:100'],
            'idempotency_key' => ['required', 'string', 'max:191'],
            'timestamp' => ['required', 'date'],
            'reason' => ['sometimes', 'nullable', 'string', 'max:500'],
            'rating' => ['required_if:event_type,rating', 'integer', 'between:1,5'],
        ]);
        $item = $this->owned($request, $recommendation);
        if ($data['event_type'] === 'apply' && ($item->type !== 'project'
            || ! Application::where('applicant_id', $request->user()->id)
                ->where('recommendation_id', $item->id)->exists())) {
            abort(409, 'Submit the project application before recording an apply event.');
        }
        if ($data['version'] !== $item->algorithm_version) {
            abort(409, 'Recommendation version has changed.');
        }
        if ($request->header('Idempotency-Key') !== $data['idempotency_key']) {
            abort(422, 'Idempotency key mismatch.');
        }
        $existing = DB::table('recommendation_events')->where('user_id', $request->user()->id)->where('idempotency_key', $data['idempotency_key'])->first();
        if ($existing) {
            if ((int) $existing->recommendation_id !== $item->id || $existing->event_type !== $data['event_type']) {
                abort(409, 'Idempotency key was already used.');
            }

            $event = ['id' => $existing->id, 'status' => $item->status];
            if ($existing->event_type === 'rating') {
                $metadata = json_decode($existing->metadata ?? '{}', true);
                $event['rating'] = isset($metadata['rating']) ? (int) $metadata['rating'] : null;
            }

            return response()->json(['data' => $event]);
        }

        $event = DB::transaction(function () use ($request, $item, $data) {
            $item = Recommendation::whereKey($item->id)->lockForUpdate()->firstOrFail();
            $status = match ($data['event_type']) {
                'save' => 'saved', 'hide' => 'hidden', 'restore' => 'generated', 'view' => $item->status === 'generated' ? 'viewed' : $item->status,
                'click' => in_array($item->status, ['generated', 'viewed'], true) ? 'clicked' : $item->status,
                'apply' => 'accepted', default => $item->status,
            };
            $item->status = $status;
            $item->suppressed_until = $status === 'hidden' ? now()->addDays((int) config('talent.recommendation_suppression_days', 30)) : null;
            $item->save();
            $id = DB::table('recommendation_events')->insertGetId([
                'recommendation_id' => $item->id, 'user_id' => $request->user()->id,
                'event_type' => $data['event_type'], 'version' => $data['version'],
                'idempotency_key' => $data['idempotency_key'],
                'metadata' => json_encode(['reason' => $data['reason'] ?? null, 'rating' => $data['rating'] ?? null]),
                'occurred_at' => now(), 'created_at' => now(), 'updated_at' => now(),
            ]);
            $this->audit($request->user()->id, 'recommendation.'.$data['event_type'], 'recommendation', $item->id, null, ['event_id' => $id, 'version' => $data['version']], 'recommendation_feedback');

            $event = ['id' => $id, 'status' => $status];
            if ($data['event_type'] === 'rating') {
                $event['rating'] = (int) $data['rating'];
            }

            return $event;
        });

        return response()->json(['data' => $event], 201);
    }

    public function report(Request $request, int $recommendation): JsonResponse
    {
        $data = $request->validate([
            'version' => ['required', 'string', 'max:100'],
            'category' => ['required', Rule::in(['unsafe', 'irrelevant', 'unfair'])],
            'comment' => ['sometimes', 'nullable', 'string', 'max:500'],
            'idempotency_key' => ['required', 'string', 'max:191'],
        ]);
        $item = $this->owned($request, $recommendation);
        if ($data['version'] !== $item->algorithm_version) {
            abort(409, 'Recommendation version has changed.');
        }
        if ($request->header('Idempotency-Key') !== $data['idempotency_key']) {
            abort(422, 'Idempotency key mismatch.');
        }
        $existing = DB::table('recommendation_reports')->where('user_id', $request->user()->id)->where('idempotency_key', $data['idempotency_key'])->first();
        if ($existing && ((int) $existing->recommendation_id !== $item->id || $existing->category !== $data['category'])) {
            abort(409, 'Idempotency key was already used.');
        }
        if ($existing) {
            return response()->json(['data' => ['id' => $existing->id, 'status' => $existing->status]]);
        }

        $id = DB::table('recommendation_reports')->insertGetId([
            'recommendation_id' => $item->id, 'user_id' => $request->user()->id,
            'version' => $data['version'], 'category' => $data['category'],
            'comment' => $data['comment'] ?? null, 'idempotency_key' => $data['idempotency_key'],
            'status' => 'pending', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->audit($request->user()->id, 'recommendation.reported', 'recommendation', $item->id, null, ['report_id' => $id, 'category' => $data['category']], 'recommendation_report');

        return response()->json(['data' => ['id' => $id, 'status' => 'pending']], 201);
    }

    private function owned(Request $request, int $id): Recommendation
    {
        return Recommendation::where('user_id', $request->user()->id)->findOrFail($id);
    }

    private function card(Recommendation $item, Request $request, ?int $rank = null): ?array
    {
        $type = match ($item->type) {
            'learning_resource' => 'resource', 'career_role' => 'role', default => $item->type
        };
        $target = null;
        if ($type === 'project') {
            $access = app(ProjectAccessService::class);
            if (! $access->canAccessId((int) $item->candidate_id, $request->user())) {
                return null;
            }
            $target = Project::find($item->candidate_id);
        } elseif ($type === 'resource') {
            $target = LearningResource::whereKey($item->candidate_id)->where('status', 'active')->whereNotNull('approved_at')->first();
        } elseif ($type === 'role') {
            $target = CareerRole::selectable()->find($item->candidate_id);
        } elseif ($type === 'assessment' && $item->candidate_type !== 'baseline_assessment') {
            return null;
        } elseif ($type !== 'assessment') {
            return null;
        }
        if ($type !== 'assessment' && ! $target) {
            return null;
        }

        $title = $target?->title ?? 'Baseline assessment';
        $titleAr = $target?->title_ar
            ?: ($type === 'role' ? ArabicCatalog::label('roles', $title)
                : ($type === 'assessment' ? 'تقييم المهارات الأولي' : null));

        return [
            ...(app()->isLocale('ar') && $titleAr ? ['title_ar' => $titleAr] : []),
            ...ArabicMatching::fields(['reason' => $item->reasons, 'limiting_factors' => $item->limiting_factors ?? []]),
            'id' => $item->id, 'item_id' => $item->candidate_id,
            'project_id' => $type === 'project' ? $item->candidate_id : null,
            'career_role_id' => $type === 'role' ? $item->candidate_id : null,
            'type' => $type, 'title' => $target?->title ?? 'Baseline assessment',
            'reason' => $item->reasons, 'limiting_factors' => $item->limiting_factors ?? [],
            ...ArabicMatching::fields(['limiting_factors' => $item->limiting_factors ?? []]),
            'score_components' => $item->weighted_contributions ?? $item->factors ?? [],
            'rank' => $item->score !== null ? ($item->engine_rank ?? $rank) : null, 'eligible' => $item->eligibility_state === 'eligible',
            'actionable' => $item->eligibility_state === 'eligible' && (! $item->expires_at || $item->expires_at->isFuture()),
            'status' => $item->status, 'saved' => $item->status === 'saved',
            'algorithm_version' => $item->algorithm_version, 'config_version' => $item->configuration_version,
            'generated_at' => $item->generated_at?->toIso8601String(),
            'expires_at' => $item->expires_at?->toIso8601String(),
            'assessment_type' => $type === 'assessment' ? 'baseline' : null,
            'resource_type' => $type === 'resource' ? $target->type : null,
            'level' => $type === 'resource' ? $target->level : null,
            'estimated_effort' => $type === 'resource' ? $target->effort_hours : null,
            'action_url' => $type === 'resource' ? $target->url : ($type === 'assessment' ? '/register/assessment' : null),
            'target_skill' => $type === 'resource' ? $target->skill?->name : null,
            'rating_options' => [1, 2, 3, 4, 5],
        ];
    }
}
