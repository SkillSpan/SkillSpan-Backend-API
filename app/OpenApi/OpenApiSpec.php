<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'SkillSpan API',
    description: 'SkillSpan Backend API — learner profiles, skills, evidence, readiness, '
        .'intelligence decisions, career roles, projects, mentoring and administration. '
        .'All routes below are the ones actually registered in routes/api.php. '
        .'Send Accept-Language: ar or en. Arabic catalog labels use name_ar, title_ar and description_ar where available. '
        .'Projects and resources may include stored translations. Notifications expose title_ar and body_ar for known templates. '
        .'Profile/catalog Arabic twins require ar requests. Assessment translations and country name_ar are available in both locales. '
        .'Typed recommendation cards expose reason_ar (a string) and limiting_factors_ar (an array). Empty typed lists include limiting_reasons_ar and next_actions_ar. '
        .'Assessment options are objects {value,label,label_ar} in both locales. Submit value unchanged, never label_ar. '
        .'Original labels and IDs stay stable. Unknown catalog names and human-authored text may have no translation.',
)]
#[OA\Server(
    url: '/api',
    description: 'SkillSpan API (Laravel) — same origin as this documentation',
)]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'Sanctum',
    description: 'Laravel Sanctum personal access token for non-browser clients. Send `Authorization: Bearer <token>`. '
        .'Login responses expose the token only when AUTH_COOKIE_EXPOSE_TOKEN is enabled; browser sessions use cookieAuth.',
)]
#[OA\SecurityScheme(
    securityScheme: 'cookieAuth',
    type: 'apiKey',
    in: 'cookie',
    name: 'skillspan_auth',
    description: 'HttpOnly cookie set by a successful login. Browsers send it automatically; it cannot be entered in Swagger Authorize. '
        .'State-changing requests must also include X-Requested-With: XMLHttpRequest and a trusted Origin.',
)]
#[OA\Tag(name: 'Authentication', description: 'Registration, OTP verification, login, password reset and logout.')]
#[OA\Tag(name: 'Learner Profile', description: 'The authenticated learner\'s own student profile.')]
#[OA\Tag(name: 'Reference Data', description: 'Public lookup data for onboarding dropdowns (no authentication).')]
#[OA\Tag(name: 'Skills', description: 'Skill taxonomy and per-learner skill matrix.')]
#[OA\Tag(name: 'Evidence', description: 'Skill evidence submission and administrative review.')]
#[OA\Tag(name: 'Career Roles', description: 'Approved career roles and their required-skill decision snapshots.')]
#[OA\Tag(name: 'Readiness', description: 'Career readiness calculation and latest stored result.')]
#[OA\Tag(name: 'Intelligence', description: 'Combined decision (readiness + skill gaps + roadmap) calculation and retrieval.')]
#[OA\Tag(name: 'Baseline Assessment', description: 'Baseline skill assessment lifecycle.')]
#[OA\Tag(name: 'Assistant', description: 'Read-only intelligent assistant over the learner\'s own stored decisions.')]
#[OA\Tag(name: 'Projects', description: 'Project catalog plus the owner/administrator project lifecycle.')]
#[OA\Tag(name: 'Project Matching', description: 'Deterministic learner-to-project matching recommendation.')]
#[OA\Tag(name: 'Recommendations', description: 'Stored project matching recommendations for the learner.')]
#[OA\Tag(name: 'Applications', description: 'Student project applications and owner decisions.')]
#[OA\Tag(name: 'Admin', description: 'Platform-administrator surfaces: organization approval and project moderation.')]
#[OA\Tag(name: 'Organization', description: 'Self-service organization account endpoints.')]
#[OA\Tag(name: 'Mentor', description: 'Mentor student discovery and mentor-student connections.')]
#[OA\Tag(name: 'Talent Discovery', description: 'The company-facing list of students who have opted into being discoverable, plus the filter vocabulary it accepts.')]
#[OA\Tag(name: 'Conversations', description: 'Mentor-student conversations and messages, including chatbot messages.')]
#[OA\Tag(name: 'Notifications', description: 'In-app notification feed and delivery preferences.')]
#[OA\Tag(name: 'Setup', description: 'Bootstrap endpoints for creating the first admin/mentor accounts.')]
#[OA\Tag(name: 'Internal', description: 'Server-to-server endpoints called by the Data Science service.')]
class OpenApiSpec
{
    #[OA\Parameter(
        parameter: 'AcceptLanguage',
        name: 'Accept-Language',
        in: 'header',
        required: false,
        description: 'Display language. Supports ar and en, regional tags and quality weights. Responses send Content-Language and Vary: Accept-Language. Public endpoints default to en. Authenticated endpoints without the header may use the user locale. Original IDs and assessment answer values never change.',
        schema: new OA\Schema(type: 'string', example: 'ar'),
    )]
    public function acceptLanguage(): void {}
}
