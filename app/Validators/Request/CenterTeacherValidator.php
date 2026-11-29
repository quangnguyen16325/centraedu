<?php

namespace App\Validators\Request;

use App\Handler\Center\Admin\AdminCenterTeacherHandler;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Validator for teacher requests.
 */
class CenterTeacherValidator
{
    /**
     * Validate an optional teacher avatar upload.
     *
     * @param UploadedFile|null $avatar
     *
     * @return UploadedFile|null
     */
    public function validateAvatar(?UploadedFile $avatar): ?UploadedFile
    {
        if (!$avatar) {
            return null;
        }

        Validator::make(['avatar' => $avatar], [
            'avatar' => ['file', 'image', 'mimes:jpeg,jpg,png,gif,webp', 'max:5120'],
        ], [
            'avatar.file' => 'Ảnh đại diện tải lên không hợp lệ.',
            'avatar.image' => 'Ảnh đại diện phải là tệp hình ảnh.',
            'avatar.mimes' => 'Ảnh đại diện chỉ chấp nhận JPEG, PNG, GIF hoặc WEBP.',
            'avatar.max' => 'Ảnh đại diện không được vượt quá 5 MB.',
        ])->validate();

        return $avatar;
    }

    /**
     * Validate store teacher request.
     *
     * @param Request|array $data
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateStore(Request|array $data): array
    {
        $input = $data instanceof Request ? $data->all() : $data;

        if (!empty($input['ho_ten'])) {
            $input['ho_ten'] = preg_replace('/\s+/u', ' ', trim((string)$input['ho_ten']));
            $parsed = AdminCenterTeacherHandler::parseFullName((string)$input['ho_ten']);
            $input['hodem'] = $parsed['hodem'];
            $input['ten'] = $parsed['ten'];
        }

        return Validator::make($input, [
            'ho_ten' => ['required', 'string', 'max:20', 'regex:/^[\p{L}\p{M}\s]+$/u'],
            'hodem' => 'nullable|string|max:100',
            'ten' => 'required|string|max:50',
            'username' => 'nullable|string|max:30',
            'password' => 'required|string|min:6',
            'email' => 'nullable|email|max:30',
            'phone' => ['nullable', 'string', 'min:5', 'max:20', 'regex:/^[0-9+\-.\s()]+$/'],
            'ma_gv' => ['required', 'string', 'max:20', 'regex:/^[a-zA-Z0-9@._-]+$/'],
            'chucdanh' => 'nullable|string|max:100',
            'gioitinh' => 'nullable',
            'ngaysinh' => ['nullable', 'date', 'before_or_equal:-18 years'],
            'avatar_base64' => 'nullable|string',
            'is_activated' => 'nullable',
            'don_gia_gio' => ['nullable', 'numeric', 'min:0'],
            'don_gia_jlpt' => ['nullable', 'numeric', 'min:0'],
            'don_gia_kaiwa' => ['nullable', 'numeric', 'min:0'],
        ], [
            'ho_ten.required' => 'Họ và tên không được để trống.',
            'ho_ten.max' => 'Họ và tên không được vượt quá 20 ký tự.',
            'ho_ten.regex' => 'Họ và tên không được chứa số hoặc ký tự đặc biệt.',
            'ten.required' => 'Họ và tên không được để trống.',
            'ma_gv.required' => 'Mã giảng viên không được để trống.',
            'ma_gv.max' => 'Mã giảng viên không được vượt quá 20 ký tự.',
            'ma_gv.regex' => 'Mã giảng viên không được chứa khoảng trắng hoặc ký tự đặc biệt (ngoại trừ @, -, ., _).',
            'email.email' => 'Email không đúng định dạng.',
            'email.max' => 'Email không được vượt quá 30 ký tự.',
            'username.max' => 'Email không được vượt quá 30 ký tự.',
            'password.required' => 'Mật khẩu không được để trống.',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'phone.min' => 'Số điện thoại phải từ 5 đến 20 ký tự.',
            'phone.max' => 'Số điện thoại phải từ 5 đến 20 ký tự.',
            'phone.regex' => 'Số điện thoại chỉ được chứa chữ số và các ký tự + - . ( ).',
            'chucdanh.max' => 'Chức danh không được vượt quá 100 ký tự.',
            'ngaysinh.before_or_equal' => 'Giảng viên phải đủ 18 tuổi.',
            'ngaysinh.date' => 'Ngày sinh không hợp lệ.',
            'don_gia_gio.numeric' => 'Đơn giá thù lao / giờ phải là số.',
            'don_gia_gio.min' => 'Đơn giá thù lao / giờ không được âm.',
            'don_gia_jlpt.numeric' => 'Đơn giá JLPT / giờ phải là số.',
            'don_gia_jlpt.min' => 'Đơn giá JLPT / giờ không được âm.',
            'don_gia_kaiwa.numeric' => 'Đơn giá Kaiwa / giờ phải là số.',
            'don_gia_kaiwa.min' => 'Đơn giá Kaiwa / giờ không được âm.',
        ])->validate();
    }

    /**
     * Validate update teacher request.
     *
     * @param Request|array $data
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateUpdate(Request|array $data): array
    {
        $input = $data instanceof Request ? $data->all() : $data;

        if (!empty($input['ho_ten'])) {
            $input['ho_ten'] = preg_replace('/\s+/u', ' ', trim((string)$input['ho_ten']));
            $parsed = AdminCenterTeacherHandler::parseFullName((string)$input['ho_ten']);
            $input['hodem'] = $parsed['hodem'];
            $input['ten'] = $parsed['ten'];
        }

        return Validator::make($input, [
            'ho_ten' => ['nullable', 'string', 'max:20', 'regex:/^[\p{L}\p{M}\s]+$/u'],
            'hodem' => 'nullable|string|max:100',
            'ten' => 'nullable|string|max:50',
            'username' => 'nullable|string|max:30',
            'password' => 'nullable|string|min:6',
            'email' => 'nullable|email|max:30',
            'phone' => ['nullable', 'string', 'min:5', 'max:20', 'regex:/^[0-9+\-.\s()]+$/'],
            'ma_gv' => ['nullable', 'string', 'max:20', 'regex:/^[a-zA-Z0-9@._-]+$/'],
            'chucdanh' => 'nullable|string|max:100',
            'gioitinh' => 'nullable',
            'ngaysinh' => ['nullable', 'date', 'before_or_equal:-18 years'],
            'avatar_base64' => 'nullable|string',
            'is_activated' => 'nullable',
            'don_gia_gio' => ['nullable', 'numeric', 'min:0'],
            'don_gia_jlpt' => ['nullable', 'numeric', 'min:0'],
            'don_gia_kaiwa' => ['nullable', 'numeric', 'min:0'],
        ], [
            'ho_ten.max' => 'Họ và tên không được vượt quá 20 ký tự.',
            'ho_ten.regex' => 'Họ và tên không được chứa số hoặc ký tự đặc biệt.',
            'ma_gv.max' => 'Mã giảng viên không được vượt quá 20 ký tự.',
            'ma_gv.regex' => 'Mã giảng viên không được chứa khoảng trắng hoặc ký tự đặc biệt (ngoại trừ @, -, ., _).',
            'email.email' => 'Email không đúng định dạng.',
            'email.max' => 'Email không được vượt quá 30 ký tự.',
            'username.max' => 'Email không được vượt quá 30 ký tự.',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'phone.min' => 'Số điện thoại phải từ 5 đến 20 ký tự.',
            'phone.max' => 'Số điện thoại phải từ 5 đến 20 ký tự.',
            'phone.regex' => 'Số điện thoại chỉ được chứa chữ số và các ký tự + - . ( ).',
            'chucdanh.max' => 'Chức danh không được vượt quá 100 ký tự.',
            'ngaysinh.before_or_equal' => 'Giảng viên phải đủ 18 tuổi.',
            'ngaysinh.date' => 'Ngày sinh không hợp lệ.',
            'don_gia_gio.numeric' => 'Đơn giá thù lao / giờ phải là số.',
            'don_gia_gio.min' => 'Đơn giá thù lao / giờ không được âm.',
            'don_gia_jlpt.numeric' => 'Đơn giá JLPT / giờ phải là số.',
            'don_gia_jlpt.min' => 'Đơn giá JLPT / giờ không được âm.',
            'don_gia_kaiwa.numeric' => 'Đơn giá Kaiwa / giờ phải là số.',
            'don_gia_kaiwa.min' => 'Đơn giá Kaiwa / giờ không được âm.',
        ])->validate();
    }

    /**
     * Validate an uploaded teacher import file.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateImportFile(Request $request): array
    {
        $file = $request->file('file');

        if (!$file) {
            return ['valid' => false, 'error' => 'Chưa chọn file'];
        }

        $extension = mb_strtolower($file->getClientOriginalExtension());

        if (!in_array($extension, ['xlsx', 'xls', 'csv'], true)) {
            return ['valid' => false, 'error' => 'Vui lòng upload file Excel (.xls, .xlsx) hoặc .csv'];
        }

        if ($file->getSize() > 5 * 1024 * 1024) {
            return ['valid' => false, 'error' => 'File không được vượt quá 5 MB'];
        }

        return ['valid' => true, 'file' => $file];
    }

    /**
     * Validate import row data.
     *
     * @param array $row
     *
     * @return array
     */
    public function validateImportRow(array $row): array
    {
        $errors = [];

        $hodem = trim((string)($row['hodem'] ?? ''));
        $ten = trim((string)($row['ten'] ?? ''));
        $username = trim((string)($row['username'] ?? ''));
        $password = trim((string)($row['password'] ?? ''));

        if (!empty($row['ho_ten']) && ('' === $hodem || '' === $ten)) {
            $parsed = AdminCenterTeacherHandler::parseFullName((string)$row['ho_ten']);

            if ('' === $hodem) {
                $hodem = $parsed['hodem'];
                $row['hodem'] = $hodem;
            }

            if ('' === $ten) {
                $ten = $parsed['ten'];
                $row['ten'] = $ten;
            }
        }

        if ('' === $username && !empty($row['email'])) {
            $username = trim((string)$row['email']);
            $row['username'] = $username;
        } elseif ('' === $username && !empty($row['ma_gv'])) {
            $username = trim((string)$row['ma_gv']);
            $row['username'] = $username;
        }

        if ('' === $hodem && '' === $ten && empty($row['ho_ten'])) {
            $errors[] = 'Họ và tên không được để trống';
        } elseif ('' === $ten) {
            $errors[] = 'Tên không được để trống';
        }

        if ('' === $username) {
            $errors[] = 'Username không được để trống';
        }

        if ('' === $password) {
            $errors[] = 'Mật khẩu không được để trống';
        }

        $fullName = trim(preg_replace('/\s+/u', ' ', (!empty($row['ho_ten']) ? (string)$row['ho_ten'] : $hodem . ' ' . $ten)));

        if ('' !== $fullName) {
            if (mb_strlen($fullName) > 20) {
                $errors[] = 'Họ và tên không được vượt quá 20 ký tự';
            }

            if (!preg_match('/^[\p{L}\p{M}\s]+$/u', $fullName)) {
                $errors[] = 'Họ và tên không được chứa số hoặc ký tự đặc biệt';
            }
        }

        $maGv = trim((string)($row['ma_gv'] ?? ''));

        if ('' !== $maGv) {
            if (mb_strlen($maGv) > 20) {
                $errors[] = 'Mã giảng viên không được vượt quá 20 ký tự';
            }

            if (preg_match('/\s/', $maGv)) {
                $errors[] = 'Mã giảng viên không được chứa khoảng trắng';
            }

            if (!preg_match('/^[a-zA-Z0-9@._-]+$/', $maGv)) {
                $errors[] = 'Mã giảng viên không được chứa ký tự đặc biệt (ngoại trừ @, -, ., _)';
            }
        }

        $email = trim((string)($row['email'] ?? ''));

        if ('' !== $email && mb_strlen($email) > 30) {
            $errors[] = 'Email không được vượt quá 30 ký tự';
        }

        $gender = mb_strtolower(trim((string)($row['gioitinh'] ?? '')));

        if ('' !== $gender && !in_array($gender, ['nam', 'nữ', 'nu', '0', '1'], true)) {
            $errors[] = 'Giới tính không hợp lệ';
        }

        $dob = trim((string)($row['ngaysinh'] ?? ''));

        if ('' !== $dob) {
            try {
                $dobCarbon = Carbon::parse($dob);

                if ($dobCarbon->greaterThan(Carbon::now()->subYears(18)->endOfDay())) {
                    $errors[] = 'Giảng viên phải đủ 18 tuổi';
                }
            } catch (\Throwable $e) {
                $errors[] = 'Ngày sinh không hợp lệ';
            }
        }

        $shape = Validator::make($row, [
            'hodem' => 'nullable|string|max:100',
            'ten' => 'nullable|string|max:50',
            'username' => 'nullable|string|max:100',
            'password' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:30',
            'phone' => ['nullable', 'min:5', 'max:20', 'regex:/^[0-9+\-.\s()]+$/'],
            'ma_gv' => ['nullable', 'max:20', 'regex:/^[a-zA-Z0-9@._-]+$/'],
            'chucdanh' => 'nullable|string|max:100',
            'gioitinh' => 'nullable',
            'ngaysinh' => ['nullable', 'date', 'before_or_equal:-18 years'],
            'is_activated' => 'sometimes|required|in:0,1',
        ], [
            'email.email' => 'Email không đúng định dạng',
            'email.max' => 'Email không được vượt quá 30 ký tự',
            'phone.min' => 'Số điện thoại phải từ 5 đến 20 ký tự',
            'phone.max' => 'Số điện thoại phải từ 5 đến 20 ký tự',
            'phone.regex' => 'Số điện thoại chỉ được chứa chữ số và các ký tự + - . ( )',
            'ma_gv.max' => 'Mã giảng viên không được vượt quá 20 ký tự',
            'ma_gv.regex' => 'Mã giảng viên không được chứa khoảng trắng hoặc ký tự đặc biệt (ngoại trừ @, -, ., _)',
            'chucdanh.max' => 'Chức danh không được vượt quá 100 ký tự',
            'ngaysinh.before_or_equal' => 'Giảng viên phải đủ 18 tuổi',
            'ngaysinh.date' => 'Ngày sinh không hợp lệ',
            'is_activated.in' => 'Trạng thái không hợp lệ',
        ]);

        if ($shape->fails()) {
            $errors = array_merge($errors, $shape->errors()->all());
        }

        $errors = array_values(array_unique($errors));

        return [
            'valid' => 0 === count($errors),
            'errors' => $errors,
        ];
    }
}
