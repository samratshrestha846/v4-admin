<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CustomException extends Exception
{
    /**
     * CustomException constructor.
     */
    public function __construct(string $message = 'Internal Server Error', int $code = 500)
    {
        parent::__construct($message, $code);
    }

    /**
     * Log the error in log file
     */
    public function report(): void
    {
        Log::error($this->message);
    }

    public function render(Request $request): JsonResponse
    {
        //		if ($request->ajax) {
        return response()->json([
            'status' => 'Error',
            'code' => $this->getCode() ?: 500,
            'message' => $this->getMessage(),
        ], $this->getCode() ?: 500, [], JSON_PRETTY_PRINT);
        //		}
    }
}
