<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlayerResearch extends Model
{
    use HasFactory;

    protected $fillable = [
        'player_id',
        'research_project_id',
        'status',
        'progress',
        'completed_at',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
    ];

    public function player()
    {
        return $this->belongsTo(User::class, 'player_id');
    }

    public function project()
    {
        return $this->belongsTo(ResearchProject::class, 'research_project_id');
    }
}

