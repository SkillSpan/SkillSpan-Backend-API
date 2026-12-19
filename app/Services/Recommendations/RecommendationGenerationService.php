<?php

namespace App\Services\Recommendations;

use App\Exceptions\IntelligenceException;
use App\Models\Recommendation;
use App\Models\User;
use App\Services\Intelligence\IntelligenceClient;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RecommendationGenerationService
{
    private const TYPE_MAP = [
        'project' => ['project', 'project'],
        'resource' => ['learning_resource', 'learning_resource'],
        'assessment' => ['assessment', 'baseline_assessment'],
        'role' => ['career_role', 'career_role'],
    ];

    public function __construct(
        private readonly RecommendationPayloadBuilder $builder,
        private readonly IntelligenceClient $client,
    ) {}

    public function ensureFresh(User $learner): array
    {
        if (! (bool) config('services.data_science.recommendations_enabled', false)) {
            throw new IntelligenceException('Recommendations are not enabled for this intelligence service.', 503, 'INTELLIGENCE_NOT_CONFIGURED');
        }

        $cacheKey = 'recommendation-engine-v1:user:'.$learner->id;
        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }

        $requestId = (string) Str::uuid();
        $payload = $this->builder->build($learner, $requestId);
        $response = $this->client->post(
            (string) config('services.data_science.recommendations_path', '/api/v1/recommendations'),
            $payload,
            $requestId,
            'recommendations',
        );
        $this->validate($payload, $response);
        $this->persist($learner, $payload, $response);
        Cache::put($cacheKey, $response, now()->addMinutes(5));

        return $response;
    }

    private function validate(array $payload, array $response): void
    {
        foreach (['request_id', 'algorithm_version', 'configuration_version'] as $key) {
            if (($response[$key] ?? null) !== $payload[$key]) {
                $this->invalid('Response '.$key.' does not match the request.');
            }
        }
        if (! is_array($response['configuration'] ?? null)
            || ! is_array($response['diagnostics'] ?? null)
            || ! is_array($response['results'] ?? null)
            || ! is_string($response['computed_at'] ?? null)
            || strtotime($response['computed_at']) === false) {
            $this->invalid('Response is missing generation metadata.');
        }
        if ($response['results'] === [] && ! is_array($response['no_results'] ?? null)) {
            $this->invalid('Empty response is missing no_results details.');
        }

        $allowed = [];
        foreach (['projects' => 'project', 'resources' => 'resource', 'assessments' => 'assessment', 'roles' => 'role'] as $key => $type) {
            foreach ($payload['candidates'][$key] as $candidate) {
                $allowed[$type.':'.$candidate['id']] = true;
            }
        }
        $seen = [];
        $ranks = [];
        foreach ($response['results'] as $result) {
            if (! is_array($result)
                || ! is_string($result['item_type'] ?? null)
                || ! is_int($result['item_id'] ?? null)
                || ! isset($allowed[$result['item_type'].':'.$result['item_id']])
                || ! is_int($result['rank'] ?? null)
                || ! is_numeric($result['score'] ?? null)
                || $result['score'] < 0 || $result['score'] > 100
                || ! is_array($result['reasons'] ?? null)
                || ! is_array($result['matched_skills'] ?? null)
                || ! is_array($result['gaps'] ?? null)
                || ! is_array($result['limiting_factors'] ?? null)
                || ! is_array($result['score_components'] ?? null)) {
                $this->invalid('Response contains an invalid or unapproved recommendation.');
            }
            $contributions = 0.0;
            foreach (['skill_match', 'career_relevance', 'interest_match', 'level_fit', 'availability_fit'] as $factor) {
                $component = $result['score_components'][$factor] ?? null;
                if (! is_array($component) || ! is_numeric($component['score'] ?? null)
                    || ! is_numeric($component['weight'] ?? null)
                    || ! is_numeric($component['contribution'] ?? null)
                    || ! is_bool($component['applicable'] ?? null)
                    || $component['score'] < 0 || $component['score'] > 100
                    || $component['weight'] < 0 || $component['weight'] > 1) {
                    $this->invalid('Response contains invalid recommendation score components.');
                }
                $contributions += (float) $component['contribution'];
            }
            if (abs($contributions - (float) $result['score']) > 0.02) {
                $this->invalid('Recommendation score components do not match the total.');
            }
            foreach (['reasons', 'limiting_factors'] as $field) {
                if (array_filter($result[$field], fn ($value) => ! is_string($value)) !== []) {
                    $this->invalid('Response explanation contains invalid text.');
                }
            }
            $key = $result['item_type'].':'.$result['item_id'];
            if (isset($seen[$key]) || isset($ranks[$result['rank']])) {
                $this->invalid('Response contains duplicate items or ranks.');
            }
            $seen[$key] = true;
            $ranks[$result['rank']] = true;
        }
        ksort($ranks);
        if (count($ranks) > (int) $payload['options']['limit']
            || ($ranks !== [] && array_keys($ranks) !== range(1, count($ranks)))) {
            $this->invalid('Response ranks are not contiguous.');
        }
    }

    private function persist(User $learner, array $payload, array $response): void
    {
        DB::transaction(function () use ($learner, $payload, $response) {
            User::whereKey($learner->id)->lockForUpdate()->firstOrFail();
            $keep = [];
            foreach ($response['results'] as $result) {
                [$type, $candidateType] = self::TYPE_MAP[$result['item_type']];
                $dedupKey = hash('sha256', implode(':', [
                    'recommendation-engine-v1', $learner->id, $candidateType, $result['item_id'],
                ]));
                $keep[] = $dedupKey;
                $item = Recommendation::firstOrNew(['dedup_key' => $dedupKey]);
                $status = $item->exists ? $item->status : 'generated';
                if ($status === 'expired' || ($status === 'hidden' && $item->suppressed_until?->isPast())) {
                    $status = 'generated';
                }
                $item->fill([
                    'user_id' => $learner->id,
                    'type' => $type,
                    'candidate_type' => $candidateType,
                    'candidate_id' => $result['item_id'],
                    'score' => $result['score'],
                    'reasons' => implode("\n", $result['reasons']),
                    'limiting_factors' => $result['limiting_factors'],
                    'matched_skills' => $result['matched_skills'],
                    'gaps' => $result['gaps'],
                    'weighted_contributions' => $result['score_components'],
                    'engine_rank' => $result['rank'],
                    'engine_configuration' => $response['configuration'],
                    'algorithm_version' => $response['algorithm_version'],
                    'configuration_version' => $response['configuration_version'],
                    'eligibility_state' => 'eligible',
                    'matching_state' => 'scored',
                    'generated_at' => $response['computed_at'],
                    'expires_at' => null,
                    'status' => $status,
                ]);
                $item->save();
            }

            $stale = Recommendation::where('user_id', $learner->id)
                ->where('algorithm_version', 'recommendation-engine-v1')
                ->whereNotIn('status', ['saved', 'hidden']);
            if ($keep !== []) {
                $stale->whereNotIn('dedup_key', $keep);
            }
            $stale->update(['status' => 'expired', 'expires_at' => now()]);

            $available = [];
            foreach (['projects' => 'project', 'resources' => 'learning_resource', 'assessments' => 'baseline_assessment', 'roles' => 'career_role'] as $group => $candidateType) {
                foreach ($payload['candidates'][$group] as $candidate) {
                    $available[] = hash('sha256', implode(':', [
                        'recommendation-engine-v1', $learner->id, $candidateType, $candidate['id'],
                    ]));
                }
            }
            $unavailableSaved = Recommendation::where('user_id', $learner->id)
                ->where('algorithm_version', 'recommendation-engine-v1')->where('status', 'saved');
            if ($available !== []) {
                $unavailableSaved->whereNotIn('dedup_key', $available);
            }
            $unavailableSaved->update(['status' => 'expired', 'expires_at' => now()]);
        });
    }

    private function invalid(string $message): never
    {
        throw new IntelligenceException($message, 502, 'INTELLIGENCE_INVALID_RESPONSE');
    }
}
