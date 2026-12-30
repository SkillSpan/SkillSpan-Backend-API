<?php

namespace Tests\Feature\Evidence;

use App\Models\Role;
use App\Models\Skill;
use App\Models\SkillEvidence;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EvidenceGithubAnalysisTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Event::fake();

        Role::create(['name' => 'Learner', 'slug' => 'learner', 'description' => '']);

        Config::set('services.github_analysis.enabled', true);
        Config::set('services.github.token', null);
        Config::set('gemini.api_key', null);
    }

    private function learnerWithProfile(): User
    {
        $user = User::forceCreate([
            'name' => 'Test Learner',
            'email' => 'learner@example.com',
            'password' => 'password123',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
        $user->roles()->attach(Role::where('slug', 'learner')->first()->id);

        StudentProfile::forceCreate(['user_id' => $user->id]);

        return $user;
    }

    private function skill(): Skill
    {
        return Skill::create(['name' => 'PHP', 'slug' => 'php-'.uniqid()]);
    }

    private function fakeGithub(array $extra = []): void
    {
        Http::fake($extra + [
            'api.github.com/repos/acme/shop/languages' => Http::response(['PHP' => 5000, 'JavaScript' => 300], 200),
            'api.github.com/repos/acme/shop/readme' => Http::response('# Shop API', 200),
            'api.github.com/repos/acme/shop/git/trees/*' => Http::response([
                'tree' => [
                    ['path' => 'app/Http/Controllers/OrderController.php', 'type' => 'blob'],
                    ['path' => 'tests/Feature/OrderTest.php', 'type' => 'blob'],
                    ['path' => 'README.md', 'type' => 'blob'],
                ],
            ], 200),
            'api.github.com/repos/acme/shop' => Http::response([
                'full_name' => 'acme/shop',
                'description' => 'A small shop API',
                'language' => 'PHP',
                'stargazers_count' => 12,
                'forks_count' => 1,
                'default_branch' => 'main',
                'license' => ['spdx_id' => 'MIT'],
                'created_at' => '2025-01-01T00:00:00Z',
                'pushed_at' => now()->subDays(10)->toIso8601String(),
                'topics' => ['laravel', 'api'],
                'size' => 1200,
                'archived' => false,
                'fork' => false,
            ], 200),
        ]);
    }

    public function test_github_evidence_gets_a_rule_based_analysis_without_gemini(): void
    {
        $this->fakeGithub();
        Sanctum::actingAs($this->learnerWithProfile());
        $skill = $this->skill();

        $response = $this->postJson('/api/v1/evidence', [
            'skill_id' => $skill->id,
            'evidence_type' => 'github_repository',
            'evidence_url' => 'https://github.com/acme/shop',
            'description' => 'Shop API I built with Laravel.',
        ]);

        $response->assertStatus(201);

        $evidence = SkillEvidence::firstOrFail();

        $this->assertNotNull($evidence->ai_analysis);
        $this->assertSame('rules', $evidence->ai_analysis['source']);
        $this->assertStringContainsString('acme/shop', $evidence->ai_analysis['summary']);
        $this->assertContains('PHP', $evidence->ai_analysis['tech_stack']);
        $this->assertNotEmpty($evidence->ai_analysis['questions']);
        $this->assertNotNull($evidence->ai_analyzed_at);

        $response->assertJsonPath('data.ai_analysis.source', 'rules');
    }

    public function test_arabic_rule_based_analysis_preserves_technical_names(): void
    {
        $this->fakeGithub();
        Sanctum::actingAs($this->learnerWithProfile());
        $response = $this->postJson('/api/v1/evidence', [
            'skill_id' => $this->skill()->id,
            'evidence_type' => 'github_repository',
            'evidence_url' => 'https://github.com/acme/shop',
            'description' => 'Shop API I built with Laravel.',
        ], ['Accept-Language' => 'ar'])->assertCreated();

        $this->assertStringContainsString('مشروع', $response->json('data.ai_analysis.summary'));
        $this->assertContains('PHP', $response->json('data.ai_analysis.tech_stack'));
    }

    public function test_gemini_analysis_is_used_when_configured(): void
    {
        $this->fakeGithub([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'summary' => 'A Laravel shop API with order handling and tests.',
                                'tech_stack' => ['PHP', 'Laravel'],
                                'strengths' => ['Has feature tests', 'Clean controller layout'],
                                'concerns' => ['No CI configuration'],
                                'questions' => ['How do you validate order payloads?'],
                            ]),
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        Config::set('gemini.api_key', 'test-key');

        Sanctum::actingAs($this->learnerWithProfile());
        $skill = $this->skill();

        $this->postJson('/api/v1/evidence', [
            'skill_id' => $skill->id,
            'evidence_type' => 'github_repository',
            'evidence_url' => 'https://github.com/acme/shop',
            'description' => 'Shop API I built with Laravel.',
        ])->assertStatus(201);

        $analysis = SkillEvidence::firstOrFail()->ai_analysis;

        $this->assertSame('ai', $analysis['source']);
        $this->assertSame('A Laravel shop API with order handling and tests.', $analysis['summary']);
        $this->assertSame(['How do you validate order payloads?'], $analysis['questions']);
        $this->assertSame('acme/shop', $analysis['repo']['full_name']);
    }

    public function test_unreachable_github_repository_still_accepts_submission(): void
    {
        Http::fake([
            'api.github.com/*' => Http::response(['message' => 'Not Found'], 404),
        ]);

        Sanctum::actingAs($this->learnerWithProfile());
        $skill = $this->skill();

        $this->postJson('/api/v1/evidence', [
            'skill_id' => $skill->id,
            'evidence_type' => 'github_repository',
            'evidence_url' => 'https://github.com/acme/private-repo',
            'description' => 'Private repo evidence.',
        ])->assertStatus(201);

        $this->assertNull(SkillEvidence::firstOrFail()->ai_analysis);
    }

    public function test_non_github_evidence_is_not_analyzed(): void
    {
        Http::fake();

        Sanctum::actingAs($this->learnerWithProfile());
        $skill = $this->skill();

        $this->postJson('/api/v1/evidence', [
            'skill_id' => $skill->id,
            'evidence_type' => 'live_deployment',
            'evidence_url' => 'https://shop.example.com',
            'description' => 'Live deployment of the shop.',
        ])->assertStatus(201);

        $this->assertNull(SkillEvidence::firstOrFail()->ai_analysis);
        Http::assertNothingSent();
    }
}
