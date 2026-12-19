<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProfessionalRecordItem;
use App\Services\Talent\TalentPrivacyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TalentPrivacyController extends Controller
{
    public function __construct(private readonly TalentPrivacyService $privacy) {}

    public function visibility(Request $request): JsonResponse
    {
        return response()->json(['data' => $this->privacy->visibility($request->user())]);
    }

    public function updateVisibility(Request $request): JsonResponse
    {
        $data = $request->validate([
            'company_visible' => ['required', 'boolean'],
            'visible_sections' => ['required_if:company_visible,true', 'array', 'min:1'],
            'visible_sections.*' => ['string', 'distinct', Rule::in(ProfessionalRecordItem::SECTIONS)],
            'consent_version' => ['required_if:company_visible,true', 'string'],
            'consent_given' => ['required_if:company_visible,true', 'boolean'],
        ]);

        if ($data['company_visible'] && (($data['consent_given'] ?? false) !== true || ($data['consent_version'] ?? null) !== config('talent.consent_version'))) {
            return response()->json(['message' => 'Current consent must be accepted.', 'errors' => ['consent_version' => ['Current consent must be accepted.']]], 422);
        }

        if ($data['company_visible'] && ! in_array('profile', $data['visible_sections'], true)) {
            return response()->json(['message' => 'The profile section is required for company discovery.', 'errors' => ['visible_sections' => ['Select the profile section to appear in company search.']]], 422);
        }

        if ($data['company_visible'] && $request->user()->studentProfile === null) {
            return response()->json(['message' => 'Complete your student profile before enabling company discovery.', 'errors' => ['company_visible' => ['Complete your student profile first.']]], 422);
        }

        return response()->json(['data' => $this->privacy->updateVisibility($request->user(), $data)]);
    }

    public function preferences(Request $request): JsonResponse
    {
        return response()->json(['data' => $this->privacy->preferences($request->user())]);
    }

    public function updatePreferences(Request $request): JsonResponse
    {
        $data = $request->validate([
            'invitations_allowed' => ['required', 'boolean'],
            'messages_allowed' => ['required', 'boolean'],
        ]);

        return response()->json(['data' => $this->privacy->updatePreferences($request->user(), $data)]);
    }
}
