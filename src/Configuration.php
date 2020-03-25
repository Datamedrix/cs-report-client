<?php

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
                    'options' => [],
                ],
                // path definitions
                'fileShare' => [
                    // base path where the report scripts should be copied
                    'scripts' => null,
                    // base path where the output file(s) are located
                    'results' => null,
                ],
            ],
            $items
        ));
    }
}
