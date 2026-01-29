<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'order_index' => $this->order_index,
            'is_final' => $this->isFinal(),
            
            // Relationships
            'deal_stages' => DealStageResource::collection($this->whenLoaded('dealStages')),
            'deals' => DealResource::collection($this->whenLoaded('deals')),
            
            // Timestamps
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->when($this->deleted_at, $this->deleted_at?->toISOString()),
        ];
    }
}