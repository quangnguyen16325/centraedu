<?php

namespace App\Validators\Request;

use App\Constants\CenterUserRoleConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PhongDTRequestValidator
{
    /**
     * Validate store or update staff request payload.
     *
     * @param Request $request
     * @param int|null $staffId
     *
     * @return array
     */
    public function validateStaffSave(Request $request, ?int $staffId = null, ?string $currentEmail = null): array
    {
        $allowedRoles = implode(',', [
            CenterUserRoleConstants::ROLE_ADMIN,
            CenterUserRoleConstants::ROLE_CTV,
            CenterUserRoleConstants::ROLE_COVAN,
        ]);

        return Validator::make($request->all(), [
            'ho_ten' => ['required', 'string', 'max:200', 'regex:/^(?=.*\p{L})[\p{L}\s]+$/u'],
            'email' => [
                'required',
                'email',
                'max:200',
                Rule::unique('table_center_phong_dt', 'email')->ignore($staffId),
                Rule::unique('table_user_permissions', 'email')->ignore($currentEmail, 'email'),
                Rule::unique('table_giangvien', 'email')->ignore($currentEmail, 'email'),
            ],
            'password' => [$staffId ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => [$staffId ? 'nullable' : 'required', 'required_with:password', 'same:password'],
            'sdt' => ['required', 'string', 'min:8', 'max:20', 'regex:/^(?=(?:\D*\d){8,})[0-9+().\s-]+$/'],
            'chuc_vu' => ['nullable', 'string', 'max:200'],
            'phong_ban' => ['nullable', 'string', 'max:200'],
            'role' => ['required', 'string', 'in:' . $allowedRoles],
            'ghi_chu' => ['nullable', 'string', 'max:2000'],
            'trang_thai' => ['nullable', 'boolean'],
            'program_ids' => ['nullable', 'array'],
            'program_ids.*' => ['integer', 'distinct', Rule::exists('table_center_program', 'id')->whereNull('deleted_at')],
            'avatar' => ['nullable', 'file', 'image', 'max:5120'],
        ], [
            'ho_ten.required' => 'Vui lòng nhập họ tên nhân sự.',
            'ho_ten.string' => 'Họ tên phải là chuỗi ký tự.',
            'ho_ten.max' => 'Họ tên không được vượt quá 200 ký tự.',
            'ho_ten.regex' => 'Họ tên chỉ được chứa chữ cái và khoảng trắng.',
            'email.required' => 'Vui lòng nhập địa chỉ email.',
            'email.email' => 'Địa chỉ email không đúng định dạng.',
            'email.max' => 'Địa chỉ email không được vượt quá 200 ký tự.',
            'email.unique' => 'Địa chỉ email này đã được sử dụng cho nhân sự khác.',
            'password.string' => 'Mật khẩu phải là chuỗi ký tự.',
            'password.required' => 'Vui lòng nhập mật khẩu đăng nhập cho nhân sự.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Mật khẩu nhập lại không khớp với mật khẩu.',
            'password_confirmation.required_with' => 'Vui lòng nhập lại mật khẩu.',
            'password_confirmation.same' => 'Mật khẩu nhập lại không khớp với mật khẩu.',
            'sdt.string' => 'Số điện thoại phải là chuỗi ký tự.',
            'sdt.required' => 'Vui lòng nhập số điện thoại.',
            'sdt.min' => 'Số điện thoại phải có ít nhất 8 ký tự.',
            'sdt.max' => 'Số điện thoại không được vượt quá 20 ký tự.',
            'sdt.regex' => 'Số điện thoại không đúng định dạng hoặc chưa đủ 8 chữ số.',
            'chuc_vu.string' => 'Chức vụ phải là chuỗi ký tự.',
            'chuc_vu.max' => 'Chức vụ không được vượt quá 200 ký tự.',
            'phong_ban.string' => 'Phòng ban phải là chuỗi ký tự.',
            'phong_ban.max' => 'Phòng ban không được vượt quá 200 ký tự.',
            'role.required' => 'Vui lòng chọn chức năng hoặc vai trò.',
            'role.in' => 'Chức năng hoặc vai trò đã chọn không hợp lệ.',
            'ghi_chu.string' => 'Ghi chú phải là chuỗi ký tự.',
            'ghi_chu.max' => 'Ghi chú không được vượt quá 2000 ký tự.',
            'trang_thai.boolean' => 'Trạng thái nhân sự không hợp lệ.',
            'program_ids.array' => 'Danh sách chương trình quản lý không hợp lệ.',
            'program_ids.*.integer' => 'Chương trình quản lý đã chọn không hợp lệ.',
            'program_ids.*.distinct' => 'Chương trình quản lý không được chọn trùng.',
            'program_ids.*.exists' => 'Một chương trình quản lý đã chọn không còn tồn tại.',
            'avatar.file' => 'Ảnh đại diện tải lên không hợp lệ.',
            'avatar.image' => 'Ảnh đại diện phải là tệp hình ảnh.',
            'avatar.max' => 'Ảnh đại diện không được vượt quá 5 MB.',
        ], [
            'ho_ten' => 'họ tên',
            'email' => 'email',
            'password' => 'mật khẩu',
            'password_confirmation' => 'nhập lại mật khẩu',
            'sdt' => 'số điện thoại',
            'chuc_vu' => 'chức vụ',
            'phong_ban' => 'phòng ban',
            'role' => 'chức năng / vai trò',
            'ghi_chu' => 'ghi chú',
            'trang_thai' => 'trạng thái',
            'program_ids' => 'chương trình quản lý',
            'avatar' => 'ảnh đại diện',
        ])->validate();
    }

    public function validateStaffFilters(Request $request): array
    {
        return Validator::make($request->query(), [
            'search' => ['nullable', 'string', 'max:200'],
            'trang_thai' => ['nullable', Rule::in(['0', '1'])],
            'role' => ['nullable', Rule::in(array_keys(CenterUserRoleConstants::getRoles()))],
            'program_id' => ['nullable', 'integer', Rule::exists('table_center_program', 'id')->whereNull('deleted_at')],
            'page' => ['nullable', 'integer', 'min:1'],
        ])->validate();
    }
}
