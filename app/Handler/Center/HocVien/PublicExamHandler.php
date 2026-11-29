<?php

namespace App\Handler\Center\HocVien;

use App\Common\Constant;
use App\Constants\KiemTraCuoiHocPhanConstants;
use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use App\Services\Center\CenterDeviceDetectionService;
use App\Services\Center\CenterReferralTrackingService;
use App\Repository\Center\CenterReferralRepository;
use App\Services\Center\ExamResultEmailService;
use App\Services\Center\ExamResultPresentationService;
use App\Services\Center\JftExamService;
use App\Services\Center\CenterExamPublicationService;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use App\Constants\CenterExamResultConstants;
use App\Constants\CenterLeadConstants;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use InvalidArgumentException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;

class PublicExamHandler
{
    public function __construct(
        private readonly KiemTraCuoiHocPhanHandler $examHandler,
        private readonly ExamResultEmailService $emailService,
        private readonly CenterReferralTrackingService $referralTrackingService,
        private readonly CenterReferralRepository $referralRepository,
        private readonly ExamResultPresentationService $resultPresentation,
        private readonly CenterDeviceDetectionService $deviceDetectionService,
        private readonly CenterExamPublicationService $publicationService,
        private readonly ?JftExamService $jftExamService = null
    ) {
    }

    /**
     * Resolve a published exam while preserving an authorized attempt already in progress.
     *
     * @param int $examId
     * @param Request $request
     *
     * @return object
     */
    public function getPublicExam(int $examId, Request $request): object
    {
        $exam = $this->examHandler->getById($examId);
        abort_unless($exam && KiemTraCuoiHocPhanConstants::STATUS_PUBLISHED === $exam->status, 404);

        if ($this->publicationService->canOpen($exam)) {
            return $exam;
        }

        $student = $this->resolveStudentFromRequest($request);
        $session = $this->getExamSession($examId, $student);
        $attempt = $student ? $this->examHandler->getInProgressAttempt($examId, $student->masv) : null;

        if (!$student && $session) {
            $attempt = $this->examHandler->getGuestAttemptById((int)$session['attempt_id'], (string)$session['guest_access_token']);
        }

        abort_unless($attempt && (int)$attempt->exam_id === $examId && CenterExamResultConstants::ATTEMPT_STATUS_IN_PROGRESS === $attempt->status, 404);

        return $exam;
    }

    /**
     * Resolve current authenticated student from bearer token.
     *
     * @param Request $request
     *
     * @return object|null
     */
    public function resolveStudentFromRequest(Request $request): ?object
    {
        if (session('is_center_sv') && session('masv')) {
            $query = DB::table('table_sinhvien')
                ->where('masv', (string)session('masv'));

            if (Schema::hasColumn('table_sinhvien', 'deleted_at')) {
                $query->whereNull('deleted_at');
            }

            $student = $query->first();

            if ($student) {
                return $student;
            }
        }

        $bearerToken = $request->bearerToken();

        if (!$bearerToken) {
            return null;
        }

        $accessToken = PersonalAccessToken::findToken($bearerToken);

        if (!$accessToken || !in_array('role:student', $accessToken->abilities ?? [], true)) {
            return null;
        }

        if ($this->isPersonalAccessTokenExpired($accessToken)) {
            return null;
        }

        $student = $accessToken->tokenable;

        if (!$student || empty($student->masv) || !empty($student->deleted_at)) {
            return null;
        }

        return $student;
    }

