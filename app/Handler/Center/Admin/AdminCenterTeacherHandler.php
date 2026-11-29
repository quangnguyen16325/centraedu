<?php

namespace App\Handler\Center\Admin;

use App\Constants\CenterNotificationConstants;
use App\Constants\CenterNotificationSettingConstants;
use App\Constants\CenterTeacherDashboardConstants;
use App\Repository\Center\CenterTeacherRepository;
use App\Services\Center\CenterAutoNotificationService;
use App\Validators\Request\CenterTeacherValidator;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as SpreadsheetDate;

/**
 * Handle admin teacher operations for center.
 */
class AdminCenterTeacherHandler
{
    public function __construct(
        private readonly CenterTeacherRepository $repository,
        private readonly CenterTeacherValidator $validator,
        private readonly CenterAutoNotificationService $autoNotificationService
    ) {
    }

    /**
     * Get the source path of the teacher import template.
     *
     * @return string
     */
    public function getImportTemplatePath(): string
    {
        return resource_path('assets/templates/mau-import-giang-vien.xlsx');
    }

    /**
     * Get teacher list and statistics data for index view.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getTeachersIndexData(Request $request): array
    {
        $filters = [
            'q' => trim((string)$request->input('q', '')),
            'gioitinh' => $request->input('gioitinh'),
            'status' => $request->input('status'),
            'sort' => $request->input('sort', 'newest'),
        ];

        $teachers = $this->repository->getTeachersPaginated($filters, 12);
        $stats = $this->repository->getTeachersStats($filters);

        $colors = ['#f97316', '#3b82f6', '#10b981', '#8b5cf6', '#ef4444', '#06b6d4', '#ec4899', '#14b8a6'];

        $teachers->getCollection()->transform(function ($gv) use ($colors) {
            $gv->initials = mb_strtoupper(mb_substr($gv->ten ?? '', 0, 1));
            $gv->avatar_bg = $colors[$gv->id % count($colors)];
            $gv->avatar_display_url = $this->resolveAvatarUrl($gv->avatar_url ?? null);
            $gv->status_label = $gv->is_activated ? 'Hoạt động' : 'Đã khóa';
            $gv->status_class = $gv->is_activated ? 'status-active' : 'status-inactive';
            $title = trim((string)($gv->chucdanh ?? ''));
            $gv->title_label = in_array(mb_strtolower($title), ['', '-', '--', '_', 'n/a', 'na'], true) ? null : $title;
            $gv->teacher_code_label = '' !== trim((string)($gv->ma_gv ?? '')) ? trim((string)$gv->ma_gv) : 'Chưa có';
            $gv->username_label = '' !== trim((string)($gv->username ?? '')) ? trim((string)$gv->username) : 'Chưa có';

            $hasRealEmail = !empty($gv->email) && !str_starts_with($gv->email, 'noemail_');
            $gv->email_display = $hasRealEmail ? $gv->email : 'Chưa có';
            $gv->email_raw = $hasRealEmail ? $gv->email : '';

            $gv->phone_display = !empty($gv->phone) ? $gv->phone : 'Chưa có';
            $gv->rating_label = null !== $gv->rating ? number_format((float)$gv->rating, 1) . '/5' : '—';
            $gv->rating_title = $gv->rating_count > 0
                ? "Điểm trung bình từ {$gv->rating_count} đánh giá học viên cho các lớp phụ trách"
                : 'Chưa có đánh giá học viên cho các lớp phụ trách';
            $gv->ngaysinh_formatted = ($gv->ngaysinh && '0000-00-00 00:00:00' !== $gv->ngaysinh)
                ? Carbon::parse($gv->ngaysinh)->format('Y-m-d')
                : '';

            $fullName = trim(preg_replace('/\s+/u', ' ', ($gv->hodem ?? '') . ' ' . ($gv->ten ?? '')));
            $gv->full_name = '' !== $fullName ? $fullName : 'Chưa có tên';
            $gv->display_name = $this->formatTeacherDisplayName($gv->ma_gv, $gv->hodem, $gv->ten);
            $gv->don_gia_gio = isset($gv->don_gia_gio) && null !== $gv->don_gia_gio && is_numeric($gv->don_gia_gio)
                ? (float)$gv->don_gia_gio
                : (float)CenterTeacherDashboardConstants::DEFAULT_TEACHING_HOUR_RATE;
            $gv->don_gia_gio_formatted = number_format($gv->don_gia_gio, 0, ',', '.') . '₫/giờ';
            $gv->don_gia_jlpt = isset($gv->don_gia_jlpt) && null !== $gv->don_gia_jlpt && is_numeric($gv->don_gia_jlpt)
                ? (float)$gv->don_gia_jlpt
                : null;
            $gv->don_gia_kaiwa = isset($gv->don_gia_kaiwa) && null !== $gv->don_gia_kaiwa && is_numeric($gv->don_gia_kaiwa)
                ? (float)$gv->don_gia_kaiwa
                : null;
            $gv->don_gia_jlpt_formatted = null !== $gv->don_gia_jlpt ? number_format($gv->don_gia_jlpt, 0, ',', '.') . '₫/giờ' : 'Theo chuẩn chung';
            $gv->don_gia_kaiwa_formatted = null !== $gv->don_gia_kaiwa ? number_format($gv->don_gia_kaiwa, 0, ',', '.') . '₫/giờ' : 'Theo chuẩn chung';

            return $gv;
        });

        $jsConstants = [
            'checkUrl' => route('ad.center.gv.check'),
            'importUrl' => url('/admincp/center/giang-vien/import'),
            'editBaseUrl' => url('/admincp/center/giang-vien'),
        ];

        $hasActiveFilter = (null !== $filters['gioitinh'] && '' !== (string)$filters['gioitinh'])
            || (null !== $filters['status'] && '' !== (string)$filters['status']);

        return [
            'teachers' => $teachers,
            'stats' => $stats,
            'filters' => $filters,
            'hasActiveFilter' => $hasActiveFilter,
            'jsConstants' => $jsConstants,
            'nextMaGv' => '',
            'existingMaGvs' => $this->repository->getAllExistingMaGvs(),
            'existingUsernames' => $this->repository->getAllExistingUsernames(),
            'existingEmails' => $this->repository->getAllExistingEmails(),
            'existingPhones' => $this->repository->getAllExistingPhones(),
        ];
    }

    /**
     * Parse full name into hodem and ten.
     *
     * @param string $fullName
     *
     * @return array{hodem: string, ten: string, full_name: string}
     */
    public static function parseFullName(string $fullName): array
    {
        $clean = preg_replace('/\s+/u', ' ', trim($fullName));

        if ('' === $clean) {
            return [
                'hodem' => '',
                'ten' => '',
                'full_name' => '',
            ];
        }

        $parts = explode(' ', $clean);

        if (1 === count($parts)) {
            return [
                'hodem' => '',
                'ten' => $parts[0],
                'full_name' => $parts[0],
            ];
        }

        $ten = array_pop($parts);
        $hodem = implode(' ', $parts);

        return [
            'hodem' => $hodem,
            'ten' => $ten,
            'full_name' => $clean,
        ];
    }

