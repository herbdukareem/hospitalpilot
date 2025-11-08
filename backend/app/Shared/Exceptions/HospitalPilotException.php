<?php

namespace App\Shared\Exceptions;

use Exception;

class HospitalPilotException extends Exception
{
    /**
     * The error code for the exception.
     */
    protected string $errorCode;

    /**
     * Create a new exception instance.
     */
    public function __construct(string $message = "", string $errorCode = "GENERAL_ERROR", int $code = 500)
    {
        parent::__construct($message, $code);
        $this->errorCode = $errorCode;
    }

    /**
     * Get the error code.
     */
    public function getErrorCode(): string
    {
        return $this->errorCode;
    }

    /**
     * Render the exception as an HTTP response.
     */
    public function render()
    {
        return response()->json([
            'message' => $this->getMessage(),
            'error_code' => $this->errorCode,
        ], $this->getCode());
    }
}

