<?php

namespace App\Validators\Request;

use App\Constants\CenterClassTypeConstants;
use App\Constants\CenterProgramConstants;
use App\Constants\CenterProgramVersionConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Validator as IlluminateValidator;
use Illuminate\Validation\ValidationException;

class CenterProgramWizardValidator
{
    /**
     * Validate wizard create request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateCreate(Request $request): array
    {
        $rules = $this->rules();
        $rules['revision_action'] = 'nullable|in:' . implode(',', [
            CenterProgramVersionConstants::ACTION_SAVE_DRAFT,
            CenterProgramVersionConstants::ACTION_SAVE_PROGRAM,
        ]);
        $rules['thumbnail'] = CenterProgramVersionConstants::ACTION_SAVE_DRAFT === $request->input('revision_action')
            ? 'nullable|image|mimes:jpeg,png,jpg|max:2048'
            : 'required|image|mimes:jpeg,png,jpg|max:2048';

        return Validator::make(
            $request->all(),
            $rules,
            $this->messages(),
            $this->attributes()
        )->validate();
    }

    /**
     * Validate wizard update request.
     *
     * @param Request $request
     * @param bool $requireThumbnail
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateUpdate(Request $request, bool $requireThumbnail): array
    {
        $rules = $this->rules();
        $isDraft = CenterProgramVersionConstants::ACTION_SAVE_DRAFT === $request->input('revision_action');
        $rules['thumbnail'] = $requireThumbnail && !$isDraft
            ? 'required|image|mimes:jpeg,png,jpg|max:2048'
            : 'nullable|image|mimes:jpeg,png,jpg|max:2048';

        $rules['revision_action'] = 'nullable|in:' . implode(',', [
            CenterProgramVersionConstants::ACTION_SAVE_DRAFT,
            CenterProgramVersionConstants::ACTION_SAVE_CURRENT,
            CenterProgramVersionConstants::ACTION_NEW_VERSION,
        ]);

        return Validator::make(
            $request->all(),
            $rules,
            $this->messages(),
            $this->attributes()
        )->validate();
    }

    /**
     * Validate a reusable program completion configuration.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateCompletionConfig(Request $request): array
    {
        $data = $request->only([
            'name', 'program_line', 'attendance_percent', 'homework_percent',
            'midterm_percent', 'final_percent',
        ]);

        if (isset($data['name']) && is_string($data['name'])) {
            $data['name'] = trim($data['name']);
        }

        $validator = Validator::make($data, [
            'name' => 'required|string|max:150',
            'program_line' => 'required|string|max:50',
            'attendance_percent' => 'sometimes|required|integer|between:0,100',
            'homework_percent' => 'sometimes|required|integer|between:0,100',
            'midterm_percent' => 'sometimes|required|integer|between:0,99',
            'final_percent' => 'sometimes|required|integer|between:0,99',
        ], [
            'required' => 'Vui lòng nhập :attribute.',
            'string' => ':attribute phải là văn bản.',
            'max' => ':attribute không được vượt quá :max ký tự.',
            'integer' => ':attribute phải là số nguyên.',
            'between' => ':attribute phải nằm trong khoảng :min–:max%.',
            'in' => 'Vui lòng chọn loại chương trình hợp lệ.',
        ], [
            'name' => 'tên cấu hình',
            'program_line' => 'loại chương trình',
            'attendance_percent' => 'tỷ lệ chuyên cần',
            'homework_percent' => 'tỷ lệ hoàn thành bài tập',
            'midterm_percent' => 'ngưỡng điểm giữa kỳ',
            'final_percent' => 'ngưỡng điểm cuối kỳ',
        ]);

        $validator->after(function (IlluminateValidator $validator) use ($data): void {
            foreach (['attendance_percent', 'homework_percent', 'midterm_percent', 'final_percent'] as $field) {
                if (array_key_exists($field, $data)) {
                    return;
                }
            }

            $validator->errors()->add('conditions', 'Vui lòng chọn ít nhất một điều kiện hoàn thành.');
        });

        return $validator->validate();
    }

    /**
     * Get wizard validation rules.
     *
     * @return array
     */
    private function rules(): array
    {
        $rules = [
            'ten' => 'required|string|max:' . CenterProgramConstants::NAME_MAX_LENGTH,
            'trang_thai' => 'required|in:' . implode(',', [
                CenterProgramConstants::STATUS_ACTIVE,
                CenterProgramConstants::STATUS_ARCHIVED,
            ]),
            'category_id' => 'nullable|integer',
            'program_line' => 'nullable|string|max:50',
            'gia_tu' => 'nullable|numeric|min:0|max:999999999999',
            'so_buoi_hoc' => 'nullable|integer|min:0',
            'tac_gia' => 'nullable|string|max:255',
            'muc_tieu' => 'nullable|string',
            'mota' => 'nullable|string',
            'diem_manh' => 'nullable|string',
            'quy_dinh_dang_ky' => 'nullable|string',
            'dieu_kien_tot_nghiep' => 'nullable|string',
            'completion_config_id' => 'nullable|integer|min:1',
            'cert_bg_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'curriculum_subjects_synced' => 'required|in:1',
            'hocphan_select' => 'prohibited',
            'hocphan_ids' => 'nullable|array',
            'hocphan_ids.*' => 'required|integer|distinct|exists:table_center_monhoc,id',
        ];

        return $rules;
    }

