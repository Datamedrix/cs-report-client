<?php

namespace DMX\Clinspire\Report\Client\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use DMX\Clinspire\Report\Client\Models\Concerns\HasAdditionalUUID;

/**
 * Class ReportJob.
 *
 * @property int         $id
 * @property string      $uuid
 * @property int         $report_id
 * @property Report      $report
 * @property string      $type
 * @property string      $state
 * @property array       $request
 * @property array|null  $response
 * @property string|null $messages
 * @property Carbon      $created_at
 * @property int         $created_by
 * @property Carbon|null $updated_at
 * @property int|null    $updated_by
 * @property Carbon|null $started_at
 * @property Carbon|null $finished_at
 */
class ReportJob extends EloquentModel
{
    use HasAdditionalUUID;

    /**
     * {@inheritdoc}
     */
    protected $table = 'tblreport_jobs';

    /**
     * {@inheritdoc}
     */
    protected $casts = [
        'id' => 'integer',
        'uuid' => 'string',
        'report_id' => 'integer',
        'type' => 'string',
        'state' => 'string',
        'request' => 'json',
        'response' => 'json',
        'messages' => 'string',
    ];

    /**
     * {@inheritdoc}
     */
    protected $dates = [
        'started_at',
        'finished_at',
    ];

    /**
     * {@inheritdoc}
     */
    public $timestamps = true;

    /**
     * @return BelongsTo
     */
    public function report()
    {
        return $this->belongsTo(Report::class);
    }
}
