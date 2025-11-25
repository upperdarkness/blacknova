<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CombatReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'sector_id',
        'occurred_at',
        'attacker_snapshot',
        'defender_snapshot',
        'rounds',
        'spoils',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
        'attacker_snapshot' => 'array',
        'defender_snapshot' => 'array',
        'rounds' => 'array',
        'spoils' => 'array',
    ];

    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }
}

