<?php

namespace DMX\Clinspire\Report\Client;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use WebSocket\Client as WebSocketClient;
use DMX\Clinspire\Report\Client\Models\ReportJob;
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
     * @throws \Throwable
     */
    public function runJob(ReportJob $job, $forceRun = false)
    {
        $report = $job->report;
        if ($report->active === false) {
            throw new \RuntimeException('Unable to run the designated job, because the related report is inactive.');
        }

        if ($forceRun === false && $job->state !== ReportJob::STATUS_CREATED) {
            throw new \RuntimeException('Unable to run the designated job, because the job is in state "' . $job->state . '".');
        }

        $request = RequestFactory::createRequestByJob($job);

        $job->state = ReportJob::STATUS_RUNNING;
        $job->updated_by = -2;
        $job->request = $request->toJson();
        $job->started_at = Carbon::now();
        $job->saveOrFail();

        try {
            $this->wsClient()->send($request->toJson());
            $response = ResponseFactory::createFromJsonString($this->wsClient()->receive());

            if ($response->hasErrors()) {
                $job->state = ReportJob::STATUS_FAILED;
                $job->messages = print_r($response->getErrors(), true);
            } else {
                $job->state = ReportJob::STATUS_FINISHED;
                $job->response = $response->toJson();
            }
        } catch (\Exception $exception) {
            $job->state = ReportJob::STATUS_FAILED;
            $job->messages = $exception->getMessage();
        }

        $job->finished_at = Carbon::now();
        $job->saveOrFail();
    }
}
