<?php

namespace App\Support;

use Illuminate\Support\Facades\Lang;

final class ArabicCatalog
{
    /** Key by the full original name, including punctuation such as Node.js. */
    public static function label(string $group, mixed $original): ?string
    {
        if (! is_string($original) || $original === '') {
            return null;
        }

        return Lang::get('catalog.'.$group, [], 'ar')[$original] ?? null;
    }

    public static function field(string $field, string $group, mixed $value): array
    {
        if (! app()->isLocale('ar')) {
            return [];
        }

        $label = self::label($group, $value);

        return $label === null ? [] : [$field.'_ar' => $label];
    }

    public static function roleFields(string $title, ?string $description): array
    {
        return array_intersect_key(self::role(compact('title', 'description')), array_flip(['title_ar', 'name_ar', 'description_ar']));
    }

    public static function role(array $role): array
    {
        $role += self::field('title', 'roles', $role['title'] ?? null);
        if (! app()->isLocale('ar')) {
            return $role;
        }

        if (isset($role['title_ar'])) {
            $role['name_ar'] = $role['title_ar'];
        }
        if (isset($role['title_ar'], $role['description'])) {
            $prefix = ($role['title'] ?? '').' — ';
            $description = $role['description'];
            if ($description === $prefix.'the skills this role requires are not catalogued yet.') {
                $role['description_ar'] = $role['title_ar'].' — لم تُدرج مهارات هذا المسار بعد.';
            } elseif (str_starts_with($description, $prefix)
                && preg_match('/^readiness for this role is scored from a baseline assessment across (\d+) core skills?\.$/', substr($description, strlen($prefix)), $matches)) {
                $role['description_ar'] = $role['title_ar'].' — تُقاس الجاهزية لهذا المسار بتقييم أولي. عدد المهارات الأساسية: '.$matches[1].'.';
            }
        }
        if (isset($role['specializations'])) {
            $role['specializations'] = self::references($role['specializations'], 'specializations');
        }

        return $role;
    }

    public static function skill(array $skill): array
    {
        $skill += self::field('name', 'skills', $skill['name'] ?? null);
        $skill += self::field('name', 'categories', $skill['name'] ?? null);
        $skill += self::field('category', 'categories', $skill['category'] ?? null);
        if (isset($skill['parent'])) {
            $skill['parent'] += self::field('name', 'skills', $skill['parent']['name'] ?? null);
            $skill['parent'] += self::field('name', 'categories', $skill['parent']['name'] ?? null);
        }
        foreach ($skill['children'] ?? [] as $i => $child) {
            $skill['children'][$i] += self::field('name', 'skills', $child['name'] ?? null);
            $skill['children'][$i] += self::field('name', 'categories', $child['name'] ?? null);
        }
        foreach ($skill['career_roles'] ?? [] as $i => $role) {
            $skill['career_roles'][$i] = self::role($role);
        }

        return $skill;
    }

    /** Match immutable snapshot content, not mutable item IDs or answer positions. */
    public static function question(?string $text, array $options, bool $bilingual = false): array
    {
        if ((! $bilingual && ! app()->isLocale('ar')) || ! $text) {
            return [];
        }

        $translation = Lang::get('assessment', [], 'ar')[$text] ?? null;
        if (! $translation || count(array_unique($options, SORT_REGULAR)) !== count($options)) {
            return [];
        }

        // Some versions share a prompt but have different choices.
        foreach ([$translation['options'], $translation['alternative'] ?? null] as $choices) {
            if (! $choices || count($options) !== count($choices)) {
                continue;
            }

            $labels = [];
            foreach ($options as $option) {
                if (! is_string($option) || ! isset($choices[$option])) {
                    continue 2;
                }
                $labels[] = $choices[$option];
            }

            return ['question_text_ar' => $translation['prompt'], 'options_ar' => $labels];
        }

        return [];
    }

    public static function coverage(?array $coverage): ?array
    {
        if (app()->isLocale('ar')) {
            foreach ($coverage['skills'] ?? [] as $i => $skill) {
                $coverage['skills'][$i] += self::field('skill_name', 'skills', $skill['skill_name'] ?? null);
            }
        }

        return $coverage;
    }

    public static function skillRows(?array $rows): ?array
    {
        if (! app()->isLocale('ar') || $rows === null) {
            return $rows;
        }

        foreach ($rows as $index => $row) {
            if (is_array($row)) {
                $rows[$index] += self::field('skill_name', 'skills', $row['skill_name'] ?? null);
            }
        }

        return $rows;
    }

    public static function references(array $rows, string $group): array
    {
        $labels = Lang::get('catalog.'.$group, [], 'ar');
        $descriptions = $group === 'specializations' ? trans('specializations') : [];
        foreach ($rows as $i => $row) {
            if (isset($descriptions[$row['name']])) {
                $rows[$i]['description_ar'] = $descriptions[$row['name']];
            }
            if (isset($labels[$row['name']])) {
                $rows[$i]['name_ar'] = $labels[$row['name']];
            }
        }

        return $rows;
    }

    public static function matchingRoleTitles(string $search): array
    {
        $roles = Lang::get('catalog.roles', [], 'ar');

        return array_keys(array_filter($roles, fn ($title) => str_contains($title, $search)));
    }
}
