<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'doctor_id', 'mrn', 'name', 'date_of_birth', 'gender',
        'phone', 'blood_type', 'known_allergies', 'chronic_conditions',
        'national_id', 'address', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'is_active'     => 'boolean',
        ];
    }

    // ── Boot: auto-generate MRN ───────────────────────────────────────────────

    protected static function booted(): void
    {
        static::creating(function (Patient $patient) {
            if (empty($patient->mrn)) {
                $patient->mrn = static::generateMrn();
            }
        });
    }

    public static function generateMrn(): string
    {
        $year  = now()->format('Y');
        $count = static::withTrashed()->whereYear('created_at', $year)->count() + 1;
        return sprintf('MRN-%s-%05d', $year, $count);
    }

    // ── Relationships ─────────────────────────────────────────────────────────

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class)->latest('visited_at');
    }

    public function latestVisit(): HasOne
    {
        return $this->hasOne(Visit::class)->latestOfMany('visited_at');
    }

    public function completedVisits(): HasMany
    {
        return $this->hasMany(Visit::class)
            ->where('status', 'completed')
            ->latest('visited_at');
    }

    // ── Accessors ─────────────────────────────────────────────────────────────

    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth?->age;
    }

    public function hasAllergies(): bool
    {
        return ! empty(trim($this->known_allergies ?? ''));
    }

    // ── Scopes ────────────────────────────────────────────────────────────────

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function scopeSearch(Builder $q, string $term): Builder
    {
        return $q->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
              ->orWhere('mrn', 'like', "%{$term}%")
              ->orWhere('phone', 'like', "%{$term}%");
        });
    }
}
