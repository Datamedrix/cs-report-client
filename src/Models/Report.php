<?php

namespace DMX\Clinspire\Report\Client\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use DMX\Clinspire\Report\Client\Models\Concerns\HasAdditionalUUID;

/**
 * Class Report.
 *
 * @property int                    $id
 * @property string                 $uuid
 * @property string                 $name
 * @property string                 $language
 * @property string                 $language_version
 * @property array                  $configuration
 * @property bool                   $active
 * @property Carbon                 $created_at
 * @property int                    $created_by
 * @property Carbon|null            $updated_at
 * @property int|null               $updated_by
 * @property Collection|ReportJob[] $jobs
 */
class Report extends EloquentModel
{
    use HasAdditionalUUID;

    const LANG_R = 'R';

    const OUTPUT_CSV = 'csv';
    const OUTPUT_PDF = 'pdf';
    const OUTPUT_HTML = 'html';

    const availableOutputTypes = [
        self::OUTPUT_CSV,
        self::OUTPUT_PDF,
        self::OUTPUT_HTML,
    ];

    /**
     * {@inheritdoc}
     */
    protected $table = 'tblreports';

    /**
     * {@inheritdoc}
     */
    protected $casts = [
        'id' => 'integer',
        'uuid' => 'string',
        'name' => 'string',
        'language' => 'string',
        'language_version' => 'string',
        'configuration' => 'json',
        'active' => 'bool',
        'created_by' => 'int',
        'updated_by' => 'int',
    ];

    /**
     * {@inheritdoc}
     */
    public $timestamps = true;

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function jobs()
    {
        return $this->hasMany(ReportJob::class);
    }
}
