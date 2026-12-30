<?php

namespace App\Services\Evidence;

use App\Models\SkillEvidence;
use Carbon\CarbonImmutable;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Analyses a GitHub repository submitted as evidence.
 *
 * Facts are read from the public GitHub REST API (free, no key needed) and
 * summarised by Gemini when GEMINI_API_KEY is configured. Without a key, or
 * when Gemini fails, a rule-based summary is produced from the same facts so
 * the learner still gets an analysis and reviewer questions.
 */
class GithubRepoAnalyzer
{
    private const GITHUB_API = 'https://api.github.com';

    private const GEMINI_API = 'https://generativelanguage.googleapis.com';

    /** github.com/<owner>/<repo> paths that are not repositories. */
    private const RESERVED_OWNERS = [
        'about', 'collections', 'customer-stories', 'enterprise', 'explore', 'features',
        'join', 'login', 'marketplace', 'notifications', 'orgs', 'pricing', 'readme',
        'search', 'security', 'settings', 'sponsors', 'topics', 'trending',
    ];

    public function analyzeAndStore(SkillEvidence $evidence, string $url): ?array
    {
        if (! config('services.github_analysis.enabled', true)) {
            return null;
        }

        $repo = $this->parseRepo($url);

        if ($repo === null) {
            return null;
        }

        $facts = $this->facts($repo['owner'], $repo['name']);

        if ($facts === null) {
            return null;
        }

        $analysis = $this->askGemini($facts);

        if ($analysis === null || ($analysis['summary'] ?? '') === '') {
            $analysis = $this->fallback($facts);
        }

        $evidence->forceFill([
            'ai_analysis' => $analysis,
            'ai_analyzed_at' => now(),
        ])->save();

        return $analysis;
    }

    /**
     * @return array{owner: string, name: string}|null
     */
    public function parseRepo(string $url): ?array
    {
        $parts = parse_url(trim($url));

        if ($parts === false || empty($parts['host'])) {
            return null;
        }

        if (! in_array(strtolower($parts['host']), ['github.com', 'www.github.com'], true)) {
            return null;
        }

        $segments = array_values(array_filter(
            explode('/', (string) ($parts['path'] ?? '')),
            static fn (string $segment): bool => $segment !== '',
        ));

        if (count($segments) < 2) {
            return null;
        }

        $owner = $segments[0];
        $name = (string) preg_replace('/\.git$/i', '', $segments[1]);

        if ($name === '' || in_array(strtolower($owner), self::RESERVED_OWNERS, true)) {
            return null;
        }

        return ['owner' => $owner, 'name' => $name];
    }

    private function facts(string $owner, string $name): ?array
    {
        $key = 'github:repo:'.strtolower($owner).'/'.strtolower($name);
        $ttl = max(60, (int) config('services.github_analysis.cache_ttl', 86400));

        return Cache::remember($key, $ttl, fn (): ?array => $this->fetchFacts($owner, $name));
    }

