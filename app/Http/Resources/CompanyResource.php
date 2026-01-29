<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\ContactResource;
use App\Http\Resources\DealResource;    // <--- Add this
use App\Http\Resources\MeetingResource; // <--- Add this
use App\Http\Resources\NoteResource;    // <--- Add this

class CompanyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'industry' => $this->industry,
            'site_url' => $this->site_url,
            'address' => $this->address,
            'phone' => $this->phone,
            
            // Counts (when loaded)
            'contacts_count' => $this->whenCounted('contacts', $this->contacts_count),
            'deals_count' => $this->whenCounted('deals', $this->deals_count),
            'meetings_count' => $this->whenCounted('meetings', $this->meetings_count),
            'notes_count' => $this->whenCounted('notes', $this->notes_count),
            
            // Relationships (loaded on demand)
            'contacts' => ContactResource::collection($this->whenLoaded('contacts')),
            'deals' => DealResource::collection($this->whenLoaded('deals')),
            'meetings' => MeetingResource::collection($this->whenLoaded('meetings')),
            'notes' => NoteResource::collection($this->whenLoaded('notes')),
            
            // Timestamps
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->when($this->deleted_at, $this->deleted_at?->toISOString()),
        ];
    }
}