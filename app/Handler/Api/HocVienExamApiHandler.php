<?php

namespace App\Handler\Api;

use App\Constants\KiemTraCuoiHocPhanConstants;
use App\Constants\HocVienAssessmentConstants;
use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use App\Handler\Center\KiemTraCuoiHocPhan\RandomExamHandler;
use App\Repository\Center\ExamRepository;
use App\Services\Center\CenterExamOutcomeService;
use App\Services\Center\CenterExamSiteService;
use App\Services\Center\CenterLeadSyncService;
use App\Validators\Request\Api\HocVienAssessmentValidator;
use Carbon\Carbon;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Throwable;

class HocVienExamApiHandler extends KiemTraCuoiHocPhanHandler
{
    public function __construct(
        RandomExamHandler $randomExamHandler,
        CenterLeadSyncService $leadSyncService,
        ExamRepository $examRepository,
        CenterExamOutcomeService $outcomeService,
        private readonly HocVienAssessmentValidator $validator,
        CenterExamSiteService $examSiteService
    ) {
        parent::__construct($randomExamHandler, $leadSyncService, $examRepository, $outcomeService, $examSiteService);
    }

    /**
     * Return one native exam contract.
     *
     * @param Request $request
     * @param int $examId
     *
     * @return JsonResponse
     */
    public function exam(Request $request, int $examId): JsonResponse
    {
        $studentCode = $request->user()?->masv;
        $exam = $this->getById($examId);

        if (!$studentCode
            || !$exam
            || KiemTraCuoiHocPhanConstants::STATUS_PUBLISHED !== $exam->status
            || !$this->canStudentAccessExam($examId, $studentCode, $request->integer('class_id') ?: null)
        ) {
            return $this->error('Bài thi không tồn tại hoặc bạn không có quyền truy cập.', 404);
        }

        return $this->success($this->mapExam($exam));
    }

    /**
     * Start or resume one exam attempt.
     *
     * @param Request $request
     * @param int $examId
     *
     * @return JsonResponse
     */
    public function startAttemptForMobile(Request $request, int $examId): JsonResponse
    {
        $data = $this->validator->validateStart($request);
        $studentCode = $request->user()?->masv;
        $exam = $this->getById($examId);

        if (!$studentCode || !$exam || !$this->canStudentAccessExam($examId, $studentCode, $data['class_id'] ?? null)) {
            return $this->error('Bài thi không tồn tại hoặc bạn không có quyền truy cập.', 404);
        }

        if (KiemTraCuoiHocPhanConstants::STATUS_PUBLISHED !== $exam->status || !$this->isExamOpen($exam)) {
            return $this->error('Bài thi hiện không trong thời gian làm bài.', 422);
        }

        if (!empty($exam->password) && ($data['password'] ?? null) !== $exam->password) {
            return $this->error('Mật khẩu bài thi không chính xác.', 422);
        }

        $attempt = $this->getInProgressAttempt($examId, $studentCode);

        if ($attempt && !$this->isAttemptWithinTimeLimit($attempt)) {
            return $this->error('Lượt thi đã hết thời gian.', 422);
        }

        if (!$attempt && (int)($exam->max_attempts ?? 0) > 0 && $this->getSubmittedAttemptCount($examId, $studentCode) >= (int)$exam->max_attempts) {
            return $this->error('Bạn đã hết lượt thi.', 422);
        }

        try {
            $attemptId = $attempt?->id ?? $this->startAttempt($examId, $studentCode, $request->user()?->id);
        } catch (Throwable) {
            return $this->error('Không thể khởi tạo lượt thi.', 422);
        }

        return $this->attempt($request, (int)$attemptId);
    }

