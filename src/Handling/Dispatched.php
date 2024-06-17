<?php

declare(strict_types=1);

namespace DMX\Clinspire\Report\Client\Handling;

use DMX\Clinspire\Report\Client\Websocket\Response;

class Dispatched
{
    /**
     * @var bool
     */
    private bool $finished = false;

    /**
     * @var array
     */
    private array $errors = [];

    /**
     * @var Response|null
     */
    private ?Response $response = null;

    /**
     * @var int
     */
    private int $exitCode = 0;

    /**
     * Dispatched constructor.
     *
     * @param bool          $finished
     * @param Response|null $response
     * @param int           $exitCode
     * @param array         $errors
     */
    public function __construct(bool $finished, Response $response = null, int $exitCode = 0, array $errors = [])
    {
        $this->finished = $finished;
        $this->response = $response;
        $this->exitCode = $exitCode;
        $this->errors = $errors;
    }

    /**
     * @return bool
     */
    public function finished(): bool
    {
        return $this->finished;
    }

    /**
     * @return Response|null
     */
    public function response(): ?Response
    {
        return $this->response;
    }

    /**
     * @return int
     */
    public function exitCode(): int
    {
        return $this->exitCode;
    }

    /**
     * @return bool
     */
    public function withErrors(): bool
    {
        return $this->exitCode !== 0 || !empty($this->errors);
    }

    /**
     * @return array
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
}
