<?php

namespace App\Validators\Request;

use App\Constants\CenterClassroomWorkspaceConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CenterClassroomWorkspaceValidator
{
    /**
     * Validate a material upload request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateUpload(Request $request): array
    {
        return Validator::make($request->all(), [
            'file' => [
                'required',
                'file',
                'max:' . CenterClassroomWorkspaceConstants::MAX_UPLOAD_KILOBYTES,
                'mimes:pdf,ppt,pptx,doc,docx,xls,xlsx,zip',
            ],
            'is_primary' => ['nullable', 'boolean'],
        ], [
            'file.required' => 'Vui lòng chọn tài liệu.',
            'file.mimes' => 'Định dạng tài liệu không được hỗ trợ.',
            'file.max' => 'Tài liệu không được vượt quá 50 MB.',
        ])->validate();
    }

    /**
     * Validate an existing material attachment request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateAttach(Request $request): array
    {
        return Validator::make($request->all(), [
            'source_type' => [
                'required',
                Rule::in(CenterClassroomWorkspaceConstants::ATTACHABLE_SOURCE_TYPES),
            ],
            'source_id' => ['required', 'integer', 'min:1'],
            'is_primary' => ['nullable', 'boolean'],
        ])->validate();
    }

    /**
     * Validate a bounded library search.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateSources(Request $request): array
    {
        return Validator::make($request->all(), ['q' => ['nullable', 'string', 'max:100']])->validate();
    }

    /**
     * Validate a safe external hyperlink without making server-side requests.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateExternalLink(Request $request): array
    {
        return Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:180'],
            'url' => ['required', 'string', 'max:2048', 'url', function ($attribute, $value, $fail): void {
                $parts = parse_url($value);
                $host = strtolower($parts['host'] ?? '');

                if ('https' !== ($parts['scheme'] ?? '') || isset($parts['user']) || isset($parts['pass']) || !str_contains($host, '.') || str_ends_with($host, '.local') || str_ends_with($host, '.localhost') || (filter_var($host, FILTER_VALIDATE_IP) && !filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE))) {
                    $fail('Hãy nhập liên kết HTTPS công khai, không chứa tài khoản hoặc địa chỉ mạng nội bộ.');
                }
            }],
        ])->validate();
    }

    /**
     * Validate material ordering input.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateOrder(Request $request): array
    {
        return Validator::make($request->all(), [
            'material_ids' => ['required', 'array'],
            'material_ids.*' => ['integer', 'min:1', 'distinct'],
        ])->validate();
    }

    /**
     * Validate primary material input.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validatePrimary(Request $request): array
    {
        return Validator::make($request->all(), [
            'material_id' => ['nullable', 'integer', 'min:1'],
        ])->validate();
    }

    /**
     * Validate presentation state input.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validatePresentation(Request $request): array
    {
        return Validator::make($request->all(), [
            'material_id' => ['nullable', 'integer', 'min:1'],
            'page' => ['required', 'integer', 'min:1'],
            'closed' => ['nullable', 'boolean'],
        ])->validate();
    }

    /**
     * Validate note input.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateNote(Request $request): array
    {
        return Validator::make($request->all(), [
            'scope' => [
                'required',
                Rule::in(CenterClassroomWorkspaceConstants::NOTE_SCOPES),
            ],
            'content' => [
                'nullable',
                'string',
                'max:' . CenterClassroomWorkspaceConstants::MAX_NOTE_LENGTH,
            ],
        ])->validate();
    }

    /**
     * Validate an annotation snapshot request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateAnnotation(Request $request): array
    {
        return Validator::make($request->all(), [
            'material_id' => ['required', 'integer', 'min:1'],
            'page' => ['required', 'integer', 'min:1'],
            'snapshot' => [
                'present',
                'array',
                function (string $attribute, mixed $value, callable $fail): void {
                    $encoded = json_encode($value);

                    if (false === $encoded || strlen($encoded) > CenterClassroomWorkspaceConstants::MAX_ANNOTATION_LENGTH) {
                        $fail('Dữ liệu ghi chú trên slide vượt quá giới hạn.');
                    }
                },
            ],
        ])->validate();
    }

    /**
     * Validate the student annotation permission.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validatePermission(Request $request): array
    {
        return Validator::make($request->all(), [
            CenterClassroomWorkspaceConstants::PERMISSION_STUDENT_ANNOTATE => ['required', 'boolean'],
        ])->validate();
    }
}
