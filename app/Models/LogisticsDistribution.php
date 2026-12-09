<?php

namespace App\Models;

use App\Traits\AuditableActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogisticsDistribution extends Model
{
    use AuditableActivity;

    protected $fillable = [
        'logistics_item_id', 'foster_child_id', 'user_id', 'quantity', 'distributed_at', 'notes',
    ];

    protected function casts(): array
    {
        return ['distributed_at' => 'date'];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(LogisticsItem::class, 'logistics_item_id');
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(FosterChild::class, 'foster_child_id');
    }
}
