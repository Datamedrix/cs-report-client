<?php

declare(strict_types=1);

namespace DMX\Clinspire\Report\Client\Models\Concerns;

use Ramsey\Uuid\Uuid;
use Illuminate\Database\Eloquent\Model as EloquentModel;

trait HasAdditionalUUID
{
    /**
     * The trait's boot method.
     *
     * This method will be called within the eloquent model booting life-circle.
     *
     * @throws \Exception If no new uuid in v4 could be generated.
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
