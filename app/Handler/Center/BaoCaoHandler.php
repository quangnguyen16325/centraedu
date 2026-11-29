<?php

namespace App\Handler\Center;

use App\Constants\BaoCaoConstants;
use App\Constants\CenterExamResultConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterMeetingAccessConstants;
use App\Constants\CenterTeacherConstants;
use App\Exports\UserAccountsExport;
use App\Repository\Center\BaoCaoRepository;
use App\Repository\Center\CenterMentorAssignmentRepository;
use App\Repository\Center\HomeworkResultsRepository;
use App\Services\MeetingAccessService;
use App\Services\Center\BaoCaoTeacherAttendanceReportService;
use App\Services\Center\CenterClassHistoryFormatterService;
use App\Services\Center\SessionTeachingHourService;
use App\Services\Center\OnlineSessionEvaluationService;
use App\Services\Center\StudentCurriculumService;
use App\Services\Center\StudentHistoryReportService;
use App\Validators\Request\BaoCaoValidator;
use Carbon\Carbon;
use Closure;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\LazyCollection;
use Maatwebsite\Excel\Facades\Excel;
use stdClass;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Services\Center\BaoCaoSurveyAndEnrollmentReportService;
use App\Services\Center\BaoCaoTeacherReportService;
use App\Services\Center\BaoCaoStudentReportService;

class BaoCaoHandler
{
    public function __construct(
        private readonly BaoCaoRepository $repository,
        private readonly CenterMentorAssignmentRepository $mentorRepository,
        private readonly DashboardProgramBreakdownHandler $programBreakdownHandler,
        private readonly DashboardClassBreakdownHandler $classBreakdownHandler,
        private readonly DashboardRevenueHandler $revenueHandler,
        private readonly MeetingAccessService $meetingAccessService,
        private readonly BaoCaoValidator $validator,
        private readonly StudentHistoryReportService $studentHistoryReportService,
        private readonly HomeworkResultsRepository $homeworkResultsRepository,
        private readonly StudentCurriculumService $studentCurriculumService,
        private readonly SessionTeachingHourService $teachingHourService,
        private readonly OnlineSessionEvaluationService $onlineSessionEvaluationService,
        private readonly CenterClassHistoryFormatterService $classHistoryFormatterService,
        private readonly BaoCaoTeacherAttendanceReportService $teacherAttendanceReportService,
        private readonly BaoCaoSurveyAndEnrollmentReportService $surveyAndEnrollmentReportService,
        private readonly BaoCaoTeacherReportService $teacherReportService,
        private readonly BaoCaoStudentReportService $studentReportService
    ) {
    }

    /**
     * Resolve and validate the student learning-history report filters.
     *
     * @param Request $request
     *
     * @return array
     */
    public function resolveStudentHistoryFilters(Request $request): array
    {
        $filters = $this->validator->validateStudentHistoryFilters($request);

        return $this->studentHistoryReportService->applyOperatorScope($filters);
    }

    /**
     * Resolve class-detail filters with a default two-month date range.
     *
     * @param Request $request
     *
     * @return array
     */
    public function resolveStudentHistoryClassFilters(Request $request): array
    {
        $filters = $this->validator->validateStudentHistoryFilters($request);
        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;

        if (empty($from) && empty($to)) {
            $from = Carbon::now()
                ->subMonthsNoOverflow(BaoCaoConstants::STUDENT_HISTORY_DEFAULT_MONTHS)
                ->toDateString();
            $to = Carbon::now()->toDateString();
        } elseif (empty($from)) {
            $from = Carbon::parse((string)$to)
                ->subMonthsNoOverflow(BaoCaoConstants::STUDENT_HISTORY_DEFAULT_MONTHS)
                ->toDateString();
        } elseif (empty($to)) {
            $to = Carbon::parse((string)$from)->isFuture()
                ? $from
                : Carbon::now()->toDateString();
        }

        $filters['from'] = $from;
        $filters['to'] = $to;

        return $this->studentHistoryReportService->applyOperatorScope($filters);
    }

    /**
     * Get student learning-history report data.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getStudentHistoryReport(array $filters): array
    {
        return $this->studentHistoryReportService->getReport($filters);
    }

    /**
     * Get one class learning-history report data.
     *
     * @param int $classId
     * @param array $filters
     *
     * @return array
     */
    public function getStudentHistoryClassReport(int $classId, array $filters): array
    {
        return $this->studentHistoryReportService->getClassReport($classId, $filters);
    }

    /**
     * Search students for the learning-history asynchronous selector.
     *
     * @param string|null $search
     *
     * @return Collection
     */
    public function searchStudentHistoryStudents(?string $search): Collection
    {
        return $this->studentHistoryReportService->searchStudents($search);
    }

    /**
     * Validate a keyword used to search learning-history students.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateStudentHistoryStudentSelector(Request $request): array
    {
        return $this->validator->validateStudentHistoryStudentSelector($request);
    }

    /**
     * Get class options for a selected student.
     *
     * @param string|null $studentCode
     *
     * @return Collection
     */
    public function getStudentHistoryClasses(?string $studentCode): Collection
    {
        return $this->studentHistoryReportService->getStudentClasses($studentCode);
    }

    /**
     * Validate a student code used for learning-history class options.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateStudentHistoryClassSelector(Request $request): array
    {
        return $this->validator->validateStudentHistoryClassSelector($request);
    }

    /**
     * Validate a class id used for learning-history content type options.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateStudentHistoryLessonTypes(Request $request): array
    {
        return $this->validator->validateStudentHistoryLessonTypes($request);
    }

    /**
     * Get content type options for the learning-history report.
     *
     * @param int|null $classId
     *
     * @return Collection
     */
    public function getStudentHistoryLessonTypes(?int $classId): Collection
    {
        return $this->studentHistoryReportService->getLessonTypes($classId);
    }

    /**
     * Download the student learning-history report as an Excel file.
     *
     * @param array $filters
     * @param string $filename
     *
     * @return BinaryFileResponse
     */
    public function exportStudentHistoryExcel(array $filters, string $filename): BinaryFileResponse
    {
        set_time_limit(0);

        return Excel::download(
            $this->studentHistoryReportService->buildExcelExport($filters),
            $filename
        );
    }

