<?php

declare(strict_types=1);

namespace DMX\Clinspire\Report\Client\Websocket;

use Illuminate\Support\Arr;

class Response extends AMessage
{
    /**
     * @var int
     */
    protected int $exitCode = 0;

    /**
     * @var array
     */
    protected array $logs = [
        'info' => [],
        'warnings' => [],
        'error' => [],
    ];

    /**
     * @param int $code
     *
     * @return $this
     */
    public function setExitCode(int $code): self
    {
        $this->exitCode = $code;

        return $this;
    }

    /**
     * @return int
     */
    public function getExitCode(): int
    {
        return $this->exitCode;
    }

    /**
     * @param array $logs
     *
     * @return $this
     */
    public function setLogs(array $logs = []): self
    {
        $this->logs = array_merge(
            [
                'info' => [],
                'warnings' => [],
                'errors' => [],
            ],
            Arr::wrap($logs)
        );

        return $this;
    }

    /**
     * @return array
     */
    public function getLogs(): array
    {
        return $this->logs;
    }

    /**
     * {@inheritdoc}
     */
    public function toArray(): array
    {
        return array_merge(
            parent::toArray(),
            [
                'exit_code' => $this->getExitCode(),
                'status' => $this->getStatus(),
                'logs' => $this->getLogs(),
            ]
        );
    }

    /**
     * @return bool
     */
    public function hasErrors(): bool
    {
        return $this->getExitCode() > 0 || !empty($this->getLogs()['errors']);
    }

    /**
     * @return array
     */
    public function getErrors(): array
    {
        $errors = [];
        foreach (Arr::wrap($this->getLogs()['errors']) as $error) {
            $errors[] = $error[1];
        }

        if ($this->getExitCode() > 0) {
            $errors[] = 'exit code: ' . $this->getExitCode();
        }

        return $errors;
    }
}
