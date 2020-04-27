<?php

namespace DMX\Clinspire\Report\Client\Handling;

use DMX\Clinspire\Report\Client\Websocket\Response;

class Dispatched
{
    /**
     * @var bool
     */
    private $finished = false;

    /**
     * @var array
     */
    private $errors = [];

    /**
     * @var Response|null
     */
    private $response = null;

    /**
     * @var int
     */
    private $exitCode = 0;

    /**
     * Dispatched constructor.
     *
     * @param $finished
     * @param Response|null $response
     * @param $exitCode
     * @param array $errors
     */
    public function __construct($finished, Response $response = null, $exitCode = 0, array $errors = [])
    {
        $this->finished = (bool) $finished;
        $this->response = $response;
        $this->exitCode = (int) $exitCode;
        $this->errors = $errors;
    }

    /**
     * @return bool
     */
    public function finished()
    {
        return $this->finished;
    }

    /**
     * @return Response|null
     */
    public function response()
    {
        return $this->response;
    }

    /**
     * @return int
     */
    public function exitCode()
    {
        return $this->exitCode;
    }

    /**
     * @return bool
     */
    public function withErrors()
    {
        return $this->exitCode !== 0 || !empty($this->errors);
    }

    /**
     * @return array
     */
    public function getErrors()
    {
        return $this->errors;
    }
}
