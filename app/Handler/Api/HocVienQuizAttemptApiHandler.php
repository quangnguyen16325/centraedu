<?php

namespace App\Handler\Api;

use App\Constants\HocVienAssessmentConstants;
use App\Handler\Center\Quiz\QuizHandler;
use App\Repository\Api\HocVienQuizAttemptApiRepository;
use App\Repository\Center\NotificationRepository;
use App\Repository\Center\QuizRepository;
use App\Services\Api\HocVienQuizApiService;
use App\Services\Center\QuizAttemptAndSubmissionService;
use App\Services\Center\QuizBankImportService;
use App\Services\Center\QuizMarkingService;
use App\Validators\Request\Api\HocVienAssessmentValidator;
use Carbon\Carbon;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

class HocVienQuizAttemptApiHandler extends QuizHandler
{
    /**
     * Create the student quiz attempt API handler.
     *
     * @param HocVienQuizAttemptApiRepository $repository
     * @param QuizRepository $quizRepository
     * @param HocVienAssessmentValidator $validator
     * @param HocVienQuizApiService $quizApiService
     * @param NotificationRepository $notificationRepository
     * @param QuizAttemptAndSubmissionService $attemptService
     * @param QuizMarkingService $markingService
     * @param QuizBankImportService $bankImportService
     *
     * @return void
     */
    public function __construct(
        private readonly HocVienQuizAttemptApiRepository $repository,
        private readonly QuizRepository $quizRepository,
        private readonly HocVienAssessmentValidator $validator,
        private readonly HocVienQuizApiService $quizApiService,
        NotificationRepository $notificationRepository,
        QuizAttemptAndSubmissionService $attemptService,
        QuizMarkingService $markingService,
        QuizBankImportService $bankImportService
    ) {
        parent::__construct(
            $quizRepository,
            $notificationRepository,
            $attemptService,
            $markingService,
            $bankImportService
        );
    }

    /**
     * Start or resume a quiz attempt.
     *
     * @param int $quizId
     * @param string $studentCode
     *
     * @return array
     */
    public function start(int $quizId, string $studentCode): array
    {
        $quiz = $this->quizRepository->getQuizForMobile($quizId);
        $enrolledClassIds = $this->quizRepository->getEnrolledClassIdsByMasv($studentCode);

        if (!$quiz
            || !in_array((int)$quiz->center_lhp_id, $enrolledClassIds, true)
            || 'published' !== $quiz->status
            || isset($quiz->is_active) && 1 !== (int)$quiz->is_active
        ) {
            throw new RuntimeException('Quiz không tồn tại hoặc bạn không có quyền truy cập.');
        }

        $now = Carbon::now();

        if (!empty($quiz->start_time) && $now->lt(Carbon::parse($quiz->start_time))) {
            throw new RuntimeException('Quiz chưa đến thời gian làm bài.');
        }

        if (!empty($quiz->end_time) && $now->gt(Carbon::parse($quiz->end_time))) {
            throw new RuntimeException('Quiz đã hết thời gian làm bài.');
        }

        try {
            return Cache::lock($this->attemptLockKey($quizId, $studentCode), 10)
                ->block(3, function () use ($quiz, $quizId, $studentCode): array {
                    $attempt = $this->repository->findInProgressAttempt($quizId, $studentCode);
                    $resumed = null !== $attempt;

                    if ($attempt && $this->isExpired($attempt, $quiz)) {
                        $this->submitAttempt($attempt->id, $this->decodeAnswers($attempt));
                        $attempt = null;
                        $resumed = false;
                    }

                    if (!$attempt && $this->repository->countAttempts($quizId, $studentCode) >= (int)($quiz->max_attempts ?? 1)) {
                        throw new RuntimeException('Bạn đã hết lượt làm quiz.');
                    }

                    $attemptId = $attempt?->id ?? $this->repository->createAttempt($quizId, $studentCode);
                    $attempt = $this->repository->findOwnedAttempt($attemptId, $studentCode);

                    return array_merge([
                        'attempt_id' => (int)$attemptId,
                        'resumed' => $resumed,
                    ], $this->resolveTiming($attempt, $quiz));
                });
        } catch (LockTimeoutException) {
            throw new RuntimeException('Không thể khởi tạo lượt làm quiz. Vui lòng thử lại.');
        }
    }

