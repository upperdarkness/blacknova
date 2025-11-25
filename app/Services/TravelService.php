<?php

namespace App\Services;

use App\Enums\ShipStatus;
use App\Models\Sector;
use App\Models\Ship;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TravelService
{
    public function moveShip(Ship $ship, Sector $destination): Ship
    {
        if ($ship->status === ShipStatus::Destroyed) {
            throw ValidationException::withMessages([
                'ship' => 'Destroyed ships cannot move.',
            ]);
        }

        $distance = $this->distance($ship->sector, $destination);

        if ($distance > config('game.travel.max_warp_distance')) {
            throw ValidationException::withMessages([
                'destination' => 'Destination is out of warp range.',
            ]);
        }

        $fuelCost = $this->fuelCost($distance);

        if ($ship->current_fuel < $fuelCost) {
            throw ValidationException::withMessages([
                'fuel' => 'Insufficient fuel.',
            ]);
        }

        return DB::transaction(function () use ($ship, $destination, $fuelCost) {
            $ship->update([
                'sector_id' => $destination->id,
                'current_fuel' => $ship->current_fuel - $fuelCost,
                'status' => ShipStatus::Traveling,
                'last_order_at' => now(),
            ]);

            return $ship->refresh();
        });
    }

    public function fuelCost(int $distance): int
    {
        return config('game.travel.base_warp_cost') * max(1, $distance);
    }

    public function distance(?Sector $origin, Sector $destination): int
    {
        if (!$origin) {
            return 0;
        }

        $dx = $origin->x - $destination->x;
        $dy = $origin->y - $destination->y;
        $dz = $origin->z - $destination->z;

        return (int) ceil(sqrt($dx ** 2 + $dy ** 2 + $dz ** 2));
    }
}

