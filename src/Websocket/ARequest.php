<?php

namespace DMX\Clinspire\Report\Client\Websocket;

use Illuminate\Support\Arr;
use Illuminate\Contracts\Support\Jsonable;
use Illuminate\Contracts\Support\Arrayable;

abstract class ARequest implements Jsonable, Arrayable
{
    const JOB_TYPE_BUILD = 'build';
    const JOB_TYPE_PACKAGES = 'packages';
    const JOB_TYPE_START = 'start';
    const JOB_TYPE_STATUS = 'status';
    const JOB_TYPE_STOP = 'stop';
    const JOB_TYPE_DELETE_JOB = 'delete-job';
    const JOB_TYPE_DELETE_IMAGE = 'delete-image';

    const availableJobTypes = [
        self::JOB_TYPE_BUILD,
        self::JOB_TYPE_PACKAGES,
        self::JOB_TYPE_START,
        self::JOB_TYPE_STATUS,
        self::JOB_TYPE_STOP,
        self::JOB_TYPE_DELETE_JOB,
        self::JOB_TYPE_DELETE_IMAGE,
    ];

    /**
     * @var string|null
     */
    protected $jobId = null;

    /**
     * @var string|null
     */
    protected $jobType = null;

    /**
     * @var string|null
     */
    protected $studyId = null;

    /**
     * @var string|null
     */
    protected $reportName = null;

    /**
     * @var array
     */
    protected $metaData = [];

    /**
     * ARequest constructor.
     *
     * @param string $jobType
     */
    public function __construct($jobType)
    {
        $jobType = trim($jobType);
        if (!in_array($jobType, self::availableJobTypes)) {
            throw new \BadMethodCallException('The designated job type "' . $jobType . '" is not recognised.');
        }

        switch ($jobType) {
            case self::JOB_TYPE_BUILD:
                $this->metaData = [
                    'file_name' => null,
                    'language' => null,
                    'output_type' => null,
                    'packages' => [
                        'cran' => [],
                        'bioconductor' => [],
                        'r_source' => [],
                        'r_github' => [],
                    ],
                ];
                break;
            default:
                $this->metaData = [];
                break;
        }
    }

    /**
     * @param $jobId
     *
     * @return $this
     */
    public function setJobId($jobId)
    {
        $this->jobId = trim($jobId);

        return $this;
    }

    /**
     * string|null.
     */
    public function getJobId()
    {
        $this->jobId;
    }

    /**
     * string|null.
     */
    public function getJobType()
    {
        $this->jobType;
    }

    /**
     * @param $studyId
     *
     * @return $this
     */
    public function setStudyId($studyId)
    {
        $this->studyId = trim($studyId);

        return $this;
    }

    /**
     * string|null.
     */
    public function getStudyId()
    {
        $this->studyId;
    }

    /**
     * @param $reportName
     *
     * @return $this
     */
    public function setReportName($reportName)
    {
        $this->reportName = trim($reportName);

        return $this;
    }

    /**
     * @param array $meta
     *
     * @return $this
     */
    public function setMetaData(array $meta = [])
    {
        $this->metaData = Arr::wrap($meta);

        return $this;
    }

    /**
     * @return array
     */
    public function getMetaData()
    {
        return $this->metaData;
    }

    /**
     * string|null.
     */
    public function getReportName()
    {
        $this->reportName;
    }

    /**
     * {@inheritdoc}
     */
    public function toArray()
    {
        return [
            'job_id' => $this->getJobId(),
            'job_type' => $this->getJobType(),
            'study_id' => $this->getStudyId(),
            'report_name' => $this->getReportName(),
            'meta' => $this->getMetaData(),
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function toJson($options = 0)
    {
        return json_encode($this->toArray(), $options);
    }
}
