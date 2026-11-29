<?php

namespace App\Validators\Request;

use App\Constants\CenterCertificateTemplateConstants;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminCertTemplateValidator
{
    /**
     * Validate certificate template creation inputs.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateStore(Request $request): array
    {
        return $this->validatePayload($request);
    }

    /**
     * Validate certificate template update inputs.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateUpdate(Request $request): array
    {
        return $this->validatePayload($request);
    }

    /**
     * Validate certificate template status update inputs.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateStatus(Request $request): array
    {
        return $request->validate([
            'status' => ['required', 'string', Rule::in(['public', 'private', 'archived'])],
        ], [
            'status.required' => 'Vui lòng chọn trạng thái phôi.',
            'status.in' => 'Trạng thái phôi không hợp lệ.',
        ]);
    }

    /**
     * Validate shared certificate template inputs.
     *
     * @param Request $request
     *
     * @return array
     */
    private function validatePayload(Request $request): array
    {
        $allowedExtensions = implode(',', CenterCertificateTemplateConstants::ALLOWED_FILE_EXTENSIONS);

        return $request->validate([
            'ten' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'visibility' => ['required', 'string', Rule::in(['public', 'private', 'archived'])],
            'orientation' => ['nullable', 'string', Rule::in(CenterCertificateTemplateConstants::ORIENTATIONS)],
            'paper_size' => ['nullable', 'string', Rule::in(CenterCertificateTemplateConstants::PAPER_SIZES)],
            'html_content' => ['nullable', 'string'],
            'coordinates_json' => ['nullable', 'string'],
            'template_file' => [
                'nullable',
                'file',
                "mimes:{$allowedExtensions}",
                'mimetypes:application/pdf,image/png,image/jpeg',
                'max:' . CenterCertificateTemplateConstants::MAX_FILE_SIZE_KB,
            ],
        ], [
            'ten.required' => 'Vui lòng nhập tên phôi chứng chỉ.',
            'ten.max' => 'Tên phôi chứng chỉ không được vượt quá 100 ký tự.',
            'visibility.required' => 'Vui lòng chọn trạng thái hiển thị.',
            'visibility.in' => 'Trạng thái hiển thị không hợp lệ.',
            'orientation.required' => 'Vui lòng chọn hướng xoay giấy.',
            'orientation.in' => 'Hướng xoay giấy không hợp lệ.',
            'paper_size.required' => 'Vui lòng chọn khổ giấy.',
            'paper_size.in' => 'Khổ giấy không hợp lệ.',
            'template_file.file' => 'File phôi chứng chỉ không hợp lệ.',
            'template_file.mimes' => 'File phôi chỉ chấp nhận định dạng PDF, PNG, JPG hoặc JPEG.',
            'template_file.mimetypes' => 'Nội dung file phôi không đúng định dạng cho phép.',
            'template_file.max' => 'Dung lượng file phôi không được vượt quá 10MB.',
            'template_file.uploaded' => 'File phôi upload thất bại. Vui lòng kiểm tra dung lượng file hoặc cấu hình máy chủ.',
        ]);
    }
}
