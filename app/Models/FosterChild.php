<?php

namespace App\Models;

use App\Traits\AuditableActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FosterChild extends Model
{
    use AuditableActivity, HasFactory;

    protected $fillable = [
        'code', 'full_name', 'gender', 'birth_date', 'admission_date', 'status', 'monthly_need', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'admission_date' => 'date',
        ];
    }

    public function educationRecords(): HasMany
    {
        return $this->hasMany(EducationRecord::class);
    }

    public function healthRecords(): HasMany
    {
        return $this->hasMany(HealthRecord::class);
    }

    public function sponsorships(): HasMany
    {
        return $this->hasMany(Sponsorship::class);
    }

    public function logisticsDistributions(): HasMany
    {
        return $this->hasMany(LogisticsDistribution::class);
    }
}
