<?php

namespace App\Validators\Request;

use App\Constants\BbbConstants;
use App\Constants\MeetingPlatformConstants;
use App\Constants\CenterClassCodeConstants;
use App\Constants\CenterClassScheduleConstants;
use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassSetupConstants;
use App\Constants\CenterClassStudentAssignmentConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\JitsiClassroomConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Validator as LaravelValidator;

class CenterLopHocPhanValidator
{
    /**
     * Validate class creation input.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateStore(Request $request): array
    {
        $this->prepareStoreClassCode($request);

        return $this->makeValidator($request)->validate();
    }

    /**
     * Validate class update input.
     *
     * @param Request $request
     * @param int $lhpId
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateUpdate(Request $request, int $lhpId): array
    {
        $request->merge([
            'ma_lop' => trim((string)$request->input('ma_lop')),
        ]);

        return $this->makeValidator($request, $lhpId)->validate();
    }

    /**
     * Validate class student input.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateStudent(Request $request): array
    {
        return Validator::make($request->all(), [
            'masv' => ['required', 'string', 'max:100'],
        ])->validate();
    }

    /**
     * Validate student import preview input.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateStudentImportPreview(Request $request): array
    {
        return Validator::make($request->all(), [
            'student_file' => $this->studentImportFileRules(),
        ], [
            'student_file.required' => 'Vui lòng chọn file học viên.',
            'student_file.extensions' => 'Chỉ chấp nhận file XLSX, XLS hoặc CSV.',
            'student_file.mimetypes' => 'Chỉ chấp nhận file XLSX, XLS hoặc CSV.',
            'student_file.max' => 'File import vượt quá dung lượng cho phép.',
        ])->validate();
    }

    /**
     * Validate class student import input.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateStudentClassImport(Request $request): array
    {
        return Validator::make($request->all(), [
            'file' => $this->studentImportFileRules(),
            'center_lhp_id' => ['required', 'integer', 'min:1'],
        ], [
            'file.required' => 'Vui lòng chọn file học viên.',
            'file.extensions' => 'Chỉ chấp nhận file XLSX, XLS hoặc CSV.',
            'file.mimetypes' => 'Chỉ chấp nhận file XLSX, XLS hoặc CSV.',
            'file.max' => 'File import vượt quá dung lượng cho phép.',
            'center_lhp_id.required' => 'Vui lòng chọn lớp học.',
        ])->validate();
    }

    /**
     * Validate student batch input.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateStudentBatch(Request $request): array
    {
        return Validator::make($request->all(), [
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => ['required', 'string', 'max:100'],
        ], [
            'student_ids.required' => 'Danh sách học viên không được để trống.',
        ])->validate();
    }

    /**
     * Validate teacher availability input.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateTeacherAvailability(Request $request): array
    {
        return Validator::make($request->all(), [
            'teacher_ids' => ['required', 'array', 'min:1', 'max:50'],
            'teacher_ids.*' => ['required', 'integer', 'distinct'],
            'start_date' => ['required', 'date_format:Y-m-d'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'exclude_class_id' => ['nullable', 'integer', 'min:1'],
        ])->validate();
    }

    /**
     * Validate the student schedule-conflict check request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateStudentScheduleConflicts(Request $request): array
    {
        return Validator::make($request->all(), [
            'student_ids' => ['required', 'array', 'min:1', 'max:500'],
            'student_ids.*' => ['required', 'string', 'distinct'],
            'start_date' => ['required', 'date_format:Y-m-d'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'exclude_class_id' => ['nullable', 'integer', 'min:1'],
        ])->validate();
    }

    /**
     * Validate a participant visibility update.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateParticipantVisibility(Request $request): array
    {
        return Validator::make($request->all(), [
            'participant_visibility' => [
                'required',
                Rule::in(CenterClassLifecycleConstants::ALLOWED_PARTICIPANT_VISIBILITIES),
            ],
        ], [
            'participant_visibility.required' => 'Vui lòng chọn trạng thái hiển thị.',
            'participant_visibility.in' => 'Trạng thái hiển thị không hợp lệ.',
        ])->validate();
    }

    /**
     * Get common class form validation rules.
     *
     * @return array
     */
    private function rules(): array
    {
        return [
            'ten_lop' => ['nullable', 'required_if:class_name_mode,manual', 'string', 'max:255'],
            'class_name_mode' => ['required', Rule::in([
                CenterClassScheduleConstants::CLASS_NAME_MANUAL,
                CenterClassScheduleConstants::CLASS_NAME_AUTOMATIC,
            ])],
            'khoa_hoc_id' => [
                'required',
                'integer',
                Rule::exists('table_center_khoa_hoc', 'id')->whereNull('deleted_at'),
            ],
            'selected_programs' => ['required', 'array', 'min:1'],
            'selected_programs.*' => [
                'integer',
                'distinct',
                Rule::exists('table_center_program', 'id')->whereNull('deleted_at'),
            ],
            'program_thu_tu' => ['required', 'array'],
            'program_thu_tu.*' => ['nullable', 'integer', 'min:1'],
            'doanh_nghiep_id' => ['nullable', 'integer'],
            'mo_ta' => ['nullable', 'string', 'max:' . CenterClassSetupConstants::DESCRIPTION_MAX_LENGTH],
            'thumbnail' => ['nullable'],
            'so_sv_toi_thieu' => ['required', 'integer', 'min:1'],
            'so_luong_toi_da' => ['required', 'integer', 'min:1'],
            'center_config_baonghi_id' => ['nullable', 'integer'],
            'so_buoi_hv_nghi_toi_da' => ['required_without:center_config_baonghi_id', 'nullable', 'integer', 'min:0'],
            'so_buoi_gv_nghi_toi_da' => ['required_without:center_config_baonghi_id', 'nullable', 'integer', 'min:0'],
            'so_gv_toi_thieu' => ['required', 'integer', 'min:1'],
            'so_gv_toi_da' => ['required', 'integer', 'min:1'],
            'gv_chinh_select' => ['nullable', 'array'],
            'gv_chinh_select.*' => [
                'integer',
                'distinct',
                Rule::exists('table_giangvien', 'id'),
            ],
            'gv_phu_select' => ['nullable', 'array'],
            'gv_phu_select.*' => [
                'integer',
                'distinct',
                Rule::exists('table_giangvien', 'id'),
            ],
            'masv_select' => ['nullable', 'array'],
            'masv_select.*' => [
                'string',
                'max:100',
                'distinct',
            ],
            'student_assignment_submitted' => ['required', 'accepted'],
            'allow_schedule_conflicts' => ['nullable', 'boolean'],
            'visibility' => ['required', Rule::in(CenterClassLifecycleConstants::ALLOWED_VISIBILITIES)],
            'loai_hinh_hoc' => ['required', 'array', 'min:1'],
            'loai_hinh_hoc.*' => [Rule::in(CenterLearningModeConstants::ALLOWED_MODES)],
            'ngay_bat_dau' => ['required', 'date_format:Y-m-d'],
            'ngay_ket_thuc' => ['required', 'date_format:Y-m-d', 'after_or_equal:ngay_bat_dau'],
            'of_lich_thu' => ['nullable', 'array'],
            'of_lich_thu.*' => [Rule::in(array_keys(CenterLearningModeConstants::WEEKDAY_ISO_MAP))],
            'of_lich_thu_gio' => ['nullable', 'array'],
            'of_lich_thu_gio.*.bat_dau' => ['nullable', 'date_format:H:i'],
            'of_lich_thu_gio.*.ket_thuc' => ['nullable', 'date_format:H:i'],
            'tt_lich_thu' => ['nullable', 'array'],
            'tt_lich_thu.*' => [Rule::in(array_keys(CenterLearningModeConstants::WEEKDAY_ISO_MAP))],
            'tt_lich_thu_gio' => ['nullable', 'array'],
            'tt_lich_thu_gio.*.bat_dau' => ['nullable', 'date_format:H:i'],
            'tt_lich_thu_gio.*.ket_thuc' => ['nullable', 'date_format:H:i'],
            'of_extra_slots' => ['nullable', 'array'],
            'of_extra_slots.*.thu' => ['required', Rule::in(array_keys(CenterLearningModeConstants::WEEKDAY_ISO_MAP))],
            'of_extra_slots.*.bat_dau' => ['required', 'date_format:H:i'],
            'of_extra_slots.*.ket_thuc' => ['required', 'date_format:H:i'],
            'of_schedule_layout' => ['nullable', Rule::in(CenterClassScheduleConstants::ALLOWED_LAYOUTS)],
            'of_detailed_sessions' => ['nullable', 'array', 'max:' . CenterClassScheduleConstants::MAX_SESSIONS],
            'of_detailed_sessions.*.date' => ['required', 'date_format:Y-m-d'],
            'of_detailed_sessions.*.bat_dau' => ['required', 'date_format:H:i'],
            'of_detailed_sessions.*.ket_thuc' => ['required', 'date_format:H:i'],
            'tt_extra_slots' => ['nullable', 'array'],
            'tt_extra_slots.*.thu' => ['required', Rule::in(array_keys(CenterLearningModeConstants::WEEKDAY_ISO_MAP))],
            'tt_extra_slots.*.bat_dau' => ['required', 'date_format:H:i'],
            'tt_extra_slots.*.ket_thuc' => ['required', 'date_format:H:i'],
            'tt_schedule_layout' => ['nullable', Rule::in(CenterClassScheduleConstants::ALLOWED_LAYOUTS)],
            'tt_detailed_sessions' => ['nullable', 'array', 'max:' . CenterClassScheduleConstants::MAX_SESSIONS],
            'tt_detailed_sessions.*.date' => ['required', 'date_format:Y-m-d'],
            'tt_detailed_sessions.*.bat_dau' => ['required', 'date_format:H:i'],
            'tt_detailed_sessions.*.ket_thuc' => ['required', 'date_format:H:i'],
            'of_schedule_mode' => ['nullable', Rule::in(CenterClassScheduleConstants::ALLOWED_MODES)],
            'of_effective_date' => ['nullable', 'date_format:Y-m-d'],
            'of_recurrence_weeks' => ['nullable', 'integer', Rule::in(CenterClassScheduleConstants::ALLOWED_RECURRENCES)],
            'of_max_sessions' => ['nullable', 'integer', 'min:0', 'max:' . CenterClassScheduleConstants::MAX_SESSIONS],
            'tt_schedule_mode' => ['nullable', Rule::in(CenterClassScheduleConstants::ALLOWED_MODES)],
            'tt_effective_date' => ['nullable', 'date_format:Y-m-d'],
            'tt_recurrence_weeks' => ['nullable', 'integer', Rule::in(CenterClassScheduleConstants::ALLOWED_RECURRENCES)],
            'tt_max_sessions' => ['nullable', 'integer', 'min:0', 'max:' . CenterClassScheduleConstants::MAX_SESSIONS],
            'vd_thoi_gian_hoc' => ['nullable', Rule::in(CenterLearningModeConstants::VIDEO_TIME_OPTIONS)],
            'vd_phan_tram_hoan_thanh' => ['nullable', 'integer', 'min:1', 'max:100'],
            'vd_lich_mo' => ['nullable', Rule::in(CenterLearningModeConstants::VIDEO_OPEN_OPTIONS)],
            'vd_learning_flow' => ['nullable', Rule::in(['sequential', 'free_flow'])],
            'vd_video_completion_mode' => ['nullable', Rule::in(['strict', 'flexible'])],
            'vd_hoc_ngay_le' => ['nullable', 'boolean'],
            'room_type' => ['required', Rule::in(JitsiClassroomConstants::ALLOWED_ROOM_TYPES)],
            'tt_zoom_public' => ['sometimes', 'boolean'],
            'tt_bbb_public' => ['sometimes', 'boolean'],
            'tt_bbb_guest_policy' => ['sometimes', 'required', Rule::in(BbbConstants::GUEST_POLICIES)],
            'jitsi_teacher_perms' => ['nullable', 'array'],
            'jitsi_teacher_perms.*' => ['boolean'],
            'jitsi_student_perms' => ['nullable', 'array'],
            'jitsi_student_perms.*' => ['boolean'],
        ];
    }

