<?php

declare(strict_types=1);

namespace DMX\Clinspire\Report\Client\Websocket\Requests;

use DMX\Clinspire\Report\Client\Websocket\Request;

class PackagesRequest extends Request
{
    /**
     * PackagesRequest constructor.
     *
     * @param string      $jobId
     * @param string      $studyId
     * @param string|null $reportName
     * @param array       $metaData
     */
    public function __construct(string $jobId, string $studyId, ?string $reportName = null, array $metaData = [])
    {
        parent::__construct($jobId, self::JOB_TYPE_PACKAGES, $studyId, $reportName, $metaData);
    }
}
