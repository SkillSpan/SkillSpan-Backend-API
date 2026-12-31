<?php

namespace App\Http\Resources;

use App\Models\SupportMessage;
use App\Services\Support\SupportRequestService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SupportMessageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $arabic = $this->message_type === SupportMessage::TYPE_SYSTEM
            && $this->body === SupportRequestService::HANDOFF_NOTICE
                ? 'جارٍ تحويلك إلى الدعم الفني. سيردّ عليك أحد المرشدين هنا قريباً.'
                : null;

        return [
            'id' => $this->id,
            'support_request_id' => $this->support_request_id,
            'sender_id' => $this->sender_id,
            'sender_name' => $this->whenLoaded('sender', fn () => $this->sender?->name),
            'body' => app()->isLocale('ar') && $arabic ? $arabic : $this->body,
            ...($arabic ? ['body_ar' => $arabic, 'body_original' => $this->body] : []),
            'message_type' => $this->message_type,
            'read_at' => $this->read_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
