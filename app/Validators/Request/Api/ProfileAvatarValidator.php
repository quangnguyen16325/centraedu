<?php

namespace App\Validators\Request\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ProfileAvatarValidator
{
    /**
     * Validate the multipart profile image without trusting its filename.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validate(Request $request): array
    {
        return Validator::make($request->all(), [
            'avatar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:max_width=4096,max_height=4096',
        ], [
            'avatar.required' => 'Vui lòng gửi tệp ảnh trong trường avatar bằng multipart/form-data.',
            'avatar.image' => 'Tệp tải lên phải là ảnh JPG, JPEG, PNG hoặc WebP.',
            'avatar.mimes' => 'Ảnh đại diện chỉ hỗ trợ JPG, JPEG, PNG hoặc WebP.',
            'avatar.max' => 'Ảnh đại diện không được vượt quá 2 MB.',
            'avatar.dimensions' => 'Kích thước ảnh đại diện không được vượt quá 4096 × 4096 pixel.',
            'avatar.uploaded' => 'Không tải được ảnh lên. Vui lòng chọn lại ảnh và thử lại.',
        ])->validate();
    }
}
