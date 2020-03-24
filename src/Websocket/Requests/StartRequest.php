<?php

namespace DMX\Clinspire\Report\Client\Websocket\Requests;

use DMX\Clinspire\Report\Client\Websocket\ARequest;

class StartRequest extends ARequest
{
    /**
     * StartRequest constructor.
     */
    public function __construct()
    {
        parent::__construct(self::JOB_TYPE_START);
    }
}
