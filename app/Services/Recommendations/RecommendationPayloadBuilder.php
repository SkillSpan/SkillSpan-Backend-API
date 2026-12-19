<?php

namespace App\Services\Recommendations;

use App\Models\BaselineAssessment;
use App\Models\CareerRole;
use App\Models\CareerRoleSkill;
use App\Models\LearnerSkill;
use App\Models\LearningResource;
use App\Models\Project;
use App\Models\Recommendation;
use App\Models\User;
use App\Services\Projects\ProjectAccessService;
use App\Services\Projects\ProjectEligibilityService;
use Illuminate\Support\Str;

class RecommendationPayloadBuilder
{
    public function __construct(
        private readonly ProjectAccessService $access,
        private readonly ProjectEligibilityService $eligibility,
    ) {}

    public function build(User $learner, string $requestId): array
    {
        $profile = $learner->studentProfile;
        $role = $profile?->primaryCareerRole;
        $targetSkillIds = $role ? CareerRoleSkill::where('career_role_id', $role->id)
            ->pluck('skill_id')->map(fn ($id) => (int) $id)->all() : [];
        $suppressed = Recommendation::query()->where('user_id', $learner->id)
            ->where('status', 'hidden')->where('suppressed_until', '>', now())
            ->get(['candidate_type', 'candidate_id'])
            ->mapWithKeys(fn (Recommendation $row) => [$row->candidate_type.':'.$row->candidate_id => true]);

        $projects = $this->access->accessibleProjectsQuery($this->access->activeOrganizationIds($learner), ['requiredSkills.skill'])
            ->orderBy('id')->limit(200)->get()
            ->filter(fn (Project $project) => $this->eligibility->isEligible($project, $learner)
                && ! $suppressed->has('project:'.$project->id))
            ->map(fn (Project $project) => [
                'id' => $project->id,
                'title' => $this->clip($project->title, 200),
                'status' => 'active',
                'domain' => $this->clip($project->domain, 150),
                'category' => $this->clip($project->type, 150),
                'tags' => array_values(array_filter([$this->clip($project->domain, 150)])),
                'difficulty' => $this->level($project->difficulty),
                'required_skills' => $project->requiredSkills->map(fn ($skill) => [
                    'skill_id' => $skill->skill_id,
                    'skill_name' => $this->clip($skill->skill?->name, 100),
                    'minimum_level' => $this->level($skill->minimum_level) ?? 0,
                    'is_critical' => (bool) $skill->is_critical_entry,
                ])->all(),
                'role_ids' => $project->career_role_id ? [(int) $project->career_role_id] : [],
                'work_mode' => $this->clip($project->work_mode, 100),
                'schedule' => $this->clip($project->schedule, 100),
                'available_until' => $project->application_deadline?->endOfDay()->toIso8601String(),
                'project_type' => in_array($project->type, ['simulation', 'company_sponsored'], true) ? $project->type : null,
                'organization_id' => $project->organization_id,
                'confidentiality' => $project->confidentiality,
            ])->values()->all();

        $resources = LearningResource::query()->where('status', 'active')->whereNotNull('approved_at')
            ->with('skill:id,name,category')->orderBy('id')->limit(200)->get()
            ->filter(fn (LearningResource $resource) => ! $suppressed->has('learning_resource:'.$resource->id)
                && in_array($resource->type, ['course', 'article', 'video', 'documentation', 'practice'], true))
            ->map(fn (LearningResource $resource) => [
                'id' => $resource->id,
                'title' => $this->clip($resource->title, 200),
                'status' => 'active',
                'domain' => $this->clip($resource->skill?->category, 150),
                'category' => $this->clip($resource->skill?->category, 150) ?? $resource->type,
                'tags' => array_values(array_filter([
                    $this->clip($resource->skill?->category, 150),
                    $this->clip($resource->skill?->name, 100),
                ])),
                'difficulty' => $this->level($resource->level),
                // The linked skill is what the resource teaches, not an entry prerequisite.
                'required_skills' => [],
                'role_ids' => $role && in_array((int) $resource->skill_id, $targetSkillIds, true) ? [$role->id] : [],
                'resource_type' => $resource->type,
                'estimated_hours' => $resource->effort_hours !== null && (float) $resource->effort_hours > 0
                    ? (float) $resource->effort_hours : null,
            ])->values()->all();

        $roles = CareerRole::selectable()->with('skills:id,name')->orderBy('id')->limit(200)->get()
            ->filter(fn (CareerRole $candidate) => ! $suppressed->has('career_role:'.$candidate->id))
            ->map(fn (CareerRole $candidate) => [
                'id' => $candidate->id,
                'title' => $this->clip($candidate->title, 200),
                'status' => 'active',
                'category' => $this->clip($candidate->slug, 150),
                'tags' => array_values(array_filter([$this->clip($candidate->slug, 150)])),
                'required_skills' => $candidate->skills->map(fn ($skill) => [
                    'skill_id' => $skill->id,
                    'skill_name' => $this->clip($skill->name, 100),
                    'minimum_level' => $this->level($skill->pivot->required_level) ?? 0,
                    'is_critical' => (bool) $skill->pivot->is_critical,
                ])->all(),
                'role_ids' => [$candidate->id],
            ])->values()->all();

        $hasCompletedBaseline = $profile && $role && BaselineAssessment::query()
            ->where('student_profile_id', $profile->id)->where('career_role_id', $role->id)
            ->where('status', 'completed')->exists();
        $assessments = $role && ! $hasCompletedBaseline && ! $suppressed->has('baseline_assessment:1')
            ? [['id' => 1, 'title' => 'Baseline assessment', 'status' => 'active',
                'assessment_type' => 'baseline', 'role_ids' => [$role->id], 'category' => 'baseline']]
            : [];

        return [
            'request_id' => $requestId,
            'algorithm_version' => 'recommendation-engine-v1',
            'configuration_version' => 'recommendation-config-v1',
            'as_of' => now()->toIso8601String(),
            'learner' => [
                'user_id' => $learner->id,
                'student_profile_id' => $profile?->id,
                'current_level' => null,
                'skills' => LearnerSkill::where('learner_id', $learner->id)->orderBy('skill_id')->get()
                    ->map(fn (LearnerSkill $skill) => ['skill_id' => $skill->skill_id, 'level' => $this->level($skill->level) ?? 0])->all(),
                'target_career_role' => $role ? ['id' => $role->id, 'title' => $this->clip($role->title, 150), 'domain' => null] : null,
                'interests' => array_values(array_filter($profile?->interests ?? [], 'is_string')),
                'availability' => $this->clip($profile?->availability, 100),
                'preferred_work_type' => $this->clip($profile?->preferred_work_type, 100),
            ],
            'candidates' => compact('projects', 'resources', 'assessments', 'roles'),
            'options' => ['limit' => 50, 'minimum_score' => 0, 'diversity' => ['max_per_type' => 20, 'max_per_category' => 10]],
        ];
    }

    private function level(mixed $value): ?float
    {
        return $value === null ? null : max(0, min(5, (float) $value));
    }

    private function clip(?string $value, int $length): ?string
    {
        $text = Str::substr(trim((string) $value), 0, $length);

        return $text === '' ? null : $text;
    }
}