    /**
     * Resolve dashboard filter parameters from request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function resolveDashboardFilters(Request $request): array
    {
        $mode = in_array($request->input('filter_mode'), BaoCaoConstants::FILTER_MODES, true)
            ? $request->input('filter_mode')
            : BaoCaoConstants::DEFAULT_FILTER_MODE;

        $period = in_array($request->input('period'), BaoCaoConstants::PERIODS, true)
            ? $request->input('period')
            : BaoCaoConstants::DEFAULT_PERIOD;

        $month = $request->input('month');
        $year = $request->input('year');
        $from = $request->input('from');
        $to = $request->input('to');
        $error = null;
        $hasFilter = $request->hasAny(['from', 'to', 'month', 'year', 'filter_mode', 'period']);

        if (BaoCaoConstants::FILTER_MODE_MONTH === $mode) {
            $month = is_string($month) && preg_match('/^\d{4}-\d{2}$/', $month)
                ? $month
                : Carbon::now()->format('Y-m');

            $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
            $from = $start->toDateString();
            $to = $start->copy()->endOfMonth()->toDateString();

            if (BaoCaoConstants::PERIOD_YEAR === $period) {
                $period = BaoCaoConstants::PERIOD_DAY;
            }
        } elseif (BaoCaoConstants::FILTER_MODE_YEAR === $mode) {
            $year = is_string($year) && preg_match('/^\d{4}$/', $year)
                ? $year
                : (string)Carbon::now()->year;

            $start = Carbon::createFromFormat('Y', $year)->startOfYear();
            $from = $start->toDateString();
            $to = $start->copy()->endOfYear()->toDateString();

            if (!in_array($period, [BaoCaoConstants::PERIOD_MONTH, BaoCaoConstants::PERIOD_YEAR], true)) {
                $period = BaoCaoConstants::PERIOD_MONTH;
            }
        } else {
            $mode = BaoCaoConstants::FILTER_MODE_RANGE;

            if (!$hasFilter) {
                $from = Carbon::now()
                    ->subWeeks(BaoCaoConstants::DEFAULT_RANGE_WEEKS)
                    ->startOfWeek()
                    ->toDateString();
                $to = Carbon::now()->toDateString();
            }
        }

        if ($from && $to && $from > $to) {
            $error = BaoCaoConstants::ERROR_INVALID_DATE_RANGE;
            $from = Carbon::now()
                ->subWeeks(BaoCaoConstants::DEFAULT_RANGE_WEEKS)
                ->startOfWeek()
                ->toDateString();
            $to = Carbon::now()->toDateString();
        }

        if (!$from) {
            $from = Carbon::now()
                ->subWeeks(BaoCaoConstants::DEFAULT_RANGE_WEEKS)
                ->startOfWeek()
                ->toDateString();
        }

        if (!$to) {
            $to = Carbon::now()->toDateString();
        }

        return [
            'site_code' => in_array($request->input('site_code'), CenterExamResultConstants::SITE_CODES, true) ? $request->input('site_code') : '',
            'filter_mode' => $mode,
            'from' => $from,
            'to' => $to,
            'month' => $month,
            'year' => $year,
            'period' => $period,
            'error' => $error,
        ];
    }

    /**
     * Get dashboard overview data.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getDashboardData(array $filters): array
    {
        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;
        $period = $filters['period'] ?? BaoCaoConstants::DEFAULT_PERIOD;
        $periodFormat = $this->dashboardPeriodFormat($period);

        $d = [];
        $programBreakdown = $this->programBreakdownHandler->resolve();
        $d['programs'] = $programBreakdown['total'];
        $d['program_breakdown'] = $programBreakdown;

        $classBreakdown = $this->classBreakdownHandler->resolve();
        $d['classes'] = $classBreakdown['total'];
        $d['class_breakdown'] = $classBreakdown;
        $d['revenue'] = $this->revenueHandler->resolve($from, $to);
        $d['students'] = $this->safeCount('table_center_sv_lophocphan', function ($q) use ($from, $to) {
            $this->applyDateRange($q, $from, $to);
        }, 'masv', true);

        try {
            $d['teacher_stats'] = $this->normalizeTeacherStats($this->repository->getDashboardTeacherStatusCounts());
        } catch (Exception $e) {
            $d['teacher_stats'] = CenterTeacherConstants::DEFAULT_STATUS_COUNTS;
        }

        $d['teachers'] = array_sum($d['teacher_stats']);
        $d['teacher_status_labels'] = CenterTeacherConstants::STATUS_LABELS;
        $d['teacher_total_label'] = CenterTeacherConstants::TOTAL_LABEL;

        try {
            $d['homework_overview'] = $this->repository->getDashboardHomeworkOverviewMetrics($from, $to);
        } catch (Exception $e) {
            $d['homework_overview'] = [
                BaoCaoConstants::DASHBOARD_HOMEWORK_ASSIGNED_COUNT => 0,
                BaoCaoConstants::DASHBOARD_HOMEWORK_DONE_STUDENTS_COUNT => 0,
                BaoCaoConstants::DASHBOARD_HOMEWORK_ASSIGNED_STUDENTS_COUNT => 0,
                BaoCaoConstants::DASHBOARD_HOMEWORK_SUBMISSIONS_COUNT => 0,
            ];
        }

        try {
            $d['mock_exam_overview'] = $this->repository->getDashboardMockExamOverviewMetrics($from, $to, $filters['site_code'] ?? '');
        } catch (Exception $e) {
            $d['mock_exam_overview'] = [
                BaoCaoConstants::DASHBOARD_MOCK_EXAM_PARTICIPANTS_COUNT => 0,
                BaoCaoConstants::DASHBOARD_MOCK_EXAM_SUBMISSIONS_COUNT => 0,
                BaoCaoConstants::DASHBOARD_MOCK_EXAM_LEVEL_COUNTS => array_fill_keys(BaoCaoConstants::MOCK_EXAM_LEVEL_CODES, 0),
            ];
        }

        $d['sessions'] = $this->safeCount('table_center_online_session', function ($q) use ($from, $to) {
            $this->applyDateRange($q, $from, $to, 'ngay_hoc');
        });
        $d['quizzes'] = $this->safeCount('table_center_quiz', function ($q) use ($from, $to) {
            $this->applyDateRange($q, $from, $to);
        });

        try {
            $attendanceQuery = DB::table('table_center_diemdanh');
            $this->applyDateRange($attendanceQuery, $from, $to, 'ngay');
            $total = (clone $attendanceQuery)->count();
            $present = (clone $attendanceQuery)->where('trang_thai', 'present')->count();
            $d['attendance_rate'] = $total > 0 ? round($present / $total * 100, 1) : 0;
        } catch (Exception $e) {
            $d['attendance_rate'] = 0;
        }

        try {
            $d['enrollment_trend'] = $this->repository
                ->getDashboardEnrollmentTrend($from, $to, $periodFormat)
                ->map(function ($row) use ($period) {
                    $row->period_label = $this->formatDashboardPeriodLabel($period, (string)$row->period_key);

                    return $row;
                });
        } catch (Exception $e) {
            $d['enrollment_trend'] = collect();
        }

        try {
            $d['class_enrollment'] = $this->repository->getDashboardClassEnrollment($from, $to);
        } catch (Exception $e) {
            $d['class_enrollment'] = collect();
        }

        return $d;
    }

    /**
     * Get class history report data.
     *
     * @param array $filters
     * @param bool $paginate
     * @param array|null $summary
     *
     * @return array
     */
    public function getClassHistory(array $filters, bool $paginate = true, ?array $summary = null): array
    {
        try {
            $sessionsResult = $this->repository->getClassHistorySessions(
                $filters,
                $paginate,
                BaoCaoConstants::CLASS_HISTORY_PER_PAGE
            );

            $sessions = $paginate ? $sessionsResult->getCollection() : $sessionsResult;
            $formattedSessions = $this->formatClassHistorySessions($sessions, $filters);

            if ($paginate) {
                $rows = $sessionsResult->setCollection($formattedSessions);
                $total = $sessionsResult->total();
            } else {
                $rows = $formattedSessions;
                $total = $formattedSessions->count();
            }
        } catch (Exception $e) {
            Log::error('Class History loading failed: ' . $e->getMessage(), ['exception' => $e]);
            $perPage = BaoCaoConstants::CLASS_HISTORY_PER_PAGE;
            $rows = $paginate ? new LengthAwarePaginator([], 0, $perPage) : collect();
            $total = 0;
        }

        return compact('rows', 'total');
    }

    /**
     * Validate and resolve class history filters from request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateAndResolveClassHistoryFilters(Request $request): array
    {
        $validated = $this->validator->validateClassHistoryFilters($request);

        return $this->resolveClassHistoryFilters($validated);
    }

    /**
     * Resolve class history filters from validated request values.
     *
     * @param array $validated
     *
     * @return array
     */
    public function resolveClassHistoryFilters(array $validated): array
    {
        $period = $validated['period'] ?? BaoCaoConstants::FILTER_MODE_RANGE;
        $from = $validated['from'] ?? null;
        $to = $validated['to'] ?? null;
        $periodValue = null;

        if (BaoCaoConstants::PERIOD_WEEK === $period) {
            $periodValue = $validated['week'] ?? Carbon::now()->format('Y-\WW');
            [$from, $to] = $this->resolveWeekRange($periodValue);
        } elseif (BaoCaoConstants::PERIOD_MONTH === $period) {
            $periodValue = $validated['month'] ?? Carbon::now()->format('Y-m');
            $monthStart = Carbon::createFromFormat('Y-m', $periodValue)->startOfMonth();
            $from = $monthStart->toDateString();
            $to = $monthStart->copy()->endOfMonth()->toDateString();
        } elseif (BaoCaoConstants::PERIOD_YEAR === $period) {
            $periodValue = (string)($validated['year'] ?? Carbon::now()->year);
            $yearStart = Carbon::createFromFormat('Y', $periodValue)->startOfYear();
            $from = $yearStart->toDateString();
            $to = $yearStart->copy()->endOfYear()->toDateString();
        } elseif ($from && $to && $from > $to) {
            [$from, $to] = [$to, $from];
        }

        return [
            'period' => $period,
            'period_value' => $periodValue,
            'from' => $from,
            'to' => $to,
            'search' => $validated['search'] ?? null,
            'class_search' => trim((string)($validated['class_search'] ?? '')) ?: null,
            'sort' => in_array($validated['sort'] ?? '', ['oldest', 'date_asc'], true) ? 'oldest' : 'recent',
            'lhp_id' => isset($validated['lhp_id']) ? (int)$validated['lhp_id'] : null,
            'trang_thai' => $validated['trang_thai'] ?? null,
            'participant_type' => $validated['participant_type'] ?? BaoCaoConstants::CLASS_HISTORY_DEFAULT_PARTICIPANT_TYPE,
        ];
    }

