<?php

namespace App\Traits;

trait ApiResponse
{
    protected function success($message = null, $data = null, $code = 200)
    {
        $response = [
            'success' => true,
        ];

        if (!is_null($message)) {
            $response['message'] = $message;
        }

        if (!is_null($data)) {
            $response['data'] = $data;
        }

        return response()->json($response, $code);
    }

    protected function error($errorCode, $message, $httpCode = 400)
    {
        return response()->json([
            'success' => false,
            'error'   => [
                'code'    => $errorCode,
                'message' => $message,
            ]
        ], $httpCode);
    }
}