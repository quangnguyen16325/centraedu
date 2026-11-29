<?php

namespace App\Validators\Request;

use App\Constants\SessionEvaluationConstants;
use App\Constants\CenterLearningModeConstants;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SessionEvaluationValidator
{
    /**
     * Validate lesson filters without redirecting an invalid GET request.
     *
     * @param array $data
     *
     * @return array
     */
    public function filters(array $data): array
    {
        $validator = Validator::make($data, [
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => array_filter(['nullable', 'date_format:Y-m-d', !empty($data['date_from']) ? 'after_or_equal:date_from' : null]),
            'learning_mode' => ['nullable', Rule::in(CenterLearningModeConstants::SESSION_MODES)],
        ], [
            '*.date_format' => 'Vui lòng nhập ngày hợp lệ.',
            'date_to.after_or_equal' => 'Ngày bắt đầu không thể lớn hơn ngày kết thúc.',
            'learning_mode.in' => 'Hình thức học không hợp lệ.',
        ]);
        $valid = !$validator->fails();

        return ['values' => $valid ? $validator->validated() : [], 'errors' => $validator->errors()];
    }

    /**
     * Validate student session feedback.
     *
     * @param array $data
     *
     * @return array
     */
    public function submission(array $data): array
    {
        return Validator::make($data, [
            'diem_so' => ['required', 'integer', 'between:1,5'],
            'nhan_xet' => ['nullable', 'string', 'max:' . SessionEvaluationConstants::MAX_COMMENT_LENGTH],
            'gop_y' => ['nullable', 'string', 'max:' . SessionEvaluationConstants::MAX_SUGGESTION_LENGTH],
        ], [
            'diem_so.required' => 'Vui lòng chọn điểm đánh giá.',
            'diem_so.integer' => 'Điểm đánh giá phải là số nguyên từ 1 đến 5.',
            'diem_so.between' => 'Điểm đánh giá phải từ 1 đến 5.',
            '*.string' => 'Nội dung không hợp lệ.',
            'nhan_xet.max' => 'Nhận xét không được vượt quá 500 ký tự.',
            'gop_y.max' => 'Góp ý không được vượt quá 300 ký tự.',
        ])->validate();
    }

    /**
     * Validate a moderation action.
     *
     * @param array $data
     *
     * @return array
     */
    public function moderation(array $data): array
    {
        return Validator::make($data, [
            'ids' => ['required', 'array', 'min:1', 'max:50'],
            'ids.*' => ['required', 'integer', 'min:1', 'distinct'],
            'status' => ['required', Rule::in(array_keys(SessionEvaluationConstants::LABELS))],
            'reason' => ['required', 'string', 'max:1000'],
        ], [
            'ids.required' => 'Vui lòng chọn ít nhất một đánh giá.',
            'ids.max' => 'Chỉ xử lý tối đa 50 đánh giá mỗi lần.',
            'status.required' => 'Vui lòng chọn thao tác kiểm duyệt.',
            'reason.required' => 'Vui lòng nhập lý do kiểm duyệt.',
            'reason.max' => 'Lý do không được vượt quá 1.000 ký tự.',
            'status.in' => 'Thao tác kiểm duyệt không hợp lệ.',
        ])->validate();
    }
}
