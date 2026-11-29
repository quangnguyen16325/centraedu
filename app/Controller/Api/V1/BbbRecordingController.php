<?php

namespace App\Controller\Api\V1;

use App\Controller\Api\ApiController;
use App\Handler\Api\BbbRecordingApiHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class BbbRecordingController extends ApiController
{
    public function __construct(
        private readonly BbbRecordingApiHandler $handler
    ) {
    }

    /**
     * Get classes with completed recordings for authenticated student.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function getClasses(Request $request): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy thông tin sinh viên', Response::HTTP_FORBIDDEN);
        }

        try {
            $data = $this->handler->getStudentRecordingClasses($masv);

            return $this->success(['classes' => $data]);
        } catch (Throwable $e) {
            return $this->error($e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Get completed BBB recordings for a specific class.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return JsonResponse
     */
    public function getByClass(Request $request, int $classId): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy thông tin sinh viên', Response::HTTP_FORBIDDEN);
        }

        try {
            $data = $this->handler->getRecordingsForClass($masv, $classId);

            return $this->success($data);
        } catch (Throwable $e) {
            $code = $e->getCode();

            if ($code < 100 || $code > 599) {
                $code = Response::HTTP_BAD_REQUEST;
            }

            return $this->error($e->getMessage(), $code);
        }
    }

    /**
     * Get detail of a specific BBB recording.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy thông tin sinh viên', Response::HTTP_FORBIDDEN);
        }

        try {
            $data = $this->handler->getRecordingDetail($masv, $id);

            return $this->success($data);
        } catch (Throwable $e) {
            $code = $e->getCode();

            if ($code < 100 || $code > 599) {
                $code = Response::HTTP_NOT_FOUND;
            }

            return $this->error($e->getMessage(), $code);
        }
    }

    /**
     * Play or stream a specific BBB recording.
     *
     * @param Request $request
     * @param int $id
     *
     * @return Response|JsonResponse
     */
    public function play(Request $request, int $id): Response|JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy thông tin sinh viên', Response::HTTP_FORBIDDEN);
        }

        try {
            return $this->handler->streamRecording($masv, $id);
        } catch (Throwable $e) {
            return $this->error($e->getMessage(), Response::HTTP_NOT_FOUND);
        }
    }

    /**
     * Extract masv from authenticated request user.
     *
     * @param Request $request
     *
     * @return string|null
     */
    private function getMasv(Request $request): ?string
    {
        return $request->user()?->masv ?? null;
    }
}
