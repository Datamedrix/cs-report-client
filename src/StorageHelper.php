<?php
/**
 * ----------------------------------------------------------------------------
 * This code is part of an application or library developed by Datamedrix and
 * is subject to the provisions of your License Agreement with
 * Datamedrix GmbH.
 *
 * @copyright (c) 2020 Datamedrix GmbH
 * ----------------------------------------------------------------------------
 * @author Christian Graf <c.graf@datamedrix.com>
 */

namespace DMX\Clinspire\Report\Client;

use DMX\Clinspire\Report\Client\Models\Report;
use DMX\Clinspire\Report\Client\Models\ReportJob;

class StorageHelper
{
    /**
     * @var Configuration
     */
    private $configuration;

    /**
     * StorageHelper constructor.
     *
     * @param Configuration $configuration
     */
    public function __construct(Configuration $configuration)
    {
        $this->configuration = $configuration;
    }

    /**
     * @return string
     */
    public function getStorageRootPath()
    {
        return (string) $this->configuration->get('fileShare.rootPath', sys_get_temp_dir());
    }

    /**
     * @param string $studyId
     * @param bool   $fullQualifiedPath
     *
     * @return string
     */
    public function getDataPath($studyId = 'Clinspire', $fullQualifiedPath = true)
    {
        return rtrim(
            ($fullQualifiedPath === true ? ($this->getStorageRootPath() . '/') : '')
            . str_replace('{studyId}', $studyId, $this->configuration->get('fileShare.nameTemplates.data')),
            '/'
        );
    }

    /**
     * @param Report $report
     * @param string $studyId
     * @param bool   $fullQualifiedPath
     *
     * @return string
     */
    public function getScriptPath(Report $report, $studyId = 'Clinspire', $fullQualifiedPath = true)
    {
        return rtrim(
            ($fullQualifiedPath === true ? ($this->getStorageRootPath() . '/') : '')
            . str_replace(
                [
                    '{studyId}',
                    '{reportName}',
                ],
                [
                    $studyId,
                    $report->uuid,
                ],
                $this->configuration->get('fileShare.nameTemplates.scripts')
            ),
            '/'
        );
    }

    /**
     * @param string $studyId
     * @param bool   $fullQualifiedPath
     *
     * @return string
     */
    public function getJobLogFilePath($studyId = 'Clinspire', $fullQualifiedPath = true)
    {
        return $this->getBuildLogFilePath($studyId, $fullQualifiedPath);
    }

    /**
     * @param ReportJob $job
     * @param string    $studyId
     * @param bool      $fullQualifiedPath
     *
     * @return string
     */
    public function getJobLogFile(ReportJob $job, $studyId = 'Clinspire', $fullQualifiedPath = true)
    {
        return $this->getJobLogFilePath($studyId, $fullQualifiedPath) . '/' . $job->uuid . '.log';
    }

    /**
     * @param string $studyId
     * @param bool   $fullQualifiedPath
     *
     * @return string
     */
    public function getBuildLogFilePath($studyId = 'Clinspire', $fullQualifiedPath = true)
    {
        return rtrim(
            ($fullQualifiedPath === true ? ($this->getStorageRootPath() . '/') : '')
            . str_replace(
                [
                    '{studyId}',
                ],
                [
                    $studyId,
                ],
                $this->configuration->get('fileShare.nameTemplates.logs')
            ),
            '/'
        );
    }

    /**
     * @param Report $report
     * @param string $studyId
     * @param bool   $fullQualifiedPath
     *
     * @return string
     */
    public function getBuildLogFile(Report $report, $studyId = 'Clinspire', $fullQualifiedPath = true)
    {
        return $this->getBuildLogFilePath($studyId, $fullQualifiedPath) . '/' . $report->name . '.log';
    }

    /**
     * @param ReportJob $job
     * @param string    $studyId
     * @param bool      $fullQualifiedPath
     *
     * @return string
     */
    public function getResultsPath(ReportJob $job, $studyId = 'Clinspire', $fullQualifiedPath = true)
    {
        return rtrim(
            ($fullQualifiedPath === true ? ($this->getStorageRootPath() . '/') : '')
            . str_replace(
                [
                    '{studyId}',
                    '{reportName}',
                    '{jobId}',
                ],
                [
                    $studyId,
                    $job->report->uuid,
                    $job->uuid,
                ],
                $this->configuration->get('fileShare.nameTemplates.results')
            ),
            '/'
        );
    }

    /**
     * @param Report $report
     * @param string $studyId
     * @param bool   $fullQualifiedPath
     *
     * @return string
     */
    public function getResultsBasePath(Report $report, $studyId = 'Clinspire', $fullQualifiedPath = true)
    {
        return rtrim(
            ($fullQualifiedPath === true ? ($this->getStorageRootPath() . '/') : '')
            . str_replace(
                [
                    '{studyId}',
                    '{reportName}',
                    '{jobId}',
                ],
                [
                    $studyId,
                    $report->uuid,
                    '',
                ],
                $this->configuration->get('fileShare.nameTemplates.results')
            ),
            '/'
        );
    }
}
