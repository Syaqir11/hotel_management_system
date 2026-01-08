<?php

namespace App\Helpers;

class ApiResponse
{
    public static function success(string $message = 'Success', $data = null)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ]);
    }

    public static function error(string $message = 'Error')
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ]);
    }
}
