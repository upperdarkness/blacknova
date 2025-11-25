<?php

namespace App\Enums;

enum EventType: string
{
    case Combat = 'combat';
    case Trade = 'trade';
    case Discovery = 'discovery';
    case Colonisation = 'colonisation';
    case Research = 'research';
    case Notification = 'notification';
}

