<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CargoTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'ship_id',
        'commodity_id',
        'sector_id',
        'direction',
        'quantity',
        'price',
    ];

    public function ship()
    {
        return $this->belongsTo(Ship::class);
    }

    public function commodity()
    {
        return $this->belongsTo(Commodity::class);
    }

    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }
}

