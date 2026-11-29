<?php

namespace App\Validators\Request;

use App\Constants\BbbConstants;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class BbbPrejoinValidator
{
    /**
     * Validate a public participant name and device states.
     *
     * @param array $data
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateGuest(array $data): array
    {
        $data['name'] = is_string($data['name'] ?? null) ? trim($data['name']) : ($data['name'] ?? null);

        return Validator::make($data, [
            'name' => ['required', 'string', 'max:' . BbbConstants::PUBLIC_NAME_MAX_LENGTH, 'regex:/^[^<>\\x00-\\x1F\\x7F]+$/u'],
            'microphone_enabled' => ['sometimes', 'required', 'boolean'],
            'camera_enabled' => ['sometimes', 'required', 'boolean'],
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'name.max' => 'Họ và tên quá dài.',
            'name.regex' => 'Họ và tên chứa ký tự không hợp lệ.',
        ])->validate();
    }

    /**
     * Validate optional prejoin device states.
     *
     * @param array $data
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateMedia(array $data): array
    {
        return Validator::make($data, [
            'microphone_enabled' => ['sometimes', 'required', 'boolean'],
            'camera_enabled' => ['sometimes', 'required', 'boolean'],
        ])->validate();
    }
}
