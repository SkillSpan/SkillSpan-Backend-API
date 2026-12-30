<?php

namespace App\Services\Talent;

use App\Models\CareerRole;
use App\Models\Evaluation;
use App\Models\LearnerSkill;
use App\Models\ProfessionalRecordItem;
use App\Models\ProjectTeam;
use App\Models\ProjectTeamMember;
use App\Models\ReadinessResult;
use App\Models\Skill;
use App\Models\SkillEvidence;
use App\Models\StudentProfile;
use App\Models\User;
use App\Support\ArabicCatalog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TalentDiscoveryService
{
    public const DEFAULT_PER_PAGE = 15;

    public const MAX_PER_PAGE = 100;

    public const MAX_SKILL_LEVEL = 5;

    public const SORTS = ['readiness', 'recent'];

    public const DEFAULT_SORT = 'readiness';

    private const CARD_SKILL_LIMIT = 3;

    private const DETAIL_SKILL_LIMIT = 20;

    private const PROJECT_LIMIT = 20;

    public function paginate(User $viewer, array $filters): LengthAwarePaginator
    {
        $profiles = $this->query($viewer, $filters)
            ->with(['user', 'primaryCareerRole', 'talentConsent', 'talentContactPreference'])
            ->paginate($this->perPage($filters), ['*'], 'page', $this->page($filters));

        $skills = $this->skillsFor($profiles->getCollection());

        $profiles->setCollection(
            $profiles->getCollection()->map(
                fn (StudentProfile $profile, int $index) => $this->card($profile, $skills) + [
                    'rank' => ($filters['sort'] ?? self::DEFAULT_SORT) === 'readiness' ? ($profiles->currentPage() - 1) * $profiles->perPage() + $index + 1 : null,
                ]
            )
        );

        return $profiles;
    }

    public function rankingProfiles(User $viewer, array $filters): Collection
    {
        return $this->query($viewer, $filters)
            ->with(['user', 'primaryCareerRole', 'talentConsent', 'talentContactPreference'])
            ->limit(1001)->get();
    }

    public function rankingCards(Collection $profiles): Collection
    {
        $skills = $this->skillsFor($profiles);

        return $profiles->mapWithKeys(fn (StudentProfile $profile) => [
            (int) $profile->user_id => $this->card($profile, $skills),
        ]);
    }

    public function visibleStudentIds(User $viewer): array
    {
        return $this->permittedQuery($viewer)
            ->with('user:id')
            ->get()
            ->map(fn (StudentProfile $profile) => (int) $profile->user_id)
            ->values()
            ->all();
    }

    public function profile(User $viewer, int $studentId): array
    {
        $profile = $this->query($viewer, [])
            ->with(['user', 'primaryCareerRole', 'talentConsent', 'talentContactPreference'])
            ->where('student_profiles.user_id', $studentId)
            ->first();

        if ($profile === null) {
            throw new NotFoundHttpException('No discoverable student with that id.');
        }

        $skills = $this->skillsFor(collect([$profile]))->get($studentId, collect());

        $sections = $profile->talentConsent?->visible_sections ?? [];

        return $this->identity($profile) + [
            'bio' => in_array('profile', $sections, true) ? $profile->bio : null,
            'interests' => in_array('profile', $sections, true) ? ($profile->interests ?? []) : [],
            'academic_level' => in_array('profile', $sections, true) ? $profile->academic_level : null,
            'expected_graduation' => in_array('profile', $sections, true) ? $profile->expected_graduation : null,
            'graduation_status' => in_array('profile', $sections, true) ? (bool) $profile->graduation_status : null,
            'skills' => in_array('skill', $sections, true) ? array_slice($skills->all(), 0, self::DETAIL_SKILL_LIMIT) : [],
            'projects' => in_array('project', $sections, true) ? $this->projects($profile) : [],
            'evaluation' => in_array('evaluation', $sections, true) ? $this->evaluation($profile) : null,
            'evidence' => $this->permittedEvidence($profile, $sections),
        ];
    }

    public const READINESS_BANDS = [
        'foundation_needed',
        'developing',
        'moderate_readiness',
        'near_ready',
        'highly_ready',
    ];

    public function filters(User $viewer): array
    {
        $visibleProfileIds = $this->permittedQuery($viewer)->whereHas('talentConsent', fn (Builder $q) => $q->whereJsonContains('visible_sections', 'skill'))->select('student_profiles.id');
        $skillIds = SkillEvidence::query()->whereIn('student_profile_id', $visibleProfileIds)
            ->where('verification_status', 'verified')->distinct()->pluck('skill_id');
        $skills = Skill::whereIn('id', $skillIds)->orderBy('name')->limit(100)->get(['id', 'name'])
            ->map(fn (Skill $skill) => ['id' => $skill->id, 'name' => $skill->name, ...ArabicCatalog::field('name', 'skills', $skill->name)])->all();
        $careerRoles = CareerRole::query()
            ->whereIn('id', function ($sub) use ($viewer) {
                $sub->select('student_profiles.primary_career_role_id')
                    ->from('student_profiles')
                    ->whereNotNull('student_profiles.primary_career_role_id')
                    ->whereIn(
                        'student_profiles.id',
                        $this->permittedQuery($viewer)->select('student_profiles.id'),
                    );
            })
            ->orderBy('title')
            ->get(['id', 'title', 'slug'])
            ->map(fn (CareerRole $role) => [
                'id' => (int) $role->id,
                'title' => $role->title,
                ...ArabicCatalog::field('title', 'roles', $role->title),
                'slug' => $role->slug,
            ])
            ->values()
            ->all();

        return [
            'career_roles' => $careerRoles,
            'readiness_bands' => self::READINESS_BANDS,
            'availability' => StudentProfile::query()->whereIn('id', $this->permittedQuery($viewer)->select('student_profiles.id'))
                ->whereNotNull('availability')->distinct()->orderBy('availability')->pluck('availability')->all(),
            'skills' => $skills,
            'project_experience' => [
                ['id' => 'verified', 'labels' => ['en' => 'Verified project experience', 'ar' => 'خبرة مشاريع موثقة']],
                ['id' => 'none', 'labels' => ['en' => 'No verified project experience', 'ar' => 'دون خبرة مشاريع موثقة']],
            ],
            'supported_filters' => ['readiness_band', 'availability', 'skills', 'project_experience'],
        ];
    }

    private function query(User $viewer, array $filters): Builder
    {
        $query = $this->permittedQuery($viewer);

        $this->applyFilters($query, $filters);
        $this->applySort($query, $filters['sort'] ?? self::DEFAULT_SORT);

        return $query->select('student_profiles.*')->addSelect([
            'latest_readiness_score' => $this->latestReadinessValue('score'),
            'latest_readiness_band' => $this->latestReadinessValue('band'),
            'latest_readiness_calculated_at' => $this->latestReadinessValue('calculated_at'),
            'latest_readiness_config_version' => $this->latestReadinessValue('configuration_version'),
        ]);
    }

    private function permittedQuery(User $viewer): Builder
    {
        $organizationId = $viewer->organizations()
            ->wherePivot('role_in_org', 'admin')->wherePivot('status', 'active')
            ->value('organizations.id');
        $organizationIds = $organizationId === null ? [] : [(int) $organizationId];

        return StudentProfile::query()
            ->whereHas('user', fn (Builder $user) => $user->where('status', 'active'))
            ->where(function (Builder $visible) use ($organizationIds) {
                $visible->where('student_profiles.visibility', 'public');
                $visible->orWhere(function (Builder $orgScoped) use ($organizationIds) {
                    $orgScoped->where('student_profiles.visibility', 'organization_only')
                        ->whereHas('user.organizations', fn ($orgQuery) => $orgQuery->whereIn('organizations.id', $organizationIds));
                });
            })
            ->whereHas('talentConsent', fn (Builder $q) => $q->where('company_visible', true)
                ->whereJsonContains('visible_sections', 'profile'));
    }

    private function applyFilters(Builder $query, array $filters): void
    {
        $search = trim((string) ($filters['search'] ?? ''));

        if ($search !== '') {
            $like = '%'.$search.'%';

            $query->where(function (Builder $inner) use ($like) {
                $inner->whereHas('user', fn (Builder $user) => $user->where('name', 'like', $like))
                    ->orWhereHas('primaryCareerRole', fn (Builder $role) => $role->where('title', 'like', $like));
            });
        }

        $careerRole = $filters['career_role'] ?? null;

        if ($careerRole !== null && $careerRole !== '') {
            $query->whereHas('primaryCareerRole', function (Builder $role) use ($careerRole) {
                $role->where(function (Builder $match) use ($careerRole) {
                    $match->where('career_roles.slug', (string) $careerRole);

                    if (ctype_digit((string) $careerRole)) {
                        $match->orWhere('career_roles.id', (int) $careerRole);
                    }
                });
            });
        }

        $minReadiness = $filters['min_readiness'] ?? null;

        if ($minReadiness !== null && $minReadiness !== '') {
            $query->whereHas('talentConsent', fn (Builder $q) => $q->whereJsonContains('visible_sections', 'evaluation'));
            $query->whereRaw(
                '('.$this->latestReadinessSql('score').') >= ?',
                [(float) $minReadiness],
            );
        }
        if (! empty($filters['readiness_band'])) {
            $query->whereHas('talentConsent', fn (Builder $q) => $q->whereJsonContains('visible_sections', 'evaluation'));
            $query->whereRaw('('.$this->latestReadinessSql('band').') = ?', [$filters['readiness_band']]);
        }
        if (! empty($filters['availability'])) {
            $query->where('student_profiles.availability', $filters['availability']);
        }
        if (! empty($filters['skills'])) {
            $query->whereHas('talentConsent', fn (Builder $q) => $q->whereJsonContains('visible_sections', 'skill'))
                ->whereHas('skillEvidences', fn (Builder $q) => $q->where('skill_id', $filters['skills'])->where('verification_status', 'verified'));
        }
        if (! empty($filters['project_experience'])) {
            $hasVerified = fn (Builder $q) => $q->where('item_type', 'project')->where('status', 'active')
                ->where('visibility', 'public')->where('verification_state', 'verified');
            if ($filters['project_experience'] === 'verified') {
                $query->whereHas('talentConsent', fn (Builder $q) => $q->whereJsonContains('visible_sections', 'project'))
                    ->whereHas('professionalRecordItems', $hasVerified);
            } else {
                $query->whereDoesntHave('professionalRecordItems', $hasVerified);
            }
        }
    }

    private function applySort(Builder $query, string $sort): void
    {
        match ($sort) {
            'recent' => $query->orderByDesc('student_profiles.updated_at'),
            default => $query->orderByDesc('latest_readiness_score'),
        };

        $query->orderByDesc('student_profiles.id');
    }

    private function latestReadinessValue(string $column): Builder
    {
        return ReadinessResult::query()
            ->select("readiness_results.{$column}")
            ->whereColumn('readiness_results.student_profile_id', 'student_profiles.id')
            ->whereExists(function ($consent) {
                $consent->selectRaw('1')->from('talent_visibility_consents')
                    ->whereColumn('talent_visibility_consents.student_id', 'student_profiles.user_id')
                    ->where('talent_visibility_consents.company_visible', true)
                    ->whereJsonContains('talent_visibility_consents.visible_sections', 'evaluation');
            })
            ->orderByDesc('readiness_results.calculated_at')
            ->orderByDesc('readiness_results.id')
            ->limit(1);
    }

    private function latestReadinessSql(string $column): string
    {
        return 'select readiness_results.'.$column
            .' from readiness_results'
            .' where readiness_results.student_profile_id = student_profiles.id'
            .' order by readiness_results.calculated_at desc, readiness_results.id desc'
            .' limit 1';
    }

    private function perPage(array $filters): int
    {
        $requested = (int) ($filters['per_page'] ?? self::DEFAULT_PER_PAGE);

        return max(1, min($requested ?: self::DEFAULT_PER_PAGE, self::MAX_PER_PAGE));
    }

    private function page(array $filters): int
    {
        return max(1, (int) ($filters['page'] ?? 1));
    }

    private function card(StudentProfile $profile, Collection $skillsByLearner): array
    {
        return $this->identity($profile) + [
            'top_skills' => in_array('skill', $profile->talentConsent?->visible_sections ?? [], true) ? $skillsByLearner->get($profile->user_id, collect())
                ->take(self::CARD_SKILL_LIMIT)
                ->values()
                ->all() : [],
        ];
    }

    private function identity(StudentProfile $profile): array
    {
        $score = in_array('evaluation', $profile->talentConsent?->visible_sections ?? [], true)
            ? $profile->latest_readiness_score : null;
        $sections = $profile->talentConsent?->visible_sections ?? [];
        $profileVisible = in_array('profile', $sections, true);

        return [
            'id' => (int) $profile->user_id,
            'name' => $profile->user?->name,
            'career_role' => $profile->primaryCareerRole === null ? null : [
                'id' => (int) $profile->primaryCareerRole->id,
                'title' => $profile->primaryCareerRole->title,
                ...ArabicCatalog::field('title', 'roles', $profile->primaryCareerRole->title),
                'slug' => $profile->primaryCareerRole->slug,
            ],
            'specialization' => $profileVisible ? $profile->specialization : null,
            'university_name' => $profileVisible ? $profile->university_name : null,
            'career_status' => $profileVisible ? $profile->career_status : null,
            'enrollment_status' => $profileVisible ? $profile->enrollment_status : null,
            'availability' => $profileVisible ? $profile->availability : null,
            'preferred_work_type' => $profileVisible ? $profile->preferred_work_type : null,
            'completeness_percent' => $profileVisible ? (int) $profile->completeness_percent : null,
            'visibility' => $profile->visibility,
            'contactable' => (bool) ($profile->talentContactPreference?->invitations_allowed || $profile->talentContactPreference?->messages_allowed),
            'contact_allowed' => (bool) ($profile->talentContactPreference?->invitations_allowed || $profile->talentContactPreference?->messages_allowed),
            'readiness' => [
                'score' => $score === null ? null : round((float) $score, 2),
                'band' => $score === null ? null : $this->bandFor((float) $score, $profile->latest_readiness_band),
            ],
            'freshness_at' => $score === null ? null : $profile->latest_readiness_calculated_at,
            'rationale' => [
                'config_version' => $score === null ? null : $profile->latest_readiness_config_version,
                'factors' => $score === null ? [] : [['key' => 'readiness', 'value' => round((float) $score, 2)]],
                'limitations' => ['Search ordering currently uses readiness or recency; no job-specific score is available.'],
            ],
        ];
    }

    private function bandFor(?float $score, ?string $band): ?string
    {
        if ($band !== null && $band !== '') {
            return $band;
        }

        if ($score === null) {
            return null;
        }

        foreach (config('readiness.bands', []) as $name => $range) {
            if ($score >= (float) $range['min'] && $score <= (float) $range['max']) {
                return $name;
            }
        }

        return null;
    }

    private function skillsFor(Collection $profiles): Collection
    {
        $userIds = $profiles->pluck('user_id')->unique()->values()->all();

        if ($userIds === []) {
            return collect();
        }

        $profileIds = $profiles->pluck('id')->all();

        $evidence = SkillEvidence::query()
            ->whereIn('student_profile_id', $profileIds)
            ->selectRaw(
                'student_profile_id, skill_id, COUNT(*) as evidence_count,'
                .' SUM(CASE WHEN verification_status = ? THEN 1 ELSE 0 END) as verified_count',
                ['verified'],
            )
            ->groupBy('student_profile_id', 'skill_id')
            ->get()
            ->keyBy(fn ($row) => $row->student_profile_id.':'.$row->skill_id);

        $profileIdByUser = $profiles->pluck('id', 'user_id');

        return LearnerSkill::query()
            ->whereIn('learner_id', $userIds)
            ->with('skill:id,name,category')
            ->orderByDesc('level')
            ->orderBy('skill_id')
            ->get()
            ->groupBy('learner_id')
            ->map(function (Collection $rows) use ($evidence, $profileIdByUser) {
                $profileId = $profileIdByUser[$rows->first()->learner_id] ?? null;

                return $rows->map(function (LearnerSkill $row) use ($evidence, $profileId) {
                    $counts = $evidence->get($profileId.':'.$row->skill_id);

                    return [
                        'name' => $row->skill?->name,
                        ...ArabicCatalog::field('name', 'skills', $row->skill?->name),
                        'category' => $row->skill?->category,
                        ...ArabicCatalog::field('category', 'categories', $row->skill?->category),
                        'level' => round((float) $row->level, 2),
                        'max_level' => self::MAX_SKILL_LEVEL,
                        'verified' => ((int) ($counts->verified_count ?? 0)) > 0,
                        'evidence_count' => (int) ($counts->evidence_count ?? 0),
                    ];
                })->values();
            });
    }

    private function projects(StudentProfile $profile): array
    {
        $publicProjectIds = ProfessionalRecordItem::query()
            ->where('student_profile_id', $profile->id)
            ->where('item_type', ProfessionalRecordItem::TYPE_PROJECT)
            ->where('visibility', ProfessionalRecordItem::VISIBILITY_PUBLIC)
            ->where('status', ProfessionalRecordItem::STATUS_ACTIVE)
            ->get(['source_type', 'source_id', 'supporting_reference'])
            ->map(function (ProfessionalRecordItem $item): ?int {
                if ($item->source_type === 'project' && $item->source_id !== null) {
                    return (int) $item->source_id;
                }

                return preg_match('~^/projects/(\d+)$~', (string) $item->supporting_reference, $matches)
                    ? (int) $matches[1]
                    : null;
            })
            ->filter()
            ->unique()
            ->values()
            ->all();

        if ($publicProjectIds === []) {
            return [];
        }

        return ProjectTeamMember::query()
            ->where('user_id', $profile->user_id)
            ->whereIn('assignment_state', ['active', 'completed'])
            ->with(['team.project:id,title,type,status,organization_id', 'team.project.organization:id,name'])
            ->orderByDesc('id')
            ->limit(self::PROJECT_LIMIT)
            ->get()
            ->map(fn (ProjectTeamMember $member) => [
                'id' => $member->team?->project?->id,
                'title' => $member->team?->project?->title,
                'type' => $member->team?->project?->type,
                'role' => $member->project_role,
                'state' => $member->assignment_state,
                'sponsor_org' => $member->team?->project?->organization?->name,
                'joined_at' => $member->joined_at?->toDateString(),
                'left_at' => $member->left_at?->toDateString(),
            ])
            ->filter(fn (array $project) => $project['id'] !== null && in_array((int) $project['id'], $publicProjectIds, true))
            ->values()
            ->all();
    }

    private function permittedEvidence(StudentProfile $profile, array $sections): array
    {
        return ProfessionalRecordItem::query()
            ->where('student_profile_id', $profile->id)
            ->whereIn('item_type', $sections)
            ->where('visibility', ProfessionalRecordItem::VISIBILITY_PUBLIC)
            ->where('status', ProfessionalRecordItem::STATUS_ACTIVE)
            ->orderByDesc('id')->limit(30)->get()
            ->map(fn (ProfessionalRecordItem $item) => [
                'id' => $item->id,
                'type' => $item->item_type,
                'title' => $item->title,
                'description' => $item->description,
                'verification_state' => $item->verification_state,
                'role' => $item->role,
                'contribution' => $item->contribution,
                'achieved_at' => $item->achieved_at?->toDateString(),
            ])->all();
    }

    private function evaluation(StudentProfile $profile): array
    {
        $empty = [
            'authorized' => false,
            'overall_rating' => null,
            'criteria_scores' => [],
            'evaluations_count' => 0,
            'reviewed_at' => null,
        ];

        $projectIds = ProjectTeam::query()
            ->whereHas('members', fn (Builder $member) => $member->where('user_id', $profile->user_id))
            ->pluck('project_id')
            ->unique()
            ->values()
            ->all();

        if ($projectIds === []) {
            return $empty;
        }

        $evaluations = Evaluation::query()
            ->whereIn('project_id', $projectIds)
            ->where('status', 'finalized')
            ->with('dimensionScores.dimension:id,name')
            ->get();

        if ($evaluations->isEmpty()) {
            return $empty;
        }

        $criteria = $evaluations
            ->flatMap(fn (Evaluation $evaluation) => $evaluation->dimensionScores)
            ->groupBy(fn ($score) => $score->dimension?->name ?? 'unspecified')
            ->map(fn (Collection $scores, string $key) => [
                'key' => $key,
                'score' => round((float) $scores->avg('score'), 2),
            ])
            ->values()
            ->all();

        $latest = $evaluations->max('finalized_at');

        return [
            'authorized' => true,
            'overall_rating' => round((float) $evaluations->avg('overall_score'), 2),
            'criteria_scores' => $criteria,
            'evaluations_count' => $evaluations->count(),
            'reviewed_at' => $latest === null ? null : Carbon::parse($latest)->toDateString(),
        ];
    }
}
