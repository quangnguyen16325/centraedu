<?php

namespace App\Services\Center;

use App\Constants\BaoCaoConstants;
use App\Constants\CenterExamResultConstants;
use App\Constants\CenterLeadConstants;
use App\Constants\CenterTeacherDashboardConstants;
use App\Repository\Center\ExamResultEmailRepository;
use App\Repository\Center\CenterReferralRepository;
use Illuminate\Validation\ValidationException;
use App\Validators\Request\AdminVanHanhValidator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Throwable;

class AdminExamResultService
{
    public function __construct(
        private readonly ExamResultEmailRepository $repository,
        private readonly ExamResultEmailService $emailService,
        private readonly AdminVanHanhValidator $validator,
        private readonly ExamAttemptDetailService $attemptDetailService,
        private readonly AdminExamPdfExportService $pdfExportService,
        private readonly CenterReferralRepository $referralRepository,
        private readonly ExamAttemptOutcomeService $attemptOutcomeService,
        private readonly ExamResultPresentationService $presentation
    ) {
    }

    /**
     * Build exam result list data.
     *
     * @param Request $request
     * @param string $participantType
     * @param array $scopeFilters
     *
     * @return array
     */
    public function getIndexData(Request $request, string $participantType, array $scopeFilters = []): array
    {
        $rounds = CenterLeadConstants::PARTICIPANT_TYPE_GUEST === $participantType
            ? $this->referralRepository->getReportRounds()
            : [];
        $normalizedFilters = $this->resolveFilters($request, $participantType, $rounds);
        $normalizedFilters['participant_type'] = $participantType;

        $queryFilters = array_merge($normalizedFilters, $scopeFilters);
        $resultStatus = $normalizedFilters[CenterExamResultConstants::FILTER_PARAM_RESULT_STATUS] ?? null;

        if (null !== $resultStatus) {
            $matchingIds = [];

            $candidateFilters = $queryFilters;
            unset($candidateFilters[CenterExamResultConstants::FILTER_PARAM_RESULT_STATUS]);

            foreach ($this->repository->streamAdminResultAttempts($candidateFilters)->chunk(100) as $chunk) {
                foreach ($this->attemptOutcomeService->evaluate(collect($chunk->all())) as $id => $result) {
                    if ($result['status'] === $resultStatus) {
                        $matchingIds[] = $id;
                    }
                }
            }

            $queryFilters['resolved_status_ids'] = $matchingIds;
            unset($queryFilters[CenterExamResultConstants::FILTER_PARAM_RESULT_STATUS]);
        }

        $attempts = $this->repository->getAdminResultAttempts($queryFilters);
        $this->enrichAttemptRows($attempts);
        $hasActiveFilters = $this->hasActiveFilters($normalizedFilters);

        return array_merge(
            [
                'attempts' => $attempts,
                'filters' => $normalizedFilters,
                'classOptions' => CenterLeadConstants::PARTICIPANT_TYPE_STUDENT === $participantType
                    ? $this->repository->getClassFilterOptions($participantType)->map(static fn (object $class): array => [
                        'value' => $class->id,
                        'label' => $class->ten_lop . ($class->ma_lop ? ' (' . $class->ma_lop . ')' : ''),
                        'keywords' => trim($class->ten_lop . ' ' . ($class->ma_lop ?? '')),
                    ])
                    : [],
                'roundOptions' => $this->buildSelectOptions(array_keys($rounds), $rounds),
                'navigationQuery' => $this->navigationQuery($request, $normalizedFilters),
                'filteredTotal' => $attempts->total(),
                'listMeta' => ($hasActiveFilters ? 'Tìm thấy ' : 'Hiển thị ') . number_format($attempts->total()) . ' lượt thi',
                'hasActiveFilters' => $hasActiveFilters,
                'isEmptyFilteredList' => 0 === $attempts->total() && $hasActiveFilters,
                'isEmptyDefaultList' => 0 === $attempts->total() && !$hasActiveFilters,
                'showAdvancedPanel' => !empty($normalizedFilters['round_id'])
                    || !empty($normalizedFilters['exam_kind'])
                    || !empty($normalizedFilters['email_status'])
                    || !empty($normalizedFilters[CenterExamResultConstants::FILTER_PARAM_LEVEL_CODE])
                    || !empty($normalizedFilters[CenterExamResultConstants::FILTER_PARAM_SITE_CODE])
                    || !empty($normalizedFilters[CenterExamResultConstants::FILTER_PARAM_FROM])
                    || !empty($normalizedFilters[CenterExamResultConstants::FILTER_PARAM_TO]),
                'currentSort' => $normalizedFilters[CenterExamResultConstants::FILTER_PARAM_SORT],
                'currentResultStatus' => $normalizedFilters[CenterExamResultConstants::FILTER_PARAM_RESULT_STATUS],
            ],
            $this->buildListViewConfig($participantType)
        );
    }

