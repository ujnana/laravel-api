<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /**
     * Helper standard response for API.
     */


    protected function apiResponse(
        bool $success,
        string $message,
        mixed $data = null,
        int $statusCode = 200,
        array $meta = null,
    )
    {
        return response()->json([
            'success' => $success,
            'message' => $message,
            'data' => $data,
            'meta' => $meta,
        ], $statusCode);
    }

    protected function successResponse(string $message, mixed $data = null, int $statusCode = 200, array $meta = null)
    {
        return $this->apiResponse(true, $message, $data, $statusCode, $meta);
    }

    protected function errorResponse(string $message, int $statusCode = 400)
    {
        return $this->apiResponse(false, $message, null, $statusCode);
    }
}