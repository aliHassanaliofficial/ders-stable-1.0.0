<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Visit extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'patient_id', 'doctor_id', 'visited_at',
        'chief_complaint', 'diagnosis', 'clinical_notes',
        'follow_up_date', 'is_follow_up', 'status',
    ];

    protected function casts(): array
    {
        return [
            'visited_at'     => 'datetime',
            'follow_up_date' => 'date',
            'is_follow_up'   => 'boolean',
        ];
    }

    // ── Relationships ─────────────────────────────────────────────────────────

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function medications(): HasMany
    {
        return $this->hasMany(Medication::class)->orderBy('sort_order');
    }

    public function referrals(): HasMany
    {
        return $this->hasMany(Referral::class)->latest();
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class)->latest();
    }

    // ── Scopes ────────────────────────────────────────────────────────────────

    public function scopeCompleted(Builder $q): Builder
    {
        return $q->where('status', 'completed');
    }

    public function scopePendingResults(Builder $q): Builder
    {
        return $q->where('status', 'pending_results');
    }

    public function scopeOpen(Builder $q): Builder
    {
        return $q->where('status', 'open');
    }

    public function scopeForDoctor(Builder $q, int $doctorId): Builder
    {
        return $q->where('doctor_id', $doctorId);
    }

    // ── Helpers ───────────────────────────────────────────────────────────────

    public function isEditable(): bool
    {
        return in_array($this->status, ['open', 'pending_results']);
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'completed'      => 'green',
            'pending_results'=> 'yellow',
            'open'           => 'blue',
            default          => 'gray',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'completed'      => 'Completed',
            'pending_results'=> 'Pending Results',
            'open'           => 'Open',
            default          => ucfirst($this->status),
        };
    }
}
