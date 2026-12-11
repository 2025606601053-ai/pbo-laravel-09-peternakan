<?php

namespace App\Exceptions;

use Exception;

class InvalidLivestockStateException extends Exception
{
    public function __construct(
        string $message = 'Data atau status ternak tidak valid untuk diproses.',
        int $code = 422,
        ?Exception $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}