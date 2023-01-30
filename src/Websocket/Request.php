<?php

declare(strict_types=1);

namespace DMX\Clinspire\Report\Client\Websocket;

use Carbon\Carbon;

class Request extends AMessage
{
    public const JOB_TYPE_BUILD = 'build';
    public const JOB_TYPE_PACKAGES = 'packages';
    public const JOB_TYPE_START = 'start';
    public const JOB_TYPE_STATUS = 'status';
    public const JOB_TYPE_STOP = 'stop';
    public const JOB_TYPE_DELETE_JOB = 'delete-job';
    public const JOB_TYPE_DELETE_IMAGE = 'delete-image';
    public const JOB_TYPE_CSV2RDS = 'csv2rds';

    public const availableJobTypes = [
        self::JOB_TYPE_BUILD,
        self::JOB_TYPE_PACKAGES,
        self::JOB_TYPE_START,
        self::JOB_TYPE_STATUS,
        self::JOB_TYPE_STOP,
        self::JOB_TYPE_DELETE_JOB,
        self::JOB_TYPE_DELETE_IMAGE,
        self::JOB_TYPE_CSV2RDS,
    ];

    /**
     * Request constructor.
     *
     * @param string      $jobId
     * @param string      $jobType
     * @param string      $studyId
     * @param string|null $reportName
     * @param array       $metaData
     */
    public function __construct(string $jobId, string $jobType, string $studyId, ?string $reportName = null, array $metaData = [])
    {
        $jobType = trim($jobType);
        if (!in_array($jobType, self::availableJobTypes)) {
            throw new \BadMethodCallException('The designated job type "' . $jobType . '" is not recognised.');
        }

        parent::__construct($jobId, $jobType, $studyId, $reportName, $metaData);

        $this->setStatus(
            [
                'request' => Carbon::now()->toIso8601String(),
                'queue' => null,
                'start' => null,
                'stop' => null,
                'end' => null,
                'delete' => null,
            ]
        );
    }
}
