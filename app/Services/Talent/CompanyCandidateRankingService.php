<?php

namespace App\Services\Talent;

use App\Exceptions\IntelligenceException;
use App\Models\LearnerSkill;
use App\Models\ProfessionalRecordItem;
use App\Models\Project;
use App\Models\SkillEvidence;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\Intelligence\IntelligenceClient;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class CompanyCandidateRankingService
{
    private const ALGORITHM_VERSION = 'company-candidate-ranking-v1';

    private const CONFIGURATION_VERSION = 'company-candidate-ranking-config-v1';

    public function __construct(
        private readonly TalentDiscoveryService $discovery,
        private readonly IntelligenceClient $client,
    ) {}

    public function paginate(User $viewer, array $filters, string $requestId): LengthAwarePaginator
    {
        if (! (bool) config('services.data_science.company_ranking_enabled', false)) {
            throw new IntelligenceException('Company candidate ranking is not enabled.', 503, 'INTELLIGENCE_NOT_CONFIGURED');
        }

        $organizationId = $viewer->organizations()->wherePivot('role_in_org', 'admin')
            ->wherePivot('status', 'active')->value('organizations.id');
        $project = Project::query()->whereKey($filters['project_id'])
            ->where('organization_id', $organizationId)
            ->whereIn('status', [Project::STATUS_APPROVED, Project::STATUS_OPEN, Project::STATUS_SELECTION, Project::STATUS_ACTIVE])
            ->with('requiredSkills.skill:id,name')->firstOrFail();

        $profiles = $this->discovery->rankingProfiles($viewer, $filters)
            ->filter(fn (StudentProfile $profile) => in_array('profile', $profile->talentConsent?->visible_sections ?? [], true))
            ->values();
        if ($profiles->count() > 1000) {
            abort(422, 'Narrow the search to at most 1000 discoverable candidates.');
        }

        $payload = $this->payload($project, (int) $organizationId, $profiles, $requestId);
        $response = $this->client->post(
            (string) config('services.data_science.company_ranking_path', '/api/v1/company-candidate-ranking'),
            $payload, $requestId, 'company_candidate_ranking',
        );
        $this->validate($payload, $response);

        // Consent can be withdrawn while the intelligence service is working.
        $current = $this->discovery->rankingProfiles($viewer, $filters)
            ->keyBy('user_id');
        $cards = $this->discovery->rankingCards($profiles);
        $original = $profiles->keyBy('user_id');
        $ranked = [];
        foreach ($response['results'] as $result) {
            $id = (int) $result['candidate_id'];
            if (! $current->has($id) || ! $this->sameConsent($original[$id], $current[$id])) {
                continue;
            }
            $card = $cards[$id];
            $card['rank'] = count($ranked) + 1;
            $card['match_score'] = (float) $result['score'];
            $card['rationale'] = [
                'config_version' => $response['configuration_version'],
                'factors' => collect($result['score_components'])->map(fn (array $component, string $key) => [
                    'key' => $key,
                    'weight' => (float) $component['weight'],
                    'contribution' => (float) $component['contribution'],
                    'evidence' => $component['applicable'] ? implode(' ', $result['reasons']) : '',
                ])->values()->all(),
                'limitations' => $result['limiting_factors'],
            ];
            $ranked[] = $card;
        }

        $page = max(1, (int) ($filters['page'] ?? 1));
        $perPage = max(1, min((int) ($filters['per_page'] ?? TalentDiscoveryService::DEFAULT_PER_PAGE), TalentDiscoveryService::MAX_PER_PAGE));

        return new LengthAwarePaginator(array_slice($ranked, ($page - 1) * $perPage, $perPage), count($ranked), $perPage, $page);
    }

    private function payload(Project $project, int $organizationId, Collection $profiles, string $requestId): array
    {
        $profileIds = $profiles->pluck('id')->all();
        $userIds = $profiles->pluck('user_id')->all();
        $required = $project->requiredSkills->pluck('skill_id')->all();
        $levels = $required === [] || $userIds === [] ? collect() : LearnerSkill::query()
            ->whereIn('learner_id', $userIds)->whereIn('skill_id', $required)->get()
            ->groupBy('learner_id');
        $verifiedSkills = $required === [] || $profileIds === [] ? collect() : SkillEvidence::query()
            ->whereIn('student_profile_id', $profileIds)->whereIn('skill_id', $required)
            ->where('verification_status', SkillEvidence::STATUS_VERIFIED)
            ->selectRaw('student_profile_id, skill_id, COUNT(*) as evidence_count')
            ->groupBy('student_profile_id', 'skill_id')->get()
            ->groupBy('student_profile_id');
        $records = $profileIds === [] ? collect() : ProfessionalRecordItem::query()
            ->whereIn('student_profile_id', $profileIds)
            ->where('item_type', ProfessionalRecordItem::TYPE_PROJECT)
            ->where('status', ProfessionalRecordItem::STATUS_ACTIVE)
            ->where('visibility', ProfessionalRecordItem::VISIBILITY_PUBLIC)
            ->where('verification_state', ProfessionalRecordItem::VERIFICATION_VERIFIED)
            ->where('source_type', 'project')->whereNotNull('source_id')
            ->get(['student_profile_id', 'source_id'])->groupBy('student_profile_id');
        $projectDomains = Project::whereIn('id', $records->collapse()->pluck('source_id')->unique()->all())
            ->get(['id', 'domain'])->keyBy('id');

        $candidates = $profiles->map(function (StudentProfile $profile) use ($levels, $verifiedSkills, $records, $projectDomains) {
            $sections = array_values(array_intersect($profile->talentConsent->visible_sections ?? [], ProfessionalRecordItem::SECTIONS));
            $verifiedBySkill = $verifiedSkills->get($profile->id, collect())->keyBy('skill_id');
            $skills = in_array('skill', $sections, true)
                ? $levels->get($profile->user_id, collect())->filter(fn ($skill) => $verifiedBySkill->has($skill->skill_id))
                    ->map(fn ($skill) => [
                        'skill_id' => (int) $skill->skill_id,
                        'level' => max(0, min(5, (float) $skill->level)),
                        'verified' => true,
                        'evidence_count' => (int) $verifiedBySkill[$skill->skill_id]->evidence_count,
                    ])->values()->all()
                : [];
            $projects = in_array('project', $sections, true)
                ? $records->get($profile->id, collect())->unique('source_id')
                    ->filter(fn ($record) => $projectDomains->has($record->source_id))
                    ->map(fn ($record) => [
                        'project_id' => (int) $record->source_id,
                        'domain' => $projectDomains[$record->source_id]->domain,
                        'verified' => true,
                    ])->values()->all()
                : [];

            return [
                'candidate_id' => (int) $profile->user_id,
                'consent_confirmed' => true,
                'permitted_sections' => $sections,
                'eligible' => true,
                'skills' => $skills,
                'projects' => $projects,
                'readiness_score' => in_array('evaluation', $sections, true) && $profile->latest_readiness_score !== null
                    ? max(0, min(100, (float) $profile->latest_readiness_score)) : null,
                'availability' => in_array('profile', $sections, true) ? $profile->availability : null,
                'preferred_work_type' => in_array('profile', $sections, true) ? $profile->preferred_work_type : null,
            ];
        })->all();

        return [
            'request_id' => $requestId,
            'algorithm_version' => self::ALGORITHM_VERSION,
            'configuration_version' => self::CONFIGURATION_VERSION,
            'as_of' => now()->utc()->toIso8601String(),
            'organization_id' => $organizationId,
            'job' => [
                'project_id' => (int) $project->id,
                'title' => $project->title,
                'domain' => $project->domain,
                'required_skills' => $project->requiredSkills->map(fn ($skill) => [
                    'skill_id' => (int) $skill->skill_id,
                    'skill_name' => $skill->skill?->name,
                    'minimum_level' => max(0, min(5, (float) $skill->minimum_level)),
                    'is_critical' => (bool) $skill->is_critical_entry,
                ])->values()->all(),
                'work_mode' => $project->work_mode,
                'schedule' => $project->schedule,
                'min_verified_projects' => 1,
            ],
            'candidates' => $candidates,
            'options' => ['limit' => 1000, 'minimum_score' => 0],
        ];
    }

    private function validate(array $payload, array $response): void
    {
        foreach (['request_id', 'algorithm_version', 'configuration_version'] as $field) {
            if (($response[$field] ?? null) !== $payload[$field]) {
                $this->invalid();
            }
        }
        if (! is_array($response['results'] ?? null) || ! is_array($response['diagnostics'] ?? null)
            || ! is_array($response['configuration'] ?? null) || ! is_string($response['computed_at'] ?? null)
            || strtotime($response['computed_at']) === false) {
            $this->invalid();
        }
        $allowed = array_fill_keys(array_column($payload['candidates'], 'candidate_id'), true);
        $seen = [];
        $previousScore = null;
        foreach ($response['results'] as $index => $result) {
            if (! is_array($result) || ! is_int($result['candidate_id'] ?? null)
                || ! isset($allowed[$result['candidate_id']]) || isset($seen[$result['candidate_id']])
                || ($result['rank'] ?? null) !== $index + 1
                || ! is_numeric($result['score'] ?? null) || $result['score'] < 0 || $result['score'] > 100
                || ! is_array($result['score_components'] ?? null)
                || ! is_array($result['reasons'] ?? null)
                || ! is_array($result['limiting_factors'] ?? null)) {
                $this->invalid();
            }
            if (array_filter($result['reasons'], fn ($reason) => ! is_string($reason)) !== []
                || array_filter($result['limiting_factors'], fn ($factor) => ! is_string($factor)) !== []
                || ($previousScore !== null && (float) $result['score'] > $previousScore)) {
                $this->invalid();
            }
            $previousScore = (float) $result['score'];
            $seen[$result['candidate_id']] = true;
            $contributions = 0.0;
            foreach (['skill_match', 'verified_projects', 'readiness', 'availability_fit'] as $factor) {
                $component = $result['score_components'][$factor] ?? null;
                if (! is_array($component) || ! is_numeric($component['score'] ?? null)
                    || ! is_numeric($component['weight'] ?? null)
                    || ! is_numeric($component['contribution'] ?? null)
                    || ! is_bool($component['applicable'] ?? null)
                    || $component['score'] < 0 || $component['score'] > 100
                    || $component['weight'] < 0 || $component['weight'] > 1
                    || $component['contribution'] < 0 || $component['contribution'] > 100) {
                    $this->invalid();
                }
                $contributions += (float) $component['contribution'];
            }
            if (abs($contributions - (float) $result['score']) > 0.02) {
                $this->invalid();
            }
        }
    }

    private function sameConsent(StudentProfile $before, StudentProfile $after): bool
    {
        if (! $after->talentConsent?->company_visible || $before->visibility !== $after->visibility) {
            return false;
        }

        $old = $before->talentConsent->visible_sections ?? [];
        $new = $after->talentConsent->visible_sections ?? [];
        sort($old);
        sort($new);

        return $old === $new;
    }

    private function invalid(): never
    {
        throw new IntelligenceException('Company ranking returned an invalid response.', 502, 'INTELLIGENCE_INVALID_RESPONSE');
    }
}
