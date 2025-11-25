<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TradeRouteResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'batch_size' => $this->batch_size,
            'priority' => $this->priority,
            'auto_sell' => $this->auto_sell,
            'last_executed_at' => $this->last_executed_at,
            'ship' => $this->ship?->only(['id', 'name']),
            'origin' => $this->origin?->only(['id', 'name']),
            'destination' => $this->destination?->only(['id', 'name']),
            'commodity' => $this->commodity?->only(['id', 'name', 'symbol']),
        ];
    }
}

