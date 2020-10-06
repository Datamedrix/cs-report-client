<?php

namespace DMX\Clinspire\Report\Client\Models\Concerns;

use Ramsey\Uuid\Uuid;
use Illuminate\Database\Eloquent\Model as EloquentModel;

trait HasAdditionalUUID
{
    /**
     * The trait's boot method.
     *
     * This method will be called within the eloquent model booting life-circle.
     */
    public static function bootHasAdditionalUUID(): void
    {
        static::creating(function (EloquentModel $model) {
            if (empty($model->uuid)) {
                $model->uuid = Uuid::uuid4();
            }
        });
    }
}
