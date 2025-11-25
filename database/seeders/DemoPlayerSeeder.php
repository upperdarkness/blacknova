<?php

namespace Database\Seeders;

use App\Models\Sector;
use App\Models\Ship;
use App\Models\ShipBlueprint;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoPlayerSeeder extends Seeder
{
    public function run(): void
    {
        if (User::where('handle', 'captain')->exists()) {
            return;
        }

        $sector = Sector::first();
        $blueprint = ShipBlueprint::first();

        $player = User::create([
            'name' => 'Captain Nova',
            'handle' => 'captain',
            'email' => 'captain@example.com',
            'password' => Hash::make('password'),
            'home_sector_id' => $sector?->id,
            'credits' => 5000,
        ]);

        if ($blueprint) {
            Ship::create([
                'owner_id' => $player->id,
                'blueprint_id' => $blueprint->id,
                'sector_id' => $sector?->id,
                'name' => 'ISS Dawn',
                'status' => 'idle',
                'current_hull' => $blueprint->hull,
                'current_shields' => $blueprint->shields,
                'current_fuel' => $blueprint->fuel,
            ]);
        }
    }
}

