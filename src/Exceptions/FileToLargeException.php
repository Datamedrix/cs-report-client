<?php

declare(strict_types=1);

namespace DMX\Clinspire\Report\Client\Exceptions;

class FileToLargeException extends \LengthException
{
    /**
     * FileToLargeException constructor.
     *
     * @param string          $message
     * @param int             $code
     * @param \Throwable|null $previous
     */
    public function __construct(string $message = '', int $code = 0, \Throwable|null $previous = null)
    {
        parent::__construct(
            !empty($message) ? $message : 'File exceeds the maximum configured size.',
            $code,
            $previous
        );
    }
}