    /**
     * Get class history view configuration.
     *
     * @return array
     */
    public function getClassHistoryViewConfig(): array
    {
        return [
            'class_history_period_keys' => [
                BaoCaoConstants::CLASS_HISTORY_PERIOD_KEY_RANGE => BaoCaoConstants::FILTER_MODE_RANGE,
                BaoCaoConstants::CLASS_HISTORY_PERIOD_KEY_WEEK => BaoCaoConstants::PERIOD_WEEK,
                BaoCaoConstants::CLASS_HISTORY_PERIOD_KEY_MONTH => BaoCaoConstants::PERIOD_MONTH,
                BaoCaoConstants::CLASS_HISTORY_PERIOD_KEY_YEAR => BaoCaoConstants::PERIOD_YEAR,
            ],
            'class_history_period_options' => BaoCaoConstants::CLASS_HISTORY_PERIOD_OPTIONS,
            'class_history_status_options' => BaoCaoConstants::CLASS_HISTORY_STATUS_OPTIONS,
            'class_history_status_labels' => BaoCaoConstants::CLASS_HISTORY_STATUS_LABELS,
            'class_history_status_badge_classes' => [
                CenterClassSessionConstants::SESSION_STATUS_COMPLETED => 'badge-success',
                CenterClassSessionConstants::SESSION_STATUS_LIVE => 'badge-warning',
                CenterClassSessionConstants::SESSION_STATUS_PENDING => 'badge-secondary',
            ],
            'class_history_columns' => [
                BaoCaoConstants::CLASS_HISTORY_COLUMN_ID,
                BaoCaoConstants::CLASS_HISTORY_COLUMN_CLASS_TIME,
                BaoCaoConstants::CLASS_HISTORY_COLUMN_SESSION_SLOT,
                BaoCaoConstants::CLASS_HISTORY_COLUMN_CLASS_NAME,
                BaoCaoConstants::CLASS_HISTORY_COLUMN_ROLE,
                BaoCaoConstants::CLASS_HISTORY_COLUMN_ACCOUNT,
                BaoCaoConstants::CLASS_HISTORY_COLUMN_ATTENDANCE_STATUS,
                BaoCaoConstants::CLASS_HISTORY_COLUMN_JOINED_AT,
                BaoCaoConstants::CLASS_HISTORY_COLUMN_LEFT_AT,
                BaoCaoConstants::CLASS_HISTORY_COLUMN_PARTICIPATION_DURATION,
                BaoCaoConstants::CLASS_HISTORY_COLUMN_LEARNING_RESULT,
                BaoCaoConstants::CLASS_HISTORY_COLUMN_SESSION_RESULT,
            ],
            'class_history_retention_days' => BaoCaoConstants::CLASS_HISTORY_RETENTION_DAYS,
            'class_history_participant_types' => [
                'student' => BaoCaoConstants::CLASS_HISTORY_PARTICIPANT_TYPE_STUDENT,
                'teacher' => BaoCaoConstants::CLASS_HISTORY_PARTICIPANT_TYPE_TEACHER,
            ],
            'class_history_default_participant_type' => BaoCaoConstants::CLASS_HISTORY_DEFAULT_PARTICIPANT_TYPE,
        ];
    }

    /**
     * Validate and resolve class assignment status filters from request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateAndResolveClassAssignmentStatusFilters(Request $request): array
    {
        $validated = $this->validator->validateClassAssignmentStatusFilters($request);

        return $this->resolveClassAssignmentStatusFilters($validated);
    }

    /**
     * Resolve class assignment status filters from validated request values.
     *
     * @param array $validated
     *
     * @return array
     */
    public function resolveClassAssignmentStatusFilters(array $validated): array
    {
        $from = isset($validated['from']) && '' !== trim((string)$validated['from']) ? (string)$validated['from'] : null;
        $to = isset($validated['to']) && '' !== trim((string)$validated['to']) ? (string)$validated['to'] : null;

        if ($from && $to && $from > $to) {
            [$from, $to] = [$to, $from];
        }

        $subject = $validated['subject'] ?? BaoCaoConstants::CLASS_ASSIGNMENT_DEFAULT_SUBJECT;
        $search = isset($validated['search']) ? trim((string)$validated['search']) : '';
        $teacherPage = isset($validated['teacher_page']) ? (int)$validated['teacher_page'] : 1;
        $studentPage = isset($validated['student_page']) ? (int)$validated['student_page'] : 1;

        if (!in_array($subject, BaoCaoConstants::CLASS_ASSIGNMENT_SUBJECTS, true)) {
            $subject = BaoCaoConstants::CLASS_ASSIGNMENT_DEFAULT_SUBJECT;
        }

        return [
            'from' => $from,
            'to' => $to,
            'subject' => $subject,
            'search' => $search,
            'teacher_page' => max(1, $teacherPage),
            'student_page' => max(1, $studentPage),
        ];
    }

    /**
     * Get class assignment status view configuration.
     *
     * @return array
     */
    public function getClassAssignmentStatusViewConfig(): array
    {
        return [
            'subjectOptions' => BaoCaoConstants::CLASS_ASSIGNMENT_SUBJECT_LABELS,
            'subjectFilterLabel' => BaoCaoConstants::CLASS_ASSIGNMENT_SUBJECT_FILTER_LABEL,
            'submitFilterLabel' => BaoCaoConstants::CLASS_ASSIGNMENT_SUBMIT_LABEL,
            'resetFilterLabel' => BaoCaoConstants::CLASS_ASSIGNMENT_RESET_LABEL,
            'teacherKey' => BaoCaoConstants::CLASS_ASSIGNMENT_TEACHER_WITHOUT_CLASS_KEY,
            'studentKey' => BaoCaoConstants::CLASS_ASSIGNMENT_STUDENT_WITHOUT_TEACHER_KEY,
            'teacherStatLabel' => BaoCaoConstants::CLASS_ASSIGNMENT_STAT_TEACHER_LABEL,
            'studentStatLabel' => BaoCaoConstants::CLASS_ASSIGNMENT_STAT_STUDENT_LABEL,
            'teacherTableTitle' => BaoCaoConstants::CLASS_ASSIGNMENT_TEACHER_TABLE_TITLE,
            'studentTableTitle' => BaoCaoConstants::CLASS_ASSIGNMENT_STUDENT_TABLE_TITLE,
            'teacherEmptyMessage' => BaoCaoConstants::CLASS_ASSIGNMENT_TEACHER_EMPTY_MESSAGE,
            'studentEmptyMessage' => BaoCaoConstants::CLASS_ASSIGNMENT_STUDENT_EMPTY_MESSAGE,
            'teacherTableColumns' => BaoCaoConstants::CLASS_ASSIGNMENT_TEACHER_TABLE_COLUMNS,
            'studentTableColumns' => BaoCaoConstants::CLASS_ASSIGNMENT_STUDENT_TABLE_COLUMNS,
        ];
    }

