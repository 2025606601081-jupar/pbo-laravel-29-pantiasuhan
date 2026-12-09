<?php

namespace App\Models;

use App\Traits\AuditableActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LogisticsItem extends Model
{
    use AuditableActivity;

    protected $fillable = ['name', 'category', 'unit', 'quantity', 'low_stock_threshold', 'expires_at'];

    protected function casts(): array
    {
        return ['expires_at' => 'date'];
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(LogisticsDistribution::class);
    }
}