    /**
     * Return an owned quiz attempt.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function show(Request $request, int $attemptId): JsonResponse
    {
        $attempt = $this->ownedAttempt($request, $attemptId);

        if (!$attempt) {
            return $this->error('Không tìm thấy lượt làm quiz.', 404);
        }

        $quiz = $this->quizRepository->getQuizForMobile((int)$attempt->quiz_id);

        return $this->success($this->mapAttempt($attempt, $quiz));
    }

    /**
     * Autosave an owned quiz attempt.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function save(Request $request, int $attemptId): JsonResponse
    {
        $studentCode = $request->user()?->masv;
        $attempt = $studentCode ? $this->repository->findOwnedAttempt($attemptId, $studentCode) : null;

        if (!$attempt || HocVienAssessmentConstants::ATTEMPT_STATUS_IN_PROGRESS !== $attempt->status) {
            return $this->error('Lượt làm quiz không còn cho phép lưu.', 422);
        }

        $quiz = $this->quizRepository->getQuizForMobile((int)$attempt->quiz_id);

        if (!$quiz || $this->isExpired($attempt, $quiz)) {
            return $this->error('Lượt làm quiz đã hết thời gian.', 422);
        }

        $data = $this->validator->validateAnswers($request);
        $questions = $this->quizRepository->getQuizQuestionsForMobile((int)$attempt->quiz_id);

        try {
            $answers = $this->quizApiService->normalizeAnswers(
                $data['answers'],
                $questions,
                $this->decodeAnswers($attempt)
            );
        } catch (RuntimeException $exception) {
            return $this->error($exception->getMessage(), 422);
        }

        if (!$this->repository->saveAnswers($attemptId, $studentCode, $answers)) {
            return $this->error('Lượt làm quiz không còn cho phép lưu.', 422);
        }

        return $this->show($request, $attemptId);
    }

    /**
     * Upload and persist a file-based quiz answer.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function uploadAttachment(Request $request, int $attemptId): JsonResponse
    {
        $data = $this->validator->validateQuizAttachment($request);
        $studentCode = $request->user()?->masv;
        $attempt = $studentCode ? $this->repository->findOwnedAttempt($attemptId, $studentCode) : null;

        if (!$attempt || HocVienAssessmentConstants::ATTEMPT_STATUS_IN_PROGRESS !== $attempt->status) {
            return $this->error('Lượt làm quiz không còn cho phép tải tệp.', 422);
        }

        $quiz = $this->quizRepository->getQuizForMobile((int)$attempt->quiz_id);

        if (!$quiz || $this->isExpired($attempt, $quiz)) {
            return $this->error('Lượt làm quiz đã hết thời gian.', 422);
        }

        $question = $this->repository->findOwnedUploadQuestion(
            $attemptId,
            $studentCode,
            (int)$data['question_id']
        );

        if (!$question) {
            return $this->error('Câu hỏi không tồn tại hoặc không nhận tệp.', 404);
        }

        try {
            $uploaded = $this->quizApiService->storeAnswerAttachment(
                $data['file'],
                $studentCode,
                $attemptId,
                $question
            );
        } catch (RuntimeException $exception) {
            return $this->error($exception->getMessage(), 422);
        }

        $answers = $this->decodeAnswers($attempt);
        $answers[(string)$question->id] = $uploaded['answer_value'];

        if (!$this->repository->saveAnswers($attemptId, $studentCode, $answers)) {
            return $this->error('Không thể lưu tệp vào bài làm quiz.', 422);
        }

        return $this->success($uploaded, 'Tải tệp câu trả lời thành công.');
    }

    /**
     * Submit an owned quiz attempt idempotently.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function submit(Request $request, int $attemptId): JsonResponse
    {
        $studentCode = $request->user()?->masv;

        if (!$studentCode) {
            return $this->error('Endpoint này chỉ dành cho học viên.', 403);
        }

        $ownedAttempt = $this->repository->findOwnedAttempt($attemptId, $studentCode);

        if (!$ownedAttempt) {
            return $this->error('Không tìm thấy lượt làm quiz.', 404);
        }

        try {
            return Cache::lock($this->attemptLockKey((int)$ownedAttempt->quiz_id, $studentCode), 10)
                ->block(3, function () use ($request, $attemptId, $studentCode) {
                    $attempt = $this->repository->findOwnedAttempt($attemptId, $studentCode);

                    if (!$attempt) {
                        return $this->error('Không tìm thấy lượt làm quiz.', 404);
                    }

                    if (HocVienAssessmentConstants::ATTEMPT_STATUS_IN_PROGRESS === $attempt->status) {
                        $quiz = $this->quizRepository->getQuizForMobile((int)$attempt->quiz_id);

                        if (!$quiz) {
                            return $this->error('Không tìm thấy quiz.', 404);
                        }

                        $answers = $this->decodeAnswers($attempt);

                        if (!$this->isExpired($attempt, $quiz)) {
                            $data = $this->validator->validateAnswers($request);
                            $answers = $this->quizApiService->normalizeAnswers(
                                $data['answers'],
                                $this->quizRepository->getQuizQuestionsForMobile((int)$attempt->quiz_id),
                                $answers
                            );
                        }

                        $this->submitAttempt($attemptId, $answers);
                        $attempt = $this->repository->findOwnedAttempt($attemptId, $studentCode);
                    }

                    $quiz = $this->quizRepository->getQuizForMobile((int)$attempt->quiz_id);

                    return $this->success($this->mapAttempt($attempt, $quiz), 'Nộp bài thành công.');
                });
        } catch (LockTimeoutException) {
            return $this->error('Lượt làm quiz đang được xử lý. Vui lòng thử lại.', 409);
        } catch (RuntimeException $exception) {
            return $this->error($exception->getMessage(), 422);
        }
    }

    /**
     * Return a published result with question review data.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function result(Request $request, int $attemptId): JsonResponse
    {
        $attempt = $this->ownedAttempt($request, $attemptId);

        if (!$attempt) {
            return $this->error('Không tìm thấy lượt làm quiz.', 404);
        }

        if (HocVienAssessmentConstants::ATTEMPT_STATUS_SUBMITTED !== $attempt->status) {
            return $this->error('Quiz chưa được nộp.', 422);
        }

        $quiz = $this->quizRepository->getQuizForMobile((int)$attempt->quiz_id);

        if (!$quiz || 1 !== (int)($quiz->publish_grade ?? 0)) {
            return $this->error('Giảng viên chưa công bố kết quả quiz.', 403);
        }

        $answers = $this->decodeAnswers($attempt);
        $questions = $this->quizRepository->getQuizQuestionsForMobile((int)$attempt->quiz_id)
            ->map(fn (object $question): array => $this->quizApiService->mapResultQuestion(
                $question,
                $answers[(string)$question->id] ?? $answers[$question->id] ?? null
            ))
            ->values();

        return $this->success([
            'attempt' => $this->mapAttempt($attempt, $quiz),
            'questions' => $questions,
        ]);
    }

    /**
     * Find a quiz attempt owned by the authenticated student.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return object|null
     */
    private function ownedAttempt(Request $request, int $attemptId): ?object
    {
        $studentCode = $request->user()?->masv;

        return $studentCode ? $this->repository->findOwnedAttempt($attemptId, $studentCode) : null;
    }