    private function fetchFacts(string $owner, string $name): ?array
    {
        try {
            $repo = $this->github()->get("/repos/{$owner}/{$name}");

            if (! $repo->successful()) {
                return null;
            }

            $data = (array) $repo->json();

            $languages = $this->github()->get("/repos/{$owner}/{$name}/languages");
            $readme = $this->github()
                ->withHeaders(['Accept' => 'application/vnd.github.raw+json'])
                ->get("/repos/{$owner}/{$name}/readme");

            $branch = rawurlencode((string) ($data['default_branch'] ?? 'main'));
            $tree = $this->github()->get("/repos/{$owner}/{$name}/git/trees/{$branch}", ['recursive' => 1]);

            $paths = [];

            if ($tree->successful()) {
                foreach ((array) ($tree->json('tree') ?? []) as $node) {
                    if (($node['type'] ?? '') === 'blob' && isset($node['path'])) {
                        $paths[] = (string) $node['path'];
                    }
                }
            }

            $languageNames = $languages->successful() ? array_keys((array) $languages->json()) : [];

            $license = $data['license']['spdx_id'] ?? ($data['license']['name'] ?? null);

            return [
                'full_name' => (string) ($data['full_name'] ?? "{$owner}/{$name}"),
                'description' => (string) ($data['description'] ?? ''),
                'homepage' => (string) ($data['homepage'] ?? ''),
                'primary_language' => (string) ($data['language'] ?? ''),
                'languages' => array_values(array_map('strval', $languageNames)),
                'stars' => (int) ($data['stargazers_count'] ?? 0),
                'forks' => (int) ($data['forks_count'] ?? 0),
                'open_issues' => (int) ($data['open_issues_count'] ?? 0),
                'size_kb' => (int) ($data['size'] ?? 0),
                'topics' => array_slice(array_map('strval', (array) ($data['topics'] ?? [])), 0, 10),
                'license' => is_string($license) ? $license : null,
                'created_at' => (string) ($data['created_at'] ?? ''),
                'pushed_at' => (string) ($data['pushed_at'] ?? ''),
                'archived' => (bool) ($data['archived'] ?? false),
                'is_fork' => (bool) ($data['fork'] ?? false),
                'readme' => $readme->successful() ? mb_substr((string) $readme->body(), 0, 4000) : '',
                'files' => array_slice($paths, 0, 150),
                'file_count' => count($paths),
                'has_tests' => $this->looksLikeItHasTests($paths),
            ];
        } catch (Throwable $e) {
            Log::warning('GitHub repository lookup failed', [
                'repo' => "{$owner}/{$name}",
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    private function github(): PendingRequest
    {
        $request = Http::baseUrl(self::GITHUB_API)
            ->acceptJson()
            ->withHeaders([
                'User-Agent' => 'SkillSpan-Evidence',
                'X-GitHub-Api-Version' => '2022-11-28',
            ])
            ->timeout(max(1, (int) config('services.github.timeout', 10)));

        $token = config('services.github.token');

        if (is_string($token) && trim($token) !== '') {
            $request = $request->withToken(trim($token));
        }

        return $request;
    }

    private function looksLikeItHasTests(array $paths): bool
    {
        foreach ($paths as $path) {
            $lower = strtolower($path);

            if (preg_match('#(^|/)(tests?|spec|__tests__)/#', $lower) === 1
                || preg_match('#(test|spec)\.(php|js|jsx|ts|tsx|py|go|java|rb|cs)$#', $lower) === 1
                || str_ends_with($lower, '_test.py')
                || str_ends_with($lower, '_test.go')) {
                return true;
            }
        }

        return false;
    }

    private function askGemini(array $facts): ?array
    {
        $key = config('gemini.api_key');

        if (! is_string($key) || trim($key) === '') {
            return null;
        }

        $base = rtrim((string) (config('gemini.base_url') ?: self::GEMINI_API), '/');
        $model = (string) (config('gemini.model') ?: 'gemini-3.5-flash-lite');
        $timeout = max(5, (int) config('gemini.request_timeout', 30));

        try {
            $response = Http::timeout($timeout)
                ->acceptJson()
                ->post("{$base}/v1beta/models/{$model}:generateContent?key=".urlencode(trim($key)), [
                    'contents' => [['parts' => [['text' => $this->prompt($facts)]]]],
                    'generationConfig' => [
                        'temperature' => 0.2,
                        'responseMimeType' => 'application/json',
                        'maxOutputTokens' => 1024,
                    ],
                ]);

            if (! $response->successful()) {
                Log::warning('Gemini repository analysis failed', ['status' => $response->status()]);

                return null;
            }

            $parts = (array) ($response->json('candidates.0.content.parts') ?? []);
            $text = '';

            foreach ($parts as $part) {
                // Newer models may prepend a "thought" part; only the answer text counts.
                if (is_array($part) && ($part['thought'] ?? false) !== true && is_string($part['text'] ?? null)) {
                    $text .= $part['text'];
                }
            }

            $decoded = $this->decodeJson($text);

            return $decoded === null ? null : $this->normalize($decoded, $facts, 'ai');
        } catch (Throwable $e) {
            Log::warning('Gemini repository analysis request failed', ['error' => $e->getMessage()]);

            return null;
        }
    }

    private function prompt(array $facts): string
    {
        $payload = $facts;
        $payload['readme'] = mb_substr($facts['readme'], 0, 2500);
        $payload['files'] = array_slice($facts['files'], 0, 80);

        return "You are reviewing a GitHub repository that a learner submitted as evidence of a skill.\n"
            .(app()->isLocale('ar') ? "Write the summary, strengths, concerns and questions in Arabic. Preserve JSON keys and technology names.\n" : '')
            ."Analyse the repository facts below and reply with ONLY a JSON object with these keys:\n"
            ."- summary: 2-3 sentences describing what the project does and how complete it looks.\n"
            ."- tech_stack: array of technologies and languages actually visible in the repo (max 10).\n"
            ."- strengths: array of 2-4 concrete strengths of the project (max 4).\n"
            ."- concerns: array of 0-4 concrete gaps or risks (max 4); empty array if none.\n"
            ."- questions: array of 4-6 interview-style questions a reviewer should ask the learner about this project, specific to its stack and structure.\n"
            ."Base every statement on the facts; do not invent files or features.\n\n"
            ."Repository facts:\n".json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    private function decodeJson(string $text): ?array
    {
        $clean = trim($text);
        $clean = (string) preg_replace('/^```(?:json)?\s*|\s*```$/i', '', $clean);

        $start = strpos($clean, '{');
        $end = strrpos($clean, '}');

        if ($start === false || $end === false || $end <= $start) {
            return null;
        }

        $decoded = json_decode(substr($clean, $start, $end - $start + 1), true);

        return is_array($decoded) ? $decoded : null;
    }

    private function normalize(array $data, array $facts, string $source): array
    {
        $list = static function (mixed $value, int $max): array {
            if (! is_array($value)) {
                return [];
            }

            $items = [];

            foreach ($value as $item) {
                if (is_scalar($item)) {
                    $text = trim((string) $item);

                    if ($text !== '') {
                        $items[] = $text;
                    }
                }
            }

            return array_values(array_slice($items, 0, $max));
        };

        return [
            'source' => $source,
            'summary' => is_scalar($data['summary'] ?? null) ? trim((string) $data['summary']) : '',
            'tech_stack' => $list($data['tech_stack'] ?? [], 10),
            'strengths' => $list($data['strengths'] ?? [], 5),
            'concerns' => $list($data['concerns'] ?? [], 5),
            'questions' => $list($data['questions'] ?? [], 8),
            'repo' => $this->repoSummary($facts),
        ];
    }

    private function repoSummary(array $facts): array
    {
        return [
            'full_name' => $facts['full_name'],
            'stars' => $facts['stars'],
            'language' => $facts['primary_language'],
            'pushed_at' => $facts['pushed_at'],
        ];
    }

    /**
     * Rule-based analysis used when Gemini is not configured or unreachable.
     */
    private function fallback(array $facts): array
    {
        $name = $facts['full_name'];
        $language = $facts['primary_language'] !== '' ? $facts['primary_language'] : 'software';
        $description = trim($facts['description']);

        $summary = $description !== ''
            ? __(':name is a :language project: :description', compact('name', 'language', 'description'))
            : __(':name is a :language project with :files files.', ['name' => $name, 'language' => $language, 'files' => $facts['file_count']]);

        if ($facts['pushed_at'] !== '') {
            $summary .= ' '.__('Last updated :date.', ['date' => substr($facts['pushed_at'], 0, 10)]);
        }

        $stack = array_values(array_unique(array_filter(array_merge(
            $facts['languages'],
            $facts['topics'],
            $facts['primary_language'] !== '' ? [$facts['primary_language']] : [],
        ))));

        $strengths = [];

        if ($facts['readme'] !== '') {
            $strengths[] = __('Includes a README that explains the project.');
        }

        if ($facts['has_tests']) {
            $strengths[] = __('Ships automated tests.');
        }

        if (count($facts['languages']) > 1) {
            $strengths[] = __('Uses several languages: :languages.', ['languages' => implode(', ', array_slice($facts['languages'], 0, 4))]);
        }

        if ($facts['license'] !== null) {
            $strengths[] = __('Declares a license (:license).', ['license' => $facts['license']]);
        }

        if ($this->isRecent($facts['pushed_at'])) {
            $strengths[] = __('Actively maintained in the last year.');
        }

        if ($strengths === []) {
            $strengths[] = __('Public repository with :files files to review.', ['files' => $facts['file_count']]);
        }

        $concerns = [];

        if ($description === '') {
            $concerns[] = __('The repository has no description.');
        }

        if ($facts['readme'] === '') {
            $concerns[] = __('No README was found, so the setup and purpose are unclear.');
        }

        if (! $facts['has_tests']) {
            $concerns[] = __('No automated tests were detected.');
        }

        if ($facts['pushed_at'] !== '' && ! $this->isRecent($facts['pushed_at'])) {
            $concerns[] = __('The last push was more than a year ago.');
        }

        if ($facts['is_fork']) {
            $concerns[] = __('The repository is a fork, so the learner’s own contribution is unclear.');
        }

        if ($facts['archived']) {
            $concerns[] = __('The repository is archived.');
        }

        $questions = [
            __('Walk me through the architecture of :name: how are the main :language modules organised?', compact('name', 'language')),
            __('What was the hardest part of this project to build, and how did you solve it?'),
            __('How does the project validate input and handle errors?'),
            __('How would you test the core logic, and what would you add to the test suite?'),
            __('What would you change if the project had to handle ten times more data or users?'),
        ];

        return [
            'source' => 'rules',
            'summary' => $summary,
            'tech_stack' => array_slice($stack, 0, 10),
            'strengths' => array_slice($strengths, 0, 4),
            'concerns' => array_slice($concerns, 0, 4),
            'questions' => $questions,
            'repo' => $this->repoSummary($facts),
        ];
    }

    private function isRecent(string $timestamp): bool
    {
        if ($timestamp === '') {
            return false;
        }

        try {
            return CarbonImmutable::parse($timestamp)->greaterThan(now()->subYear());
        } catch (Throwable) {
            return false;
        }
    }
}