    /**
     * Get class assignment status report data.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getClassAssignmentStatusData(array $filters): array
    {
        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;
        $subject = $filters['subject'] ?? BaoCaoConstants::CLASS_ASSIGNMENT_DEFAULT_SUBJECT;
        $search = $filters['search'] ?? '';
        $teacherPage = (int)($filters['teacher_page'] ?? 1);
        $studentPage = (int)($filters['student_page'] ?? 1);
        $perPage = 15;

        $showTeacherTable = BaoCaoConstants::CLASS_ASSIGNMENT_SUBJECT_STUDENT !== $subject;
        $showStudentTable = BaoCaoConstants::CLASS_ASSIGNMENT_SUBJECT_TEACHER !== $subject;

        try {
            $allTeachers = $this->repository->getActiveTeachersWithoutClassInRange($from, $to)
                ->map(fn (stdClass $row) => $this->prepareClassAssignmentTeacherRow($row))
                ->sortBy('teacher_name', SORT_NATURAL | SORT_FLAG_CASE)
                ->values();

            if ('' !== $search) {
                $allTeachers = $allTeachers->filter(function ($row) use ($search) {
                    return $this->matchesClassAssignmentSearch((string)($row->teacher_name ?? ''), $search)
                        || $this->matchesClassAssignmentSearch((string)($row->ma_gv_display ?? ''), $search)
                        || $this->matchesClassAssignmentSearch((string)($row->email_display ?? ''), $search);
                })->values();
            }

            $teacherTotal = $allTeachers->count();
            $teacherSlice = $allTeachers->slice(($teacherPage - 1) * $perPage, $perPage)->values();

            $teacherPaginator = new LengthAwarePaginator(
                $teacherSlice,
                $teacherTotal,
                $perPage,
                $teacherPage,
                [
                    'path' => Paginator::resolveCurrentPath(),
                    'pageName' => 'teacher_page',
                ]
            );
            $teacherPaginator->appends(request()->query());

            $allStudents = $this->repository->getStudentsWithoutAssignedTeacherInRange($from, $to)
                ->map(fn (stdClass $row) => $this->prepareClassAssignmentStudentRow($row))
                ->values();

            if ('' !== $search) {
                $allStudents = $allStudents->filter(function ($row) use ($search) {
                    return $this->matchesClassAssignmentSearch((string)($row->student_name ?? ''), $search)
                        || $this->matchesClassAssignmentSearch((string)($row->masv_display ?? ''), $search)
                        || $this->matchesClassAssignmentSearch((string)($row->course_name_display ?? ''), $search)
                        || $this->matchesClassAssignmentSearch((string)($row->class_name_display ?? ''), $search)
                        || $this->matchesClassAssignmentSearch((string)($row->reason_label ?? ''), $search);
                })->values();
            }

            $studentTotal = $allStudents->count();
            $studentSlice = $allStudents->slice(($studentPage - 1) * $perPage, $perPage)->values();

            $studentPaginator = new LengthAwarePaginator(
                $studentSlice,
                $studentTotal,
                $perPage,
                $studentPage,
                [
                    'path' => Paginator::resolveCurrentPath(),
                    'pageName' => 'student_page',
                ]
            );
            $studentPaginator->appends(request()->query());

            return [
                'stats' => [
                    BaoCaoConstants::CLASS_ASSIGNMENT_TEACHER_WITHOUT_CLASS_KEY => $teacherTotal,
                    BaoCaoConstants::CLASS_ASSIGNMENT_STUDENT_WITHOUT_TEACHER_KEY => $studentTotal,
                ],
                'teacherRows' => $showTeacherTable ? $teacherPaginator : new LengthAwarePaginator(collect(), 0, $perPage),
                'studentRows' => $showStudentTable ? $studentPaginator : new LengthAwarePaginator(collect(), 0, $perPage),
                'teacherPaginator' => $teacherPaginator,
                'studentPaginator' => $studentPaginator,
                'showTeacherTable' => $showTeacherTable,
                'showStudentTable' => $showStudentTable,
                'hasError' => false,
                'errorMessage' => null,
            ];
        } catch (\Throwable $e) {
            Log::error('getClassAssignmentStatusData report error: ' . $e->getMessage(), [
                'exception' => $e,
                'filters' => $filters,
            ]);

            $emptyPaginator = new LengthAwarePaginator(collect(), 0, $perPage);

            return [
                'stats' => [
                    BaoCaoConstants::CLASS_ASSIGNMENT_TEACHER_WITHOUT_CLASS_KEY => 0,
                    BaoCaoConstants::CLASS_ASSIGNMENT_STUDENT_WITHOUT_TEACHER_KEY => 0,
                ],
                'teacherRows' => $emptyPaginator,
                'studentRows' => $emptyPaginator,
                'teacherPaginator' => $emptyPaginator,
                'studentPaginator' => $emptyPaginator,
                'showTeacherTable' => $showTeacherTable,
                'showStudentTable' => $showStudentTable,
                'hasError' => true,
                'errorMessage' => 'Đã xảy ra lỗi khi tải dữ liệu báo cáo. Vui lòng thử lại sau hoặc liên hệ quản trị viên.',
            ];
        }
    }

    /**
     * Process session-status report for the view.
     *
     * @param Request $request
     *
     * @return array
     */
    public function processSessionStatus(Request $request): array
    {
        $validated = $this->validator->validateSessionStatusFilters($request);

        $filters = [
            'from' => $validated['from'] ?? null,
            'to' => $validated['to'] ?? null,
            'lhp_id' => isset($validated['lhp_id']) ? (int)$validated['lhp_id'] : null,
            'search' => $validated['search'] ?? null,
            'trang_thai' => isset($validated['trang_thai']) ? (string)$validated['trang_thai'] : null,
        ];

        $result = $this->getSessionStatus($filters);

        $classes = $this->repository->getClasses();

        return array_merge(
            $result,
            [
                'classes' => $classes,
                'filters' => $filters,
                'session_status_options' => BaoCaoConstants::SESSION_STATUS_LABELS,
            ]
        );
    }

    /**
     * Get session status report data.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getSessionStatus(array $filters): array
    {
        $rows = $this->repository->getSessionStatusRows($filters, BaoCaoConstants::SESSION_STATUS_PER_PAGE);
        $collection = $rows->getCollection();
        $collection->each(function (stdClass $session) {
            $session->meeting_view = $this->meetingAccessService->getSessionViewData(
                $session,
                CenterMeetingAccessConstants::ROLE_ADMIN,
                null,
                true,
                'ad.center.classroom.join'
            );

            $status = BaoCaoConstants::SESSION_STATUS_LEGACY_TO_CANONICAL[$session->trang_thai]
                ?? $session->trang_thai;
            $session->status_label = BaoCaoConstants::SESSION_STATUS_LABELS[$status] ?? $status ?? '—';
            $session->status_badge_class = BaoCaoConstants::SESSION_STATUS_BADGE_CLASSES[$status] ?? 'rpt-badge-neutral';
        });
        $rows->setCollection($collection);

        $stats = $this->repository->getSessionStatusStats();

        return compact('rows', 'stats');
    }

    /**
     * Validate and resolve teacher-history filters from request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateAndResolveTeacherHistoryFilters(Request $request): array
    {
        return $this->teacherReportService->validateAndResolveTeacherHistoryFilters($request);
    }

    /**
     * Resolve teacher-history filters from validated payload.
     *
     * @param array $validated
     *
     * @return array
     */
    public function resolveTeacherHistoryFilters(array $validated): array
    {
        return $this->teacherReportService->resolveTeacherHistoryFilters($validated);
    }

    /**
     * Process teacher-history report and export decision.
     *
     * @param Request $request
     *
     * @return array|BinaryFileResponse
     */
    public function processTeacherHistory(Request $request): array|BinaryFileResponse
    {
        return $this->teacherReportService->processTeacherHistory($request);
    }

    /**
     * Export teacher history as an Excel workbook.
     *
     * @param LazyCollection $cursor
     *
     * @return BinaryFileResponse
     */
    public function exportTeacherHistoryExcel(LazyCollection $cursor): BinaryFileResponse
    {
        return $this->teacherReportService->exportTeacherHistoryExcel($cursor);
    }

    /**
     * Get teacher history report data.
     *
     * @param array $filters
     * @param bool $paginate
     *
     * @return array
     */
    public function getTeacherHistory(array $filters, bool $paginate = true): array
    {
        return $this->teacherReportService->getTeacherHistory($filters, $paginate);
    }

    /**
     * Get teacher-history view configuration.
     *
     * @return array
     */
    public function getTeacherHistoryViewConfig(): array
    {
        return $this->teacherReportService->getTeacherHistoryViewConfig();
    }

    /**
     * Prepare teacher-history row for rendering/export.
     *
     * @param stdClass $row
     * @param int $index
     * @param LengthAwarePaginator|null $paginator
     *
     * @return stdClass
     */
    public function prepareTeacherHistoryRow(stdClass $row, int $index, ?LengthAwarePaginator $paginator): stdClass
    {
        return $this->teacherReportService->prepareTeacherHistoryRow($row, $index, $paginator);
    }

    /**
     * Resolve result label for teacher-history row.
     *
     * @param string|null $status
     * @param int $actualDurationMinutes
     *
     * @return string
     */
    public function resolveTeacherHistoryResultLabel(?string $status, int $actualDurationMinutes): string
    {
        return $this->teacherReportService->resolveTeacherHistoryResultLabel($status, $actualDurationMinutes);
    }

    /**
     * Resolve minute difference between two datetimes.
     *
     * @param string|null $start
     * @param string|null $end
     *
     * @return int
     */
    public function resolveDiffMinutes(?string $start, ?string $end): int
    {
        return $this->teacherReportService->resolveDiffMinutes($start, $end);
    }

    /**
     * Get teacher workload report data.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getTeacherWorkload(array $filters): array
    {
        return $this->teacherReportService->getTeacherWorkload($filters);
    }

    /**
     * Process teacher workload report and export decision.
     *
     * @param Request $request
     *
     * @return array|BinaryFileResponse
     */
    public function processTeacherWorkload(Request $request): array|BinaryFileResponse
    {
        return $this->teacherReportService->processTeacherWorkload($request);
    }

    /**
     * Export teacher workload as an Excel workbook.
     *
     * @param LazyCollection $rows
     *
     * @return BinaryFileResponse
     */
    public function exportTeacherWorkloadExcel(LazyCollection $rows): BinaryFileResponse
    {
        return $this->teacherReportService->exportTeacherWorkloadExcel($rows);
    }

    /**
     * Resolve teacher class-hours filters from validated payload.
     *
     * @param array $validated
     *
     * @return array
     */
    public function resolveTeacherClassHoursFilters(array $validated): array
    {
        return $this->teacherReportService->resolveTeacherClassHoursFilters($validated);
    }

