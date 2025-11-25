<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarketOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'player_id',
        'sector_id',
        'commodity_id',
        'type',
        'quantity',
        'price',
        'filled_quantity',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function player()
    {
        return $this->belongsTo(User::class, 'player_id');
    }

    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }

    public function commodity()
    {
        return $this->belongsTo(Commodity::class);
    }

    public function scopeOpen($query)
    {
        return $query->where('is_active', true);
    }
}

