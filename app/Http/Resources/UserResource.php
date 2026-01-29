<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'email_verified_at' => $this->email_verified_at?->toISOString(),
            'is_admin' => $this->isAdmin(),
            'is_manager' => $this->isManager(),
            'is_sales' => $this->isSales(),
            
            // Stats (optional)
            'stats' => $this->when($request->has('with_stats'), [
                'deals_count' => $this->deals()->count(),
                'meetings_count' => $this->meetings()->count(),
                'notes_count' => $this->notes()->count(),
            ]),
            
            // Relationships (only include minimal info to avoid recursion)
            'deals' => $this->whenLoaded('deals', function () {
                return $this->deals->map(function ($deal) {
                    return [
                        'id' => $deal->id,
                        'title' => $deal->title,
                        'value' => $deal->value,
                        'status' => $deal->status,
                    ];
                });
            }),
            
            // Timestamps
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->when($this->deleted_at, $this->deleted_at?->toISOString()),
        ];
    }
}