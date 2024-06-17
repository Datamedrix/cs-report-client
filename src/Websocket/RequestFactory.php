<?php

declare(strict_types=1);

namespace DMX\Clinspire\Report\Client\Websocket;

use DMX\Clinspire\Report\Client\Models\ReportJob;
use DMX\Clinspire\Report\Client\Websocket\Requests\StopRequest;
use DMX\Clinspire\Report\Client\Websocket\Requests\BuildRequest;
use DMX\Clinspire\Report\Client\Websocket\Requests\StartRequest;
use DMX\Clinspire\Report\Client\Websocket\Requests\StatusRequest;
use DMX\Clinspire\Report\Client\Websocket\Requests\PackagesRequest;
use DMX\Clinspire\Report\Client\Websocket\Requests\DeleteJobRequest;
use DMX\Clinspire\Report\Client\Websocket\Requests\DeleteImageRequest;
use DMX\Clinspire\Report\Client\Websocket\Requests\HealthCheckRequest;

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
    public static function createRequest(string $jobId, string $jobType, string $studyId = 'Clinspire', ?string $reportName = null, array $metaData = []): Request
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
            case Request::JOB_TYPE_STOP:
                return new StopRequest($jobId, $studyId, $reportName, $metaData);
                break;
            case Request::JOB_TYPE_PACKAGES:
                return new PackagesRequest($jobId, $studyId, $reportName, $metaData);
                break;
            case Request::JOB_TYPE_DELETE_JOB:
                return new DeleteJobRequest($jobId, $studyId, $reportName, $metaData);
                break;
            case Request::JOB_TYPE_DELETE_IMAGE:
                return new DeleteImageRequest($jobId, $studyId, $reportName, $metaData);
                break;
            case Request::JOB_TYPE_CSV2RDS:
                return new Request($jobId, Request::JOB_TYPE_CSV2RDS, $studyId, $reportName, $metaData);
                break;
            case Request::JOB_TYPE_HEALT_CHECK:
                return new HealthCheckRequest();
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
    public static function createRequestByJob(ReportJob $job, string $studyId = 'Clinspire'): Request
    {
        return self::createRequest(
            $job->uuid,
            $job->type,
            $studyId,
            $job->getReportUuid(),
            $job->getMetaData()
        )->setInstituteId($job->institute_id);
    }
}
