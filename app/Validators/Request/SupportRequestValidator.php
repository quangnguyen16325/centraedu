<?php

namespace App\Validators\Request;

use App\Constants\SupportRequestConstants;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupportRequestValidator
{
    /**
     * Validate support request creation inputs.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateCreate(Request $request): array
    {
        $allowedMimes = implode(',', SupportRequestConstants::ALLOWED_EXTENSIONS);
        $maxSize = SupportRequestConstants::MAX_FILE_SIZE_KB;
        $isAdmin = $request->routeIs('ad.center.support.*') || $request->is('admincp/*');

        return $request->validate([
            'title' => 'required|string|max:255',
            'category' => ['nullable', 'string', Rule::in(array_keys(SupportRequestConstants::CATEGORIES))],
            'priority' => ['nullable', 'string', Rule::in(SupportRequestConstants::PRIORITIES)],
            'description' => 'required|string|max:5000',
            'requester_name' => ($isAdmin ? 'required' : 'nullable') . '|string|max:255',
            'requester_email' => 'nullable|email|max:255',
            'requester_phone' => 'nullable|string|max:30',
            'source_channel' => [$isAdmin ? 'required' : 'nullable', 'string', Rule::in(array_keys(SupportRequestConstants::SOURCE_CHANNELS))],
            'attachments' => 'nullable',
            'attachments.*' => "nullable|file|mimes:{$allowedMimes}|max:{$maxSize}",
        ], [
            'title.required' => 'Vui lòng nhập tiêu đề yêu cầu hỗ trợ.',
            'title.max' => 'Tiêu đề không được vượt quá 255 ký tự.',
            'category.in' => 'Danh mục hỗ trợ đã chọn không hợp lệ.',
            'priority.in' => 'Độ ưu tiên đã chọn không hợp lệ.',
            'description.required' => 'Vui lòng nhập mô tả chi tiết yêu cầu.',
            'description.max' => 'Nội dung mô tả không vượt quá 5000 ký tự.',
            'requester_name.required' => 'Vui lòng nhập tên người cần hỗ trợ.',
            'requester_email.email' => 'Email người cần hỗ trợ không hợp lệ.',
            'source_channel.in' => 'Kênh tiếp nhận không hợp lệ.',
            'source_channel.required' => 'Vui lòng chọn kênh tiếp nhận.',
            'attachments.*.mimes' => 'Tệp đính kèm phải là tệp hình ảnh (JPG, JPEG, PNG, GIF, WEBP).',
            'attachments.*.max' => 'Dung lượng tệp hình ảnh không được vượt quá 10MB.',
            'attachments.*.uploaded' => 'Tệp hình ảnh không thể tải lên (dung lượng vượt quá giới hạn máy chủ hoặc tệp bị lỗi).',
        ]);
    }

    /**
     * Validate the enabled support category selection.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateCategories(Request $request): array
    {
        return $request->validate([
            'enabled_categories' => ['sometimes', 'array', 'max:' . count(SupportRequestConstants::CATEGORIES)],
            'enabled_categories.*' => ['required', 'string', 'distinct', Rule::in(array_keys(SupportRequestConstants::CATEGORIES))],
        ], [
            'enabled_categories.array' => 'Danh sách danh mục hỗ trợ không hợp lệ.',
            'enabled_categories.*.in' => 'Danh mục hỗ trợ đã chọn không hợp lệ.',
        ]);
    }

    /**
     * Validate status update inputs.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateStatusUpdate(Request $request): array
    {
        return $request->validate([
            'status' => ['required', 'string', Rule::in(SupportRequestConstants::STATUSES)],
            'priority' => ['nullable', 'string', Rule::in(SupportRequestConstants::PRIORITIES)],
            'response_note' => 'required_if:status,' . SupportRequestConstants::STATUS_REJECTED . '|nullable|string|max:2000',
        ], [
            'status.required' => 'Vui lòng chọn trạng thái cần cập nhật.',
            'status.in' => 'Trạng thái không hợp lệ.',
            'priority.in' => 'Mức độ ưu tiên không hợp lệ.',
            'response_note.required_if' => 'Vui lòng nhập rõ lý do khi chọn trạng thái Không xử lý.',
            'response_note.max' => 'Lý do không được vượt quá 2000 ký tự.',
        ]);
    }
}
