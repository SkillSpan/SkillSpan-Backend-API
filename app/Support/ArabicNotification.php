<?php

namespace App\Support;

final class ArabicNotification
{
    /** Translate known system templates only. Leave the event key and human replies intact. */
    public static function fields(string $title, ?string $body): array
    {
        if (! app()->isLocale('ar')) {
            return [];
        }

        $translated = trans('notifications')[$title] ?? null;
        $fields = $translated ? ['title_ar' => $translated] : [];

        if (str_starts_with($title, 'New application for ')) {
            $project = substr($title, strlen('New application for '));
            $fields['title_ar'] = 'طلب تقديم جديد لمشروع '.$project;
            if (preg_match('/^(.+) applied to your project\.$/u', $body ?? '', $match)) {
                $fields['body_ar'] = 'تقدّم '.$match[1].' لمشروعك.';
            }
        } elseif ($title === 'Your application was updated'
            && preg_match('/^Your application for (.+) is now ([a-z_]+)\.$/u', $body ?? '', $match)) {
            $status = [
                'submitted' => 'تم التقديم', 'shortlisted' => 'ضمن القائمة المختصرة', 'accepted' => 'مقبول',
                'rejected' => 'مرفوض', 'withdrawn' => 'تم السحب',
            ][$match[2]] ?? null;
            if ($status) {
                $fields += [
                    'body_ar' => 'حالة طلبك لمشروع '.$match[1].': '.$status.'.',
                    'translation_key' => 'application.status',
                    'params' => ['project_name' => $match[1], 'status' => $match[2]],
                ];
            }
        } elseif (str_starts_with($title, 'New message from ') && ! $translated) {
            $fields['title_ar'] = 'رسالة جديدة من '.substr($title, strlen('New message from '));
        } elseif (preg_match('/^New reply in support request #(\d+)$/', $title, $match)) {
            $fields['title_ar'] = 'رد جديد على طلب الدعم رقم '.$match[1];
        } elseif ($title === 'Your support request was resolved' && preg_match('/^Request #(\d+) has been marked as resolved\.$/', $body ?? '', $match)) {
            $fields['body_ar'] = 'تم حل طلب الدعم رقم '.$match[1].'.';
        } elseif ($title === 'Your project was approved' && preg_match('/^(.+) is now live for learners\.$/u', $body ?? '', $match)) {
            $fields['body_ar'] = 'أصبح مشروع '.$match[1].' متاحاً للمتعلمين.';
        }

        return $fields;
    }
}
