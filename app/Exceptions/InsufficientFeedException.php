<?php

namespace App\Exceptions;

use Exception;

class InsufficientFeedException extends Exception
{
    public function __construct(
        string $message = 'Stok pakan tidak mencukupi untuk kebutuhan jadwal pakan.',
        int $code = 422,
        ?Exception $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }
}