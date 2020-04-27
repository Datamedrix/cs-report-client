<?php

namespace DMX\Clinspire\Report\Client\Websocket;

use Illuminate\Support\Arr;

class Response extends AMessage
{
    /**
     * @var int
     */
    protected $exitCode = 0;

    /**
     * @var array
     */
    protected $logs = [
        'info' => [],
        'warnings' => [],
        'error' => [],
    ];

    /**
     * @param int $code
     *
     * @return $this
     */
    public function setExitCode($code)
    {
        $this->exitCode = (int) $code;

        return $this;
    }

    /**
     * @return int
     */
    public function getExitCode()
    {
        return $this->exitCode;
    }

    /**
     * @param array $logs
     *
     * @return $this
     */
    public function setLogs(array $logs = [])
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
    public function getLogs()
    {
        return $this->logs;
    }

    /**
     * {@inheritdoc}
     */
    public function toArray()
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
    public function hasErrors()
    {
        return $this->getExitCode() !== 0 || !empty($this->getLogs()['errors']);
    }

    /**
     * @return array
     */
    public function getErrors()
    {
        $errors = [];
        foreach (Arr::wrap($this->getLogs()['errors']) as $error) {
            $errors[] = $error[1];
        }

        if ($this->getExitCode() !== 0) {
            $errors[] = 'exit code: ' . $this->getExitCode();
        }

        return $errors;
    }
}
