<?php

namespace App\Enums;

enum PlanetType: string
{
    case Terran = 'terran';
    case Desert = 'desert';
    case Ice = 'ice';
    case GasGiant = 'gas_giant';
    case Oceanic = 'oceanic';
    case Volcanic = 'volcanic';
}

