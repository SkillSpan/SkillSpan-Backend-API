<?php

namespace Tests\Feature\Talent;

use App\Models\Recommendation;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class Sprint6RecommendationTest extends TestCase
{
    use RefreshDatabase;

    public function test_feedback_is_versioned_idempotent_and_private(): void
    {
        config(['services.data_science.recommendations_enabled' => true,
            'services.data_science.service_token' => '']);
        $role = Role::create(['name' => 'Learner', 'slug' => 'learner', 'description' => '']);
        $student = User::forceCreate(['name' => 'Student', 'email' => 'student@example.com', 'password' => 'secret', 'status' => 'active', 'email_verified_at' => now()]);
        $other = User::forceCreate(['name' => 'Other', 'email' => 'other@example.com', 'password' => 'secret', 'status' => 'active', 'email_verified_at' => now()]);
        $student->roles()->attach($role->id);
        $other->roles()->attach($role->id);
        $item = Recommendation::create([
            'user_id' => $student->id, 'type' => 'assessment', 'candidate_type' => 'baseline_assessment',
            'candidate_id' => 1, 'algorithm_version' => 'algorithm-v1', 'configuration_version' => 'config-v1',
            'eligibility_state' => 'eligible', 'generated_at' => now(),
        ]);
        $url = '/api/v1/recommendations/'.$item->id.'/events';
        $body = ['event_type' => 'hide', 'version' => 'algorithm-v1', 'timestamp' => now()->toIso8601String(), 'idempotency_key' => 'hide-1'];

        Sanctum::actingAs($other);
        $this->postJson($url, $body, ['Idempotency-Key' => 'hide-1'])->assertNotFound();

        Sanctum::actingAs($student);
        $this->postJson($url, $body, ['Idempotency-Key' => 'hide-1'])->assertCreated();
        $this->postJson($url, $body, ['Idempotency-Key' => 'hide-1'])->assertOk();
        $this->assertDatabaseCount('recommendation_events', 1);
        $this->getJson('/api/v1/recommendations/hidden')->assertJsonPath('data.0.id', $item->id);
        $this->getJson('/api/v1/recommendations?type=assessment')->assertStatus(503)->assertJsonPath('status', 'service_unavailable');
    }

    public function test_rating_event_returns_the_recorded_rating_on_creation_and_retry(): void
    {
        config(['services.data_science.recommendations_enabled' => false]);
        $role = Role::create(['name' => 'Learner', 'slug' => 'learner', 'description' => '']);
        $student = User::forceCreate(['name' => 'Student', 'email' => 'rating-student@example.com', 'password' => 'secret', 'status' => 'active', 'email_verified_at' => now()]);
        $student->roles()->attach($role->id);
        $item = Recommendation::create([
            'user_id' => $student->id, 'type' => 'assessment', 'candidate_type' => 'baseline_assessment',
            'candidate_id' => 1, 'algorithm_version' => 'algorithm-v1', 'eligibility_state' => 'eligible',
            'generated_at' => now(),
        ]);
        Sanctum::actingAs($student);

        $list = '/api/v1/recommendations?type=assessment';
        $this->getJson($list)->assertOk()
            ->assertJsonStructure(['data' => [['rating']]])
            ->assertJsonPath('data.0.rating', null);

        $url = '/api/v1/recommendations/'.$item->id.'/events';
        $headers = ['Idempotency-Key' => 'rating-1'];
        $body = [
            'event_type' => 'rating', 'version' => 'algorithm-v1', 'timestamp' => now()->toIso8601String(),
            'idempotency_key' => 'rating-1', 'rating' => 4,
        ];

        $created = $this->postJson($url, $body, $headers)->assertCreated()->assertJsonPath('data.rating', 4);
        $this->postJson($url, array_replace($body, ['rating' => 5]), $headers)
            ->assertOk()->assertJsonPath('data.id', $created->json('data.id'))->assertJsonPath('data.rating', 4);
        $this->assertDatabaseCount('recommendation_events', 1);
        $this->getJson($list)->assertOk()->assertJsonPath('data.0.rating', 4);

        $this->postJson($url, array_replace($body, ['idempotency_key' => 'rating-2', 'rating' => 5]), ['Idempotency-Key' => 'rating-2'])
            ->assertCreated();
        $this->getJson($list)->assertOk()->assertJsonPath('data.0.rating', 5);

        $this->postJson($url, array_replace($body, ['idempotency_key' => 'save-1', 'event_type' => 'save', 'rating' => 1]), ['Idempotency-Key' => 'save-1'])
            ->assertCreated();
        $this->getJson('/api/v1/recommendations/saved')->assertOk()->assertJsonPath('data.0.rating', 5);
    }

    public function test_apply_event_requires_a_successful_project_application(): void
    {
        $role = Role::create(['name' => 'Learner', 'slug' => 'learner', 'description' => '']);
        $student = User::forceCreate(['name' => 'Student', 'email' => 'apply-student@example.com', 'password' => 'secret', 'status' => 'active', 'email_verified_at' => now()]);
        $student->roles()->attach($role->id);
        $item = Recommendation::create([
            'user_id' => $student->id, 'type' => 'project', 'candidate_type' => 'project',
            'candidate_id' => 1, 'algorithm_version' => 'algorithm-v1',
            'eligibility_state' => 'eligible', 'generated_at' => now(),
        ]);
        Sanctum::actingAs($student);

        $this->postJson('/api/v1/recommendations/'.$item->id.'/events', [
            'event_type' => 'apply', 'version' => 'algorithm-v1',
            'timestamp' => now()->toIso8601String(), 'idempotency_key' => 'apply-before-application',
        ], ['Idempotency-Key' => 'apply-before-application'])->assertStatus(409);
        $this->assertDatabaseCount('recommendation_events', 0);
    }
}
