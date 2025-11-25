<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MarketOrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'quantity' => $this->quantity,
            'filled_quantity' => $this->filled_quantity,
            'price' => $this->price,
            'is_active' => $this->is_active,
            'commodity' => $this->commodity?->only(['id', 'name', 'symbol']),
            'sector' => $this->sector?->only(['id', 'name']),
            'player' => $this->player?->only(['id', 'handle']),
            'created_at' => $this->created_at,
        ];
    }
}

