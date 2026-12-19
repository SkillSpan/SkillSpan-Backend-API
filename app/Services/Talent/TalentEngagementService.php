<?php

namespace App\Services\Talent;

use App\Exceptions\TalentException;
use App\Models\Organization;
use App\Models\Project;
use App\Models\TalentContactPreference;
use App\Models\TalentContactRequest;
use App\Models\TalentList;
use App\Models\TalentListCandidate;
use App\Models\TalentNote;
use App\Models\User;
use App\Services\NotificationService;
use App\Traits\AuditsActions;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TalentEngagementService
{
    use AuditsActions;

    public const MAX_COMPARE = 5;

    public function __construct(
        private readonly TalentDiscoveryService $talent,
    ) {}

    public function compare(User $actor, array $studentIds): array
    {
        $profiles = [];
        $unavailable = 0;

        foreach (array_values(array_unique($studentIds)) as $studentId) {
            try {
                $profiles[] = $this->talent->profile($actor, (int) $studentId);
            } catch (NotFoundHttpException) {
                $unavailable++;
            }
        }

        if (count($profiles) < 2) {
            throw new TalentException(
                'At least two visible candidates are required to compare.',
                422,
                'TALENT_COMPARE_TOO_FEW',
                [
                    'visible' => count($profiles),
                    'unavailable_count' => $unavailable,
                ],
            );
        }

        return [
            'students' => array_map(fn (array $profile) => [
                'id' => $profile['id'],
                'name' => $profile['name'],
                'career_role' => $profile['career_role'],
                'specialization' => $profile['specialization'],
                'university_name' => $profile['university_name'],
                'readiness' => $profile['readiness'],
                'completeness_percent' => $profile['completeness_percent'],
                'contactable' => $profile['contactable'],
                'skills' => array_slice($profile['skills'], 0, 5),
                'projects' => $profile['projects'],
                'evaluation' => $profile['evaluation'],
                'evidence' => $profile['evidence'],
            ], $profiles),
            'skills' => $this->skillMatrix($profiles),
            'unavailable_count' => $unavailable,
            'removed_count' => $unavailable,
            'evidence_period' => ['as_of' => now()->toIso8601String()],
        ];
    }

    private function skillMatrix(array $profiles): array
    {
        $rows = [];

        foreach ($profiles as $profile) {
            foreach ($profile['skills'] as $skill) {
                $name = (string) ($skill['name'] ?? '');

                if ($name === '') {
                    continue;
                }

                $rows[$name] ??= [
                    'name' => $name,
                    'category' => $skill['category'] ?? null,
                    'levels' => [],
                    'verified' => [],
                ];

                $rows[$name]['levels'][(string) $profile['id']] = $skill['level'] ?? null;
                $rows[$name]['verified'][(string) $profile['id']] = (bool) ($skill['verified'] ?? false);
            }
        }

        foreach ($rows as $name => $row) {
            foreach ($profiles as $profile) {
                $key = (string) $profile['id'];

                $rows[$name]['levels'][$key] ??= null;
                $rows[$name]['verified'][$key] ??= false;
            }
        }

        uasort($rows, function (array $a, array $b): int {
            $aHas = count(array_filter($a['levels'], fn ($level) => $level !== null));
            $bHas = count(array_filter($b['levels'], fn ($level) => $level !== null));

            return $bHas <=> $aHas ?: strcmp($a['name'], $b['name']);
        });

        return array_values($rows);
    }

    public function createList(Organization $organization, User $actor, array $data): TalentList
    {
        return TalentList::create([
            'organization_id' => $organization->id,
            'created_by' => $actor->id,
            'name' => (string) $data['name'],
            'description' => $data['description'] ?? null,
        ])->fresh(['creator:id,name']);
    }

    public function listsFor(Organization $organization, int $perPage = 15)
    {
        return TalentList::query()
            ->where('organization_id', $organization->id)
            ->with('creator:id,name')
            ->withCount(['candidates' => fn ($q) => $this->visibleForOrganization($q, $organization)])
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function findList(Organization $organization, int $listId): TalentList
    {
        $list = TalentList::query()
            ->where('organization_id', $organization->id)
            ->with(['creator:id,name', 'candidates' => fn ($q) => $this->visibleForOrganization($q, $organization), 'candidates.student:id,name'])
            ->find($listId);

        if ($list === null) {
            throw new TalentException(
                'The requested talent list does not exist.',
                404,
                'TALENT_LIST_NOT_FOUND',
                ['talent_list_id' => $listId],
            );
        }

        return $list;
    }

    public function addCandidate(
        Organization $organization,
        User $actor,
        int $listId,
        int $studentId,
        ?string $note = null,
    ): array {
        $list = $this->findList($organization, $listId);

        $this->assertVisible($actor, $studentId);

        $candidate = TalentListCandidate::query()->firstOrCreate(
            ['talent_list_id' => $list->id, 'student_id' => $studentId],
            ['added_by' => $actor->id, 'note' => $note],
        );

        $alreadyListed = ! $candidate->wasRecentlyCreated;

        if ($alreadyListed && $note !== null && $note !== $candidate->note) {
            $candidate->note = $note;
            $candidate->save();
        }

        return [
            'candidate' => $candidate->fresh(['student:id,name']),
            'already_listed' => $alreadyListed,
        ];
    }

    public function updateList(Organization $organization, int $listId, array $data): TalentList
    {
        $list = $this->findList($organization, $listId);

        if (array_key_exists('name', $data) && $data['name'] !== null) {
            $list->name = (string) $data['name'];
        }

        if (array_key_exists('description', $data)) {
            $list->description = $data['description'];
        }

        $list->save();

        return $this->findList($organization, $listId);
    }

    public function deleteList(Organization $organization, int $listId): void
    {
        $list = $this->findList($organization, $listId);

        DB::transaction(function () use ($list): void {
            TalentListCandidate::query()->where('talent_list_id', $list->id)->delete();
            $list->delete();
        });
    }

    public function removeCandidate(Organization $organization, int $listId, int $studentId): void
    {
        $list = $this->findList($organization, $listId);

        $deleted = TalentListCandidate::query()
            ->where('talent_list_id', $list->id)
            ->where('student_id', $studentId)
            ->delete();

        if ($deleted === 0) {
            throw new TalentException(
                'That candidate is not on this list.',
                404,
                'TALENT_LIST_CANDIDATE_NOT_FOUND',
                ['talent_list_id' => $list->id, 'student_id' => $studentId],
            );
        }
    }

    public function funnel(Organization $organization): array
    {
        $saved = $this->visibleForOrganization(TalentListCandidate::query(), $organization)
            ->whereHas('list', fn ($query) => $query->where('organization_id', $organization->id))
            ->distinct()
            ->count('student_id');

        $contacted = $this->visibleForOrganization(TalentContactRequest::query(), $organization)
            ->where('organization_id', $organization->id)
            ->distinct()
            ->count('student_id');

        $responded = $this->visibleForOrganization(TalentContactRequest::query(), $organization)
            ->where('organization_id', $organization->id)
            ->whereIn('status', [TalentContactRequest::STATUS_ACCEPTED, TalentContactRequest::STATUS_DECLINED])
            ->distinct()
            ->count('student_id');

        $accepted = $this->visibleForOrganization(TalentContactRequest::query(), $organization)->where('organization_id', $organization->id)
            ->where('status', TalentContactRequest::STATUS_ACCEPTED)
            ->distinct()->count('student_id');
        $declined = $this->visibleForOrganization(TalentContactRequest::query(), $organization)->where('organization_id', $organization->id)
            ->where('status', TalentContactRequest::STATUS_DECLINED)
            ->distinct()->count('student_id');

        return [
            'saved' => $saved,
            'contacted' => $contacted,
            'responded' => $responded,
            'accepted' => $accepted,
            'declined' => $declined,
        ];
    }

    public function addNote(Organization $organization, User $actor, int $studentId, string $body): TalentNote
    {
        $this->assertVisible($actor, $studentId);

        return TalentNote::create([
            'organization_id' => $organization->id,
            'student_id' => $studentId,
            'author_id' => $actor->id,
            'body' => $body,
        ])->fresh(['author:id,name']);
    }

    public function notesFor(Organization $organization, User $actor, int $studentId, int $perPage = 20)
    {
        $this->assertVisible($actor, $studentId);

        return TalentNote::query()
            ->where('organization_id', $organization->id)
            ->where('student_id', $studentId)
            ->with('author:id,name')
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    public function requestContact(
        Organization $organization,
        User $actor,
        int $studentId,
        string $message,
        string $type = 'invite',
        ?int $projectId = null,
        ?string $idempotencyKey = null,
    ): TalentContactRequest {
        $this->assertVisible($actor, $studentId);

        if ($projectId !== null && ! Project::whereKey($projectId)->where('organization_id', $organization->id)->exists()) {
            throw new TalentException('Project is not available to this organization.', 404, 'PROJECT_NOT_FOUND');
        }

        $preferences = TalentContactPreference::where('student_id', $studentId)->first();
        if (! ($type === 'invite' ? $preferences?->invitations_allowed : $preferences?->messages_allowed)) {
            throw new TalentException('The candidate does not accept this contact type.', 403, 'CONTACT_NOT_CONSENTED');
        }

        if ($idempotencyKey) {
            $existing = TalentContactRequest::where('organization_id', $organization->id)->where('idempotency_key', $idempotencyKey)->first();
            if ($existing) {
                if ((int) $existing->student_id !== $studentId || $existing->type !== $type) {
                    throw new TalentException('Idempotency key was already used.', 409, 'IDEMPOTENCY_CONFLICT');
                }

                return $existing;
            }
        }

        return DB::transaction(function () use ($organization, $actor, $studentId, $message, $type, $projectId, $idempotencyKey) {
            $contact = TalentContactRequest::create([
                'organization_id' => $organization->id,
                'student_id' => $studentId,
                'requested_by' => $actor->id,
                'message' => $message,
                'type' => $type,
                'project_id' => $projectId,
                'idempotency_key' => $idempotencyKey,
                'status' => TalentContactRequest::STATUS_PENDING,
            ])->fresh(['student:id,name', 'requester:id,name']);

            if ($type === 'invite') {
                app(NotificationService::class)->dispatch($studentId, 'talent_invitation', 'New company invitation', $message, '/talent-invitations/'.$contact->id, 'talent-invitation:'.$contact->id, organizationId: $organization->id, entityType: TalentContactRequest::class, entityId: $contact->id);
            }

            $this->audit($actor->id, 'talent.contact.sent', 'talent_contact_request', $contact->id, null, ['organization_id' => $organization->id, 'student_id' => $studentId, 'type' => $type], 'talent_contact');

            return $contact;
        });
    }

    public function broadcastContact(Organization $organization, User $actor, string $message): int
    {
        $studentIds = $this->talent->visibleStudentIds($actor);
        $studentIds = TalentContactPreference::whereIn('student_id', $studentIds)
            ->where('messages_allowed', true)->pluck('student_id')->map(fn ($id) => (int) $id)->all();

        if ($studentIds === []) {
            return 0;
        }

        foreach ($studentIds as $studentId) {
            $this->requestContact($organization, $actor, $studentId, $message, 'message');
        }

        return count($studentIds);
    }

    public function messagesFor(User $student, int $perPage = 20): LengthAwarePaginator
    {
        return TalentContactRequest::query()
            ->where('student_id', $student->id)
            ->with(['organization:id,name', 'requester:id,name'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($perPage);
    }

    private function assertVisible(User $actor, int $studentId): void
    {
        try {
            $this->talent->profile($actor, $studentId);
        } catch (NotFoundHttpException) {
            throw new TalentException(
                'No discoverable student with that id.',
                404,
                'TALENT_NOT_FOUND',
                ['student_id' => $studentId],
            );
        }
    }

    private function visibleForOrganization($query, Organization $organization)
    {
        return $query->whereHas('student', fn ($user) => $user->where('status', 'active'))
            ->whereHas('student.studentProfile', function ($profile) use ($organization) {
                $profile->whereHas('talentConsent', fn ($consent) => $consent->where('company_visible', true))
                    ->where(function ($visibility) use ($organization) {
                        $visibility->where('visibility', 'public')
                            ->orWhere(function ($limited) use ($organization) {
                                $limited->where('visibility', 'organization_only')
                                    ->whereHas('user.organizations', fn ($org) => $org->where('organizations.id', $organization->id)->where('organization_members.status', 'active'));
                            });
                    });
            });
    }
}
