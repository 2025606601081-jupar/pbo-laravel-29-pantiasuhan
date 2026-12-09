<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

trait AuditableActivity
{
    public static function bootAuditableActivity(): void
    {
        foreach (['created', 'updated', 'deleted'] as $event) {
            static::registerModelEvent($event, function (Model $model) use ($event): void {
                ActivityLog::query()->create([
                    'user_id' => auth()->id(),
                    'subject_type' => $model::class,
                    'subject_id' => $model->getKey(),
                    'action' => $event,
                    'description' => class_basename($model).' '.$event,
                ]);
            });
        }
    }
}
