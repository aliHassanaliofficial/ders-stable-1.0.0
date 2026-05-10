<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AuditLog extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'doctor_id', 'event', 'auditable_type', 'auditable_id',
        'old_values', 'new_values', 'metadata', 'ip_address', 'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
            'metadata'   => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }

    // ── Immutability guards ───────────────────────────────────────────────────

    public function save(array $options = []): bool
    {
        if ($this->exists) {
            throw new \LogicException('AuditLog records are immutable and cannot be updated.');
        }
        return parent::save($options);
    }

    public function delete(): ?bool
    {
        throw new \LogicException('AuditLog records are immutable and cannot be deleted.');
    }
}
