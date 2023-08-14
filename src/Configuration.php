<?php

declare(strict_types=1);

namespace DMX\Clinspire\Report\Client;

use Illuminate\Config\Repository as IlluminateConfigRepository;

class Configuration extends IlluminateConfigRepository
{
    /**
     * Configuration constructor.
     *
     * @param array $items
     */
    public function __construct(array $items = [])
    {
        parent::__construct(array_merge(
            [
                'websocket' => [
                    'uri' => 'ws://localhost:8765/',
                    'options' => [
                        'timeout' => 600, // in seconds
                    ],
                ],

                'fileShare' => [
                    // path to the shared directory where all report files should be located
                    'rootPath' => null,
                    'nameTemplates' => [
                        'data' => '{studyId}/data',
                        // base path where the report scripts should be copied to
                        'scripts' => '{studyId}/report_scripts/{reportName}',
                        // base path where the output file(s) are located
                        'results' => '{studyId}/report_results/{reportName}/{jobId}',
                        // base path where the job log file(s) are located
                        'logs' => '{studyId}/logs',
                    ],
                ],
            ],
            $items
        ));
    }
}
