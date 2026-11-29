<?php

namespace App\Validators\Request;

use App\Common\Constant;
use App\Constants\BaoCaoConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterSurveyConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BaoCaoValidator
{
    /**
     * Validate homework results report filters.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateHomeworkResultsFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'lhp_id' => ['nullable', 'integer', 'min:1'],
            'search' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'in:' . implode(',', BaoCaoConstants::HOMEWORK_REPORT_SORT_OPTIONS)],
            'page_length' => ['nullable', 'in:' . implode(',', BaoCaoConstants::HOMEWORK_REPORT_PAGE_LENGTHS)],
            'page' => ['nullable', 'integer', 'min:1'],
            'export' => ['nullable', 'in:' . BaoCaoConstants::HOMEWORK_REPORT_EXPORT_TYPE],
        ])->validate();
    }

    /**
     * Validate the student and class used by the homework report detail.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateHomeworkResultsDetail(Request $request): array
    {
        return Validator::make($request->all(), [
            'masv' => ['required', 'string', 'max:30'],
            'lhp_id' => ['required', 'integer', 'min:1'],
        ])->validate();
    }

    /**
     * Validate learning-history report filter payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateStudentHistoryFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'masv' => ['nullable', 'string', 'max:20'],
            'lhp_id' => ['nullable', 'integer', 'min:1'],
            'gv_id' => ['nullable', 'integer', 'min:1'],
            'lesson_type' => ['nullable', 'string', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
            'export' => ['nullable', 'in:' . BaoCaoConstants::STUDENT_HISTORY_EXPORT_TYPE],
        ], [
            'from.date' => 'Từ ngày không đúng định dạng ngày.',
            'to.date' => 'Đến ngày không đúng định dạng ngày.',
            'to.after_or_equal' => 'Đến ngày phải lớn hơn hoặc bằng từ ngày.',
            'masv.string' => 'Mã học viên không hợp lệ.',
            'masv.max' => 'Mã học viên không được vượt quá 20 ký tự.',
            'lhp_id.integer' => 'Lớp học đã chọn không hợp lệ.',
            'lhp_id.min' => 'Lớp học đã chọn không hợp lệ.',
            'gv_id.integer' => 'Giảng viên đã chọn không hợp lệ.',
            'gv_id.min' => 'Giảng viên đã chọn không hợp lệ.',
            'lesson_type.string' => 'Loại nội dung không hợp lệ.',
            'lesson_type.max' => 'Loại nội dung không được vượt quá 100 ký tự.',
            'page.integer' => 'Trang dữ liệu không hợp lệ.',
            'page.min' => 'Trang dữ liệu phải lớn hơn hoặc bằng 1.',
            'export.in' => 'Định dạng xuất báo cáo không hợp lệ.',
        ])->validate();
    }

    /**
     * Validate a student code used to request learning-history class options.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateStudentHistoryClassSelector(Request $request): array
    {
        return Validator::make($request->all(), [
            'masv' => ['nullable', 'string', 'max:20'],
        ], [
            'masv.string' => 'Mã học viên không hợp lệ.',
            'masv.max' => 'Mã học viên không được vượt quá 20 ký tự.',
        ])->validate();
    }

    /**
     * Validate a keyword used to search student history options.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateStudentHistoryStudentSelector(Request $request): array
    {
        return Validator::make($request->all(), [
            'q' => ['nullable', 'string', 'max:100'],
        ], [
            'q.string' => 'Từ khóa tìm kiếm không hợp lệ.',
            'q.max' => 'Từ khóa tìm kiếm không được vượt quá 100 ký tự.',
        ])->validate();
    }

    /**
     * Validate a class identifier used to request learning-history content types.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateStudentHistoryLessonTypes(Request $request): array
    {
        return Validator::make($request->all(), [
            'lhp_id' => ['nullable', 'integer', 'min:1'],
        ], [
            'lhp_id.integer' => 'Lớp học đã chọn không hợp lệ.',
            'lhp_id.min' => 'Lớp học đã chọn không hợp lệ.',
        ])->validate();
    }

    /**
     * Validate class history filter request payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateClassHistoryFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'period' => ['nullable', 'in:' . implode(',', BaoCaoConstants::CLASS_HISTORY_PERIODS)],
            'week' => ['nullable', 'regex:/^\d{4}-W\d{2}$/'],
            'month' => ['nullable', 'regex:/^\d{4}-\d{2}$/'],
            'year' => ['nullable', 'regex:/^\d{4}$/'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'search' => ['nullable', 'string'],
            'class_search' => ['nullable', 'string'],
            'sort' => ['nullable', 'in:recent,oldest,date_desc,date_asc'],
            'lhp_id' => ['nullable', 'integer', 'min:1'],
            'trang_thai' => [
                'nullable',
                'in:' . implode(',', [
                    CenterClassSessionConstants::SESSION_STATUS_LIVE,
                    CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
                    CenterClassSessionConstants::SESSION_STATUS_PENDING,
                ]),
            ],
            'participant_type' => ['nullable', 'in:' . implode(',', BaoCaoConstants::CLASS_HISTORY_PARTICIPANT_TYPES)],
            'export' => ['nullable', 'in:csv'],
        ])->validate();
    }

    /**
     * Validate student-status report filter payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateStudentStatusFilters(Request $request): array
    {
        $validated = Validator::make($request->all(), [
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'search' => ['nullable', 'string', 'max:255'],
            'lhp_id' => ['nullable', 'integer', 'min:1'],
            'trang_thai' => [
                'nullable',
                'in:' . implode(',', [
                    Constant::STUDENT_STATUS_ACCESS_ACTIVE,
                    Constant::STUDENT_STATUS_ACCESS_INACTIVE,
                ]),
            ],
            'ket_qua' => ['nullable', 'in:' . implode(',', Constant::STUDENT_STATUS_RESULT_STATUSES)],
            'export' => ['nullable', 'in:' . BaoCaoConstants::STUDENT_STATUS_EXPORT_TYPE . ',excel'],
        ])->validate();

        $search = (string)preg_replace('/\s+/u', ' ', trim((string)($validated['search'] ?? '')));
        $validated['search'] = '' !== $search ? $search : null;

        return $validated;
    }

    /**
     * Validate class assignment status filter request payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateClassAssignmentStatusFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'subject' => ['nullable', 'in:' . implode(',', BaoCaoConstants::CLASS_ASSIGNMENT_SUBJECTS)],
            'search' => ['nullable', 'string', 'max:255'],
            'teacher_page' => ['nullable', 'integer', 'min:1'],
            'student_page' => ['nullable', 'integer', 'min:1'],
        ])->validate();
    }

    /**
     * Validate teacher-history report filter payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateTeacherHistoryFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'search' => ['nullable', 'string'],
            'trang_thai' => ['nullable', 'in:' . implode(',', [
                CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
                CenterClassSessionConstants::SESSION_STATUS_LIVE,
                CenterClassSessionConstants::SESSION_STATUS_PENDING,
                'da_hoan_thanh_thuc_te',
                'khong_dien_ra',
            ])],
            'gv_id' => ['nullable', 'integer', 'min:1'],
            'lhp_id' => ['nullable', 'integer', 'min:1'],
            'platform' => ['nullable', 'in:' . implode(',', BaoCaoConstants::TEACHER_HISTORY_PLATFORM_VALUES)],
            'export' => ['nullable', 'in:' . BaoCaoConstants::TEACHER_HISTORY_EXPORT_TYPE],
        ])->validate();
    }

    /**
     * Validate teacher workload report filter payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateTeacherWorkloadFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'search' => ['nullable', 'string'],
            'sort' => ['nullable', 'in:' . implode(',', BaoCaoConstants::TEACHER_WORKLOAD_SORT_VALUES)],
            'export' => ['nullable', 'in:' . BaoCaoConstants::TEACHER_WORKLOAD_EXPORT_TYPE],
        ])->validate();
    }

    /**
     * Validate teacher-attendance report filter payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateTeacherAttendanceFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
            'gv_id' => ['nullable', 'integer', 'min:1', 'exists:table_giangvien,id'],
            'lhp_id' => ['nullable', 'integer', 'min:1', 'exists:table_center_lophocphan,id'],
            'search' => ['nullable', 'string', 'max:255'],
            'page' => ['nullable', 'integer', 'min:1'],
            'export' => ['nullable', 'in:' . BaoCaoConstants::TEACHER_ATTENDANCE_EXPORT_TYPE],
        ], [
            'to.after_or_equal' => BaoCaoConstants::ERROR_INVALID_DATE_RANGE,
            'from.date_format' => BaoCaoConstants::ERROR_INVALID_DATE_RANGE,
            'to.date_format' => BaoCaoConstants::ERROR_INVALID_DATE_RANGE,
        ])->validate();
    }

    /**
     * Validate teacher-attendance sessions payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateTeacherAttendanceSessions(Request $request): array
    {
        return Validator::make($request->all(), [
            'gv_id' => ['required', 'integer', 'min:1'],
            'center_lhp_id' => ['required', 'integer', 'min:1'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ])->validate();
    }

    /**
     * Validate teacher-attendance adjustment payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateTeacherAttendanceAdjustment(Request $request): array
    {
        return Validator::make($request->all(), [
            'session_id' => ['required', 'integer', 'min:1'],
            'gv_id' => ['required', 'integer', 'min:1'],
            'center_lhp_id' => ['required', 'integer', 'min:1'],
            'so_buoi_dieu_chinh' => ['required', 'numeric', 'min:0', 'max:10'],
            'ly_do' => ['nullable', 'string', 'max:255'],
        ])->validate();
    }

    /**
     * Validate global salary rates payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateGlobalSalaryRates(Request $request): array
    {
        return Validator::make($request->all(), [
            'salary_rate_jlpt' => ['required', 'numeric', 'min:0'],
            'salary_rate_kaiwa' => ['required', 'numeric', 'min:0'],
            'sync_all_teachers' => ['nullable', 'boolean'],
        ])->validate();
    }

    /**
     * Validate teacher class-hours report filter payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateTeacherClassHoursFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'gv_id' => ['nullable', 'integer', 'min:1'],
            'sort' => ['nullable', 'in:' . implode(',', [
                BaoCaoConstants::TEACHER_CLASS_HOURS_SORT_ASC,
                BaoCaoConstants::TEACHER_CLASS_HOURS_SORT_DESC,
            ])],
            'export' => ['nullable', 'in:' . BaoCaoConstants::TEACHER_CLASS_HOURS_EXPORT_TYPE],
        ])->validate();
    }

    /**
     * Validate student-results report filter payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateStudentResultsFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'search' => ['nullable', 'string'],
            'lhp_id' => ['nullable', 'integer', 'min:1'],
        ])->validate();
    }

    /**
     * Validate session status report filter payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateSessionStatusFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'lhp_id' => ['nullable', 'integer', 'min:1'],
            'search' => ['nullable', 'string'],
            'trang_thai' => [
                'nullable',
                'in:' . implode(',', BaoCaoConstants::SESSION_STATUS_ALLOWED_STATUSES),
            ],
        ])->validate();
    }

    /**
     * Validate student-progress report filter payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateStudentProgressFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'search' => ['nullable', 'string'],
            'lhp_id' => ['nullable', 'integer', 'min:1'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ])->validate();
    }

    /**
     * Validate survey-results report filter payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateSurveyResultsFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'q' => ['nullable', 'string', 'max:255'],
            'search' => ['nullable', 'string', 'max:255'],
            'scope' => ['nullable', 'in:program,general'],
            'status' => ['nullable', 'in:' . implode(',', array_keys(CenterSurveyConstants::STATUS_LABELS))],
            'date_from' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from', 'before_or_equal:today'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'in:' . implode(',', CenterSurveyConstants::ALLOWED_PER_PAGES)],
            'export' => ['nullable', 'in:csv'],
        ], [
            'date_to.after_or_equal' => BaoCaoConstants::ERROR_INVALID_DATE_RANGE,
            'date_from.date_format' => BaoCaoConstants::ERROR_INVALID_DATE_RANGE,
            'date_to.date_format' => BaoCaoConstants::ERROR_INVALID_DATE_RANGE,
            'date_from.before_or_equal' => BaoCaoConstants::ERROR_FUTURE_DATE,
            'date_to.before_or_equal' => BaoCaoConstants::ERROR_FUTURE_DATE,
        ])->validate();
    }

    /**
     * Validate enrollment report filter payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateEnrollmentReportFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'week' => ['nullable', 'date'],
            'gv_id' => ['nullable', 'integer', 'min:1'],
            'search' => ['nullable', 'string', 'max:255'],
            'export' => ['nullable', 'in:excel,csv'],
            'page' => ['nullable', 'integer', 'min:1'],
        ])->validate();
    }

    /**
     * Validate user accounts report filter payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateUserAccountsFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'period' => ['nullable', 'in:' . implode(',', BaoCaoConstants::USER_ACCOUNTS_ALLOWED_PERIODS)],
            'page' => ['nullable', 'integer', 'min:1'],
            'export' => ['nullable', 'in:' . BaoCaoConstants::USER_ACCOUNTS_EXPORT_TYPE],
        ], $this->dateFilterMessages())->validate();
    }

    /**
     * Validate AI alerts report filter payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateAiAlertsFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'severity' => ['nullable', 'in:all,' . implode(',', BaoCaoConstants::AI_SEVERITY_ALLOWED)],
            'alert_type' => ['nullable', 'in:all,' . implode(',', BaoCaoConstants::AI_ALERT_TYPES_ALLOWED)],
            'status' => ['nullable', 'in:all,' . implode(',', BaoCaoConstants::AI_STATUS_ALLOWED)],
            'search' => ['nullable', 'string', 'max:255'],
            'page' => ['nullable', 'integer', 'min:1'],
        ], $this->dateFilterMessages())->validate();
    }

    /**
     * Validate AI alert status update action payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateAiAlertAction(Request $request): array
    {
        return Validator::make($request->all(), [
            'id' => ['required', 'integer', 'exists:table_center_ai_alerts,id'],
            'action' => ['required', 'in:mark_read,mark_unread,resolve,reopen'],
        ])->validate();
    }

    /**
     * Get shared date-filter validation messages.
     *
     * @return array
     */
    private function dateFilterMessages(): array
    {
        return [
            'to.after_or_equal' => BaoCaoConstants::ERROR_INVALID_DATE_RANGE,
            'from.date_format' => BaoCaoConstants::ERROR_INVALID_DATE_RANGE,
            'to.date_format' => BaoCaoConstants::ERROR_INVALID_DATE_RANGE,
        ];
    }
}
