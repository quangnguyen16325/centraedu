<?php

namespace App\Handler\Api;

use App\Constants\HocVienAssessmentConstants;
use App\Constants\HocVienLearningContentConstants;
use App\Handler\Center\BaiTapVeNha\SinhVienHomeWorkHandler;
use App\Repository\Api\HocVienQuizAttemptApiRepository;
use App\Repository\Center\QuizRepository;
use App\Repository\Center\SinhVienHomeWorkRepository;
use App\Services\Api\HocVienAssetService;
use App\Services\Api\HocVienQuizApiService;
use App\Services\Api\StudentHomeworkScopeService;
use App\Services\Center\StudentCurriculumService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;

class QuizHomeworkApiHandler extends SinhVienHomeWorkHandler
{
    public function __construct(
        private readonly QuizRepository $quizRepo,
        private readonly SinhVienHomeWorkRepository $homeworkRepository,
        private readonly HocVienAssetService $assetService,
        private readonly HocVienQuizAttemptApiRepository $quizAttemptRepository,
        private readonly HocVienQuizApiService $quizApiService,
        private readonly StudentCurriculumService $curriculumService,
        private readonly StudentHomeworkScopeService $mobileScope
    ) {
        parent::__construct($homeworkRepository, $curriculumService, $mobileScope, $assetService);
    }

    /**
     * Get quizzes for student's enrolled classes.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getStudentQuizzes(string $masv): array
    {
        $enrolledIds = $this->quizRepo->getEnrolledClassIdsByMasv($masv);

        if (empty($enrolledIds)) {
            return ['quizzes' => []];
        }

        $quizzes = $this->quizRepo->getActiveQuizzesWithQuestionsByClassIds($enrolledIds);
        $attemptSummaries = $this->quizAttemptRepository->getAttemptSummaries(
            $quizzes->pluck('id')->all(),
            $masv
        );

        $quizzes->transform(function ($q) use ($attemptSummaries) {
            $summary = $attemptSummaries->get((int)$q->id);
            $attemptCount = (int)($summary->attempt_count ?? 0);
            $activeAttempt = !empty($summary->active_started_at)
                ? (object)['started_at' => $summary->active_started_at]
                : null;
            $availability = $this->resolveQuizAvailability($q);
            $q->attempt_count = $attemptCount;
            $q->max_attempts = $q->max_attempts ?? 1;
            $q->has_in_progress_attempt = $activeAttempt && !$this->isAttemptExpired($activeAttempt, $q);
            $q->availability_status = $availability;
            $q->can_take = 'available' === $availability
                && ($q->has_in_progress_attempt || $attemptCount < $q->max_attempts);

            return $q;
        });

        return [
            'quizzes' => $quizzes->map(fn ($q) => [
                'id' => $q->id,
                'title' => $q->title ?? null,
                'class_id' => (int)$q->center_lhp_id,
                'class_name' => $q->ten_lop,
                'quiz_type' => $q->quiz_type ?? null,
                'question_count' => (int)($q->question_count ?? 0),
                'duration_minutes' => $q->duration_minutes ?? null,
                'total_score' => $q->total_score ?? null,
                'pass_score' => $q->pass_score ?? null,
                'start_time' => $q->start_time ?? null,
                'end_time' => $q->end_time ?? null,
                'attempt_count' => $q->attempt_count,
                'max_attempts' => $q->max_attempts,
                'has_in_progress_attempt' => $q->has_in_progress_attempt,
                'availability_status' => $q->availability_status,
                'can_take' => $q->can_take,
                'is_active' => (bool)$q->is_active,
                'result_published' => 1 === (int)($q->publish_grade ?? 0),
            ])->values(),
        ];
    }

    /**
     * Get quiz detail with questions for taking.
     *
     * @param int $quizId
     * @param string $masv
     *
     * @return array|null
     */
    public function getQuizForTaking(int $quizId, string $masv): ?array
    {
        $quiz = $this->quizRepo->getQuizForMobile($quizId);

        if (!$quiz) {
            return null;
        }

        $enrolledIds = $this->quizRepo->getEnrolledClassIdsByMasv($masv);

        if (!in_array((int)$quiz->center_lhp_id, $enrolledIds, true)
            || 'published' !== $quiz->status
            || isset($quiz->is_active) && 1 !== (int)$quiz->is_active
        ) {
            return null;
        }

        $availability = $this->resolveQuizAvailability($quiz);
        $questions = $this->quizRepo->getQuizQuestionsForMobile($quizId);
        $questionCount = $questions->where('type', '!=', 'AUDIO_TRAC_NGHIEM')->count();
        $questionItems = 'available' === $availability
            ? $questions
                ->map(fn (object $question): array => $this->quizApiService->mapQuestion($question))
                ->values()
            : collect();

        return [
            'quiz' => [
                'id' => $quiz->id,
                'title' => $quiz->title ?? null,
                'class_id' => (int)$quiz->center_lhp_id,
                'class_name' => $quiz->ten_lop ?? null,
                'quiz_type' => $quiz->quiz_type ?? null,
                'question_count' => $questionCount,
                'duration_minutes' => $quiz->duration_minutes ?? null,
                'total_score' => $quiz->total_score ?? null,
                'pass_score' => $quiz->pass_score ?? null,
                'max_attempts' => $quiz->max_attempts ?? 1,
                'start_time' => $quiz->start_time ?? null,
                'end_time' => $quiz->end_time ?? null,
                'availability_status' => $availability,
                'result_published' => 1 === (int)($quiz->publish_grade ?? 0),
            ],
            'questions' => $questionItems,
        ];
    }

