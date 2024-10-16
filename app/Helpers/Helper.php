<?php


if (!function_exists('apiResponse')) {
    /**
     * Global helper to standardize API responses.
     *
     * @param bool $success
     * @param string $message
     * @param mixed $data
     * @param int $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    function apiResponse(bool $status, $message, $data = null, int $statusCode)
    {
        $response = [
            'status' => $status,
            'message' => $message,
        ];
        if ($data !== null) {
            $response['data'] = $data;
        }
        return response()->json($response, $statusCode);
    }
}
if (!function_exists('apiExceptionResponse')) {

    function apiExceptionResponse($e)
    {
        return apiResponse(false, "Error -" . $e->getMessage(), null, 500);
    }
}
if (!function_exists('apiValidateResponse')) {

    function apiValidateResponse($validate)
    {
        return apiResponse(false, $validate->errors(), null, 422);
    }
}
if (!function_exists('apiNotFound')) {

    function apiNotFound($message, $code = 404)
    {
        return apiResponse(false, $message, null, $code);
    }
}
