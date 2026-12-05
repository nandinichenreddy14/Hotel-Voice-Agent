<?php

namespace App\Services;

use RuntimeException;

/**
 * Thrown when the Python AI backend is offline or returns an error.
 * The message is safe to show to guests; the code is the HTTP status to return.
 */
class HotelAiException extends RuntimeException
{
    public function status(): int
    {
        $code = $this->getCode();

        return ($code >= 400 && $code < 600) ? $code : 503;
    }
}
