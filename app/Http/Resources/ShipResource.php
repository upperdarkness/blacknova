<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShipResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'status' => $this->status instanceof \BackedEnum ? $this->status->value : $this->status,
            'current_hull' => $this->current_hull,
            'current_shields' => $this->current_shields,
            'current_fuel' => $this->current_fuel,
            'manifest' => $this->manifest,
            'owner' => $this->owner?->only(['id', 'handle']),
            'sector' => $this->sector?->only(['id', 'name']),
            'blueprint' => $this->blueprint?->only(['name', 'class', 'attack', 'defense', 'cargo']),
        ];
    }
}

