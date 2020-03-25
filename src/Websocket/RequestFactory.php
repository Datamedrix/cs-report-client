<?php

namespace DMX\Clinspire\Report\Client\Websocket;

use Illuminate\Support\Arr;
use DMX\Clinspire\Report\Client\Models\ReportJob;
use DMX\Clinspire\Report\Client\Websocket\Requests\BuildRequest;
use DMX\Clinspire\Report\Client\Websocket\Requests\StartRequest;
use DMX\Clinspire\Report\Client\Websocket\Requests\StatusRequest;
use DMX\Clinspire\Report\Client\Websocket\Requests\PackagesRequest;

class RequestFactory
{
    /**
     * @param string      $jobId
     * @param string      $jobType
     * @param string      $studyId
     * @param string|null $reportName
     * @param array       $metaData
     *
     * @return Request|BuildRequest|PackagesRequest|StartRequest|StatusRequest
     */
    public static function createRequest($jobId, $jobType, $studyId = 'Clinspire', $reportName = null, array $metaData = [])
    {
        switch (trim($jobType)) {
            case Request::JOB_TYPE_BUILD:
                return new BuildRequest($jobId, $studyId, $reportName, $metaData);
                break;
            case Request::JOB_TYPE_START:
                return new StartRequest($jobId, $studyId, $reportName, $metaData);
                break;
            case Request::JOB_TYPE_STATUS:
                return new StatusRequest($jobId, $studyId, $reportName, $metaData);
                break;
            case Request::JOB_TYPE_PACKAGES:
                return new PackagesRequest($jobId, $studyId, $reportName, $metaData);
                break;
            default:
                throw new \BadMethodCallException('The designated job type "' . $jobType . '" is not recognised.');
                break;
        }
    }

    /**
     * @param ReportJob $job
     * @param string    $studyId
     *
     * @return Request
     */
    public static function createRequestByJob(ReportJob $job, $studyId = 'Clinspire')
    {
        return self::createRequest(
            $job->uuid,
            $job->type,
            $studyId,
            $job->report->uuid,
            Arr::wrap($job->report->configuration)
        );
    }
}
