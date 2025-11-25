<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sector extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'x',
        'y',
        'z',
        'security_level',
        'has_starbase',
        'anomalies',
    ];

    protected $casts = [
        'has_starbase' => 'boolean',
        'anomalies' => 'array',
    ];

    public function planets()
    {
        return $this->hasMany(Planet::class);
    }

    public function ships()
    {
        return $this->hasMany(Ship::class);
    }

    public function wormholesFrom()
    {
        return $this->hasMany(Wormhole::class, 'from_sector_id');
    }

    public function wormholesTo()
    {
        return $this->hasMany(Wormhole::class, 'to_sector_id');
    }
}

