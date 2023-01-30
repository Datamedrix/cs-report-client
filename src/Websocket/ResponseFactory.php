<?php

declare(strict_types=1);

namespace DMX\Clinspire\Report\Client\Websocket;

use Illuminate\Support\Arr;

class ResponseFactory
{
    /**
     * @param string $jsonString
     *
     * @return Response
     */
    public static function createFromJsonString(string $jsonString): Response
    {
        if (empty($jsonString)) {
            return new Response('?', '?', '?', '?');
        }

        $data = json_decode($jsonString, true);
        if ($data === null) {
            throw new \RuntimeException('[' . json_last_error() . '] ' . json_last_error_msg());
        }

        $data = array_merge(
            [
                'job_id' => null,
                'job_type' => null,
                'study_id' => null,
                'report_name' => null,
                'meta' => [],
                'exit_code' => null,
                'status' => [
                    'request' => null,
                    'queue' => null,
                    'start' => null,
                    'stop' => null,
                    'end' => null,
                    'delete' => null,
                ],
                'logs' => [
                    'info' => [],
                    'warnings' => [],
                    'errors' => [],
                ],
            ],
            $data
        );

        $response = new Response(
            $data['job_id'] ?? 'unknown',
            $data['job_type'] ?? 'unknown',
            $data['study_id'] ?? 'unknown',
            $data['report_name'] ?? null,
            Arr::wrap($data['meta'] ?? [])
        );

        return $response
            ->setExitCode((int) ($data['exit_code'] ?? 0))
            ->setStatus(Arr::wrap($data['status'] ?? []))
            ->setLogs(Arr::wrap($data['logs'] ?? []))
        ;
    }
}
