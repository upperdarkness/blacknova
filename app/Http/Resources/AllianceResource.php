<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AllianceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'motto' => $this->motto,
            'founder' => $this->founder?->only(['id', 'handle']),
            'members' => $this->whenLoaded('members', fn () => $this->members->map(function ($member) {
                return [
                    'id' => $member->id,
                    'handle' => $member->handle,
                    'role' => $member->pivot->role ?? 'pilot',
                ];
            })),
        ];
    }
}