    /**
     * Return an owned exam attempt.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function attempt(Request $request, int $attemptId): JsonResponse
    {
        $attempt = $this->ownedAttempt($request, $attemptId);

        if (!$attempt) {
            return $this->error('Không tìm thấy lượt thi.', 404);
        }

        $exam = $this->getById((int)$attempt->exam_id);
        $questions = $this->getQuestionsForAttempt((int)$attempt->exam_id, $attemptId);

        return $this->success([
            'attempt' => $this->mapAttempt($attempt, $exam),
            'questions' => $this->mapQuestions($questions, false),
            'answers' => $this->extractAttemptAnswers($attempt),
        ]);
    }

    /**
     * Autosave an owned exam attempt.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function saveAnswers(Request $request, int $attemptId): JsonResponse
    {
        $data = $this->validator->validateAnswers($request);
        $attempt = $this->ownedAttempt($request, $attemptId);

        if (!$attempt || HocVienAssessmentConstants::ATTEMPT_STATUS_IN_PROGRESS !== $attempt->status) {
            return $this->error('Lượt thi không còn cho phép lưu.', 422);
        }

        if (!$this->isAttemptWithinTimeLimit($attempt)) {
            return $this->error('Lượt thi đã hết thời gian.', 422);
        }

        $saved = $this->saveDraftAttempt($attemptId, $data['answers']);

        return $this->success([
            'attempt_id' => $attemptId,
            'answers' => $this->extractAttemptAnswers($saved),
            'saved_at' => $saved?->updated_at,
        ], 'Đã lưu câu trả lời.');
    }

    /**
     * Submit an owned exam attempt idempotently.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function submitForMobile(Request $request, int $attemptId): JsonResponse
    {
        $data = $this->validator->validateAnswers($request);

        try {
            return Cache::lock('mobile-exam-submit:' . $attemptId, 15)->block(5, function () use ($request, $attemptId, $data) {
                $attempt = $this->ownedAttempt($request, $attemptId);

                if (!$attempt) {
                    return $this->error('Không tìm thấy lượt thi.', 404);
                }

                if (HocVienAssessmentConstants::ATTEMPT_STATUS_IN_PROGRESS !== $attempt->status) {
                    return $this->result($request, $attemptId);
                }

                if (!$this->isAttemptWithinTimeLimit($attempt)) {
                    return $this->error('Lượt thi đã hết thời gian.', 422);
                }

                $this->submitAttempt($attemptId, $data['answers']);

                return $this->result($request, $attemptId);
            });
        } catch (LockTimeoutException) {
            return $this->error('Lượt thi đang được xử lý. Vui lòng thử lại.', 409);
        }
    }

    /**
     * Return an owned exam result.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function result(Request $request, int $attemptId): JsonResponse
    {
        $attempt = $this->ownedAttempt($request, $attemptId);

        if (!$attempt || HocVienAssessmentConstants::ATTEMPT_STATUS_IN_PROGRESS === $attempt->status) {
            return $this->error('Kết quả chưa sẵn sàng.', 422);
        }

        $exam = $this->getById((int)$attempt->exam_id);
        $canViewAnswers = $this->canShowImmediateResult($exam, $attempt);

        return $this->success([
            'attempt' => $this->mapAttempt($attempt, $exam),
            'can_view_answers' => $canViewAnswers,
            'answers' => $this->extractAttemptAnswers($attempt),
            'questions' => $canViewAnswers
                ? $this->mapQuestions($this->getQuestionsForAttempt((int)$attempt->exam_id, $attemptId), true)
                : [],
        ]);
    }

    private function ownedAttempt(Request $request, int $attemptId): ?object
    {
        $studentCode = $request->user()?->masv;

        return $studentCode ? $this->getStudentAttemptById($attemptId, $studentCode) : null;
    }

    private function isExamOpen(object $exam): bool
    {
        $now = Carbon::now();

        return !($exam->start_time && $now->lt(Carbon::parse($exam->start_time)))
            && !($exam->end_time && $now->gt(Carbon::parse($exam->end_time)));
    }

    private function mapExam(object $exam): array
    {
        return [
            'id' => (int)$exam->id,
            'title' => $exam->title,
            'description' => $exam->description,
            'duration_minutes' => (int)$exam->duration_minutes,
            'max_attempts' => (int)$exam->max_attempts,
            'total_score' => (float)($exam->total_score ?? 10),
            'start_time' => $exam->start_time,
            'end_time' => $exam->end_time,
            'requires_password' => !empty($exam->password),
            'server_time' => now()->toIso8601String(),
        ];
    }

    private function mapAttempt(object $attempt, ?object $exam): array
    {
        $expiresAt = $exam && (int)$exam->duration_minutes > 0
            ? Carbon::parse($attempt->started_at)->addMinutes((int)$exam->duration_minutes)
            : null;

        if ($exam && $exam->end_time) {
            $examEndsAt = Carbon::parse($exam->end_time);
            $expiresAt = !$expiresAt || $examEndsAt->lt($expiresAt) ? $examEndsAt : $expiresAt;
        }

        return [
            'id' => (int)$attempt->id,
            'exam_id' => (int)$attempt->exam_id,
            'status' => $attempt->status,
            'score' => null === $attempt->score ? null : (float)$attempt->score,
            'started_at' => $attempt->started_at,
            'submitted_at' => $attempt->submitted_at,
            'server_time' => now()->toIso8601String(),
            'expires_at' => $expiresAt?->toIso8601String(),
            'remaining_seconds' => $expiresAt ? max(0, now()->diffInSeconds($expiresAt, false)) : null,
        ];
    }

    private function mapQuestions(Collection $questions, bool $includeCorrect): array
    {
        return $questions->map(function (mixed $question) use ($includeCorrect): array {
            $question = is_array($question) ? (object)$question : $question;

            return [
                'id' => (int)$question->id,
                'type' => $question->type ?? $question->question_type ?? 'multiple_choice',
                'content' => $question->content ?? $question->noi_dung ?? null,
                'points' => (float)($question->points ?? 1),
                'options' => collect($question->answers ?? [])->map(function (mixed $answer) use ($includeCorrect): array {
                    $answer = is_array($answer) ? (object)$answer : $answer;
                    $option = ['id' => (int)$answer->id, 'content' => $answer->content ?? null];

                    if ($includeCorrect) {
                        $option['is_correct'] = (bool)($answer->is_correct ?? false);
                    }

                    return $option;
                })->values()->all(),
            ];
        })->values()->all();
    }

    private function success(mixed $data, string $message = 'OK'): JsonResponse
    {
        return response()->json(['success' => true, 'message' => $message, 'data' => $data]);
    }

    private function error(string $message, int $status): JsonResponse
    {
        return response()->json(['success' => false, 'message' => $message], $status);
    }
}
