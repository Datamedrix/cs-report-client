<?php

namespace DMX\Clinspire\Report\Client\Models\Concerns;

use Ramsey\Uuid\Uuid;
use DMX\Clinspire\Report\Client\Models\Report;

trait HasAdditionalUUID
{
    /**
     * The trait's boot method.
     *
     * This method will be called within the eloquent model booting life-circle.
     */
    public static function bootHasAdditionalUUID()
    {
        static::creating(function (Report $model) {
            if (empty($model->uuid)) {
                $model->uuid = Uuid::uuid4();
            }
        });
    }
}
