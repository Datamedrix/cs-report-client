<?php

namespace DMX\Clinspire\Report\Client;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use WebSocket\Client as WebSocketClient;
use DMX\Clinspire\Report\Client\Models\ReportJob;
use DMX\Clinspire\Report\Client\Handling\Dispatched;
use DMX\Clinspire\Report\Client\Websocket\RequestFactory;
use DMX\Clinspire\Report\Client\Websocket\ResponseFactory;

class Dispatcher
{
    /**
     * @var WebSocketClient|null
     */
    private $wsClient = null;

    /**
     * @var Configuration
     */
    private $config;

    /**
     * @var bool
     */
    protected $async = false;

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
    public function async()
    {
        $this->async = true;

        return $this;
    }

    /**
     * @return $this
     */
    public function await()
    {
        $this->async = false;

        return $this;
    }

    /**
     * @return WebSocketClient
     */
    protected function wsClient()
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
     *
     * @return Dispatched
     *
     * @throws \Throwable
     */
    public function runJob(ReportJob $job, $studyId = 'Clinspire', $forceRun = false)
    {
        $report = $job->report;
        if ($forceRun === false && $report !== null && $report->active === false) {
            throw new \RuntimeException('Unable to run the designated job, because the related report is inactive.');
        }

        if ($forceRun === false && $job->status !== ReportJob::STATUS_CREATED) {
            throw new \RuntimeException('Unable to run the designated job, because the job is in state "' . $job->status . '".');
        }

        $request = RequestFactory::createRequestByJob($job, $studyId);

        $job->status = ReportJob::STATUS_RUNNING;
        $job->async = $this->async;
        $job->updated_by = -2;
        $job->request = $request->toArray();
        $job->started_at = Carbon::now();
        $job->finished_at = null;
        $job->response = null;
        $job->messages = null;
        $job->saveOrFail();

        $response = null;
        $successfullyDispatched = false;
        $connectionClosed = false;
        $exitCode = 0;
        $errors = [];

        try {
            $this->wsClient()->send($request->toJson());
            $finished = false;
            $asyncCount = 0;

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
                            $job->messages = implode(' | ', $response->getErrors());
                            $exitCode = $response->getExitCode();
                            $errors = $response->getErrors();
                            $finished = true;
                        } else {
                            if (!$this->isStatusEmpty($response->getStatus(), 'queue') && $this->isStatusEmpty($response->getStatus(), 'end')) {
                                if ($this->async === true) {
                                    // read and check twice, because the first response is always a "queue" response.
                                    if ($asyncCount >= 2) {
                                        $job->status = ReportJob::STATUS_FINISHED;
                                        $finished = true;
                                    }
                                    ++$asyncCount;
                                } else {
                                    $job->status = ReportJob::STATUS_RUNNING;
                                }
                            }

                            if (!$this->isStatusEmpty($response->getStatus(), 'end')) {
                                $job->status = ReportJob::STATUS_FINISHED;
                                $finished = true;
                            }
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

        if ($job->status === ReportJob::STATUS_FINISHED || $job->status === ReportJob::STATUS_FAILED) {
            $job->finished_at = Carbon::now();
        }
        $job->saveOrFail();

        return new Dispatched($successfullyDispatched, $response, $exitCode, $errors);
    }

    /**
     * @param array  $status
     * @param string $switch
     *
     * @return bool
     */
    private function isStatusEmpty(array $status, $switch = 'end')
    {
        return empty($status) || empty($status[$switch]) || strtolower($status[$switch]) === 'none';
    }
}
