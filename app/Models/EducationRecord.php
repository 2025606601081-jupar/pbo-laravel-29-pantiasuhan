<?php

namespace App\Models;

use App\Traits\AuditableActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EducationRecord extends Model
{
    use AuditableActivity;

    protected $fillable = ['foster_child_id', 'school_name', 'grade', 'academic_year', 'status', 'notes'];

    public function child(): BelongsTo
    {
        return $this->belongsTo(FosterChild::class, 'foster_child_id');
    }
}
