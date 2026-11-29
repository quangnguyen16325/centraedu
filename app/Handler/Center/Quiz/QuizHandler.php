<?php

namespace App\Handler\Center\Quiz;

use App\Repository\Center\NotificationRepository;
use App\Repository\Center\QuizRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use stdClass;
use Throwable;
use App\Services\Center\QuizAttemptAndSubmissionService;
use App\Services\Center\QuizBankImportService;
use App\Services\Center\QuizMarkingService;

class QuizHandler
{
    public const MANUAL_GRADING_TYPES = ['long_answer', 'short_answer', 'GHI_AM', 'TAI_FILE', 'VIDEO', 'essay'];
    public const ALLOWED_AUDIO_EXTENSIONS = ['webm', 'mp3', 'm4a', 'ogg', 'wav'];
    public const ALLOWED_FILE_EXTENSIONS = [
        'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx',
        'txt', 'zip', 'rar', '7z',
        'png', 'jpg', 'jpeg', 'gif', 'webp',
    ];
    public const ALLOWED_VIDEO_EXTENSIONS = ['mp4', 'webm', 'mov'];
    public const ALLOWED_MIMES_BY_EXTENSION = [
        'pdf' => ['application/pdf', 'application/x-pdf', 'application/acrobat'],
        'doc' => ['application/msword', 'application/vnd.ms-word', 'application/x-msword'],
        'docx' => [
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/zip',
            'application/x-zip',
        ],
        'xls' => ['application/vnd.ms-excel', 'application/msexcel', 'application/x-msexcel'],
        'xlsx' => [
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/zip',
            'application/x-zip',
        ],
        'ppt' => ['application/vnd.ms-powerpoint', 'application/mspowerpoint', 'application/powerpoint', 'application/x-mspowerpoint'],
        'pptx' => [
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'application/zip',
            'application/x-zip',
        ],
        'txt' => ['text/plain'],
        'zip' => ['application/zip', 'application/x-zip', 'application/x-zip-compressed', 'multipart/x-zip'],
        'rar' => ['application/x-rar-compressed', 'application/vnd.rar', 'application/x-rar', 'application/rar', 'application/octet-stream'],
        '7z' => ['application/x-7z-compressed', 'application/octet-stream'],
        'png' => ['image/png', 'image/apng', 'image/vnd.mozilla.apng'],
        'jpg' => ['image/jpeg', 'image/pjpeg'],
        'jpeg' => ['image/jpeg', 'image/pjpeg'],
        'gif' => ['image/gif'],
        'webp' => ['image/webp'],
        'webm' => ['audio/webm', 'video/webm'],
        'mp3' => ['audio/mpeg', 'audio/mp3', 'audio/x-mp3', 'audio/x-mpeg', 'audio/x-mpg'],
        'm4a' => ['audio/mp4', 'audio/m4a', 'audio/x-m4a', 'audio/aac'],
        'ogg' => ['audio/ogg', 'application/ogg', 'video/ogg'],
        'wav' => ['audio/wav', 'audio/vnd.wave', 'audio/wave', 'audio/x-wav'],
        'mp4' => ['video/mp4'],
        'mov' => ['video/quicktime'],
    ];
    public const DISALLOWED_SUBMISSION_MIMES = [
        'text/html',
        'text/javascript',
        'application/javascript',
        'application/x-javascript',
        'application/x-php',
        'text/x-php',
        'image/svg+xml',
        'application/x-executable',
        'application/x-msdownload',
        'application/x-sh',
        'application/x-bat',
        'application/x-msdos-program',
    ];
    public const MAX_SUBMISSION_FILE_SIZE = 26214400;

    private const AUDIO_DATA_URI_EXT_MAP = [
        'webm' => 'webm',
        'wav' => 'wav',
        'x-wav' => 'wav',
        'mp3' => 'mp3',
        'mpeg' => 'mp3',
        'ogg' => 'ogg',
        'm4a' => 'm4a',
        'x-m4a' => 'm4a',
        'aac' => 'm4a',
        '3gpp' => 'm4a',
    ];

    /**
     * Create the quiz handler.
     *
     * @param QuizRepository $repository
     * @param NotificationRepository $notificationRepository
     *
     * @return void
     */
    public function __construct(
        private readonly QuizRepository $repository,
        private readonly NotificationRepository $notificationRepository,
        private readonly QuizAttemptAndSubmissionService $attemptService,
        private readonly QuizMarkingService $markingService,
        private readonly QuizBankImportService $bankImportService
    ) {
    }

    /**
     * Get student quiz list view data.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getStudentQuizListData(string $masv): array
    {
        $quizzes = $this->repository->getStudentQuizzes($masv);
        $grouped = $quizzes->groupBy(fn ($q) => $q->ten_khoa_hoc ?? 'Lớp độc lập');

        return compact('quizzes', 'grouped');
    }

    /**
     * Get list.
     *
     * @param int|null $lhpId
     * @param string|null $status
     * @param int|null $hocphanId
     * @param string|null $search
     *
     * @return LengthAwarePaginator
     */
    public function getList(?int $lhpId = null, ?string $status = null, ?int $hocphanId = null, ?string $search = null): LengthAwarePaginator
    {
        $query = DB::table('table_center_quiz AS q')
            ->leftJoin('table_center_lophocphan AS clhp', 'q.center_lhp_id', '=', 'clhp.id')
            ->leftJoin('table_center_monhoc AS mh', 'q.hocphan_id', '=', 'mh.id')
            ->leftJoin('table_center_baigiang AS bg', 'q.baigiang_id', '=', 'bg.id')
            ->select('q.*', 'clhp.ten_lop', 'clhp.ma_lop', 'mh.ten_monhoc', 'bg.ten AS ten_baigiang');

        if ($lhpId) {
            $query->where('q.center_lhp_id', $lhpId);
        }

        if ($hocphanId) {
            $query->where('q.hocphan_id', $hocphanId);
        }

        if ($status) {
            $query->where('q.status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('q.title', 'LIKE', "%{$search}%")
                    ->orWhere('clhp.ten_lop', 'LIKE', "%{$search}%")
                    ->orWhere('clhp.ma_lop', 'LIKE', "%{$search}%");
            });
        }

