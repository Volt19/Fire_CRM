<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\UserResource;

class NoteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'author_id' => $this->author_id,
            'template_name' => $this->template_name,
            'content' => $this->content,
            'excerpt' => $this->when($this->content, function () {
                return substr(strip_tags($this->content), 0, 100) . '...';
            }),
            
            // Relationships
            'company' => new CompanyResource($this->whenLoaded('company')),
            'author' => new UserResource($this->whenLoaded('author')),
            'meetings' => MeetingResource::collection($this->whenLoaded('meetings')),
            
            // Timestamps
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->when($this->deleted_at, $this->deleted_at?->toISOString()),
        ];
    }
}