    /**
     * Get quiz attempt results.
     *
     * @param int $quizId
     * @param string $masv
     *
     * @return array
     */
    public function getQuizResults(int $quizId, string $masv): array
    {
        $quiz = $this->quizRepo->getQuizForMobile($quizId);
        $enrolledIds = $this->quizRepo->getEnrolledClassIdsByMasv($masv);

        if (!$quiz || !in_array((int)$quiz->center_lhp_id, $enrolledIds, true)) {
            return ['result_published' => false, 'attempts' => []];
        }

        $attempts = $this->quizAttemptRepository->getOwnedAttempts($quizId, $masv);
        $resultPublished = 1 === (int)($quiz->publish_grade ?? 0);
        $totalScore = (float)($quiz->total_score ?? 0);

        return [
            'result_published' => $resultPublished,
            'attempts' => collect($attempts)->map(function (object $attempt) use ($resultPublished, $totalScore): array {
                $canViewResult = $resultPublished
                    && HocVienAssessmentConstants::ATTEMPT_STATUS_SUBMITTED === $attempt->status;

                return [
                    'id' => (int)$attempt->id,
                    'status' => $attempt->status,
                    'grading_status' => $attempt->grading_status ?? null,
                    'score' => $canViewResult && null !== $attempt->score ? (float)$attempt->score : null,
                    'total_score' => $canViewResult ? $totalScore : null,
                    'percentage' => $canViewResult && $totalScore > 0 && null !== $attempt->score
                        ? round((float)$attempt->score / $totalScore * 100, 1)
                        : null,
                    'correct_count' => $canViewResult ? (int)($attempt->correct_count ?? 0) : null,
                    'total_questions' => (int)($attempt->total_questions ?? 0),
                    'started_at' => $attempt->started_at ?? $attempt->created_at ?? null,
                    'submitted_at' => $attempt->submitted_at ?? null,
                ];
            })->values(),
        ];
    }

