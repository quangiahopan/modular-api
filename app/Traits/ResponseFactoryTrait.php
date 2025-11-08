<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * @method JsonResponse responseOk
 * @method JsonResponse responseCreated
 * @method JsonResponse responseNoContent
 * @method JsonResponse responseUnauthorized
 */
trait ResponseFactoryTrait
{
    public function responseOk(mixed $data = [], string $message = ''): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ]);
    }

    public function responseCreated(mixed $data, string $message = ''): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], Response::HTTP_CREATED);
    }

    public function responseNoContent(string $message = ''): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    public function responseUnauthorized(string $message = ''): JsonResponse
    {
        return response()->json([
            'success' => false,
            'code' => Response::HTTP_UNAUTHORIZED,
            'message' => $message ?: trans('auth.failed')
        ], Response::HTTP_UNAUTHORIZED);
    }
}
