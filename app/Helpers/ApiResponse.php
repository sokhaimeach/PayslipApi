<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    public static function success(
        mixed $data,
        int $statusCode = 200,
        string $message = 'Success'
    ):JsonResponse {
        return response()->json([
            'statusCode' => $statusCode,
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }

    public static function error(
        int $statusCode = 500,
        string $message = 'Something went wrong',
        mixed $error = null
    ): JsonResponse {
        return response()->json([
            'statusCode' => $statusCode,
            'message' => $message,
            'error' => $error
        ], $statusCode);
    }
}
