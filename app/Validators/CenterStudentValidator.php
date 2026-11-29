<?php

namespace App\Validators;

use App\Services\Center\CenterStudentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CenterStudentValidator
{
    /**
     * Validate payload for creating a new center student.
     *
     * @param array|Request $input
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateCreate($input): array
    {
        $data = $input instanceof Request ? $input->all() : $input;
        $data = CenterStudentService::normalizeStudentPayload($data);

        $rules = [
            'masv' => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z0-9.@#_-]+$/', 'unique:table_sinhvien,masv'],
            'ho_ten' => 'required_without:ten|nullable|string|max:255',
            'hodem' => 'nullable|string|max:255',
            'ten' => 'required_without:ho_ten|nullable|string|max:255',
            'ten_hien_thi' => 'nullable|string|max:255',
            'email' => 'required|email|max:255|unique:table_sinhvien,email',
            'sdt_zalo_line' => ['nullable', 'string', 'min:5', 'max:50', 'regex:/^[a-zA-Z0-9\+\-\.\s]+$/'],
            'link_facebook' => ['nullable', 'url', 'max:500', 'regex:/^(https?:\/\/)?(www\.)?(facebook\.com|fb\.com)\/.+$/i'],
            'link_qr_ket_ban' => ['nullable', 'url', 'max:500'],
            'password' => 'required|string|min:6',
            'password_confirmation' => 'required|string|same:password',
            'ngaysinh' => 'nullable|date|before:today',
            'gioitinh' => 'nullable|in:0,1,Nam,Nữ',
            'quoc_gia' => 'nullable|string|max:50',
            'thong_tin_ban_giao' => 'nullable|string|max:2000',
            'trinh_do_dau_vao' => ['nullable', 'string', 'max:100', 'regex:/^[\p{L}0-9\s\-_\.\+\/]+$/u'],
            'mentor_email' => 'nullable|email|max:255',
            'avatar_base64' => 'nullable|string',
        ];

        $messages = [
            'masv.required' => 'Vui lòng nhập mã học viên.',
            'masv.unique' => 'Mã học viên này đã tồn tại trên hệ thống. Vui lòng nhập mã khác.',
            'masv.max' => 'Mã học viên không được quá 50 ký tự.',
            'masv.regex' => 'Mã học viên không được chứa khoảng trắng và chỉ được chứa chữ cái, chữ số cùng các ký tự . @ # _ -',
            'ho_ten.required' => 'Vui lòng nhập họ tên học viên.',
            'ho_ten.required_without' => 'Vui lòng nhập họ tên học viên.',
            'ten.required' => 'Vui lòng nhập họ tên học viên.',
            'ten.required_without' => 'Vui lòng nhập họ tên học viên.',
            'email.required' => 'Vui lòng nhập email đăng nhập.',
            'email.email' => 'Email không đúng định dạng (Ví dụ: hocvien@edura.edu.vn).',
            'email.unique' => 'Email này đã được sử dụng trên hệ thống.',
            'link_facebook.url' => 'Link Facebook phải là đường dẫn URL hợp lệ.',
            'link_facebook.regex' => 'Link Facebook phải là đường dẫn URL hợp lệ đến Facebook (Ví dụ: https://facebook.com/tentaikhoan).',
            'link_qr_ket_ban.url' => 'Link QR kết bạn phải là đường dẫn URL hợp lệ.',
            'password.required' => 'Vui lòng nhập mật khẩu đăng nhập.',
            'password.min' => 'Mật khẩu phải chứa ít nhất 6 ký tự.',
            'password_confirmation.required' => 'Vui lòng nhập lại mật khẩu xác nhận.',
            'password_confirmation.same' => 'Mật khẩu xác nhận không trùng khớp.',
            'password_confirmation.required_with' => 'Vui lòng nhập mật khẩu xác nhận khi đổi mật khẩu.',
            'hodem.required' => 'Vui lòng nhập họ đệm.',
            'thong_tin_ban_giao.max' => 'Thông tin bàn giao không được vượt quá 2000 ký tự.',
            'thong_tin_ban_giao.required' => 'Vui lòng nhập thông tin học viên bàn giao.',
            'ngaysinh.before' => 'Ngày sinh phải là một ngày trong quá khứ (trước ngày hôm nay).',
            'sdt_zalo_line.min' => 'SĐT / Zalo / Line quá ngắn (ít nhất 5 ký tự).',
            'sdt_zalo_line.regex' => 'SĐT / Zalo / Line chỉ được chứa chữ cái, chữ số và các ký tự + - . khoảng trắng.',
            'trinh_do_dau_vao.regex' => 'Trình độ đầu vào không được chứa ký tự đặc biệt (chỉ cho phép chữ cái, số, khoảng trắng, gạch nối, gạch dưới, dấu chấm, dấu cộng và dấu gạch chéo).',
        ];

        $validator = Validator::make($data, $rules, $messages);

        return $this->validateAvatarBase64($validator->validate());
    }

    /**
     * Validate payload for updating an existing student.
     *
     * @param array|Request $input
     * @param string $currentMasv
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateUpdate($input, string $currentMasv): array
    {
        $data = $input instanceof Request ? $input->all() : $input;
        $data = CenterStudentService::normalizeStudentPayload($data, $currentMasv);

        $rules = [
            'ho_ten' => 'required_without:ten|nullable|string|max:255',
            'hodem' => 'nullable|string|max:255',
            'ten' => 'required_without:ho_ten|nullable|string|max:255',
            'ten_hien_thi' => 'nullable|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('table_sinhvien', 'email')->ignore($currentMasv, 'masv'),
            ],
            'sdt_zalo_line' => ['nullable', 'string', 'min:5', 'max:50', 'regex:/^[a-zA-Z0-9\+\-\.\s]+$/'],
            'link_facebook' => ['nullable', 'url', 'max:500', 'regex:/^(https?:\/\/)?(www\.)?(facebook\.com|fb\.com)\/.+$/i'],
            'link_qr_ket_ban' => ['nullable', 'url', 'max:500'],
            'password' => 'nullable|string|min:6',
            'password_confirmation' => 'nullable|required_with:password|string|same:password',
            'ngaysinh' => 'nullable|date|before:today',
            'gioitinh' => 'nullable|in:0,1,Nam,Nữ',
            'quoc_gia' => 'nullable|string|max:50',
            'thong_tin_ban_giao' => 'nullable|string|max:2000',
            'trinh_do_dau_vao' => ['nullable', 'string', 'max:100', 'regex:/^[\p{L}0-9\s\-_\.\+\/]+$/u'],
            'mentor_email' => 'nullable|email|max:255',
            'avatar_base64' => 'nullable|string',
        ];

        $messages = [
            'ho_ten.required' => 'Vui lòng nhập họ tên học viên.',
            'ho_ten.required_without' => 'Vui lòng nhập họ tên học viên.',
            'ten.required' => 'Vui lòng nhập họ tên học viên.',
            'ten.required_without' => 'Vui lòng nhập họ tên học viên.',
            'email.required' => 'Vui lòng nhập email đăng nhập.',
            'email.email' => 'Email không đúng định dạng (Ví dụ: hocvien@edura.edu.vn).',
            'email.unique' => 'Email này đã được sử dụng bởi học viên khác.',
            'link_facebook.url' => 'Link Facebook phải là đường dẫn URL hợp lệ.',
            'link_facebook.regex' => 'Link Facebook phải là đường dẫn URL hợp lệ đến Facebook (Ví dụ: https://facebook.com/tentaikhoan).',
            'link_qr_ket_ban.url' => 'Link QR kết bạn phải là đường dẫn URL hợp lệ.',
            'password.min' => 'Mật khẩu mới phải chứa ít nhất 6 ký tự.',
            'password_confirmation.same' => 'Mật khẩu xác nhận không trùng khớp.',
            'password_confirmation.required_with' => 'Vui lòng nhập mật khẩu xác nhận khi đổi mật khẩu mới.',
            'hodem.required' => 'Vui lòng nhập họ đệm.',
            'thong_tin_ban_giao.max' => 'Thông tin bàn giao không được vượt quá 2000 ký tự.',
            'ngaysinh.before' => 'Ngày sinh phải là một ngày trong quá khứ (trước ngày hôm nay).',
            'sdt_zalo_line.min' => 'SĐT / Zalo / Line quá ngắn (ít nhất 5 ký tự).',
            'sdt_zalo_line.regex' => 'SĐT / Zalo / Line chỉ được chứa chữ cái, chữ số và các ký tự + - . khoảng trắng.',
            'trinh_do_dau_vao.regex' => 'Trình độ đầu vào không được chứa ký tự đặc biệt (chỉ cho phép chữ cái, số, khoảng trắng, gạch nối, gạch dưới, dấu chấm, dấu cộng và dấu gạch chéo).',
        ];

        $validator = Validator::make($data, $rules, $messages);

        return $this->validateAvatarBase64($validator->validate());
    }

    /**
     * Validate a cropped student avatar with the same constraints as teacher avatars.
     *
     * @param array $validated
     *
     * @throws ValidationException
     *
     * @return array
     */
    private function validateAvatarBase64(array $validated): array
    {
        $avatar = (string)($validated['avatar_base64'] ?? '');

        if ('' === $avatar) {
            return $validated;
        }

        if (!preg_match('#^data:(image/(?:jpeg|png|gif|webp));base64,(.+)$#s', $avatar, $matches)) {
            throw ValidationException::withMessages([
                'avatar_base64' => 'Ảnh đại diện chỉ chấp nhận JPEG, PNG, GIF hoặc WEBP.',
            ]);
        }

        $decoded = base64_decode(str_replace(' ', '+', $matches[2]), true);
        $imageInfo = false !== $decoded ? getimagesizefromstring($decoded) : false;
        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        if (
            false === $imageInfo
            || !in_array($imageInfo['mime'] ?? '', $allowedMimes, true)
            || $imageInfo['mime'] !== $matches[1]
        ) {
            throw ValidationException::withMessages([
                'avatar_base64' => 'Ảnh đại diện tải lên không hợp lệ.',
            ]);
        }

        if (strlen($decoded) > 5 * 1024 * 1024) {
            throw ValidationException::withMessages([
                'avatar_base64' => 'Ảnh đại diện không được vượt quá 5 MB.',
            ]);
        }

        return $validated;
    }

    /**
     * Validate self profile update request submitted by a student.
     *
     * @param array|Request $input
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateSelfProfileUpdate($input): array
    {
        $data = $input instanceof Request ? $input->all() : $input;

        $rules = [
            'hodem' => 'required|string|max:100',
            'ten' => 'required|string|max:100',
            'ten_hien_thi' => 'required|string|max:150',
            'email' => 'required|email|max:191',
            'sdt_zalo_line' => ['nullable', 'string', 'min:5', 'max:50', 'regex:/^[a-zA-Z0-9\+\-\.\s]+$/'],
            'ngaysinh' => 'nullable|date|before:today',
            'gioitinh' => 'required|in:0,1',
            'quoc_gia' => 'nullable|string|max:100',
            'diachi' => 'nullable|string|max:500',
            'link_facebook' => ['nullable', 'url', 'max:255', 'regex:/^(https?:\/\/)?(www\.)?(facebook\.com|fb\.com)\/.+$/i'],
            'link_qr_ket_ban' => ['nullable', 'url', 'max:255'],
            'password' => 'nullable|string|min:6|confirmed',
            'avatar_base64' => 'nullable|string',
        ];

        $messages = [
            'hodem.required' => 'Vui lòng nhập Họ đệm.',
            'ten.required' => 'Vui lòng nhập Tên.',
            'ten_hien_thi.required' => 'Vui lòng nhập Tên hiển thị.',
            'email.required' => 'Vui lòng nhập Email.',
            'email.email' => 'Email không đúng định dạng hợp lệ (Ví dụ: hocvien@edura.edu.vn).',
            'sdt_zalo_line.min' => 'SĐT / Zalo / Line quá ngắn (ít nhất 5 ký tự).',
            'sdt_zalo_line.regex' => 'SĐT / Zalo / Line chỉ được chứa chữ cái, chữ số và các ký tự + - . khoảng trắng.',
            'link_facebook.url' => 'Link Facebook phải là đường dẫn URL hợp lệ.',
            'link_facebook.regex' => 'Link Facebook phải là đường dẫn URL hợp lệ đến Facebook (Ví dụ: https://facebook.com/tentaikhoan).',
            'link_qr_ket_ban.url' => 'Link QR kết bạn phải là đường dẫn URL hợp lệ.',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
        ];

        $validator = Validator::make($data, $rules, $messages);

        return $this->validateAvatarBase64($validator->validate());
    }

    /**
     * Validate bulk import request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateImport(Request $request): array
    {
        $validated = $request->validate([
            'file' => 'required|file',
            'center_lhp_id' => 'required|integer',
        ]);

        $extension = strtolower($request->file('file')->getClientOriginalExtension());

        if (!in_array($extension, ['xlsx', 'xls', 'csv'], true)) {
            throw ValidationException::withMessages([
                'file' => 'Tệp import phải có định dạng xlsx, xls hoặc csv.',
            ]);
        }

        return $validated;
    }

    /**
     * Validate mark progress request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateMarkProgress(Request $request): array
    {
        return $request->validate([
            'masv' => 'required|string',
            'content_type' => 'required|string',
            'item_id' => 'required|integer',
        ]);
    }
}
