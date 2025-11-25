<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Alliance extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'founder_id',
        'motto',
        'doctrine',
    ];

    protected $casts = [
        'doctrine' => 'array',
    ];

    public static function booted(): void
    {
        static::creating(function ($alliance) {
            if (empty($alliance->slug)) {
                $alliance->slug = Str::slug($alliance->name);
            }
        });
    }

    public function founder()
    {
        return $this->belongsTo(User::class, 'founder_id');
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'alliance_members')
            ->withPivot('role', 'joined_at')
            ->withTimestamps();
    }
}