    /**
     * Send result email for one attempt.
     *
     * @param int $attemptId
     * @param string $participantType
     * @param Request|null $request
     *
     * @return array
     */
    public function sendResultEmail(int $attemptId, string $participantType, ?Request $request = null): array
    {
        $this->requireAttempt($attemptId, $participantType);

        $indexUrl = $request ? $this->getIndexUrl($request, $participantType) : route($this->buildListViewConfig($participantType)['indexRoute']);

        return $this->emailService->sendResultEmailForAttempt($attemptId) + ['redirect_url' => $indexUrl];
    }

    /**
     * Delete an exam attempt.
     *
     * @param int $attemptId
     * @param string $participantType
     * @param Request|null $request
     *
     * @return string
     */
    public function deleteAttempt(int $attemptId, string $participantType, ?Request $request = null): string
    {
        $this->requireAttempt($attemptId, $participantType);

        $indexUrl = $request ? $this->getIndexUrl($request, $participantType) : route($this->buildListViewConfig($participantType)['indexRoute']);
        $this->repository->deleteAttempt($attemptId);

        return $indexUrl;
    }

    /**
     * Build detailed exam result view data with question-level feedback.
     *
     * @param int $attemptId
     * @param Request $request
     * @param string $participantType
     *
     * @return array
     */
    public function showDetail(int $attemptId, Request $request, string $participantType): array
    {
        $this->requireAttempt($attemptId, $participantType);
        $config = $this->buildListViewConfig($participantType);
        $data = $this->attemptDetailService->build(
            $attemptId,
            null,
            $config['indexRoute'],
            CenterExamResultConstants::DETAIL_PAGE_TITLE,
            CenterExamResultConstants::DETAIL_PAGE_SUBTITLE
        );

        abort_unless($data, 404, 'Không tìm thấy chi tiết lượt làm bài thi');
        $data['backRoute'] = $this->getIndexUrl($request, $participantType);

        return $data;
    }

    /**
     * Export one attempt within its result scope.
     *
     * @param int $attemptId
     * @param string $participantType
     * @param Request|null $request
     *
     * @return Response|RedirectResponse
     */
    public function exportPdf(int $attemptId, string $participantType, ?Request $request = null): Response|RedirectResponse
    {
        $this->requireAttempt($attemptId, $participantType);
        $attempt = $this->repository->getAttemptForEmail($attemptId);
        abort_unless($attempt, 404);

        $indexUrl = $request ? $this->getIndexUrl($request, $participantType) : route($this->buildListViewConfig($participantType)['indexRoute']);

        try {
            return $this->pdfExportService->generatePdfStream($attempt, $attempt);
        } catch (Throwable $exception) {
            Log::error('Exam result PDF export failed.', ['attempt_id' => $attemptId, 'exception' => $exception]);

            return redirect($indexUrl)->with('flash_error', 'Không thể xuất PDF. Vui lòng thử lại hoặc liên hệ quản trị viên.');
        }
    }

