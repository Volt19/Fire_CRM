<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\UserResource;

class DealStageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'deal_id' => $this->deal_id,
            'stage_id' => $this->stage_id,
            'changed_by' => $this->changed_by,
            'changed_at' => $this->changed_at?->toISOString(),
            'note' => $this->note,
            
            // Relationships
            'deal' => new DealResource($this->whenLoaded('deal')),
            'stage' => new StageResource($this->whenLoaded('stage')),
            'changer' => new UserResource($this->whenLoaded('changedBy')),
        ];
    }
}