    /**
     * Get student homework list.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getStudentHomework(string $masv): array
    {
        $data = $this->getMobileIndexData($masv);

        $items = $data['homework']->map(function ($h): array {
            $classIds = [(int)$h->center_lhp_id_fk];

            return [
                'id' => $h->id,
                'title' => $h->tieu_de ?? $h->ten ?? null,
                'class_id' => (int)$h->center_lhp_id_fk,
                'class_ids' => $classIds,
                'course_id' => isset($h->khoa_hoc_id) ? (int)$h->khoa_hoc_id : null,
                'in_curriculum' => (bool)$h->in_curriculum,
                'source' => $h->source,
                'class_name' => $h->ten_lop ?? null,
                'course_name' => $h->ten_khoa_hoc ?? null,
                'teacher' => $h->ten_gv ?? null,
                'type' => $h->loai_bai_tap ?? 'file',
                'deadline' => $h->han_nop ?? null,
                'total_score' => $h->total_score ?? 0,
                'has_submitted' => (bool)($h->my_has_submission ?? !empty($h->my_sub_id)),
                'has_draft' => (bool)($h->my_is_draft ?? false),
                'my_score' => ($h->my_result_visible ?? false) ? ($h->my_visible_score ?? null) : null,
                'status' => $this->resolveHwStatus($h),
            ];
        })->values();

        return ['homework' => $items];
    }

    /**
     * Get homework detail.
     *
     * @param int $id
     * @param string $masv
     * @param mixed $classId
     *
     * @throws InvalidArgumentException|ModelNotFoundException
     *
     * @return array|null
     */
    public function getHomeworkDetail(int $id, string $masv, mixed $classId = null): ?array
    {
        $classId = $this->normalizeClassId($classId);
        $homework = $this->findMobileHomework($masv, $id, $classId);

        if (!$homework) {
            return null;
        }

        $classId = (int)$homework->center_lhp_id_fk;
        $data = $this->getDetail($id, $masv, $classId, false, $homework);

        if (!$data) {
            return null;
        }

        $hw = $data['hw'];
        $hw->ten_lop = $homework->ten_lop ?? $hw->ten_lop;
        $state = $data['attemptState'];
        $resultSubmission = $data['resultSubmission'];
        $questions = $data['questions']->map(fn ($question) => $this->quizApiService->mapHomeworkQuestion($question))->values();

        return [
            'homework' => [
                'id' => $hw->id,
                'class_id' => $classId,
                'course_id' => isset($homework->khoa_hoc_id) ? (int)$homework->khoa_hoc_id : null,
                'in_curriculum' => (bool)$homework->in_curriculum,
                'source' => $homework->source,
                'title' => $hw->tieu_de ?? $hw->ten ?? null,
                'description' => $hw->noi_dung ?? $hw->mo_ta ?? null,
                'class_name' => $hw->ten_lop ?? null,
                'type' => $hw->loai_bai_tap ?? 'file',
                'deadline' => $hw->han_nop ?? null,
                'total_score' => $hw->total_score ?? 0,
                'max_attempts' => $state['max_attempts'],
                'allowed_file_types' => $data['allowedTypesArray'] ?? [],
                'max_file_size_kb' => $data['maxFileSize'] ?? 10240,
            ],
            'submission_state' => [
                'can_submit' => $state['can_submit'],
                'attempt_count' => $state['attempt_count'],
                'remaining_attempts' => $state['remaining_attempts'],
                'deadline_passed' => $state['deadline_passed'],
                'is_passed' => $state['is_passed'],
                'best_score' => $state['best_score'],
                'can_view_result' => $state['can_view_result'],
            ],
            'submission' => $data['submission'] ? [
                'id' => $data['submission']->id,
                'status' => $data['submission']->submit_status ?? null,
                'content' => $data['submission']->noi_dung_bai_lam ?? null,
                'file' => $data['submission']->file_dinh_kem ?? null,
                'score' => $state['can_view_result'] && $resultSubmission
                    ? ($resultSubmission->final_score ?? $resultSubmission->diem ?? null)
                    : null,
                'feedback' => $state['can_view_result'] && $resultSubmission
                    ? ($resultSubmission->nhan_xet ?? null)
                    : null,
                'submitted_at' => $data['submission']->ngay_nop ?? null,
                'quiz_answers' => json_decode($data['submission']->quiz_answers ?? '[]', true),
            ] : null,
            'questions' => $questions,
            'delivery' => [
                'mode' => 'webview',
                'webview_launch' => [
                    'url' => url('/api/v1/hv/homework/' . $id . '/webview'),
                    'method' => 'POST',
                    'class_id' => $classId,
                    'requires_authentication' => true,
                ],
                'native_supported' => !$questions->contains(fn (array $question): bool => !$question['native_supported']),
                'unsupported_question_ids' => $questions->where('native_supported', false)->pluck('id')->values(),
                'answer_field' => 'quiz_answers',
                'requires_class_id' => true,
                'webview_requires_session' => true,
            ],
            'assignment_items' => $data['assignmentItems'],
            'files' => array_map(function (array $file) use ($id, $classId): array {
                if (in_array($file['renderer'], ['office', 'pdf'], true) && $file['can_preview']) {
                    $file['preview_url'] = route('api.hv.homework.assignment_preview', ['id' => $id, 'fileId' => $file['id'], 'class_id' => $classId]);
                    $file['requires_authentication'] = true;
                    $file['preview_format'] = 'pdf' === $file['renderer'] ? 'pdf' : 'html';
                }

                return $file;
            }, $data['assignmentFiles']),
            'submitted_files' => $this->mapSubmittedFiles($data['submission']),
        ];
    }

