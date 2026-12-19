<?php

namespace Tests\Feature\Talent;

use App\Models\LearnerSkill;
use App\Models\CareerRole;
use App\Models\Organization;
use App\Models\OrganizationMember;
use App\Models\ProfessionalRecordItem;
use App\Models\Project;
use App\Models\ProjectRequiredSkill;
use App\Models\ReadinessResult;
use App\Models\Role;
use App\Models\Skill;
use App\Models\SkillEvidence;
use App\Models\StudentProfile;
use App\Models\TalentVisibilityConsent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CompanyCandidateRankingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config()->set('services.data_science.company_ranking_enabled', true);
        config()->set('services.data_science.service_token', 'test-token');
        config()->set('services.data_science.url', 'http://intelligence.test');
    }

    private function fixture(): array
    {
        $companyRole = Role::create(['name' => 'Company Admin', 'slug' => 'company_admin', 'description' => '']);
        $organization = Organization::forceCreate(['name' => 'Acme', 'type' => 'company', 'verification_status' => 'verified']);
        $admin = User::forceCreate(['name' => 'Admin', 'email' => 'admin@example.test', 'password' => 'password', 'status' => 'active', 'email_verified_at' => now()]);
        $admin->roles()->attach($companyRole->id, ['organization_id' => $organization->id]);
        OrganizationMember::forceCreate(['organization_id' => $organization->id, 'user_id' => $admin->id, 'role_in_org' => 'admin', 'status' => 'active']);
        $project = Project::forceCreate(['organization_id' => $organization->id, 'owner_id' => $admin->id, 'type' => 'simulation', 'title' => 'Backend role', 'status' => 'open', 'domain' => 'backend', 'work_mode' => 'remote', 'schedule' => 'full_time']);
        $skill = Skill::forceCreate(['name' => 'PHP', 'slug' => 'php', 'category' => 'backend']);
        ProjectRequiredSkill::forceCreate(['project_id' => $project->id, 'skill_id' => $skill->id, 'minimum_level' => 3, 'is_critical_entry' => true]);
        $student = User::forceCreate(['name' => 'Student', 'email' => 'student@example.test', 'password' => 'password', 'status' => 'active', 'email_verified_at' => now()]);
        $profile = StudentProfile::forceCreate(['user_id' => $student->id, 'visibility' => 'public', 'availability' => 'full_time', 'preferred_work_type' => 'remote']);
        TalentVisibilityConsent::create(['student_id' => $student->id, 'company_visible' => true, 'visible_sections' => ['profile', 'skill', 'project'], 'consent_version' => config('talent.consent_version'), 'granted_at' => now()]);
        LearnerSkill::forceCreate(['learner_id' => $student->id, 'skill_id' => $skill->id, 'level' => 4]);
        SkillEvidence::forceCreate(['student_profile_id' => $profile->id, 'skill_id' => $skill->id, 'source' => 'project_performance', 'value' => 4, 'normalized_value' => 0.8, 'evidence_date' => now()->toDateString(), 'verification_status' => 'verified']);
        $evidenceProject = Project::forceCreate(['owner_id' => $admin->id, 'type' => 'simulation', 'title' => 'Past backend work', 'domain' => 'backend']);
        ProfessionalRecordItem::create(['student_profile_id' => $profile->id, 'source_type' => 'project', 'source_id' => $evidenceProject->id, 'item_type' => 'project', 'title' => 'Past backend work', 'visibility' => 'public', 'status' => 'active', 'verification_state' => 'verified']);

        return compact('admin', 'organization', 'project', 'student', 'profile', 'skill', 'evidenceProject');
    }

    private function response(array $payload): array
    {
        $results = array_map(static fn (array $candidate) => [
            'candidate_id' => $candidate['candidate_id'],
            'rank' => 1,
            'score' => 87.0,
            'reasons' => ['Verified skills match the job.'],
            'limiting_factors' => [],
            'matched_skills' => [],
            'gaps' => [],
            'verified_project_count' => count($candidate['projects']),
            'score_components' => [
                'skill_match' => ['score' => 100, 'weight' => 0.5, 'contribution' => 50, 'applicable' => true],
                'verified_projects' => ['score' => 100, 'weight' => 0.25, 'contribution' => 25, 'applicable' => true],
                'readiness' => ['score' => 80, 'weight' => 0.15, 'contribution' => 12, 'applicable' => true],
                'availability_fit' => ['score' => 0, 'weight' => 0.1, 'contribution' => 0, 'applicable' => true],
            ],
        ], $payload['candidates']);

        return [
            'request_id' => $payload['request_id'],
            'algorithm_version' => $payload['algorithm_version'],
            'configuration_version' => $payload['configuration_version'],
            'computed_at' => $payload['as_of'],
            'configuration' => ['weights' => []],
            'results' => $results,
            'no_results' => $results === [] ? ['reasons' => [], 'suggested_steps' => []] : null,
            'diagnostics' => ['received' => count($payload['candidates']), 'excluded_ineligible' => 0, 'scored' => count($results), 'returned' => count($results)],
        ];
    }

    public function test_project_ranking_sends_permitted_evidence_and_returns_explanation(): void
    {
        extract($this->fixture());
        Http::fake(fn (Request $request) => Http::response($this->response($request->data())));
        Sanctum::actingAs($admin);

        $this->getJson('/api/v1/talent?project_id='.$project->id)->assertOk()
            ->assertJsonPath('data.0.id', $student->id)
            ->assertJsonPath('data.0.rank', 1)
            ->assertJsonPath('data.0.match_score', 87)
            ->assertJsonPath('data.0.rationale.config_version', 'company-candidate-ranking-config-v1')
            ->assertJsonPath('meta.ranking_version', 'company-candidate-ranking-v1');
        Http::assertSent(function (Request $request) use ($organization, $project, $student, $skill, $evidenceProject) {
            $body = $request->data();
            $candidate = $body['candidates'][0] ?? [];

            return $request->url() === 'http://intelligence.test/api/v1/company-candidate-ranking'
                && $request->hasHeader('Authorization', 'Bearer test-token')
                && $body['organization_id'] === $organization->id
                && $body['job']['project_id'] === $project->id
                && $body['job']['required_skills'][0]['skill_id'] === $skill->id
                && $candidate['candidate_id'] === $student->id
                && $candidate['skills'][0]['verified'] === true
                && $candidate['projects'][0]['project_id'] === $evidenceProject->id
                && $candidate['readiness_score'] === null
                && ! isset($candidate['name']) && ! isset($candidate['email']);
        });
    }

    public function test_other_organization_project_is_not_ranked(): void
    {
        extract($this->fixture());
        $other = Organization::forceCreate(['name' => 'Other', 'type' => 'company']);
        $project->forceFill(['organization_id' => $other->id])->save();
        Sanctum::actingAs($admin);

        $this->getJson('/api/v1/talent?project_id='.$project->id)->assertNotFound();
    }

    public function test_hidden_or_unverified_evidence_is_not_sent(): void
    {
        extract($this->fixture());
        TalentVisibilityConsent::where('student_id', $student->id)
            ->update(['visible_sections' => json_encode(['profile', 'skill'])]);
        SkillEvidence::where('student_profile_id', $profile->id)
            ->update(['verification_status' => 'pending']);
        Http::fake(fn (Request $request) => Http::response($this->response($request->data())));
        Sanctum::actingAs($admin);

        $this->getJson('/api/v1/talent?project_id='.$project->id)->assertOk();
        Http::assertSent(function (Request $request) {
            $candidate = $request->data()['candidates'][0] ?? [];

            return $candidate['skills'] === [] && $candidate['projects'] === []
                && $candidate['permitted_sections'] === ['profile', 'skill'];
        });
    }

    public function test_project_ranking_requires_enabled_service(): void
    {
        extract($this->fixture());
        config()->set('services.data_science.company_ranking_enabled', false);
        Sanctum::actingAs($admin);

        $this->getJson('/api/v1/talent?project_id='.$project->id)->assertStatus(503)
            ->assertJsonPath('code', 'INTELLIGENCE_NOT_CONFIGURED');
    }

    public function test_hidden_evaluation_does_not_affect_search_order_or_filters(): void
    {
        extract($this->fixture());
        $role = CareerRole::forceCreate(['title' => 'Backend Developer', 'slug' => 'backend-developer', 'status' => 'approved']);
        ReadinessResult::forceCreate([
            'student_profile_id' => $profile->id,
            'career_role_id' => $role->id,
            'career_role_version' => 1,
            'score' => 95,
            'band' => 'highly_ready',
            'algorithm_version' => 'readiness-v1',
            'calculated_at' => now(),
        ]);
        Sanctum::actingAs($admin);

        $this->getJson('/api/v1/talent?sort=readiness')->assertOk()
            ->assertJsonPath('data.0.readiness.score', null)
            ->assertJsonPath('data.0.readiness.band', null);
        $this->getJson('/api/v1/talent?min_readiness=90')->assertOk()
            ->assertJsonPath('data', []);
    }

    public function test_withdrawn_consent_is_removed_before_response(): void
    {
        extract($this->fixture());
        Http::fake(function (Request $request) use ($student) {
            $response = $this->response($request->data());
            TalentVisibilityConsent::where('student_id', $student->id)->update(['company_visible' => false]);

            return Http::response($response);
        });
        Sanctum::actingAs($admin);

        $this->getJson('/api/v1/talent?project_id='.$project->id)->assertOk()
            ->assertJsonPath('data', [])
            ->assertJsonPath('meta.total', 0);
    }

    public function test_invalid_ranked_candidate_is_rejected(): void
    {
        extract($this->fixture());
        Http::fake(function (Request $request) {
            $response = $this->response($request->data());
            $response['results'][0]['candidate_id'] = 999999;

            return Http::response($response);
        });
        Sanctum::actingAs($admin);

        $this->getJson('/api/v1/talent?project_id='.$project->id)->assertStatus(502)
            ->assertJsonPath('code', 'INTELLIGENCE_INVALID_RESPONSE');
    }
}
