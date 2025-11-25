<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PlanetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'type' => $this->type,
            'population' => $this->population,
            'defense_rating' => $this->defense_rating,
            'production_rate' => $this->production_rate,
            'resources' => $this->resources,
            'owner' => $this->owner?->only(['id', 'handle']),
        ];
    }
}