    /**
     * Get teacher class-hours view configuration.
     *
     * @return array
     */
    public function getTeacherClassHoursViewConfig(): array
    {
        return $this->teacherReportService->getTeacherClassHoursViewConfig();
    }

    /**
     * Process teacher class-hours report and optional export.
     *
     * @param array $validatedFilters
     *
     * @return array|BinaryFileResponse
     */
    public function processTeacherClassHours(array $validatedFilters): array|BinaryFileResponse
    {
        return $this->teacherReportService->processTeacherClassHours($validatedFilters);
    }

    /**
     * Get teacher class hours report data.
     *
     * @param array $filters
     * @param bool $paginate
     *
     * @return array
     */
    public function getTeacherClassHours(array $filters, bool $paginate = true): array
    {
        return $this->teacherReportService->getTeacherClassHours($filters, $paginate);
    }

    /**
     * Prepare teacher class-hours row for rendering/export.
     *
     * @param stdClass $row
     * @param int $index
     * @param LengthAwarePaginator|null $paginator
     *
     * @return stdClass
     */
    public function prepareTeacherClassHoursRow(
        stdClass $row,
        int $index,
        ?LengthAwarePaginator $paginator
    ): stdClass {
        return $this->teacherReportService->prepareTeacherClassHoursRow($row, $index, $paginator);
    }

    /**
     * Process student-status report for the view.
     *
     * @param Request $request
     *
     * @return array|BinaryFileResponse
     */
    public function processStudentStatus(Request $request): array|BinaryFileResponse
    {
        return $this->studentReportService->processStudentStatus($request);
    }

    /**
     * Export student-status report as an Excel workbook.
     *
     * @param LazyCollection $rows
     *
     * @return BinaryFileResponse
     */
    public function exportStudentStatusExcel(LazyCollection $rows): BinaryFileResponse
    {
        return $this->studentReportService->exportStudentStatusExcel($rows);
    }

    /**
     * Get student-status report rows.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getStudentStatus(array $filters): array
    {
        return $this->studentReportService->getStudentStatus($filters);
    }

    /**
     * Process student-results report for the view.
     *
     * @param Request $request
     *
     * @return array
     */
    public function processStudentResults(Request $request): array
    {
        return $this->studentReportService->processStudentResults($request);
    }

    /**
     * Validate and resolve student-results filters from request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateAndResolveStudentResultsFilters(Request $request): array
    {
        return $this->studentReportService->validateAndResolveStudentResultsFilters($request);
    }

    /**
     * Resolve filters for student-results report.
     *
     * @param array $validated
     *
     * @return array
     */
    public function resolveStudentResultsFilters(array $validated): array
    {
        return $this->studentReportService->resolveStudentResultsFilters($validated);
    }

    /**
     * Get view configuration for student-results report.
     *
     * @return array
     */
    public function getStudentResultsViewConfig(): array
    {
        return $this->studentReportService->getStudentResultsViewConfig();
    }

    /**
     * Get student results report data.
     *
     * @param int|null $lhpId
     * @param string|null $search
     *
     * @return array
     */
    public function getStudentResults(?int $lhpId, ?string $search): array
    {
        return $this->studentReportService->getStudentResults($lhpId, $search);
    }

    /**
     * Process student progress report request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function processStudentProgress(Request $request): array
    {
        return $this->studentReportService->processStudentProgress($request);
    }

    /**
     * Get student progress report data.
     *
     * @param int|null $lhpId
     * @param string|null $search
     *
     * @return array
     */
    public function getStudentProgress(?int $lhpId, ?string $search): array
    {
        return $this->studentReportService->getStudentProgress($lhpId, $search);
    }

    /**
     * Get survey results data.
     *
     * @return array
     */
    public function getSurveyResults(): array
    {
        return $this->surveyAndEnrollmentReportService->getSurveyResults();
    }

    /**
     * Get user accounts data.
     *
     * @return array
     */
    public function getUserAccounts(): array
    {
        $d = [];
        $d['students'] = $this->safeCount('table_center_sv_lophocphan', null, 'masv', true);
        $d['teachers'] = $this->safeCount('table_giangvien');

        try {
            $d['phong_dt'] = DB::table('table_center_phong_dt')->count();
        } catch (Exception $e) {
            $d['phong_dt'] = 0;
        }

        try {
            $d['doanh_nghiep'] = DB::table('table_center_doanh_nghiep')->count();
        } catch (Exception $e) {
            $d['doanh_nghiep'] = 0;
        }

        return $d;
    }

    /**
     * Validate filters and load the homework results report.
     *
     * @param Request $request
     *
     * @return array|BinaryFileResponse
     */
    public function processHomeworkResults(Request $request): array|BinaryFileResponse
    {
        return $this->studentReportService->processHomeworkResults($request);
    }

    /**
     * Validate and load one student-class homework detail.
     *
     * @param Request $request
     *
     * @return array
     */
    public function processHomeworkResultsDetail(Request $request): array
    {
        return $this->studentReportService->processHomeworkResultsDetail($request);
    }

    /**
     * Process teacher-attendance report request.
     *
     * @param Request $request
     *
     * @return Factory|View|Application|StreamedResponse
     */
    public function processTeacherAttendance(Request $request): Factory|View|Application|StreamedResponse
    {
        $filters = $this->resolveTeacherAttendanceFilters(
            $this->validator->validateTeacherAttendanceFilters($request)
        );

        if (BaoCaoConstants::TEACHER_ATTENDANCE_EXPORT_TYPE === ($filters['export'] ?? null)) {
            return $this->streamTeacherAttendanceCsv($filters);
        }

        $loadError = null;

        try {
            $rows = $this->repository->paginateTeacherAttendance(
                $filters,
                BaoCaoConstants::TEACHER_ATTENDANCE_PER_PAGE
            );
            $rows->setCollection($this->formatTeacherAttendanceRows($rows->getCollection()));
            $summary = $this->formatTeacherAttendanceSummary(
                $this->repository->getTeacherAttendanceSummary($filters)
            );
        } catch (Exception $exception) {
            Log::error('Unable to load teacher attendance report.', [
                'message' => $exception->getMessage(),
            ]);
            $rows = new LengthAwarePaginator(
                [],
                0,
                BaoCaoConstants::TEACHER_ATTENDANCE_PER_PAGE,
                1,
                ['path' => $request->url()]
            );
            $summary = $this->formatTeacherAttendanceSummary([]);
            $loadError = BaoCaoConstants::TEACHER_ATTENDANCE_ERROR_MESSAGE;
        }

        return view('trungtam.reports.teacher_attendance', array_merge(
            [
                'rows' => $rows,
                'summary' => $summary,
                'filters' => $filters,
                'teacherOptions' => $this->buildTeacherAttendanceTeacherOptions($this->getTeachers()),
                'classOptions' => $this->buildTeacherAttendanceClassOptions($this->getClasses()),
                'loadError' => $loadError,
            ],
            $this->getTeacherAttendanceViewConfig()
        ));
    }

    /**
     * Get teacher-attendance view configuration.
     *
     * @return array
     */
    public function getTeacherAttendanceViewConfig(): array
    {
        return [
            'teacherAttendanceTitle' => BaoCaoConstants::TEACHER_ATTENDANCE_TITLE,
            'teacherAttendanceSubtitle' => BaoCaoConstants::TEACHER_ATTENDANCE_SUBTITLE,
            'teacherAttendanceExportLabel' => BaoCaoConstants::TEACHER_ATTENDANCE_EXPORT_LABEL,
            'teacherAttendanceExportType' => BaoCaoConstants::TEACHER_ATTENDANCE_EXPORT_TYPE,
            'teacherAttendanceSearchPlaceholder' => BaoCaoConstants::TEACHER_ATTENDANCE_SEARCH_PLACEHOLDER,
            'teacherAttendanceEmptyMessage' => BaoCaoConstants::TEACHER_ATTENDANCE_EMPTY_MESSAGE,
            'teacherAttendanceErrorMessage' => BaoCaoConstants::TEACHER_ATTENDANCE_ERROR_MESSAGE,
            'teacherAttendancePaginationLabel' => BaoCaoConstants::TEACHER_ATTENDANCE_PAGINATION_LABEL,
            'teacherAttendanceTableColumns' => BaoCaoConstants::TEACHER_ATTENDANCE_TABLE_COLUMNS,
        ];
    }

    /**
     * Resolve week input to date range.
     *
     * @param string $week
     *
     * @return array
     */
    private function resolveWeekRange(string $week): array
    {
        [$year, $weekNo] = explode('-W', $week);
        $start = Carbon::now()->setISODate((int)$year, (int)$weekNo)->startOfWeek(Carbon::MONDAY);

        return [$start->toDateString(), $start->copy()->endOfWeek(Carbon::SUNDAY)->toDateString()];
    }