    /**
     * Format teacher display name according to [Mã GV] [Họ đệm] [Tên].
     *
     * @param string|null $maGv
     * @param string|null $hodem
     * @param string|null $ten
     *
     * @return string
     */
    public function formatTeacherDisplayName(?string $maGv, ?string $hodem, ?string $ten): string
    {
        $code = trim((string)$maGv);
        $ho = trim((string)$hodem);
        $t = trim((string)$ten);

        $fullName = trim(preg_replace('/\s+/', ' ', $ho . ' ' . $t));

        if ('' === $code) {
            return $fullName;
        }

        if ('' === $fullName) {
            return $code;
        }

        return trim(preg_replace('/\s+/', ' ', $code . ' ' . $fullName));
    }

    /**
     * Shared logic to create a new teacher or reuse an existing account.
     *
     * @param array $payload
     * @param UploadedFile|null $avatar
     *
     * @return array
     */
    public function createOrReuseTeacher(array $payload, ?UploadedFile $avatar = null): array
    {
        if (!empty($payload['ho_ten'])) {
            $parsedName = self::parseFullName((string)$payload['ho_ten']);
            $payload['hodem'] = $parsedName['hodem'];
            $payload['ten'] = $parsedName['ten'];
        }

        $usesEmailUsername = !array_key_exists('email', $payload);

        if ($usesEmailUsername) {
            $payload['email'] = trim((string)($payload['username'] ?? ''));

            if (!filter_var($payload['email'], FILTER_VALIDATE_EMAIL)) {
                return ['success' => false, 'error' => 'Email là bắt buộc và phải đúng định dạng email'];
            }
        } elseif (empty($payload['username']) && !empty($payload['email'])) {
            $payload['username'] = $payload['email'];
        }

        $hodem = trim((string)($payload['hodem'] ?? ''));
        $ten = trim((string)($payload['ten'] ?? ''));
        $username = trim((string)($payload['username'] ?? ''));
        $email = trim((string)($payload['email'] ?? ''));
        $phone = trim((string)($payload['phone'] ?? ''));
        $chucdanh = trim((string)($payload['chucdanh'] ?? ''));
        $gioitinhRaw = $payload['gioitinh'] ?? null;
        $ngaysinh = trim((string)($payload['ngaysinh'] ?? ''));
        $password = trim((string)($payload['password'] ?? ''));
        $maGvInput = trim((string)($payload['ma_gv'] ?? ''));
        $isImport = !empty($payload['is_import']);
        $avatarBase64 = trim((string)($payload['avatar_base64'] ?? ''));

        $fullName = trim(preg_replace('/\s+/u', ' ', (!empty($payload['ho_ten']) ? (string)$payload['ho_ten'] : $hodem . ' ' . $ten)));

        if ('' === $fullName) {
            return ['success' => false, 'error' => 'Họ và tên không được để trống'];
        }

        if (mb_strlen($fullName) > 20) {
            return ['success' => false, 'error' => 'Họ và tên không được vượt quá 20 ký tự'];
        }

        if (!preg_match('/^[\p{L}\p{M}\s]+$/u', $fullName)) {
            return ['success' => false, 'error' => 'Họ và tên không được chứa số hoặc ký tự đặc biệt'];
        }

        $parsed = self::parseFullName($fullName);
        $hodem = $parsed['hodem'];
        $ten = $parsed['ten'];

        if (!$isImport && '' === $maGvInput) {
            return ['success' => false, 'error' => 'Mã giảng viên không được để trống'];
        }

        if ('' !== $maGvInput) {
            if (mb_strlen($maGvInput) > 20) {
                return ['success' => false, 'error' => 'Mã giảng viên không được vượt quá 20 ký tự'];
            }

            if (preg_match('/\s/', $maGvInput)) {
                return ['success' => false, 'error' => 'Mã giảng viên không được chứa khoảng trắng'];
            }

            if (!preg_match('/^[a-zA-Z0-9@._-]+$/', $maGvInput)) {
                return ['success' => false, 'error' => 'Mã giảng viên không được chứa ký tự đặc biệt (ngoại trừ @, -, ., _)'];
            }
        }

        if ('' !== $email && mb_strlen($email) > 30) {
            return ['success' => false, 'error' => 'Email không được vượt quá 30 ký tự'];
        }

        if (!$isImport && '' === $password) {
            return ['success' => false, 'error' => 'Mật khẩu không được để trống'];
        }

        if ('' !== $password && mb_strlen($password) < 6) {
            return ['success' => false, 'error' => 'Mật khẩu phải có ít nhất 6 ký tự'];
        }

        if ('' !== $phone) {
            if (mb_strlen($phone) < 5 || mb_strlen($phone) > 20) {
                return ['success' => false, 'error' => 'Số điện thoại phải từ 5 đến 20 ký tự'];
            }

            if (!preg_match('/^[0-9+\-.\s()]+$/', $phone)) {
                return ['success' => false, 'error' => 'Số điện thoại chỉ được chứa chữ số và các ký tự + - . ( )'];
            }
        }

        if ('' !== $chucdanh && mb_strlen($chucdanh) > 100) {
            return ['success' => false, 'error' => 'Chức danh không được vượt quá 100 ký tự'];
        }

        if ('' !== $ngaysinh) {
            try {
                $dob = Carbon::parse($ngaysinh);

                if ($dob->greaterThan(Carbon::now()->subYears(18)->endOfDay())) {
                    return ['success' => false, 'error' => 'Giảng viên phải đủ 18 tuổi'];
                }
            } catch (\Throwable $e) {
                return ['success' => false, 'error' => 'Ngày sinh không hợp lệ'];
            }
        }

        if ('' === $username) {
            $base = strtolower(Str::ascii($ten . $hodem));
            $base = preg_replace('/[^a-z0-9]/', '', $base) ?: 'gv';
            $username = $base . '_' . time();
        }

        $maGv = '' !== $maGvInput ? $maGvInput : $this->repository->generateNextMaGv();
        $normalizedGender = mb_strtolower(trim((string)$gioitinhRaw));
        $gioitinhId = null;

        if (in_array($normalizedGender, ['nam', '0'], true)) {
            $gioitinhId = 0;
        } elseif (in_array($normalizedGender, ['nữ', 'nu', '1'], true)) {
            $gioitinhId = 1;
        }

        $existingMaGvTeacher = '' !== $maGvInput ? $this->repository->findTeacherByMaGv($maGvInput) : null;

        $existingUser = $this->repository->findTeacherByUsername($username);

        if ($existingUser) {
            if (0 == $existingUser->is_center) {
                if ($existingMaGvTeacher && (int)$existingMaGvTeacher->id !== (int)$existingUser->id) {
                    return ['success' => false, 'error' => "Mã giảng viên '{$maGvInput}' đã tồn tại"];
                }

                $updateData = [
                    'is_center' => 1,
                    'updated_at' => now(),
                ];

                if ('' !== $hodem) {
                    $updateData['hodem'] = $hodem;
                }

                if ('' !== $ten) {
                    $updateData['ten'] = $ten;
                }

                if ('' !== $email) {
                    $updateData['email'] = $email;
                }

                if ('' !== $phone) {
                    $updateData['phone'] = $phone;
                }

                if ('' !== $chucdanh) {
                    $updateData['chucdanh'] = $chucdanh;
                }

                if ('' !== $maGv) {
                    $updateData['ma_gv'] = $maGv;
                }

                if (null !== $gioitinhRaw) {
                    $updateData['gioitinh'] = $gioitinhId;
                }

                if ('' !== $ngaysinh) {
                    $updateData['ngaysinh'] = $ngaysinh;
                }

                if ('' !== $password) {
                    $updateData['password'] = Hash::make($password);
                }

                if ('' !== $avatarBase64) {
                    $savedUrl = $this->storeTeacherAvatarBase64($avatarBase64, (int)$existingUser->id);

                    if ($savedUrl) {
                        $updateData['avatar_url'] = $savedUrl;
                    }
                } elseif ($avatar) {
                    $updateData['avatar_url'] = $this->storeTeacherAvatar($avatar, (int)$existingUser->id);
                }

                if (isset($payload['don_gia_gio']) && '' !== trim((string)$payload['don_gia_gio'])) {
                    $updateData['don_gia_gio'] = (float)$payload['don_gia_gio'];
                }

                if (isset($payload['don_gia_jlpt']) && '' !== trim((string)$payload['don_gia_jlpt'])) {
                    $updateData['don_gia_jlpt'] = (float)$payload['don_gia_jlpt'];
                }

                if (isset($payload['don_gia_kaiwa']) && '' !== trim((string)$payload['don_gia_kaiwa'])) {
                    $updateData['don_gia_kaiwa'] = (float)$payload['don_gia_kaiwa'];
                }

                $this->repository->updateTeacher($existingUser->id, $updateData);

                $returnMaGv = '' !== $maGv ? $maGv : $existingUser->ma_gv;
                $returnHodem = '' !== $hodem ? $hodem : $existingUser->hodem;
                $returnTen = '' !== $ten ? $ten : $existingUser->ten;
                $displayName = $this->formatTeacherDisplayName($returnMaGv, $returnHodem, $returnTen);

                return [
                    'success' => true,
                    'reused' => true,
                    'id' => $existingUser->id,
                    'label' => $displayName,
                    'display_name' => $displayName,
                    'message' => 'Giảng viên đã tồn tại và được mở lại trong Trung tâm',
                ];
            }

            return ['success' => false, 'error' => "Username '{$username}' đã tồn tại"];
        }

        if ('' !== $email) {
            $existingEmail = $this->repository->findTeacherByEmail($email);

            if ($existingEmail) {
                if (0 == $existingEmail->is_center) {
                    if ($existingMaGvTeacher && (int)$existingMaGvTeacher->id !== (int)$existingEmail->id) {
                        return ['success' => false, 'error' => "Mã giảng viên '{$maGvInput}' đã tồn tại"];
                    }

                    $updateData = [
                        'is_center' => 1,
                        'updated_at' => now(),
                    ];

                    if ($usesEmailUsername) {
                        $updateData['username'] = $email;
                    }

                    if ('' !== $hodem) {
                        $updateData['hodem'] = $hodem;
                    }

                    if ('' !== $ten) {
                        $updateData['ten'] = $ten;
                    }

                    if ('' !== $phone) {
                        $updateData['phone'] = $phone;
                    }

                    if ('' !== $chucdanh) {
                        $updateData['chucdanh'] = $chucdanh;
                    }

                    if ('' !== $maGv) {
                        $updateData['ma_gv'] = $maGv;
                    }

                    if (null !== $gioitinhRaw) {
                        $updateData['gioitinh'] = $gioitinhId;
                    }

                    if ('' !== $ngaysinh) {
                        $updateData['ngaysinh'] = $ngaysinh;
                    }

                    if ('' !== $password) {
                        $updateData['password'] = Hash::make($password);
                    }

                    if ('' !== $avatarBase64) {
                        $savedUrl = $this->storeTeacherAvatarBase64($avatarBase64, (int)$existingEmail->id);

                        if ($savedUrl) {
                            $updateData['avatar_url'] = $savedUrl;
                        }
                    } elseif ($avatar) {
                        $updateData['avatar_url'] = $this->storeTeacherAvatar($avatar, (int)$existingEmail->id);
                    }

                    $this->repository->updateTeacher($existingEmail->id, $updateData);

                    $returnMaGv = '' !== $maGv ? $maGv : $existingEmail->ma_gv;
                    $returnHodem = '' !== $hodem ? $hodem : $existingEmail->hodem;
                    $returnTen = '' !== $ten ? $ten : $existingEmail->ten;
                    $displayName = $this->formatTeacherDisplayName($returnMaGv, $returnHodem, $returnTen);

                    return [
                        'success' => true,
                        'reused' => true,
                        'id' => $existingEmail->id,
                        'label' => $displayName,
                        'display_name' => $displayName,
                        'message' => 'Giảng viên có Email này đã được mở lại trong Trung tâm',
                    ];
                }

                return ['success' => false, 'error' => "Email '{$email}' đã tồn tại"];
            }
        }

        if ($existingMaGvTeacher) {
            return ['success' => false, 'error' => "Mã giảng viên '{$maGvInput}' đã tồn tại"];
        }

        $emailInsert = '' !== $email ? $email : ('noemail_' . time() . '_' . uniqid());
        $initialPassword = '' !== $password ? $password : '123456';

        try {
            $teacherData = [
                'ma_gv' => $maGv,
                'hodem' => $hodem,
                'ten' => $ten,
                'username' => $username,
                'password' => Hash::make($initialPassword),
                'email' => $emailInsert,
                'phone' => $phone,
                'chucdanh' => $chucdanh,
                'gioitinh' => $gioitinhId,
                'ngaysinh' => '' !== $ngaysinh ? $ngaysinh : '1970-01-01 00:00:00',
                'is_activated' => isset($payload['is_activated']) ? (int)$payload['is_activated'] : 1,
                'is_center' => 1,
                'is_gv' => 1,
                'don_gia_gio' => isset($payload['don_gia_gio']) && '' !== trim((string)$payload['don_gia_gio']) && is_numeric($payload['don_gia_gio'])
                    ? (float)$payload['don_gia_gio']
                    : (float)CenterTeacherDashboardConstants::DEFAULT_TEACHING_HOUR_RATE,
                'don_gia_jlpt' => isset($payload['don_gia_jlpt']) && '' !== trim((string)$payload['don_gia_jlpt']) && is_numeric($payload['don_gia_jlpt'])
                    ? (float)$payload['don_gia_jlpt']
                    : null,
                'don_gia_kaiwa' => isset($payload['don_gia_kaiwa']) && '' !== trim((string)$payload['don_gia_kaiwa']) && is_numeric($payload['don_gia_kaiwa'])
                    ? (float)$payload['don_gia_kaiwa']
                    : null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $id = $this->repository->createTeacher($teacherData);

            if ('' !== $email) {
                $this->notifyTeacherAccountCreated($id, '' !== $username ? $username : $email, $initialPassword);
            }

            if ('' !== $avatarBase64) {
                $savedUrl = $this->storeTeacherAvatarBase64($avatarBase64, $id);

                if ($savedUrl) {
                    $this->repository->updateTeacher($id, [
                        'avatar_url' => $savedUrl,
                        'updated_at' => now(),
                    ]);
                }
            } elseif ($avatar) {
                $this->repository->updateTeacher($id, [
                    'avatar_url' => $this->storeTeacherAvatar($avatar, $id),
                    'updated_at' => now(),
                ]);
            }

            $displayName = $this->formatTeacherDisplayName($maGv, $hodem, $ten);

            return [
                'success' => true,
                'id' => $id,
                'label' => $displayName,
                'display_name' => $displayName,
                'message' => 'Đã thêm mới giảng viên',
            ];
        } catch (Exception $e) {
            Log::error('Create teacher error: ' . $e->getMessage());

            return ['success' => false, 'error' => 'Lỗi hệ thống: ' . $e->getMessage()];
        }
    }

    /**
     * Update an existing teacher.
     *
     * @param int $id
     * @param array $payload
     * @param UploadedFile|null $avatar
     *
     * @return array{success: bool, error?: string, message?: string}
     */
    public function updateTeacher(int $id, array $payload, ?UploadedFile $avatar = null): array
    {
        if (isset($payload['ho_ten'])) {
            $rawHoTen = trim(preg_replace('/\s+/u', ' ', (string)$payload['ho_ten']));

            if ('' === $rawHoTen) {
                return ['success' => false, 'error' => 'Họ và tên không được để trống'];
            }

            if (mb_strlen($rawHoTen) > 20) {
                return ['success' => false, 'error' => 'Họ và tên không được vượt quá 20 ký tự'];
            }

            if (!preg_match('/^[\p{L}\p{M}\s]+$/u', $rawHoTen)) {
                return ['success' => false, 'error' => 'Họ và tên không được chứa số hoặc ký tự đặc biệt'];
            }

            $parsedName = self::parseFullName($rawHoTen);
            $payload['hodem'] = $parsedName['hodem'];
            $payload['ten'] = $parsedName['ten'];
        }

        if (!array_key_exists('email', $payload)) {
            $payload['email'] = trim((string)($payload['username'] ?? ''));

            if (!filter_var($payload['email'], FILTER_VALIDATE_EMAIL)) {
                return ['success' => false, 'error' => 'Email là bắt buộc và phải đúng định dạng email'];
            }
        } elseif (empty($payload['username']) && !empty($payload['email'])) {
            $payload['username'] = $payload['email'];
        }

        $teacher = $this->repository->findTeacherById($id);

        if (!$teacher) {
            return ['success' => false, 'error' => 'Giảng viên không tồn tại'];
        }

        if (!isset($payload['ho_ten']) && (isset($payload['hodem']) || isset($payload['ten']))) {
            $newHodem = isset($payload['hodem']) ? trim((string)$payload['hodem']) : $teacher->hodem;
            $newTen = isset($payload['ten']) ? trim((string)$payload['ten']) : $teacher->ten;
            $combined = trim(preg_replace('/\s+/u', ' ', trim($newHodem . ' ' . $newTen)));

            if (mb_strlen($combined) > 20) {
                return ['success' => false, 'error' => 'Họ và tên không được vượt quá 20 ký tự'];
            }

            if (!preg_match('/^[\p{L}\p{M}\s]+$/u', $combined)) {
                return ['success' => false, 'error' => 'Họ và tên không được chứa số hoặc ký tự đặc biệt'];
            }
        }

        $email = trim((string)($payload['email'] ?? ''));
        $username = trim((string)($payload['username'] ?? ''));
        $maGv = trim((string)($payload['ma_gv'] ?? ''));
        $avatarBase64 = trim((string)($payload['avatar_base64'] ?? ''));

        if ('' === $maGv) {
            return ['success' => false, 'error' => 'Mã giảng viên không được để trống'];
        }

        if (mb_strlen($maGv) > 20) {
            return ['success' => false, 'error' => 'Mã giảng viên không được vượt quá 20 ký tự'];
        }

        if (preg_match('/\s/', $maGv)) {
            return ['success' => false, 'error' => 'Mã giảng viên không được chứa khoảng trắng'];
        }

        if (!preg_match('/^[a-zA-Z0-9@._-]+$/', $maGv)) {
            return ['success' => false, 'error' => 'Mã giảng viên không được chứa ký tự đặc biệt (ngoại trừ @, -, ., _)'];
        }

        $existMaGv = $this->repository->findTeacherByMaGv($maGv);

        if ($existMaGv && (int)$existMaGv->id !== $id) {
            return ['success' => false, 'error' => "Mã giảng viên '{$maGv}' đã bị trùng lặp"];
        }

        if ('' !== $email) {
            if (mb_strlen($email) > 30) {
                return ['success' => false, 'error' => 'Email không được vượt quá 30 ký tự'];
            }

            $existEmail = $this->repository->findTeacherByEmail($email);

            if ($existEmail && (int)$existEmail->id !== $id) {
                return ['success' => false, 'error' => "Email '{$email}' đã bị trùng lặp"];
            }
        }

        if ('' !== $username) {
            $existUser = $this->repository->findTeacherByUsername($username);

            if ($existUser && (int)$existUser->id !== $id) {
                return ['success' => false, 'error' => "Username '{$username}' đã bị trùng lặp"];
            }
        }

        $password = trim((string)($payload['password'] ?? ''));

        if ('' !== $password && mb_strlen($password) < 6) {
            return ['success' => false, 'error' => 'Mật khẩu phải có ít nhất 6 ký tự'];
        }

        $phone = isset($payload['phone']) ? trim((string)$payload['phone']) : null;

        if (null !== $phone && '' !== $phone) {
            if (mb_strlen($phone) < 5 || mb_strlen($phone) > 20) {
                return ['success' => false, 'error' => 'Số điện thoại phải từ 5 đến 20 ký tự'];
            }

            if (!preg_match('/^[0-9+\-.\s()]+$/', $phone)) {
                return ['success' => false, 'error' => 'Số điện thoại chỉ được chứa chữ số và các ký tự + - . ( )'];
            }

            $existPhone = $this->repository->findTeacherByPhone($phone);

            if ($existPhone && (int)$existPhone->id !== $id) {
                return ['success' => false, 'error' => "Số điện thoại '{$phone}' đã bị trùng lặp"];
            }
        }

        $chucdanh = isset($payload['chucdanh']) ? trim((string)$payload['chucdanh']) : null;

        if (null !== $chucdanh && '' !== $chucdanh && mb_strlen($chucdanh) > 100) {
            return ['success' => false, 'error' => 'Chức danh không được vượt quá 100 ký tự'];
        }

        $ngaysinh = isset($payload['ngaysinh']) ? trim((string)$payload['ngaysinh']) : null;

        if (null !== $ngaysinh && '' !== $ngaysinh) {
            try {
                $dob = Carbon::parse($ngaysinh);

                if ($dob->greaterThan(Carbon::now()->subYears(18)->endOfDay())) {
                    return ['success' => false, 'error' => 'Giảng viên phải đủ 18 tuổi'];
                }
            } catch (\Throwable $e) {
                return ['success' => false, 'error' => 'Ngày sinh không hợp lệ'];
            }
        }

        $updateData = [
            'updated_at' => now(),
        ];

        if (isset($payload['hodem'])) {
            $updateData['hodem'] = trim((string)$payload['hodem']);
        }

        if (isset($payload['ten'])) {
            $updateData['ten'] = trim((string)$payload['ten']);
        }

        if ('' !== $username) {
            $updateData['username'] = $username;
        }

        $updateData['ma_gv'] = $maGv;

        if ('' !== $email) {
            $updateData['email'] = $email;
        }

        if (isset($payload['phone'])) {
            $updateData['phone'] = trim((string)$payload['phone']);
        }

        if (isset($payload['chucdanh'])) {
            $updateData['chucdanh'] = trim((string)$payload['chucdanh']);
        }

        if (isset($payload['gioitinh'])) {
            $gioitinhRaw = $payload['gioitinh'];
            $updateData['gioitinh'] = ('nam' === mb_strtolower((string)$gioitinhRaw) || '0' === (string)$gioitinhRaw || 0 === $gioitinhRaw) ? 0 : 1;
        }

        if (isset($payload['ngaysinh']) && '' !== trim((string)$payload['ngaysinh'])) {
            $updateData['ngaysinh'] = trim((string)$payload['ngaysinh']);
        }

        if (!empty($payload['password'])) {
            $updateData['password'] = Hash::make(trim((string)$payload['password']));
        }

        if (isset($payload['is_activated'])) {
            $updateData['is_activated'] = (int)$payload['is_activated'];
        }

        if ('' !== $avatarBase64) {
            $savedUrl = $this->storeTeacherAvatarBase64($avatarBase64, $id);

            if ($savedUrl) {
                $updateData['avatar_url'] = $savedUrl;
            }
        } elseif ($avatar) {
            $updateData['avatar_url'] = $this->storeTeacherAvatar($avatar, $id);
        }

        if (array_key_exists('don_gia_gio', $payload) && null !== $payload['don_gia_gio'] && '' !== trim((string)$payload['don_gia_gio'])) {
            $updateData['don_gia_gio'] = (float)$payload['don_gia_gio'];
        }

        if (array_key_exists('don_gia_jlpt', $payload) && null !== $payload['don_gia_jlpt'] && '' !== trim((string)$payload['don_gia_jlpt'])) {
            $updateData['don_gia_jlpt'] = (float)$payload['don_gia_jlpt'];
        }

        if (array_key_exists('don_gia_kaiwa', $payload) && null !== $payload['don_gia_kaiwa'] && '' !== trim((string)$payload['don_gia_kaiwa'])) {
            $updateData['don_gia_kaiwa'] = (float)$payload['don_gia_kaiwa'];
        }

        $this->repository->updateTeacher($id, $updateData);

        $newHodem = $updateData['hodem'] ?? $teacher->hodem;
        $newTen = $updateData['ten'] ?? $teacher->ten;
        $displayName = $this->formatTeacherDisplayName($maGv, $newHodem, $newTen);

        return [
            'success' => true,
            'message' => 'Đã cập nhật thông tin giảng viên',
            'label' => $displayName,
            'display_name' => $displayName,
        ];
    }

    /**
     * Import teachers from request payload (JSON array or uploaded Excel file).
     *
     * @param Request $request
     *
     * @return array
     */
    public function importTeachersFromRequest(Request $request): array
    {
        if ($request->has('teachers') && is_array($request->input('teachers'))) {
            return $this->importTeachersBatch($request->input('teachers'));
        }

        $fileValidation = $this->validator->validateImportFile($request);

        if (!$fileValidation['valid']) {
            return ['success' => false, 'error' => $fileValidation['error']];
        }

        $file = $fileValidation['file'];

        if (!class_exists(IOFactory::class)) {
            return ['success' => false, 'error' => 'Hệ thống cần thư viện phpoffice/phpspreadsheet'];
        }

        try {
            $spreadsheet = IOFactory::load($file->getRealPath());
            $rows = [];
            $headerFound = false;

            foreach ($spreadsheet->getAllSheets() as $sheet) {
                $sheetRows = $sheet->toArray(null, true, true, false);
                $headerIndex = null;
                $columns = [];

                foreach (array_slice($sheetRows, 0, 20, true) as $index => $candidate) {
                    $mappedColumns = $this->mapImportColumns($candidate);

                    if (null !== $mappedColumns) {
                        $headerIndex = $index;
                        $columns = $mappedColumns;
                        $headerFound = true;
                        break;
                    }
                }

                if (null === $headerIndex) {
                    continue;
                }

                foreach (array_slice($sheetRows, $headerIndex + 1) as $row) {
                    if (empty(array_filter($row, static fn ($value) => '' !== trim((string)$value)))) {
                        continue;
                    }

                    $rows[] = $this->mapImportRow($row, $columns);

                    if (count($rows) > 500) {
                        return ['success' => false, 'error' => 'Chỉ hỗ trợ tối đa 500 dòng giảng viên mỗi lần import'];
                    }
                }

                break;
            }

            if (!$headerFound) {
                return ['success' => false, 'error' => 'Không nhận diện được dòng tiêu đề có Username/Mã giảng viên và Tên'];
            }

            $res = $this->importTeachersBatch($rows);
            $msg = "Import thành công {$res['added']} giảng viên.";

            if ($res['failed'] > 0) {
                $errText = implode('; ', array_slice($res['errors'], 0, 5));
                $msg .= " Thất bại {$res['failed']} dòng. Lỗi: {$errText}";
            }

            $res['message'] = $msg;

            return $res;
        } catch (Exception $e) {
            Log::error('Import GV Exception: ' . $e->getMessage());

            return ['success' => false, 'error' => 'Lỗi xử lý file Excel: ' . $e->getMessage()];
        }
    }

    /**
     * Batch import teachers from payload.
     *
     * @param array $rows
     *
     * @return array
     */
    public function importTeachersBatch(array $rows): array
    {
        if (count($rows) > 500) {
            return ['success' => false, 'total' => count($rows), 'added' => 0, 'failed' => count($rows), 'errors' => ['Chỉ hỗ trợ tối đa 500 dòng giảng viên mỗi lần import']];
        }

        $added = 0;
        $failed = 0;
        $errors = [];
        $seenMaGvs = [];

        foreach ($rows as $idx => $row) {
            $rowNum = $idx + 1;

            if (!is_array($row)) {
                $failed++;
                $errors[] = "Dòng {$rowNum}: Dữ liệu không hợp lệ";

                continue;
            }

            $validation = $this->validator->validateImportRow($row);

            if (!$validation['valid']) {
                $failed++;
                $errors[] = "Dòng {$rowNum}: " . implode(', ', $validation['errors']);

                continue;
            }

            $maGv = trim((string)($row['ma_gv'] ?? ''));

            if ('' !== $maGv) {
                $lowerMaGv = mb_strtolower($maGv);

                if (in_array($lowerMaGv, $seenMaGvs, true)) {
                    $failed++;
                    $errors[] = "Dòng {$rowNum}: Mã giảng viên '{$maGv}' bị trùng lặp trong danh sách import";

                    continue;
                }

                $seenMaGvs[] = $lowerMaGv;
            }

            $row['is_import'] = true;
            $res = $this->createOrReuseTeacher($row);

            if ($res['success']) {
                $added++;
            } else {
                $failed++;
                $err = $res['error'] ?? 'Lỗi không xác định';
                $errors[] = "Dòng {$rowNum}: {$err}";
            }
        }

        $result = [
            'success' => $added > 0,
            'total' => count($rows),
            'added' => $added,
            'failed' => $failed,
            'errors' => $errors,
        ];

        if (0 === $added) {
            $result['error'] = $errors[0] ?? 'Không có dòng giảng viên hợp lệ';
        } else {
            $msg = "Đã import thành công {$added}/{$result['total']} giảng viên.";

            if ($failed > 0) {
                $msg .= " (Thất bại {$failed} dòng)";
            }

            $result['message'] = $msg;
        }

        return $result;
    }

    /**
     * Remove teacher from center with active class assignment check.
     *
     * @param int $id
     *
     * @return array{success: bool, error?: string, message?: string, active_classes?: array}
     */
    public function removeTeacherFromCenter(int $id): array
    {
        $activeClasses = $this->repository->getActiveClasses($id);

        if ($activeClasses->isNotEmpty()) {
            $classList = $activeClasses->pluck('ten_lop')->implode(', ');

            return [
                'success' => false,
                'error' => "Không thể gỡ giảng viên vì đang phụ trách {$activeClasses->count()} lớp học: [{$classList}]. Vui lòng phân công lại lớp học trước khi gỡ.",
                'active_classes' => $activeClasses->toArray(),
            ];
        }

        $this->repository->softDeleteTeacher($id);

        return [
            'success' => true,
            'message' => 'Đã xóa giảng viên khỏi trung tâm',
        ];
    }

    /**
     * Toggle teacher center status.
     *
     * @param int $id
     *
     * @return bool
     */
    public function toggleTeacherStatus(int $id): bool
    {
        return $this->repository->toggleTeacherStatus($id);
    }

    /**
     * Check field duplicate.
     *
     * @param string $field
     * @param string $value
     * @param int|null $excludeId
     *
     * @return bool
     */
    public function checkFieldDuplicate(string $field, string $value, ?int $excludeId = null): bool
    {
        if ('ma_gv' === $field) {
            $teacher = $this->repository->findTeacherByMaGv($value);

            return null !== $teacher && (null === $excludeId || (int)$teacher->id !== $excludeId);
        }

        if ('username' === $field) {
            $user = $this->repository->findTeacherByUsername($value);

            return null !== $user && 1 == $user->is_center && (null === $excludeId || (int)$user->id !== $excludeId);
        }

        if ('email' === $field) {
            $user = $this->repository->findTeacherByEmail($value);

            return null !== $user && 1 == $user->is_center && (null === $excludeId || (int)$user->id !== $excludeId);
        }

        if ('phone' === $field) {
            $user = $this->repository->findTeacherByPhone($value);

            return null !== $user && 1 == $user->is_center && (null === $excludeId || (int)$user->id !== $excludeId);
        }

        return false;
    }

    /**
     * Store a teacher avatar and return its public URL.
     *
     * @param UploadedFile $avatar
     * @param int $teacherId
     *
     * @return string
     */
    private function storeTeacherAvatar(UploadedFile $avatar, int $teacherId): string
    {
        $this->validator->validateAvatar($avatar);
        $extension = strtolower($avatar->getClientOriginalExtension());
        $filename = $teacherId . '_' . Str::uuid() . '.' . $extension;
        $path = 'center/teachers/avatars/' . $filename;
        $r2Url = trim((string)config('filesystems.disks.r2.url'));

        if ('' !== $r2Url) {
            try {
                Storage::disk('r2')->put($path, file_get_contents($avatar), 'public');

                return rtrim($r2Url, '/') . '/' . $path;
            } catch (Exception $exception) {
                Log::warning('Teacher avatar R2 upload failed: ' . $exception->getMessage());
            }
        }

        $localPath = $avatar->store('public/center/teachers/avatars');

        return '/storage/' . str_replace('public/', '', $localPath);
    }

    /**
     * Store teacher avatar from base64 cropped string.
     *
     * @param string $base64
     * @param int $teacherId
     *
     * @return string|null
     */
    private function storeTeacherAvatarBase64(string $base64, int $teacherId): ?string
    {
        if (empty($base64) || !preg_match('#^data:(image/(?:jpeg|png|gif|webp));base64,(.+)$#s', $base64, $matches)) {
            return null;
        }

        try {
            $decoded = base64_decode(str_replace(' ', '+', $matches[2]), true);
            $imageInfo = false !== $decoded ? getimagesizefromstring($decoded) : false;

            if (false === $imageInfo || ($imageInfo['mime'] ?? '') !== $matches[1]) {
                return null;
            }

            $extensions = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/gif' => 'gif',
                'image/webp' => 'webp',
            ];
            $extension = $extensions[$matches[1]] ?? 'jpg';
            $filename = $teacherId . '_' . Str::uuid() . '.' . $extension;
            $path = 'center/teachers/avatars/' . $filename;
            $r2Url = trim((string)config('filesystems.disks.r2.url'));

            if ('' !== $r2Url) {
                try {
                    Storage::disk('r2')->put($path, $decoded, 'public');

                    return rtrim($r2Url, '/') . '/' . $path;
                } catch (Exception $exception) {
                    Log::warning('Teacher avatar R2 upload failed: ' . $exception->getMessage());
                }
            }

            Storage::disk('public')->put($path, $decoded);

            return '/storage/' . $path;
        } catch (Exception $exception) {
            Log::error('Teacher avatar base64 upload failed: ' . $exception->getMessage());

            return null;
        }
    }

