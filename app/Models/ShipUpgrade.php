<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShipUpgrade extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slot',
        'cost',
        'effects',
    ];

    protected $casts = [
        'effects' => 'array',
    ];

    public function ships()
    {
        return $this->belongsToMany(Ship::class)
            ->withPivot('metadata')
            ->withTimestamps();
    }
}

