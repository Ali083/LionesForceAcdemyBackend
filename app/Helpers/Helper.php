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
        report($e);

        $message = app()->isProduction()
            ? 'Something went wrong.'
            : 'Error - ' . $e->getMessage();

        return apiResponse(false, $message, null, 500);
    }
}
if (!function_exists('apiValidateResponse')) {

    /**
     * Validation errors keep the original mobile-app shape:
     * message = { "field": ["Human readable error"] }, data = omitted.
     */
    function apiValidateResponse($validator)
    {
        return apiResponse(false, $validator->errors()->toArray(), null, 422);
    }
}
if (!function_exists('apiNotFound')) {

    function apiNotFound($message, $code = 404)
    {
        return apiResponse(false, $message, null, $code);
    }
}

if (!function_exists('mediaUrl')) {

    /**
     * Build a public URL for a stored file path (e.g. storage/banner/foo.jpg).
     */
    function mediaUrl(?string $path): ?string
    {
        if ($path === null || $path === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return rtrim(config('app.url'), '/') . '/' . ltrim($path, '/');
    }
}
