<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Doctor extends Authenticatable
{
    protected $fillable = [
        'name', 'email', 'password', 'specialization',
        'clinic_name', 'clinic_id', 'has_xray',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'has_xray'  => 'boolean',
            'password'  => 'hashed',
        ];
    }

    // ── Relationships ─────────────────────────────────────────────────────────

    public function patients(): HasMany
    {
        return $this->hasMany(Patient::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class)->latest('visited_at');
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    public function getInitialsAttribute(): string
    {
        return strtoupper(
            collect(explode(' ', $this->name))
                ->map(fn($w) => substr($w, 0, 1))
                ->take(2)
                ->implode('')
        );
    }
}