    /**
     * Normalize an existing avatar path for the teacher card.
     *
     * @param string|null $avatarUrl
     *
     * @return string|null
     */
    private function resolveAvatarUrl(?string $avatarUrl): ?string
    {
        if (!$avatarUrl) {
            return null;
        }

        if (str_starts_with($avatarUrl, 'http://') || str_starts_with($avatarUrl, 'https://')) {
            $r2Endpoint = rtrim((string)config('filesystems.disks.r2.endpoint'), '/');

            if ('' !== $r2Endpoint && str_starts_with($avatarUrl, $r2Endpoint)) {
                return null;
            }

            return $avatarUrl;
        }

        return url($avatarUrl);
    }

    /**
     * Normalize an imported teacher status.
     *
     * @param string $status
     *
     * @return int|null
     */
    private function normalizeImportStatus(string $status): ?int
    {
        $normalized = mb_strtolower(trim($status));

        if ('' === $normalized || in_array($normalized, ['hoạt động', 'hoat dong', 'active', '1'], true)) {
            return 1;
        }

        if (in_array($normalized, ['vô hiệu hóa', 'vo hieu hoa', 'đã khóa', 'da khoa', 'inactive', '0'], true)) {
            return 0;
        }

        return null;
    }

    /**
     * Map import headers to teacher fields.
     *
     * @param array $row
     *
     * @return array|null
     */
    private function mapImportColumns(array $row): ?array
    {
        $headers = array_map(static function ($value) {
            return trim(preg_replace('/\s+/', ' ', mb_strtolower(str_replace('*', '', (string)$value))));
        }, $row);
        $maGv = $this->findImportColumn($headers, ['ma_gv', 'mã gv', 'mã giảng viên', 'magv', 'ma gv', 'mã giáo viên', 'ma giao vien', 'teacher code', 'code']);
        $username = $this->findImportColumn($headers, ['username', 'tên đăng nhập', 'ten dang nhap', 'tài khoản', 'tai khoan']);
        $hoTen = $this->findImportColumn($headers, ['ho_ten', 'họ và tên', 'họ tên', 'hoten', 'ho va ten', 'ho ten', 'fullname', 'full name', 'tên đầy đủ']);
        $hodem = $this->findImportColumn($headers, ['hodem', 'họ đệm', 'ho dem', 'họ', 'ho', 'họ và tên đệm']);
        $ten = $this->findImportColumn($headers, ['ten', 'tên', 'tên gv', 'tên giảng viên', 'first name']);
        $email = $this->findImportColumn($headers, ['email', 'hộp thư', 'thu dien tu', 'mail']);

        if (null === $ten && null === $hoTen) {
            return null;
        }

        if (null === $username && null === $maGv && null === $email) {
            return null;
        }

        if (null === $username) {
            $username = $maGv ?? $email;
        }

        return [
            'ma_gv' => $maGv,
            'username' => $username,
            'ho_ten' => $hoTen,
            'hodem' => $hodem,
            'ten' => $ten,
            'password' => $this->findImportColumn($headers, ['password', 'mật khẩu', 'mat khau', 'pass']),
            'email' => $email,
            'chucdanh' => $this->findImportColumn($headers, ['chucdanh', 'chức danh', 'chuc danh', 'chức vụ', 'chuc vu', 'title']),
            'phone' => $this->findImportColumn($headers, ['phone', 'sđt', 'sdt', 'điện thoại', 'dien thoai', 'số điện thoại', 'so dien thoai']),
            'gioitinh' => $this->findImportColumn($headers, ['gioitinh', 'giới tính', 'gioi tinh', 'gt', 'gender', 'sex']),
            'ngaysinh' => $this->findImportColumn($headers, ['ngaysinh', 'ngày sinh', 'ngay sinh', 'dob', 'birthdate', 'birth date']),
            'status' => $this->findImportColumn($headers, ['is_activated', 'status', 'trạng thái', 'trang thai', 'kích hoạt', 'kich hoat']),
        ];
    }

