<?php

namespace Database\Seeders;

use App\Models\Commodity;
use Illuminate\Database\Seeder;

class CommoditySeeder extends Seeder
{
    public function run(): void
    {
        if (Commodity::count() > 0) {
            return;
        }

        $commodities = [
            ['Ore', 'ORE', 100],
            ['Organics', 'ORG', 140],
            ['Equipment', 'EQP', 220],
            ['Spice', 'SPC', 350],
            ['Quantum Cores', 'QCR', 750],
        ];

        foreach ($commodities as [$name, $symbol, $price]) {
            Commodity::create([
                'name' => $name,
                'symbol' => $symbol,
                'base_price' => $price,
                'volatility' => rand(5, 25),
                'metadata' => [],
            ]);
        }
    }
}

