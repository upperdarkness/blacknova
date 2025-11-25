<?php

namespace Database\Seeders;

use App\Models\ShipBlueprint;
use Illuminate\Database\Seeder;

class BlueprintSeeder extends Seeder
{
    public function run(): void
    {
        if (ShipBlueprint::count() > 0) {
            return;
        }

        $blueprints = [
            [
                'name' => 'Scout Mk I',
                'class' => 'scout',
                'hull' => 120,
                'shields' => 80,
                'attack' => 40,
                'defense' => 30,
                'cargo' => 60,
                'fuel' => 200,
                'crew' => 6,
                'build_time' => 2,
                'build_cost' => 500,
                'abilities' => ['scanner' => 2],
            ],
            [
                'name' => 'Trader Mk II',
                'class' => 'freighter',
                'hull' => 220,
                'shields' => 150,
                'attack' => 30,
                'defense' => 50,
                'cargo' => 320,
                'fuel' => 180,
                'crew' => 18,
                'build_time' => 4,
                'build_cost' => 1200,
                'abilities' => ['trade_bonus' => 0.05],
            ],
            [
                'name' => 'Destroyer Mk III',
                'class' => 'warship',
                'hull' => 450,
                'shields' => 400,
                'attack' => 300,
                'defense' => 260,
                'cargo' => 80,
                'fuel' => 150,
                'crew' => 40,
                'build_time' => 6,
                'build_cost' => 2200,
                'abilities' => ['first_strike' => true],
            ],
        ];

        foreach ($blueprints as $blueprint) {
            ShipBlueprint::create($blueprint);
        }
    }
}

