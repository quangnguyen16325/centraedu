<?php

namespace App\Validators\Request;

use App\Constants\CenterLmsConfigConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CenterLmsConfigValidator
{
    /**
     * Validate LMS connection store payload.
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
     * Validate LMS connection update payload.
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
     * Validate LMS connection filters payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateFilters(Request $request): array
    {
        $types = array_keys(CenterLmsConfigConstants::TYPES);

        return Validator::make($request->all(), [
            'keyword' => ['nullable', 'string', 'max:255'],
            'loai' => ['nullable', 'string', 'in:' . implode(',', $types)],
            'trang_thai' => ['nullable', 'in:0,1'],
        ])->validate();
    }

    /**
     * Validate editable connection fields without database access.
     *
     * @param Request $request
     *
     * @return array
     */
    private function validatePayload(Request $request): array
    {
        return Validator::make($request->all(), [
            'ten_he_thong' => ['required', 'string', 'max:255'],
            'loai' => ['nullable', 'string', 'in:' . implode(',', array_keys(CenterLmsConfigConstants::TYPES))],
            'center_lhp_id' => ['nullable', 'integer', 'min:1'],
            'api_url' => ['nullable', 'url', 'max:500', 'starts_with:http://,https://'],
            'api_key' => ['nullable', 'string', 'max:255'],
            'api_secret' => ['nullable', 'string', 'max:255'],
            'ghi_chu' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'required' => 'Vui lòng nhập :attribute.',
            'string' => ':attribute phải là chuỗi ký tự.',
            'max.string' => ':attribute không được vượt quá :max ký tự.',
            'in' => ':attribute không hợp lệ.',
            'integer' => ':attribute không hợp lệ.',
            'min' => ':attribute không hợp lệ.',
            'boolean' => ':attribute không hợp lệ.',
            'url' => 'Vui lòng nhập URL hợp lệ.',
            'starts_with' => 'URL phải bắt đầu bằng http:// hoặc https://.',
        ], [
            'ten_he_thong' => 'tên hệ thống LMS',
            'loai' => 'loại hệ thống',
            'center_lhp_id' => 'lớp học liên kết',
            'api_url' => 'API URL',
            'api_key' => 'API Key / Token',
            'api_secret' => 'API Secret',
            'ghi_chu' => 'ghi chú',
            'is_active' => 'trạng thái',
        ])->validate();
    }
}