    /**
     * Resolve class history participant result label.
     *
     * @param object $session
     *
     * @return string
     */
    private function classHistorySessionStatusLabel(object $session): string
    {
        if (($session->trang_thai ?? null) === CenterClassSessionConstants::SESSION_STATUS_LIVE || !empty($session->actual_start_at)) {
            return BaoCaoConstants::CLASS_HISTORY_RESULT_CLASS_OPENED;
        }

        if (($session->trang_thai ?? null) === CenterClassSessionConstants::SESSION_STATUS_COMPLETED) {
            return BaoCaoConstants::CLASS_HISTORY_RESULT_NOT_JOINED;
        }

        return BaoCaoConstants::CLASS_HISTORY_RESULT_CLASS_NOT_STARTED;
    }

    /**
     * Attach display_name to teacher object.
     *
     * @param object $teacher
     *
     * @return object
     */
    private function withTeacherDisplayName(object $teacher): object
    {
        $teacher->display_name = trim(($teacher->hodem ?? '') . ' ' . ($teacher->ten ?? ''));

        return $teacher;
    }

    /**
     * Get weekly teacher request report data.
     *
     * @param string|null $week
     * @param string|null $search
     * @param int|null $gvId
     *
     * @return array
     */
    public function getEnrollmentReport(?string $week, ?string $search = null, ?int $gvId = null): array
    {
        return $this->surveyAndEnrollmentReportService->getEnrollmentReport($week, $search, $gvId);
    }

    /**
     * Export enrollment report to CSV.
     *
     * @param string|null $week
     * @param string|null $search
     * @param int|null $gvId
     *
     * @return Closure
     */
    public function exportEnrollmentReportCsv(?string $week = null, ?string $search = null, ?int $gvId = null): Closure
    {
        return $this->surveyAndEnrollmentReportService->exportEnrollmentReportCsv($week, $search, $gvId);
    }

    /**
     * Get teaching hours payroll data.
     *
     * @param string|null $from
     * @param string|null $to
     * @param string|null $search
     * @param float|null $rate
     *
     * @return array
     */
    public function getTeachingHoursPayroll(?string $from, ?string $to, ?string $search, ?float $rate = 150000): array
    {
        return $this->teacherReportService->getTeachingHoursPayroll($from, $to, $search, $rate);
    }

    /**
     * Get list of classes.
     *
     * @return Collection
     */
    public function getClasses(): Collection
    {
        try {
            $userRole = (string)session('center_user_role', 'all');
            $userEmail = (string)session('email', '');
            $cacheKey = "center_report_classes_{$userRole}_{$userEmail}";

            return Cache::remember($cacheKey, 60, fn () => $this->repository->getClasses());
        } catch (Exception $e) {
            return collect();
        }
    }

    /**
     * Validate and resolve student-status filters from request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateAndResolveStudentStatusFilters(Request $request): array
    {
        return $this->studentReportService->validateAndResolveStudentStatusFilters($request);
    }

    /**
     * Resolve filters for student-status report.
     *
     * @param array $validated
     *
     * @return array
     */
    public function resolveStudentStatusFilters(array $validated): array
    {
        return $this->studentReportService->resolveStudentStatusFilters($validated);
    }

    /**
     * Get view configuration for student-status report.
     *
     * @return array
     */
    public function getStudentStatusViewConfig(): array
    {
        return $this->studentReportService->getStudentStatusViewConfig();
    }

    /**
     * Get list of teachers.
     *
     * @return Collection
     */
    public function getTeachers(): Collection
    {
        try {
            return $this->repository->getTeachers()->map(
                fn ($teacher) => $this->withTeacherDisplayName($teacher)
            );
        } catch (Exception $e) {
            return collect();
        }
    }

    /**
     * Get teachers that have online sessions for class-hours report.
     *
     * @return LazyCollection
     */
    public function getTeachersWithClassHoursSessions(): LazyCollection
    {
        try {
            return $this->repository->getTeachersWithClassHoursSessions()->map(
                fn ($teacher) => $this->withTeacherDisplayName($teacher)
            );
        } catch (Exception $e) {
            return LazyCollection::empty();
        }
    }

    /**
     * Export teacher class hours as an Excel workbook.
     *
     * @param Collection|LazyCollection $rows
     * @param object|null $teacher
     *
     * @return BinaryFileResponse
     */
    public function exportTeacherClassHoursExcel(
        Collection|LazyCollection $rows,
        ?object $teacher
    ): BinaryFileResponse {
        return $this->teacherReportService->exportTeacherClassHoursExcel($rows, $teacher);
    }

    /**
     * Process class history report and export decision.
     *
     * @param Request $request
     *
     * @return array|StreamedResponse
     */
    public function processClassHistory(Request $request): array|StreamedResponse
    {
        $filters = $this->validateAndResolveClassHistoryFilters($request);

        if ('csv' === $request->input('export')) {
            $filename = 'lich_su_hoc_truc_tuyen_' . date('Y-m-d') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename={$filename}",
            ];

            return response()->stream($this->streamExportClassHistory($filters), 200, $headers);
        }

        try {
            $summary = Cache::remember('center_class_history_summary_global', 60, function () {
                return $this->repository->getClassHistorySummary([]);
            });
        } catch (Exception $e) {
            Log::error('Class History summary calculation failed: ' . $e->getMessage(), ['exception' => $e]);
            $summary = ['total' => 0, 'students' => 0, 'teachers' => 0, 'participated' => 0];
        }

