<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Referral extends Model
{
    protected $fillable = [
        'visit_id', 'type', 'description', 'destination', 'status', 'result_notes',
    ];

    public function visit(): BelongsTo
    {
        return $this->belongsTo(Visit::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'lab'       => 'Lab Test',
            'imaging'   => 'Imaging / Scan',
            'xray'      => 'X-Ray',
            'specialist'=> 'Specialist Referral',
            default     => 'Other',
        };
    }

    public function getTypeIconAttribute(): string
    {
        return match ($this->type) {
            'lab'       => '🧪',
            'imaging'   => '🔬',
            'xray'      => '🦴',
            'specialist'=> '👨‍⚕️',
            default     => '📋',
        };
    }
}