    /**
     * Resolve homework status label.
     *
     * @param object $h
     *
     * @return string
     */
    private function resolveHwStatus(object $h): string
    {
        if (!empty($h->my_sub_id)
            && HocVienAssessmentConstants::HOMEWORK_SUBMISSION_STATUS_DRAFT === ($h->my_submit_status ?? null)
        ) {
            return HocVienAssessmentConstants::HOMEWORK_SUBMISSION_STATUS_DRAFT;
        }

        if (!empty($h->my_sub_id) && ($h->my_result_visible ?? false) && null !== ($h->my_visible_score ?? null)) {
            return 'graded';
        }

        if (!empty($h->my_sub_id)) {
            return 'submitted';
        }

        if (!empty($h->han_nop) && now()->gt($h->han_nop)) {
            return 'overdue';
        }

        return 'pending';
    }

    /**
     * Normalize an optional class context from the API request.
     *
     * @param mixed $classId
     *
     * @throws InvalidArgumentException
     *
     * @return int|null
     */
    private function normalizeClassId(mixed $classId): ?int
    {
        if (null === $classId || '' === $classId) {
            return null;
        }

        if (is_int($classId) && $classId > 0) {
            return $classId;
        }

        if (is_string($classId) && ctype_digit($classId) && (int)$classId > 0) {
            return (int)$classId;
        }

        throw new InvalidArgumentException('Mã lớp học không hợp lệ.');
    }

    /**
     * Map one homework attachment for mobile.
     *
     * @param object $file
     *
     * @return array
     */
    private function mapAttachment(object $file): array
    {
        $name = $file->file_name ?? $file->ten ?? 'tai-lieu';
        $url = $file->file_path ?? $file->url ?? null;
        $type = strtolower(pathinfo($name, PATHINFO_EXTENSION) ?: 'file');
        $metadata = $this->assetService->buildMetadata($type, (int)($file->id ?? 0), $name, $url, (int)($file->size_bytes ?? $file->file_size ?? 0));

        return array_merge([
            'id' => (int)($file->id ?? 0),
            'name' => $name,
            'mime_type' => $file->mime_type ?? HocVienLearningContentConstants::MIME_TYPES[$type] ?? null,
        ], $metadata);
    }

    /**
     * Map submitted attachment files.
     *
     * @param object|null $submission
     *
     * @return array
     */
    private function mapSubmittedFiles(?object $submission): array
    {
        if (!$submission) {
            return [];
        }

        $files = $this->homeworkRepository->getSubmissionAttachments((int)$submission->id)
            ->map(fn ($file) => $this->mapAttachment($file));

        if (!empty($submission->file_dinh_kem)) {
            $files->prepend($this->mapAttachment((object)[
                'id' => 0,
                'file_name' => basename((string)parse_url($submission->file_dinh_kem, PHP_URL_PATH)),
                'file_path' => $submission->file_dinh_kem,
            ]));
        }

        return $files->values()->all();
    }

    /**
     * Resolve quiz availability at the current server time.
     *
     * @param object $quiz
     *
     * @return string
     */
    private function resolveQuizAvailability(object $quiz): string
    {
        $now = Carbon::now();

        if (!empty($quiz->start_time) && $now->lt(Carbon::parse($quiz->start_time))) {
            return 'upcoming';
        }

        if (!empty($quiz->end_time) && $now->gt(Carbon::parse($quiz->end_time))) {
            return 'closed';
        }

        return 'available';
    }

    /**
     * Determine whether an in-progress attempt has expired.
     *
     * @param object $attempt
     * @param object $quiz
     *
     * @return bool
     */
    private function isAttemptExpired(object $attempt, object $quiz): bool
    {
        $expiresAt = Carbon::parse($attempt->started_at)
            ->addMinutes(max(1, (int)($quiz->duration_minutes ?? 1)));

        if (!empty($quiz->end_time) && Carbon::parse($quiz->end_time)->lt($expiresAt)) {
            $expiresAt = Carbon::parse($quiz->end_time);
        }

        return Carbon::now()->gte($expiresAt);
    }
}
