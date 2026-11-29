<?php

namespace App\Validators\Request;

use App\Constants\CenterSurveyConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CenterSurveyValidator
{
    /**
     * Validate index list search/filter inputs.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateListRequest(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'keyword' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', Rule::in([
                CenterSurveyConstants::STATUS_DRAFT,
                CenterSurveyConstants::STATUS_ACTIVE,
                CenterSurveyConstants::STATUS_CLOSED,
            ])],
            'program_id' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', Rule::in(CenterSurveyConstants::ALLOWED_PER_PAGES)],
        ]);

        return $validator->validated();
    }

    /**
     * Validate survey save/update inputs.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateSaveRequest(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'ten' => ['required', 'string', 'max:255'],
            'mo_ta' => ['required', 'string'],
            'program_id' => ['required', 'integer', 'min:1'],
            'trang_thai' => ['required', 'string', Rule::in([
                CenterSurveyConstants::STATUS_DRAFT,
                CenterSurveyConstants::STATUS_ACTIVE,
                CenterSurveyConstants::STATUS_CLOSED,
            ])],
            'ngay_bat_dau' => ['required', 'date'],
            'ngay_ket_thuc' => ['required', 'date', 'after_or_equal:ngay_bat_dau'],
            'form_style' => ['nullable', 'string', Rule::in([
                CenterSurveyConstants::STYLE_GOOGLE_FORM,
                CenterSurveyConstants::STYLE_PHIEU_DIEN,
            ])],
            'questions_json' => ['nullable', 'string'],
        ], [
            'ten.required' => 'Vui lòng nhập tên khảo sát',
            'mo_ta.required' => 'Vui lòng nhập mô tả khảo sát',
            'program_id.required' => 'Vui lòng chọn chương trình đào tạo',
            'trang_thai.required' => 'Vui lòng chọn trạng thái khảo sát',
            'ngay_bat_dau.required' => 'Vui lòng chọn ngày bắt đầu',
            'ngay_ket_thuc.required' => 'Vui lòng chọn ngày kết thúc',
            'ngay_ket_thuc.after_or_equal' => 'Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu',
        ]);

        return $validator->validated();
    }
}
