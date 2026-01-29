<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\UserResource;

class MeetingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'contact_id' => $this->contact_id,
            'created_by' => $this->created_by,
            'scheduled_on' => $this->scheduled_on?->toISOString(),
            'reminder_at' => $this->reminder_at?->toISOString(),
            'notes' => $this->notes,
            'status' => $this->status,
            'is_upcoming' => $this->isUpcoming(),
            'formatted_date' => $this->scheduled_on?->format('M d, Y'),
            'formatted_time' => $this->scheduled_on?->format('h:i A'),
            
            // Relationships
            'company' => new CompanyResource($this->whenLoaded('company')),
            'contact' => new ContactResource($this->whenLoaded('contact')),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'meeting_notes' => NoteResource::collection($this->whenLoaded('notes')),
            
            // Timestamps
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->when($this->deleted_at, $this->deleted_at?->toISOString()),
        ];
    }
}