    /**
     * Find a teacher import column by its accepted aliases.
     *
     * @param array $headers
     * @param array $aliases
     *
     * @return int|null
     */
    private function findImportColumn(array $headers, array $aliases): ?int
    {
        foreach ($headers as $index => $header) {
            if (in_array($header, $aliases, true)) {
                return $index;
            }
        }

        return null;
    }

    /**
     * Map a spreadsheet row to teacher import data.
     *
     * @param array $row
     * @param array $columns
     *
     * @return array
     */
    private function mapImportRow(array $row, array $columns): array
    {
        $value = static fn (string $field) => !isset($columns[$field]) || null === $columns[$field] ? '' : trim((string)($row[$columns[$field]] ?? ''));

        $rawHoTen = $value('ho_ten');
        $hodem = $value('hodem');
        $ten = $value('ten');

        if ('' !== $rawHoTen && '' === $ten) {
            $parsed = self::parseFullName($rawHoTen);
            $hodem = $parsed['hodem'];
            $ten = $parsed['ten'];
        }

        return [
            'ma_gv' => $value('ma_gv'),
            'username' => $value('username'),
            'ho_ten' => '' !== $rawHoTen ? $rawHoTen : trim($hodem . ' ' . $ten),
            'hodem' => $hodem,
            'ten' => $ten,
            'password' => $value('password'),
            'email' => $value('email'),
            'chucdanh' => $value('chucdanh'),
            'phone' => $value('phone'),
            'gioitinh' => $value('gioitinh'),
            'ngaysinh' => $this->normalizeImportDate($value('ngaysinh')),
            'is_activated' => $this->normalizeImportStatus($value('status')),
        ];
    }

