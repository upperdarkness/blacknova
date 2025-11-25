<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasRoles;
    use Notifiable;

    protected $fillable = [
        'name',
        'handle',
        'email',
        'timezone',
        'preferred_language',
        'home_sector_id',
        'credits',
        'experience',
        'level',
        'reputation',
        'faction',
        'settings',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'credits' => 'integer',
        'experience' => 'integer',
        'level' => 'integer',
        'reputation' => 'integer',
        'settings' => 'array',
        'password' => 'hashed',
    ];

    public function ships()
    {
        return $this->hasMany(Ship::class);
    }

    public function alliances()
    {
        return $this->belongsToMany(Alliance::class, 'alliance_members')
            ->withPivot(['role'])
            ->withTimestamps();
    }

    public function tradeRoutes()
    {
        return $this->hasMany(TradeRoute::class);
    }

    public function planets()
    {
        return $this->hasMany(Planet::class, 'owner_id');
    }

    public function homeSector()
    {
        return $this->belongsTo(Sector::class, 'home_sector_id');
    }

    public function notifications()
    {
        return $this->hasMany(PlayerNotification::class, 'player_id');
    }

    public function scopeWithIntel($query)
    {
        return $query->select([
            'id',
            'handle',
            'level',
            'reputation',
            'faction',
        ]);
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->handle ?? $this->name ?? 'Unknown Pilot';
    }
}
