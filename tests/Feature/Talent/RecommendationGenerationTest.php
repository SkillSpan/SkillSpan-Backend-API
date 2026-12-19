<?php

namespace Tests\Feature\Talent;

use App\Models\CareerRole;
use App\Models\CareerRoleSkill;
use App\Models\LearnerSkill;
use App\Models\LearningResource;
use App\Models\Project;
use App\Models\Recommendation;
use App\Models\Role;
use App\Models\Skill;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RecommendationGenerationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        config()->set('services.data_science.recommendations_enabled', true);
        config()->set('services.data_science.service_token', 'test-token');
        config()->set('services.data_science.url', 'http://intelligence.test');
    }

    private function learnerAndCandidates(): array
    {
        $learnerRole = Role::create(['name' => 'Learner', 'slug' => 'learner', 'description' => '']);
        $learner = User::forceCreate(['name' => 'Learner', 'email' => 'learner@example.test', 'password' => 'secret', 'status' => 'active', 'email_verified_at' => now()]);
        $learner->roles()->attach($learnerRole->id);
        $role = CareerRole::forceCreate(['title' => 'Backend Developer', 'slug' => 'backend-developer', 'status' => 'approved', 'is_active' => true]);
        StudentProfile::forceCreate(['user_id' => $learner->id, 'primary_career_role_id' => $role->id, 'interests' => ['backend'], 'availability' => 'full_time', 'preferred_work_type' => 'remote']);
        $skill = Skill::forceCreate(['name' => 'PHP', 'slug' => 'php', 'category' => 'backend']);
        CareerRoleSkill::forceCreate(['career_role_id' => $role->id, 'skill_id' => $skill->id, 'required_level' => 3, 'importance_weight' => 1]);
        LearnerSkill::forceCreate(['learner_id' => $learner->id, 'skill_id' => $skill->id, 'level' => 4]);
        $project = Project::forceCreate(['owner_id' => $learner->id, 'type' => 'simulation', 'title' => 'API project', 'status' => 'open', 'confidentiality' => 'public', 'career_role_id' => $role->id]);
        $resource = LearningResource::forceCreate(['title' => 'PHP course', 'url' => 'https://example.test/course', 'type' => 'course', 'skill_id' => $skill->id, 'level' => 3, 'status' => 'active', 'approved_at' => now()]);
        Project::forceCreate(['owner_id' => $learner->id, 'type' => 'simulation', 'title' => 'Private project', 'status' => 'open', 'confidentiality' => 'restricted']);
        LearningResource::forceCreate(['title' => 'Unapproved course', 'url' => 'https://example.test/unapproved', 'type' => 'course', 'status' => 'active']);

        return compact('learner', 'role', 'skill', 'project', 'resource');
    }

    private function response(array $request, array $results): array
    {
        $results = array_map(function (array $result): array {
            $result['score_components'] = [];
            foreach (['skill_match', 'career_relevance', 'interest_match', 'level_fit', 'availability_fit'] as $factor) {
                $result['score_components'][$factor] = [
                    'score' => (float) $result['score'],
                    'weight' => $factor === 'skill_match' ? 1.0 : 0.0,
                    'contribution' => $factor === 'skill_match' ? (float) $result['score'] : 0.0,
                    'applicable' => true,
                ];
            }

            return $result;
        }, $results);

        return [
            'request_id' => $request['request_id'],
            'algorithm_version' => $request['algorithm_version'],
            'configuration_version' => $request['configuration_version'],
            'computed_at' => $request['as_of'],
            'configuration' => ['weights' => ['skill_match' => 0.35]],
            'results' => $results,
            'no_results' => $results === [] ? ['reasons' => [['code' => 'NO_CANDIDATES_ABOVE_MINIMUM_SCORE', 'message' => 'No match yet.']], 'suggested_steps' => [['code' => 'ADD_SKILLS', 'message' => 'Add evidence.']]] : null,
            'diagnostics' => ['received' => 4, 'excluded_ineligible' => 0, 'excluded_invalid' => 0, 'scored' => 4, 'returned' => count($results)],
        ];
    }

    public function test_typed_listing_builds_payload_persists_results_and_reuses_generation(): void
    {
        extract($this->learnerAndCandidates());
        Http::fake(function (Request $request) use ($project, $resource, $role) {
            $payload = $request->data();

            return Http::response($this->response($payload, [
                ['item_id' => $project->id, 'item_type' => 'project', 'rank' => 1, 'score' => 88.5,
                    'reasons' => ['Matches your target role.'], 'matched_skills' => [], 'gaps' => [], 'limiting_factors' => []],
                ['item_id' => $resource->id, 'item_type' => 'resource', 'rank' => 2, 'score' => 77,
                    'reasons' => ['Builds your PHP skill.'], 'matched_skills' => [], 'gaps' => [], 'limiting_factors' => []],
                ['item_id' => $role->id, 'item_type' => 'role', 'rank' => 3, 'score' => 70,
                    'reasons' => ['Aligned with your goal.'], 'matched_skills' => [], 'gaps' => [], 'limiting_factors' => []],
                ['item_id' => 1, 'item_type' => 'assessment', 'rank' => 4, 'score' => 60,
                    'reasons' => ['Measure your skills.'], 'matched_skills' => [], 'gaps' => [], 'limiting_factors' => []],
            ]));
        });
        Sanctum::actingAs($learner);

        $this->getJson('/api/v1/recommendations?type=project')->assertOk()
            ->assertJsonPath('data.0.item_id', $project->id)
            ->assertJsonPath('data.0.rank', 1)
            ->assertJsonPath('data.0.score_components.skill_match.contribution', 88.5);
        $recommendation = Recommendation::where('candidate_type', 'project')->firstOrFail();
        $this->getJson('/api/v1/recommendations/'.$recommendation->id.'/explanation')->assertOk()
            ->assertJsonPath('data.score_components.skill_match.contribution', 88.5);
        $this->getJson('/api/v1/recommendations?type=resource')->assertOk()
            ->assertJsonPath('data.0.item_id', $resource->id)
            ->assertJsonPath('data.0.rank', 2);
        $this->getJson('/api/v1/recommendations?type=role')->assertOk()
            ->assertJsonPath('data.0.item_id', $role->id)
            ->assertJsonPath('data.0.rank', 3);
        $this->getJson('/api/v1/recommendations?type=assessment')->assertOk()
            ->assertJsonPath('data.0.assessment_type', 'baseline')
            ->assertJsonPath('data.0.rank', 4);
        $this->assertDatabaseCount('recommendations', 4);
        Http::assertSentCount(1);
        Http::assertSent(function (Request $request) use ($learner, $project, $resource, $role, $skill) {
            $body = $request->data();

            return $request->url() === 'http://intelligence.test/api/v1/recommendations'
                && $request->hasHeader('Authorization', 'Bearer test-token')
                && $body['learner']['user_id'] === $learner->id
                && $body['learner']['skills'][0]['skill_id'] === $skill->id
                && $body['learner']['target_career_role']['id'] === $role->id
                && $body['candidates']['projects'][0]['id'] === $project->id
                && count($body['candidates']['projects']) === 1
                && $body['candidates']['resources'][0]['id'] === $resource->id
                && count($body['candidates']['resources']) === 1
                && $body['candidates']['resources'][0]['required_skills'] === []
                && $body['candidates']['resources'][0]['role_ids'] === [$role->id]
                && $body['candidates']['resources'][0]['category'] === 'backend'
                && $body['candidates']['assessments'][0]['assessment_type'] === 'baseline';
        });
    }

    public function test_empty_generation_returns_explanation_instead_of_unavailable(): void
    {
        ['learner' => $learner] = $this->learnerAndCandidates();
        Http::fake(fn (Request $request) => Http::response($this->response($request->data(), [])));
        Sanctum::actingAs($learner);

        $this->getJson('/api/v1/recommendations?type=resource')->assertOk()
            ->assertJsonPath('data', [])
            ->assertJsonPath('limiting_reasons.0', 'No match yet.')
            ->assertJsonPath('next_actions.0', 'Add evidence.');
    }

    public function test_unapproved_result_is_rejected_without_persisting(): void
    {
        ['learner' => $learner] = $this->learnerAndCandidates();
        Http::fake(function (Request $request) {
            $result = ['item_id' => 999999, 'item_type' => 'project', 'rank' => 1, 'score' => 90,
                'reasons' => [], 'matched_skills' => [], 'gaps' => [], 'limiting_factors' => []];

            return Http::response($this->response($request->data(), [$result]));
        });
        Sanctum::actingAs($learner);

        $this->getJson('/api/v1/recommendations?type=project')->assertStatus(502)
            ->assertJsonPath('code', 'INTELLIGENCE_INVALID_RESPONSE');
        $this->assertDatabaseCount('recommendations', 0);
    }

    public function test_invalid_score_components_are_rejected(): void
    {
        ['learner' => $learner, 'project' => $project] = $this->learnerAndCandidates();
        Http::fake(function (Request $request) use ($project) {
            $response = $this->response($request->data(), [[
                'item_id' => $project->id, 'item_type' => 'project', 'rank' => 1, 'score' => 80,
                'reasons' => [], 'matched_skills' => [], 'gaps' => [], 'limiting_factors' => [],
            ]]);
            $response['results'][0]['score_components']['skill_match']['contribution'] = 100;

            return Http::response($response);
        });
        Sanctum::actingAs($learner);

        $this->getJson('/api/v1/recommendations?type=project')->assertStatus(502)
            ->assertJsonPath('code', 'INTELLIGENCE_INVALID_RESPONSE');
        $this->assertDatabaseCount('recommendations', 0);
    }

    public function test_intelligence_failure_is_not_reported_as_empty_recommendations(): void
    {
        ['learner' => $learner] = $this->learnerAndCandidates();
        Http::fake(['http://intelligence.test/*' => Http::response(['detail' => 'unavailable'], 503)]);
        Sanctum::actingAs($learner);

        $this->getJson('/api/v1/recommendations?type=resource')->assertStatus(503)
            ->assertJsonPath('status', 'service_unavailable');
    }
}
