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
    protected $status = [
        'request' => null,
        'queue' => null,
        'start' => null,
        'stop' => null,
        'end' => null,
        'delete' => null,
    ];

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
     * @param array $status
     *
     * @return $this
     */
    public function setStatus(array $status = [])
    {
        $this->status = array_merge(
            [
                'request' => null,
                'queue' => null,
                'start' => null,
                'stop' => null,
                'end' => null,
                'delete' => null,
            ],
            Arr::wrap($status)
        );

        return $this;
    }

    /**
     * @return array
     */
    public function getStatus()
    {
        return $this->status;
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
                'error' => [],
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
        return $this->status;
    }

    /**
     * {@inheritdoc}
     */
    public function toArray()
    {
        return [
            'job_id' => $this->getJobId(),
            'job_type' => $this->getJobType(),
            'study_id' => $this->getStudyId(),
            'report_name' => $this->getReportName(),
            'meta' => $this->getMetaData(),
            'exit_code' => $this->getExitCode(),
            'status' => $this->getStatus(),
            'logs' => $this->getLogs(),
        ];
    }

    /**
     * @return bool
     */
    public function hasErrors()
    {
        return $this->getExitCode() !== 0 || !empty($this->getLogs()['error']);
    }

    /**
     * @return array
     */
    public function getErrors()
    {
        return Arr::wrap($this->getLogs()['error']);
    }
}