    /**
     * Build a local list URL with validated navigation filters.
     *
     * @param Request $request
     * @param string $participantType
     *
     * @return string
     */
    public function getIndexUrl(Request $request, string $participantType): string
    {
        $rounds = CenterLeadConstants::PARTICIPANT_TYPE_GUEST === $participantType && $request->filled('round_id')
            ? $this->referralRepository->getReportRounds()
            : [];
        $filters = $this->resolveFilters($request, $participantType, $rounds);

        return route($this->buildListViewConfig($participantType)['indexRoute'], $this->navigationQuery($request, $filters));
    }

    /**
     * Validate filters and apply the fixed participant scope.
     *
     * @param Request $request
     * @param string $participantType
     * @param array $rounds
     *
     * @throws ValidationException
     *
     * @return array
     */
    private function resolveFilters(Request $request, string $participantType, array $rounds): array
    {
        $filters = $this->normalizeFilters($this->validator->validateKqThiFilters($request));

        if (CenterLeadConstants::PARTICIPANT_TYPE_GUEST === $participantType) {
            $filters[CenterExamResultConstants::FILTER_PARAM_CLASS] = null;
            $filters['exam_kind'] = '';

            if (null !== $filters['round_id'] && !array_key_exists($filters['round_id'], $rounds)) {
                throw ValidationException::withMessages(['round_id' => 'Đợt thi đã chọn không hợp lệ.']);
            }
        } else {
            $filters['round_id'] = null;
        }

        return $filters;
    }

    /**
     * Require an attempt belonging to the requested result scope.
     *
     * @param int $attemptId
     * @param string $participantType
     *
     * @return void
     */
    private function requireAttempt(int $attemptId, string $participantType): void
    {
        abort_unless($this->repository->existsInParticipantScope($attemptId, $participantType), 404);
    }

