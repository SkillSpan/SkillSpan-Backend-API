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

        $template = match ($title) {
            'New evaluation task' => ['/^A submission is ready for evaluation on (.+)\.$/u', 'يوجد تسليم جاهز للتقييم في مشروع $1.'],
            'Evaluation needs a moderator' => ['/^No eligible evaluator was found for a submission on (.+)\.$/u', 'لم يتوفر مقيّم مؤهل لتسليم في مشروع $1.'],
            'A moderation decision was recorded' => ['/^The evaluation for (.+) was reviewed\.$/u', 'تمت مراجعة تقييم مشروع $1.'],
            'An evaluation you wrote was disputed' => ['/^The participant disputed the evaluation for (.+)\.$/u', 'اعترض المشارك على تقييم مشروع $1.'],
            'Your project evaluation is ready' => ['/^The evaluation for (.+) was finalized\.$/u', 'اكتمل تقييم مشروع $1.'],
            'Extension request received' => ['/^(.+) requested an extension on (.+)\.$/u', 'طلب $1 تمديد موعد $2.'],
            'Extension approved', 'Extension rejected' => ['/^(.+): No reason was provided\.$/u', '$1: لم يُذكر سبب.'],
            'New milestone added' => ['/^(.+) was added to (.+)\.$/u', 'أُضيفت مرحلة $1 إلى مشروع $2.'],
            'Milestone updated' => ['/^(.+) was updated for (.+)\.$/u', 'تم تحديث مرحلة $1 في مشروع $2.'],
            'New mentor connection request' => str_contains($body ?? '', ' for project: ')
                ? ['/^(.+) wants to connect with you for project: (.+)\.$/u', 'يرغب $1 بالتواصل معك بخصوص مشروع $2.']
                : ['/^(.+) wants to connect with you\.$/u', 'يرغب $1 بالتواصل معك.'],
            'Mentor connection accepted', 'Mentor connection disconnected' => ['/^Connection status updated\.$/', 'تم تحديث حالة التواصل.'],
            default => null,
        };

        if ($template && $body && preg_match($template[0], $body)) {
            $fields['body_ar'] = preg_replace($template[0], $template[1], $body);
        }

        return $fields;
    }
}
