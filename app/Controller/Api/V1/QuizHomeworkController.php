<?php

namespace App\Controller\Api\V1;

use App\Controller\Api\ApiController;
use App\Handler\Center\BaiTapVeNha\HomeworkAssignmentPreviewHandler;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Handler\Api\HocVienHomeworkSubmissionApiHandler;
use App\Handler\Api\HocVienQuizAttemptApiHandler;
use App\Handler\Api\QuizHomeworkApiHandler;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class QuizHomeworkController extends ApiController
{
    public function __construct(
        private readonly QuizHomeworkApiHandler $handler,
        private readonly HocVienQuizAttemptApiHandler $quizAttemptHandler,
        private readonly HocVienHomeworkSubmissionApiHandler $homeworkSubmissionHandler,
        private readonly HomeworkAssignmentPreviewHandler $assignmentPreviewHandler
    ) {
    }

    /**
     * Render a protected assignment document for mobile.
     *
     * @param Request $request
     * @param int $id
     * @param int $fileId
     *
     * @return Response|StreamedResponse
     */
    public function assignmentPreview(Request $request, int $id, int $fileId): Response|StreamedResponse
    {
        return $this->assignmentPreviewHandler->previewApi($request, $id, $fileId);
    }

    /**
     * Get student quizzes.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function quizList(Request $request): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        return $this->success($this->handler->getStudentQuizzes($masv));
    }

    /**
     * Get quiz for taking.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function quizDetail(Request $request, int $id): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        $data = $this->handler->getQuizForTaking($id, $masv);

        if (!$data) {
            return $this->error('Quiz không tồn tại hoặc không có quyền', 404);
        }

        return $this->success($data);
    }

    /**
     * Start quiz attempt.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function startQuiz(Request $request, int $id): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        try {
            $data = $this->quizAttemptHandler->start($id, $masv);

            return $this->success($data, 'Bắt đầu làm quiz');
        } catch (Exception $e) {
            return $this->error($e->getMessage(), 422);
        }
    }

    /**
     * Submit quiz answers.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function submitQuiz(Request $request, int $attemptId): JsonResponse
    {
        return $this->quizAttemptHandler->submit($request, $attemptId);
    }

    /**
     * Get an owned quiz attempt.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function quizAttempt(Request $request, int $attemptId): JsonResponse
    {
        return $this->quizAttemptHandler->show($request, $attemptId);
    }

    /**
     * Autosave an owned quiz attempt.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function saveQuizAnswers(Request $request, int $attemptId): JsonResponse
    {
        return $this->quizAttemptHandler->save($request, $attemptId);
    }

    /**
     * Upload a file-based quiz answer.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function uploadQuizAttachment(Request $request, int $attemptId): JsonResponse
    {
        return $this->quizAttemptHandler->uploadAttachment($request, $attemptId);
    }

    /**
     * Get a published quiz attempt result.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function quizAttemptResult(Request $request, int $attemptId): JsonResponse
    {
        return $this->quizAttemptHandler->result($request, $attemptId);
    }

    /**
     * Get quiz results.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function quizResults(Request $request, int $id): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        return $this->success($this->handler->getQuizResults($id, $masv));
    }

    /**
     * Get homework list.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function homeworkList(Request $request): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        return $this->success($this->handler->getStudentHomework($masv));
    }

    /**
     * Get homework detail.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function homeworkDetail(Request $request, int $id): JsonResponse
    {
        $masv = $this->getMasv($request);

        if (!$masv) {
            return $this->error('Không tìm thấy mã sinh viên', 403);
        }

        try {
            $data = $this->handler->getHomeworkDetail($id, $masv, $request->query('class_id'));
        } catch (ModelNotFoundException $e) {
            return $this->error($e->getMessage(), 404);
        } catch (InvalidArgumentException $e) {
            return $this->error($e->getMessage(), 422);
        }

        if (!$data) {
            return $this->error('Bài tập không tồn tại', 404);
        }

        return $this->success($data);
    }

    /**
     * Save a homework draft.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function saveHomeworkDraft(Request $request, int $id): JsonResponse
    {
        return $this->homeworkSubmissionHandler->saveDraftForMobile($request, $id);
    }

    /**
     * Submit homework.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function submitHomework(Request $request, int $id): JsonResponse
    {
        return $this->homeworkSubmissionHandler->submitForMobile($request, $id);
    }

    /**
     * Extract masv from authenticated user.
     *
     * @param Request $request
     *
     * @return string|null
     */
    private function getMasv(Request $request): ?string
    {
        return $request->user()->masv ?? null;
    }
}