        return $query->orderBy('q.created_at', 'desc')->paginate(15);
    }

    /**
     * Get by id.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getById(int $id): ?object
    {
        return DB::table('table_center_quiz AS q')
            ->leftJoin('table_center_lophocphan AS clhp', 'q.center_lhp_id', '=', 'clhp.id')
            ->leftJoin('table_center_monhoc AS mh', 'q.hocphan_id', '=', 'mh.id')
            ->leftJoin('table_center_baigiang AS bg', 'q.baigiang_id', '=', 'bg.id')
            ->leftJoin('table_giangvien AS gv', 'clhp.id_gv', '=', 'gv.id')
            ->where('q.id', $id)
            ->select('q.*', 'clhp.ten_lop', 'clhp.ma_lop', 'mh.ten_monhoc',
                'bg.ten AS ten_baigiang',
                DB::raw("CONCAT(COALESCE(gv.hodem,''),' ',COALESCE(gv.ten,'')) AS ten_gv"))
            ->first();
    }

    /**
     * Resolve grade_method automatically.
     * - If quiz_type is multiple_choice => always 'auto'
     * - If class has a teacher => 'gv'
     * - If enable_ai_grade => 'ai'
     * - Default fallback => 'peer'
     */
    public static function resolveGradeMethod(?string $quizType, ?int $lhpId, bool $enableAi = false): string
    {
        if ('multiple_choice' === $quizType) {
            return 'auto';
        }

        if ($lhpId) {
            $hasTeacher = DB::table('table_center_lophocphan')->where('id', $lhpId)->whereNotNull('id_gv')->exists();

            if ($hasTeacher) {
                return 'gv';
            }
        }

        if ($enableAi) {
            return 'ai';
        }

        return 'peer';
    }

    /**
     * Validate quiz business rules.
     *
     * @param array $data
     *
     * @throws \Illuminate\Validation\ValidationException
     *
     * @return void
     */
    public function validateQuizBusinessRules(array $data): void
    {
        $type = $data['quiz_type'] ?? '';
        $method = $data['grade_method'] ?? '';
        $total = (float)($data['total_score'] ?? 0);
        $mcScore = (float)($data['multiple_choice_score'] ?? 0);
        $essayScore = (float)($data['essay_score'] ?? 0);

        $errors = [];

        if (in_array($type, ['essay', 'mixed'], true) && 'auto' === $method) {
            $errors['grade_method'] = 'Quiz có tự luận không thể cấu hình Hệ thống tự động chấm.';
        }

        if ('multiple_choice' === $type && in_array($method, ['gv', 'ai', 'peer'], true)) {
            $errors['grade_method'] = 'Quiz 100% trắc nghiệm bắt buộc phải do hệ thống tự chấm (auto).';
        }

        if (abs(($mcScore + $essayScore) - $total) > 0.001) {
            $errors['total_score'] = "Tổng điểm ({$total}) không khớp với Trắc nghiệm ({$mcScore}) + Tự luận ({$essayScore})";
        }

        if ('multiple_choice' === $type && $essayScore > 0) {
            $errors['essay_score'] = 'Quiz trắc nghiệm không được có điểm tự luận.';
        }

        if ('essay' === $type && $mcScore > 0) {
            $errors['multiple_choice_score'] = 'Quiz tự luận không được có điểm trắc nghiệm.';
        }

        if ('mixed' === $type && ($mcScore <= 0 || $essayScore <= 0)) {
            $errors['quiz_type'] = 'Quiz hỗn hợp phải có cả điểm trắc nghiệm và điểm tự luận.';
        }

        if (!empty($errors)) {
            throw \Illuminate\Validation\ValidationException::withMessages($errors);
        }
    }

    /**
     * Create.
     *
     * @param array $data
     *
     * @return int Created Quiz ID
     */
    public function create(array $data): int
    {
        $lhpId = $data['center_lhp_id'] ?? null;
        $quizType = $data['quiz_type'] ?? 'multiple_choice';
        $enableAi = (bool)($data['enable_ai_grade'] ?? false);

        $gradeMethod = $data['grade_method']
            ?? self::resolveGradeMethod($quizType, $lhpId, $enableAi);

        return DB::table('table_center_quiz')->insertGetId([
            'center_lhp_id' => $lhpId,
            'hocphan_id' => $data['hocphan_id'] ?? null,
            'baigiang_id' => $data['baigiang_id'] ?? null,
            'grade_method' => $gradeMethod,
            'enable_ai_grade' => $enableAi ? 1 : 0,
            'hocphan_noidung_id' => $data['hocphan_noidung_id'] ?? null,
            'quiz_type' => $quizType,
            'title' => $data['title'],
            'duration_minutes' => $data['duration_minutes'] ?? 15,
            'max_attempts' => $data['max_attempts'] ?? 3,
            'pass_score' => $data['pass_score'] ?? 50,
            'total_score' => $data['total_score'] ?? 10,
            'multiple_choice_score' => $data['multiple_choice_score'] ?? 10,
            'essay_score' => $data['essay_score'] ?? 0,
            'status' => $data['status'] ?? 'draft',
            'publish_grade' => $data['publish_grade'] ?? 0,
            'mc_count' => $data['mc_count'] ?? 0,
            'essay_count' => $data['essay_count'] ?? 0,
            'start_time' => $data['start_time'] ?? null,
            'end_time' => $data['end_time'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Update.
     *
     * @param int $id
     * @param array $data
     *
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $allowed = [
            'title', 'duration_minutes', 'max_attempts', 'pass_score', 'status',
            'hocphan_noidung_id', 'hocphan_id', 'baigiang_id', 'grade_method', 'enable_ai_grade',
            'quiz_type', 'total_score', 'multiple_choice_score',
            'essay_score', 'publish_grade', 'mc_count', 'essay_count', 'start_time', 'end_time',
        ];

        $updateData = array_intersect_key($data, array_flip($allowed));
        $updateData['updated_at'] = now();

        return DB::table('table_center_quiz')->where('id', $id)->update($updateData) >= 0;
    }

    /**
     * Recalculate points.
     *
     * @param int $quizId
     *
     * @return void
     */
    public function recalculatePoints(int $quizId): void
    {
        $quiz = DB::table('table_center_quiz')->find($quizId);

        if (!$quiz) {
            return;
        }

        $mcPoints = $quiz->mc_count > 0 ? (float)$quiz->multiple_choice_score / $quiz->mc_count : 0;
        $essayPoints = $quiz->essay_count > 0 ? (float)$quiz->essay_score / $quiz->essay_count : 0;

        DB::table('table_center_quiz_question')
            ->where('quiz_id', $quizId)
            ->whereIn('type', self::MANUAL_GRADING_TYPES)
            ->update(['points' => $essayPoints]);

        DB::table('table_center_quiz_question')
            ->where('quiz_id', $quizId)
            ->whereNotIn('type', array_merge(self::MANUAL_GRADING_TYPES, ['AUDIO_TRAC_NGHIEM']))
            ->update(['points' => $mcPoints]);

        DB::table('table_center_quiz_question')
            ->where('quiz_id', $quizId)
            ->where('type', 'AUDIO_TRAC_NGHIEM')
            ->update(['points' => 0]);
    }

    /**
     * Delete.
     *
     * @param int $id
     *
     * @throws Throwable
     *
     * @return bool
     */
    public function delete(int $id): bool
    {
        DB::transaction(function () use ($id) {
            $questionIds = DB::table('table_center_quiz_question')
                ->where('quiz_id', $id)
                ->pluck('id');

            DB::table('table_center_quiz_answer')->whereIn('question_id', $questionIds)->delete();
            DB::table('table_center_quiz_question')->where('quiz_id', $id)->delete();
            DB::table('table_center_quiz_attempt')->where('quiz_id', $id)->delete();
            DB::table('table_center_quiz')->where('id', $id)->delete();
        });

        return true;
    }

    /**
     * Get questions.
     *
     * @param int $quizId
     *
     * @return Collection
     */
    public function getQuestions(int $quizId): Collection
    {
        $questions = DB::table('table_center_quiz_question')
            ->where('quiz_id', $quizId)
            ->orderBy('sort_order')
            ->get();

        $ids = $questions->pluck('id')->toArray();
        $answers = DB::table('table_center_quiz_answer')
            ->whereIn('question_id', $ids)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('question_id');

        foreach ($questions as $q) {
            $q->answers = $answers->get($q->id) ?? collect();
        }

        return $questions;
    }

    /**
     * Add question.
     *
     * @param int $quizId
     * @param array $data
     *
     * @return int
     */
    public function addQuestion(int $quizId, array $data): int
    {
        $quiz = DB::table('table_center_quiz')->find($quizId);
        $type = $data['type'] ?? 'single';
        $isManual = in_array($type, self::MANUAL_GRADING_TYPES);

        $currentCount = DB::table('table_center_quiz_question')
            ->where('quiz_id', $quizId)
            ->where(function ($q) use ($isManual) {
                if ($isManual) {
                    $q->whereIn('type', self::MANUAL_GRADING_TYPES);
                } else {
                    $q->whereNotIn('type', self::MANUAL_GRADING_TYPES);
                }
            })->count();

        if ($isManual) {
            if ($quiz->essay_count > 0 && $currentCount >= $quiz->essay_count) {
                return 0;
            }
            $points = $quiz->essay_count > 0 ? (float)$quiz->essay_score / $quiz->essay_count : 0;
        } else {
            if ($quiz->mc_count > 0 && $currentCount >= $quiz->mc_count) {
                return 0;
            }
            $points = $quiz->mc_count > 0 ? (float)$quiz->multiple_choice_score / $quiz->mc_count : 0;
        }

        $maxOrder = DB::table('table_center_quiz_question')
            ->where('quiz_id', $quizId)->max('sort_order') ?? 0;

        $qId = DB::table('table_center_quiz_question')->insertGetId([
            'quiz_id' => $quizId,
            'parent_id' => null,
            'type' => $type,
            'content' => $data['content'],
            'explanation' => $data['explanation'] ?? null,
            'points' => ('AUDIO_TRAC_NGHIEM' === $type) ? 0 : $points,
            'options_json' => $data['options_json'] ?? null,
            'sort_order' => $maxOrder + 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (!empty($data['answers'])) {
            $this->saveAnswers($qId, $data['answers']);
        }

        if (!empty($data['children'])) {
            $this->syncChildren($qId, $quizId, $data['children'], $points);
        }

        return $qId;
    }

    /**
     * Update question.
     *
     * @param int $questionId
     * @param array $data
     *
     * @return bool
     */
    public function updateQuestion(int $questionId, array $data): bool
    {
        $type = $data['type'] ?? 'single';
        $updateData = [
            'type' => $type,
            'content' => $data['content'],
            'explanation' => $data['explanation'] ?? null,
            'options_json' => $data['options_json'] ?? null,
            'updated_at' => now(),
        ];

        if (isset($data['points'])) {
            $updateData['points'] = $data['points'];
        }

        DB::table('table_center_quiz_question')->where('id', $questionId)->update($updateData);
        DB::table('table_center_quiz_answer')->where('question_id', $questionId)->delete();

        if (!empty($data['answers'])) {
            $this->saveAnswers($questionId, $data['answers']);
        }

        if (isset($data['children'])) {
            $q = DB::table('table_center_quiz_question')->find($questionId);
            $points = $q->points;

            if ('AUDIO_TRAC_NGHIEM' === $type) {
                $quiz = DB::table('table_center_quiz')->find($q->quiz_id);
                $points = $quiz->mc_count > 0 ? (float)$quiz->multiple_choice_score / $quiz->mc_count : 0;
                DB::table('table_center_quiz_question')->where('id', $questionId)->update(['points' => 0]);
            }

            $this->syncChildren($questionId, $q->quiz_id, $data['children'], $points);
        }

        return true;
    }

    /**
     * Get create view data.
     *
     * @return array
     */
    public function getCreateViewData(): array
    {
        return [
            'subjects' => DB::table('table_center_monhoc')
                ->orderBy('ten_monhoc')
                ->select('id', 'ten_monhoc')
                ->get(),
            'baiGiangs' => DB::table('table_center_baigiang')
                ->orderBy('sort_order')
                ->select('id', 'ten')
                ->limit(200)
                ->get(),
        ];
    }

    /**
     * Get show view data.
     *
     * @param int $id
     *
     * @return array|null
     */
    public function getShowViewData(int $id): ?array
    {
        $quiz = $this->getById($id);

        if (!$quiz) {
            return null;
        }

        $questions = $this->getQuestions($id);
        $attempts = $this->getAttempts($id);
        $subjects = $this->repository->getSubjectsForQuiz();
        $qbStats = $this->getQuestionBankStats();
        $qbAll = $this->repository->getQuestionBankForImport();
        $allGroups = $this->repository->getQuestionGroupsForImport();
        $mcCountLoaded = 0;
        $essayCountLoaded = 0;

        foreach ($questions as $question) {
            if (in_array($question->type, self::MANUAL_GRADING_TYPES, true)) {
                $essayCountLoaded++;
            } else {
                $mcCountLoaded++;
            }
        }

        return compact(
            'quiz',
            'questions',
            'attempts',
            'subjects',
            'mcCountLoaded',
            'essayCountLoaded',
            'qbStats',
            'qbAll',
            'allGroups'
        );
    }

    /**
     * Add question from request.
     *
     * @param int $quizId
     * @param Request $request
     *
     * @return int
     */
    public function addQuestionFromRequest(int $quizId, Request $request): int
    {
        return $this->addQuestion($quizId, $this->buildQuestionPayload($request));
    }

    /**
     * Update question from request.
     *
     * @param int $questionId
     * @param Request $request
     *
     * @return bool
     */
    public function updateQuestionFromRequest(int $questionId, Request $request): bool
    {
        return $this->updateQuestion($questionId, $this->buildQuestionPayload($request));
    }

    /**
     * Import questions from exam.
     *
     * @param int $quizId
     * @param array $examQuestionIds
     *
     * @return int
     */
    public function importQuestionsFromExam(int $quizId, array $examQuestionIds): int
    {
        return $this->bankImportService->importQuestionsFromExam(
            $quizId, $examQuestionIds,
            fn (int $qId, array $qData) => $this->addQuestion($qId, $qData)
        );
    }

    /**
     * Get ajax group items.
     *
     * @param int $groupId
     *
     * @return Collection
     */
    public function getAjaxGroupItems(int $groupId): Collection
    {
        return $this->bankImportService->getAjaxGroupItems($groupId);
    }

    /**
     * Get ajax exams.
     *
     * @return Collection
     */
    public function getAjaxExams(): Collection
    {
        return $this->bankImportService->getAjaxExams();
    }

    /**
     * Get ajax exam questions.
     *
     * @param string $examId
     *
     * @return array|Collection
     */
    public function getAjaxExamQuestions(string $examId): array|Collection
    {
        return $this->bankImportService->getAjaxExamQuestions($examId);
    }

    /**
     * Get AI grade view data.
     *
     * @param string|null $status
     *
     * @return array
     */
    public function getAiGradeViewData(?string $status = null): array
    {
        return $this->markingService->getAiGradeViewData($status);
    }

    /**
     * Send submission reminders to students who have not submitted a quiz.
     *
     * @param int $quizId
     * @param string|null $studentCode
     * @param bool $isCenterAdmin
     * @param string $teacherEmail
     * @param string $sender
     *
     * @return array
     */
    public function sendSubmissionReminder(
        int $quizId,
        ?string $studentCode,
        bool $isCenterAdmin,
        string $teacherEmail,
        string $sender
    ): array {
        return $this->markingService->sendSubmissionReminder($quizId, $studentCode, $isCenterAdmin, $teacherEmail, $sender);
    }

    /**
     * Get marking list view data.
     *
     * @param bool $isCenterAdmin
     * @param string $teacherEmail
     * @param array $filters
     *
     * @return array
     */
    public function getMarkingListViewData(bool $isCenterAdmin, string $teacherEmail, array $filters = []): array
    {
        return $this->markingService->getMarkingListViewData($isCenterAdmin, $teacherEmail, $filters);
    }

    /**
     * Get marking detail view data.
     *
     * @param int $quizId
     * @param bool $isCenterAdmin
     * @param string $teacherEmail
     * @param array $filters
     *
     * @return array
     */
    public function getMarkingDetailViewData(int $quizId, bool $isCenterAdmin, string $teacherEmail, array $filters = []): array
    {
        return $this->markingService->getMarkingDetailViewData($quizId, $isCenterAdmin, $teacherEmail, $filters);
    }

    /**
     * Get quiz preview data.
     *
     * @param int $quizId
     * @param bool $isCenterAdmin
     * @param string $teacherEmail
     *
     * @return array
     */
    public function getQuizPreviewData(int $quizId, bool $isCenterAdmin, string $teacherEmail): array
    {
        $quiz = $this->getById($quizId);

        if (!$quiz) {
            abort(404);
        }

        if (!$isCenterAdmin) {
            $classIds = $this->getTeacherClassIdsByEmail($teacherEmail);
            $this->ensureTeacherCanAccessQuiz($quiz, $classIds);
        }

        $questions = $this->getQuestions($quizId);

        return [
            'quiz' => $quiz,
            'questions' => $questions,
        ];
    }

    /**
     * Get questions for a legacy program exam trial.
     *
     * @param int $examId
     *
     * @return array
     */
    public function getLegacyProgramPreviewData(int $examId): array
    {
        $exam = $this->repository->getLegacyProgramExam($examId);
        abort_unless($exam, 404);

        return [
            'exam' => $exam,
            'questions' => $this->getQuestionsFromDeThiSource($exam),
        ];
    }

    /**
     * Get attempt marking view data.
     *
     * @param int $attemptId
     * @param bool $isCenterAdmin
     * @param string $teacherEmail
     *
     * @return array
     */
    public function getAttemptMarkingViewData(int $attemptId, bool $isCenterAdmin, string $teacherEmail): array
    {
        return $this->markingService->getAttemptMarkingViewData($attemptId, $isCenterAdmin, $teacherEmail);
    }

    /**
     * Toggle publish grades for quiz.
     *
     * @param int $quizId
     * @param int $publish
     * @param bool $isCenterAdmin
     * @param string $teacherEmail
     *
     * @return array
     */
    public function togglePublishGrades(int $quizId, int $publish, bool $isCenterAdmin, string $teacherEmail): array
    {
        return $this->markingService->togglePublishGrades($quizId, $publish, $isCenterAdmin, $teacherEmail);
    }

    /**
     * Export marking CSV.
     *
     * @param int $quizId
     * @param bool $isCenterAdmin
     * @param string $teacherEmail
     *
     * @return array
     */
    public function exportMarkingCsv(int $quizId, bool $isCenterAdmin, string $teacherEmail): array
    {
        return $this->markingService->exportMarkingCsv($quizId, $isCenterAdmin, $teacherEmail);
    }

    /**
     * Save manual grade from actor.
     *
     * @param int $attemptId
     * @param array $manualGrades
     * @param string|null $teacherFeedback
     * @param bool $isCenterAdmin
     * @param string $teacherEmail
     *
     * @return array
     */
    public function saveManualGradeFromActor(
        int $attemptId,
        array $manualGrades,
        ?string $teacherFeedback,
        bool $isCenterAdmin,
        string $teacherEmail
    ): array {
        return $this->markingService->saveManualGradeFromActor($attemptId, $manualGrades, $teacherFeedback, $isCenterAdmin, $teacherEmail);
    }

    /**
     * Override AI grade.
     *
     * @param int $attemptId
     * @param float $score
     *
     * @return bool
     */
    public function overrideAiGrade(int $attemptId, float $score): bool
    {
        return $this->markingService->overrideAiGrade($attemptId, $score);
    }

    /**
     * Get teacher class ids by email.
     *
     * @param string $email
     *
     * @return array
     */
    public function getTeacherClassIdsByEmail(string $email): array
    {
        return $this->markingService->getTeacherClassIdsByEmail($email);
    }

    /**
     * Ensure teacher can access quiz.
     *
     * @param object $quiz
     * @param array $classIds
     *
     * @return void
     */
    public function ensureTeacherCanAccessQuiz(object $quiz, array $classIds): void
    {
        $this->markingService->ensureTeacherCanAccessQuiz($quiz, $classIds);
    }

    /**
     * Ensure teacher can access attempt.
     *
     * @param object $attempt
     * @param array $classIds
     *
     * @return void
     */
    public function ensureTeacherCanAccessAttempt(object $attempt, array $classIds): void
    {
        $this->markingService->ensureTeacherCanAccessAttempt($attempt, $classIds);
    }

    /**
     * Get summary status counts for the quiz management index.
     *
     * @param int|null $lhpId
     * @param string|null $search
     *
     * @return object|null
     */
    public function getIndexStats(?int $lhpId = null, ?string $search = null): ?object
    {
        $statsQuery = DB::table('table_center_quiz AS q')
            ->leftJoin('table_center_lophocphan AS clhp', 'q.center_lhp_id', '=', 'clhp.id');

        if ($lhpId) {
            $statsQuery->where('q.center_lhp_id', $lhpId);
        }

        if ($search) {
            $statsQuery->where(function ($q) use ($search): void {
                $q->where('q.title', 'LIKE', "%{$search}%")
                    ->orWhere('clhp.ten_lop', 'LIKE', "%{$search}%")
                    ->orWhere('clhp.ma_lop', 'LIKE', "%{$search}%");
            });
        }

        return $statsQuery->selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN q.status = 'published' THEN 1 ELSE 0 END) as published,
            SUM(CASE WHEN q.status = 'draft' THEN 1 ELSE 0 END) as draft,
            SUM(CASE WHEN q.status = 'closed' THEN 1 ELSE 0 END) as closed
        ")->first();
    }

    /**
     * Build question payload.
     *
     * @param Request $request
     *
     * @return array
     */
    private function buildQuestionPayload(Request $request): array
    {
        $loai = (string)$request->input('loai', 'CHON_MOT');
        $typeMap = [
            'CHON_MOT' => 'single',
            'DUNG_SAI' => 'single',
            'CHON_NHIEU' => 'multiple',
            'NOI' => 'matching',
            'TL_NGAN' => 'short_answer',
            'DICH_CAU' => 'short_answer',
            'VIET_LAI_CAU' => 'short_answer',
            'TL_DAI' => 'long_answer',
            'DICH_DOAN' => 'long_answer',
        ];
        $answers = [];

        if ('NOI' === $loai) {
            foreach ($request->input('pairs', []) as $pair) {
                if (!empty($pair['left'])) {
                    $answers[] = [
                        'content' => $pair['left'],
                        'match_content' => $pair['right'] ?? '',
                        'is_correct' => 1,
                    ];
                }
            }
        } elseif (in_array($loai, ['CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI'], true)) {
            foreach ($request->input('options', []) as $option) {
                if (!empty($option['text'])) {
                    $answers[] = [
                        'content' => $option['text'],
                        'is_correct' => !empty($option['is_correct']) ? 1 : 0,
                    ];
                }
            }
        }

        return [
            'content' => $request->input('content') ?? $request->input('noi_dung'),
            'type' => $typeMap[$loai] ?? $loai,
            'explanation' => $request->input('explanation') ?? $request->input('giai_thich'),
            'options_json' => $this->prepareOptionsJson($request),
            'answers' => $answers,
            'children' => $this->prepareChildrenFromRequest($request),
        ];
    }

    /**
     * Prepare options json.
     *
     * @param Request $request
     *
     * @return string|null
     */
    private function prepareOptionsJson(Request $request): ?string
    {
        $loai = $request->input('loai');
        $json = $request->input('complex_options_json');

        if ('VUNG_NONG' === $loai) {
            $data = $json ? json_decode($json, true) : [];

            if (!is_array($data)) {
                $data = [];
            }

            if ($request->hasFile('hotspot_image')) {
                $path = $request->file('hotspot_image')->store('quiz/hotspots', 'r2');
                $data['image'] = config('filesystems.disks.r2.url') . '/' . $path;
            }

            $data['coords_text'] = $request->input('hotspot_coords');

            return json_encode($data);
        }

        if ('AUDIO_TRAC_NGHIEM' === $loai) {
            $data = $json ? json_decode($json, true) : [];

            if (!is_array($data)) {
                $data = [];
            }

            $source = $request->input('audio_source', 'upload');
            $url = $request->input('audio_url');
            $image = trim((string)$request->input('audio_image_existing'));

            if ('upload' === $source && $request->hasFile('audio_file')) {
                $path = $request->file('audio_file')->store('quiz/audio', 'r2');
                $url = config('filesystems.disks.r2.url') . '/' . $path;
            } elseif ('library' === $source) {
                $url = $this->getBaiGiangAudioUrl((int)$request->input('audio_baigiang_id'), $url);
            }

            if ($request->hasFile('audio_image')) {
                $imagePath = $request->file('audio_image')->store('quiz/audio-images', 'r2');
                $image = config('filesystems.disks.r2.url') . '/' . $imagePath;
            } elseif (!$image && !empty($data['image'])) {
                $image = $data['image'];
            }

            $data['audio'] = $url;
            $data['audio_source'] = $source;
            $data['baigiang_id'] = $request->input('audio_baigiang_id');

            if ($image) {
                $data['image'] = $image;
            } else {
                unset($data['image']);
            }

            return json_encode($data);
        }

        if (in_array($loai, ['TAI_FILE', 'GHI_AM'], true)) {
            $data = $json ? json_decode($json, true) : [];

            if (!is_array($data)) {
                $data = [];
            }

            $data['allowed_extensions'] = $request->input('allowed_extensions');
            $data['max_duration'] = $request->input('max_duration');

            return json_encode($data);
        }

        return $json;
    }

    /**
     * Prepare children from request.
     *
     * @param Request $request
     *
     * @return array
     */
    private function prepareChildrenFromRequest(Request $request): array
    {
        $children = [];

        if ('AUDIO_TRAC_NGHIEM' !== $request->input('loai') || !$request->has('audio_children')) {
            return $children;
        }

        $typeMap = [
            'CHON_MOT' => 'single',
            'CHON_NHIEU' => 'multiple',
        ];

        foreach ($request->input('audio_children') as $child) {
            if (empty($child['noi_dung'])) {
                continue;
            }

            $childAnswers = [];

            foreach ($child['options'] ?? [] as $option) {
                if (!empty($option['text'])) {
                    $childAnswers[] = [
                        'content' => $option['text'],
                        'is_correct' => !empty($option['is_correct']) ? 1 : 0,
                    ];
                }
            }

            $childType = $child['loai'] ?? 'CHON_MOT';
            $children[] = [
                'content' => $child['noi_dung'],
                'type' => $typeMap[$childType] ?? $childType,
                'answers' => $childAnswers,
            ];
        }

        return $children;
    }

    /**
     * Get bai giang audio url.
     *
     * @param int $baiGiangId
     * @param string|null $defaultUrl
     *
     * @return string|null
     */
    private function getBaiGiangAudioUrl(int $baiGiangId, ?string $defaultUrl = null): ?string
    {
        if ($baiGiangId <= 0) {
            return $defaultUrl;
        }

        $baiGiang = DB::table('table_center_baigiang')->where('id', $baiGiangId)->first();

        if (!$baiGiang) {
            return $defaultUrl;
        }

        return $baiGiang->url ?? $baiGiang->file_path ?? $defaultUrl;
    }

    /**
     * Get questions from de thi source.
     *
     * @param object $deThi
     *
     * @return array
     */
    private function getQuestionsFromDeThiSource(object $deThi): array
    {
        $questionIds = [];

        if ('auto' === $deThi->nguon_cau_hoi) {
            $total = (int)$deThi->so_cau;
            $phanBoDe = (int)$deThi->phan_bo_de;
            $phanBoTrungBinh = (int)$deThi->phan_bo_tb;
            $phanBoKho = (int)$deThi->phan_bo_kho;
            $soCauDe = round($total * $phanBoDe / 100);
            $soCauTrungBinh = round($total * $phanBoTrungBinh / 100);
            $soCauKho = $total - $soCauDe - $soCauTrungBinh;

            $questionBankQuery = DB::table('table_center_question_bank');

            if ($deThi->monhoc_id) {
                $questionBankQuery->where('monhoc_id', $deThi->monhoc_id);
            }

            if ($deThi->category_id) {
                $questionBankQuery->where('category_id', $deThi->category_id);
            }

            if ($soCauDe > 0) {
                $questionIds = array_merge(
                    $questionIds,
                    (clone $questionBankQuery)->where('do_kho', 'de')->inRandomOrder()->limit($soCauDe)->pluck('id')->toArray()
                );
            }

            if ($soCauTrungBinh > 0) {
                $questionIds = array_merge(
                    $questionIds,
                    (clone $questionBankQuery)->where('do_kho', 'trung_binh')->inRandomOrder()->limit($soCauTrungBinh)->pluck('id')->toArray()
                );
            }

            if ($soCauKho > 0) {
                $questionIds = array_merge(
                    $questionIds,
                    (clone $questionBankQuery)->where('do_kho', 'kho')->inRandomOrder()->limit($soCauKho)->pluck('id')->toArray()
                );
            }
        } elseif ($deThi->noi_dung_json) {
            $json = json_decode($deThi->noi_dung_json, true);
            $questionIds = $json['question_ids'] ?? [];
        }

        if (empty($questionIds)) {
            return [];
        }

        $questionBankQuestions = DB::table('table_center_question_bank')->whereIn('id', $questionIds)->get();
        $questions = [];
        $loaiMap = [
            'CHON_MOT' => 'single',
            'CHON_NHIEU' => 'multiple',
            'NOI' => 'matching',
            'TL_DAI' => 'long_answer',
            'TL_NGAN' => 'short_answer',
        ];

        foreach ($questionBankQuestions as $questionBankQuestion) {
            $question = new stdClass();
            $question->id = 'dethi_qb_' . $questionBankQuestion->id;
            $question->content = $questionBankQuestion->noi_dung;
            $question->type = $loaiMap[$questionBankQuestion->loai] ?? 'single';
            $question->answers = [];

            if ('matching' === $question->type) {
                $pairs = json_decode($questionBankQuestion->pairs_json ?? $questionBankQuestion->options_json ?? '[]', true) ?: [];

                foreach ($pairs as $pair) {
                    $answer = new stdClass();
                    $answer->content = $pair['left'] ?? $pair['text'] ?? '';
                    $answer->match_content = $pair['right'] ?? $pair['match_key'] ?? '';
                    $answer->is_correct = 1;

                    if ($answer->content) {
                        $question->answers[] = $answer;
                    }
                }
            } elseif (in_array($question->type, ['single', 'multiple'], true)) {
                foreach (['a', 'b', 'c', 'd'] as $letter) {
                    $field = 'dap_an_' . $letter;

                    if ($questionBankQuestion->$field) {
                        $answer = new stdClass();
                        $answer->content = $questionBankQuestion->$field;
                        $answer->is_correct = ($questionBankQuestion->dap_an_dung === strtoupper($letter)) ? 1 : 0;
                        $question->answers[] = $answer;
                    }
                }
            }

            $questions[] = $question;
        }

        return $questions;
    }

    private function saveAnswers(int $questionId, array $answers): void
    {
        foreach ($answers as $i => $a) {
            DB::table('table_center_quiz_answer')->insert([
                'question_id' => $questionId,
                'content' => $a['content'],
                'match_content' => $a['match_content'] ?? null,
                'is_correct' => $a['is_correct'] ?? 0,
                'sort_order' => $i + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    private function syncChildren(int $parentId, int $quizId, array $childrenData, float $points): void
    {
        $existingChildrenIds = DB::table('table_center_quiz_question')
            ->where('parent_id', $parentId)
            ->pluck('id');

        DB::table('table_center_quiz_answer')->whereIn('question_id', $existingChildrenIds)->delete();
        DB::table('table_center_quiz_question')->where('parent_id', $parentId)->delete();

        foreach ($childrenData as $idx => $cd) {
            $childId = DB::table('table_center_quiz_question')->insertGetId([
                'quiz_id' => $quizId,
                'parent_id' => $parentId,
                'type' => $cd['type'] ?? 'single',
                'content' => $cd['content'],
                'points' => $points,
                'sort_order' => $idx + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (!empty($cd['answers'])) {
                $this->saveAnswers($childId, $cd['answers']);
            }
        }
    }

    /**
     * Delete question.
     *
     * @param int $questionId
     *
     * @return bool
     */
    public function deleteQuestion(int $questionId): bool
    {
        DB::table('table_center_quiz_answer')->where('question_id', $questionId)->delete();

        return DB::table('table_center_quiz_question')->where('id', $questionId)->delete() > 0;
    }

    /**
     * Shuffle questions.
     *
     * @param int $quizId
     *
     * @return void
     */
    public function shuffleQuestions(int $quizId): void
    {
        $questions = DB::table('table_center_quiz_question')->where('quiz_id', $quizId)->get()->shuffle();

        foreach ($questions as $i => $q) {
            DB::table('table_center_quiz_question')->where('id', $q->id)->update(['sort_order' => $i + 1]);
        }
    }

    /**
     * Import questions.
     *
     * @param int $quizId
     * @param array $qbIds
     *
     * @return int
     */
    public function importQuestions(int $quizId, array $qbIds): int
    {
        return $this->bankImportService->importQuestions($quizId, $qbIds);
    }

    /**
     * Import group.
     *
     * @param int $quizId
     * @param int $groupId
     *
     * @return int
     */
    public function importGroup(int $quizId, int $groupId): int
    {
        return $this->bankImportService->importGroup($quizId, $groupId);
    }

    /**
     * Import group items.
     *
     * @param int $quizId
     * @param array $refs
     *
     * @return int
     */
    public function importGroupItems(int $quizId, array $refs): int
    {
        return $this->bankImportService->importGroupItems($quizId, $refs);
    }

    /**
     * Get attempts.
     *
     * @param int $quizId
     * @param string|null $masv
     *
     * @return array
     */
    public function getAttempts(int $quizId, ?string $masv = null): array
    {
        return $this->attemptService->getAttempts($quizId, $masv);
    }

    /**
     * Get attempt count.
     *
     * @param int $quizId
     * @param string $masv
     *
     * @return int
     */
    public function getAttemptCount(int $quizId, string $masv): int
    {
        return $this->attemptService->getAttemptCount($quizId, $masv);
    }

    /**
     * Start attempt.
     *
     * @param int $quizId
     * @param string $masv
     *
     * @return int
     */
    public function startAttempt(int $quizId, string $masv): int
    {
        return $this->attemptService->startAttempt($quizId, $masv);
    }

    /**
     * Get student quiz attempt by id and student code.
     *
     * @param int $id
     * @param string $masv
     *
     * @return object|null
     */
    public function getStudentAttemptById(int $id, string $masv): ?object
    {
        return $this->attemptService->getStudentAttemptById($id, $masv);
    }

    /**
     * Check if quiz attempt is within time limit.
     *
     * @param object $attempt
     *
     * @return bool
     */
    public function isAttemptWithinTimeLimit(object $attempt): bool
    {
        return $this->attemptService->isAttemptWithinTimeLimit($attempt);
    }

    /**
     * Process and validate quiz submission answers and files.
     *
     * @param int $quizId
     * @param int $attemptId
     * @param array $answers
     * @param array $files
     *
     * @throws InvalidArgumentException
     *
     * @return array
     */
    public function processSubmissionAnswers(int $quizId, int $attemptId, array $answers, array $files): array
    {
        return $this->attemptService->processSubmissionAnswers($quizId, $attemptId, $answers, $files);
    }

    /**
     * Submit attempt.
     *
     * @param int $attemptId
     * @param array $submittedAnswers
     *
     * @return object
     */
    public function submitAttempt(int $attemptId, array $submittedAnswers): object
    {
        return $this->attemptService->submitAttempt($attemptId, $submittedAnswers);
    }

    /**
     * Generate random quiz.
     *
     * @param int $quizId
     * @param int $count
     * @param int|null $monhocId
     * @param string|null $doKho
     * @param int|null $categoryId
     *
     * @return int
     */
    public function generateRandomQuiz(int $quizId, int $count, ?int $monhocId = null, ?string $doKho = null, ?int $categoryId = null): int
    {
        return $this->bankImportService->generateRandomQuiz($quizId, $count, $monhocId, $doKho, $categoryId);
    }

    /**
     * Get question bank stats.
     *
     * @return array
     */
    public function getQuestionBankStats(): array
    {
        return $this->bankImportService->getQuestionBankStats();
    }

    /**
     * Get attempt by id.
     *
     * @param int $id
     * @return object|null
     */
    public function getAttemptById(int $id): ?object
    {
        return $this->attemptService->getAttemptById($id);
    }

    /**
     * Get marking quizzes.
     *
     * @param array|null $classIds
     *
     * @return Collection
     */
    public function getMarkingQuizzes(?array $classIds = null): Collection
    {
        return $this->markingService->getMarkingQuizzes($classIds);
    }

    /**
     * Get attempts for quiz.
     *
     * @param int $quizId
     * @param array|null $classIds
     *
     * @return Collection
     */
    public function getAttemptsForQuiz(int $quizId, ?array $classIds = null): Collection
    {
        return $this->markingService->getAttemptsForQuiz($quizId, $classIds);
    }

    /**
     * Save manual grade.
     *
     * @param int $attemptId
     * @param array $grades
     * @param string|null $feedback
     *
     * @return bool
     */
    public function saveManualGrade(int $attemptId, array $grades, ?string $feedback = null): bool
    {
        return $this->markingService->saveManualGrade($attemptId, $grades, $feedback);
    }
}
