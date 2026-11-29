<?php

namespace App\Controller\Center;

use App\Controller\Base\AbstractAdminController;
use App\Constants\BaoCaoConstants;
use App\Handler\Center\BaoCaoHandler;
use App\Handler\Center\GiangVien\TeacherAssessmentReportHandler;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Carbon\Carbon;
use App\Validators\Request\BaoCaoValidator;

class BaoCaoController extends AbstractAdminController
{
    /**
     * @param BaoCaoHandler $handler
     * @param BaoCaoValidator $validator
     */
    public function __construct(
        private readonly BaoCaoHandler $handler,
        private readonly BaoCaoValidator $validator,
        private readonly TeacherAssessmentReportHandler $assessmentReportHandler
    ) {
        parent::__construct();
    }

    /**
     * Get dashboard overview data.
     *
     * @param Request $r
     *
     * @return Factory|View|Application
     */
    public function dashboard(Request $r): Factory|View|Application
    {
        $filters = $this->handler->resolveDashboardFilters($r);
        $data = $this->handler->getDashboardData($filters);
        $classes = $this->handler->getClasses();

        return view('trungtam.reports.dashboard', compact('data', 'classes', 'filters'));
    }

    /**
     * Get class history report.
     *
     * @param Request $r
     *
     * @return Factory|View|Application|StreamedResponse
     */
    public function classHistory(Request $r): Factory|View|Application|StreamedResponse
    {
        $result = $this->handler->processClassHistory($r);

        if ($result instanceof StreamedResponse) {
            return $result;
        }

        return view('trungtam.reports.class_history', $result);
    }

    /**
     * Show question-level results of one class assessment, scoped to JLPT or Kaiwa classes.
     *
     * @param Request $request
     *
     * @return View
     */
    public function assessmentReport(Request $request): View
    {
        return view('trungtam.giangvien.assessment_report', array_merge(
            $this->assessmentReportHandler->getPageData(
                true,
                [],
                $request->query(),
                TeacherAssessmentReportHandler::ADMIN_ROUTE,
                true
            ),
            [
                'reportLayout' => 'trungtam.center_admin_master',
                'exportRoute' => TeacherAssessmentReportHandler::ADMIN_ROUTE . '.export',
            ]
        ));
    }

    /**
     * Export the JLPT or Kaiwa assessment report.
     *
     * @param Request $request
     *
     * @return BinaryFileResponse
     */
    public function exportAssessmentReport(Request $request): BinaryFileResponse
    {
        return $this->assessmentReportHandler->download(true, [], $request->query(), true);
    }

    /**
     * Get session status report.
     *
     * @param Request $r
     *
     * @return Factory|View|Application
     */
    public function sessionStatus(Request $r): Factory|View|Application
    {
        return view(
            'trungtam.reports.session_status',
            $this->handler->processSessionStatus($r)
        );
    }

    /**
     * Get teacher history report.
     *
     * @param Request $r
     *
     * @return Factory|View|Application|BinaryFileResponse
     */
    public function teacherHistory(Request $r): Factory|View|Application|BinaryFileResponse
    {
        $result = $this->handler->processTeacherHistory($r);

        if ($result instanceof BinaryFileResponse) {
            return $result;
        }

        return view('trungtam.reports.teacher_history', $result);
    }

    /**
     * Get teaching hours payroll report.
     *
     * @param Request $r
     *
     * @return Factory|View|Application|StreamedResponse
     */
    public function gioGiangGV(Request $r): Factory|View|Application|StreamedResponse
    {
        $f = $this->filters($r);
        $rate = $r->input('rate') ? (float)$r->input('rate') : 150000;
        $result = $this->handler->getTeachingHoursPayroll($f['from'], $f['to'], $f['search'], $rate);

        if ('csv' === $r->input('export')) {
            $filename = 'gio_giang_gv_' . date('Y-m-d') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename={$filename}",
            ];
            $callback = $this->handler->exportTeachingHoursPayrollCsv($result['rows'], $result['summary']);

            return response()->stream($callback, 200, $headers);
        }

