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
            if (is_array($lines) && $lines && array_is_list($lines) && count(array_filter($lines, 'is_string')) === count($lines)) {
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

        foreach ($messages['patterns'] as $pattern => $translation) {
            if (preg_match($pattern, $line)) {
                return preg_replace($pattern, $translation, $line);
            }
        }

        return $line;
    }
}
