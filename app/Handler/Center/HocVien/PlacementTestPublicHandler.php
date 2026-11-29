<?php

namespace App\Handler\Center\HocVien;

use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use App\Repository\Center\PlacementTestRepository;
use App\Services\Center\PlacementTestService;
use Carbon\Carbon;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class PlacementTestPublicHandler
{
    public function __construct(
        private readonly PlacementTestRepository $repository,
        private readonly PlacementTestService $service,
        private readonly KiemTraCuoiHocPhanHandler $examHandler,
        private readonly ?PublicExamHandler $publicExamHandler = null
    ) {
    }

    /**
     * Get display data for the placement test public landing page.
     *
     * @param string $token
     * @param Request $request
     *
     * @return array
     */
    public function getShowData(string $token, Request $request): array
    {
        $test = $this->repository->findByToken($token);

        if (!$test) {
            abort(404, 'Không tìm thấy bài kiểm tra đầu vào.');
        }

        $availability = $this->service->checkTestAvailability($test);
        $imageUrl = $this->service->resolveImageUrl($test->image);

        $defaultName = '';
        $defaultEmail = '';
        $defaultMasv = '';
        $defaultPhone = '';

        if (session('is_center_sv') || session('masv')) {
            $defaultMasv = (string)session('masv', '');
            $defaultName = (string)session('tensv', session('hoten', ''));
            $defaultEmail = (string)session('email', '');
        }

        $exam = !empty($test->exam_id) ? $this->examHandler->getById((int)$test->exam_id) : null;
        $questionCount = $exam ? $this->getAnswerableQuestionCount((int)$exam->id) : 0;
        $passScorePercent = (float)(!empty($test->pass_score) && $test->pass_score > 0
            ? $test->pass_score
            : ($exam->pass_score ?? 50));
        $totalPoints = (float)($exam->total_score ?? 10);
        $passScorePoints = round(($totalPoints * $passScorePercent) / 100, 2);

        $activeSession = session('placement_test_' . $test->id);
        $activeAttempt = null;

        if (is_array($activeSession) && !empty($activeSession['attempt_id'])) {
            $activeAttempt = $this->repository->findAttemptById((int)$activeSession['attempt_id']);

            if ($activeAttempt && 'in_progress' !== $activeAttempt->status) {
                $activeAttempt = null;
            }
        }

        return [
            'test' => $test,
            'exam' => $exam,
            'availability' => $availability,
            'imageUrl' => $imageUrl,
            'questionCount' => $questionCount,
            'passScorePercent' => $passScorePercent,
            'passScorePoints' => $passScorePoints,
            'totalPoints' => $totalPoints,
            'defaultName' => $defaultName,
            'defaultEmail' => $defaultEmail,
            'defaultMasv' => $defaultMasv,
            'defaultPhone' => $defaultPhone,
            'activeAttempt' => $activeAttempt,
            'startUrl' => route('center.placement_test.start', ['token' => $test->token ?: $token]),
        ];
    }

    /**
     * Start a placement test attempt from candidate credentials.
     *
     * @param string $token
     * @param Request $request
     *
     * @return array
     */
    public function startAttempt(string $token, Request $request): array
    {
        $test = $this->repository->findByToken($token);

        if (!$test) {
            abort(404, 'Không tìm thấy bài kiểm tra đầu vào.');
        }

        $availability = $this->service->checkTestAvailability($test);

        if (!$availability['can_take']) {
            return [
                'success' => false,
                'redirect' => null,
                'error' => $availability['message'],
            ];
        }

        $candidateType = trim((string)$request->input('candidate_type', ''));

        if ('' === $candidateType) {
            $candidateType = $request->filled('ho_ten') ? 'guest' : 'student';
        }

        $email = strtolower(trim((string)$request->input('email', '')));
        $phone = trim((string)$request->input('phone', ''));
        $hoTen = trim((string)$request->input('ho_ten', ''));
        $masv = trim((string)$request->input('masv', ''));
        $isStudent = false;

        if ('student' === $candidateType) {
            $studentLogin = trim((string)$request->input('student_login', ''));
            $password = (string)$request->input('password', '');
            $student = '' !== $studentLogin
                ? $this->repository->findCenterStudentByLogin($studentLogin)
                : null;

            if (!$student || empty($student->password) || !Hash::check($password, $student->password)) {
                return [
                    'success' => false,
                    'error' => 'Email/mã học viên hoặc mật khẩu không đúng.',
                ];
            }

            if (empty($student->is_activated) && empty($student->temp_password_active)) {
                return ['success' => false, 'error' => 'Tài khoản học viên chưa được kích hoạt.'];
            }

            $request->session()->regenerate();
            session([
                'email' => $student->email,
                'masv' => $student->masv,
                'is_center_sv' => true,
                'hodem_sv' => $student->hodem ?? '',
                'ten_sv' => $student->ten ?? '',
            ]);

            $isStudent = true;
            $email = strtolower((string)$student->email);
            $hoTen = trim(($student->hodem ?? '') . ' ' . ($student->ten ?? '')) ?: ($student->ten ?? $email);
            $masv = (string)($student->masv ?? '');

            if ('' === $phone && !empty($student->dienthoai)) {
                $phone = (string)$student->dienthoai;
            }
        } else {
            if ('' === $email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return ['success' => false, 'error' => 'Vui lòng nhập địa chỉ email hợp lệ.'];
            }

            if ('' === $hoTen) {
                return ['success' => false, 'error' => 'Vui lòng nhập họ và tên thí sinh.'];
            }
            $isStudent = false;
            $masv = '';
        }

        $retakeCheck = $this->service->canCandidateTakeTest($test, $email, $masv ?: null);

        if (!$retakeCheck['allowed']) {
            return ['success' => false, 'error' => $retakeCheck['message']];
        }

        $guestToken = (string)session('placement_guest_token_' . $test->id, '');
        $inProgress = '' !== $guestToken
            ? $this->repository->findInProgressAttempt((int)$test->id, $guestToken)
            : null;

        if ($inProgress && $this->canResumeInProgressAttempt($inProgress, $email, $masv, $isStudent)) {
            $examAttempt = DB::table('table_center_exam_attempt')->where('id', $inProgress->exam_attempt_id)->first();

            if ($examAttempt && $this->examHandler->isAttemptWithinTimeLimit($examAttempt)) {
                session([
                    'placement_test_' . $test->id => [
                        'attempt_id' => $inProgress->id,
                        'exam_attempt_id' => $inProgress->exam_attempt_id,
                        'guest_access_token' => $inProgress->guest_access_token,
                    ],
                ]);

                return [
                    'success' => true,
                    'attempt_id' => $inProgress->id,
                    'redirect' => route('center.placement_test.take', [
                        'token' => $test->token ?: $token,
                        'attemptId' => $inProgress->id,
                    ]),
                ];
            }
        }

        $pseudoMasv = '' !== $masv ? $masv : 'HV_' . strtoupper(Str::random(8));

        try {
            $examAttemptId = $this->examHandler->startAttempt((int)$test->exam_id, $pseudoMasv);
        } catch (RuntimeException $e) {
            Log::warning('PlacementTestPublicHandler startAttempt fallback triggered', [
                'test_id' => $test->id,
                'exam_id' => $test->exam_id,
                'error' => $e->getMessage(),
            ]);
            $examAttemptId = $this->startResilientRandomAttempt((int)$test->exam_id, $pseudoMasv);

            if (!$examAttemptId) {
                return [
                    'success' => false,
                    'error' => 'Bài thi hiện chưa sẵn sàng hoặc đang thiếu câu hỏi. Vui lòng liên hệ quản trị viên để kiểm tra lại cấu hình đề thi.',
                ];
            }
        } catch (Throwable $e) {
            Log::error('PlacementTestPublicHandler startAttempt failed', [
                'test_id' => $test->id,
                'exam_id' => $test->exam_id,
                'exception' => $e::class,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => 'Không thể bắt đầu bài kiểm tra lúc này. Vui lòng thử lại sau.',
            ];
        }

        $newGuestToken = Str::random(40);

        $attemptData = [
            'test_id' => $test->id,
            'exam_id' => $test->exam_id,
            'exam_attempt_id' => $examAttemptId,
            'masv' => $pseudoMasv,
            'ho_ten' => $hoTen,
            'email' => $email,
            'phone' => '' !== $phone ? $phone : null,
            'status' => 'in_progress',
            'guest_access_token' => $newGuestToken,
            'started_at' => Carbon::now(),
        ];

        try {
            if (Schema::hasTable('table_center_kiemtra_dauvao_attempt')
                && Schema::hasColumn('table_center_kiemtra_dauvao_attempt', 'is_student')) {
                $attemptData['is_student'] = $isStudent ? 1 : 0;
            }
        } catch (Throwable) {
            // Ignore schema exception
        }

        $attemptId = $this->repository->createAttempt($attemptData);

        session([
            'placement_guest_token_' . $test->id => $newGuestToken,
            'placement_test_' . $test->id => [
                'attempt_id' => $attemptId,
                'exam_attempt_id' => $examAttemptId,
                'guest_access_token' => $newGuestToken,
            ],
        ]);

        return [
            'success' => true,
            'attempt_id' => $attemptId,
            'redirect' => route('center.placement_test.take', [
                'token' => $test->token ?: $token,
                'attemptId' => $attemptId,
            ]),
        ];
    }

    /**
     * Get display data for the placement test examination screen.
     *
     * @param string $token
     * @param int $attemptId
     * @param Request $request
     *
     * @return array
     */
    public function getTakeData(string $token, int $attemptId, Request $request): array
    {
        $test = $this->repository->findByToken($token);

        if (!$test) {
            abort(404, 'Không tìm thấy bài kiểm tra.');
        }

        $attempt = $this->repository->findAttemptById($attemptId);

        if (!$attempt || (int)$attempt->test_id !== (int)$test->id) {
            abort(404, 'Không tìm thấy lượt làm bài.');
        }

        $this->ensureAttemptAccess($test, $attempt);

        if ('in_progress' !== $attempt->status) {
            return [
                'is_finished' => true,
                'redirect' => route('center.placement_test.result', [
                    'token' => $test->token ?: $token,
                    'attemptId' => $attemptId,
                ]),
            ];
        }

        $exam = $this->examHandler->getById((int)$attempt->exam_id);

        if (!$exam) {
            abort(404, 'Không tìm thấy đề thi nguồn.');
        }

        $examAttempt = $this->findExamAttempt((int)$attempt->exam_attempt_id);

        if ($examAttempt && !$this->examHandler->isAttemptWithinTimeLimit($examAttempt)) {
            $answers = $this->examHandler->extractAttemptAnswers($examAttempt);
            $this->submitAttempt($token, $attemptId, new Request(['answers' => $answers]));

            return [
                'is_finished' => true,
                'redirect' => route('center.placement_test.result', [
                    'token' => $test->token ?: $token,
                    'attemptId' => $attemptId,
                ]),
            ];
        }

        $questions = $this->examHandler->getQuestionsForAttempt((int)$attempt->exam_id, (int)$attempt->exam_attempt_id);
        $publicExamHandler = $this->resolvePublicExamHandler();
        $fallbackDuration = (int)($test->duration_minutes ?: ($exam->duration_minutes ?: 60));
        $sortSections = method_exists($this->examHandler, 'getSections')
            ? $this->examHandler->getSections((int)$exam->id)
            : collect();
        $mondais = method_exists($this->examHandler, 'getExamMondais')
            ? $this->examHandler->getExamMondais((int)$exam->id)
            : collect();

        $questionsCollection = $questions instanceof Collection ? $questions : collect($questions);
        $sectionRuntime = $publicExamHandler->buildAttemptSectionRuntime(
            $exam,
            $questionsCollection,
            [],
            $fallbackDuration
        );

        $startedAtString = (string)($examAttempt->started_at ?? $attempt->started_at ?? Carbon::now()->toDateTimeString());
        $sectionState = $this->examHandler->syncAttemptSectionState(
            (int)$attempt->exam_attempt_id,
            $sectionRuntime,
            $startedAtString
        );

        $selectedQuestionIds = $publicExamHandler->resolveAttemptScopedQuestionIds(
            $examAttempt ?? $attempt,
            $questionsCollection,
            null,
            $sectionState
        );
        $scopedQuestions = $publicExamHandler->filterQuestionsByIds($questionsCollection, $selectedQuestionIds);
        $savedAnswers = $examAttempt ? $this->examHandler->extractAttemptAnswers($examAttempt) : [];
        $flaggedQuestionIds = $examAttempt ? $this->examHandler->extractAttemptFlaggedQuestionIds($examAttempt) : [];

        if ($publicExamHandler->shouldFinalizeTake($exam, $examAttempt ?? $attempt, $sectionState)) {
            $this->submitAttempt($token, $attemptId, new Request(['answers' => $savedAnswers]));

            return [
                'is_finished' => true,
                'redirect' => route('center.placement_test.result', [
                    'token' => $test->token ?: $token,
                    'attemptId' => $attemptId,
                ]),
            ];
        }

        $runtimeExam = $publicExamHandler->buildRuntimeExam($exam, $sectionRuntime);
        $runtimeExam->title = $test->title ?: ($exam->title ?? 'Kiểm tra đầu vào');

        if (!empty($test->duration_minutes)) {
            $runtimeExam->duration_minutes = (int)$test->duration_minutes;
        }
        $runtimeExam->ten_lop = 'Kiểm tra đầu vào';

        $currentSection = $this->examHandler->resolveCurrentAttemptSection($sectionState);
        $currentSectionRemainingSeconds = $publicExamHandler->calculateCurrentSectionRemainingSeconds($sectionState);

        return [
            'is_finished' => false,
            'test' => $test,
            'exam' => $runtimeExam,
            'questions' => $scopedQuestions,
            'attemptId' => $attemptId,
            'attempt' => $examAttempt ?? $attempt,
            'savedAnswers' => $savedAnswers,
            'flaggedQuestionIds' => $flaggedQuestionIds,
            'hvBase' => config('app.is_center') ? '/hoc-vien' : '/sv/center',
            'submitUrl' => route('center.placement_test.submit', [
                'token' => $test->token ?: $token,
                'attemptId' => $attemptId,
            ]),
            'draftSaveUrl' => route('center.placement_test.draft', [
                'token' => $test->token ?: $token,
                'attemptId' => $attemptId,
            ]),
            'previewBackUrl' => route('center.placement_test.show', [
                'token' => $test->token ?: $token,
            ]),
            'guestAccessToken' => (string)($attempt->guest_access_token ?? ''),
            'sortSections' => $sortSections,
            'mondais' => $mondais,
            'sectionRuntime' => $sectionRuntime,
            'sectionState' => $sectionState,
            'currentSection' => $currentSection,
            'currentSectionRemainingSeconds' => $currentSectionRemainingSeconds,
            'layout' => 'center.frontend_master',
            'placementAttempt' => $attempt,
        ];
    }

    /**
     * Save attempt answers draft.
     *
     * @param string $token
     * @param int $attemptId
     * @param Request $request
     *
     * @return array
     */
    public function saveDraft(string $token, int $attemptId, Request $request): array
    {
        $test = $this->repository->findByToken($token);
        $attempt = $this->repository->findAttemptById($attemptId);

        if (!$test || !$attempt || (int)$attempt->test_id !== (int)$test->id) {
            return [
                'success' => false,
                'status_code' => 404,
                'message' => 'Lượt thi không tồn tại.',
            ];
        }

        $this->ensureAttemptAccess($test, $attempt);

        if ('in_progress' !== $attempt->status) {
            return [
                'success' => false,
                'status_code' => 409,
                'code' => 'attempt_completed',
                'message' => 'Bài thi đã được nộp. Vui lòng xem kết quả.',
                'redirect_url' => route('center.placement_test.result', [
                    'token' => $test->token ?: $token,
                    'attemptId' => $attemptId,
                ]),
            ];
        }

        $exam = $this->examHandler->getById((int)$attempt->exam_id);
        $examAttempt = $this->findExamAttempt((int)$attempt->exam_attempt_id);

        if ($examAttempt && !$this->examHandler->isAttemptWithinTimeLimit($examAttempt)) {
            $answers = $this->examHandler->extractAttemptAnswers($examAttempt);
            $this->submitAttempt($token, $attemptId, new Request(['answers' => $answers]));

            return [
                'success' => false,
                'status_code' => 409,
                'code' => 'attempt_completed',
                'message' => 'Đã hết thời gian. Bài thi đã được nộp với các câu trả lời đã lưu.',
                'redirect_url' => route('center.placement_test.result', [
                    'token' => $test->token ?: $token,
                    'attemptId' => $attemptId,
                ]),
            ];
        }

        $answers = $this->examHandler->prepareSubmittedAnswers($request, (int)$attempt->exam_attempt_id);
        $questions = $this->examHandler->getQuestionsForAttempt((int)$attempt->exam_id, (int)$attempt->exam_attempt_id);
        $questionsCollection = $questions instanceof Collection ? $questions : collect($questions);
        $publicExamHandler = $this->resolvePublicExamHandler();
        $fallbackDuration = (int)($test->duration_minutes ?: ($exam->duration_minutes ?: 60));
        $sectionRuntime = $publicExamHandler->buildAttemptSectionRuntime(
            $exam,
            $questionsCollection,
            [],
            $fallbackDuration
        );

        $sectionAction = trim((string)$request->input('section_action', 'save'));
        $expectedSectionCode = $request->filled('current_section_code')
            ? trim((string)$request->input('current_section_code'))
            : null;
        $targetSectionCode = $request->filled('target_section_code')
            ? trim((string)$request->input('target_section_code'))
            : null;

        $startedAt = (string)($examAttempt->started_at ?? $attempt->started_at ?? Carbon::now()->toDateTimeString());

        if ('advance' === $sectionAction) {
            $sectionState = $this->examHandler->advanceAttemptSectionState(
                (int)$attempt->exam_attempt_id,
                $sectionRuntime,
                $expectedSectionCode,
                $startedAt
            );
        } elseif ('jump' === $sectionAction && null !== $targetSectionCode) {
            $sectionState = $this->examHandler->jumpAttemptSectionState(
                (int)$attempt->exam_attempt_id,
                $sectionRuntime,
                $targetSectionCode,
                $expectedSectionCode,
                $startedAt
            );
        } elseif ('pause_current_section' === $sectionAction) {
            $pauseSeconds = max(0, (int)$request->input('pause_seconds', 0));

            if (empty($sectionRuntime)) {
                $this->examHandler->pauseAttemptTimer((int)$attempt->exam_attempt_id, $pauseSeconds);
                $sectionState = [];
            } else {
                $sectionState = $this->examHandler->pauseAttemptCurrentSectionTimer(
                    (int)$attempt->exam_attempt_id,
                    $sectionRuntime,
                    $expectedSectionCode,
                    $pauseSeconds,
                    $startedAt
                );
            }
        } else {
            $sectionState = $this->examHandler->syncAttemptSectionState(
                (int)$attempt->exam_attempt_id,
                $sectionRuntime,
                $startedAt,
                false
            );
        }

        $savedAttempt = $this->examHandler->saveDraftAttempt(
            (int)$attempt->exam_attempt_id,
            $answers,
            !empty($sectionState) ? $sectionState : null
        );

        $jsonAnswers = json_encode($answers, JSON_UNESCAPED_UNICODE);
        $this->repository->updateAttempt($attemptId, [
            'answers_json' => $jsonAnswers,
        ]);

        $savedAttemptObj = $savedAttempt ?? $this->findExamAttempt((int)$attempt->exam_attempt_id);

        return [
            'success' => true,
            'message' => 'Đã lưu nháp',
            'data' => [
                'attempt_id' => $attemptId,
                'saved_at' => Carbon::now()->toDateTimeString(),
                'answers' => $savedAttemptObj ? $this->examHandler->extractAttemptAnswers($savedAttemptObj) : $answers,
                'flagged_question_ids' => $savedAttemptObj ? $this->examHandler->extractAttemptFlaggedQuestionIds($savedAttemptObj) : [],
                'section_state' => $sectionState,
                'current_section' => $this->examHandler->resolveCurrentAttemptSection($sectionState),
                'current_section_remaining_seconds' => $publicExamHandler->calculateCurrentSectionRemainingSeconds($sectionState),
                'exam_finished' => (bool)($sectionState['is_finished'] ?? false),
            ],
        ];
    }

    /**
     * Submit placement test attempt.
     *
     * @param string $token
     * @param int $attemptId
     * @param Request $request
     *
     * @return array
     */
    public function submitAttempt(string $token, int $attemptId, Request $request): array
    {
        $test = $this->repository->findByToken($token);
        $attempt = $this->repository->findAttemptById($attemptId);

        if (!$test || !$attempt || (int)$attempt->test_id !== (int)$test->id) {
            abort(404, 'Lượt làm bài không hợp lệ.');
        }

        $this->ensureAttemptAccess($test, $attempt);

        $resultRedirect = route('center.placement_test.result', [
            'token' => $test->token ?: $token,
            'attemptId' => $attemptId,
        ]);

        if ('in_progress' !== $attempt->status) {
            return [
                'success' => true,
                'redirect' => $resultRedirect,
            ];
        }

        try {
            return Cache::lock('placement-test-submit:' . $attemptId, 15)->block(10, function () use ($test, $attemptId, $request, $resultRedirect): array {
                $lockedAttempt = $this->repository->findAttemptById($attemptId);

                if (!$lockedAttempt || 'in_progress' !== $lockedAttempt->status) {
                    return [
                        'success' => true,
                        'redirect' => $resultRedirect,
                    ];
                }

                $answers = $this->examHandler->prepareSubmittedAnswers($request, (int)$lockedAttempt->exam_attempt_id);
                $exam = $this->examHandler->getById((int)$lockedAttempt->exam_id);

                $selectedQuestionIds = [];

                try {
                    $examAttempt = $this->findExamAttempt((int)$lockedAttempt->exam_attempt_id);

                    if ($examAttempt && !empty($examAttempt->section_state_json)) {
                        $sectionState = json_decode((string)$examAttempt->section_state_json, true) ?: [];
                        $publicExamHandler = $this->resolvePublicExamHandler();
                        $questions = $this->examHandler->getQuestionsForAttempt((int)$lockedAttempt->exam_id, (int)$lockedAttempt->exam_attempt_id);
                        $questionsCollection = $questions instanceof Collection ? $questions : collect($questions);
                        $selectedQuestionIds = $publicExamHandler->resolveAttemptScopedQuestionIds(
                            $examAttempt,
                            $questionsCollection,
                            null,
                            $sectionState
                        );
                    }
                } catch (Throwable) {
                    $selectedQuestionIds = [];
                }

                if (!empty($selectedQuestionIds) && method_exists($this->examHandler, 'submitAttemptByQuestionIds')) {
                    $evaluation = $this->examHandler->submitAttemptByQuestionIds((int)$lockedAttempt->exam_attempt_id, $answers, $selectedQuestionIds);
                } else {
                    $evaluation = $this->examHandler->submitAttempt((int)$lockedAttempt->exam_attempt_id, $answers);
                }

                $configuredExamScore = (float)($exam->total_score ?? 0);
                $maxScore = $configuredExamScore > 0
                    ? $configuredExamScore
                    : (float)($evaluation->total_points ?? ($evaluation->max_score ?? 10));

                if (isset($evaluation->earned_points)) {
                    $score = (float)$evaluation->earned_points;
                } elseif (isset($evaluation->objective_earned_points)) {
                    $score = (float)$evaluation->objective_earned_points + (float)($evaluation->essay_earned_points ?? 0);
                } elseif (isset($evaluation->score_percent) && $maxScore > 0) {
                    $score = round(((float)$evaluation->score_percent / 100) * $maxScore, 2);
                } elseif (isset($evaluation->score) && $maxScore > 0 && (float)$evaluation->score > $maxScore) {
                    $score = round(((float)$evaluation->score / 100) * $maxScore, 2);
                } else {
                    $score = (float)($evaluation->score ?? 0);
                }

                if ($score > $maxScore && $maxScore > 0) {
                    $score = round(($score / 100) * $maxScore, 2);
                }

                $passScore = (float)((!empty($test->pass_score) && $test->pass_score > 0) ? $test->pass_score : ($exam->pass_score ?? 50));
                $correctCount = (int)($evaluation->correct_count ?? 0);
                $totalQuestions = (int)($evaluation->total_questions ?? 0);

                $outcome = $this->service->evaluateOutcome(
                    $score,
                    $maxScore,
                    $passScore,
                    $correctCount,
                    $totalQuestions
                );

                $this->repository->updateAttempt($attemptId, [
                    'score' => $score,
                    'max_score' => $maxScore,
                    'correct_count' => $correctCount,
                    'total_questions' => $totalQuestions,
                    'is_passed' => $outcome['is_passed'] ? 1 : 0,
                    'status' => 'completed',
                    'submitted_at' => Carbon::now(),
                    'finished_at' => Carbon::now(),
                    'answers_json' => json_encode($answers, JSON_UNESCAPED_UNICODE),
                ]);

                return [
                    'success' => true,
                    'redirect' => $resultRedirect,
                ];
            });
        } catch (LockTimeoutException) {
            $refreshed = $this->repository->findAttemptById($attemptId);

            if ($refreshed && 'in_progress' !== $refreshed->status) {
                return [
                    'success' => true,
                    'redirect' => $resultRedirect,
                ];
            }

            return [
                'success' => false,
                'error' => 'Bài làm đang được nộp, vui lòng đợi trong giây lát.',
            ];
        }
    }

    /**
     * Get display data for the placement test result page.
     *
     * @param string $token
     * @param int $attemptId
     * @param Request $request
     *
     * @return array
     */
    public function getResultData(string $token, int $attemptId, Request $request): array
    {
        $test = $this->repository->findByToken($token);

        if (!$test) {
            abort(404, 'Không tìm thấy bài kiểm tra.');
        }

        $attempt = $this->repository->findAttemptById($attemptId);

        if (!$attempt || (int)$attempt->test_id !== (int)$test->id) {
            abort(404, 'Không tìm thấy kết quả làm bài.');
        }

        $this->ensureAttemptAccess($test, $attempt);

        $exam = $this->examHandler->getById((int)$attempt->exam_id);
        $examAttempt = $this->findExamAttempt((int)$attempt->exam_attempt_id);

        $questions = $this->examHandler->getQuestionsForAttempt((int)$attempt->exam_id, (int)$attempt->exam_attempt_id);
        $submittedAnswers = $examAttempt ? $this->examHandler->extractAttemptAnswers($examAttempt) : [];

        $canShowExplanation = $exam ? $this->examHandler->canShowExplanationsAfterSubmit($exam) : true;
        $canShowImmediateResult = $exam ? $this->examHandler->canShowImmediateResult($exam, $examAttempt) : true;
        $passScore = (float)((!empty($test->pass_score) && $test->pass_score > 0) ? $test->pass_score : ($exam->pass_score ?? 50));

        $accuracy = $attempt->total_questions > 0
            ? round(($attempt->correct_count / $attempt->total_questions) * 100, 1)
            : 0;

        $isStudent = false;

        if (isset($attempt->is_student)) {
            $isStudent = 1 === (int)$attempt->is_student;
        }

        if (!$isStudent && !empty($attempt->email)) {
            try {
                if (Schema::hasTable('table_sinhvien')) {
                    $isStudent = DB::table('table_sinhvien')->where('email', $attempt->email)->exists();
                }
            } catch (Throwable) {
                $isStudent = false;
            }
        }

        if (!$isStudent && !empty($attempt->masv) && !str_starts_with((string)$attempt->masv, 'HV_')) {
            try {
                if (Schema::hasTable('table_sinhvien')) {
                    $isStudent = DB::table('table_sinhvien')->where('masv', $attempt->masv)->exists();
                }
            } catch (Throwable) {
                $isStudent = false;
            }
        }

        $attempt->is_student = $isStudent;
        $attempt->candidate_type_label = $isStudent ? 'Học viên' : 'Khách';
        $configuredExamScore = (float)($exam->total_score ?? 0);
        $totalPoints = $configuredExamScore > 0
            ? $configuredExamScore
            : max(1.0, (float)($attempt->max_score ?? 10));
        $storedScore = (float)($attempt->score ?? 0);

        if ($storedScore > $totalPoints && $totalPoints > 0) {
            $earnedPoints = round(($storedScore / 100) * $totalPoints, 2);
            $scorePercent = $storedScore;
        } else {
            $earnedPoints = $storedScore;
            $scorePercent = round(($storedScore / $totalPoints) * 100, 1);
        }
        $passPercent = $passScore > $totalPoints
            ? $passScore
            : round(($passScore / $totalPoints) * 100, 1);
        $totalQuestions = (int)($attempt->total_questions ?? 0);
        $correctCount = (int)($attempt->correct_count ?? 0);
        $accuracy = $totalQuestions > 0
            ? round(($correctCount / $totalQuestions) * 100, 1)
            : 0;

        return [
            'test' => $test,
            'exam' => $exam,
            'attempt' => $attempt,
            'result' => (object)[
                'score_percent' => $scorePercent,
                'earned_points' => $earnedPoints,
                'total_points' => $totalPoints,
                'pass_points' => round(($passPercent / 100) * $totalPoints, 2),
                'correct' => $correctCount,
                'total' => $totalQuestions,
                'accuracy' => $accuracy,
                'is_passed' => (bool)($attempt->is_passed ?? false),
                'is_pending_manual_grading' => false,
            ],
            'examAttempt' => $examAttempt,
            'questions' => $questions,
            'submittedAnswers' => $submittedAnswers,
            'canShowExplanation' => $canShowExplanation,
            'canShowImmediateResult' => $canShowImmediateResult,
            'passScore' => $passScore,
            'accuracy' => $accuracy,
            'durationDisplay' => $this->formatAttemptDuration($attempt->started_at, $attempt->submitted_at),
            'title' => 'Kết quả kiểm tra đầu vào — ' . $test->title,
            'backUrl' => route('center.placement_test.show', ['token' => $test->token ?: $token]),
            'layout' => 'center.frontend_master',
        ];
    }

    /**
     * Count questions that candidates need to answer.
     *
     * @param int $examId
     *
     * @return int
     */
    private function getAnswerableQuestionCount(int $examId): int
    {
        $structuralTypes = ['GROUP_HEADER', 'AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM'];

        try {
            return $this->examHandler->getQuestionsForAttempt($examId)
                ->reject(static fn ($question): bool => in_array(
                    strtoupper(trim((string)($question->type ?? ''))),
                    $structuralTypes,
                    true
                ))
                ->count();
        } catch (Throwable) {
            return 0;
        }
    }

    /**
     * Verify that an in-progress session attempt belongs to the same candidate before resuming.
     *
     * @param object $inProgress
     * @param string $email
     * @param string $masv
     * @param bool $isStudent
     *
     * @return bool
     */
    private function canResumeInProgressAttempt(object $inProgress, string $email, string $masv, bool $isStudent): bool
    {
        $attemptEmail = strtolower(trim((string)($inProgress->email ?? '')));
        $attemptMasv = trim((string)($inProgress->masv ?? ''));
        $normalizedEmail = strtolower(trim($email));

        if ($isStudent) {
            return '' !== $masv
                && '' !== $attemptMasv
                && 0 === strcasecmp($attemptMasv, $masv)
                && ('' === $normalizedEmail || '' === $attemptEmail || hash_equals($attemptEmail, $normalizedEmail));
        }

        if ('' === $normalizedEmail || '' === $attemptEmail || !hash_equals($attemptEmail, $normalizedEmail)) {
            return false;
        }

        return '' === $attemptMasv || str_starts_with($attemptMasv, 'HV_');
    }

    /**
     * Ensure the current browser owns the placement test attempt.
     *
     * @param object $test
     * @param object $attempt
     *
     * @return void
     */
    private function ensureAttemptAccess(object $test, object $attempt): void
    {
        $sessionAttempt = session('placement_test_' . $test->id);

        if (!is_array($sessionAttempt) || (int)($sessionAttempt['attempt_id'] ?? 0) !== (int)$attempt->id) {
            abort(403, 'Bạn không có quyền truy cập lượt làm bài này.');
        }

        $sessionToken = (string)($sessionAttempt['guest_access_token'] ?? '');
        $attemptToken = (string)($attempt->guest_access_token ?? '');

        if ('' === $sessionToken || '' === $attemptToken || !hash_equals($attemptToken, $sessionToken)) {
            abort(403, 'Bạn không có quyền truy cập lượt làm bài này.');
        }
    }

    /**
     * Format elapsed time of an attempt.
     *
     * @param string|null $start
     * @param string|null $end
     *
     * @return string
     */
    private function formatAttemptDuration(?string $start, ?string $end): string
    {
        if (empty($start) || empty($end)) {
            return '—';
        }

        $diffSeconds = abs(Carbon::parse($end)->diffInSeconds(Carbon::parse($start)));
        $minutes = (int)floor($diffSeconds / 60);
        $seconds = $diffSeconds % 60;

        return sprintf('%02d phút %02d giây', $minutes, $seconds);
    }

    /**
     * Safely resolve exam attempt record if available.
     *
     * @param int|null $examAttemptId
     *
     * @return object|null
     */
    private function findExamAttempt(?int $examAttemptId): ?object
    {
        if (empty($examAttemptId)) {
            return null;
        }

        try {
            return DB::table('table_center_exam_attempt')->where('id', $examAttemptId)->first();
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Resolve PublicExamHandler instance.
     *
     * @return PublicExamHandler
     */
    private function resolvePublicExamHandler(): PublicExamHandler
    {
        return $this->publicExamHandler ?? app(PublicExamHandler::class);
    }

    /**
     * Start a resilient attempt for random exams that have question shortages in bank.
     *
     * @param int $examId
     * @param string $masv
     *
     * @return int|null
     */
    private function startResilientRandomAttempt(int $examId, string $masv): ?int
    {
        $exam = $this->examHandler->getById($examId);

        if (!$exam || ('random_per_student' !== ($exam->question_generation_mode ?? 'fixed'))) {
            return null;
        }

        $existing = DB::table('table_center_exam_attempt')
            ->where('exam_id', $examId)
            ->where('masv', $masv)
            ->where('status', 'in_progress')
            ->first();

        if ($existing) {
            $hasQuestions = DB::table('table_center_exam_attempt_question')
                ->where('attempt_id', $existing->id)
                ->exists();

            if ($hasQuestions) {
                return (int)$existing->id;
            }
        }

        $sections = DB::table('table_center_exam_section')
            ->where('exam_id', $examId)
            ->orderBy('sort_order')
            ->get();

        if ($sections->isEmpty()) {
            return null;
        }

        $usedBankQuestionIds = [];
        $rows = [];
        $globalOrder = 0;

        foreach ($sections as $section) {
            $rules = json_decode($section->selection_rules_json ?? '{}', true) ?: [];
            $needed = (int)($section->question_count ?? 0);

            if ($needed <= 0) {
                continue;
            }

            $picked = $this->pickResilientQuestionsForSection($section, $rules, $needed, $usedBankQuestionIds);

            if ($picked->isEmpty()) {
                continue;
            }

            $count = $picked->count();
            $sectionScore = (float)($section->section_score ?? 0);
            $pointsEach = $count > 0 ? round($sectionScore / $count, 4) : 0;

            $childAnswersByParent = $this->loadChildAnswersForQuestions($picked);

            foreach ($picked as $q) {
                $answers = $this->buildAnswersForBankQuestion($q, $childAnswersByParent);
                $snapshotQuestion = (object)[
                    'id' => (int)$q->id,
                    'bank_question_id' => (int)$q->id,
                    'original_question_id' => (int)$q->id,
                    'noi_dung' => $q->noi_dung ?? '',
                    'content' => $q->noi_dung ?? '',
                    'loai' => $q->loai ?? 'CHON_MOT',
                    'type' => $this->mapBankTypeToExamType((string)($q->loai ?? 'CHON_MOT')),
                    'giai_thich' => $q->giai_thich ?? null,
                    'explanation' => $q->giai_thich ?? null,
                    'points' => $pointsEach,
                    'section_code' => $section->section_code,
                    'sort_order' => ++$globalOrder,
                    'answers' => $answers,
                    'mondai_id' => !empty($q->mondai_id) ? (int)$q->mondai_id : null,
                    'mondai_name' => $q->mondai_name ?? null,
                    'mondai_instructions' => $q->mondai_instructions ?? null,
                ];

                $rows[] = [
                    'bank_question_id' => $q->id,
                    'section_code' => $section->section_code,
                    'sort_order' => $snapshotQuestion->sort_order,
                    'points' => $pointsEach,
                    'question_snapshot_json' => json_encode($snapshotQuestion, JSON_UNESCAPED_UNICODE),
                    'answers_snapshot_json' => json_encode($answers, JSON_UNESCAPED_UNICODE),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ];

                $usedBankQuestionIds[] = (int)$q->id;
            }
        }

        if (empty($rows)) {
            return null;
        }

        $insertData = [
            'exam_id' => $examId,
            'masv' => $masv,
            'participant_type' => 'student',
            'site_code' => 'center',
            'answers' => json_encode([]),
            'score' => 0,
            'correct_count' => 0,
            'total_questions' => count($rows),
            'status' => 'in_progress',
            'started_at' => Carbon::now(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];

        $attemptId = (int)DB::table('table_center_exam_attempt')->insertGetId($insertData);

        foreach (array_chunk($rows, 50) as $chunk) {
            $chunkWithAttempt = array_map(static function ($row) use ($attemptId) {
                $row['attempt_id'] = $attemptId;

                return $row;
            }, $chunk);
            DB::table('table_center_exam_attempt_question')->insert($chunkWithAttempt);
        }

        return $attemptId;
    }

    /**
     * Pick questions for section, relaxing difficulty and strict quotas if bank has shortages.
     *
     * @param object $section
     * @param array $rules
     * @param int $needed
     * @param array $usedBankQuestionIds
     *
     * @return Collection
     */
    private function pickResilientQuestionsForSection(
        object $section,
        array $rules,
        int $needed,
        array $usedBankQuestionIds
    ): Collection {
        $sources = collect($rules['sources'] ?? [])
            ->filter(static fn ($source) => is_array($source))
            ->values();

        $categoryIds = collect($rules['source_category_ids'] ?? [])
            ->map(static fn ($id) => (int)$id)
            ->filter(static fn ($id) => $id > 0)
            ->merge(
                $sources
                    ->filter(static fn ($s) => ($s['type'] ?? 'category') === 'category')
                    ->map(static fn ($s) => (int)($s['category_id'] ?? 0))
                    ->filter(static fn ($id) => $id > 0)
            )
            ->unique()
            ->values()
            ->all();

        $groupIds = collect($rules['source_group_ids'] ?? [])
            ->map(static fn ($id) => (int)$id)
            ->filter(static fn ($id) => $id > 0)
            ->merge(
                $sources
                    ->filter(static fn ($s) => ($s['type'] ?? 'category') === 'group')
                    ->map(static fn ($s) => (int)($s['group_id'] ?? 0))
                    ->filter(static fn ($id) => $id > 0)
            )
            ->unique()
            ->values()
            ->all();

        $subjectId = $rules['source_subject_id'] ?? null;
        $allowedTypes = $rules['allowed_types'] ?? [];

        if (empty($allowedTypes)) {
            $allowedTypes = json_decode((string)($section->question_types_json ?? '[]'), true) ?: [];
        }

        $usedLookup = array_fill_keys(array_map('intval', $usedBankQuestionIds), true);
        $pool = collect();

        if ($sources->isNotEmpty()) {
            foreach ($sources as $source) {
                $srcCat = (int)($source['category_id'] ?? 0);
                $reqTotal = max(1, $this->resolveSourceRequestedTotal($source));

                $srcQuery = DB::table('table_center_question_bank')->whereNull('parent_id');

                if ($srcCat > 0) {
                    $srcQuery->where('category_id', $srcCat);
                } elseif (!empty($categoryIds)) {
                    $srcQuery->whereIn('category_id', $categoryIds);
                }

                if (!empty($allowedTypes)) {
                    $srcQuery->whereIn('loai', $allowedTypes);
                }

                if ($subjectId) {
                    $srcQuery->where('monhoc_id', (int)$subjectId);
                }

                $got = $srcQuery->whereNotIn('id', array_keys($usedLookup))
                    ->inRandomOrder()
                    ->limit($reqTotal)
                    ->get();

                if ($got->count() < $reqTotal && !empty($allowedTypes)) {
                    $alreadyGotIds = $got->pluck('id')->map(static fn ($id) => (int)$id)->all();
                    $moreQuery = DB::table('table_center_question_bank')->whereNull('parent_id');

                    if ($srcCat > 0) {
                        $moreQuery->where('category_id', $srcCat);
                    } elseif (!empty($categoryIds)) {
                        $moreQuery->whereIn('category_id', $categoryIds);
                    }

                    if ($subjectId) {
                        $moreQuery->where('monhoc_id', (int)$subjectId);
                    }
                    $more = $moreQuery->whereNotIn('id', array_merge(array_keys($usedLookup), $alreadyGotIds))
                        ->inRandomOrder()
                        ->limit($reqTotal - $got->count())
                        ->get();
                    $got = $got->merge($more);
                }

                foreach ($got as $q) {
                    $q->mondai_id = $source['mondai_id'] ?? null;
                    $q->mondai_name = $source['mondai_name'] ?? null;
                    $q->mondai_instructions = $source['mondai_instructions'] ?? null;
                    $pool->push($q);
                    $usedLookup[(int)$q->id] = true;
                }
            }
        }

        if ($pool->count() < $needed && (!empty($categoryIds) || !empty($groupIds) || $subjectId)) {
            $remain = $needed - $pool->count();
            $query = DB::table('table_center_question_bank')->whereNull('parent_id');

            if (!empty($categoryIds)) {
                $query->whereIn('category_id', $categoryIds);
            }

            if (!empty($allowedTypes)) {
                $query->whereIn('loai', $allowedTypes);
            }

            if ($subjectId) {
                $query->where('monhoc_id', (int)$subjectId);
            }

            $more = $query->whereNotIn('id', array_keys($usedLookup))
                ->inRandomOrder()
                ->limit($remain)
                ->get();

            if ($more->count() < $remain && !empty($allowedTypes)) {
                $gotIds = $more->pluck('id')->map(static fn ($id) => (int)$id)->all();
                $relaxQuery = DB::table('table_center_question_bank')->whereNull('parent_id');

                if (!empty($categoryIds)) {
                    $relaxQuery->whereIn('category_id', $categoryIds);
                }

                if ($subjectId) {
                    $relaxQuery->where('monhoc_id', (int)$subjectId);
                }
                $relaxMore = $relaxQuery->whereNotIn('id', array_merge(array_keys($usedLookup), $gotIds))
                    ->inRandomOrder()
                    ->limit($remain - $more->count())
                    ->get();
                $more = $more->merge($relaxMore);
            }

            foreach ($more as $q) {
                $pool->push($q);
                $usedLookup[(int)$q->id] = true;
            }
        }

        if ($pool->isEmpty()) {
            $fallbackQuery = DB::table('table_center_question_bank')->whereNull('parent_id');

            if ($subjectId) {
                $fallbackQuery->where('monhoc_id', (int)$subjectId);
            }
            $fallbackQuestions = $fallbackQuery->whereNotIn('id', array_keys($usedLookup))
                ->inRandomOrder()
                ->limit($needed)
                ->get();
            $pool = $pool->merge($fallbackQuestions);
        }

        return $pool->take($needed)->values();
    }

    /**
     * Resolve the requested question count for one source.
     *
     * @param array $source
     *
     * @return int
     */
    private function resolveSourceRequestedTotal(array $source): int
    {
        return max(0, (int)($source['quantity'] ?? ($source['so_cau'] ?? ($source['question_count'] ?? 0))));
    }

    /**
     * Map bank type to exam question type.
     *
     * @param string $bankType
     *
     * @return string
     */
    private function mapBankTypeToExamType(string $bankType): string
    {
        return match (strtoupper(trim($bankType))) {
            'CHON_MOT' => 'single',
            'DUNG_SAI' => 'true_false',
            'CHON_NHIEU' => 'multiple',
            'NOI' => 'matching',
            'TL_NGAN', 'DICH_CAU', 'VIET_LAI_CAU' => 'short_answer',
            'TL_DAI', 'DICH_DOAN' => 'long_answer',
            default => strtoupper(trim($bankType)),
        };
    }

    /**
     * Load child answers for bank questions.
     *
     * @param Collection $questions
     *
     * @return Collection
     */
    private function loadChildAnswersForQuestions(Collection $questions): Collection
    {
        $parentIds = $questions
            ->map(static fn ($q) => (int)($q->id ?? 0))
            ->filter(static fn (int $id) => $id > 0)
            ->unique()
            ->values()
            ->all();

        if (empty($parentIds)) {
            return collect();
        }

        return DB::table('table_center_question_bank')
            ->whereIn('parent_id', $parentIds)
            ->orderBy('id')
            ->get()
            ->groupBy(static fn ($answer) => (int)$answer->parent_id);
    }

    /**
     * Build answers collection for one bank question.
     *
     * @param object $question
     * @param Collection $childAnswersByParent
     *
     * @return Collection
     */
    private function buildAnswersForBankQuestion(object $question, Collection $childAnswersByParent): Collection
    {
        $childAnswers = $childAnswersByParent->get((int)($question->id ?? 0), collect());

        if ($childAnswers->isNotEmpty()) {
            return $childAnswers->map(static function ($answer) {
                $normalized = clone $answer;
                $normalized->content = $answer->content ?? $answer->noi_dung ?? '';

                return $normalized;
            })->values();
        }

        if (!empty($question->options_json)) {
            $options = json_decode((string)$question->options_json, true) ?: [];

            if (!empty($options)) {
                return collect($options)->map(static function ($opt, $idx) use ($question) {
                    return (object)[
                        'id' => ($question->id * 10) + $idx + 1,
                        'content' => $opt['text'] ?? ($opt['content'] ?? ''),
                        'is_correct' => !empty($opt['is_correct']) ? 1 : 0,
                    ];
                })->values();
            }
        }

        $answerKeys = ['a', 'b', 'c', 'd'];
        $correctRaw = strtoupper(trim((string)($question->dap_an_dung ?? '')));
        $correctKeys = preg_split('/[^A-Z]+/', $correctRaw, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return collect($answerKeys)
            ->map(static function ($key, $index) use ($question, $correctKeys) {
                $contentField = 'dap_an_' . $key;
                $content = trim((string)($question->{$contentField} ?? ''));

                if ('' === $content) {
                    return null;
                }

                $letter = strtoupper($key);

                return (object)[
                    'id' => ($question->id * 10) + $index + 1,
                    'content' => $content,
                    'is_correct' => in_array($letter, $correctKeys, true) ? 1 : 0,
                ];
            })
            ->filter()
            ->values();
    }
}
