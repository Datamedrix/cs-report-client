<?php

declare(strict_types=1);

namespace DMX\Clinspire\Report\Client\Websocket;

use Illuminate\Support\Arr;
use Illuminate\Contracts\Support\Jsonable;
use Illuminate\Contracts\Support\Arrayable;

abstract class AMessage implements Jsonable, Arrayable
{
    /**
     * @var string
     */
    protected string $jobId;

    /**
     * @var string
     */
    protected string $jobType;

    /**
     * @var string
     */
    protected string $studyId;

    /**
     * @var int|null
     */
    protected ?int $instituteId = null;

    /**
     * @var string|null
     */
    protected ?string $reportName = null;

    /**
     * @var array
     */
    protected array $metaData = [];

    /**
     * @var array
     */
    protected array $status = [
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
    public function __construct(string $jobId, string $jobType, string $studyId, ?string $reportName = null, array $metaData = [], ?int $instituteId = null)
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
    public function setJobId(string $jobId): self
    {
        $this->jobId = trim($jobId);

        return $this;
    }

    /**
     * string.
     */
    public function getJobId(): string
    {
        return $this->jobId;
    }

    /**
     * @param string $jobType
     *
     * @return $this
     */
    public function setJobType(string $jobType): self
    {
        $this->jobType = trim($jobType);

        return $this;
    }

    /**
     * string.
     */
    public function getJobType(): string
    {
        return $this->jobType;
    }

    /**
     * @param string $studyId
     *
     * @return $this
     */
    public function setStudyId(string $studyId): self
    {
        $this->studyId = trim($studyId);

        return $this;
    }

    /**
     * string.
     */
    public function getStudyId(): string
    {
        return $this->studyId;
    }

    /**
     * @param int|null $instituteId
     *
     * @return $this
     */
    public function setInstituteId(?int $instituteId): self
    {
        $this->instituteId = empty($instituteId) ? null : $instituteId;

        return $this;
    }

    /**
     * int|null.
     */
    public function getInstituteId(): ?int
    {
        return $this->instituteId;
    }

    /**
     * @param string|null $reportName
     *
     * @return $this
     */
    public function setReportName(?string $reportName): self
    {
        $this->reportName = !empty($reportName) ? trim($reportName) : null;

        return $this;
    }

    /**
     * string|null.
     */
    public function getReportName(): ?string
    {
        return $this->reportName;
    }

    /**
     * @param array $meta
     *
     * @return $this
     */
    public function setMetaData(array $meta = []): self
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
    public function getMetaData(): array
    {
        return $this->metaData;
    }

    /**
     * @param array $status
     *
     * @return $this
     */
    public function setStatus(array $status = []): self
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
    public function getStatus(): array
    {
        return $this->status;
    }

    /**
     * {@inheritdoc}
     */
    public function toArray(): array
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
    public function toJson($options = 0): string
    {
        return json_encode($this->toArray(), $options);
    }
}
