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
     * Dispatcher constructor.
     *
     * @param Configuration $config
     */
    public function __construct(Configuration $config)
    {
        $this->config = $config;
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
     * @param bool      $forceRun
     *
     * @return Dispatched
     *
     * @throws \Throwable
     */
    public function runJob(ReportJob $job, $forceRun = false)
    {
        $report = $job->report;
        if ($forceRun === false && $report !== null && $report->active === false) {
            throw new \RuntimeException('Unable to run the designated job, because the related report is inactive.');
        }

        if ($forceRun === false && $job->state !== ReportJob::STATUS_CREATED) {
            throw new \RuntimeException('Unable to run the designated job, because the job is in state "' . $job->state . '".');
        }

        $request = RequestFactory::createRequestByJob($job);

        $job->state = ReportJob::STATUS_RUNNING;
        $job->updated_by = -2;
        $job->request = $request->toArray();
        $job->started_at = Carbon::now();
        $job->finished_at = null;
        $job->response = null;
        $job->messages = null;
        $job->saveOrFail();

        $response = null;
        $successfullyDispatched = false;
        $errors = [];
        try {
            $this->wsClient()->send($request->toJson());

            $finished = false;
            do {
                $response = ResponseFactory::createFromJsonString($this->wsClient()->receive());
                $job->response = $response->toArray();
                $successfullyDispatched = true;

                if ($response->hasErrors()) {
                    $job->state = ReportJob::STATUS_FAILED;
                    $job->messages = implode(' | ', $response->getErrors());
                    $errors = $response->getErrors();
                    $finished = true;
                } else {
                    if (!empty($response->getStatus()['end'])) {
                        $job->state = ReportJob::STATUS_FINISHED;
                        $finished = true;
                    }
                }
            } while ($finished === false);
        } catch (\Exception $exception) {
            $successfullyDispatched = false;
            $job->state = ReportJob::STATUS_FAILED;
            $job->messages = $exception->getMessage();
            $errors[] = $exception->getMessage();
        }

        $job->finished_at = Carbon::now();
        $job->saveOrFail();

        return new Dispatched($successfullyDispatched, $response, $errors);
    }
}
