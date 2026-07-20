<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

trait Auditable
{
    protected static function bootAuditable(): void
    {
        static::created(function (Model $model): void {
            AuditLog::record(class_basename($model).'.created', $model, ['after' => $model->getAttributes()]);
        });

        static::updated(function (Model $model): void {
            AuditLog::record(class_basename($model).'.updated', $model, [
                'before' => $model->getOriginal(),
                'after' => $model->getChanges(),
            ]);
        });

        static::deleted(function (Model $model): void {
            AuditLog::record(class_basename($model).'.deleted', $model);
        });
    }
}
