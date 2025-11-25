<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wormhole extends Model
{
    use HasFactory;

    protected $fillable = [
        'from_sector_id',
        'to_sector_id',
        'stability',
        'bidirectional',
    ];

    protected $casts = [
        'bidirectional' => 'boolean',
    ];

    public function fromSector()
    {
        return $this->belongsTo(Sector::class, 'from_sector_id');
    }

    public function toSector()
    {
        return $this->belongsTo(Sector::class, 'to_sector_id');
    }
}

