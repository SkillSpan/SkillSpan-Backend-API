<?php

namespace App\Services\Talent;

use App\Models\ProfessionalRecordItem;
use App\Models\TalentContactPreference;
use App\Models\TalentVisibilityConsent;
use App\Models\User;
use App\Traits\AuditsActions;
use Illuminate\Support\Facades\DB;

class TalentPrivacyService
{
    use AuditsActions;

    public function visibility(User $student): array
    {
        $consent = TalentVisibilityConsent::where('student_id', $student->id)->first();
        $sections = array_values(array_intersect($consent?->visible_sections ?? [], ProfessionalRecordItem::SECTIONS));

        return [
            'company_visible' => (bool) ($consent?->company_visible ?? false),
            'visible_sections' => $sections,
            'available_sections' => array_map(fn ($id) => ['id' => $id, 'labels' => ['en' => ucfirst($id), 'ar' => match ($id) {
                'profile' => 'الملف الشخصي', 'project' => 'المشاريع', 'evaluation' => 'التقييمات', 'skill' => 'المهارات', 'achievement' => 'الإنجازات',
            }]], ProfessionalRecordItem::SECTIONS),
            'consent_text' => config('talent.consent_text'),
            'current_consent_version' => config('talent.consent_version'),
            'consent_version' => $consent?->consent_version,
            'granted_at' => $consent?->granted_at?->toIso8601String(),
        ];
    }

    public function updateVisibility(User $student, array $data): array
    {
        DB::transaction(function () use ($student, $data) {
            $current = TalentVisibilityConsent::firstOrNew(['student_id' => $student->id]);
            $before = $current->company_visible;
            $current->company_visible = $data['company_visible'];
            if ($data['company_visible']) {
                $current->visible_sections = array_values($data['visible_sections']);
                $current->consent_version = $data['consent_version'];
                $current->granted_at = now();
                $current->withdrawn_at = null;
            } else {
                $current->visible_sections = [];
                $current->withdrawn_at = now();
            }
            $current->save();
            if ($data['company_visible']) {
                $student->studentProfile?->forceFill(['visibility' => 'public', 'consent_given' => true])->save();
            }
            $this->audit($student->id, 'talent.visibility.changed', 'user', $student->id, ['company_visible' => $before], ['company_visible' => $current->company_visible, 'consent_version' => $current->consent_version], 'talent_privacy');
        });

        return $this->visibility($student);
    }

    public function preferences(User $student): array
    {
        $preferences = TalentContactPreference::where('student_id', $student->id)->first();

        return ['invitations_allowed' => (bool) ($preferences?->invitations_allowed ?? false), 'messages_allowed' => (bool) ($preferences?->messages_allowed ?? false)];
    }

    public function updatePreferences(User $student, array $data): array
    {
        TalentContactPreference::updateOrCreate(['student_id' => $student->id], $data);
        $this->audit($student->id, 'talent.contact_preferences.changed', 'user', $student->id, null, $data, 'talent_privacy');

        return $this->preferences($student);
    }
}
