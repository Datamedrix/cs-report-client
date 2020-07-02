<?php

namespace DMX\Clinspire\Report\Client\Websocket;

use Illuminate\Support\Arr;
use Illuminate\Contracts\Support\Jsonable;
use Illuminate\Contracts\Support\Arrayable;

abstract class AMessage implements Jsonable, Arrayable
{
    /**
     * @var string
     */
    protected $jobId;

    /**
     * @var string
     */
    protected $jobType;

    /**
     * @var string
     */
    protected $studyId;

    /**
     * @var string
     */
    protected $instituteId = null;

    /**
     * @var string|null
     */
    protected $reportName = null;

    /**
     * @var array
     */
    protected $metaData = [];

    /**
     * @var array
     */
    protected $status = [
        'request' => null,
        'queue' => null,
        'start' => null,
        'stop' => null,
        'end' => null,
        'delete' => null,
    ];

    /**
     * AMessage constructor.
     *
     * @param string      $jobId
     * @param string      $jobType
     * @param string      $studyId
     * @param string|null $reportName
     * @param array       $metaData
     * @param int|null    $instituteId
     */
    public function __construct($jobId, $jobType, $studyId, $reportName = null, array $metaData = [], $instituteId = null)
    {
        $this
            ->setJobId($jobId)
            ->setJobType($jobType)
            ->setStudyId($studyId)
            ->setReportName($reportName)
            ->setMetaData($metaData)
            ->setInstituteId($instituteId)
        ;
    }

    /**
     * @param string $jobId
     *
     * @return $this
     */
    public function setJobId($jobId)
    {
        $this->jobId = trim((string) $jobId);

        return $this;
    }

    /**
     * string.
     */
    public function getJobId()
    {
        return $this->jobId;
    }

    /**
     * @param string $jobType
     *
     * @return $this
     */
    public function setJobType($jobType)
    {
        $this->jobType = trim((string) $jobType);

        return $this;
    }

    /**
     * string.
     */
    public function getJobType()
    {
        return $this->jobType;
    }

    /**
     * @param string $studyId
     *
     * @return $this
     */
    public function setStudyId($studyId)
    {
        $this->studyId = trim((string) $studyId);

        return $this;
    }

    /**
     * string.
     */
    public function getStudyId()
    {
        return $this->studyId;
    }

    /**
     * @param int $instituteId
     *
     * @return $this
     */
    public function setInstituteId($instituteId)
    {
        $this->instituteId = empty($instituteId) ? null : (int) $instituteId;

        return $this;
    }

    /**
     * string|null.
     */
    public function getInstituteId()
    {
        return (string)$this->instituteId;
    }

    /**
     * @param string $reportName
     *
     * @return $this
     */
    public function setReportName($reportName)
    {
        $this->reportName = !empty($reportName) ? trim((string) $reportName) : null;

        return $this;
    }

    /**
     * string|null.
     */
    public function getReportName()
    {
        return $this->reportName;
    }

    /**
     * @param array $meta
     *
     * @return $this
     */
    public function setMetaData(array $meta = [])
    {
        $this->metaData = array_merge(
            [
                'language' => null,
                'language_version' => null,
            ],
            Arr::wrap($meta)
        );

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
     * @param array $status
     *
     * @return $this
     */
    public function setStatus(array $status = [])
    {
        $this->status = array_merge(
            [
                'request' => null,
                'queue' => null,
                'start' => null,
                'stop' => null,
                'end' => null,
                'delete' => null,
            ],
            Arr::wrap($status)
        );

        return $this;
    }

    /**
     * @return array
     */
    public function getStatus()
    {
        return $this->status;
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
            'institute_id' => $this->getInstituteId(),
            'report_name' => $this->getReportName(),
            'meta' => $this->getMetaData(),
            'status' => $this->getStatus(),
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