    /**
     * Get wizard validation messages.
     *
     * @return array
     */
    private function messages(): array
    {
        return [
            'required' => 'Vui lòng nhập :attribute.',
            'thumbnail.required' => 'Vui lòng chọn ảnh đại diện.',
            'thumbnail.max' => 'Ảnh đại diện không được vượt quá 2 MB.',
            'ten.max' => 'Tên chương trình không được vượt quá ' . CenterProgramConstants::NAME_MAX_LENGTH . ' ký tự.',
            'cert_bg_file.max' => 'Ảnh nền chứng chỉ không được vượt quá 5 MB.',
            'curriculum_subjects_synced.required' => 'Không thể lưu danh sách môn học. Vui lòng tải lại trang và thử lại.',
            'curriculum_subjects_synced.in' => 'Không thể lưu danh sách môn học. Vui lòng tải lại trang và thử lại.',
            'hocphan_select.prohibited' => 'Bạn đã chọn môn học nhưng chưa bấm Gắn môn.',
            'hocphan_ids.*.exists' => 'Môn học đã chọn không còn tồn tại.',
            'string' => ':attribute phải là chuỗi ký tự.',
            'integer' => ':attribute phải là số nguyên.',
            'image' => ':attribute phải là tệp hình ảnh.',
            'mimes' => ':attribute chỉ hỗ trợ định dạng: :values.',
            'max' => ':attribute không được vượt quá :max ký tự.',
            'min' => ':attribute phải lớn hơn hoặc bằng :min.',
        ];
    }

    /**
     * Get wizard validation attribute labels.
     *
     * @return array
     */
    private function attributes(): array
    {
        return [
            'ten' => 'tên chương trình',
            'thumbnail' => 'ảnh đại diện',
            'category_id' => 'danh mục chương trình',
            'program_line' => 'loại chương trình',
            'gia_tu' => 'học phí từ',
            'so_buoi_hoc' => 'số buổi học',
            'tac_gia' => 'giáo viên chịu trách nhiệm',
            'muc_tieu' => 'mục tiêu chương trình',
            'mota' => 'mô tả chương trình',
            'diem_manh' => 'điểm mạnh chương trình',
            'quy_dinh_dang_ky' => 'quy định đăng ký',
            'dieu_kien_tot_nghiep' => 'điều kiện tốt nghiệp',
            'completion_config_id' => 'cấu hình điều kiện hoàn thành',
            'cert_bg_file' => 'ảnh nền chứng chỉ',
            'hocphan_ids' => 'danh sách môn học',
            'hocphan_ids.*' => 'môn học',
        ];
    }
}
