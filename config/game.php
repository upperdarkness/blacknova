<?php

return [
    'tick_length' => env('GAME_TICK_SECONDS', 300),
    'max_sectors' => env('GAME_MAX_SECTOR', 5000),
    'starting_credits' => env('GAME_STARTING_CREDITS', 2500),
    'max_trade_routes' => 12,
    'max_ships' => 25,

    'travel' => [
        'base_warp_cost' => 5,
        'max_warp_distance' => 6,
        'wormhole_penalty' => 2,
    ],

    'combat' => [
        'crit_multiplier' => 1.5,
        'shield_regen_per_tick' => 0.05,
        'hull_repair_cost' => 15,
        'flee_threshold' => 0.2,
    ],

    'economy' => [
        'tax_rate' => 0.03,
        'market_fee' => 0.01,
        'volatility_decay' => 0.15,
        'max_manifest_slots' => 6,
    ],

    'research' => [
        'max_active_projects' => 3,
        'instant_finish_credit_cost' => 750,
    ],
];

