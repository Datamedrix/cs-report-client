<?php

declare(strict_types=1);

namespace DMX\Clinspire\Report\Client;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use WebSocket\Client as WebSocketClient;
use DMX\Clinspire\Report\Client\Models\ReportJob;
use DMX\Clinspire\Report\Client\Websocket\Request;
use DMX\Clinspire\Report\Client\Handling\Dispatched;
use DMX\Clinspire\Report\Client\Websocket\RequestFactory;
use DMX\Clinspire\Report\Client\Websocket\ResponseFactory;

class Dispatcher
{
    /**
     * @var WebSocketClient|null
     */
    private ?WebSocketClient $wsClient = null;

    /**
     * @var Configuration
     */
    private Configuration $config;

    /**
     * @var bool
     */
    protected bool $async = false;

    /**
     * Dispatcher constructor.
     *
     * @param Configuration $config
     */
    public function __construct(Configuration $config)
    {
        $this->config = $config;
    }

    /**
     * @return $this
     */
    public function async(): self
    {
        $this->async = true;

        return $this;
    }

    /**
     * @return $this
     */
    public function await(): self
    {
        $this->async = false;

        return $this;
    }

    /**
     * @return WebSocketClient
     */
    public function wsClient(): WebSocketClient
    {
        if ($this->wsClient === null) {
            $this->wsClient =
                new WebSocketClient($this->config->get('websocket.uri'), Arr::wrap($this->config->get('websocket.options', [])));
        }

        return $this->wsClient;
    }

    /**
     * @param ReportJob $job
     * @param string    $studyId
     * @param bool      $forceRun
     * @param bool      $runAsStatusRequest
     *
     * @return Dispatched
     *
     * @throws \Throwable
     */
    public function runJob(ReportJob $job, string $studyId = 'Clinspire', bool $forceRun = false, bool $runAsStatusRequest = false)
    {
        $report = $job->report;
        if ($forceRun === false && $report !== null && $report->active === false) {
            throw new \RuntimeException('Unable to run the designated job, because the related report is inactive.');
        }

        if ($forceRun === false && $job->status !== ReportJob::STATUS_CREATED) {
            throw new \RuntimeException('Unable to run the designated job, because the job is in state "' . $job->status . '".');
        }

        $originalType = $job->type;
        $job->status = ReportJob::STATUS_QUEUED;
        $job->async = $this->async;
        $job->updated_by = -2;
        $job->response = null;
        $job->messages = null;
        if ($runAsStatusRequest === true) {
            $job->type = Request::JOB_TYPE_STATUS; // change the type for a status request
        }
        $request = RequestFactory::createRequestByJob($job, $studyId);
        $job->request = $request->toArray();

        $response = null;
        $successfullyDispatched = false;
        $connectionClosed = false;
        $exitCode = 0;
        $errors = [];

        try {
            $this->wsClient()->send($request->toJson());
            $finished = false;

            do {
                $responseString = $this->wsClient()->receive();
                switch ($this->wsClient()->getLastOpcode()) {
                    case 'ping':
                        $this->wsClient()->send($responseString, 'pong');
                        break;
                    case 'close':
                        $successfullyDispatched = false;
                        $finished = true;
                        $connectionClosed = true;
                        $job->status = ReportJob::STATUS_FAILED;
                        $errors[] = $job->messages = 'Connection closed unexpectedly!';
                        $exitCode = -1;
                        break;
                    case 'text':
                        $response = ResponseFactory::createFromJsonString($responseString);
                        $job->response = $response->toArray();
                        $successfullyDispatched = true;

                        if ($response->hasErrors()) {
                            $job->status = ReportJob::STATUS_FAILED;
                            foreach ($response->getErrors() as $msg) {
                                // array with timestamp, message to string
                                $job->messages[] = implode(' - ', $msg);
                            }
                            $exitCode = $response->getExitCode();
                            $errors = $response->getErrors();
                            $finished = true;
                        } elseif (!$this->isStatusEmpty($response->getStatus(), 'end')) {
                            $job->status = ReportJob::STATUS_FINISHED;
                            $finished = true;
                        } elseif (!$this->isStatusEmpty($response->getStatus(), 'start')) {
                            $job->status = ReportJob::STATUS_RUNNING;
                            $finished = $this->async === true ? true : false;
                        } elseif (!$this->isStatusEmpty($response->getStatus(), 'queue')) {
                            $job->status = ReportJob::STATUS_QUEUED;
                            $finished = $this->async === true ? true : false;
                        }
                        break;
                }
            } while ($finished === false);
        } catch (\Exception $exception) {
            $successfullyDispatched = false;
            $job->status = ReportJob::STATUS_FAILED;
            $job->messages = $exception->getMessage();
            $exitCode = -2;
            $errors[] = $exception->getMessage();
        }
        if (!$connectionClosed) {
            try {
                $this->wsClient()->close();
            } catch (\Exception $exception) {
                // ignore right now
            }
        }
        if (empty($response)) {
            $job->status = ReportJob::STATUS_UNKNOWN;
        } else {
            $jobStatus = $response->getStatus();
            // update the timestamps according to the status from the response.
            if (!$this->isStatusEmpty($jobStatus, 'start')) {
                $job->started_at = Carbon::parse($jobStatus['start']);
            }
            if (!$this->isStatusEmpty($jobStatus, 'end')) {
                $job->finished_at = Carbon::parse($jobStatus['end']);
            } elseif (!$this->isStatusEmpty($jobStatus, 'stop')) {
                $job->finished_at = Carbon::parse($jobStatus['stop']);
            }
        }
        if ($runAsStatusRequest === true) {
            $job->type = $originalType;
        }
        $job->updated_at = Carbon::now();
        $job->saveOrFail();

        return new Dispatched($successfullyDispatched, $response, $exitCode, $errors);
    }

    /**
     * @param array  $status
     * @param string $switch
     *
     * @return bool
     */
    private function isStatusEmpty(array $status, string $switch = 'end'): bool
    {
        return empty($status) || empty($status[$switch]) || strtolower($status[$switch]) === 'none';
    }
}
