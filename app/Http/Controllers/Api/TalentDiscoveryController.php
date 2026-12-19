<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\IntelligenceException;
use App\Http\Controllers\Controller;
use App\Http\Resources\TalentCardResource;
use App\Http\Resources\TalentProfileResource;
use App\Services\Talent\CompanyCandidateRankingService;
use App\Services\Talent\TalentDiscoveryService;
use App\Traits\AuditsActions;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TalentDiscoveryController extends Controller
{
    use AuditsActions;

    public function __construct(private readonly TalentDiscoveryService $talent) {}

    public function index(Request $request): JsonResponse
    {
        $requestId = $this->requestId($request);
        $filters = $this->validatedFilters($request);
        try {
            $page = isset($filters['project_id'])
                ? app(CompanyCandidateRankingService::class)->paginate($request->user(), $filters, $requestId)
                : $this->talent->paginate($request->user(), $filters);
        } catch (IntelligenceException $e) {
            return response()->json(['success' => false, 'code' => $e->codeName, 'message' => $e->getMessage(), 'request_id' => $requestId], $e->status === 422 ? 502 : $e->status);
        }
        $this->audit($request->user()->id, 'talent.search', 'talent_search', null, null, [
            'filter_keys' => array_keys(array_filter($request->only(['search', 'career_role', 'min_readiness', 'skills', 'availability', 'readiness_band', 'project_experience']), fn ($value) => $value !== null && $value !== '')),
            'result_count' => $page->total(),
        ], 'talent_discovery', $requestId, $request->ip(), $request->userAgent());

        return response()->json([
            'success' => true,
            'message' => 'Discoverable talent retrieved successfully.',
            'data' => TalentCardResource::collection($page->items()),
            'meta' => [
                'current_page' => $page->currentPage(),
                'last_page' => $page->lastPage(),
                'per_page' => $page->perPage(),
                'total' => $page->total(),
                'ranking_version' => isset($filters['project_id']) ? 'company-candidate-ranking-v1' : null,
            ],
            'request_id' => $requestId,
        ]);
    }

    public function show(Request $request, int $student): JsonResponse
    {
        $requestId = $this->requestId($request);

        try {
            $profile = $this->talent->profile($request->user(), $student);
        } catch (NotFoundHttpException) {
            return response()->json([
                'success' => false,
                'message' => 'No discoverable student with that id.',
                'request_id' => $requestId,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Talent profile retrieved successfully.',
            'data' => (new TalentProfileResource($profile))->resolve($request),
            'request_id' => $requestId,
        ]);
    }

    public function filters(Request $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Talent discovery filters retrieved successfully.',
            'data' => $this->talent->filters($request->user()),
            'request_id' => $this->requestId($request),
        ]);
    }

    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'career_role' => ['nullable', 'string', 'max:255'],
            'min_readiness' => ['nullable', 'numeric', 'between:0,100'],
            'readiness_band' => ['nullable', 'string', Rule::in(TalentDiscoveryService::READINESS_BANDS)],
            'availability' => ['nullable', 'string', 'max:100'],
            'skills' => ['nullable', 'integer', 'min:1'],
            'project_experience' => ['nullable', Rule::in(['verified', 'none'])],
            'project_id' => ['nullable', 'integer', 'min:1'],
            'sort' => ['nullable', 'string', Rule::in(TalentDiscoveryService::SORTS)],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'between:1,'.TalentDiscoveryService::MAX_PER_PAGE],
        ]);
    }

    private function requestId(Request $request): string
    {
        return (string) ($request->header('X-Request-ID') ?: Str::uuid());
    }
}
