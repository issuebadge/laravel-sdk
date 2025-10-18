<?php

namespace IssueBadge\Laravel\Exceptions;

use Exception;

class IssueBadgeException extends Exception
{
    protected int $statusCode;

    public function __construct(string $message = "", int $statusCode = 0, ?Exception $previous = null)
    {
        $this->statusCode = $statusCode;
        parent::__construct($message, $statusCode, $previous);
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }
}