        return view('trungtam.reports.gio_giang_gv', array_merge($result, ['filters' => $f]));
    }

    /**
     * Get teacher workload report.
     *
     * @param Request $r
     *
     * @return Factory|View|Application|BinaryFileResponse
     */
    public function teacherWorkload(Request $r): Factory|View|Application|BinaryFileResponse
    {
        $result = $this->handler->processTeacherWorkload($r);

        if ($result instanceof BinaryFileResponse) {
            return $result;
        }

        return view('trungtam.reports.teacher_workload', $result);
    }

    /**
     * Get teacher class hours report.
     *
     * @param Request $r
     *
     * @return Factory|View|Application|BinaryFileResponse
     */
    public function teacherClassHours(Request $r): Factory|View|Application|BinaryFileResponse
    {
        $filters = $this->validator->validateTeacherClassHoursFilters($r);
        $result = $this->handler->processTeacherClassHours($filters);

        if ($result instanceof BinaryFileResponse) {
            return $result;
        }

        return view(BaoCaoConstants::TEACHER_CLASS_HOURS_VIEW, $result);
    }

    /**
     * Get student status report.
     *
     * @param Request $r
     *
     * @return Factory|View|Application|BinaryFileResponse
     */
    public function studentStatus(Request $r): Factory|View|Application|BinaryFileResponse
    {
        $result = $this->handler->processStudentStatus($r);

        if ($result instanceof BinaryFileResponse) {
            return $result;
        }

        return view(BaoCaoConstants::STUDENT_STATUS_VIEW, $result);
    }

    /**
     * Get student results report.
     *
     * @param Request $r
     *
     * @return Factory|View|Application
     */
    public function studentResults(Request $r): Factory|View|Application
    {
        $result = $this->handler->processStudentResults($r);

        return view(BaoCaoConstants::STUDENT_RESULTS_VIEW, $result);
    }

    /**
     * Get student progress report.
     *
     * @param Request $r
     *
     * @return Factory|View|Application
     */
    public function studentProgress(Request $r): Factory|View|Application
    {
        $result = $this->handler->processStudentProgress($r);

        return view(BaoCaoConstants::STUDENT_PROGRESS_VIEW, $result);
    }

    /**
     * Get student history report.
     *
     * @param Request $r
     *
     * @return Factory|View|Application|BinaryFileResponse
     */
    public function studentHistory(Request $r): Factory|View|Application|BinaryFileResponse
    {
        $filters = $this->handler->resolveStudentHistoryFilters($r);

        if (BaoCaoConstants::STUDENT_HISTORY_EXPORT_TYPE === $r->input('export')) {
            $filenameParts = ['lich-su-hoc-tap'];

            if (!empty($filters['masv'])) {
                $filenameParts[] = Str::slug((string)$filters['masv']);
            }

            if (!empty($filters['lhp_id'])) {
                $filenameParts[] = 'lop-' . (int)$filters['lhp_id'];
            }

            $filenameParts[] = date('Y-m-d');
            $filename = implode('_', $filenameParts) . '.xlsx';

            return $this->handler->exportStudentHistoryExcel($filters, $filename);
        }

        $result = $this->handler->getStudentHistoryReport($filters);

        return view('trungtam.reports.student_history', array_merge($result, ['filters' => $filters]));
    }

    /**
     * Show paginated learning history for one class.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return Factory|View|Application
     */
    public function studentHistoryClass(Request $request, int $classId): Factory|View|Application
    {
        $filters = $this->handler->resolveStudentHistoryClassFilters($request);
        $result = $this->handler->getStudentHistoryClassReport($classId, $filters);

        return view('trungtam.reports.student_history_class', $result);
    }

    /**
     * Search students for the learning-history report selector.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function searchStudentHistoryStudents(Request $request): JsonResponse
    {
        $validated = $this->handler->validateStudentHistoryStudentSelector($request);
        $students = $this->handler->searchStudentHistoryStudents($validated['q'] ?? null);

        return response()->json([
            'data' => $students->map(function (object $student): array {
                $name = trim((string)($student->ho_ten ?? '')) ?: 'Chưa có tên';

                return [
                    'id' => $student->masv,
                    'text' => $student->masv . ' - ' . $name,
                ];
            })->values(),
        ]);
    }

    /**
     * Get enrolled classes for the learning-history report selector.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function searchStudentHistoryClasses(Request $request): JsonResponse
    {
        $validated = $this->handler->validateStudentHistoryClassSelector($request);
        $classes = $this->handler->getStudentHistoryClasses($validated['masv'] ?? null);

        return response()->json([
            'data' => $classes->map(function (object $class): array {
                return [
                    'id' => $class->id,
                    'text' => $class->ten_lop,
                ];
            })->values(),
        ]);
    }

    /**
     * Get content types for the selected learning-history class.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function getStudentHistoryLessonTypes(Request $request): JsonResponse
    {
        $validated = $this->handler->validateStudentHistoryLessonTypes($request);
        $lessonTypes = $this->handler->getStudentHistoryLessonTypes(
            isset($validated['lhp_id']) ? (int)$validated['lhp_id'] : null
        );

        return response()->json([
            'data' => $lessonTypes->map(function (string $lessonType): array {
                return [
                    'id' => $lessonType,
                    'text' => $lessonType,
                ];
            })->values(),
        ]);
    }

    /**
     * Get survey results.
     *
     * @param Request $r
     *
     * @return Factory|View|Application|StreamedResponse
     */
    public function surveyResults(Request $r): Factory|View|Application|StreamedResponse
    {
        $filters = $this->handler->validateAndResolveSurveyResultsFilters($r);

        if ('csv' === ($filters['export'] ?? null)) {
            $export = $this->handler->getSurveyExportData($filters);

            return $this->streamSurveyCsvResponse(
                $export['filename'],
                $export['headers'],
                $export['cursor']
            );
        }

        $data = $this->handler->getSurveyResultsData($filters);

        return view('trungtam.reports.survey_results', $data);
    }

    /**
     * Get homework results.
     *
     * @param Request $r
     *
     * @return Factory|View|Application|BinaryFileResponse
     */
    public function homeworkResults(Request $r): Factory|View|Application|BinaryFileResponse
    {
        $result = $this->handler->processHomeworkResults($r);

        if ($result instanceof BinaryFileResponse) {
            return $result;
        }

        return view('trungtam.reports.homework_results', $result);
    }

    /**
     * Get one student-class homework report detail.
     *
     * @param Request $r
     *
     * @return Factory|View|Application
     */
    public function homeworkResultsDetail(Request $r): Factory|View|Application
    {
        return view('trungtam.reports.partials.homework_results_detail', $this->handler->processHomeworkResultsDetail($r));
    }

    /**
     * Get teacher attendance report.
     *
     * @param Request $r
     *
     * @return Factory|View|Application|StreamedResponse
     */
    public function teacherAttendance(Request $r): Factory|View|Application|StreamedResponse
    {
        return $this->handler->processTeacherAttendance($r);
    }

    /**
     * Get sessions of a teacher class for attendance adjustment.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function teacherAttendanceSessions(Request $request): JsonResponse
    {
        return response()->json($this->handler->getTeacherAttendanceSessions($request));
    }

    /**
     * Adjust teacher attendance session count.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function adjustTeacherAttendance(Request $request): JsonResponse
    {
        $result = $this->handler->adjustTeacherAttendance($request);

        return response()->json($result, ($result['success'] ?? false) ? 200 : 422);
    }

    /**
     * Get global salary rates for teacher attendance.
     *
     * @return JsonResponse
     */
    public function getGlobalSalaryRates(): JsonResponse
    {
        return response()->json($this->handler->getGlobalSalaryRates());
    }

    /**
     * Update global salary rates.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function updateGlobalSalaryRates(Request $request): JsonResponse
    {
        $result = $this->handler->updateGlobalSalaryRates($request);

        return response()->json($result, ($result['success'] ?? false) ? 200 : 422);
    }


    /**
     * Get enrollment report.
     *
     * @param Request $r
     *
     * @return Factory|View|Application|StreamedResponse
     */
    public function enrollmentReport(Request $r): Factory|View|Application|StreamedResponse
    {
        $f = $this->validator->validateEnrollmentReportFilters($r);
        $f['week'] = !empty($f['week']) ? $f['week'] : Carbon::now()->toDateString();
        $f['search'] = $f['search'] ?? null;
        $f['gv_id'] = isset($f['gv_id']) && (int)$f['gv_id'] > 0 ? (int)$f['gv_id'] : null;

        if (!empty($f['export'])) {
            $filename = BaoCaoConstants::ENROLLMENT_EXPORT_FILENAME_PREFIX . date('Y-m-d') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename={$filename}",
            ];
            $callback = $this->handler->exportEnrollmentReportCsv($f['week'], $f['search'], $f['gv_id']);

            return response()->stream($callback, 200, $headers);
        }

        $result = $this->handler->getEnrollmentReport($f['week'], $f['search'], $f['gv_id']);
        $teachers = $this->handler->getTeachers();

        return view('trungtam.reports.enrollment', array_merge($result, compact('teachers'), ['filters' => $f]));
    }

    /**
     * Get AI alerts.
     *
     * @param Request $r
     *
     * @return Factory|View|Application|JsonResponse
     */
    public function aiAlerts(Request $r): Factory|View|Application|JsonResponse
    {
        $validated = $this->validator->validateAiAlertsFilters($r);
        $data = $this->handler->getAiAlerts($validated);

        if ($r->wantsJson()) {
            return response()->json(array_merge(['success' => true], $data));
        }

        return view(BaoCaoConstants::AI_INSIGHTS_VIEW, $data);
    }

    /**
     * Update status of an AI alert.
     *
     * @param Request $r
     *
     * @return JsonResponse
     */
    public function updateAiAlertStatus(Request $r): JsonResponse
    {
        $validated = $this->validator->validateAiAlertAction($r);
        $result = $this->handler->updateAiAlertStatus($validated);

        return response()->json($result, $result['success'] ? 200 : 400);
    }

    /**
     * Báo cáo Tài khoản người dùng
     *
     * @param Request $request
     *
     * @return Factory|View|Application|JsonResponse|BinaryFileResponse
     */
    public function userAccounts(Request $request): Factory|View|Application|JsonResponse|BinaryFileResponse
    {
        $validated = $this->validator->validateUserAccountsFilters($request);
        $stats = $this->handler->processUserAccounts($validated);

        if ($stats instanceof BinaryFileResponse) {
            return $stats;
        }

        if ($request->wantsJson()) {
            return response()->json(array_merge([
                'success' => true,
                'filters' => $validated,
                'summary' => $stats['summary'],
                'chartData' => $stats['chart'],
                'tableData' => $stats['table'],
            ], $stats));
        }

        return view(BaoCaoConstants::USER_ACCOUNTS_VIEW, array_merge([
            'filters' => $validated,
            'summary' => $stats['summary'],
            'chartData' => $stats['chart'],
            'tableData' => $stats['table'],
        ], $stats));
    }

    /**
     * Get class assignment status report.
     *
     * @param Request $request
     *
     * @return Factory|View|Application
     */
    public function classAssignmentStatus(Request $request): Factory|View|Application
    {
        $filters = $this->handler->validateAndResolveClassAssignmentStatusFilters($request);
        $reportData = $this->handler->getClassAssignmentStatusData($filters);
        $viewConfig = $this->handler->getClassAssignmentStatusViewConfig();

        return view('trungtam.reports.class_assignment_status', array_merge(
            compact('filters'),
            $reportData,
            $viewConfig
        ));
    }

    /**
     * Extract filter parameters from request.
     *
     * @param Request $r
     *
     * @return array
     */
    private function filters(Request $r): array
    {
        return [
            'from' => $r->input('from'),
            'to' => $r->input('to'),
            'search' => $r->input('search'),
            'lhp_id' => $r->input('lhp_id') ? (int)$r->input('lhp_id') : null,
            'gv_id' => $r->input('gv_id') ? (int)$r->input('gv_id') : null,
            'trang_thai' => $r->input('trang_thai'),
            'ket_qua' => $r->input('ket_qua'),
            'platform' => $r->input('platform'),
            'sort_order' => in_array($r->input('sort_order'), ['oldest', 'latest'], true) ? $r->input('sort_order') : 'latest',
        ];
    }

    /**
     * Stream CSV file response using a database cursor.
     *
     * @param string $filename
     * @param array $headers
     * @param iterable $cursor
     *
     * @return StreamedResponse
     */
    private function streamSurveyCsvResponse(string $filename, array $headers, iterable $cursor): StreamedResponse
    {
        $callback = function () use ($headers, $cursor) {
            $file = fopen('php://output', 'w');

            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, $headers);

            foreach ($cursor as $row) {
                fputcsv($file, $this->handler->mapSurveyExportRow($row));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
