<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResearchProject extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'tier',
        'cost',
        'duration',
        'effects',
    ];

    protected $casts = [
        'effects' => 'array',
    ];

    public function players()
    {
        return $this->belongsToMany(User::class, 'player_research')
            ->withPivot(['status', 'progress', 'completed_at'])
            ->withTimestamps();
    }
}

