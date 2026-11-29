<?php

namespace App\Services\Center;

use App\Constants\CenterNotificationConstants;
use App\Repository\Center\NotificationRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class QuizMarkingService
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

    public function __construct(
        private readonly NotificationRepository $notificationRepository,
        private readonly QuizAttemptAndSubmissionService $attemptService
    ) {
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
        $query = DB::table('table_center_quiz_attempt AS a')
            ->leftJoin('table_center_quiz AS q', 'a.quiz_id', '=', 'q.id')
            ->where('q.grade_method', 'ai')
            ->select(
                'a.*',
                'q.title AS quiz_title',
                'q.pass_score',
                'q.total_score'
            )
            ->orderByDesc('a.submitted_at');

        if ($status) {
            $query->where('a.ai_grading_status', $status);
        }

        $attempts = $query->paginate(20);
        $stats = [
            'total' => $this->getAiAttemptCount(),
            'done' => $this->getAiAttemptCount('done'),
            'pending' => $this->getAiPendingAttemptCount(),
            'failed' => $this->getAiAttemptCount('failed'),
        ];
        $aiAvailable = AiGradingService::isAvailable();

        return compact('attempts', 'stats', 'aiAvailable');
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
        $quiz = $this->getById($quizId);

        if (!$quiz) {
            abort(404);
        }

        if (!$isCenterAdmin) {
            $this->ensureTeacherCanAccessQuiz($quiz, $this->getTeacherClassIdsByEmail($teacherEmail));
        }

        $studentsQuery = DB::table('table_center_sv_lophocphan AS enrollment')
            ->where('enrollment.center_lhp_id', (int)$quiz->center_lhp_id)
            ->where('enrollment.trang_thai', 0)
            ->whereNotExists(function ($attemptQuery) use ($quizId): void {
                $attemptQuery->selectRaw('1')
                    ->from('table_center_quiz_attempt AS attempt')
                    ->whereColumn('attempt.masv', 'enrollment.masv')
                    ->where('attempt.quiz_id', $quizId)
                    ->where('attempt.status', 'submitted');
            })
            ->select('enrollment.masv')
            ->distinct();

        if ($studentCode) {
            $studentsQuery->where('enrollment.masv', $studentCode);
        }

        $studentCodes = $studentsQuery->pluck('masv')->map(fn ($code) => (string)$code)->all();

        if (empty($studentCodes)) {
            return [
                'flash_key' => 'flash_error',
                'message' => 'Không tìm thấy học viên chưa nộp bài để gửi nhắc nhở.',
            ];
        }

        $quizTitle = trim((string)($quiz->title ?? 'Bài Quiz'));
        $title = 'Nhắc nhở nộp bài Quiz: ' . mb_substr($quizTitle, 0, 200);
        $recentCodes = DB::table('table_center_notification')
            ->where('target', CenterNotificationConstants::TARGET_STUDENT)
            ->where('title', $title)
            ->whereIn('masv', $studentCodes)
            ->where('created_at', '>=', now()->subMinutes(30))
            ->pluck('masv')
            ->map(fn ($code) => (string)$code)
            ->all();
        $recipientCodes = array_values(array_diff($studentCodes, $recentCodes));

        foreach ($recipientCodes as $recipientCode) {
            $this->notificationRepository->create([
                'title' => $title,
                'content' => 'Giảng viên nhắc bạn hoàn thành bài Quiz "' . $quizTitle . '". Vui lòng vào lớp học để làm bài trước thời hạn.',
                'loai' => CenterNotificationConstants::TYPE_WARNING,
                'hinh_thuc' => CenterNotificationConstants::CHANNEL_WEB,
                'target' => CenterNotificationConstants::TARGET_STUDENT,
                'masv' => $recipientCode,
                'sent_by' => '' !== trim($sender) ? trim($sender) : CenterNotificationConstants::SYSTEM_SENDER,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $sentCount = count($recipientCodes);
        $skippedCount = count($recentCodes);
        $message = $sentCount > 0
            ? 'Đã gửi nhắc nhở nộp bài đến ' . $sentCount . ' học viên.'
            : 'Các học viên này đã nhận được nhắc nhở trong 30 phút gần đây.';

        if ($skippedCount > 0 && $sentCount > 0) {
            $message .= ' Bỏ qua ' . $skippedCount . ' học viên đã được nhắc gần đây.';
        }

        return [
            'flash_key' => $sentCount > 0 ? 'flash_message' : 'flash_error',
            'message' => $message,
        ];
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
        $classIds = $isCenterAdmin ? null : $this->getTeacherClassIdsByEmail($teacherEmail);

        $teacherClasses = DB::table('table_center_lophocphan')
            ->whereNull('deleted_at')
            ->when(!$isCenterAdmin, function ($q) use ($classIds) {
                $q->whereIn('id', !empty($classIds) ? $classIds : [-1]);
            })
            ->select('id', 'ten_lop', 'ma_lop')
            ->orderBy('ten_lop')
            ->get();

        $query = DB::table('table_center_quiz AS q')
            ->join('table_center_lophocphan AS clhp', 'q.center_lhp_id', '=', 'clhp.id')
            ->leftJoin('table_center_monhoc AS mh', 'q.hocphan_id', '=', 'mh.id')
            ->select(
                'q.*',
                'clhp.ten_lop',
                'clhp.ma_lop',
                'mh.ten_monhoc'
            )
            ->selectRaw("(SELECT COUNT(*) FROM table_center_quiz_attempt WHERE quiz_id = q.id AND status = 'submitted') AS total_submissions")
            ->selectRaw("(SELECT COUNT(*) FROM table_center_quiz_attempt WHERE quiz_id = q.id AND status = 'submitted' AND grading_status = 'pending_essay') AS pending_submissions")
            ->selectRaw("(SELECT COUNT(*) FROM table_center_quiz_attempt WHERE quiz_id = q.id AND status = 'submitted' AND grading_status = 'fully_graded') AS graded_submissions")
            ->where('q.essay_score', '>', 0);

        if (!$isCenterAdmin) {
            if (empty($classIds)) {
                $query->whereRaw('1 = 0');
            } else {
                $query->whereIn('q.center_lhp_id', $classIds);
            }
        }

        $selectedLhpId = !empty($filters['lhp_id']) ? (int)$filters['lhp_id'] : null;

        if ($selectedLhpId) {
            $query->where('q.center_lhp_id', $selectedLhpId);
        }

        $search = trim((string)($filters['search'] ?? ''));

        if ('' !== $search) {
            $query->where(function ($w) use ($search) {
                $w->where('q.title', 'LIKE', "%{$search}%")
                    ->orWhere('clhp.ten_lop', 'LIKE', "%{$search}%")
                    ->orWhere('clhp.ma_lop', 'LIKE', "%{$search}%")
                    ->orWhere('mh.ten_monhoc', 'LIKE', "%{$search}%");
            });
        }

        $statusFilter = (string)($filters['status'] ?? 'all');

        if ('pending' === $statusFilter) {
            $query->whereRaw("(SELECT COUNT(*) FROM table_center_quiz_attempt WHERE quiz_id = q.id AND status = 'submitted' AND grading_status = 'pending_essay') > 0");
        } elseif ('graded' === $statusFilter) {
            $query->whereRaw("(SELECT COUNT(*) FROM table_center_quiz_attempt WHERE quiz_id = q.id AND status = 'submitted' AND grading_status = 'pending_essay') = 0")
                ->whereRaw("(SELECT COUNT(*) FROM table_center_quiz_attempt WHERE quiz_id = q.id AND status = 'submitted') > 0");
        } elseif ('no_submissions' === $statusFilter) {
            $query->whereRaw("(SELECT COUNT(*) FROM table_center_quiz_attempt WHERE quiz_id = q.id AND status = 'submitted') = 0");
        }

        $statsBaseQuery = DB::table('table_center_quiz AS q')
            ->where('q.essay_score', '>', 0);

        if (!$isCenterAdmin) {
            if (empty($classIds)) {
                $statsBaseQuery->whereRaw('1 = 0');
            } else {
                $statsBaseQuery->whereIn('q.center_lhp_id', $classIds);
            }
        }

        $allQuizzes = $statsBaseQuery->select(
            'q.id',
            DB::raw("(SELECT COUNT(*) FROM table_center_quiz_attempt WHERE quiz_id = q.id AND status = 'submitted') AS total_sub"),
            DB::raw("(SELECT COUNT(*) FROM table_center_quiz_attempt WHERE quiz_id = q.id AND status = 'submitted' AND grading_status = 'pending_essay') AS pending_sub"),
            DB::raw("(SELECT COUNT(*) FROM table_center_quiz_attempt WHERE quiz_id = q.id AND status = 'submitted' AND grading_status = 'fully_graded') AS graded_sub")
        )->get();

        $stats = [
            'total_quizzes' => $allQuizzes->count(),
            'pending_quizzes' => $allQuizzes->filter(fn ($item) => (int)$item->pending_sub > 0)->count(),
            'completed_quizzes' => $allQuizzes->filter(fn ($item) => (int)$item->total_sub > 0 && 0 === (int)$item->pending_sub)->count(),
            'total_submissions' => (int)$allQuizzes->sum('total_sub'),
            'pending_submissions' => (int)$allQuizzes->sum('pending_sub'),
            'graded_submissions' => (int)$allQuizzes->sum('graded_sub'),
        ];

        $sort = (string)($filters['sort'] ?? 'newest');

        if ('pending_desc' === $sort) {
            $query->orderByDesc('pending_submissions')->orderByDesc('q.created_at');
        } elseif ('completion_desc' === $sort) {
            $query->orderByRaw('(graded_submissions / GREATEST(total_submissions, 1)) DESC')->orderByDesc('q.created_at');
        } elseif ('title_asc' === $sort) {
            $query->orderBy('q.title', 'asc');
        } else {
            $query->orderByDesc('q.created_at');
        }

        $quizzes = $query->paginate(12)->withQueryString();

        $lhpSelectOptions = $teacherClasses->map(fn ($lop) => [
            'value' => (string)$lop->id,
            'label' => $lop->ten_lop . ' (' . $lop->ma_lop . ')',
        ])->all();

        $sortSelectOptions = [
            ['value' => 'newest', 'label' => 'Mới nhất'],
            ['value' => 'pending_desc', 'label' => 'Nhiều bài chờ chấm nhất'],
            ['value' => 'completion_desc', 'label' => 'Tỷ lệ hoàn thành cao nhất'],
            ['value' => 'title_asc', 'label' => 'Tên bài quiz (A-Z)'],
        ];

        $statusSelectOptions = [
            ['value' => 'all', 'label' => 'Tất cả bài Quiz (' . $stats['total_quizzes'] . ')'],
            ['value' => 'pending', 'label' => 'Cần chấm điểm (' . $stats['pending_quizzes'] . ')'],
            ['value' => 'graded', 'label' => 'Đã chấm xong (' . $stats['completed_quizzes'] . ')'],
            ['value' => 'no_submissions', 'label' => 'Chưa có bài nộp'],
        ];

        return compact(
            'quizzes',
            'teacherClasses',
            'stats',
            'search',
            'selectedLhpId',
            'statusFilter',
            'sort',
            'lhpSelectOptions',
            'statusSelectOptions',
            'sortSelectOptions'
        );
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
        $quiz = $this->getById($quizId);

        if (!$quiz) {
            abort(404);
        }

        $classIds = null;

        if (!$isCenterAdmin) {
            $classIds = $this->getTeacherClassIdsByEmail($teacherEmail);
            $this->ensureTeacherCanAccessQuiz($quiz, $classIds);
        }

        $query = DB::table('table_center_quiz_attempt AS a')
            ->join('table_sinhvien AS sv', 'a.masv', '=', 'sv.masv')
            ->where('a.quiz_id', $quizId)
            ->where('a.status', 'submitted')
            ->select(
                'a.*',
                'sv.hodem',
                'sv.ten',
                DB::raw("CONCAT(COALESCE(sv.hodem, ''), ' ', COALESCE(sv.ten, '')) AS ten_sinhvien")
            );

        if (is_array($classIds)) {
            if (empty($classIds)) {
                $query->whereRaw('1 = 0');
            } else {
                $query->join(
                    'table_center_sv_lophocphan AS sl',
                    DB::raw('sl.masv COLLATE utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('a.masv COLLATE utf8mb4_unicode_ci')
                )->where('sl.trang_thai', 0)
                    ->where('sl.center_lhp_id', $quiz->center_lhp_id);
            }
        }

        $studentSearch = trim((string)($filters['student_search'] ?? ''));

        if ('' !== $studentSearch) {
            $query->where(function ($w) use ($studentSearch) {
                $w->where('a.masv', 'LIKE', "%{$studentSearch}%")
                    ->orWhere('sv.ten', 'LIKE', "%{$studentSearch}%")
                    ->orWhere('sv.hodem', 'LIKE', "%{$studentSearch}%")
                    ->orWhere(DB::raw("CONCAT(COALESCE(sv.hodem, ''), ' ', COALESCE(sv.ten, ''))"), 'LIKE', "%{$studentSearch}%");
            });
        }

        $gradingStatus = (string)($filters['grading_status'] ?? 'all');

        if ('pending_essay' === $gradingStatus) {
            $query->where('a.grading_status', 'pending_essay');
        } elseif ('fully_graded' === $gradingStatus) {
            $query->where('a.grading_status', 'fully_graded');
        }

        $allAttempts = DB::table('table_center_quiz_attempt')
            ->where('quiz_id', $quizId)
            ->where('status', 'submitted')
            ->get();

        $enrolledStudents = DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_sinhvien AS sv', 'sl.masv', '=', 'sv.masv')
            ->where('sl.center_lhp_id', $quiz->center_lhp_id)
            ->where('sl.trang_thai', 0)
            ->select('sv.masv', 'sv.hodem', 'sv.ten', 'sv.email', 'sv.dienthoai', DB::raw("CONCAT(COALESCE(sv.hodem, ''), ' ', COALESCE(sv.ten, '')) AS ten_sinhvien"))
            ->orderBy('sv.ten')
            ->get();

        $submittedMasvs = $allAttempts->pluck('masv')->all();
        $unsubmittedStudents = $enrolledStudents->filter(fn ($s) => !in_array($s->masv, $submittedMasvs, true))->values();

        if ('' !== $studentSearch) {
            $unsubmittedStudents = $unsubmittedStudents->filter(function ($s) use ($studentSearch) {
                return str_contains(mb_strtolower($s->masv), mb_strtolower($studentSearch))
                    || str_contains(mb_strtolower($s->ten_sinhvien), mb_strtolower($studentSearch));
            })->values();
        }

        $totalSubmissions = $allAttempts->count();
        $pendingCount = $allAttempts->where('grading_status', 'pending_essay')->count();
        $gradedCount = $allAttempts->where('grading_status', 'fully_graded')->count();
        $gradedAttempts = $allAttempts->where('grading_status', 'fully_graded');
        $avgScore = $gradedAttempts->count() > 0 ? (float)$gradedAttempts->avg('score') : 0.0;
        $maxScore = $gradedCount > 0 ? (float)$gradedAttempts->max('score') : 0.0;
        $minScore = $gradedCount > 0 ? (float)$gradedAttempts->min('score') : 0.0;
        $passScore = (float)($quiz->pass_score ?? 5.0);
        $passCount = $gradedAttempts->filter(fn ($a) => (float)$a->score >= $passScore)->count();
        $passRate = $gradedCount > 0 ? round(($passCount / $gradedCount) * 100) : 0;

        $poorCount = $gradedAttempts->filter(fn ($a) => (float)$a->score < 5.0)->count();
        $averageCount = $gradedAttempts->filter(fn ($a) => (float)$a->score >= 5.0 && (float)$a->score < 7.0)->count();
        $goodCount = $gradedAttempts->filter(fn ($a) => (float)$a->score >= 7.0 && (float)$a->score < 8.5)->count();
        $excellentCount = $gradedAttempts->filter(fn ($a) => (float)$a->score >= 8.5)->count();
        $firstPendingAttempt = $allAttempts->where('grading_status', 'pending_essay')->first();
        $firstPendingAttemptId = $firstPendingAttempt ? (int)$firstPendingAttempt->id : null;

        $stats = [
            'total_submissions' => $totalSubmissions,
            'pending_count' => $pendingCount,
            'graded_count' => $gradedCount,
            'unsubmitted_count' => $unsubmittedStudents->count(),
            'total_students' => $enrolledStudents->count(),
            'avg_score' => round($avgScore, 2),
            'max_score' => round($maxScore, 2),
            'min_score' => round($minScore, 2),
            'pass_count' => $passCount,
            'pass_rate' => $passRate,
            'poor_count' => $poorCount,
            'average_count' => $averageCount,
            'good_count' => $goodCount,
            'excellent_count' => $excellentCount,
            'first_pending_attempt_id' => $firstPendingAttemptId,
        ];

        $attempts = $query->orderByDesc('a.submitted_at')->paginate(20)->withQueryString();

        $gradingStatusSelectOptions = [
            ['value' => 'all', 'label' => 'Tất cả bài nộp (' . $stats['total_submissions'] . ')'],
            ['value' => 'pending_essay', 'label' => 'Chờ chấm tự luận (' . $stats['pending_count'] . ')'],
            ['value' => 'fully_graded', 'label' => 'Đã có điểm (' . $stats['graded_count'] . ')'],
            ['value' => 'unsubmitted', 'label' => 'Chưa nộp bài (' . $stats['unsubmitted_count'] . ')'],
        ];

        return compact(
            'quiz',
            'attempts',
            'stats',
            'studentSearch',
            'gradingStatus',
            'gradingStatusSelectOptions',
            'unsubmittedStudents'
        );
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
        $attempt = $this->attemptService->getAttemptById($attemptId);

        if (!$attempt) {
            abort(404);
        }

        if (!$isCenterAdmin) {
            $classIds = $this->getTeacherClassIdsByEmail($teacherEmail);
            $this->ensureTeacherCanAccessAttempt($attempt, $classIds);
        }

        $quiz = $this->getById((int)$attempt->quiz_id);
        $questions = $this->getQuestions((int)$attempt->quiz_id);
        $submittedAnswers = json_decode((string)$attempt->answers, true) ?: [];

        $allAttemptIds = DB::table('table_center_quiz_attempt')
            ->where('quiz_id', $attempt->quiz_id)
            ->where('status', 'submitted')
            ->orderByDesc('submitted_at')
            ->pluck('id')
            ->map(fn ($id) => (int)$id)
            ->all();

        $currentIndex = array_search((int)$attemptId, $allAttemptIds, true);
        $prevAttemptId = false !== $currentIndex && $currentIndex > 0 ? $allAttemptIds[$currentIndex - 1] : null;
        $nextAttemptId = false !== $currentIndex && $currentIndex < count($allAttemptIds) - 1 ? $allAttemptIds[$currentIndex + 1] : null;
        $currentPosition = false !== $currentIndex ? $currentIndex + 1 : 1;
        $totalAttempts = count($allAttemptIds);

        return compact(
            'attempt',
            'quiz',
            'questions',
            'submittedAnswers',
            'prevAttemptId',
            'nextAttemptId',
            'currentPosition',
            'totalAttempts'
        );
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
        $quiz = $this->getById($quizId);

        if (!$quiz) {
            abort(404);
        }

        if (!$isCenterAdmin) {
            $classIds = $this->getTeacherClassIdsByEmail($teacherEmail);
            $this->ensureTeacherCanAccessQuiz($quiz, $classIds);
        }

        $this->update($quizId, ['publish_grade' => $publish]);

        return [
            'flash_key' => 'flash_message',
            'message' => $publish ? 'Đã công bố điểm cho học viên.' : 'Đã ẩn điểm bài thi.',
        ];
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
        $quiz = $this->getById($quizId);

        if (!$quiz) {
            abort(404);
        }

        if (!$isCenterAdmin) {
            $classIds = $this->getTeacherClassIdsByEmail($teacherEmail);
            $this->ensureTeacherCanAccessQuiz($quiz, $classIds);
        }

        $attempts = DB::table('table_center_quiz_attempt AS a')
            ->join('table_sinhvien AS sv', 'a.masv', '=', 'sv.masv')
            ->where('a.quiz_id', $quizId)
            ->where('a.status', 'submitted')
            ->select('a.*', 'sv.hodem', 'sv.ten')
            ->orderByDesc('a.submitted_at')
            ->get();

        $rows = [
            ['STT', 'Mã SV', 'Họ đệm', 'Tên', 'Lớp', 'Thời gian nộp', 'Điểm trắc nghiệm', 'Điểm tự luận', 'Tổng điểm', 'Trạng thái chấm'],
        ];

        foreach ($attempts as $index => $a) {
            $rows[] = [
                $index + 1,
                $a->masv,
                $a->hodem ?? '',
                $a->ten ?? '',
                $quiz->ten_lop ?? '',
                !empty($a->submitted_at) ? date('H:i d/m/Y', strtotime($a->submitted_at)) : '',
                number_format((float)$a->mc_score_earned, 2),
                number_format((float)$a->essay_score_earned, 2),
                number_format((float)$a->score, 2),
                'pending_essay' === $a->grading_status ? 'Chờ chấm tự luận' : 'Đã chấm xong',
            ];
        }

        return [
            'quiz_title' => $quiz->title,
            'rows' => $rows,
        ];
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
        if ($isCenterAdmin) {
            return [
                'flash_key' => 'error',
                'message' => 'Quyền Admin chỉ có thể xem, không thể chấm điểm thay giảng viên.',
            ];
        }

        $attempt = $this->attemptService->getAttemptById($attemptId);

        if (!$attempt) {
            abort(404);
        }

        $classIds = $this->getTeacherClassIdsByEmail($teacherEmail);
        $this->ensureTeacherCanAccessAttempt($attempt, $classIds);

        $this->saveManualGrade($attemptId, $manualGrades, $teacherFeedback);

        return [
            'flash_key' => 'flash_message',
            'message' => 'Đã lưu điểm và góp ý thành công.',
        ];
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
        return DB::table('table_center_quiz_attempt')
            ->where('id', $attemptId)
            ->update([
                'score' => $score,
                'admin_score' => $score,
                'ai_grading_status' => 'done',
                'updated_at' => now(),
            ]) >= 0;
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
        if ('' === $email) {
            return [];
        }

        $gv = DB::table('table_giangvien')->where('email', $email)->first();

        if (!$gv) {
            return [];
        }

        return DB::table('table_center_lophocphan')
            ->where(fn ($query) => $query->where('id_gv', $gv->id)->orWhere('id_gv2', $gv->id))
            ->whereNull('deleted_at')
            ->pluck('id')
            ->map(fn ($id) => (int)$id)
            ->all();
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
        $quizClassId = (int)($quiz->center_lhp_id ?? 0);

        if (empty($classIds) || $quizClassId <= 0 || !in_array($quizClassId, $classIds, true)) {
            abort(403);
        }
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
        $quizClassId = (int)($attempt->quiz_center_lhp_id ?? 0);

        if (empty($classIds) || $quizClassId <= 0 || !in_array($quizClassId, $classIds, true)) {
            abort(403);
        }

        $ownsStudent = DB::table('table_center_sv_lophocphan AS sl')
            ->where('sl.trang_thai', 0)
            ->where('sl.center_lhp_id', $quizClassId)
            ->where('sl.masv', (string)$attempt->masv)
            ->exists();

        if (!$ownsStudent) {
            abort(403);
        }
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
        $query = DB::table('table_center_quiz AS q')
            ->join('table_center_lophocphan AS clhp', 'q.center_lhp_id', '=', 'clhp.id')
            ->select('q.*', 'clhp.ten_lop', 'clhp.ma_lop')
            ->where('q.essay_score', '>', 0)
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('table_center_quiz_attempt')
                    ->whereColumn('quiz_id', 'q.id')
                    ->where('status', 'submitted');
            })
            ->orderBy('q.created_at', 'desc');

        if (is_array($classIds)) {
            if (empty($classIds)) {
                return collect();
            }

            $query->whereIn('q.center_lhp_id', $classIds);
        }

        return $query->get();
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
        $query = DB::table('table_center_quiz_attempt AS a')
            ->join('table_sinhvien AS sv', 'a.masv', '=', 'sv.masv')
            ->join('table_center_quiz AS q', 'a.quiz_id', '=', 'q.id')
            ->select('a.*', DB::raw("CONCAT(sv.hodem, ' ', sv.ten) AS ten_sinhvien"))
            ->where('a.quiz_id', $quizId)
            ->where('a.status', 'submitted')
            ->orderBy('a.submitted_at', 'desc');

        if (is_array($classIds)) {
            if (empty($classIds)) {
                return collect();
            }

            $query->join(
                'table_center_sv_lophocphan AS sl',
                DB::raw('sl.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('a.masv COLLATE utf8mb4_unicode_ci')
            )->where('sl.trang_thai', 0)
                ->whereColumn('sl.center_lhp_id', 'q.center_lhp_id')
                ->whereIn('q.center_lhp_id', $classIds);
        }

        return $query->get();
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
        $attempt = DB::table('table_center_quiz_attempt')->find($attemptId);

        if (!$attempt) {
            return false;
        }

        $manualGrades = json_decode($attempt->manual_grades, true) ?: [];
        $totalEssayScore = 0;

        foreach ($grades as $qid => $score) {
            $manualGrades[$qid] = (float)$score;
        }

        foreach ($manualGrades as $s) {
            $totalEssayScore += (float)$s;
        }

        $finalScore = (float)$attempt->mc_score_earned + $totalEssayScore;
        $quiz = DB::table('table_center_quiz')->find($attempt->quiz_id);

        if ($quiz && $finalScore > $quiz->total_score) {
            $finalScore = $quiz->total_score;
        }

        return DB::table('table_center_quiz_attempt')->where('id', $attemptId)->update([
            'manual_grades' => json_encode($manualGrades),
            'teacher_feedback' => $feedback,
            'essay_score_earned' => $totalEssayScore,
            'score' => $finalScore,
            'grading_status' => 'fully_graded',
            'updated_at' => now(),
        ]) >= 0;
    }

    /**
     * Get AI attempt count.
     *
     * @param string|null $status
     *
     * @return int
     */
    private function getAiAttemptCount(?string $status = null): int
    {
        $query = DB::table('table_center_quiz_attempt AS a')
            ->join('table_center_quiz AS q', 'a.quiz_id', '=', 'q.id')
            ->where('q.grade_method', 'ai');

        if ($status) {
            $query->where('a.ai_grading_status', $status);
        }

        return $query->count();
    }

    /**
     * Get AI pending attempt count.
     *
     * @return int
     */
    private function getAiPendingAttemptCount(): int
    {
        return DB::table('table_center_quiz_attempt AS a')
            ->join('table_center_quiz AS q', 'a.quiz_id', '=', 'q.id')
            ->where('q.grade_method', 'ai')
            ->whereIn('a.ai_grading_status', ['pending', null])
            ->count();
    }

    /**
     * Get by id.
     *
     * @param int $id
     *
     * @return object|null
     */
    private function getById(int $id): ?object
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
     * Get questions.
     *
     * @param int $quizId
     *
     * @return Collection
     */
    private function getQuestions(int $quizId): Collection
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
     * Update.
     *
     * @param int $id
     * @param array $data
     *
     * @return bool
     */
    private function update(int $id, array $data): bool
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
}
