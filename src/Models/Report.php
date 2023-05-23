<?php

namespace DMX\Clinspire\Report\Client\Models;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model as EloquentModel;
use DMX\Clinspire\Report\Client\Exceptions\FileToLargeException;
use DMX\Clinspire\Report\Client\Models\Concerns\HasAdditionalUUID;
use DMX\Clinspire\Report\Client\Exceptions\FilePermissionException;

/**
 * Class Report.
 *
 * @property int         $id
 * @property string      $uuid
 * @property string      $name
 * @property string      $language
 * @property string|null $language_version
 * @property array|null  $configuration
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

    /**
     * @return bool
     */
    public function isSqlReport(): bool
    {
        if ($this->language === self::LANG_SQL) {
            return true;
        }

        return false;
    }

    /**
     * @return bool
     */
    public function isRReport(): bool
    {
        if ($this->language === self::LANG_R) {
            return true;
        }

        return false;
    }

    /**
     * @return string|null
     */
    public function getSqlQuery(): ?string
    {
        if ($this->isSqlReport()) {
            return $this->configuration['sql'] ?? null;
        }

        return null;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Builder|EloquentModel|ReportJob|null
     */
    protected function getLastBuildJobAttribute(): ?ReportJob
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
     * Get the the last job associated with the report.
     */
    public function getLastJob()
    {
        return $this->hasOne(ReportJob::class)->where("report_id", "=", $this->id)->latest()->first();
    }

    /**
     * Get the last finished or failed (if not a build job) job associated with the report.
     *
     * @return \Illuminate\Database\Eloquent\Builder|EloquentModel|\Illuminate\Database\Eloquent\Relations\HasOne|object|null
     */
    public function getLastFinishedJob()
    {
        return $this->hasOne(ReportJob::class)
            ->where("report_id", "=", $this->id)
            ->where("status", "=", "finished")
            ->orWhere(function ($query){
                $query->where("status", "=", "failed")->where("type", "!=", "build");
            })
            ->latest()->first();
    }

    /**
     * Returns a flat array of model instance for dxForm in DMC.
     *
     * @return array
     */
    public function getFlatArray(): array
    {
        $common = [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'name' => $this->name,
            'language' => $this->language,
            'language_version' => $this->language_version,
            'public' => $this->public,
            'active' => $this->active,
            'status' => $this->status,
            'updated_at' => $this->updated_at,
        ];

        if ($this->isSqlReport()) {
            return array_merge(
                $common,
                [
                    'sql' => $this->configuration['sql'] ?? null,
                    'comment' => $this->configuration['comment'] ?? null,
                    'rowKeys' => Arr::wrap($this->configuration['rowKeys'] ?? null),
                    'changeSQL' => $this->configuration['changeSQL'] ?? false,
                ]
            );
        }

        if ($this->isRReport()) {
            return array_merge(
                $common,
                // j.moser: added because of "PHP Notice:  Undefined index:" when dispatching reports in report center
                [
                    'comment' => $this->configuration['comment'] ?? null,
                    'script' => [$this->configuration['file_name']] ?? [],
                    'outputType' => $this->configuration['output_type'] ?? null,
                    'selectedPackages' => $this->configuration['selectedPackage'] ?? [],
                    'uploadPackage' => $this->configuration['uploadPackage'] ?? [],
                ]
            );
        }

        return $common;
    }

    /**
     * @param array  $files
     * @param array  $allowedFileSizes
     * @param string $scriptsPath
     * @param array  $configuration
     *
     * @return array
     *
     * @throws FilePermissionException
     * @throws FileToLargeException
     */
    public function handleFileUpload(array $files, array $allowedFileSizes, string $scriptsPath, array $configuration): array
    {
        foreach ($files as $type => $file) {
            // check file size
            // cannot be checked in front-end because that doesn't work with onSubmit
            if ($file['size'] > $allowedFileSizes[$type]) {
                throw new FileToLargeException("File exceeds the maximum size of $allowedFileSizes[$type].");
            }

            $targetFile = $scriptsPath . '/' . basename($file['name']);

            // Check if file already exists
            if (file_exists($targetFile)) {
                // delete existing file
                unlink($targetFile);
            }

            // copy files to target location
            if (move_uploaded_file($file['tmp_name'], $targetFile) === false) {
                throw new FilePermissionException('File could not be moved.');
            }
            chmod($targetFile, 0777);

            switch ($type) {
                case 'script':
                    $configuration['file_name'] = $file['name'];
                    break;
// (DKMSCOBI-378) Update R-Service: use renv: removing ui-elements for renv adaptations! j.moser
                /*                case 'uploadPackage':
                                    $configuration['packages']['source'] = [$file['name']];
                                    break;*/
                default:
                    break;
            }
        }

        return $configuration;
    }
}
