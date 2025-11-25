<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Planet extends Model
{
    use HasFactory;

    protected $fillable = [
        'sector_id',
        'owner_id',
        'name',
        'type',
        'population',
        'defense_rating',
        'production_rate',
        'resources',
        'queue',
    ];

    protected $casts = [
        'population' => 'integer',
        'defense_rating' => 'integer',
        'production_rate' => 'integer',
        'resources' => 'array',
        'queue' => 'array',
    ];

    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}