    /**
     * Map an attempt without exposing unpublished results.
     *
     * @param object $attempt
     * @param object|null $quiz
     *
     * @return array
     */
    private function mapAttempt(object $attempt, ?object $quiz): array
    {
        $resultPublished = $quiz && 1 === (int)($quiz->publish_grade ?? 0);
        $canViewResult = $resultPublished
            && HocVienAssessmentConstants::ATTEMPT_STATUS_SUBMITTED === $attempt->status;
        $timing = $quiz ? $this->resolveTiming($attempt, $quiz) : [];

        return [
            'id' => (int)$attempt->id,
            'quiz_id' => (int)$attempt->quiz_id,
            'status' => $attempt->status,
            'answers' => json_decode((string)($attempt->answers ?? '[]'), true) ?: [],
            'score' => $canViewResult && null !== $attempt->score ? (float)$attempt->score : null,
            'correct_count' => $canViewResult ? (int)$attempt->correct_count : null,
            'total_questions' => (int)$attempt->total_questions,
            'grading_status' => $attempt->grading_status,
            'result_published' => $resultPublished,
            'started_at' => $attempt->started_at,
            'submitted_at' => $attempt->submitted_at,
            'updated_at' => $attempt->updated_at,
        ] + $timing;
    }

    /**
     * Resolve server-authoritative attempt timing.
     *
     * @param object $attempt
     * @param object $quiz
     *
     * @return array
     */
    private function resolveTiming(object $attempt, object $quiz): array
    {
        $serverTime = Carbon::now();
        $expiresAt = Carbon::parse($attempt->started_at)
            ->addMinutes(max(1, (int)($quiz->duration_minutes ?? 1)));

        if (!empty($quiz->end_time)) {
            $quizEnd = Carbon::parse($quiz->end_time);

            if ($quizEnd->lt($expiresAt)) {
                $expiresAt = $quizEnd;
            }
        }

        $remainingSeconds = HocVienAssessmentConstants::ATTEMPT_STATUS_IN_PROGRESS === $attempt->status
            ? max(0, $expiresAt->getTimestamp() - $serverTime->getTimestamp())
            : 0;

        return [
            'server_time' => $serverTime->toIso8601String(),
            'expires_at' => $expiresAt->toIso8601String(),
            'remaining_seconds' => $remainingSeconds,
            'can_save' => $remainingSeconds > 0,
            'can_submit' => HocVienAssessmentConstants::ATTEMPT_STATUS_IN_PROGRESS === $attempt->status,
        ];
    }

