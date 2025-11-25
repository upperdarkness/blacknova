<?php

namespace App\Enums;

enum ShipStatus: string
{
    case Idle = 'idle';
    case Traveling = 'traveling';
    case InCombat = 'in_combat';
    case Destroyed = 'destroyed';
    case Repairing = 'repairing';
}

