<?php

namespace App\Validators\Request;

use App\Constants\CenterDonNghiConstants;
use App\Constants\CenterClassEvaluationConstants;
use App\Constants\SessionEvaluationConstants;
use App\Constants\CenterExamResultConstants;
use App\Constants\CenterLeadConstants;
use App\Constants\CenterCourseRatingConstants;
use App\Constants\CenterProgramRatingConstants;
use App\Constants\CenterUserRoleConstants;
use App\Constants\CenterVaoMuonConstants;
use App\Constants\CenterCompanyConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AdminVanHanhValidator
{
    /**
     * Validate evaluation overview filters.
     *
     * @param array $filters
     *
     * @return array
     */
    public function validateEvaluationOverviewFilters(array $filters): array
    {
        return Validator::make($filters, [
            'lhp_id' => ['nullable', 'integer', 'min:1'],
            'diem_so' => ['nullable', 'integer', 'between:1,5'],
            'loai' => ['nullable', Rule::in([CenterClassEvaluationConstants::REVIEWER_TEACHER, CenterClassEvaluationConstants::REVIEWER_STUDENT])],
            'q' => ['nullable', 'string', 'max:100'],
            'moderation_status' => ['nullable', Rule::in(array_keys(SessionEvaluationConstants::LABELS))],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d'],
            'feedback_content' => ['nullable', Rule::in(array_keys(SessionEvaluationConstants::CONTENT_LABELS))],
        ], [
            'date_from.date_format' => 'Từ ngày không hợp lệ.',
            'date_to.date_format' => 'Đến ngày không hợp lệ.',
        ])->validate();
    }

    /**
     * Validate student evaluation class list filters.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateStudentEvaluationClassFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'search' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', 'string', Rule::in(CenterClassEvaluationConstants::SORT_VALUES)],
            'doi_tuong' => ['nullable', 'string', Rule::in(['all', CenterClassEvaluationConstants::REVIEWER_STUDENT, CenterClassEvaluationConstants::REVIEWER_TEACHER, 'student', 'teacher'])],
        ])->validate();
    }

    /**
     * Validate student evaluation session filters.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateStudentEvaluationSessionFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d'],
            'doi_tuong' => ['nullable', 'string', Rule::in(['all', CenterClassEvaluationConstants::REVIEWER_STUDENT, CenterClassEvaluationConstants::REVIEWER_TEACHER, 'student', 'teacher'])],
            'feedback_pages' => ['sometimes', 'array', 'max:100'],
            'feedback_pages.*' => ['integer', 'min:1', 'max:1000000'],
            'unlinked_page' => ['sometimes', 'integer', 'min:1', 'max:1000000'],
        ], [
            'date_from.date_format' => 'Từ ngày không đúng định dạng.',
            'date_to.date_format' => 'Đến ngày không đúng định dạng.',
        ])->validate();
    }

    /**
     * Validate company list filters.
     */
    public function validateCompanyFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'search' => ['nullable', 'string', 'max:' . CenterCompanyConstants::SEARCH_MAX_LENGTH],
            'linh_vuc' => ['nullable', 'string', 'max:200'],
            'per_page' => ['nullable', 'integer', 'in:' . implode(',', CenterCompanyConstants::ALLOWED_PER_PAGES)],
        ])->validate();
    }

    /**
     * Validate company create/update payload.
     */
    public function validateCompany(Request $request, ?int $companyId = null): array
    {
        return Validator::make($request->all(), [
            'ten' => ['required', 'string', 'max:255'],
            'ma_dn' => ['nullable', 'string', 'max:50', Rule::unique('table_center_doanh_nghiep', 'ma_dn')->ignore($companyId)],
            'linh_vuc' => ['nullable', 'string', 'max:200'],
            'dia_chi' => ['nullable', 'string', 'max:500'],
            'nguoi_lien_he' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:100', Rule::unique('table_center_doanh_nghiep', 'email')->ignore($companyId)],
            'sdt' => ['nullable', 'string', 'min:8', 'max:20', 'regex:/^(?=(?:\D*\d){8,})[0-9+().\s-]+$/'],
            'mo_ta' => ['nullable', 'string', 'max:5000'],
        ], [
            'ten.required' => 'Vui lòng nhập tên doanh nghiệp.',
            'ma_dn.unique' => 'Mã doanh nghiệp đã tồn tại.',
            'email.email' => 'Email doanh nghiệp không đúng định dạng.',
            'email.unique' => 'Email doanh nghiệp đã tồn tại.',
            'sdt.min' => 'Số điện thoại phải có ít nhất 8 ký tự.',
            'sdt.regex' => 'Số điện thoại không đúng định dạng.',
        ], [
            'ten' => 'Tên doanh nghiệp',
            'ma_dn' => 'Mã doanh nghiệp',
            'linh_vuc' => 'Lĩnh vực',
            'dia_chi' => 'Địa chỉ',
            'nguoi_lien_he' => 'Người liên hệ',
            'email' => 'Email',
            'sdt' => 'Số điện thoại',
            'mo_ta' => 'Mô tả',
        ])->validate();
    }

    /**
     * Validate exam result list filter request payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateKqThiFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'search' => ['nullable', 'string', 'max:' . CenterExamResultConstants::SEARCH_MAX_LENGTH],
            'round_id' => ['nullable', 'integer', 'min:1'],
            'exam_kind' => ['nullable', 'string', 'in:' . implode(',', CenterExamResultConstants::EXAM_KINDS)],
            'email_status' => [
                'nullable',
                'string',
                'in:' . implode(',', CenterExamResultConstants::EMAIL_STATUSES),
            ],
            CenterExamResultConstants::FILTER_PARAM_CLASS => [
                'nullable',
                'integer',
                'min:1',
                Rule::exists(CenterExamResultConstants::CLASS_TABLE, 'id')->whereNull('deleted_at'),
            ],
            CenterExamResultConstants::FILTER_PARAM_RESULT_STATUS => [
                'nullable',
                'string',
                'in:' . implode(',', CenterExamResultConstants::RESULT_STATUSES),
            ],
            CenterExamResultConstants::FILTER_PARAM_SORT => [
                'nullable',
                'string',
                'in:' . implode(',', array_column(CenterExamResultConstants::SORT_OPTIONS, 'value')),
            ],
            CenterExamResultConstants::FILTER_PARAM_LEVEL_CODE => ['nullable', 'string', 'max:10'],
            CenterExamResultConstants::FILTER_PARAM_SITE_CODE => ['nullable', 'string', 'in:' . implode(',', CenterExamResultConstants::SITE_CODES)],
            CenterExamResultConstants::FILTER_PARAM_FROM => ['nullable', 'date_format:Y-m-d'],
            CenterExamResultConstants::FILTER_PARAM_TO => ['nullable', 'date_format:Y-m-d', 'after_or_equal:' . CenterExamResultConstants::FILTER_PARAM_FROM],
        ], [
            CenterExamResultConstants::FILTER_PARAM_FROM . '.date_format' => 'Từ ngày không hợp lệ.',
            CenterExamResultConstants::FILTER_PARAM_TO . '.date_format' => 'Đến ngày không hợp lệ.',
            CenterExamResultConstants::FILTER_PARAM_TO . '.after_or_equal' => 'Đến ngày phải bằng hoặc sau Từ ngày.',
        ])->validate();
    }

    /**
     * Validate the optional pending exam participant scope.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validatePendingExamScope(Request $request): array
    {
        return Validator::make($request->all(), [
            'participant_type' => ['nullable', Rule::in([
                CenterLeadConstants::PARTICIPANT_TYPE_STUDENT,
                CenterLeadConstants::PARTICIPANT_TYPE_GUEST,
            ])],
        ])->validate();
    }

    /**
     * Validate program rating index filters.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateDgChuongTrinhFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'keyword' => [
                'nullable',
                'string',
                'max:' . CenterProgramRatingConstants::KEYWORD_MAX_LENGTH,
            ],
            'per_page' => [
                'nullable',
                'integer',
                Rule::in(CenterProgramRatingConstants::ALLOWED_PER_PAGES),
            ],
        ])->validate();
    }

    /**
     * Validate course rating index filters.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateDgKhoaHocFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            'keyword' => [
                'nullable',
                'string',
                'max:' . CenterCourseRatingConstants::KEYWORD_MAX_LENGTH,
            ],
            'per_page' => [
                'nullable',
                'integer',
                Rule::in(CenterCourseRatingConstants::ALLOWED_PER_PAGES),
            ],
        ])->validate();
    }

    /**
     * Validate teaching regulation store and update payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateQuyDinhGv(Request $request): array
    {
        return Validator::make($request->all(), [
            'tieu_de' => ['required', 'string', 'max:255'],
            'noi_dung' => ['required', 'string'],
            'loai' => ['required', 'string', 'max:50'],
            'is_active' => ['nullable', 'integer'],
            'file_dinh_kem' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,zip,rar,png,jpg,jpeg', 'max:20480'],
            'remove_file' => ['nullable', 'integer'],
        ])->validate();
    }

    /**
     * Validate holiday store payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateHoliday(Request $request): array
    {
        return Validator::make($request->all(), [
            'ten' => ['required', 'string', 'max:255'],
            'ngay_bat_dau' => ['required', 'date'],
            'ngay_ket_thuc' => ['required', 'date', 'after_or_equal:ngay_bat_dau'],
            'center_lhp_id' => ['nullable', 'integer'],
            'ghi_chu' => ['nullable', 'string'],
        ])->validate();
    }

    /**
     * Validate online entry-time list filters.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateVaoMuonFilters(Request $request): array
    {
        return Validator::make($request->all(), [
            CenterVaoMuonConstants::FILTER_PARAM_TARGET => ['nullable', 'string'],
            'tu_ngay' => ['nullable', 'date'],
            'den_ngay' => ['nullable', 'date', 'after_or_equal:tu_ngay'],
            'status' => ['nullable', 'in:' . implode(',', [
                CenterVaoMuonConstants::STATUS_ON_TIME,
                CenterVaoMuonConstants::STATUS_LATE,
                CenterVaoMuonConstants::STATUS_ABSENT,
                CenterVaoMuonConstants::STATUS_NOT_STARTED,
                CenterVaoMuonConstants::STATUS_NO_DATA,
            ])],
            'center_lhp_id' => ['nullable', 'integer', 'min:1'],
            'q' => ['nullable', 'string', 'max:255'],
            'sort' => ['nullable', 'in:' . implode(',', [
                CenterVaoMuonConstants::SORT_SCHEDULED_AT,
                CenterVaoMuonConstants::SORT_STUDENT_NAME,
                CenterVaoMuonConstants::SORT_TEACHER_NAME,
                CenterVaoMuonConstants::SORT_CLASS_NAME,
                CenterVaoMuonConstants::SORT_ACTUAL_JOIN,
                CenterVaoMuonConstants::SORT_STATUS,
            ])],
            'dir' => ['nullable', 'in:' . implode(',', [
                CenterVaoMuonConstants::SORT_ASC,
                CenterVaoMuonConstants::SORT_DESC,
            ])],
            'export' => ['nullable', 'string', 'max:20'],
        ])->validate();
    }

    /**
     * Validate manual late-entry store/update payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateVaoMuonManualEntry(Request $request): array
    {
        return Validator::make($request->all(), [
            CenterVaoMuonConstants::FILTER_PARAM_TARGET => ['required', 'in:' . implode(',', [
                CenterVaoMuonConstants::TARGET_STUDENT,
                CenterVaoMuonConstants::TARGET_TEACHER,
            ])],
            'email_or_masv' => ['required', 'string', 'max:100'],
            'center_lhp_id' => ['required', 'integer', 'min:1'],
            'online_session_id' => ['required', 'integer', 'min:1'],
            'ngay' => ['required', 'date_format:Y-m-d'],
            'gio_vao' => ['required', 'regex:/^([01]\\d|2[0-3]):[0-5]\\d(?::[0-5]\\d)?$/'],
            'muon_phut' => ['nullable', 'integer', 'min:0', 'max:999'],
            'ly_do' => ['nullable', 'string', 'max:1000'],
        ])->validate();
    }

    /**
     * Validate session-option filters for a manual late entry.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateVaoMuonSessionOptions(Request $request): array
    {
        return Validator::make($request->all(), [
            'center_lhp_id' => ['required', 'integer', 'min:1'],
            'ngay' => ['required', 'date_format:Y-m-d'],
        ])->validate();
    }

    /**
     * Validate leave request approve/reject payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateDonNghiReview(Request $request): array
    {
        $action = (string)$request->input('action', CenterDonNghiConstants::ACTION_APPROVE);
        $isReject = CenterDonNghiConstants::ACTION_REJECT === $action
            || CenterDonNghiConstants::STATUS_REJECTED === $action;

        return Validator::make($request->all(), [
            'action' => [
                'required',
                'in:' . implode(',', [
                    CenterDonNghiConstants::ACTION_APPROVE,
                    CenterDonNghiConstants::ACTION_REJECT,
                ]),
            ],
            'role' => [
                'nullable',
                'string',
                'in:student,teacher',
            ],
            'ghi_chu_duyet' => [
                $isReject ? 'required' : 'nullable',
                'string',
                'max:' . CenterDonNghiConstants::REJECT_NOTE_MAX_LENGTH,
            ],
        ], [
            'ghi_chu_duyet.required' => CenterDonNghiConstants::FLASH_REJECT_REASON_REQUIRED,
        ])->validate();
    }

    /**
     * Validate permission list filters.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validatePhanQuyenFilters(Request $request): array
    {
        $validated = Validator::make($request->all(), [
            'keyword' => ['nullable', 'string', 'max:255'],
            'vai_tro' => ['nullable', 'string', 'in:' . implode(',', [
                CenterUserRoleConstants::ROLE_ADMIN,
                CenterUserRoleConstants::ROLE_CTV,
                CenterUserRoleConstants::ROLE_COVAN,
            ])],
            'trang_thai' => ['nullable', 'in:0,1'],
        ])->validate();

        $keyword = (string)preg_replace('/\s+/u', ' ', trim((string)($validated['keyword'] ?? '')));
        $validated['keyword'] = '' !== $keyword ? $keyword : null;

        return $validated;
    }

    public function validatePhanQuyenStore(Request $request): array
    {
        return Validator::make($request->all(), [
            'email' => ['required', 'email', 'max:255'],
            'ho_ten' => ['required', 'string', 'max:255'],
            'vai_tro' => ['required', 'string', 'in:trungtam_admin,trungtam_ctv,trungtam_covan'],
            'quyen_module' => ['nullable', 'string'],
        ], [
            'email.required' => 'Vui lòng nhập Email.',
            'email.email' => 'Email không hợp lệ.',
            'ho_ten.required' => 'Vui lòng nhập họ tên.',
            'vai_tro.required' => 'Vui lòng chọn vai trò.',
            'vai_tro.in' => 'Vai trò không hợp lệ.',
        ])->validate();
    }
}
