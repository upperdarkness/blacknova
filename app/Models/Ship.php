<?php

namespace App\Models;

use App\Enums\ShipStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ship extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'blueprint_id',
        'sector_id',
        'name',
        'status',
        'current_hull',
        'current_shields',
        'current_fuel',
        'manifest',
        'applied_upgrades',
        'last_order_at',
    ];

    protected $casts = [
        'status' => ShipStatus::class,
        'manifest' => 'array',
        'applied_upgrades' => 'array',
        'last_order_at' => 'datetime',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function blueprint()
    {
        return $this->belongsTo(ShipBlueprint::class, 'blueprint_id');
    }

    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }

    public function upgrades()
    {
        return $this->belongsToMany(ShipUpgrade::class)
            ->withPivot('metadata')
            ->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->whereNot('status', 'destroyed');
    }
}

