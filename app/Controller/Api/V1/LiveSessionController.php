<?php

namespace App\Controller\Api\V1;

use App\Controller\Api\ApiController;
use App\Handler\Api\LiveSessionHandler;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class LiveSessionController extends ApiController
{
    public function __construct(
        private readonly LiveSessionHandler $liveSessionHandler
    ) {
    }

    /**
     * Get session detail and join info.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function joinSession(Request $request, int $sessionId): JsonResponse
    {
        try {
            $data = $this->liveSessionHandler->getJoinSessionData($request->user(), $sessionId);

            return $this->success($data);
        } catch (Throwable $e) {
            $code = $e->getCode();

            if ($code < 100 || $code > 599) {
                $code = Response::HTTP_INTERNAL_SERVER_ERROR;
            }

            return $this->error($e->getMessage(), $code);
        }
    }

    /**
     * Record that the authenticated user joined a session.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function markJoined(Request $request, int $sessionId): JsonResponse
    {
        try {
            $this->liveSessionHandler->recordJoined($request->user(), $sessionId);

            return $this->success(['recorded' => true]);
        } catch (AuthorizationException $exception) {
            return $this->error($exception->getMessage(), Response::HTTP_FORBIDDEN);
        } catch (Throwable $exception) {
            $status = Response::HTTP_NOT_FOUND === $exception->getCode()
                ? Response::HTTP_NOT_FOUND
                : Response::HTTP_BAD_REQUEST;

            return $this->error($exception->getMessage(), $status);
        }
    }

    /**
     * Record that the authenticated user left a session.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function markLeft(Request $request, int $sessionId): JsonResponse
    {
        try {
            $this->liveSessionHandler->recordLeft($request->user(), $sessionId);

            return $this->success(['recorded' => true]);
        } catch (AuthorizationException $exception) {
            return $this->error($exception->getMessage(), Response::HTTP_FORBIDDEN);
        } catch (Throwable $exception) {
            $status = Response::HTTP_NOT_FOUND === $exception->getCode()
                ? Response::HTTP_NOT_FOUND
                : Response::HTTP_BAD_REQUEST;

            return $this->error($exception->getMessage(), $status);
        }
    }

    /**
     * Get recordings for a class.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function recordings(Request $request, int $classId): JsonResponse
    {
        try {
            $data = $this->liveSessionHandler->getRecordings($classId);

            return $this->success(['recordings' => $data]);
        } catch (Throwable $e) {
            return $this->error($e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Get a single session's recording.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function sessionRecording(Request $request, int $sessionId): JsonResponse
    {
        try {
            $data = $this->liveSessionHandler->getRecordingBySession($sessionId);

            return $this->success($data);
        } catch (Throwable $e) {
            $code = $e->getCode();

            if ($code < 100 || $code > 599) {
                $code = Response::HTTP_INTERNAL_SERVER_ERROR;
            }

            return $this->error($e->getMessage(), $code);
        }
    }

    /**
     * Get today's live sessions for authenticated user.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function todaySessions(Request $request): JsonResponse
    {
        try {
            $data = $this->liveSessionHandler->getTodaySessions($request->user());

            return $this->success(['sessions' => $data]);
        } catch (Throwable $e) {
            return $this->error($e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Generate LiveKit token for WebRTC classroom.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function generateToken(Request $request, int $sessionId): JsonResponse
    {
        try {
            $data = $this->liveSessionHandler->generateToken($request->user(), $sessionId);

            return $this->success($data);
        } catch (AuthorizationException $e) {
            return $this->error($e->getMessage(), Response::HTTP_FORBIDDEN);
        } catch (Throwable $e) {
            if (str_contains($e->getMessage(), 'LiveKit chưa được cấu hình')) {
                return $this->error($e->getMessage(), Response::HTTP_SERVICE_UNAVAILABLE);
            }

            $status = str_contains($e->getMessage(), 'không tồn tại')
                ? Response::HTTP_NOT_FOUND
                : Response::HTTP_BAD_REQUEST;

            return $this->error($e->getMessage(), $status);
        }
    }

    /**
     * Get classroom config for device check.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function classroomConfig(Request $request, int $sessionId): JsonResponse
    {
        try {
            $data = $this->liveSessionHandler->getClassroomConfig($request->user(), $sessionId);

            return $this->success($data);
        } catch (Throwable $e) {
            $code = $e->getCode();

            if ($code < 100 || $code > 599) {
                $code = Response::HTTP_INTERNAL_SERVER_ERROR;
            }

            return $this->error($e->getMessage(), $code);
        }
    }

    /**
     * Upload recording URL for a session.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function uploadRecording(Request $request, int $sessionId): JsonResponse
    {
        $request->validate([
            'recording_url' => 'required|url|max:500',
            'duration_minutes' => 'nullable|integer|min:1',
        ]);

        try {
            $this->liveSessionHandler->uploadRecording(
                $request->user(),
                $sessionId,
                $request->input('recording_url')
            );

            return $this->success(['message' => 'Recording đã được lưu'], 'Lưu recording thành công');
        } catch (AuthorizationException $e) {
            return $this->error($e->getMessage(), Response::HTTP_FORBIDDEN);
        } catch (Throwable $e) {
            $code = $e->getCode();

            if ($code < 100 || $code > 599) {
                $code = Response::HTTP_INTERNAL_SERVER_ERROR;
            }

            return $this->error($e->getMessage(), $code);
        }
    }
}
