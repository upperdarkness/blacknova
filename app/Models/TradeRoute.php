<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TradeRoute extends Model
{
    use HasFactory;

    protected $fillable = [
        'player_id',
        'ship_id',
        'origin_sector_id',
        'destination_sector_id',
        'commodity_id',
        'batch_size',
        'priority',
        'auto_sell',
        'last_executed_at',
    ];

    protected $casts = [
        'auto_sell' => 'boolean',
        'last_executed_at' => 'datetime',
    ];

    public function player()
    {
        return $this->belongsTo(User::class, 'player_id');
    }

    public function ship()
    {
        return $this->belongsTo(Ship::class);
    }

    public function origin()
    {
        return $this->belongsTo(Sector::class, 'origin_sector_id');
    }

    public function destination()
    {
        return $this->belongsTo(Sector::class, 'destination_sector_id');
    }

    public function commodity()
    {
        return $this->belongsTo(Commodity::class);
    }
}

