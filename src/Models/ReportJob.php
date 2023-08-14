<?php

declare(strict_types=1);

namespace DMX\Clinspire\Report\Client\Models;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use DMX\Clinspire\Report\Client\Websocket\Request;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use DMX\Clinspire\Report\Client\Models\Concerns\HasAdditionalUUID;

/**
 * Class ReportJob.
 *
 * @property int         $id
 * @property string      $uuid
 * @property int|null    $report_id
 * @property int|null    $institute_id
 * @property string      $type
 * @property string      $status
 * @property bool        $async
 * @property array|null  $request
 * @property array|null  $response
 * @property string|null $messages
 * @property Carbon      $created_at
 * @property int         $created_by
 * @property Carbon|null $updated_at
 * @property int|null    $updated_by
 * @property Carbon|null $started_at
 * @property Carbon|null $finished_at
 * @property-read Report|null $report
 *
 * Methods
 *
 * @method static ReportJob|null                                       find(int $id, array $columns = ['*'])
 * @method static ReportJob                                            findOrFail(int $id, array $columns = ['*'])
 * @method static ReportJob                                            findOrNew(int $id, array $columns = ['*'])
 * @method static \Illuminate\Database\Eloquent\Collection|ReportJob[] findMany(\Illuminate\Contracts\Support\Arrayable|array $ids, array $columns = ['*'])
 * @method static ReportJob                                            firstOrNew(array $attributes, array $values = [])
 * @method static ReportJob                                            firstOrCreate(array $attributes, array $values = [])
 * @method static ReportJob                                            firstOrFail(array $columns = ['*'])
 * @method static ReportJob                                            firstOr(array $columns = ['*'], \Closure $callback = null)
 * @method static ReportJob                                            updateOrCreate(array $attributes, array $values = [])
 */
class ReportJob extends EloquentModel
{
    use HasAdditionalUUID;

    /**
     * {@inheritdoc}
     */
    protected $table = 'report_jobs';

    public const STATUS_UNKNOWN = 'unknown';
    public const STATUS_CREATED = 'created';
    public const STATUS_QUEUED = 'queued';
    public const STATUS_RUNNING = 'running';
    public const STATUS_FINISHED = 'finished';
    public const STATUS_FAILED = 'failed';

    public const availableJobTypes = Request::availableJobTypes;

    /**
     * {@inheritdoc}
     */
    protected $casts = [
        'id' => 'integer',
        'uuid' => 'string',
        'report_id' => 'integer',
        'institute_id' => 'integer',
        'type' => 'string',
        'status' => 'string',
        'async' => 'boolean',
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
     * @var array
     */
    protected array $metaData = [];

    /**
     * @return BelongsTo
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    /**
     * @return string|null
     */
    public function getReportUuid(): ?string
    {
        if (!empty($this->report_id) && $this->report !== null) {
            return $this->report->uuid;
        }

        return null;
    }

    /**
     * @param array $metaData
     *
     * @return $this
     */
    public function setMetaData(array $metaData): self
    {
        $this->metaData = $metaData;

        return $this;
    }

    /**
     * @return array
     */
    public function getMetaData(): array
    {
        $reportMetaData = [];
        if (!empty($this->report_id) && $this->report !== null) {
            $reportMetaData = $this->report->getJobMetaData();
        }

        return array_merge(
            $reportMetaData,
            Arr::wrap($this->metaData)
        );
    }

    /**
     * Return object as array.
     *
     * @return array
     */
    public function getFlatArray(): array
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'report_id' => $this->report_id,
            'institute_id' => $this->institute_id,
            'type' => $this->type,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'created_by' => $this->created_by,
            'started_at' => $this->started_at,
            'finished_at' => $this->finished_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
