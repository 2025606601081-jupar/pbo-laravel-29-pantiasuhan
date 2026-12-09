<?php

namespace App\Models;

use App\Traits\AuditableActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sponsor extends Model
{
    use AuditableActivity;

    protected $fillable = ['name', 'email', 'phone', 'address'];

    public function sponsorships(): HasMany
    {
        return $this->hasMany(Sponsorship::class);
    }
}
