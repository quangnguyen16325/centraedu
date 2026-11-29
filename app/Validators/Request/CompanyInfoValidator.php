<?php

namespace App\Validators\Request;

use Illuminate\Http\Request;

class CompanyInfoValidator
{
    /**
     * Validate company info update request inputs.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateUpdate(Request $request): array
    {
        return $request->validate([
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,svg|max:5120',
            'name' => 'required|string|max:255',
            'phone' => ['nullable', 'string', 'max:50', 'regex:/^[0-9\+\-\.\s\(\)]{8,20}$/'],
            'hotline' => ['nullable', 'string', 'max:50', 'regex:/^[0-9\+\-\.\s\(\)]{8,20}$/'],
            'email' => ['nullable', 'string', 'email:rfc,filter', 'max:255'],
            'address' => 'nullable|string|max:500',
            'introduction' => 'nullable|string|max:10000',
        ], [
            'avatar.image' => 'Ảnh đại diện công ty phải là một tập tin hình ảnh.',
            'avatar.mimes' => 'Ảnh đại diện công ty chỉ chấp nhận các định dạng: JPEG, PNG, JPG, GIF, WEBP, SVG.',
            'avatar.max' => 'Dung lượng ảnh đại diện không được vượt quá 5MB.',
            'name.required' => 'Vui lòng nhập tên công ty.',
            'name.max' => 'Tên công ty không được vượt quá 255 ký tự.',
            'phone.max' => 'Số điện thoại không được vượt quá 50 ký tự.',
            'phone.regex' => 'Số điện thoại không đúng định dạng (VD: 0236 312 3456, 0905 123 456).',
            'hotline.max' => 'Hotline không được vượt quá 50 ký tự.',
            'hotline.regex' => 'Hotline không đúng định dạng (VD: 1900 6789, 0905 123 456).',
            'email.email' => 'Địa chỉ email không đúng định dạng (VD: contact@company.edu.vn).',
            'email.max' => 'Email không được vượt quá 255 ký tự.',
            'address.max' => 'Địa chỉ không được vượt quá 500 ký tự.',
            'introduction.max' => 'Nội dung giới thiệu không được vượt quá 10,000 ký tự.',
        ]);
    }
}
