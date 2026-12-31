<?php

namespace App\Support;

final class ArabicMatching
{
    public static function fields(array $values): array
    {
        if (! app()->isLocale('ar')) {
            return [];
        }

        $fields = [];
        foreach ($values as $key => $lines) {
            if (is_string($lines)) {
                $fields[$key.'_ar'] = preg_replace_callback('/[^\r\n]+/u', fn ($match) => self::line($match[0]), $lines);
            } elseif (is_array($lines) && array_is_list($lines) && count(array_filter($lines, 'is_string')) === count($lines)) {
                $fields[$key.'_ar'] = array_map(self::line(...), $lines);
            }
        }

        return $fields;
    }

    private static function line(string $line): string
    {
        $messages = trans('matching');
        if (isset($messages['exact'][$line])) {
            return $messages['exact'][$line];
        }

        if (preg_match('/^Aligned with your target career role: (.+)\.$/u', $line, $match)) {
            return 'متوافق مع مسارك المهني المستهدف: '.(ArabicCatalog::label('roles', $match[1]) ?? $match[1]).'.';
        }
        if (preg_match('/^Missing skill: (.+)\.$/u', $line, $match)) {
            return 'مهارة مفقودة: '.(ArabicCatalog::label('skills', $match[1]) ?? $match[1]).'.';
        }

        foreach ($messages['patterns'] as $pattern => $translation) {
            if (preg_match($pattern, $line)) {
                return preg_replace($pattern, $translation, $line);
            }
        }

        return $line;
    }
}
