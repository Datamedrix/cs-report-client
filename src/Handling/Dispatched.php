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
     * Dispatched constructor.
     *
     * @param $finished
     * @param Response|null $response
     * @param array         $errors
     */
    public function __construct($finished, Response $response = null, array $errors = [])
    {
        $this->finished = (bool) $finished;
        $this->response = $response;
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
     * @return bool
     */
    public function withErrors()
    {
        return !empty($this->errors);
    }

    /**
     * @return array
     */
    public function getErrors()
    {
        return $this->errors;
    }
}
