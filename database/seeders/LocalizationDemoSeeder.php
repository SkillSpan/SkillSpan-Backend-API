<?php

namespace Database\Seeders;

use App\Models\CareerRole;
use App\Models\LearningResource;
use App\Models\Notification;
use App\Models\Organization;
use App\Models\Project;
use App\Models\Roadmap;
use App\Models\RoadmapAction;
use App\Models\Role;
use App\Models\StudentProfile;
use App\Models\SupportMessage;
use App\Models\SupportRequest;
use App\Models\User;
use App\Services\Support\SupportRequestService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class LocalizationDemoSeeder extends Seeder
{
    public const EMAIL = 'localization.demo@skillspan.test';

    public function run(): void
    {
        $password = (string) getenv('LOCALIZATION_DEMO_PASSWORD');
        $resourceId = (int) getenv('LOCALIZATION_DEMO_RESOURCE_ID');
        $manifest = $this->createDemo($password, $resourceId);
        $this->command?->info(json_encode($manifest, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
    }

    public function createDemo(string $password, int $resourceId): array
    {
        if (strlen($password) < 20) {
            throw new RuntimeException('Supply a generated demo password of at least 20 characters.');
        }

        return Model::withoutEvents(fn () => DB::transaction(function () use ($password, $resourceId) {
            if (User::where('email', self::EMAIL)->exists()) {
                throw new RuntimeException('Demo account already exists. Existing credentials and data were preserved.');
            }
            // Reuse approved content. Never manufacture an approval or publish a demo resource.
            $resource = LearningResource::whereKey($resourceId)->where('status', 'active')
                ->whereNotNull('approved_by')->whereNotNull('approved_at')->whereNotNull('skill_id')
                ->where('cost', 0)->where('level', '<=', 1)
                ->whereBetween('validated_at', [now()->subDays(90), now()])->firstOrFail();
            $career = CareerRole::selectable()->firstOrFail();
            $learnerRole = Role::where('slug', 'learner')->firstOrFail();
            $user = User::forceCreate(['email' => self::EMAIL, 'name' => 'Localization Demo',
                'password' => Hash::make($password), 'status' => 'active', 'locale' => 'ar', 'email_verified_at' => now()]);
            $user->roles()->attach($learnerRole->id);
            $profile = StudentProfile::forceCreate(['user_id' => $user->id, 'primary_career_role_id' => $career->id,
                'consent_given' => true, 'weekly_availability_hours' => 10]);
            $org = Organization::forceCreate(['name' => 'Localization Demo — private fixtures', 'type' => 'training_partner',
                'description' => 'Synthetic private localization fixture. Not a real organization.',
                'verification_status' => 'verified', 'verified_at' => now()]);
            $org->members()->attach($user->id, ['role_in_org' => 'member', 'status' => 'active']);
            $project = Project::forceCreate(['organization_id' => $org->id, 'owner_id' => $user->id,
                'career_role_id' => $career->id, 'type' => 'simulation', 'status' => 'open', 'confidentiality' => 'restricted',
                'title' => 'Localization demo project', 'title_ar' => 'مشروع تجريبي لفحص الترجمة',
                'description' => 'Private fixture for checking Arabic display.', 'description_ar' => 'بيانات خاصة لاختبار عرض المحتوى باللغة العربية.',
                'objectives' => 'Check bilingual project fields.', 'objectives_ar' => 'فحص حقول المشروع باللغتين.',
                'learning_outcomes' => ['Verify translated content.'], 'learning_outcomes_ar' => ['التحقق من المحتوى المترجم.'], 'capacity' => 1]);
            $notification = Notification::create(['user_id' => $user->id, 'category' => 'project', 'channel' => 'in_app',
                'title' => 'Your project was approved', 'body' => $project->title.' is now live for learners.',
                'link' => '/projects/'.$project->id, 'event_key' => 'localization-demo:'.$user->id]);
            $support = SupportRequest::create(['user_id' => $user->id, 'student_profile_id' => $profile->id,
                'status' => SupportRequest::STATUS_PENDING, 'reason' => SupportRequest::REASON_LEARNER_REQUESTED,
                'subject' => 'Localization demo support handoff', 'transcript' => [], 'last_message_at' => now()]);
            SupportMessage::create(['support_request_id' => $support->id, 'sender_id' => $user->id,
                'message_type' => SupportMessage::TYPE_SYSTEM, 'body' => SupportRequestService::HANDOFF_NOTICE]);
            $roadmap = Roadmap::create(['student_profile_id' => $profile->id, 'career_role_id' => $career->id,
                'career_role_version' => $career->version, 'version' => 1, 'status' => 'active', 'generated_at' => now()]);
            $action = RoadmapAction::create(['roadmap_id' => $roadmap->id, 'phase' => 'foundations',
                'type' => 'resource', 'target_skill_id' => $resource->skill_id, 'title' => 'Localization demo learning activity']);

            return ['email' => self::EMAIL, 'user_id' => $user->id, 'project_id' => $project->id,
                'notification_id' => $notification->id, 'support_request_id' => $support->id,
                'roadmap_id' => $roadmap->id, 'roadmap_action_id' => $action->id, 'learning_resource_id' => $resource->id];
        }));
    }
}
