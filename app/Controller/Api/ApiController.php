<?php

namespace App\Controller\Api;

use App\Controller\Controller;
use Illuminate\Http\JsonResponse;

class ApiController extends Controller
{
    /**
     * Return a success JSON response.
     *
     * @param mixed $data
     * @param string $message
     * @param int $code
     *
     * @return JsonResponse
     */
    protected function success(mixed $data = null, string $message = 'OK', int $code = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $code, [], JSON_UNESCAPED_UNICODE);
    }

    /**
     * Return an error JSON response.
     *
     * @param string $message
     * @param int $code
     * @param mixed $errors
     *
     * @return JsonResponse
     */
    protected function error(string $message = 'Error', int $code = 400, mixed $errors = null): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if (null !== $errors) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }

    /**
     * Return a paginated JSON response.
     *
     * @param mixed $paginator
     * @param string $message
     *
     * @return JsonResponse
     */
    protected function paginated(mixed $paginator, string $message = 'OK'): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $paginator->items(),
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    /**
     * Convert a Handler result to a JSON response.
     *
     * @param array $result
     *
     * @return JsonResponse
     */
    protected function handlerResult(array $result): JsonResponse
    {
        if (!$result['success']) {
            return $this->error($result['message'], $result['code'], $result['errors'] ?? null);
        }

        return $this->success($result['data'] ?? null, $result['message'], $result['code']);
    }
}
