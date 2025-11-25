<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commodity extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'symbol',
        'base_price',
        'volatility',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function marketOrders()
    {
        return $this->hasMany(MarketOrder::class);
    }
}

