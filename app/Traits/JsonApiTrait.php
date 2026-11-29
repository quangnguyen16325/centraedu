<?php

namespace App\Traits;

use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

trait JsonApiTrait
{
    /**
     * Return a standardized successful JSON response.
     *
     * @param string $message
     * @param mixed $data
     *
     * @return JsonResponse
     */
    public function jsonSuccess(string $message, mixed $data = null): JsonResponse
    {
        $payload = [
            'status' => 1,
            'message' => $message,
        ];

        if (null !== $data && (!is_array($data) || !empty($data))) {
            $payload['data'] = $data;
        }

        return response()->json($payload, Response::HTTP_OK);
    }

    /**
     * Return an error JSON response.
     *
     * @param string $message
     * @param array $errors
     * @param int $statusCode
     *
     * @return JsonResponse
     */
    public function jsonError(string $message, array $errors = [], int $statusCode = Response::HTTP_UNPROCESSABLE_ENTITY): JsonResponse
    {
        $payload = [
            'status' => 0,
            'message' => $message,
        ];

        if (!empty($errors)) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $statusCode);
    }

    /**
     * Throw an unprocessable entity JSON exception.
     *
     * @param string $message
     * @param string|array|null $field
     *
     * @throws HttpResponseException
     *
     * @return void
     */
    public function throwJsonError(string $message, string|array|null $field = null): void
    {
        $payload = ['status' => 0];

        if (is_string($field) && '' !== $field) {
            $payload['message'] = [$field => [$message]];
        } elseif (is_array($field) && !empty($field)) {
            $payload['message'] = $message;
            $payload['errors'] = $field;
        } else {
            $payload['message'] = $message;
        }

        throw new HttpResponseException(response()->json($payload, Response::HTTP_UNPROCESSABLE_ENTITY));
    }

    /**
     * Throw a forbidden JSON exception.
     *
     * @param string $message
     *
     * @throws HttpResponseException
     *
     * @return void
     */
    public function throwJsonForbidden(string $message): void
    {
        $this->throwExceptionResponse($message, Response::HTTP_FORBIDDEN);
    }

    /**
     * Throw a not found JSON exception.
     *
     * @param string $message
     *
     * @throws HttpResponseException
     *
     * @return void
     */
    public function throwJsonNotFound(string $message): void
    {
        $this->throwExceptionResponse($message, Response::HTTP_NOT_FOUND);
    }

    /**
     * Throw an unauthorized JSON exception.
     *
     * @param string $message
     *
     * @throws HttpResponseException
     *
     * @return void
     */
    public function throwJsonUnauthorized(string $message): void
    {
        $this->throwExceptionResponse($message, Response::HTTP_UNAUTHORIZED);
    }

    /**
     * Throw a bad request JSON exception.
     *
     * @param string $message
     *
     * @throws HttpResponseException
     *
     * @return void
     */
    public function throwJsonBadRequest(string $message): void
    {
        $this->throwExceptionResponse($message, Response::HTTP_BAD_REQUEST);
    }

    /**
     * Throw a conflict JSON exception.
     *
     * @param string $message
     *
     * @throws HttpResponseException
     *
     * @return void
     */
    public function throwJsonConflict(string $message): void
    {
        $this->throwExceptionResponse($message, Response::HTTP_CONFLICT);
    }

    /**
     * Throw a too many requests JSON exception.
     *
     * @param string $message
     *
     * @throws HttpResponseException
     *
     * @return void
     */
    public function throwJsonTooManyRequests(string $message): void
    {
        $this->throwExceptionResponse($message, Response::HTTP_TOO_MANY_REQUESTS);
    }

    /**
     * Throw a JSON exception response with the given status code.
     *
     * @param string $message
     * @param int $statusCode
     *
     * @throws HttpResponseException
     *
     * @return void
     */
    private function throwExceptionResponse(string $message, int $statusCode): void
    {
        $payload = [
            'status' => 0,
            'message' => $message,
        ];

        throw new HttpResponseException(response()->json($payload, $statusCode));
    }
}

