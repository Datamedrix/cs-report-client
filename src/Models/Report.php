<?php

namespace DMX\Clinspire\Report\Client\Models;

use Carbon\Carbon;
use DMX\Clinspire\Report\Client\Exceptions\FilePermissionException;
use DMX\Clinspire\Report\Client\Exceptions\FileToLargeException;
use http\Exception\RuntimeException;
use Illuminate\Http\Response;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Arr;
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
     * Returns a flat array of model instance for dxForm in DMC.
     *
     * @return array
     *
     *  @throws \Exception
     */
    public function getFlatArray(): array
    {
        if ($this->isSqlReport()) {
            return [
                'id' => $this->id,
                'uuid' => $this->uuid,
                'name' => $this->name,
                'language' => $this->language,
                'sql' => $this->configuration['sql'] ?? null,
                'comment' => $this->configuration['comment'] ?? null,
                'rowKeys' =>  Arr::wrap($this->configuration['rowKeys'] ?? null),
                'changeSQL' => $this->configuration['changeSQL'] ?? false,
                'public' => $this->public,
            ];
        }

        if ($this->isRReport()){
            return [
                'id' => $this->id,
                'uuid' => $this->uuid,
                'name' => $this->name,
                'language' => $this->language,
                'language_version' => $this->language_version,
                'comment' => $this->configuration['comment'],
                'public' => $this->public,
                'script' => $this->configuration['script'] ?? null,
                'outputType' => $this->configuration['output_type'] ?? null,
                'selectedPackages' => $this->configuration['selectedPackage'] ?? null,
                'uploadPackage' => $this->configuration['uploadPackage'] ?? null,
            ];
        }
        throw new \Exception("not Implemented");
    }


    /**
     * @param array $files
     * @param array $allowedFileSizes
     * @param string $scriptsPath
     * @param array $configuration
     * @return array
     * @throws FilePermissionException
     * @throws FileToLargeException
     */
    public function handleFileUpload(array $files, array $allowedFileSizes, string $scriptsPath, array $configuration) : array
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
                throw new FilePermissionException("File could not be moved");
            }
            chmod($targetFile, 0777);

            switch ($type) {
                case 'script':
                    $configuration['file_name'] = $file['name'];
                    break;
                case 'uploadPackage':
                    $configuration['packages']['source'] = [$file['name']];
                    break;
                default:
            }
        }
        return $configuration;
    }
}
