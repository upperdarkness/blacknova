<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SectorResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'coordinates' => [
                'x' => $this->x,
                'y' => $this->y,
                'z' => $this->z,
            ],
            'security_level' => $this->security_level,
            'has_starbase' => $this->has_starbase,
            'anomalies' => $this->anomalies,
            'planets' => PlanetResource::collection($this->whenLoaded('planets')),
            'ships' => ShipResource::collection($this->whenLoaded('ships')),
        ];
    }
}

