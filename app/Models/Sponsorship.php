<?php

namespace App\Models;

use App\Traits\AuditableActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sponsorship extends Model
{
    use AuditableActivity;

    protected $fillable = ['sponsor_id', 'foster_child_id', 'amount', 'frequency', 'next_due_date', 'is_active'];

    protected function casts(): array
    {
        return [
            'next_due_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function sponsor(): BelongsTo
    {
        return $this->belongsTo(Sponsor::class);
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(FosterChild::class, 'foster_child_id');
    }
}