        return array_merge(
            $this->getClassHistory($filters, true, $summary),
            [
                'classes' => $this->getClasses(),
                'filters' => $filters,
                'summary' => $summary,
            ],
            $this->getClassHistoryViewConfig()
        );
    }

    /**
     * Export teaching hours payroll to CSV.
     *
     * @param mixed $rows
     * @param array $summary
     *
     * @return Closure
     */
    public function exportTeachingHoursPayrollCsv($rows, array $summary): Closure
    {
        return $this->teacherReportService->exportTeachingHoursPayrollCsv($rows, $summary);
    }

    /**
     * Get safe count for a table.
     *
     * @param string $table
     * @param Closure|null $modifier
     * @param string|null $col
     * @param bool $distinct
     *
     * @return int
     */
    private function safeCount(string $table, ?Closure $modifier = null, ?string $col = '*', bool $distinct = false): int
    {
        try {
            $q = DB::table($table);

            if ($modifier) {
                $modifier($q);
            }

            return $distinct ? $q->distinct($col)->count($col) : $q->count();
        } catch (Exception $e) {
            return 0;
        }
    }

    /**
     * Apply optional date range to a query.
     *
     * @param mixed $query
     * @param string|null $from
     * @param string|null $to
     * @param string $column
     *
     * @return void
     */
    private function applyDateRange($query, ?string $from, ?string $to, string $column = 'created_at'): void
    {
        if ($from) {
            $query->whereDate($column, '>=', $from);
        }

        if ($to) {
            $query->whereDate($column, '<=', $to);
        }
    }

    /**
     * Get SQL date format for dashboard chart grouping.
     *
     * @param string $period
     *
     * @return string
     */
    private function dashboardPeriodFormat(string $period): string
    {
        return BaoCaoConstants::PERIOD_SQL_FORMATS[$period]
            ?? BaoCaoConstants::PERIOD_SQL_FORMATS[BaoCaoConstants::PERIOD_MONTH];
    }

    /**
     * Format dashboard chart period label.
     *
     * @param string $period
     * @param string $label
     *
     * @return string
     */
    private function formatDashboardPeriodLabel(string $period, string $label): string
    {
        return match ($period) {
            BaoCaoConstants::PERIOD_DAY => Carbon::parse($label)->format('d/m/Y'),
            BaoCaoConstants::PERIOD_WEEK => 'Tuần ' . substr($label, -2) . '/' . substr($label, 0, 4),
            BaoCaoConstants::PERIOD_YEAR => 'Năm ' . $label,
            default => 'Tháng ' . Carbon::createFromFormat('Y-m', $label)->format('m/Y'),
        };
    }

    /**
     * Ensure dashboard teacher stats always include all statuses.
     *
     * @param array $teacherStats
     *
     * @return array
     */
    private function normalizeTeacherStats(array $teacherStats): array
    {
        return array_replace(CenterTeacherConstants::DEFAULT_STATUS_COUNTS, $teacherStats);
    }

    /**
     * Get user account statistics.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getUserAccountsStats(array $filters): array
    {
        return $this->repository->getUserAccountsStats($filters);
    }

    /**
     * Process user-accounts report and export decision.
     *
     * @param array $filters
     *
     * @return array|BinaryFileResponse
     */
    public function processUserAccounts(array $filters): array|BinaryFileResponse
    {
        $stats = $this->repository->getUserAccountsStats($filters);

        if (BaoCaoConstants::USER_ACCOUNTS_EXPORT_TYPE === ($filters['export'] ?? null)) {
            set_time_limit(0);
            $filename = BaoCaoConstants::USER_ACCOUNTS_EXPORT_FILENAME_PREFIX . date('Y-m-d') . '.xlsx';

            return Excel::download(
                new UserAccountsExport(
                    $stats['exportRows'],
                    $filters['period'] ?? BaoCaoConstants::USER_ACCOUNTS_DEFAULT_PERIOD
                ),
                $filename
            );
        }

        unset($stats['exportRows']);

        return $stats;
    }

    /**
     * Get AI insights alert statistics and paginated alert records.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getAiAlerts(array $filters): array
    {
        return $this->repository->getAiAlertsData($filters);
    }

    /**
     * Update AI alert status.
     *
     * @param array $payload
     *
     * @return array
     */
    public function updateAiAlertStatus(array $payload): array
    {
        $id = (int)$payload['id'];
        $action = $payload['action'];

        $success = $this->repository->updateAiAlertStatus($id, $action);

        return [
            'success' => $success,
            'message' => $success ? 'Cập nhật trạng thái cảnh báo thành công.' : 'Không thể cập nhật trạng thái cảnh báo.',
        ];
    }

    /**
     * Validate survey-results report filters.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateAndResolveSurveyResultsFilters(Request $request): array
    {
        return $this->surveyAndEnrollmentReportService->validateAndResolveSurveyResultsFilters($request);
    }

    /**
     * Get survey results data with total count and pagination.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getSurveyResultsData(array $filters = []): array
    {
        return $this->surveyAndEnrollmentReportService->getSurveyResultsData($filters);
    }

    /**
     * Get CSV export data for survey results.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getSurveyExportData(array $filters = []): array
    {
        return $this->surveyAndEnrollmentReportService->getSurveyExportData($filters);
    }

    /**
     * Map a single survey DB row to CSV export array.
     *
     * @param object $row
     *
     * @return array
     */
    public function mapSurveyExportRow(object $row): array
    {
        return $this->surveyAndEnrollmentReportService->mapSurveyExportRow($row);
    }

    /**
     * Get sessions for a teacher class in attendance report.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getTeacherAttendanceSessions(Request $request): array
    {
        $validated = $this->validator->validateTeacherAttendanceSessions($request);
        $teacherId = (int)$validated['gv_id'];
        $classId = (int)$validated['center_lhp_id'];
        $from = $validated['from'] ?? null;
        $to = $validated['to'] ?? null;

        $sessions = $this->repository->getSessionsForTeacherClass($teacherId, $classId, $from, $to);

        $teacher = DB::table('table_giangvien')->where('id', $teacherId)->first();
        $class = DB::table('table_center_lophocphan')->where('id', $classId)->first();

        $teacherName = $teacher
            ? trim(((string)($teacher->hodem ?? '')) . ' ' . ((string)($teacher->ten ?? '')))
            : 'Giảng viên';
        $className = $class ? (string)($class->ten_lop ?? '') : 'Lớp học';

        return [
            'success' => true,
            'teacher' => [
                'id' => $teacherId,
                'name' => $teacherName,
                'code' => $teacher->ma_gv ?? '',
            ],
            'class' => [
                'id' => $classId,
                'name' => $className,
                'code' => $class->ma_lop ?? '',
            ],
            'sessions' => $sessions->map(function (object $s): array {
                $statusMap = [
                    CenterClassSessionConstants::SESSION_STATUS_PENDING => 'Chưa học',
                    CenterClassSessionConstants::SESSION_STATUS_LIVE => 'Đang học',
                    CenterClassSessionConstants::SESSION_STATUS_COMPLETED => 'Đã học',
                    CenterClassSessionConstants::SESSION_STATUS_COMPLETED_LEGACY => 'Đã học',
                    CenterClassSessionConstants::SESSION_STATUS_ENDED_LEGACY => 'Đã học',
                    CenterClassSessionConstants::SESSION_STATUS_CANCELLED => 'Đã hủy',
                    CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY => 'Đã hủy',
                ];
                $status = (string)($s->trang_thai ?? '');

                return [
                    'id' => (int)$s->id,
                    'ngay_hoc' => (string)($s->ngay_hoc ?? ''),
                    'ngay_hoc_formatted' => $s->ngay_hoc ? Carbon::parse($s->ngay_hoc)->format('d/m/Y') : '',
                    'gio_bat_dau' => substr((string)($s->gio_bat_dau ?? ''), 0, 5),
                    'gio_ket_thuc' => substr((string)($s->gio_ket_thuc ?? ''), 0, 5),
                    'trang_thai' => $status,
                    'trang_thai_label' => $statusMap[$status] ?? $status,
                    'so_buoi_tinh_cong' => (float)($s->so_buoi_tinh_cong ?? 1.00),
                    'ghi_chu_cham_cong' => (string)($s->ghi_chu_cham_cong ?? ''),
                    'dieu_chinh_at' => $s->dieu_chinh_at ? Carbon::parse($s->dieu_chinh_at)->format('d/m/Y H:i') : null,
                ];
            })->values()->all(),
        ];
    }

    /**
     * Adjust teacher attendance session count.
     *
     * @param Request $request
     *
     * @return array
     */
    public function adjustTeacherAttendance(Request $request): array
    {
        $validated = $this->validator->validateTeacherAttendanceAdjustment($request);
        $sessionId = (int)$validated['session_id'];
        $teacherId = (int)$validated['gv_id'];
        $classId = (int)$validated['center_lhp_id'];
        $soBuoi = (float)$validated['so_buoi_dieu_chinh'];
        $lyDo = !empty($validated['ly_do']) ? trim((string)$validated['ly_do']) : null;
        $userId = session('idadmin') ? (int)session('idadmin') : null;

        $updated = $this->repository->updateSessionAttendanceAdjustment(
            $sessionId,
            $teacherId,
            $classId,
            $soBuoi,
            $lyDo,
            $userId
        );

        if (!$updated) {
            return [
                'success' => false,
                'message' => 'Không tìm thấy buổi học để điều chỉnh.',
            ];
        }

        return [
            'success' => true,
            'message' => 'Đã cập nhật số buổi tính công thành công.',
            'session_id' => $sessionId,
            'so_buoi_dieu_chinh' => $soBuoi,
            'ghi_chu_cham_cong' => $lyDo,
        ];
    }

    /**
     * Get global salary rates.
     *
     * @return array
     */
    public function getGlobalSalaryRates(): array
    {
        return [
            'success' => true,
            'rates' => $this->repository->getGlobalSalaryRates(),
        ];
    }

    /**
     * Update global salary rates.
     *
     * @param Request $request
     *
     * @return array
     */
    public function updateGlobalSalaryRates(Request $request): array
    {
        $validated = $this->validator->validateGlobalSalaryRates($request);
        $jlptRate = (float)$validated['salary_rate_jlpt'];
        $kaiwaRate = (float)$validated['salary_rate_kaiwa'];
        $syncAll = !empty($validated['sync_all_teachers']);

        $this->repository->updateGlobalSalaryRates($jlptRate, $kaiwaRate, $syncAll);

        return [
            'success' => true,
            'message' => 'Cập nhật cấu hình đơn giá chung thành công.' . ($syncAll ? ' Đã đồng bộ cho tất cả giảng viên.' : ''),
            'rates' => [
                'salary_rate_jlpt' => $jlptRate,
                'salary_rate_kaiwa' => $kaiwaRate,
            ],
        ];
    }

    /**
     * Prepare class assignment teacher row for display.
     *
     * @param stdClass $row
     *
     * @return stdClass
     */
    private function prepareClassAssignmentTeacherRow(stdClass $row): stdClass
    {
        $row->teacher_name = trim((string)($row->hodem ?? '') . ' ' . (string)($row->ten ?? ''));
        $row->ma_gv_display = $this->displayClassAssignmentValue($row->ma_gv ?? null);
        $row->email_display = $this->displayClassAssignmentValue($row->email ?? null);

        return $row;
    }

    /**
     * Prepare class assignment student row for display.
     *
     * @param stdClass $row
     *
     * @return stdClass
     */
    private function prepareClassAssignmentStudentRow(stdClass $row): stdClass
    {
        $reasonKey = (string)($row->reason_key ?? '');
        $row->student_name = trim((string)($row->student_name ?? ''));
        $row->masv_display = $this->displayClassAssignmentValue($row->masv ?? null);
        $row->course_name_display = $this->displayClassAssignmentValue($row->course_name ?? null);
        $row->class_name_display = $this->displayClassAssignmentValue($row->class_name ?? null);
        $row->reason_label = BaoCaoConstants::CLASS_ASSIGNMENT_STUDENT_REASON_LABELS[$reasonKey]
            ?? BaoCaoConstants::CLASS_ASSIGNMENT_EMPTY_VALUE;
        $row->waiting_since_display = $this->formatClassAssignmentDate($row->waiting_since ?? null);

        return $row;
    }

    /**
     * Format class assignment date for display.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function formatClassAssignmentDate(mixed $value): string
    {
        $date = trim((string)$value);

        if ('' === $date || str_starts_with($date, '0000-00-00')) {
            return BaoCaoConstants::CLASS_ASSIGNMENT_EMPTY_VALUE;
        }

        return Carbon::parse($date)->format('d/m/Y');
    }

    /**
     * Display a class assignment cell value or placeholder.
     *
     * @param mixed $value
     *
     * @return string
     */
    private function displayClassAssignmentValue(mixed $value): string
    {
        $text = trim((string)$value);

        return '' === $text ? BaoCaoConstants::CLASS_ASSIGNMENT_EMPTY_VALUE : $text;
    }

    /**
     * Check if a target string matches search query case-insensitively and accent-insensitively.
     *
     * @param string $target
     * @param string $query
     *
     * @return bool
     */
    private function matchesClassAssignmentSearch(string $target, string $query): bool
    {
        if ('' === $query) {
            return true;
        }

        if (false !== mb_stripos($target, $query)) {
            return true;
        }

        return false !== mb_stripos($this->stripVietnameseAccents($target), $this->stripVietnameseAccents($query));
    }

    /**
     * Strip Vietnamese diacritics / accents for search matching.
     *
     * @param string $str
     *
     * @return string
     */
    private function stripVietnameseAccents(string $str): string
    {
        $str = mb_strtolower($str, 'UTF-8');

        if (class_exists('Normalizer')) {
            $str = \Normalizer::normalize($str, \Normalizer::FORM_C);
        }

        $accents = [
            'à', 'á', 'ạ', 'ả', 'ã', 'â', 'ầ', 'ấ', 'ậ', 'ẩ', 'ẫ', 'ă', 'ằ', 'ắ', 'ặ', 'ẳ', 'ẵ',
            'è', 'é', 'ẹ', 'ẻ', 'ẽ', 'ê', 'ề', 'ế', 'ệ', 'ể', 'ễ',
            'ì', 'í', 'ị', 'ỉ', 'ĩ',
            'ò', 'ó', 'ọ', 'ỏ', 'õ', 'ô', 'ồ', 'ố', 'ộ', 'ổ', 'ỗ', 'ơ', 'ờ', 'ớ', 'ợ', 'ở', 'ỡ',
            'ù', 'ú', 'ụ', 'ủ', 'ũ', 'ư', 'ừ', 'ứ', 'ự', 'ử', 'ữ',
            'ỳ', 'ý', 'ỵ', 'ỷ', 'ỹ',
            'đ',
        ];
        $replacements = [
            'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a', 'a',
            'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e', 'e',
            'i', 'i', 'i', 'i', 'i',
            'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o', 'o',
            'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u', 'u',
            'y', 'y', 'y', 'y', 'y',
            'd',
        ];

        return str_replace($accents, $replacements, $str);
    }

    /**
     * Aggregate raw attendance logs for a set of sessions and students.
     *
     * @param Collection $logs
     *
     * @return array
     */
    private function aggregateClassHistoryAttendanceLogs(Collection $logs): array
    {
        $summary = [];

        foreach ($logs as $log) {
            $key = $log->online_session_id . '|' . $log->masv;
            $joinedAt = $log->joined_at ? Carbon::parse($log->joined_at) : null;
            $leftAt = $log->left_at ? Carbon::parse($log->left_at) : null;
            $durationSeconds = (int)($log->duration_seconds ?? 0);

            if ($joinedAt && !$leftAt) {
                $durationSeconds += max(0, $joinedAt->diffInSeconds(now()));
            }

            if (!isset($summary[$key])) {
                $summary[$key] = [
                    'joined_at' => $joinedAt,
                    'left_at' => $leftAt,
                    'duration_seconds' => $durationSeconds,
                ];
                continue;
            }

            if ($joinedAt && (!$summary[$key]['joined_at'] || $joinedAt->lt($summary[$key]['joined_at']))) {
                $summary[$key]['joined_at'] = $joinedAt;
            }

            if ($leftAt && (!$summary[$key]['left_at'] || $leftAt->gt($summary[$key]['left_at']))) {
                $summary[$key]['left_at'] = $leftAt;
            }

            $summary[$key]['duration_seconds'] += $durationSeconds;
        }

        return $summary;
    }

    /**
     * Stream class history to CSV using database lazy collection and chunked processing.
     *
     * @param array $filters
    /**
     * Export class history to CSV via streaming closure.
     *
     * @param array $filters
     *
     * @return Closure
     */
    private function streamExportClassHistory(array $filters): Closure
    {
        return function () use ($filters) {
            $f = fopen('php://output', 'w');
            fprintf($f, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($f, [
                'ID lớp',
                'Thời gian',
                'Ca học',
                'Lớp',
                'Quyền',
                'Tài khoản',
                'Email',
                'Vào lớp',
                'Giờ vào',
                'Giờ ra',
                'Thời gian tham gia',
                'Kết quả học',
                'Kết quả buổi học',
            ]);

            $sessions = $this->repository->getClassHistorySessions($filters, false);
            $formattedSessions = $this->formatClassHistorySessions($sessions, $filters);

            foreach ($formattedSessions as $s) {
                foreach ($s->participants as $p) {
                    fputcsv($f, [
                        $s->center_lhp_id,
                        $s->class_date,
                        $s->session_slot,
                        $s->class_name,
                        $p->role,
                        $p->account_name,
                        $p->email ?: $p->code,
                        $p->attendance_status,
                        $p->joined_at,
                        $p->left_at,
                        $p->duration_label,
                        $p->learning_result,
                        $p->session_result,
                    ]);
                }
            }

            fclose($f);
        };
    }

    /**
     * Format sessions and participants for class history report.
     *
     * @param Collection $sessions
     * @param array $filters
     *
     * @return Collection
     */
    private function formatClassHistorySessions(Collection $sessions, array $filters): Collection
    {
        return $this->classHistoryFormatterService->formatClassHistorySessions($sessions, $filters);
    }

    /**
     * Format class history flat database rows into presentation-friendly structures.
     *
     * @param Collection $items
     * @param array $attendanceSummary
     * @param array $filters
     *
     * @return Collection
     */
    private function formatClassHistoryRows(Collection $items, array $attendanceSummary, array $filters): Collection
    {
        return $this->classHistoryFormatterService->formatClassHistoryRows($items, $attendanceSummary, $filters);
    }

    /**
     * Normalize teacher-attendance filters.
     *
     * @param array $validated
     *
     * @return array
     */
    private function resolveTeacherAttendanceFilters(array $validated): array
    {
        return $this->teacherAttendanceReportService->resolveTeacherAttendanceFilters($validated);
    }

    /**
     * Format teacher-attendance rows for display and export.
     *
     * @param Collection $rows
     *
     * @return Collection
     */
    private function formatTeacherAttendanceRows(Collection $rows): Collection
    {
        return $this->teacherAttendanceReportService->formatTeacherAttendanceRows($rows);
    }

    /**
     * Format teacher-attendance summary cards.
     *
     * @param array $summary
     *
     * @return array
     */
    private function formatTeacherAttendanceSummary(array $summary): array
    {
        return $this->teacherAttendanceReportService->formatTeacherAttendanceSummary($summary);
    }

    /**
     * Build teacher select options for teacher-attendance report.
     *
     * @param Collection $teachers
     *
     * @return array
     */
    private function buildTeacherAttendanceTeacherOptions(Collection $teachers): array
    {
        return $this->teacherAttendanceReportService->buildTeacherAttendanceTeacherOptions($teachers);
    }

    /**
     * Build class select options for teacher-attendance report.
     *
     * @param Collection $classes
     *
     * @return array
     */
    private function buildTeacherAttendanceClassOptions(Collection $classes): array
    {
        return $this->teacherAttendanceReportService->buildTeacherAttendanceClassOptions($classes);
    }

    /**
     * Stream teacher-attendance report as CSV.
     *
     * @param array $filters
     *
     * @return StreamedResponse
     */
    private function streamTeacherAttendanceCsv(array $filters): StreamedResponse
    {
        return $this->teacherAttendanceReportService->streamTeacherAttendanceCsv($filters);
    }
}
