<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TalentContactRequest;
use App\Traits\AuditsActions;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TalentInvitationController extends Controller
{
    use AuditsActions;

    public function index(Request $request): JsonResponse
    {
        $page = TalentContactRequest::where('student_id', $request->user()->id)
            ->where('type', 'invite')
            ->with(['organization:id,name', 'project:id,title'])
            ->orderByDesc('id')
            ->paginate(min(50, max(1, (int) $request->query('per_page', 12))));

        return response()->json([
            'data' => $page->getCollection()->map(fn ($item) => $this->payload($item))->all(),
            'meta' => ['current_page' => $page->currentPage(), 'last_page' => $page->lastPage(), 'total' => $page->total(), 'per_page' => $page->perPage()],
        ]);
    }

    public function show(Request $request, int $invitation): JsonResponse
    {
        $item = $this->owned($request, $invitation);

        return response()->json(['data' => $this->payload($item)]);
    }

    public function respond(Request $request, int $invitation): JsonResponse
    {
        $data = $request->validate(['response' => ['required', 'in:accept,decline']]);
        $item = DB::transaction(function () use ($request, $invitation, $data) {
            $item = TalentContactRequest::where('student_id', $request->user()->id)
                ->where('type', 'invite')->whereKey($invitation)->lockForUpdate()->firstOrFail();
            if ($item->status !== TalentContactRequest::STATUS_PENDING) {
                abort(409, 'This invitation is no longer pending.');
            }
            $item->status = $data['response'] === 'accept' ? TalentContactRequest::STATUS_ACCEPTED : TalentContactRequest::STATUS_DECLINED;
            $item->responded_at = now();
            $item->save();
            $this->audit($request->user()->id, 'talent.invitation.responded', 'talent_contact_request', $item->id, ['status' => 'pending'], ['status' => $item->status], 'talent_invitation');

            return $item->load(['organization:id,name', 'project:id,title']);
        });

        return response()->json(['data' => $this->payload($item)]);
    }

    private function owned(Request $request, int $id): TalentContactRequest
    {
        return TalentContactRequest::where('student_id', $request->user()->id)
            ->where('type', 'invite')->with(['organization:id,name', 'project:id,title'])->findOrFail($id);
    }

    private function payload(TalentContactRequest $item): array
    {
        return [
            'id' => $item->id,
            'company_name' => $item->organization?->name,
            'project_title' => $item->project?->title,
            'message' => $item->message,
            'status' => $item->status,
            'response' => $item->status,
            'can_respond' => $item->status === TalentContactRequest::STATUS_PENDING,
            'sent_at' => $item->created_at?->toIso8601String(),
            'responded_at' => $item->responded_at?->toIso8601String(),
        ];
    }
}
