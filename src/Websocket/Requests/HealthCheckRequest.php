<?php

namespace DMX\Clinspire\Report\Client\Websocket\Requests;

use DMX\Clinspire\Report\Client\Websocket\Request;

class HealthCheckRequest extends Request
{
    /**
     * StartRequest constructor.
     *
     * @param string      $jobId
     * @param string      $studyId
     * @param string|null $reportName
     * @param array       $metaData
     */
    public function __construct(?string $reportName = null, array $metaData = [])
    {
        parent::__construct("health_check", self::JOB_TYPE_HEALT_CHECK, "health_check", "health_check",
            [
                'language' => "R",
                'language_version' => "4.3.0",
            ]
        );
    }
}