    /**
     * Normalize an imported teacher birth date.
     *
     * @param string $date
     *
     * @return string
     */
    private function normalizeImportDate(string $date): string
    {
        if ('' === $date) {
            return '';
        }

        if (is_numeric($date) && (float)$date > 10000 && (float)$date < 60000) {
            return SpreadsheetDate::excelToDateTimeObject((float)$date)->format('Y-m-d');
        }

        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y'] as $format) {
            if (Carbon::hasFormat($date, $format)) {
                return Carbon::createFromFormat($format, $date)->format('Y-m-d');
            }
        }

        return $date;
    }

    /**
     * Notify a newly created teacher about the account according to the account setting.
     *
     * @param int $teacherId
     * @param string $account
     * @param string $password
     *
     * @return void
     */
    private function notifyTeacherAccountCreated(int $teacherId, string $account, string $password): void
    {
        try {
            $this->autoNotificationService->notifyTeacher(
                CenterNotificationSettingConstants::EVENT_ACCOUNT,
                $teacherId,
                [
                    'title' => CenterNotificationSettingConstants::ACCOUNT_TEACHER_TITLE,
                    'content' => sprintf(CenterNotificationSettingConstants::ACCOUNT_TEACHER_CONTENT, $account),
                    'loai' => CenterNotificationConstants::TYPE_SUCCESS,
                ],
                ['tai_khoan' => $account, 'mat_khau' => $password]
            );
        } catch (Exception $e) {
            report($e);
        }
    }
}
