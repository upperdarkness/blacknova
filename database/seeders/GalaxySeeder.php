<?php

namespace Database\Seeders;

use App\Models\Planet;
use App\Models\Sector;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GalaxySeeder extends Seeder
{
    public function run(): void
    {
        if (Sector::count() > 0) {
            return;
        }

        $sectors = collect(range(1, 40))->map(function ($index) {
            return Sector::create([
                'name' => 'Sector '.$index,
                'x' => rand(1, 50),
                'y' => rand(1, 50),
                'z' => rand(1, 50),
                'security_level' => rand(0, 4),
                'has_starbase' => rand(0, 10) > 8,
                'anomalies' => rand(0, 10) > 7 ? [['type' => 'nebula', 'intensity' => rand(1, 100)]] : null,
            ]);
        });

        $sectors->each(function (Sector $sector) {
            if (rand(0, 1)) {
                Planet::create([
                    'sector_id' => $sector->id,
                    'name' => 'Planet '.Str::upper(Str::random(3)),
                    'type' => collect(['terran', 'desert', 'ice', 'oceanic'])->random(),
                    'population' => rand(1_000_000, 100_000_000),
                    'defense_rating' => rand(0, 300),
                    'production_rate' => rand(50, 200),
                    'resources' => [
                        'ore' => rand(1_000, 10_000),
                        'organics' => rand(1_000, 10_000),
                    ],
                ]);
            }
        });
    }
}