    /**
     * Create the class form validator.
     *
     * @param Request $request
     * @param int|null $lhpId
     *
     * @return LaravelValidator
     */
    private function makeValidator(Request $request, ?int $lhpId = null): LaravelValidator
    {
        $rules = $this->rules();
        $rules['tt_bbb_guest_limit'] = [
            Rule::requiredIf(
                MeetingPlatformConstants::BBB === $request->input('room_type')
                && $request->boolean('tt_bbb_public')
                && in_array(CenterLearningModeConstants::ONLINE_MODE, (array)$request->input('loai_hinh_hoc'), true)
            ),
            'nullable',
            'integer',
            'min:1',
            'max:' . BbbConstants::MAX_GUEST_LIMIT,
        ];
        $rules['trang_thai'] = [
            'required',
            Rule::in(null === $lhpId
                ? [
                    CenterClassLifecycleConstants::STATUS_DRAFT,
                    CenterClassLifecycleConstants::STATUS_ACTIVE,
                ]
                : CenterClassLifecycleConstants::ALLOWED_STATUSES),
        ];
        $rules['ma_lop'] = [
            'string',
            'max:' . CenterClassCodeConstants::MAX_LENGTH,
        ];

        if (null === $lhpId) {
            $rules['ma_lop_suffix'] = [
                'required',
                'string',
                'max:' . CenterClassCodeConstants::CREATE_SUFFIX_MAX_LENGTH,
                'regex:' . CenterClassCodeConstants::CREATE_SUFFIX_PATTERN,
            ];
            $rules['setup_request_token'] = ['required', 'uuid'];
        } else {
            array_unshift($rules['ma_lop'], 'required');
            $rules['student_roster_version'] = ['required', 'string', 'size:64'];
        }

        $validator = Validator::make($request->all(), $rules, $this->messages());

        $validator->after(function (LaravelValidator $validator) use ($request, $lhpId): void {
            if ($validator->errors()->hasAny(['loai_hinh_hoc', 'tt_schedule_layout', 'of_schedule_layout'])) {
                return;
            }

            if (null !== $lhpId) {
                return;
            }

            $learningModes = (array)$request->input('loai_hinh_hoc', []);

            if (in_array(CenterLearningModeConstants::ONLINE_MODE, $learningModes, true)
                && !$this->hasConfiguredSchedule($request, 'tt')) {
                $validator->errors()->add('tt_detailed_sessions', 'Vui lòng thiết lập ít nhất một buổi học trực tuyến.');
            }

            if (in_array(CenterLearningModeConstants::OFFLINE_MODE, $learningModes, true)
                && !$this->hasConfiguredSchedule($request, 'of')) {
                $validator->errors()->add('of_detailed_sessions', 'Vui lòng thiết lập ít nhất một buổi học trực tiếp.');
            }
        });

        return $validator;
    }

