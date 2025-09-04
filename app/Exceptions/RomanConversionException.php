<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class RomanConversionException extends Exception
{
    public function render(): JsonResponse
    {
        return response()->json([
            'error' => 'Roman conversion failed',
            'message' => $this->getMessage(),
        ], 422);
    }

    public function report(): void
    {
        Log::channel('roman')->warning('RomanConversionException triggered', [
            'message' => $this->getMessage(),
            'code' => $this->getCode(),
            'file' => $this->getFile(),
            'line' => $this->getLine(),
            'trace' => collect($this->getTrace())->take(5)->toArray(),
        ]);
    }
}
