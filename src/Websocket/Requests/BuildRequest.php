<?php

declare(strict_types=1);

namespace DMX\Clinspire\Report\Client\Websocket\Requests;

use DMX\Clinspire\Report\Client\Websocket\Request;

class BuildRequest extends Request
{
    /**
     * BuildRequest constructor.
     *
     * @param string      $jobId
     * @param string      $studyId
     * @param string|null $reportName
     * @param array       $metaData
     */
    public function __construct(string $jobId, string $studyId, ?string $reportName = null, array $metaData = [])
    {
        $metaData = array_merge(
            [
                'file_name' => null,
                'language' => null,
                'language_version' => null,
                'output_type' => null,
                'packages' => [
                    'cran' => [],
                    'bioconductor' => [],
                    'source' => [],
                    'github' => [],
                ],
            ],
            $metaData
        );

        parent::__construct($jobId, self::JOB_TYPE_BUILD, $studyId, $reportName, $metaData);
    }
}
