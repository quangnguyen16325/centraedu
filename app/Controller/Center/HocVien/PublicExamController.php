<?php

namespace App\Controller\Center\HocVien;

use App\Controller\Api\ApiController;
use App\Handler\Center\HocVien\PublicExamHandler;
use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class PublicExamController extends ApiController
{
    public function __construct(
        private readonly PublicExamHandler $handler,
        private readonly KiemTraCuoiHocPhanHandler $examHandler
    ) {
    }

    /**
     * Check access to one public exam.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function accessCheck(Request $request, int $id): JsonResponse
    {
        return $this->success($this->handler->checkAccess($id, $request));
    }

    /**
     * Show public exam UI.
     *
     * @param Request $request
     * @param int $id
     *
     * @return mixed
     */
    public function show(Request $request, int $id)
    {
        $exam = $this->handler->getPublicExam($id, $request);

        if (!$exam || 'published' !== $exam->status) {
            abort(404);
        }

        if (!$this->handler->verifyExamPassword($exam, $request)) {
            return view('trungtam.hocvien.thi_password', compact('exam'));
        }

        $student = $this->handler->resolveStudentFromRequest($request);

        if (!$student && ($exam->audience_mode ?? 'student_only') !== 'guest_allowed') {
            abort(403, 'Bài thi này chỉ hiển thị cho sinh viên đã đăng ký');
        }

        if ($student && !$this->handler->studentBelongsToExam($exam, (string)$student->masv)) {
            abort(403, 'Bạn không thuộc lớp được phép làm bài thi này');
        }

        $examSession = $this->getExamSession($id, $student);

        if ($student && null !== $examSession) {
            $attempt = $this->examHandler->getStudentAttemptById((int)$examSession['attempt_id'], $student->masv);

            if ($attempt && 'in_progress' === $attempt->status) {
                return $this->renderStudentTakeView($exam, $attempt, $student);
            }
        }

        if ($student) {
            $attempt = $this->examHandler->getInProgressAttempt($id, $student->masv);

            if ($attempt && 'in_progress' === $attempt->status) {
                return $this->renderStudentTakeView($exam, $attempt, $student);
            }
        }

        if (!$student && null !== $examSession) {
            $attempt = $this->examHandler->getGuestAttemptById((int)$examSession['attempt_id'], (string)$examSession['guest_access_token']);

            if ($attempt && 'in_progress' === $attempt->status) {
                return $this->renderGuestTakeView($exam, $attempt, (string)$examSession['guest_access_token']);
            }
        }

        $startConfig = $this->handler->buildStartConfig($exam);

        return view('trungtam.hocvien.thi_guest_start', [
            'exam' => $exam,
            'startConfig' => $startConfig,
            'startUrl' => route('center.hv.public_exam.web_start', ['id' => $id]),
            'backUrl' => config('app.is_center') ? '/hoc-vien' : '/sv/center',
            'isStudentMode' => (bool)$student,
            'studentProfile' => $student,
        ]);
    }

    /**
     * Submit guest info and start exam.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function guestStart(Request $request, int $id): JsonResponse
    {
        $request->validate(
            $this->getGuestStartValidationRules(),
            $this->getGuestStartValidationMessages()
        );

        $result = $this->handler->registerGuestAndStart(
            $id,
            $request->only(['ho_ten', 'phone', 'email']),
            $request
        );

        if (!empty($result['duplicate_student'])) {
            return $this->error($result['message'], 422, ['duplicate_student' => true]);
        }

        return $this->success($result, 'Đã tạo lead và bắt đầu bài thi');
    }

    /**
     * Submit guest info from public web UI.
     *
     * @param Request $request
     * @param int $id
     *
     * @return mixed
     */
    public function guestStartWeb(Request $request, int $id)
    {
        $exam = $this->handler->getPublicExam($id, $request);

        if (!$this->handler->verifyExamPassword($exam, $request)) {
            return redirect()->route('center.hv.public_exam.web_show', ['id' => $id])
                ->withErrors(['exam_password' => 'Vui lòng nhập mật khẩu bài thi hợp lệ.']);
        }

        $startConfig = $this->handler->buildStartConfig($exam, false);
        $allowsFlexibleSectionPick = (bool)($startConfig['allows_flexible_section_pick'] ?? false);
        $allowedSectionCodes = collect($startConfig['sections'])->pluck('section_code')->filter()->values()->all();
        $allowedDurations = collect($startConfig['duration_options'])->pluck('value')->map(fn ($value) => (int)$value)->all();
        $student = $this->handler->resolveStudentFromRequest($request);

        if ($student && !$this->handler->studentBelongsToExam($exam, (string)$student->masv)) {
            abort(403, 'Bạn không thuộc lớp được phép làm bài thi này');
        }

        $request->validate(
            $this->getGuestStartValidationRules($student),
            $this->getGuestStartValidationMessages()
        );

        $practiceMode = $allowsFlexibleSectionPick && 'section_pick' === $request->input('practice_mode')
            ? 'section_pick'
            : 'full';
        $selectedSectionCodes = collect($request->input('selected_section_codes', []))
            ->map(fn ($sectionCode) => trim((string)$sectionCode))
            ->filter()
            ->unique()
            ->values()
            ->all();

        if ('section_pick' === $practiceMode && $allowsFlexibleSectionPick && !empty($allowedSectionCodes)) {
            $selectedSectionCodes = array_values(array_intersect($selectedSectionCodes, $allowedSectionCodes));

            if (empty($selectedSectionCodes)) {
                return back()->withInput()->withErrors([
                    'selected_section_codes' => 'Vui lòng chọn ít nhất một part trước khi bắt đầu.',
                ]);
            }
        } else {
            $selectedSectionCodes = [];
        }

        $selectedDurationMinutes = (int)$request->input('selected_duration_minutes', 0);

        if (!empty($allowedDurations) && !in_array($selectedDurationMinutes, $allowedDurations, true)) {
            $selectedDurationMinutes = (int)($startConfig['default_duration_minutes'] ?? ($exam->duration_minutes ?? 60));
        }

        if ($student) {
            $attempt = $this->handler->getOrCreateStudentAttempt($id, $student, $request);

            session([
                $this->getExamSessionKey($id, $student) => [
                    'attempt_id' => $attempt->id,
                    'selected_section_codes' => $selectedSectionCodes,
                    'selected_duration_minutes' => $selectedDurationMinutes,
                ],
            ]);

            return redirect()->route('center.hv.public_exam.web_show', ['id' => $id]);
        }

        $result = $this->handler->registerGuestAndStart($id, $request->only(['ho_ten', 'phone', 'email']), $request);

        if (!empty($result['duplicate_student'])) {
            return back()->withInput()->withErrors([
                'email' => $result['message'],
            ]);
        }

        session([
            $this->getExamSessionKey($id) => [
                'attempt_id' => $result['attempt']['id'],
                'guest_access_token' => $result['attempt']['guest_access_token'],
                'lead_id' => $result['participant']['lead_id'],
                'selected_section_codes' => $selectedSectionCodes,
                'selected_duration_minutes' => $selectedDurationMinutes,
            ],
        ]);

        return redirect()->route('center.hv.public_exam.web_show', ['id' => $id]);
    }

    /**
     * Save public exam draft.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function saveDraft(Request $request, int $attemptId): JsonResponse
    {
        return $this->handler->saveDraftWeb($request, $attemptId);
    }

    /**
     * Submit public exam attempt.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function submit(Request $request, int $attemptId): JsonResponse
    {
        $attempt = $this->resolveAttempt($request, $attemptId);

        if (!$attempt || 'in_progress' !== $attempt->status) {
            return $this->error('Attempt not found', 404);
        }

        try {
            $answers = $this->examHandler->prepareSubmittedAnswers($request, $attemptId);
        } catch (InvalidArgumentException $e) {
            return $this->error($e->getMessage(), 422);
        }
        $exam = $this->examHandler->getById((int)$attempt->exam_id);
        $student = $this->handler->resolveStudentFromRequest($request);
        $sessionData = $this->getExamSession((int)$attempt->exam_id, $student);
        $questions = $this->examHandler->getQuestionsForAttempt((int)$exam->id, $attemptId);
        $selectedQuestionIds = $this->resolveAttemptScopedQuestionIds($attempt, $questions, $sessionData);
        $result = $this->handler->submitAttempt($attemptId, $answers, $selectedQuestionIds);
        $canShowImmediateResult = 1 === (int)($exam->publish_grade ?? 0);

        if (!$canShowImmediateResult) {
            return $this->success([
                'submitted' => true,
                'can_show_result' => false,
                'attempt_id' => $attemptId,
                'message' => 'Kết quả chi tiết hiện đang chờ công bố',
            ], 'Nộp bài thành công');
        }

        return $this->success(array_merge((array)$result, [
            'submitted' => true,
            'can_show_result' => true,
            'attempt_id' => $attemptId,
        ]), 'Nộp bài thành công');
    }

    /**
     * Submit public exam attempt from web UI.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse|RedirectResponse
     */
    public function submitWeb(Request $request, int $attemptId): JsonResponse|RedirectResponse
    {
        return $this->handler->submitWeb($request, $attemptId);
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
        return $this->handler->reviewWeb($request, $attemptId);
    }

    /**
     * Get validation rules for the public exam start form.
     *
     * @param object|null $student
     *
     * @return array
     */
    private function getGuestStartValidationRules(?object $student = null): array
    {
        $phoneRequiredRule = $student ? 'nullable' : 'required';

        return [
            'ho_ten' => ($student ? 'nullable' : 'required') . '|string|max:255',
            'phone' => $phoneRequiredRule . '|regex:/^0[0-9]{9}$/',
            'email' => ($student ? 'nullable' : 'required') . '|email|max:255',
            'practice_mode' => 'nullable|string|in:full,section_pick',
            'selected_section_codes' => 'nullable|array',
            'selected_section_codes.*' => 'string',
            'selected_duration_minutes' => 'nullable|integer',
        ];
    }

    /**
     * Get validation messages for the public exam start form.
     *
     * @return array
     */
    private function getGuestStartValidationMessages(): array
    {
        return [
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'phone.regex' => 'Số điện thoại phải gồm đúng 10 chữ số và bắt đầu bằng 0.',
        ];
    }

    /**
     * Resolve one student or guest attempt.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return object|null
     */
    private function resolveAttempt(Request $request, int $attemptId): ?object
    {
        return $this->handler->resolveAttempt($request, $attemptId);
    }

    /**
     * Render guest exam take screen.
     *
     * @param object $exam
     * @param object $attempt
     * @param string $guestAccessToken
     *
     * @return mixed
     */
    private function renderGuestTakeView(object $exam, object $attempt, string $guestAccessToken)
    {
        $examSession = $this->getExamSession((int)$exam->id) ?? [];

        return $this->renderTakeView($exam, $attempt, $examSession, $guestAccessToken);
    }

    /**
     * Render student exam take screen with selected public parts.
     *
     * @param object $exam
     * @param object $attempt
     * @param object $student
     *
     * @return mixed
     */
    private function renderStudentTakeView(object $exam, object $attempt, object $student)
    {
        $examSession = $this->getExamSession((int)$exam->id, $student) ?? [];

        return $this->renderTakeView($exam, $attempt, $examSession, null);
    }

    /**
     * Render the public take screen with section-level timing.
     *
     * @param object $exam
     * @param object $attempt
     * @param array $examSession
     * @param string|null $guestAccessToken
     *
     * @return mixed
     */
    private function renderTakeView(object $exam, object $attempt, array $examSession, ?string $guestAccessToken = null)
    {
        $attemptId = (int)$attempt->id;
        $questions = $this->examHandler->getQuestionsForAttempt((int)$exam->id, $attemptId);
        $sortSections = $this->examHandler->getSections((int)$exam->id);
        $mondais = $this->examHandler->getExamMondais((int)$exam->id);
        $sectionRuntime = $this->buildAttemptSectionRuntime(
            $exam,
            $questions,
            $this->resolveAttemptSelectedSectionCodes($attempt, $examSession),
            $this->resolveAttemptFallbackDurationMinutes($exam, $examSession)
        );
        $sectionState = $this->examHandler->syncAttemptSectionState(
            $attemptId,
            $sectionRuntime,
            (string)($attempt->started_at ?? now()->toDateTimeString())
        );
        $selectedQuestionIds = $this->resolveAttemptScopedQuestionIds($attempt, $questions, $examSession, $sectionState);
        $scopedQuestions = $this->filterQuestionsByIds($questions, $selectedQuestionIds);
        $savedAnswers = $this->examHandler->extractAttemptAnswers($attempt);

        if ($this->handler->shouldFinalizeTake($exam, $attempt, $sectionState)) {
            $result = $this->handler->submitAttempt($attemptId, $savedAnswers, $selectedQuestionIds);

            return $this->renderPublicResultView(
                $exam,
                $attemptId,
                $result,
                $scopedQuestions,
                $savedAnswers,
                1 === (int)($exam->publish_grade ?? 0)
            );
        }

        $runtimeExam = $this->handler->buildRuntimeExam($exam, $sectionRuntime);

        return view('trungtam.hocvien.thi_take', [
            'exam' => $runtimeExam,
            'questions' => $scopedQuestions,
            'attemptId' => $attemptId,
            'attempt' => $attempt,
            'savedAnswers' => $savedAnswers,
            'flaggedQuestionIds' => $this->examHandler->extractAttemptFlaggedQuestionIds($attempt),
            'hvBase' => config('app.is_center') ? '/hoc-vien' : '/sv/center',
            'submitUrl' => route('center.hv.public_exam.web_submit', ['attemptId' => $attemptId]),
            'draftSaveUrl' => route('center.hv.public_exam.draft', ['attemptId' => $attemptId]),
            'previewBackUrl' => route('center.hv.public_exam.web_show', ['id' => $exam->id]),
            'guestAccessToken' => $guestAccessToken,
            'sortSections' => $sortSections,
            'mondais' => $mondais,
            'sectionRuntime' => $sectionRuntime,
            'sectionState' => $sectionState,
            'currentSection' => $this->examHandler->resolveCurrentAttemptSection($sectionState),
            'currentSectionRemainingSeconds' => $this->calculateCurrentSectionRemainingSeconds($sectionState),
        ]);
    }

    /**
     * Render the public result screen.
     *
     * @param object $exam
     * @param int $attemptId
     * @param object $result
     * @param Collection $questions
     * @param array $submittedAnswers
     * @param bool $canShowImmediateResult
     * @param string|null $guestAccessToken
     *
     * @return mixed
     */
    private function renderPublicResultView(
        object $exam,
        int $attemptId,
        object $result,
        Collection $questions,
        array $submittedAnswers,
        bool $canShowImmediateResult,
        ?string $guestAccessToken = null
    ) {
        if (empty($guestAccessToken)) {
            $examSession = $this->getExamSession((int)$exam->id);
            $guestAccessToken = is_array($examSession) ? (string)($examSession['guest_access_token'] ?? '') : '';
        }

        if (!empty($guestAccessToken)) {
            $existingSession = $this->getExamSession((int)$exam->id);
            session([
                'center_public_exam_' . (int)$exam->id => array_merge(is_array($existingSession) ? $existingSession : [], [
                    'attempt_id' => $attemptId,
                    'guest_access_token' => $guestAccessToken,
                ]),
            ]);
        }

        return view('trungtam.hocvien.thi_public_result', [
            'exam' => $exam,
            'result' => $result,
            'attemptId' => $attemptId,
            'questions' => $questions,
            'submittedAnswers' => $submittedAnswers,
            'canShowExplanation' => $this->examHandler->canShowExplanationsAfterSubmit($exam),
            'publicExamUrl' => route('center.hv.public_exam.web_show', ['id' => $exam->id]),
            'reviewUrl' => route('center.hv.public_exam.web_review', [
                'attemptId' => $attemptId,
            ]),
            'homeUrl' => config('app.is_center') ? '/hoc-vien' : '/sv/center',
            'canShowImmediateResult' => $canShowImmediateResult,
            'resultPresentation' => $this->examHandler->buildResultPresentationData(
                $exam,
                $result,
                $questions,
                $submittedAnswers,
                $attemptId
            ),
        ]);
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
    private function buildAttemptSectionRuntime(
        object $exam,
        Collection $questions,
        array $selectedSectionCodes = [],
        ?int $fallbackDurationMinutes = null
    ): array {
        return $this->handler->buildAttemptSectionRuntime($exam, $questions, $selectedSectionCodes, $fallbackDurationMinutes);
    }

    /**
     * Resolve selected section codes for one attempt.
     *
     * @param object $attempt
     * @param array|null $sessionData
     *
     * @return array
     */
    private function resolveAttemptSelectedSectionCodes(object $attempt, ?array $sessionData = null): array
    {
        return $this->handler->resolveAttemptSelectedSectionCodes($attempt, $sessionData);
    }

    /**
     * Resolve fallback duration minutes for one attempt.
     *
     * @param object $exam
     * @param array|null $sessionData
     *
     * @return int
     */
    private function resolveAttemptFallbackDurationMinutes(object $exam, ?array $sessionData = null): int
    {
        return $this->handler->resolveAttemptFallbackDurationMinutes($exam, $sessionData);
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
    private function resolveAttemptScopedQuestionIds(
        object $attempt,
        Collection $questions,
        ?array $sessionData = null,
        ?array $sectionState = null
    ): array {
        return $this->handler->resolveAttemptScopedQuestionIds($attempt, $questions, $sessionData, $sectionState);
    }

    /**
     * Filter questions by the allowed ids.
     *
     * @param Collection $questions
     * @param array $questionIds
     *
     * @return Collection
     */
    private function filterQuestionsByIds(Collection $questions, array $questionIds = []): Collection
    {
        return $this->handler->filterQuestionsByIds($questions, $questionIds);
    }

    /**
     * Calculate remaining seconds for the active section.
     *
     * @param array $sectionState
     *
     * @return int
     */
    private function calculateCurrentSectionRemainingSeconds(array $sectionState): int
    {
        return $this->handler->calculateCurrentSectionRemainingSeconds($sectionState);
    }

    /**
     * Resolve selected question ids from chosen section codes.
     *
     * @param Collection $questions
     * @param array $selectedSectionCodes
     *
     * @return array<int>
     */
    private function resolveSelectedQuestionIds(Collection $questions, array $selectedSectionCodes): array
    {
        return $this->handler->resolveSelectedQuestionIds($questions, $selectedSectionCodes);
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
    private function attachAttemptReviewMeta(array $answers, array $selectedQuestionIds, array $selectedSectionCodes): array
    {
        return $this->handler->attachAttemptReviewMeta($answers, $selectedQuestionIds, $selectedSectionCodes);
    }

    /**
     * Get guest session data.
     *
     * @param int $examId
     *
     * @return array|null
     */
    private function getExamSession(int $examId, ?object $student = null): ?array
    {
        return $this->handler->getExamSession($examId, $student);
    }

    /**
     * Remove guest session data.
     *
     * @param int $examId
     *
     * @return void
     */
    private function forgetExamSession(int $examId, ?object $student = null): void
    {
        session()->forget($this->getExamSessionKey($examId, $student));
    }

    /**
     * Build guest session key.
     *
     * @param int $examId
     *
     * @return string
     */
    private function getExamSessionKey(int $examId, ?object $student = null): string
    {
        return $this->handler->getExamSessionKey($examId, $student);
    }
}