    /**
     * Determine whether the selected learning mode has at least one schedule slot.
     *
     * @param Request $request
     * @param string $prefix
     *
     * @return bool
     */
    private function hasConfiguredSchedule(Request $request, string $prefix): bool
    {
        $layout = $request->input($prefix . '_schedule_layout', CenterClassScheduleConstants::LAYOUT_RECURRING);

        if (in_array($layout, [
            CenterClassScheduleConstants::LAYOUT_DETAILED,
            CenterClassScheduleConstants::LAYOUT_CYCLE,
        ], true)) {
            return !empty($request->input($prefix . '_detailed_sessions', []));
        }

        return !empty($request->input($prefix . '_lich_thu', []));
    }

    /**
     * Get class form validation messages.
     *
     * @return array
     */
    private function messages(): array
    {
        return [
            'ma_lop.required' => 'Vui lòng nhập mã lớp.',
            'ma_lop.max' => 'Mã lớp không được vượt quá 50 ký tự.',
            'ma_lop_suffix.required' => 'Vui lòng nhập phần mã lớp tùy chỉnh.',
            'ma_lop_suffix.max' => 'Phần mã lớp tùy chỉnh không được vượt quá 42 ký tự.',
            'ma_lop_suffix.regex' => 'Mã lớp chỉ được chứa chữ, số, dấu gạch ngang và dấu gạch dưới.',
            'setup_request_token.required' => 'Phiên tạo lớp không hợp lệ.',
            'setup_request_token.uuid' => 'Phiên tạo lớp không hợp lệ.',
            'khoa_hoc_id.required' => 'Vui lòng chọn khóa học.',
            'khoa_hoc_id.exists' => 'Khóa học đã chọn không tồn tại.',
            'selected_programs.required' => 'Vui lòng chọn ít nhất một chương trình học.',
            'selected_programs.min' => 'Vui lòng chọn ít nhất một chương trình học.',
            'selected_programs.*.distinct' => 'Chương trình học không được chọn trùng.',
            'selected_programs.*.exists' => 'Chương trình học đã chọn không tồn tại.',
            'program_thu_tu.required' => 'Vui lòng nhập thứ tự chương trình học.',
            'program_thu_tu.*.integer' => 'Thứ tự chương trình học phải là số nguyên.',
            'program_thu_tu.*.min' => 'Thứ tự chương trình học phải lớn hơn hoặc bằng 1.',
            'mo_ta.max' => 'Mô tả lớp không được vượt quá 5000 ký tự.',
            'so_sv_toi_thieu.required' => 'Vui lòng nhập số học viên tối thiểu.',
            'so_sv_toi_thieu.min' => 'Số học viên tối thiểu phải lớn hơn hoặc bằng 1.',
            'so_luong_toi_da.required' => 'Vui lòng nhập số học viên tối đa.',
            'tt_bbb_guest_limit.required' => 'Vui lòng nhập số khách tối đa.',
            'tt_bbb_guest_limit.integer' => 'Số khách tối đa phải là số nguyên.',
            'tt_bbb_guest_limit.min' => 'Số khách tối đa phải từ :min trở lên.',
            'tt_bbb_guest_limit.max' => 'Số khách tối đa không được vượt quá :max.',
            'so_gv_toi_thieu.required' => 'Vui lòng nhập số giáo viên tối thiểu.',
            'so_gv_toi_thieu.min' => 'Số giáo viên tối thiểu phải lớn hơn hoặc bằng 1.',
            'so_gv_toi_da.required' => 'Vui lòng nhập số giáo viên tối đa.',
            'gv_chinh_select.*.distinct' => 'Giáo viên chính không được chọn trùng.',
            'gv_chinh_select.*.exists' => 'Giáo viên chính đã chọn không tồn tại.',
            'gv_phu_select.*.distinct' => 'Giáo viên phụ không được chọn trùng.',
            'gv_phu_select.*.exists' => 'Giáo viên phụ đã chọn không tồn tại.',
            'masv_select.*.distinct' => 'Học viên không được chọn trùng.',
            'student_assignment_submitted.required' => 'Dữ liệu bước học viên chưa được gửi đầy đủ.',
            'student_assignment_submitted.accepted' => 'Dữ liệu bước học viên chưa được xác nhận.',
            'student_roster_version.required' => 'Không xác định được phiên bản danh sách học viên.',
            'student_roster_version.size' => 'Phiên bản danh sách học viên không hợp lệ.',
            'trang_thai.required' => 'Vui lòng chọn trạng thái lớp.',
            'trang_thai.in' => 'Trạng thái lớp không hợp lệ.',
            'visibility.required' => 'Vui lòng chọn quyền truy cập lớp.',
            'visibility.in' => 'Quyền truy cập lớp không hợp lệ.',
            'so_buoi_hv_nghi_toi_da.required_without' => 'Vui lòng nhập số buổi học viên được nghỉ khi không chọn bộ quy định.',
            'so_buoi_gv_nghi_toi_da.required_without' => 'Vui lòng nhập số buổi giáo viên được nghỉ khi không chọn bộ quy định.',
            'loai_hinh_hoc.required' => 'Vui lòng chọn ít nhất một loại hình học tập.',
            'loai_hinh_hoc.array' => 'Loại hình học tập không hợp lệ.',
            'loai_hinh_hoc.min' => 'Vui lòng chọn ít nhất một loại hình học tập.',
            'ngay_bat_dau.required' => 'Vui lòng nhập ngày bắt đầu.',
            'ngay_bat_dau.date_format' => 'Ngày bắt đầu không đúng định dạng.',
            'ngay_ket_thuc.required' => 'Vui lòng nhập ngày kết thúc.',
            'ngay_ket_thuc.date_format' => 'Ngày kết thúc không đúng định dạng.',
            'ngay_ket_thuc.after_or_equal' => 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu.',
            'of_lich_thu.*.in' => 'Lịch học trực tiếp chứa ngày không hợp lệ.',
            'tt_lich_thu.*.in' => 'Lịch học trực tuyến chứa ngày không hợp lệ.',
            'of_lich_thu_gio.*.bat_dau.date_format' => 'Giờ bắt đầu lịch trực tiếp không hợp lệ.',
            'of_lich_thu_gio.*.ket_thuc.date_format' => 'Giờ kết thúc lịch trực tiếp không hợp lệ.',
            'of_schedule_layout.in' => 'Kiểu thiết lập lịch trực tiếp không hợp lệ.',
            'of_detailed_sessions.max' => 'Lịch trực tiếp chi tiết vượt quá số buổi tối đa cho phép.',
            'of_detailed_sessions.*.date.required' => 'Vui lòng chọn ngày học cho từng buổi trực tiếp.',
            'of_detailed_sessions.*.date.date_format' => 'Ngày học trực tiếp không đúng định dạng.',
            'of_detailed_sessions.*.bat_dau.required' => 'Vui lòng nhập giờ bắt đầu cho từng buổi trực tiếp.',
            'of_detailed_sessions.*.bat_dau.date_format' => 'Giờ bắt đầu của buổi trực tiếp không hợp lệ.',
            'of_detailed_sessions.*.ket_thuc.required' => 'Vui lòng nhập giờ kết thúc cho từng buổi trực tiếp.',
            'of_detailed_sessions.*.ket_thuc.date_format' => 'Giờ kết thúc của buổi trực tiếp không hợp lệ.',
            'tt_lich_thu_gio.*.bat_dau.date_format' => 'Giờ bắt đầu lịch trực tuyến không hợp lệ.',
            'tt_lich_thu_gio.*.ket_thuc.date_format' => 'Giờ kết thúc lịch trực tuyến không hợp lệ.',
            'tt_schedule_layout.in' => 'Kiểu thiết lập lịch trực tuyến không hợp lệ.',
            'tt_detailed_sessions.max' => 'Lịch chi tiết vượt quá số buổi tối đa cho phép.',
            'tt_detailed_sessions.*.date.required' => 'Vui lòng chọn ngày học cho từng buổi trực tuyến.',
            'tt_detailed_sessions.*.date.date_format' => 'Ngày học trực tuyến không đúng định dạng.',
            'tt_detailed_sessions.*.bat_dau.required' => 'Vui lòng nhập giờ bắt đầu cho từng buổi trực tuyến.',
            'tt_detailed_sessions.*.bat_dau.date_format' => 'Giờ bắt đầu của buổi trực tuyến không hợp lệ.',
            'tt_detailed_sessions.*.ket_thuc.required' => 'Vui lòng nhập giờ kết thúc cho từng buổi trực tuyến.',
            'tt_detailed_sessions.*.ket_thuc.date_format' => 'Giờ kết thúc của buổi trực tuyến không hợp lệ.',
        ];
    }

    /**
     * Get student import file rules.
     *
     * @return array
     */
    private function studentImportFileRules(): array
    {
        return [
            'required',
            'file',
            'extensions:' . implode(',', CenterClassStudentAssignmentConstants::IMPORT_EXTENSIONS),
            'mimetypes:' . implode(',', CenterClassStudentAssignmentConstants::IMPORT_MIME_TYPES),
            'max:' . CenterClassStudentAssignmentConstants::IMPORT_MAX_FILE_SIZE_KB,
        ];
    }

    /**
     * Prepare the complete class code for class creation.
     *
     * @param Request $request
     *
     * @return void
     */
    private function prepareStoreClassCode(Request $request): void
    {
        $suffix = trim((string)$request->input('ma_lop_suffix'));

        $request->merge([
            'ma_lop_suffix' => $suffix,
            'ma_lop' => '' !== $suffix ? date('Y-m') . '-' . $suffix : '',
        ]);
    }
}
