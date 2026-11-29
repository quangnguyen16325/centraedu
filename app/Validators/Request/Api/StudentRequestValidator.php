<?php

namespace App\Validators\Request\Api;

use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterDonNghiConstants;
use App\Constants\SupportRequestConstants;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentRequestValidator
{
    /**
     * Validate leave request filters.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateLeaveFilters(Request $request): array
    {
        return $request->validate([
            'class_id' => 'nullable|integer|min:1',
            'status' => ['nullable', 'string', Rule::in(array_keys(CenterDonNghiConstants::STATUS_FILTER_OPTIONS))],
            'from_date' => 'nullable|date_format:Y-m-d',
            'to_date' => 'nullable|date_format:Y-m-d|after_or_equal:from_date',
            'search' => 'nullable|string|max:255',
            'page' => 'nullable|integer|min:1',
        ]);
    }

    /**
     * Validate leave request creation inputs.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateLeaveCreate(Request $request): array
    {
        return $request->validate([
            'class_id' => 'required|integer|min:1',
            'session_id' => 'required|integer|min:1',
            'session_type' => ['required', 'string', Rule::in([
                CenterClassSessionConstants::MODE_ONLINE,
                CenterClassSessionConstants::MODE_OFFLINE,
            ])],
            'reason' => 'required|string|max:1000',
            'evidence' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:5120',
            'idempotency_key' => 'required|uuid',
        ], [
            'class_id.required' => 'Vui lòng chọn lớp học.',
            'session_id.required' => 'Vui lòng chọn buổi học muốn xin nghỉ.',
            'session_type.required' => 'Vui lòng cung cấp loại buổi học.',
            'session_type.in' => 'Loại buổi học không hợp lệ.',
            'reason.required' => 'Vui lòng nhập lý do xin nghỉ.',
            'evidence.mimes' => 'Tệp minh chứng phải là ảnh JPG, PNG, GIF hoặc PDF.',
            'evidence.max' => 'Dung lượng tệp minh chứng không được vượt quá 5MB.',
            'idempotency_key.required' => 'Vui lòng cung cấp mã chống gửi trùng.',
            'idempotency_key.uuid' => 'Mã chống gửi trùng không đúng định dạng UUID.',
        ]);
    }

    /**
     * Validate support request filters.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateSupportFilters(Request $request): array
    {
        return $request->validate([
            'category' => ['nullable', 'string', Rule::in(array_keys(SupportRequestConstants::CATEGORIES))],
            'status' => ['nullable', 'string', Rule::in(SupportRequestConstants::STATUSES)],
            'search' => 'nullable|string|max:255',
            'page' => 'nullable|integer|min:1',
        ]);
    }

    /**
     * Validate support request creation inputs.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateSupportCreate(Request $request): array
    {
        $allowedMimes = implode(',', SupportRequestConstants::ALLOWED_EXTENSIONS);
        $maxSize = SupportRequestConstants::MAX_FILE_SIZE_KB;

        return $request->validate([
            'title' => 'required|string|max:255',
            'category' => ['nullable', 'string', Rule::in(array_keys(SupportRequestConstants::CATEGORIES))],
            'description' => 'required|string|max:5000',
            'attachment' => "nullable|file|mimes:{$allowedMimes}|max:{$maxSize}",
            'idempotency_key' => 'required|uuid',
        ], [
            'title.required' => 'Vui lòng nhập tiêu đề yêu cầu hỗ trợ.',
            'category.in' => 'Danh mục hỗ trợ đã chọn không hợp lệ.',
            'description.required' => 'Vui lòng nhập mô tả chi tiết yêu cầu.',
            'attachment.mimes' => 'Tệp đính kèm phải là ảnh JPG, JPEG, PNG, GIF hoặc WEBP.',
            'attachment.max' => 'Dung lượng ảnh đính kèm không được vượt quá 10MB.',
            'idempotency_key.required' => 'Vui lòng cung cấp mã chống gửi trùng.',
            'idempotency_key.uuid' => 'Mã chống gửi trùng không đúng định dạng UUID.',
        ]);
    }
}
