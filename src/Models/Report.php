<?php

namespace DMX\Clinspire\Report\Client\Models;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use DMX\Clinspire\Report\Client\Models\Concerns\HasAdditionalUUID;

/**
 * Class Report.
 *
 * @property int         $id
 * @property string      $uuid
 * @property string      $name
 * @property string      $language
 * @property string      $language_version
 * @property array       $configuration
 * @property string      $status
 * @property bool        $active
 * @property bool        $public
 * @property string|null $messages
 * @property int|null    $last_build_job_id
 * @property Carbon      $created_at
 * @property int         $created_by
 * @property Carbon|null $updated_at
 * @property int|null    $updated_by
 * @property-read Collection|ReportJob[] $jobs
 * @property-read ReportJob|null         $lastBuildJob
 *
 * Methods
 *
 * @method static Report|null find(int $id, array $columns = ['*'])
 * @method static Report findOrFail(int $id, array $columns = ['*'])
 * @method static Report findOrNew(int $id, array $columns = ['*'])
 * @method static Collection|Report[] findMany(Arrayable|array $ids, array $columns = ['*'])
 * @method static Report firstOrNew(array $attributes, array $values = [])
 * @method static Report firstOrCreate(array $attributes, array $values = [])
 * @method static Report firstOrFail(array $columns = ['*'])
 * @method static Report firstOr(array $columns = ['*'], \Closure $callback = null)
 * @method static Report updateOrCreate(array $attributes, array $values = [])
 */
class Report extends EloquentModel
{
    use HasAdditionalUUID;

    const STATUS_DRAFT = 'draft';
    const STATUS_PREPARED = 'prepared';
    const STATUS_BUILDING = 'building';
    const STATUS_READY = 'ready';
    const STATUS_FAILED = 'failed';

    const LANG_R = 'R';
    const LANG_SQL = 'SQL';

    const OUTPUT_CSV = 'csv';
    const OUTPUT_PDF = 'pdf';
    const OUTPUT_HTML = 'html';
    const OUTPUT_ZIP = 'zip';

    const availableOutputTypes = [
        self::OUTPUT_CSV,
        self::OUTPUT_PDF,
        self::OUTPUT_HTML,
        self::OUTPUT_ZIP,
    ];

    /**
     * {@inheritdoc}
     */
    protected $table = 'reports';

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
        'status' => 'string',
        'active' => 'bool',
        'public' => 'bool',
        'messages' => 'string',
        'last_build_job_id' => 'int',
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
    public function jobs(): HasMany
    {
        return $this->hasMany(ReportJob::class);
    }

    /**
     * @return array
     */
    public function getJobMetaData(): array
    {
        return array_merge(
            Arr::wrap($this->configuration),
            [
                'language' => $this->language,
                'language_version' => $this->language_version,
            ]
        );
    }

    public function isSqlReport()
    {
        if ($this->language === 'SQL') {
            return true;
        }

        return false;
    }

    public function getSqlQuery()
    {
        if ($this->isSqlReport()) {
            return $this->configuration['sql'];
        }

        return null;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Builder|EloquentModel|ReportJob|null
     */
    protected function getLastBuildJobAttribute()
    {
        if (empty($this->last_build_job_id)) {
            return null;
        }

        /*return ReportJob::query()
            ->where('report_id', '=', $this->id)
            ->where('type', '=', Request::JOB_TYPE_BUILD)
            ->where('status', '=', ReportJob::STATUS_FINISHED)
            ->orderBy('created_at', 'desc')
            ->first()
        ;*/

        return ReportJob::find($this->last_build_job_id);
    }

    /**
     * returns a flat array of model instance for dxForm in DMC (SQL Report only).
     *
     * @return array
     */
    public function getFlatArray(): array
    {
        $cnf = $this->configuration;
        if ($this->isSqlReport()) {
            return [
                'id' => $this->id,
                'uuid' => $this->uuid,
                'name' => $this->name,
                'language' => $this->language,
                'active' => $this->active,
                'public' => $this->public,
                'status' => $this->status,
                'created_at' => $this->created_at,
                'updated_at' => $this->updated_at,
                'sql' => $cnf['sql'],
                'comment' => $cnf['comment'],
                'rowKeys' => $cnf['rowKeys'],
                'changeSQL' => $cnf['changeSQL'],
            ];
        }

        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'name' => $this->name,
            'language' => $this->language,
            'language_version' => $this->language_version,
            'comment' => $this->configuration['comment'],
            'active' => $this->active,
            'public' => $this->public,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'script' => $cnf['file_name'],
            'outputType' => $cnf['output_type'],
            'github_pkgs' => $cnf['packages']['github'],
            'cran_pkgs' => $cnf['packages']['cran'],
            'bioconductor_pkgs' => $cnf['packages']['bioconductor'],
            'source_pkgs' => $cnf['packages']['source'],
            'uploadPackage' => [],
            'selectedPackages' => $this->configuration['packages'] ? $this->configuration['packages'] : [],
        ];
    }
}