    /**
     * Determine whether an attempt has reached its server deadline.
     *
     * @param object $attempt
     * @param object $quiz
     *
     * @return bool
     */
    private function isExpired(object $attempt, object $quiz): bool
    {
        return 0 === $this->resolveTiming($attempt, $quiz)['remaining_seconds'];
    }

    /**
     * Decode persisted quiz answers.
     *
     * @param object $attempt
     *
     * @return array
     */
    private function decodeAnswers(object $attempt): array
    {
        $answers = json_decode((string)($attempt->answers ?? '[]'), true);

        return is_array($answers) ? $answers : [];
    }

    /**
     * Build the lock key shared by start and submit operations.
     *
     * @param int $quizId
     * @param string $studentCode
     *
     * @return string
     */
    private function attemptLockKey(int $quizId, string $studentCode): string
    {
        return 'mobile-quiz:' . $quizId . ':' . $studentCode;
    }

    /**
     * Build a successful API response.
     *
     * @param mixed $data
     * @param string $message
     *
     * @return JsonResponse
     */
    private function success(mixed $data, string $message = 'OK'): JsonResponse
    {
        return response()->json(['success' => true, 'message' => $message, 'data' => $data]);
    }

    /**
     * Build an error API response.
     *
     * @param string $message
     * @param int $status
     *
     * @return JsonResponse
     */
    private function error(string $message, int $status): JsonResponse
    {
        return response()->json(['success' => false, 'message' => $message], $status);
    }
}
