<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShipBlueprint extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'class',
        'hull',
        'shields',
        'attack',
        'defense',
        'cargo',
        'fuel',
        'crew',
        'build_time',
        'build_cost',
        'abilities',
    ];

    protected $casts = [
        'abilities' => 'array',
    ];

    public function ships()
    {
        return $this->hasMany(Ship::class, 'blueprint_id');
    }
}

