<?php

namespace Tests\Feature;

use App\Http\Resources\RecommendationResource;
use App\Http\Resources\SupportMessageResource;
use App\Models\CareerRole;
use App\Models\LearningResource;
use App\Models\Project;
use App\Models\Recommendation;
use App\Models\Role;
use App\Models\Skill;
use App\Models\Specialization;
use App\Models\SupportMessage;
use App\Models\University;
use App\Models\User;
use App\Services\Projects\ProjectAccessService;
use App\Services\Support\SupportRequestService;
use App\Support\ArabicCatalog;
use App\Support\ArabicMatching;
use App\Support\ArabicNotification;
use Database\Seeders\CareerRoleDescriptionSeeder;
use Database\Seeders\LocalizationDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ArabicApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_references_are_bilingual_only_when_requested_and_revalidate_separately(): void
    {
        Specialization::forceCreate(['name' => 'Computer Science', 'is_active' => true]);
        $path = '/api/v1/reference/specializations';
        $en = $this->getJson($path)->assertOk()->assertHeader('Content-Language', 'en')
            ->assertJsonMissingPath('data.0.name_ar');

        $ar = $this->getJson($path, ['Accept-Language' => 'fr, ar-JO;q=0.9, en;q=0.2', 'If-None-Match' => $en->headers->get('ETag')])
            ->assertOk()->assertHeader('Content-Language', 'ar')
            ->assertJsonPath('message', 'تم تحميل التخصصات.')
            ->assertJsonPath('data.0.name', 'Computer Science')
            ->assertJsonPath('data.0.name_ar', 'علوم الحاسوب')->assertJsonStructure(['data' => [['description_ar']]]);
        $this->assertContains('Accept-Language', $ar->getVary());
        $this->assertNotSame($en->headers->get('ETag'), $ar->headers->get('ETag'));
        $this->getJson($path, ['Accept-Language' => 'ar', 'If-None-Match' => $ar->headers->get('ETag')])->assertStatus(304);
        $this->getJson($path, ['Accept-Language' => 'ar;q=0,en'])->assertJsonMissingPath('data.0.name_ar');
        $this->assertSame('en', app()->getLocale());
    }

    public function test_support_notice_is_localized_only_for_system_messages(): void
    {
        app()->setLocale('ar');
        $record = new SupportMessage([
            'body' => SupportRequestService::HANDOFF_NOTICE,
            'message_type' => SupportMessage::TYPE_SYSTEM,
        ]);
        $ar = (new SupportMessageResource($record))->resolve();
        $this->assertSame('جارٍ تحويلك إلى الدعم الفني. سيردّ عليك أحد المرشدين هنا قريباً.', $ar['body']);
        $this->assertSame($record->body, $ar['body_original']);
        app()->setLocale('en');
        $this->assertSame($record->body, (new SupportMessageResource($record))->resolve()['body']);
        app()->setLocale('ar');
        $record->message_type = SupportMessage::TYPE_TEXT;
        $human = (new SupportMessageResource($record))->resolve();
        $this->assertSame($record->body, $human['body']);
        $this->assertArrayNotHasKey('body_ar', $human);
    }

    public function test_typed_recommendation_empty_state_is_arabic_and_catalog_fields_are_available(): void
    {
        config(['services.data_science.recommendations_enabled' => false]);
        $user = User::forceCreate(['name' => 'Learner', 'email' => 'empty-ar@example.org', 'password' => 'password123', 'status' => 'active', 'email_verified_at' => now()]);
        $user->roles()->attach(Role::create(['name' => 'Learner', 'slug' => 'learner', 'description' => ''])->id);
        Sanctum::actingAs($user);
        $this->getJson('/api/v1/recommendations?type=project', ['Accept-Language' => 'ar'])
            ->assertOk()->assertJsonPath('limiting_reasons.0', 'لا توجد توصيات مؤهلة متاحة ضمن هذه الفئة.')
            ->assertJsonPath('next_actions.0', 'راجع خطة مسارك المهني واستكمل أدلة مهاراتك.')
            ->assertJsonPath('next_actions_ar.0', 'راجع خطة مسارك المهني واستكمل أدلة مهاراتك.');
        $this->getJson('/api/v1/recommendations?type=project', ['Accept-Language' => 'en'])
            ->assertOk()->assertJsonPath('next_actions.0', 'Review your career roadmap and complete skill evidence.');
        $skill = Skill::forceCreate(['name' => 'Algorithms', 'slug' => 'algorithms', 'category' => 'Programming', 'status' => 'active']);
        $this->getJson('/api/v1/skills/taxonomy', ['Accept-Language' => 'ar'])
            ->assertOk()->assertJsonPath('data.0.name_ar', 'الخوارزميات')
            ->assertJsonPath('data.0.category_ar', 'البرمجة');
    }

    public function test_unknown_names_are_not_translated_by_guessing(): void
    {
        University::forceCreate(['name' => 'Birzeit University', 'is_active' => true]);
        University::forceCreate(['name' => 'Unknown College', 'is_active' => true]);
        $this->getJson('/api/v1/reference/universities', ['Accept-Language' => 'ar'])
            ->assertOk()->assertJsonPath('data.0.name_ar', 'جامعة بيرزيت')
            ->assertJsonPath('data.1.name', 'Unknown College')->assertJsonMissingPath('data.1.name_ar');
    }

    public function test_validation_and_credentials_keep_their_status_and_field_keys(): void
    {
        $this->postJson('/api/v1/auth/login', [], ['Accept-Language' => 'ar'])
            ->assertStatus(422)->assertJsonPath('errors.email.0', 'حقل البريد الإلكتروني مطلوب.')
            ->assertJsonPath('errors.password.0', 'حقل كلمة المرور مطلوب.');
        $this->postJson('/api/v1/auth/login', ['email' => 'missing@example.org', 'password' => 'bad'], ['Accept-Language' => 'ar'])
            ->assertStatus(422)->assertJsonPath('message', 'بيانات تسجيل الدخول غير صحيحة.')
            ->assertJsonPath('errors.email.0', 'بيانات تسجيل الدخول غير صحيحة.');
        $this->postJson('/api/v1/auth/login', [])->assertJsonPath('errors.email.0', 'The email field is required.');
    }

    public function test_arabic_search_and_account_fallback_respect_visibility_and_explicit_english(): void
    {
        $user = User::forceCreate(['name' => 'Learner', 'email' => 'arabic@example.org', 'password' => 'password123', 'locale' => 'ar', 'status' => 'active', 'email_verified_at' => now()]);
        $user->roles()->attach(Role::create(['name' => 'Learner', 'slug' => 'learner', 'description' => ''])->id);
        Sanctum::actingAs($user);
        foreach ([true, false] as $active) {
            CareerRole::forceCreate(['title' => 'Software Engineer', 'slug' => 'software-'.(int) $active, 'version' => 1, 'status' => 'approved', 'is_active' => $active, 'effective_date' => now()->toDateString()]);
        }
        $path = '/api/v1/career-roles?search='.urlencode('مهندس برمجيات');
        $this->getJson($path, ['Accept-Language' => ''])->assertOk()->assertHeader('Content-Language', 'ar')
            ->assertJsonPath('data.total', 1)->assertJsonPath('data.data.0.title', 'Software Engineer')
            ->assertJsonPath('data.data.0.title_ar', 'مهندس برمجيات')->assertJsonPath('data.data.0.name_ar', 'مهندس برمجيات');
        $this->getJson($path, ['Accept-Language' => 'en-US'])->assertOk()->assertJsonMissingPath('data.data.0.title_ar');
    }

    public function test_assessment_labels_follow_the_frozen_option_order_and_skip_modified_questions(): void
    {
        app()->setLocale('ar');
        $text = 'What is Git used for?';
        $options = ['Configuring firewalls', 'Compressing images', 'Managing database indexes', 'Tracking changes to source code over time'];
        $fields = ArabicCatalog::question($text, $options);
        $this->assertSame('فيم يُستخدم Git؟', $fields['question_text_ar']);
        $this->assertSame('إعداد جدران الحماية', $fields['options_ar'][0]);
        $this->assertSame('تتبع تغييرات الشيفرة المصدرية بمرور الوقت', $fields['options_ar'][3]);
        $this->assertSame(['question_text_ar', 'options_ar'], array_keys($fields));
        $options[1] = 'Updated choice';
        $this->assertSame([], ArabicCatalog::question($text, $options));
    }

    public function test_legacy_question_codes_and_rating_values_retain_their_order(): void
    {
        app()->setLocale('ar');
        foreach ([
            'What does a PRIMARY KEY constraint guarantee for a column?' => ['B', 'D', 'A', 'C'],
            'How confident are you writing Python functions that use loops and conditionals?' => ['1', '2', '3', '4', '5'],
        ] as $prompt => $options) {
            $fields = ArabicCatalog::question($prompt, $options);
            $this->assertMatchesRegularExpression('/\p{Arabic}/u', $fields['question_text_ar']);
            $this->assertSame($options, $fields['options_ar']);
        }
    }

    public function test_notifications_do_not_translate_human_message_bodies(): void
    {
        app()->setLocale('ar');
        $fields = ArabicNotification::fields('New message from Anna', 'Your project was approved');
        $this->assertSame(['title_ar' => 'رسالة جديدة من Anna'], $fields);
        $fields = ArabicNotification::fields('Your application was updated', 'Your application for Project A is now accepted.');
        $this->assertSame('accepted', $fields['params']['status']);
        $this->assertSame('Project A', $fields['params']['project_name']);
    }

    public function test_matching_preserves_unknown_lines_and_redacts_revoked_recommendations(): void
    {
        app()->setLocale('ar');
        $lines = ['Strong skill compatibility at 93.25%.', 'Original'];
        $fields = ArabicMatching::fields(['reasons' => $lines]);
        $this->assertSame(['توافق مرتفع في المهارات بنسبة 93.25%.', 'Original'], $fields['reasons_ar']);
        $record = new Recommendation;
        $record->reasons = $lines;
        $resource = new RecommendationResource($record);
        $this->assertArrayNotHasKey('reasons_ar', $resource->resolve());
        $this->assertSame('أُضيفت مرحلة MVP إلى مشروع A.', ArabicNotification::fields('New milestone added', 'MVP was added to A.')['body_ar']);
        app()->setLocale('en');
        $this->assertSame([], ArabicMatching::fields(['reasons' => $lines]));
    }

    public function test_persisted_reason_text_and_gap_names_are_translated_on_typed_routes(): void
    {
        config(['services.data_science.recommendations_enabled' => false]);
        $user = User::forceCreate(['name' => 'Learner', 'email' => 'reasons-ar@example.org', 'password' => 'password123', 'status' => 'active', 'email_verified_at' => now()]);
        $user->roles()->attach(Role::create(['name' => 'Learner', 'slug' => 'learner', 'description' => ''])->id);
        Sanctum::actingAs($user);
        $role = CareerRole::forceCreate(['title' => 'Mobile Developer', 'slug' => 'mobile-developer', 'version' => 1, 'status' => 'approved', 'is_active' => true]);
        foreach (['role' => ['career_role', $role->id, 'Aligned with your target career role: Mobile Developer.', 'متوافق مع مسارك المهني المستهدف: مطور تطبيقات الهاتف.'],
            'assessment' => ['baseline_assessment', 1, 'Eligible candidate selected by overall fit.', 'تم اختيار هذا الخيار المؤهل بناءً على الملاءمة الإجمالية.']] as $type => [$candidateType, $candidateId, $reason, $arabic]) {
            $item = Recommendation::create([
                'user_id' => $user->id, 'type' => $type === 'role' ? 'career_role' : 'assessment',
                'candidate_type' => $candidateType, 'candidate_id' => $candidateId,
                'algorithm_version' => 'test-v1', 'eligibility_state' => 'eligible',
                'reasons' => $reason, 'status' => 'active', 'generated_at' => now(),
                'limiting_factors' => ['Missing skill: Algorithms.', 'Limited alignment with your target career role.'],
                'gaps' => [['skill_id' => 17, 'skill_name' => 'Algorithms', 'gap' => 2]],
            ]);
            $this->getJson('/api/v1/recommendations?type='.$type, ['Accept-Language' => 'ar'])
                ->assertOk()->assertJsonPath('data.0.reason', $reason)->assertJsonPath('data.0.reason_ar', $arabic)
                ->assertJsonPath('data.0.limiting_factors_ar.0', 'مهارة مفقودة: الخوارزميات.')
                ->assertJsonPath('data.0.limiting_factors_ar.1', 'توافق محدود مع مسارك المهني المستهدف.');
            $this->getJson('/api/v1/recommendations/'.$item->id.'/explanation', ['Accept-Language' => 'ar'])
                ->assertOk()->assertJsonPath('data.gaps.0.skill_name_ar', 'الخوارزميات')
                ->assertJsonPath('data.gaps.0.skill_name', 'Algorithms')->assertJsonPath('data.gaps.0.gap', 2);
            $this->getJson('/api/v1/recommendations?type='.$type, ['Accept-Language' => 'en'])
                ->assertOk()->assertJsonMissingPath('data.0.reason_ar');
        }
        app()->setLocale('ar');
        $this->assertSame("تم اختيار هذا الخيار المؤهل بناءً على الملاءمة الإجمالية.\r\nUnknown", ArabicMatching::fields(['reason' => "Eligible candidate selected by overall fit.\r\nUnknown"])['reason_ar']);
    }

    public function test_missing_role_descriptions_are_filled_without_overwriting_authored_text(): void
    {
        $missing = CareerRole::forceCreate(['title' => 'Mobile Developer', 'slug' => 'mobile-developer', 'version' => 1, 'status' => 'approved', 'is_active' => true]);
        $authored = CareerRole::forceCreate(['title' => 'Custom Role', 'slug' => 'custom-role', 'version' => 1, 'status' => 'draft', 'description' => 'Authored text']);
        $this->seed(CareerRoleDescriptionSeeder::class);
        $description = $missing->fresh()->description;
        $this->assertNotEmpty($description);
        app()->setLocale('ar');
        $this->assertArrayHasKey('description_ar', ArabicCatalog::role($missing->fresh()->toArray()));
        $this->seed(CareerRoleDescriptionSeeder::class);
        $this->assertSame($description, $missing->fresh()->description);
        $this->assertSame('Authored text', $authored->fresh()->description);
    }

    public function test_demo_data_is_private_and_reuses_an_approved_learning_resource(): void
    {
        $learnerRole = Role::create(['name' => 'Learner', 'slug' => 'learner']);
        $outside = User::forceCreate(['name' => 'Outside', 'email' => 'outside@example.test', 'password' => 'secret', 'status' => 'active', 'email_verified_at' => now()]);
        $outside->roles()->attach($learnerRole);
        CareerRole::forceCreate(['title' => 'Mobile Developer', 'slug' => 'mobile-developer', 'version' => 1, 'status' => 'approved', 'is_active' => true]);
        $skill = Skill::forceCreate(['name' => 'Statistics', 'slug' => 'statistics', 'status' => 'active']);
        $resource = LearningResource::forceCreate(['title' => 'Approved material', 'title_ar' => 'مادة معتمدة',
            'url' => 'https://example.org/approved', 'provider' => 'Fixture', 'skill_id' => $skill->id,
            'cost' => 0, 'level' => 1, 'language' => 'en', 'prerequisites' => 'None',
            'status' => 'active', 'approved_by' => $outside->id, 'approved_at' => now(), 'validated_at' => now()]);
        $manifest = (new LocalizationDemoSeeder)->createDemo('random-test-password-123456789', $resource->id);
        $demo = User::findOrFail($manifest['user_id']);
        $this->assertSame(['learner'], $demo->roles->pluck('slug')->all());
        $this->assertSame(1, LearningResource::count());
        $this->postJson('/api/v1/auth/login', ['email' => $manifest['email'], 'password' => 'random-test-password-123456789'])->assertOk();
        Sanctum::actingAs($demo);
        $this->getJson('/api/v1/projects/'.$manifest['project_id'], ['Accept-Language' => 'ar'])->assertOk()
            ->assertJsonPath('data.title_ar', 'مشروع تجريبي لفحص الترجمة');
        $this->getJson('/api/v1/roadmap-actions/'.$manifest['roadmap_action_id'].'/resources', ['Accept-Language' => 'ar'])
            ->assertOk()->assertJsonPath('data.resources.0.title_ar', 'مادة معتمدة');
        $this->assertTrue(app(ProjectAccessService::class)->canAccessId($manifest['project_id'], $demo));
        $this->assertFalse(app(ProjectAccessService::class)->canAccessId($manifest['project_id'], $outside));
        try {
            (new LocalizationDemoSeeder)->createDemo('new-password-123456789000', $resource->id);
            $this->fail('An existing demo account must not be overwritten.');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('already exists', $e->getMessage());
        }
        $this->assertSame(1, Project::count());
    }

    public function test_catalog_preserves_machine_values_and_dotted_names(): void
    {
        app()->setLocale('ar');
        $this->assertSame('Node.js', ArabicCatalog::label('skills', 'Node.js'));
        $skill = ArabicCatalog::skill(['name' => 'Algorithms', 'category' => 'Programming', 'children' => [['name' => 'Data Structures']]]);
        $this->assertSame('الخوارزميات', $skill['name_ar']);
        $this->assertSame('البرمجة', $skill['category_ar']);
        $this->assertSame('البرمجة', ArabicCatalog::skill(['name' => 'Programming'])['name_ar']);
        $this->assertSame('هياكل البيانات', $skill['children'][0]['name_ar']);
        $this->assertSame('Algorithms', $skill['name']);
        $this->assertSame('تحليل البيانات', ArabicCatalog::coverage(['skills' => [['skill_name' => 'Data Analysis']]])['skills'][0]['skill_name_ar']);
    }
}