    /**
     * Verify exam password using timing-safe comparison and session unlock marker.
     *
     * @param object $exam
     * @param Request|null $request
     * @param string|null $providedPassword
     *
     * @return bool
     */
    public function verifyExamPassword(object $exam, ?Request $request = null, ?string $providedPassword = null): bool
    {
        $expectedPassword = (string)($exam->password ?? '');

        if ('' === $expectedPassword) {
            return true;
        }

        $candidate = $providedPassword ?? ($request ? (string)$request->input('exam_password', '') : '');
        $unlockSessionKey = 'public_exam_unlocked_' . (int)$exam->id;
        $expectedMarker = hash_hmac('sha256', (int)$exam->id . ':' . $expectedPassword, (string)config('app.key'));

        if ('' !== $candidate && hash_equals($expectedPassword, $candidate)) {
            if ($request?->hasSession() || app()->bound('session.store')) {
                session()->put($unlockSessionKey, $expectedMarker);
            }

            return true;
        }

        if ($request?->hasSession() || app()->bound('session.store')) {
            $storedMarker = session()->get($unlockSessionKey);

            if (is_string($storedMarker) && hash_equals($expectedMarker, $storedMarker)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check student enrollment for exam.
     *
     * @param object $exam
     * @param string $masv
     *
     * @return bool
     */
    public function studentBelongsToExam(object $exam, string $masv): bool
    {
        if (empty($exam->center_lhp_id)) {
            return true;
        }

        return DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $exam->center_lhp_id)
            ->where('masv', $masv)
            ->where('trang_thai', 0)
            ->exists();
    }

    /**
     * Check public exam access and return the next action.
     *
     * @param int $examId
     * @param Request $request
     *
     * @return array
     */
    public function checkAccess(int $examId, Request $request): array
    {
        $exam = $this->getPublishedExamOrFail($examId);
        $this->assertExamIsOpen($exam);

        $student = $this->resolveStudentFromRequest($request);

        if (!$this->verifyExamPassword($exam, $request)) {
            return [
                'access_type' => $student ? 'student' : 'guest',
                'requires_form' => false,
                'requires_password' => true,
                'can_start' => false,
                'message' => 'Bài thi yêu cầu mật khẩu hợp lệ',
            ];
        }

        if ($student) {
            if (!$this->studentBelongsToExam($exam, $student->masv)) {
                return [
                    'access_type' => 'student',
                    'requires_form' => false,
                    'can_start' => false,
                    'message' => 'Bạn không thuộc đối tượng được phép làm bài thi này',
                ];
            }

            $attempt = $this->getOrCreateStudentAttempt($examId, $student, $request);

            return [
                'access_type' => 'student',
                'requires_form' => false,
                'can_start' => true,
                'participant' => [
                    'type' => 'student',
                    'user_id' => $student->id ?? null,
                    'masv' => $student->masv,
                    'name' => trim(($student->hodem ?? '') . ' ' . ($student->ten ?? '')),
                    'email' => $student->email ?? null,
                ],
                'attempt' => [
                    'id' => $attempt->id,
                    'status' => $attempt->status,
                    'started_at' => $attempt->started_at,
                ],
                'exam' => $this->buildExamPayload($exam, $attempt),
            ];
        }

        if (($exam->audience_mode ?? 'student_only') !== 'guest_allowed') {
            return [
                'access_type' => 'guest',
                'requires_form' => false,
                'can_start' => false,
                'message' => 'Bài thi này chỉ dành cho học viên đã đăng nhập',
            ];
        }

        return [
            'access_type' => 'guest',
            'requires_form' => true,
            'can_start' => false,
            'message' => 'Vui lòng nhập thông tin trước khi bắt đầu thi',
            'required_fields' => ['ho_ten', 'phone', 'email'],
            'exam' => [
                'id' => $exam->id,
                'title' => $exam->title,
                'description' => $exam->description,
                'duration_minutes' => $exam->duration_minutes,
                'pass_score' => $exam->pass_score,
            ],
        ];
    }

    /**
     * Register guest lead and create exam attempt.
     *
     * @param int $examId
     * @param array $data
     * @param Request|null $request
     *
     * @return array
     */
    public function registerGuestAndStart(int $examId, array $data, ?Request $request = null): array
    {
        $exam = $this->getPublishedExamOrFail($examId);
        $this->assertExamIsOpen($exam);

        if (!$this->verifyExamPassword($exam, $request, isset($data['exam_password']) ? (string)$data['exam_password'] : null)) {
            abort(403, 'Mật khẩu bài thi không chính xác');
        }

        if (($exam->audience_mode ?? 'student_only') !== 'guest_allowed') {
            abort(403, 'Bài thi này không cho phép khách vãng lai');
        }

        if ($this->hasDuplicateStudent($data['email'] ?? null, $data['phone'] ?? null)) {
            return [
                'duplicate_student' => true,
                'message' => 'Email/SĐT này đã có tài khoản, vui lòng đăng nhập để thi',
            ];
        }

        $lead = $this->upsertLead($data);
        $leadId = $lead['id'];

        $submittedAttempts = DB::table('table_center_exam_attempt')
            ->where('exam_id', $examId)
            ->where('lead_id', $leadId)
            ->where('participant_type', Constant::ROLE_GUEST)
            ->whereIn('status', ['submitted', 'graded'])
            ->count();

        if ($this->hasReachedAttemptLimit($submittedAttempts, $exam)) {
            abort(422, 'Bạn đã hết lượt thi');
        }

        $guestAccessToken = Str::random(64);
        $attemptId = $this->examHandler->startGuestAttempt(
            $examId,
            $leadId,
            $guestAccessToken,
            $this->deviceDetectionService->detect($request?->userAgent())
        );
        $this->referralRepository->recordExamRegistration($leadId);

        if ($request) {
            $this->referralTrackingService->attributeExamRegistration($leadId, $request);
        }

        $attempt = $this->examHandler->getGuestAttemptById($attemptId, $guestAccessToken);

        return [
            'duplicate_student' => false,
            'participant' => [
                'type' => 'guest',
                'lead_id' => $leadId,
                'name' => trim((string)$data['ho_ten']),
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
            ],
            'attempt' => [
                'id' => $attempt->id,
                'status' => $attempt->status,
                'started_at' => $attempt->started_at,
                'guest_access_token' => $guestAccessToken,
            ],
            'exam' => $this->buildExamPayload($exam, $attempt),
        ];
    }

    /**
     * Build public exam payload.
     *
     * @param object $exam
     * @param object $attempt
     *
     * @return array
     */
    public function buildExamPayload(object $exam, object $attempt): array
    {
        $questions = $this->examHandler->getQuestionsForAttempt((int)$exam->id, (int)$attempt->id);

        return [
            'id' => $exam->id,
            'title' => $exam->title,
            'description' => $exam->description,
            'duration_minutes' => $exam->duration_minutes,
            'pass_score' => $exam->pass_score,
            'attempt_id' => $attempt->id,
            'saved_answers' => $this->examHandler->extractAttemptAnswers($attempt),
            'questions' => $questions->map(fn ($question) => $this->mapQuestion($question))->values()->all(),
        ];
    }

    /**
     * Check duplicate student by email or phone.
     *
     * @param string|null $email
     * @param string|null $phone
     *
     * @return bool
     */
    public function hasDuplicateStudent(?string $email, ?string $phone): bool
    {
        $query = DB::table('table_sinhvien');
        $normalizedPhone = $this->normalizePhone($phone);

        if ($email) {
            $query->whereRaw('LOWER(email) = ?', [mb_strtolower(trim($email))]);
        }

        if ($normalizedPhone) {
            $query->when($email, function ($builder) use ($normalizedPhone) {
                $builder->orWhereRaw("REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(COALESCE(dienthoai, ''), ' ', ''), '.', ''), '-', ''), '(', ''), ')', '') = ?", [$normalizedPhone]);
            }, function ($builder) use ($normalizedPhone) {
                $builder->whereRaw("REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(COALESCE(dienthoai, ''), ' ', ''), '.', ''), '-', ''), '(', ''), ')', '') = ?", [$normalizedPhone]);
            });
        }

        return $query->exists();
    }

    /**
     * Get or create in-progress student attempt.
     *
     * @param int $examId
     * @param object $student
     * @param Request|null $request
     *
     * @return object
     */
    public function getOrCreateStudentAttempt(int $examId, object $student, ?Request $request = null): object
    {
        $exam = $this->examHandler->getById($examId);
        abort_unless($exam && $this->publicationService->canOpen($exam), 404);

        if (!$this->verifyExamPassword($exam, $request)) {
            abort(403, 'Mật khẩu bài thi không chính xác');
        }

        if (!$this->studentBelongsToExam($exam, (string)$student->masv)) {
            abort(403, 'Bạn không thuộc lớp được phép làm bài thi này');
        }

        $attempt = $this->examHandler->getInProgressAttempt($examId, $student->masv);

        if ($attempt) {
            return $attempt;
        }

        $submittedAttemptCount = $this->examHandler->getSubmittedAttemptCount($examId, $student->masv);

        if ($this->hasReachedAttemptLimit($submittedAttemptCount, $exam)) {
            abort(422, 'Bạn đã hết lượt thi');
        }

        $attemptId = $this->examHandler->startAttempt(
            $examId,
            $student->masv,
            (int)($student->id ?? 0),
            $this->deviceDetectionService->detect($request?->userAgent())
        );

        return $this->examHandler->getAttemptById($attemptId);
    }

    /**
     * Save draft for one attempt.
     *
     * @param int $attemptId
     * @param array $answers
     * @param array|null $sectionState
     *
     * @return object|null
     */
    public function saveDraftAttempt(int $attemptId, array $answers, ?array $sectionState = null): ?object
    {
        return $this->examHandler->saveDraftAttempt($attemptId, $answers, $sectionState);
    }

    /**
     * Submit one attempt.
     *
     * @param int $attemptId
     * @param array $answers
     *
     * @return object
     */
    public function submitAttempt(int $attemptId, array $answers, array $questionIds = []): object
    {
        if (!empty($questionIds)) {
            $result = $this->examHandler->submitAttemptByQuestionIds($attemptId, $answers, $questionIds);
        } else {
            $result = $this->examHandler->submitAttempt($attemptId, $answers);
        }

        $this->sendResultEmail($attemptId);

        return $result;
    }

    /**
     * Build review items for the result PDF attachment.
     *
     * @param int $attemptId
     *
     * @return array
     */
    public function buildResultPdfReviewItems(int $attemptId): array
    {
        return $this->resultPresentation->buildDocument($attemptId)['questionReviewItems'] ?? [];
    }

    /**
     * Build JLPT result email score payload aligned with the web result screen.
     *
     * @param int $attemptId
     *
     * @return array
     */
    public function buildJlptResultEmailPayload(int $attemptId): array
    {
        return $this->resultPresentation->buildScorePayload($attemptId);
    }

    /**
     * Serialize draft writes with final submission for the same attempt.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function saveDraftWeb(Request $request, int $attemptId): JsonResponse
    {
        $response = Cache::lock(KiemTraCuoiHocPhanConstants::PUBLIC_SUBMISSION_LOCK_PREFIX . $attemptId, KiemTraCuoiHocPhanConstants::PUBLIC_SUBMISSION_LOCK_SECONDS)
            ->get(fn () => $this->saveDraftWebUnlocked($request, $attemptId));

        return $response ?: $this->examSubmissionError('Lượt làm bài đang được lưu hoặc nộp. Vui lòng chờ rồi thử lại.', 423);
    }

    /**
     * Submit an authorized attempt once and redirect web requests to GET review.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse|RedirectResponse
     */
    public function submitWeb(Request $request, int $attemptId): JsonResponse|RedirectResponse
    {
        $response = Cache::lock(KiemTraCuoiHocPhanConstants::PUBLIC_SUBMISSION_LOCK_PREFIX . $attemptId, KiemTraCuoiHocPhanConstants::PUBLIC_SUBMISSION_LOCK_SECONDS)
            ->get(fn () => $this->submitWebUnlocked($request, $attemptId));

        if ($response) {
            return $response;
        }

        if ($request->expectsJson()) {
            return $this->examSubmissionError('Bài thi đang được xử lý. Vui lòng chờ một lát rồi thử lại.', 423);
        }

        return back(303)->withErrors(['exam_submit' => 'Bài thi đang được xử lý. Vui lòng chờ một lát rồi thử lại.']);
    }

    /**
     * Resolve one student or guest attempt.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return object|null
     */
    public function resolveAttempt(Request $request, int $attemptId): ?object
    {
        $student = $this->resolveStudentFromRequest($request);

        if ($student) {
            return $this->examHandler->getStudentAttemptById($attemptId, $student->masv);
        }

        $guestAccessToken = (string)$request->input('guest_access_token', $request->header('X-Guest-Access-Token'));

        if ('' === $guestAccessToken && $request->filled('exam_id')) {
            $examSession = $this->getExamSession((int)$request->input('exam_id'));
            $guestAccessToken = (string)($examSession['guest_access_token'] ?? '');
        }

        if ('' === $guestAccessToken) {
            return null;
        }

        return $this->examHandler->getGuestAttemptById($attemptId, $guestAccessToken);
    }

    /**
     * Get guest session data.
     *
     * @param int $examId
     * @param object|null $student
     *
     * @return array|null
     */
    public function getExamSession(int $examId, ?object $student = null): ?array
    {
        $data = session($this->getExamSessionKey($examId, $student));

        return is_array($data) ? $data : null;
    }

    /**
     * Build guest session key.
     *
     * @param int $examId
     * @param object|null $student
     *
     * @return string
     */
    public function getExamSessionKey(int $examId, ?object $student = null): string
    {
        if ($student && !empty($student->masv)) {
            return 'public_exam_student.' . $student->masv . '.' . $examId;
        }

        return 'public_exam_guest.' . $examId;
    }

    /**
     * Build runtime section payloads for one public attempt.
     *
     * @param object $exam
     * @param Collection $questions
     * @param array $selectedSectionCodes
     * @param int|null $fallbackDurationMinutes
     *
     * @return array
     */
    public function buildAttemptSectionRuntime(
        object $exam,
        Collection $questions,
        array $selectedSectionCodes = [],
        ?int $fallbackDurationMinutes = null
    ): array {
        $sharedDurationSeconds = $this->jftExamService?->usesWholeExamTimer($exam)
            ? max(1, (int)$exam->duration_minutes) * 60
            : 0;

        $questionMap = $questions
            ->filter(fn ($question) => '' !== trim((string)($question->section_code ?? '')))
            ->groupBy(fn ($question) => trim((string)($question->section_code ?? '')));
        $selectedCodes = collect($selectedSectionCodes)
            ->map(fn ($sectionCode) => trim((string)$sectionCode))
            ->filter()
            ->unique()
            ->values();
        $configuredSections = $this->examHandler->getSections((int)$exam->id)
            ->map(function ($section) use ($questionMap) {
                $sectionCode = trim((string)($section->section_code ?? ''));

                if ('' === $sectionCode || !$questionMap->has($sectionCode)) {
                    return null;
                }

                return [
                    'section_code' => $sectionCode,
                    'section_name' => (string)($section->section_name ?: strtoupper(str_replace('_', ' ', $sectionCode))),
                    'duration_minutes' => max(0, (int)($section->duration_minutes ?? 0)),
                    'questions' => $questionMap->get($sectionCode, collect()),
                ];
            })
            ->filter()
            ->values();

        if ($selectedCodes->isNotEmpty()) {
            $configuredSections = $configuredSections
                ->filter(fn ($section) => $selectedCodes->contains($section['section_code']))
                ->values();
        }

        if ($configuredSections->isEmpty()) {
            $configuredSections = $questionMap
                ->map(function (Collection $sectionQuestions, string $sectionCode) {
                    return [
                        'section_code' => $sectionCode,
                        'section_name' => (string)($sectionQuestions->first()->section_name ?? strtoupper(str_replace('_', ' ', $sectionCode))),
                        'duration_minutes' => 0,
                        'questions' => $sectionQuestions,
                    ];
                })
                ->values();
        }

        $effectiveDurationMinutes = max(0, (int)($fallbackDurationMinutes ?? ($exam->duration_minutes ?? 0)));
        $configuredTotalMinutes = (int)$configuredSections->sum(fn ($section) => max(0, (int)($section['duration_minutes'] ?? 0)));
        $missingDurationSections = $configuredSections
            ->filter(fn ($section) => max(0, (int)($section['duration_minutes'] ?? 0)) <= 0)
            ->values();
        $remainingDurationMinutes = max(
            0,
            ($effectiveDurationMinutes > 0 ? $effectiveDurationMinutes : $configuredTotalMinutes) - $configuredTotalMinutes
        );
        $missingQuestionWeight = max(
            1,
            $missingDurationSections->sum(
                fn ($section) => max(1, $this->countRenderableQuestions($section['questions']))
            )
        );

        return $configuredSections
            ->map(function (array $section) use ($missingDurationSections, $remainingDurationMinutes, $missingQuestionWeight, $sharedDurationSeconds) {
                $durationMinutes = max(0, (int)($section['duration_minutes'] ?? 0));

                if ($durationMinutes <= 0 && $missingDurationSections->isNotEmpty()) {
                    $sectionWeight = max(1, $this->countRenderableQuestions($section['questions']));
                    $durationMinutes = max(1, (int)round(($remainingDurationMinutes > 0 ? $remainingDurationMinutes : $missingDurationSections->count()) * ($sectionWeight / $missingQuestionWeight)));
                }

                return [
                    'section_code' => $section['section_code'],
                    'section_name' => $section['section_name'],
                    'duration_minutes' => $sharedDurationSeconds > 0 ? 0 : $durationMinutes,
                    'duration_seconds' => $sharedDurationSeconds > 0 ? 0 : $durationMinutes * 60,
                    'shared_duration_seconds' => $sharedDurationSeconds,
                    'question_count' => $this->countRenderableQuestions($section['questions']),
                    'question_ids' => $section['questions']
                        ->pluck('id')
                        ->map(fn ($questionId) => (int)$questionId)
                        ->values()
                        ->all(),
                ];
            })
            ->filter(fn ($section) => !empty($section['question_ids']))
            ->values()
            ->all();
    }

    /**
     * Build exam timing data for the student screen.
     *
     * @param object $exam
     * @param array $sectionRuntime
     *
     * @return object
     */
    public function buildRuntimeExam(object $exam, array $sectionRuntime): object
    {
        $runtimeExam = clone $exam;
        $runtimeExam->duration_minutes = $this->jftExamService?->usesWholeExamTimer($exam)
            ? max(1, (int)$exam->duration_minutes)
            : max(1, (int)ceil(collect($sectionRuntime)->sum('duration_seconds') / 60));

        return $runtimeExam;
    }

    /**
     * Decide whether an opened attempt has reached its deadline.
     *
     * @param object $exam
     * @param object $attempt
     * @param array $sectionState
     *
     * @return bool
     */
    public function shouldFinalizeTake(object $exam, object $attempt, array $sectionState): bool
    {
        return !empty($sectionState['is_finished']) || ($this->jftExamService?->hasExpired($exam, $attempt) ?? false);
    }

    /**
     * Resolve selected section codes for one attempt.
     *
     * @param object $attempt
     * @param array|null $sessionData
     *
     * @return array
     */
    public function resolveAttemptSelectedSectionCodes(object $attempt, ?array $sessionData = null): array
    {
        $persistedState = $this->examHandler->extractAttemptSectionState($attempt);

        if (!empty($persistedState['sections']) && is_array($persistedState['sections'])) {
            return collect($persistedState['sections'])
                ->pluck('section_code')
                ->filter()
                ->values()
                ->all();
        }

        return is_array($sessionData['selected_section_codes'] ?? null)
            ? array_values(array_filter(array_map('trim', $sessionData['selected_section_codes'])))
            : [];
    }

    /**
     * Resolve fallback duration minutes for one attempt.
     *
     * @param object $exam
     * @param array|null $sessionData
     *
     * @return int
     */
    public function resolveAttemptFallbackDurationMinutes(object $exam, ?array $sessionData = null): int
    {
        return max(1, (int)($sessionData['selected_duration_minutes'] ?? ($exam->duration_minutes ?? 60)));
    }

    /**
     * Resolve the question scope for one attempt.
     *
     * @param object $attempt
     * @param Collection $questions
     * @param array|null $sessionData
     * @param array|null $sectionState
     *
     * @return array
     */
    public function resolveAttemptScopedQuestionIds(
        object $attempt,
        Collection $questions,
        ?array $sessionData = null,
        ?array $sectionState = null
    ): array {
        $resolvedState = $sectionState ?? $this->examHandler->extractAttemptSectionState($attempt);

        if (!empty($resolvedState)) {
            $scopedQuestionIds = $this->examHandler->extractAttemptScopedQuestionIds($resolvedState);

            if (!empty($scopedQuestionIds)) {
                return $scopedQuestionIds;
            }
        }

        return $this->resolveSelectedQuestionIds(
            $questions,
            is_array($sessionData) ? ($sessionData['selected_section_codes'] ?? []) : []
        );
    }

    /**
     * Resolve selected question ids from chosen section codes.
     *
     * @param Collection $questions
     * @param array $selectedSectionCodes
     *
     * @return array
     */
    public function resolveSelectedQuestionIds(Collection $questions, array $selectedSectionCodes): array
    {
        $sectionCodes = collect($selectedSectionCodes)
            ->map(fn ($sectionCode) => trim((string)$sectionCode))
            ->filter()
            ->unique()
            ->values();

        if ($sectionCodes->isEmpty()) {
            return [];
        }

        return $questions
            ->filter(fn ($question) => $sectionCodes->contains(trim((string)($question->section_code ?? ''))))
            ->pluck('id')
            ->map(fn ($questionId) => (int)$questionId)
            ->values()
            ->all();
    }

    /**
     * Calculate remaining seconds for the active section.
     *
     * @param array $sectionState
     *
     * @return int
     */
    public function calculateCurrentSectionRemainingSeconds(array $sectionState): int
    {
        if (!empty($sectionState['shared_deadline_at'])) {
            return max(0, strtotime($sectionState['shared_deadline_at']) - time());
        }

        $currentSection = $this->examHandler->resolveCurrentAttemptSection($sectionState);

        if (!$currentSection || empty($currentSection['started_at'])) {
            return 0;
        }

        $durationSeconds = max(0, (int)($currentSection['duration_seconds'] ?? 0));

        if ($durationSeconds <= 0) {
            return 0;
        }

        $deadline = strtotime((string)$currentSection['started_at']) + $durationSeconds;

        return max(0, $deadline - time());
    }

    /**
     * Attach review metadata into attempt answers for later admin review.
     *
     * @param array $answers
     * @param array $selectedQuestionIds
     * @param array $selectedSectionCodes
     *
     * @return array
     */
    public function attachAttemptReviewMeta(array $answers, array $selectedQuestionIds, array $selectedSectionCodes): array
    {
        return $this->examHandler->mergeAttemptReviewMeta($answers, [
            'selected_question_ids' => collect($selectedQuestionIds)
                ->map(fn ($questionId) => (int)$questionId)
                ->filter(fn ($questionId) => $questionId > 0)
                ->values()
                ->all(),
            'selected_section_codes' => collect($selectedSectionCodes)
                ->map(fn ($sectionCode) => trim((string)$sectionCode))
                ->filter()
                ->values()
                ->all(),
        ]);
    }

    /**
     * Count answerable questions for one public section.
     *
     * @param Collection $questions
     *
     * @return int
     */
    public function countRenderableQuestions(Collection $questions): int
    {
        $nestedTypes = ['AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM'];
        $displayOnlyTypes = KiemTraCuoiHocPhanHandler::DISPLAY_ONLY_TYPES;
        $questionsById = $questions->keyBy(fn ($question) => (int)($question->id ?? 0));

        return $questions->reduce(function (int $count, $question) use ($nestedTypes, $displayOnlyTypes, $questionsById, $questions) {
            $type = strtoupper(trim((string)($question->type ?? '')));

            if (in_array(strtolower($type), $displayOnlyTypes, true)) {
                return $count;
            }

            if (!empty($question->parent_id)) {
                $parentQuestion = $questionsById->get((int)$question->parent_id);
                $parentType = strtoupper(trim((string)($parentQuestion->type ?? '')));

                return in_array($parentType, $nestedTypes, true) ? $count + 1 : $count;
            }

            if (in_array($type, $nestedTypes, true)) {
                $hasNestedChildren = $questions->contains(
                    fn ($item) => (int)($item->parent_id ?? 0) === (int)($question->id ?? 0)
                );

                return $hasNestedChildren ? $count : $count + 1;
            }

            return $count + 1;
        }, 0);
    }

    /**
     * Show public exam review details after submit.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return View|RedirectResponse
     */
    public function reviewWeb(Request $request, int $attemptId): View|RedirectResponse
    {
        $attempt = $this->loadReviewAttempt($attemptId, $request);

        if (!$attempt) {
            abort(404);
        }

        $exam = $this->examHandler->getById((int)$attempt->exam_id);

        if (!$exam) {
            abort(404);
        }

        $showSummary = 'result' === $request->query('view');
        $canShowImmediateResult = 1 === (int)($exam->publish_grade ?? 0);

        if (!$canShowImmediateResult) {
            return redirect()
                ->route('center.hv.public_exam.web_show', ['id' => $exam->id])
                ->with('error', 'Kết quả chi tiết hiện đang chờ công bố');
        }

        $questions = $this->examHandler->getQuestionsForAttempt((int)$exam->id, $attemptId);
        $selectedQuestionIds = $this->resolveAttemptScopedQuestionIds($attempt, $questions);
        $scopedQuestions = $this->filterQuestionsByIds($questions, $selectedQuestionIds);
        $submittedAnswers = $this->examHandler->extractAttemptAnswers($attempt);
        $isJlptLike = 'ja' === (string)($exam->language_code ?? '')
            && in_array((string)($exam->framework_code ?? ''), ['jlpt_like', KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE], true);
        $result = $isJlptLike
            ? (object)$this->examHandler->evaluateAttemptResult(
                (int)$exam->id,
                $submittedAnswers,
                $attemptId,
                $exam,
                null,
                $scopedQuestions
            )
            : (object)[
                'score' => (float)($attempt->score ?? 0),
                'correct' => (int)($attempt->correct_count ?? 0),
                'total' => (int)($attempt->total_questions ?? 0),
                'has_essay' => false,
                'essay_count' => 0,
                'mc_count' => (int)($attempt->total_questions ?? 0),
            ];

        return view('trungtam.hocvien.thi_public_result', [
            'exam' => $exam,
            'result' => $result,
            'attemptId' => $attemptId,
            'questions' => $scopedQuestions,
            'submittedAnswers' => $submittedAnswers,
            'canShowExplanation' => $this->examHandler->canShowExplanationsAfterSubmit($exam),
            'publicExamUrl' => route('center.hv.public_exam.web_show', ['id' => $exam->id]),
            'reviewUrl' => route('center.hv.public_exam.web_review', [
                'attemptId' => $attemptId,
            ]),
            'homeUrl' => config('app.is_center') ? '/hoc-vien' : '/sv/center',
            'canShowImmediateResult' => $canShowImmediateResult,
            'forceReviewDetail' => !$showSummary,
            'resultPresentation' => $this->examHandler->buildResultPresentationData(
                $exam,
                $result,
                $scopedQuestions,
                $submittedAnswers,
                $attemptId
            ),
        ]);
    }

    /**
     * Filter questions by the allowed ids.
     *
     * @param Collection $questions
     * @param array $questionIds
     *
     * @return Collection
     */
    public function filterQuestionsByIds(Collection $questions, array $questionIds = []): Collection
    {
        $allowedQuestionIds = collect($questionIds)
            ->map(fn ($questionId) => (int)$questionId)
            ->filter(fn (int $questionId) => $questionId > 0)
            ->values()
            ->all();

        if (empty($allowedQuestionIds)) {
            return $questions->values();
        }

        return $questions
            ->filter(fn ($question) => in_array((int)$question->id, $allowedQuestionIds, true))
            ->values();
    }

    /**
     * Build start-screen config for one public exam.
     *
     * @param object $exam
     * @param bool $includeQuestionCounts
     *
     * @return array
     */
    public function buildStartConfig(object $exam, bool $includeQuestionCounts = true): array
    {
        $questionCounts = $includeQuestionCounts ? $this->getStartSectionQuestionCounts($exam) : [];
        $sectionOptions = $this->examHandler->getSections((int)$exam->id)
            ->map(function ($section) use ($questionCounts) {
                $sectionCode = trim((string)($section->section_code ?? ''));

                return [
                    'section_code' => $sectionCode,
                    'section_name' => $section->section_name ?: strtoupper(str_replace('_', ' ', $sectionCode)),
                    'skill_code' => $section->skill_code ?? null,
                    'question_count' => (int)($questionCounts[$sectionCode] ?? 0),
                    'duration_minutes' => max(0, (int)($section->duration_minutes ?? 0)),
                ];
            })
            ->filter(fn ($section) => !empty($section['section_code']))
            ->values()
            ->all();

        $durationOptions = collect([30, 45, 60, 90, 120, (int)($exam->duration_minutes ?? 60)])
            ->filter(fn ($duration) => $duration > 0)
            ->unique()
            ->sort()
            ->values()
            ->map(fn ($duration) => [
                'value' => $duration,
                'label' => $duration >= 60 && 0 === $duration % 60 ? ($duration / 60) . ' giờ' : $duration . ' phút',
            ])
            ->all();

        if ($this->jftExamService?->usesWholeExamTimer($exam)) {
            $durationOptions = [['value' => (int)$exam->duration_minutes, 'label' => $exam->duration_minutes . ' phút']];
        }

        return [
            'sections' => $sectionOptions,
            'duration_options' => $durationOptions,
            'default_duration_minutes' => (int)($exam->duration_minutes ?? 60),
            'public_practice_mode' => $this->examHandler->resolvePublicPracticeMode($exam),
            'allows_flexible_section_pick' => !($this->jftExamService?->usesWholeExamTimer($exam) ?? false)
                && $this->examHandler->allowsFlexiblePublicPractice($exam) && !empty($sectionOptions),
        ];
    }

    /**
     * Count answerable questions per section for the start screen.
     *
     * @param object $exam
     *
     * @return array
     */
    private function getStartSectionQuestionCounts(object $exam): array
    {
        $countQuestions = fn () => $this->examHandler->getPreviewQuestions((int)$exam->id)
            ->filter(fn ($question) => '' !== trim((string)($question->section_code ?? '')))
            ->groupBy(fn ($question) => trim((string)($question->section_code ?? '')))
            ->map(fn (Collection $questions) => $this->countRenderableQuestions($questions))
            ->all();

        if ('random_per_student' !== ($exam->question_generation_mode ?? 'fixed')) {
            return $countQuestions();
        }

        // Random exams pick a full preview set just to count it, so share the result briefly across visitors.
        return Cache::remember(
            KiemTraCuoiHocPhanConstants::PUBLIC_START_COUNTS_CACHE_PREFIX . (int)$exam->id,
            KiemTraCuoiHocPhanConstants::PUBLIC_START_COUNTS_CACHE_SECONDS,
            $countQuestions
        );
    }

    /**
     * Queue exam result email if applicable.
     *
     * @param int $attemptId
     *
     * @return void
     */
    private function sendResultEmail(int $attemptId): void
    {
        $this->emailService->queueResultEmailForAttempt($attemptId);
    }

    /**
     * Upsert guest lead record.
     *
     * @param array $data
     *
     * @return array
     */
    private function upsertLead(array $data): array
    {
        return $this->referralRepository->upsertGuestLead([
            'email' => mb_strtolower(trim((string)($data['email'] ?? ''))),
            'phone' => $this->normalizePhone($data['phone'] ?? null),
            'ho_ten' => trim((string)$data['ho_ten']),
        ]);
    }

    /**
     * Check whether the submitted attempt count has reached the configured limit.
     *
     * @param int $submittedAttemptCount
     * @param object $exam
     *
     * @return bool
     */
    private function hasReachedAttemptLimit(int $submittedAttemptCount, object $exam): bool
    {
        $maxAttempts = (int)($exam->max_attempts ?? 0);

        if ($maxAttempts <= 0) {
            return false;
        }

        return $submittedAttemptCount >= $maxAttempts;
    }

    /**
     * Ensure exam exists and is published.
     *
     * @param int $examId
     *
     * @return object
     */
    private function getPublishedExamOrFail(int $examId): object
    {
        $exam = $this->examHandler->getById($examId);

        if (!$exam || 'published' !== $exam->status) {
            abort(404);
        }

        abort_unless($this->publicationService->canOpen($exam), 404);

        return $exam;
    }

    /**
     * Ensure exam time window is valid.
     *
     * @param object $exam
     *
     * @return void
     */
    private function assertExamIsOpen(object $exam): void
    {
        $now = now();

        if ($exam->start_time && $now->lt($exam->start_time)) {
            abort(422, 'Bài thi chưa đến giờ mở đề');
        }

        if ($exam->end_time && $now->gt($exam->end_time)) {
            abort(422, 'Bài thi đã kết thúc');
        }
    }

    /**
     * Map question for API response.
     *
     * @param object $question
     *
     * @return array
     */
    private function mapQuestion(object $question): array
    {
        return [
            'id' => $question->id,
            'type' => $question->type,
            'content' => $question->content,
            'points' => $question->points,
            'sort_order' => $question->sort_order,
            'answers' => collect($question->answers ?? [])
                ->map(fn ($answer) => [
                    'id' => $answer->id,
                    'content' => $answer->content,
                    'sort_order' => $answer->sort_order,
                ])->values()->all(),
        ];
    }

    /**
     * Normalize phone.
     *
     * @param string|null $phone
     *
     * @return string|null
     */
    private function normalizePhone(?string $phone): ?string
    {
        if (!$phone) {
            return null;
        }

        $normalized = preg_replace('/\D+/', '', $phone);

        return '' !== $normalized ? $normalized : null;
    }

    /**
     * Grade an authorized attempt while its submission lock is held.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse|RedirectResponse
     */
    private function submitWebUnlocked(Request $request, int $attemptId): JsonResponse|RedirectResponse
    {
        $attempt = $this->resolveAttempt($request, $attemptId);

        if (!$attempt || !in_array($attempt->status, [CenterExamResultConstants::ATTEMPT_STATUS_IN_PROGRESS, CenterLeadConstants::ATTEMPT_STATUS_SUBMITTED, CenterLeadConstants::ATTEMPT_STATUS_GRADED], true)) {
            abort(404);
        }

        if (CenterExamResultConstants::ATTEMPT_STATUS_IN_PROGRESS === $attempt->status) {
            $exam = $this->examHandler->getById((int)$attempt->exam_id);
            $questions = null;

            if ($this->jftExamService?->usesWholeExamTimer($exam) && !$this->jftExamService->hasExpired($exam, $attempt)) {
                $questions = $this->examHandler->getQuestionsForAttempt((int)$attempt->exam_id, $attemptId);
                $runtime = $this->buildAttemptSectionRuntime($exam, $questions);
                $state = $this->examHandler->syncAttemptSectionState($attemptId, $runtime, (string)$attempt->started_at, false);

                if (empty($state['is_finished']) && (int)($state['current_section_index'] ?? 0) < count($state['sections'] ?? []) - 1) {
                    $message = 'Hãy nộp lần lượt từng phần trước khi nộp toàn bộ bài thi.';

                    return $request->expectsJson()
                        ? $this->examSubmissionError($message, 422)
                        : redirect()->route('center.hv.public_exam.web_show', ['id' => $attempt->exam_id], 303)->withErrors(['exam_submit' => $message]);
                }
            }

            try {
                $answers = $this->examHandler->prepareSubmittedAnswers($request, $attemptId);
            } catch (InvalidArgumentException $exception) {
                if ($request->expectsJson()) {
                    return $this->examSubmissionError($exception->getMessage(), 422);
                }

                return redirect()->route('center.hv.public_exam.web_show', ['id' => $attempt->exam_id], 303)
                    ->withErrors(['exam_submit' => $exception->getMessage()]);
            }
            $sessionData = $this->getExamSession((int)$attempt->exam_id, $this->resolveStudentFromRequest($request));
            $questions ??= $this->examHandler->getQuestionsForAttempt((int)$attempt->exam_id, $attemptId);
            $questionIds = $this->resolveAttemptScopedQuestionIds($attempt, $questions, $sessionData);
            $answers = $this->attachAttemptReviewMeta($answers, $questionIds, $sessionData['selected_section_codes'] ?? []);
            $this->submitAttempt($attemptId, $answers, $questionIds);
        }
        $url = $this->submissionResultUrl($request, $attempt);

        return $request->expectsJson()
            ? response()->json(['success' => true, 'redirect_url' => $url])
            : redirect()->to($url, 303);
    }

    /**
     * Preserve guest authorization and iframe context on the GET result URL.
     *
     * @param Request $request
     * @param object $attempt
     *
     * @return string
     */
    private function submissionResultUrl(Request $request, object $attempt): string
    {
        $token = (string)$request->input('guest_access_token', $request->header('X-Guest-Access-Token', ''));

        if ('' === $token && empty($attempt->masv)) {
            $sessionData = $this->getExamSession((int)$attempt->exam_id);
            $token = (string)($sessionData['guest_access_token'] ?? '');
        }

        return route('center.hv.public_exam.web_review', array_filter([
            'attemptId' => $attempt->id,
            'guest_access_token' => $token,
            'iframe' => $request->boolean('iframe') ? 1 : null,
            'view' => 'result',
        ], static fn ($value): bool => null !== $value && '' !== $value));
    }

    /**
     * Return the existing draft success envelope.
     *
     * @param array $data
     * @param string $message
     *
     * @return JsonResponse
     */
    private function examSubmissionSuccess(array $data, string $message): JsonResponse
    {
        return response()->json(['success' => true, 'message' => $message, 'data' => $data]);
    }

    /**
     * Return a safe draft or submission failure envelope.
     *
     * @param string $message
     * @param int $status
     *
     * @return JsonResponse
     */
    private function examSubmissionError(string $message, int $status): JsonResponse
    {
        return response()->json(['success' => false, 'message' => $message], $status);
    }

    /**
     * Persist an authorized draft or return a confirmed completed-attempt URL.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    private function saveDraftWebUnlocked(Request $request, int $attemptId): JsonResponse
    {
        $attempt = $this->resolveAttempt($request, $attemptId);

        if ($attempt && in_array($attempt->status, [CenterLeadConstants::ATTEMPT_STATUS_SUBMITTED, CenterLeadConstants::ATTEMPT_STATUS_GRADED], true)) {
            return response()->json([
                'success' => false,
                'code' => 'attempt_completed',
                'message' => 'Bài thi đã được nộp. Vui lòng xem kết quả.',
                'redirect_url' => $this->submissionResultUrl($request, $attempt),
            ], 409);
        }

        if (!$attempt || CenterExamResultConstants::ATTEMPT_STATUS_IN_PROGRESS !== $attempt->status) {
            return $this->examSubmissionError('Attempt not found', 404);
        }

        $exam = $this->examHandler->getById((int)$attempt->exam_id);

        if ($exam && $this->jftExamService?->hasExpired($exam, $attempt)) {
            $this->submitAttempt($attemptId, $this->examHandler->extractAttemptAnswers($attempt));

            return response()->json([
                'success' => false,
                'code' => 'attempt_completed',
                'message' => 'Đã hết thời gian. Bài thi đã được nộp với các câu trả lời đã lưu.',
                'redirect_url' => $this->submissionResultUrl($request, $attempt),
            ], 409);
        }

        try {
            $answers = $this->examHandler->prepareSubmittedAnswers($request, $attemptId);
        } catch (InvalidArgumentException $e) {
            return $this->examSubmissionError($e->getMessage(), 422);
        }
        $student = $this->resolveStudentFromRequest($request);
        $sessionData = $this->getExamSession((int)$attempt->exam_id, $student);
        $questions = $this->examHandler->getQuestionsForAttempt((int)$attempt->exam_id, $attemptId);
        $sectionRuntime = $this->buildAttemptSectionRuntime(
            $exam,
            $questions,
            $this->resolveAttemptSelectedSectionCodes($attempt, $sessionData),
            $this->resolveAttemptFallbackDurationMinutes($exam, $sessionData)
        );
        $sectionAction = trim((string)$request->input('section_action', 'save'));
        $expectedSectionCode = $request->filled('current_section_code')
            ? trim((string)$request->input('current_section_code'))
            : null;
        $targetSectionCode = $request->filled('target_section_code')
            ? trim((string)$request->input('target_section_code'))
            : null;

        if ($this->jftExamService?->usesWholeExamTimer($exam)) {
            $currentState = $this->examHandler->syncAttemptSectionState($attemptId, $sectionRuntime, (string)$attempt->started_at, false);
            $activeSection = $this->examHandler->resolveCurrentAttemptSection($currentState);
            $answers = null !== $expectedSectionCode && $expectedSectionCode !== ($activeSection['section_code'] ?? null)
                ? (json_decode((string)$attempt->answers, true) ?: [])
                : $this->jftExamService->sectionAnswers($exam, $attempt, $answers, $currentState);

            if ('jump' === $sectionAction) {
                return $this->examSubmissionError('Hãy nộp phần đang làm trước khi chuyển sang phần tiếp theo.', 422);
            }
        }

        if ('advance' === $sectionAction) {
            $sectionState = $this->examHandler->advanceAttemptSectionState(
                $attemptId,
                $sectionRuntime,
                $expectedSectionCode,
                (string)($attempt->started_at ?? now()->toDateTimeString())
            );
        } elseif ('jump' === $sectionAction && null !== $targetSectionCode) {
            $sectionState = $this->examHandler->jumpAttemptSectionState(
                $attemptId,
                $sectionRuntime,
                $targetSectionCode,
                $expectedSectionCode,
                (string)($attempt->started_at ?? now()->toDateTimeString())
            );
        } elseif ('pause_current_section' === $sectionAction) {
            if ($this->jftExamService?->usesWholeExamTimer($exam)) {
                return $this->examSubmissionError('Đề này dùng đồng hồ chung, không thể tạm dừng thời gian.', 422);
            }

            $pauseSeconds = max(0, (int)$request->input('pause_seconds', 0));

            if (empty($sectionRuntime)) {
                $this->examHandler->pauseAttemptTimer($attemptId, $pauseSeconds);
                $sectionState = [];
            } else {
                $sectionState = $this->examHandler->pauseAttemptCurrentSectionTimer(
                    $attemptId,
                    $sectionRuntime,
                    $expectedSectionCode,
                    $pauseSeconds,
                    (string)($attempt->started_at ?? now()->toDateTimeString())
                );
            }
        } else {
            $sectionState = $currentState ?? $this->examHandler->syncAttemptSectionState(
                $attemptId,
                $sectionRuntime,
                (string)($attempt->started_at ?? now()->toDateTimeString()),
                false
            );
        }
        $savedAttempt = $this->saveDraftAttempt($attemptId, $answers, !empty($sectionState) ? $sectionState : null);

        if (!$savedAttempt) {
            return $this->examSubmissionError('Unable to save draft', 422);
        }

        return $this->examSubmissionSuccess([
            'attempt_id' => $savedAttempt->id,
            'saved_at' => $savedAttempt->updated_at,
            'answers' => $this->examHandler->extractAttemptAnswers($savedAttempt),
            'flagged_question_ids' => $this->examHandler->extractAttemptFlaggedQuestionIds($savedAttempt),
            'section_state' => $sectionState,
            'current_section' => $this->examHandler->resolveCurrentAttemptSection($sectionState),
            'current_section_remaining_seconds' => $this->calculateCurrentSectionRemainingSeconds($sectionState),
            'exam_finished' => (bool)($sectionState['is_finished'] ?? false),
        ], 'Đã lưu nháp');
    }

    /**
     * Load one submitted guest attempt for review.
     *
     * @param int $attemptId
     * @param Request|null $request
     *
     * @return object|null
     */
    private function loadReviewAttempt(int $attemptId, ?Request $request = null): ?object
    {
        $attempt = $this->examHandler->getAttemptById($attemptId);

        if (!$attempt || !in_array($attempt->status, [CenterLeadConstants::ATTEMPT_STATUS_SUBMITTED, CenterLeadConstants::ATTEMPT_STATUS_GRADED])) {
            return null;
        }

        if (session('is_center_sv')) {
            return $this->examHandler->getStudentAttemptById($attemptId, (string)session('masv'));
        }

        $examSession = $this->getExamSession((int)$attempt->exam_id);
        $guestAccessToken = is_array($examSession) ? (string)($examSession['guest_access_token'] ?? '') : '';

        if ('' === $guestAccessToken && $request) {
            $guestAccessToken = (string)$request->request->get('guest_access_token', '')
                ?: (string)$request->header('X-Guest-Access-Token', '');
        }

        if ('' === $guestAccessToken) {
            return null;
        }

        return $this->examHandler->getGuestAttemptById($attemptId, $guestAccessToken);
    }

    /**
     * Check whether a Sanctum token has expired by explicit timestamp or configured lifetime.
     *
     * @param PersonalAccessToken $accessToken
     *
     * @return bool
     */
    private function isPersonalAccessTokenExpired(PersonalAccessToken $accessToken): bool
    {
        if ($accessToken->expires_at && $accessToken->expires_at->isPast()) {
            return true;
        }

        $expirationMinutes = config('sanctum.expiration');

        if ($expirationMinutes && $accessToken->created_at) {
            return $accessToken->created_at->copy()->addMinutes((int)$expirationMinutes)->isPast();
        }

        return false;
    }
}
