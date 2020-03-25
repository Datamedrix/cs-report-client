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
     * @var string|null
     */
    protected $reportName = null;

    /**
     * @var array
     */
    protected $metaData = [];

    /**
     * AMessage constructor.
     *
     * @param string      $jobId
     * @param string      $jobType
     * @param string      $studyId
     * @param string|null $reportName
     * @param array       $metaData
     */
    public function __construct($jobId, $jobType, $studyId, $reportName = null, array $metaData = [])
    {
        $this
            ->setJobId($jobId)
            ->setJobType($jobType)
            ->setStudyId($studyId)
            ->setReportName($reportName)
            ->setMetaData($metaData)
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
        $this->studyId;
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
        $this->reportName;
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