    /**
     * Keep only supported list filters and a bounded page number.
     *
     * @param Request $request
     * @param array $filters
     *
     * @return array
     */
    private function navigationQuery(Request $request, array $filters): array
    {
        unset($filters['participant_type']);
        $page = filter_var($request->query('page'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if (false !== $page) {
            $filters['page'] = $page;
        }

        return array_filter($filters, static fn (mixed $value): bool => null !== $value && '' !== $value);
    }

    /**
     * Normalize exam result list filters.
     *
     * @param array $filters
     *
     * @return array
     */
    private function normalizeFilters(array $filters): array
    {
        $classId = $filters[CenterExamResultConstants::FILTER_PARAM_CLASS] ?? null;
        $resultStatus = $filters[CenterExamResultConstants::FILTER_PARAM_RESULT_STATUS] ?? null;
        $examKind = trim((string)($filters['exam_kind'] ?? ''));
        $emailStatus = trim((string)($filters['email_status'] ?? ''));
        $sort = $filters[CenterExamResultConstants::FILTER_PARAM_SORT]
            ?? CenterExamResultConstants::DEFAULT_SORT;

        return [
            'search' => trim((string)($filters['search'] ?? '')),
            'round_id' => !empty($filters['round_id']) ? (int)$filters['round_id'] : null,
            'exam_kind' => in_array($examKind, CenterExamResultConstants::EXAM_KINDS, true)
                ? $examKind
                : '',
            'email_status' => in_array($emailStatus, CenterExamResultConstants::EMAIL_STATUSES, true)
                ? $emailStatus
                : '',
            CenterExamResultConstants::FILTER_PARAM_CLASS => (null === $classId || '' === $classId)
                ? null
                : (int)$classId,
            CenterExamResultConstants::FILTER_PARAM_RESULT_STATUS => (
                null !== $resultStatus
                && '' !== $resultStatus
                && in_array($resultStatus, CenterExamResultConstants::RESULT_STATUSES, true)
            ) ? $resultStatus : null,
            CenterExamResultConstants::FILTER_PARAM_SORT => in_array(
                $sort,
                array_column(CenterExamResultConstants::SORT_OPTIONS, 'value'),
                true
            ) ? $sort : CenterExamResultConstants::DEFAULT_SORT,
            CenterExamResultConstants::FILTER_PARAM_LEVEL_CODE => strtoupper(trim((string)($filters[CenterExamResultConstants::FILTER_PARAM_LEVEL_CODE] ?? ''))),
            CenterExamResultConstants::FILTER_PARAM_SITE_CODE => trim((string)($filters[CenterExamResultConstants::FILTER_PARAM_SITE_CODE] ?? '')),
            CenterExamResultConstants::FILTER_PARAM_FROM => trim((string)($filters[CenterExamResultConstants::FILTER_PARAM_FROM] ?? '')),
            CenterExamResultConstants::FILTER_PARAM_TO => trim((string)($filters[CenterExamResultConstants::FILTER_PARAM_TO] ?? '')),
        ];
    }

    /**
     * Build list page labels and routes for Blade.
     *
     * @param string $participantType
     *
     * @return array
     */
    private function buildListViewConfig(string $participantType): array
    {
        $isGuest = CenterLeadConstants::PARTICIPANT_TYPE_GUEST === $participantType;

        return [
            'pageTitle' => $isGuest ? CenterExamResultConstants::MOCK_PAGE_TITLE : CenterExamResultConstants::PAGE_TITLE,
            'showClassFilter' => !$isGuest,
            'isGuestList' => $isGuest,
            'listTitle' => $isGuest ? 'Danh sách kết quả thi thử' : 'Danh sách kết quả học viên',
            'tableMinWidth' => $isGuest ? 1360 : 1500,
            'tableLayout' => $isGuest ? 'fixed' : 'auto',
            'showRoundFilter' => $isGuest,
            'levelFilterOptions' => array_map(
                static fn (string $level): array => ['value' => $level, 'label' => $level],
                BaoCaoConstants::MOCK_EXAM_LEVEL_CODES
            ),
            'siteFilterOptions' => CenterExamResultConstants::SITE_FILTER_OPTIONS,
            'pageSubtitle' => $isGuest ? CenterExamResultConstants::MOCK_PAGE_SUBTITLE : CenterExamResultConstants::PAGE_SUBTITLE,
            'searchPlaceholder' => CenterExamResultConstants::SEARCH_PLACEHOLDER,
            'searchLabel' => CenterExamResultConstants::SEARCH_LABEL,
            'classFilterLabel' => CenterExamResultConstants::CLASS_FILTER_LABEL,
            'classFilterAll' => CenterExamResultConstants::CLASS_FILTER_ALL,
            'classFilterIcon' => CenterExamResultConstants::CLASS_FILTER_ICON,
            'resultStatusFilterLabel' => CenterExamResultConstants::RESULT_STATUS_FILTER_LABEL,
            'resultStatusFilterAll' => CenterExamResultConstants::RESULT_STATUS_FILTER_ALL,
            'resultStatusOptions' => $this->buildSelectOptions(
                CenterExamResultConstants::RESULT_STATUSES,
                CenterExamResultConstants::RESULT_STATUS_LABELS
            ),
            'sortLabel' => CenterExamResultConstants::SORT_LABEL,
            'sortOptions' => CenterExamResultConstants::SORT_OPTIONS,
            'advancedFilterLabel' => CenterExamResultConstants::ADVANCED_FILTER_LABEL,
            'applyFilterLabel' => CenterExamResultConstants::APPLY_FILTER_LABEL,
            'clearFilterLabel' => CenterExamResultConstants::CLEAR_FILTER_LABEL,
            'totalRecordsPrefix' => CenterExamResultConstants::TOTAL_RECORDS_PREFIX,
            'totalRecordsSuffix' => CenterExamResultConstants::TOTAL_RECORDS_SUFFIX,
            'emptyMessage' => CenterExamResultConstants::EMPTY_MESSAGE,
            'emptyDefaultMessage' => CenterExamResultConstants::EMPTY_DEFAULT_MESSAGE,
            'filterAllExamKind' => CenterExamResultConstants::FILTER_ALL_EXAM_KIND,
            'filterAllEmailStatus' => CenterExamResultConstants::FILTER_ALL_EMAIL_STATUS,
            'examKindFilterLabel' => CenterExamResultConstants::EXAM_KIND_FILTER_LABEL,
            'emailStatusFilterLabel' => CenterExamResultConstants::EMAIL_STATUS_FILTER_LABEL,
            'examKindOptions' => $this->buildSelectOptions(
                CenterExamResultConstants::EXAM_KINDS,
                CenterExamResultConstants::EXAM_KIND_LABELS
            ),
            'emailStatusOptions' => $this->buildSelectOptions(
                CenterExamResultConstants::EMAIL_STATUSES,
                CenterExamResultConstants::EMAIL_STATUS_LABELS
            ),
            'pendingSubmitLabel' => CenterExamResultConstants::PENDING_SUBMIT_LABEL,
            'columnStt' => CenterExamResultConstants::COLUMN_STT,
            'columnStudentCode' => CenterExamResultConstants::COLUMN_STUDENT_CODE,
            'columnStudentName' => CenterExamResultConstants::COLUMN_STUDENT_NAME,
            'columnExam' => CenterExamResultConstants::COLUMN_EXAM,
            'columnScore' => CenterExamResultConstants::COLUMN_SCORE,
            'columnStatus' => CenterExamResultConstants::COLUMN_STATUS,
            'columnEmailStatus' => CenterExamResultConstants::COLUMN_EMAIL_STATUS,
            'columnTime' => CenterExamResultConstants::COLUMN_TIME,
            'columnActions' => CenterExamResultConstants::COLUMN_ACTIONS,
            'columnStudent' => CenterExamResultConstants::COLUMN_STUDENT,
            'columnStudentEmail' => CenterExamResultConstants::COLUMN_STUDENT_EMAIL,
            'columnCourse' => CenterExamResultConstants::COLUMN_COURSE,
            'columnQuestionCount' => CenterExamResultConstants::COLUMN_QUESTION_COUNT,
            'columnExamTime' => CenterExamResultConstants::COLUMN_EXAM_TIME,
            'columnAttemptCount' => CenterExamResultConstants::COLUMN_ATTEMPT_COUNT,
            'labelEmailPending' => CenterExamResultConstants::LABEL_EMAIL_PENDING,
            'labelExportPdf' => CenterExamResultConstants::LABEL_EXPORT_PDF,
            'labelSendEmail' => CenterExamResultConstants::LABEL_SEND_EMAIL,
            'labelSendEmailDisabled' => CenterExamResultConstants::LABEL_SEND_EMAIL_DISABLED,
            'confirmSendEmail' => CenterExamResultConstants::CONFIRM_SEND_EMAIL,
            'classFilterParam' => CenterExamResultConstants::FILTER_PARAM_CLASS,
            'resultStatusFilterParam' => CenterExamResultConstants::FILTER_PARAM_RESULT_STATUS,
            'sortFilterParam' => CenterExamResultConstants::FILTER_PARAM_SORT,
            'indexPath' => $isGuest ? CenterExamResultConstants::MOCK_INDEX_PATH : CenterExamResultConstants::INDEX_PATH,
            'indexRoute' => $isGuest ? CenterExamResultConstants::MOCK_ROUTE_INDEX : CenterExamResultConstants::ROUTE_INDEX,
            'sendEmailRoute' => $isGuest ? CenterExamResultConstants::MOCK_ROUTE_SEND_EMAIL : CenterExamResultConstants::ROUTE_SEND_EMAIL,
            'exportPdfRoute' => $isGuest ? CenterExamResultConstants::MOCK_ROUTE_EXPORT_PDF : CenterExamResultConstants::ROUTE_EXPORT_PDF,
            'destroyRoute' => $isGuest ? CenterExamResultConstants::MOCK_ROUTE_DESTROY : CenterExamResultConstants::ROUTE_DESTROY,
            'pendingSubmitRoute' => CenterExamResultConstants::ROUTE_PENDING_SUBMIT,
            'pendingSubmitQuery' => ['participant_type' => $participantType],
            'detailRoute' => $isGuest ? CenterExamResultConstants::MOCK_ROUTE_DETAIL : CenterExamResultConstants::ROUTE_DETAIL,
            'emptyPlaceholder' => CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER,
        ];
    }

    /**
     * Enrich paginated attempt rows with display fields.
     *
     * @param mixed $attempts
     *
     * @return void
     */
    private function enrichAttemptRows($attempts): void
    {
        $results = $this->attemptOutcomeService->evaluate($attempts->getCollection());
        $firstItem = $attempts->firstItem() ?? 0;
        $attemptCounts = $this->repository->countStudentExamAttempts(
            $attempts->getCollection()->pluck('masv')->filter()->unique()->values()->all(),
            $attempts->getCollection()->pluck('exam_id')->filter()->unique()->values()->all()
        );

        $attempts->getCollection()->values()->transform(function ($attempt, int $index) use ($firstItem, $results, $attemptCounts) {
            $attempt->evaluated_result_status = $results[(int)$attempt->id]['status'];
            $attempt->section_rows = $this->presentation->sectionRows($results[(int)$attempt->id]['evaluation']);
            $attempt->attempt_count = $attemptCounts[$attempt->masv . '|' . $attempt->exam_id] ?? 0;

            $row = $this->enrichAttemptRow($attempt, $firstItem + $index);
            $band = $results[(int)$attempt->id]['evaluation']['jft_band']['label'] ?? null;

            if (null !== $band) {
                $row->score_display .= ' · ' . $band;
            }

            return $row;
        });
    }

    /**
     * Enrich one attempt row for Blade display.
     *
     * @param object $attempt
     * @param int $stt
     *
     * @return object
     */
    private function enrichAttemptRow(object $attempt, int $stt): object
    {
        $resultStatus = $attempt->evaluated_result_status;
        $isPassed = CenterExamResultConstants::RESULT_STATUS_PASSED === $resultStatus;
        $submittedStatus = in_array(
            (string)($attempt->status ?? ''),
            BaoCaoConstants::EXAM_ATTEMPT_SUBMITTED_STATUSES,
            true
        );
        $emailSent = (bool)($attempt->result_email_sent ?? false);
        $emailSentAt = $attempt->result_email_sent_at ?? null;
        $recipientEmail = ($attempt->participant_type ?? ($attempt->lead_id ? CenterLeadConstants::PARTICIPANT_TYPE_GUEST : CenterLeadConstants::PARTICIPANT_TYPE_STUDENT)) === CenterLeadConstants::PARTICIPANT_TYPE_GUEST
            ? ($attempt->lead_email ?? null)
            : ($attempt->student_email ?? null);
        $studentName = $this->resolveStudentName($attempt);
        $time = $attempt->submitted_at ?? $attempt->created_at ?? null;
        $examKind = (string)($attempt->exam_kind ?? '');

        $attempt->stt = $stt;
        $attempt->student_code_display = $attempt->masv
            ?: CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER;
        $attempt->student_name_display = '' !== $studentName
            ? $studentName
            : CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER;
        $attempt->exam_title_display = $attempt->title
            ?: CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER;
        $attempt->class_name_display = trim((string)($attempt->ten_lop ?? ''));
        $attempt->class_code_display = trim((string)($attempt->ma_lop ?? ''));
        $attempt->exam_kind_is_official = CenterExamResultConstants::EXAM_KIND_TEST === $examKind;
        $attempt->score_display = CenterExamResultConstants::RESULT_STATUS_ABSENT === $resultStatus
            ? CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER
            : $this->formatAttemptScore($attempt);
        $attempt->student_label_display = $attempt->masv
            ? $attempt->masv . ('' !== $studentName ? ' - ' . $studentName : '')
            : $attempt->student_name_display;
        $attempt->student_email_display = trim((string)($attempt->student_email ?? ''))
            ?: CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER;
        $attempt->course_name_display = trim((string)($attempt->course_name ?? ''))
            ?: trim((string)($attempt->program_name ?? ''))
            ?: CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER;
        $totalQuestions = (int)($attempt->total_questions ?? 0);
        $attempt->question_count_display = $totalQuestions > 0
            ? (string)$totalQuestions
            : CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER;
        $attempt->correct_display = $submittedStatus && $totalQuestions > 0
            ? 'Đúng ' . (int)($attempt->correct_count ?? 0) . '/' . $totalQuestions . ' câu'
            : null;
        $attempt->pass_rule_display = $this->formatPassRule($attempt);
        $attempt->attempt_count_display = ((int)($attempt->attempt_count ?? 0)) . ' lần';
        $attempt->can_view_detail = CenterExamResultConstants::RESULT_STATUS_ABSENT !== $resultStatus;
        $attempt->is_passed = $isPassed;
        $attempt->result_status = $resultStatus;
        $attempt->result_status_label = CenterExamResultConstants::RESULT_STATUS_LABELS[$resultStatus];
        $attempt->result_status_class = match ($resultStatus) {
            CenterExamResultConstants::RESULT_STATUS_PASSED => 'kq-status-passed',
            CenterExamResultConstants::RESULT_STATUS_FAILED => 'kq-status-failed',
            CenterExamResultConstants::RESULT_STATUS_ABSENT => 'kq-status-absent',
            default => 'kq-status-need-grading',
        };
        $attempt->score_class = match ($resultStatus) {
            CenterExamResultConstants::RESULT_STATUS_PASSED => 'kq-pass',
            CenterExamResultConstants::RESULT_STATUS_FAILED => 'kq-fail',
            CenterExamResultConstants::RESULT_STATUS_ABSENT => 'kq-absent',
            default => 'kq-need-grading',
        };
        $attempt->email_sent = $emailSent;
        $attempt->email_status_display = ($emailSent && $emailSentAt)
            ? CenterExamResultConstants::LABEL_EMAIL_SENT_PREFIX
                . Carbon::parse($emailSentAt)->format('H:i - d/m/Y')
            : CenterExamResultConstants::LABEL_EMAIL_PENDING;
        $attempt->email_display = trim((string)$recipientEmail) ?: CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER;
        $attempt->phone_display = trim((string)($attempt->lead_phone ?? '')) ?: CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER;
        $attempt->email_status_short = CenterExamResultConstants::EMAIL_STATUS_LABELS[
            $emailSent ? CenterExamResultConstants::EMAIL_STATUS_SENT : CenterExamResultConstants::EMAIL_STATUS_PENDING
        ];
        $attempt->duration_display = $this->formatDuration($attempt->started_at, $attempt->submitted_at);
        $timeline = $attempt->submitted_at ?? $attempt->started_at ?? $attempt->created_at;
        $attempt->timeline_display = $timeline
            ? ($attempt->submitted_at ? 'Nộp: ' : 'Bắt đầu: ') . Carbon::parse($timeline)->format(CenterTeacherDashboardConstants::DATETIME_DISPLAY_FORMAT)
            : CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER;
        $attempt->time_display = $time
            ? Carbon::parse($time)->format(CenterTeacherDashboardConstants::DATETIME_DISPLAY_FORMAT)
            : CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER;
        $attempt->can_send_email = !$emailSent
            && $submittedStatus
            && CenterExamResultConstants::RESULT_STATUS_NEED_GRADING !== $resultStatus
            && !empty($recipientEmail);
        $attempt->show_disabled_email_button = !$emailSent && !$attempt->can_send_email;

        return $attempt;
    }

    /**
     * Format the elapsed time of a submitted attempt.
     *
     * @param mixed $startedAt
     * @param mixed $submittedAt
     *
     * @return string
     */
    private function formatDuration(mixed $startedAt, mixed $submittedAt): string
    {
        if (!$startedAt || !$submittedAt) {
            return CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER;
        }

        $seconds = (int)max(0, Carbon::parse($startedAt)->diffInSeconds(Carbon::parse($submittedAt), false));
        $minutes = intdiv($seconds, 60);
        $remaining = $seconds % 60;

        return $minutes > 0 ? $minutes . ' phút ' . $remaining . ' giây' : $remaining . ' giây';
    }

    /**
     * Format earned points on the exam's configured point scale.
     *
     * @param object $attempt
     *
     * @return string
     */
    private function formatAttemptScore(object $attempt): string
    {
        $maxScore = max(0.0, (float)($attempt->total_score ?? 0));
        $earned = $this->attemptDetailService->resolveEarnedPoints($attempt, $maxScore);
        $denominator = $maxScore > 0
            ? $this->formatPoint($maxScore)
            : CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER;

        return $this->formatPoint($earned) . ' / ' . $denominator;
    }

    /**
     * Describe the exam pass threshold as points and percent.
     *
     * @param object $attempt
     *
     * @return string|null
     */
    private function formatPassRule(object $attempt): ?string
    {
        $maxScore = max(0.0, (float)($attempt->total_score ?? 0));

        if ($maxScore <= 0) {
            return null;
        }

        if (null !== ($attempt->pass_points ?? null)) {
            $passPoints = (float)$attempt->pass_points;
        } elseif (null !== ($attempt->pass_score ?? null)) {
            $passPoints = (float)$attempt->pass_score * $maxScore / 100;
        } else {
            return null;
        }

        return 'Đạt từ ' . $this->formatPoint($passPoints) . '/' . $this->formatPoint($maxScore)
            . ' (' . $this->formatPoint($passPoints / $maxScore * 100) . '%)';
    }

    /**
     * Format points without redundant trailing decimal zeroes.
     *
     * @param float $value
     *
     * @return string
     */
    private function formatPoint(float $value): string
    {
        return rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.');
    }

    /**
     * Resolve student display name from attempt joins.
     *
     * @param object $attempt
     *
     * @return string
     */
    private function resolveStudentName(object $attempt): string
    {
        $studentName = trim((string)($attempt->ho_ten ?? ''));

        if ('' === $studentName) {
            $studentName = trim(($attempt->hodem ?? '') . ' ' . ($attempt->ten_sv ?? ''));
        }

        if ('' === $studentName) {
            $studentName = trim((string)($attempt->lead_ho_ten ?? ''));
        }

        return $studentName;
    }

    /**
     * Build select options from values and labels.
     *
     * @param array $values
     * @param array $labels
     *
     * @return array
     */
    private function buildSelectOptions(array $values, array $labels): array
    {
        $options = [];

        foreach ($values as $value) {
            $options[] = [
                'value' => $value,
                'label' => $labels[$value] ?? $value,
            ];
        }

        return $options;
    }

    /**
     * Check whether any list filter is active.
     *
     * @param array $filters
     *
     * @return bool
     */
    private function hasActiveFilters(array $filters): bool
    {
        if (!empty($filters['search'])
            || !empty($filters['round_id'])
            || !empty($filters['exam_kind'])
            || !empty($filters['email_status'])
            || !empty($filters[CenterExamResultConstants::FILTER_PARAM_CLASS])
            || null !== $filters[CenterExamResultConstants::FILTER_PARAM_RESULT_STATUS]
            || !empty($filters[CenterExamResultConstants::FILTER_PARAM_LEVEL_CODE])
            || !empty($filters[CenterExamResultConstants::FILTER_PARAM_SITE_CODE])
            || !empty($filters[CenterExamResultConstants::FILTER_PARAM_FROM])
            || !empty($filters[CenterExamResultConstants::FILTER_PARAM_TO])
        ) {
            return true;
        }

        return ($filters[CenterExamResultConstants::FILTER_PARAM_SORT]
            ?? CenterExamResultConstants::DEFAULT_SORT) !== CenterExamResultConstants::DEFAULT_SORT;
    }
}
