<?php

namespace App\Models;

use App\Traits\AuditableActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HealthRecord extends Model
{
    use AuditableActivity;

    protected $fillable = [
        'foster_child_id', 'recorded_at', 'weight_kg', 'height_cm', 'vaccinations_complete', 'medical_priority', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'recorded_at' => 'date',
            'vaccinations_complete' => 'boolean',
        ];
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(FosterChild::class, 'foster_child_id');
    }
}
