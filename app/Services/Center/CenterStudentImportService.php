<?php

namespace App\Services\Center;

use DateTime;
use Illuminate\Http\UploadedFile;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as SpreadsheetDate;
use Throwable;

class CenterStudentImportService
{
    /**
     * Read and normalize rows from an uploaded student file.
     *
     * @param UploadedFile $file
     *
     * @return array
     */
    public function readRows(UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());

        if (in_array($extension, ['xlsx', 'xls'], true)) {
            $spreadsheet = IOFactory::load($file->getRealPath());
            $sheetRows = $spreadsheet->getActiveSheet()->toArray(null, true, true, false);

            return $this->normalizeRows($sheetRows);
        }

        $handle = fopen($file->getRealPath(), 'r');

        if (false === $handle) {
            return [];
        }

        $sheetRows = [];

        while (false !== ($data = fgetcsv($handle))) {
            $sheetRows[] = $data;
        }

        fclose($handle);

        return $this->normalizeRows($sheetRows);
    }

    /**
     * Validate and normalize student import rows.
     *
     * @param array $rows
     * @param array $existingEmails
     * @param array $existingPhones
     * @param array $existingMasvs
     *
     * @return array
     */
    public function validateRows(
        array $rows,
        array $existingEmails,
        array $existingPhones,
        array $existingMasvs = []
    ): array {
        $errors = [];
        $validatedRows = [];
        $masvsInFile = [];
        $emailsInFile = [];
        $phonesInFile = [];

        foreach ($rows as $index => $row) {
            $errorCountBeforeRow = count($errors);
            $rowNumber = (int)($row['row_number'] ?? $row['rowNumber'] ?? ($index + 2));
            $masv = preg_replace('/\s+/u', '', trim((string)($row['masv'] ?? '')));
            $masvKey = mb_strtolower($masv);
            $hoTen = preg_replace('/\s+/u', ' ', trim((string)($row['ho_ten'] ?? '')));
            $hodem = preg_replace('/\s+/u', ' ', trim((string)($row['hodem'] ?? '')));
            $ten = preg_replace('/\s+/u', ' ', trim((string)($row['ten'] ?? '')));
            $email = strtolower(trim((string)($row['email'] ?? '')));
            $phone = trim((string)($row['sdt_zalo_line'] ?? $row['dienthoai'] ?? ''));
            $birthday = $this->normalizeDate($row['ngaysinh'] ?? null);
            $rawGender = trim((string)($row['gioitinh'] ?? ''));
            $password = trim((string)($row['password'] ?? ''));
            $country = trim((string)($row['quoc_gia'] ?? ''));
            $facebookUrl = trim((string)($row['link_facebook'] ?? ''));
            $qrUrl = trim((string)($row['link_qr_ket_ban'] ?? ''));
            $entranceLevel = trim((string)($row['trinh_do_dau_vao'] ?? ''));
            $handoverInformation = trim((string)($row['thong_tin_ban_giao'] ?? ''));

            if ('' === $masv) {
                $errors[] = "Dòng {$rowNumber}: thiếu mã học viên.";
            } elseif (mb_strlen($masv) > 50) {
                $errors[] = "Dòng {$rowNumber}: mã học viên không được vượt quá 50 ký tự.";
            } elseif (!preg_match('/^[a-zA-Z0-9.@#_-]+$/', $masv)) {
                $errors[] = "Dòng {$rowNumber}: mã học viên chứa ký tự không hợp lệ (chỉ chấp nhận chữ cái, chữ số và . @ # _ -).";
            } elseif (isset($masvsInFile[$masvKey])) {
                $errors[] = "Dòng {$rowNumber}: mã học viên trùng với dòng {$masvsInFile[$masvKey]} trong file.";
            } elseif (isset($existingMasvs[$masvKey])) {
                $errors[] = "Dòng {$rowNumber}: mã học viên đã tồn tại trong hệ thống.";
            }

            if ('' !== $masv) {
                $masvsInFile[$masvKey] = $rowNumber;
            }

            if ('' !== $hoTen) {
                $parsedName = CenterStudentService::parseFullName($hoTen);
                $hodem = $parsedName['hodem'];
                $ten = $parsedName['ten'];
                $fullName = $parsedName['full_name'];
            } else {
                $fullName = trim($hodem . ' ' . $ten);
            }

            if ('' === $fullName || '' === $ten) {
                $errors[] = "Dòng {$rowNumber}: thiếu họ tên học viên.";
            } else {
                if (mb_strlen($ten) > 255) {
                    $errors[] = "Dòng {$rowNumber}: tên học viên không được vượt quá 255 ký tự.";
                }

                if (mb_strlen($hodem) > 255) {
                    $errors[] = "Dòng {$rowNumber}: họ đệm không được vượt quá 255 ký tự.";
                }
            }

            $displayName = '' !== $masv && '' !== $fullName
                ? trim($masv . ' ' . $fullName)
                : trim((string)($row['ten_hien_thi'] ?? $fullName));

            if (mb_strlen($displayName) > 255) {
                $errors[] = "Dòng {$rowNumber}: tên hiển thị không được vượt quá 255 ký tự.";
            }

            if ('' === $email) {
                $errors[] = "Dòng {$rowNumber}: thiếu email.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Dòng {$rowNumber}: email không đúng định dạng.";
            } elseif (mb_strlen($email) > 255) {
                $errors[] = "Dòng {$rowNumber}: email không được vượt quá 255 ký tự.";
            } elseif (isset($emailsInFile[$email])) {
                $errors[] = "Dòng {$rowNumber}: email trùng với dòng {$emailsInFile[$email]} trong file.";
            } elseif (isset($existingEmails[$email])) {
                $errors[] = "Dòng {$rowNumber}: email đã tồn tại trong hệ thống.";
            }

            if ('' !== $email) {
                $emailsInFile[$email] = $rowNumber;
            }

            if ('' !== $phone) {
                if (mb_strlen($phone) < 5 || mb_strlen($phone) > 50) {
                    $errors[] = "Dòng {$rowNumber}: số điện thoại/Zalo/Line phải từ 5 đến 50 ký tự.";
                } elseif (!preg_match('/^[a-zA-Z0-9\+\-\.\s]+$/', $phone)) {
                    $errors[] = "Dòng {$rowNumber}: số điện thoại/Zalo/Line không đúng định dạng.";
                } elseif (isset($phonesInFile[$phone])) {
                    $errors[] = "Dòng {$rowNumber}: số điện thoại/Zalo/Line trùng với dòng {$phonesInFile[$phone]} trong file.";
                } elseif (isset($existingPhones[$phone])) {
                    $errors[] = "Dòng {$rowNumber}: số điện thoại/Zalo/Line đã tồn tại trong hệ thống.";
                }

                $phonesInFile[$phone] = $rowNumber;
            }

            if (!empty($row['ngaysinh']) && null === $birthday) {
                $errors[] = "Dòng {$rowNumber}: ngày sinh không đúng định dạng.";
            } elseif (null !== $birthday && $birthday >= date('Y-m-d')) {
                $errors[] = "Dòng {$rowNumber}: ngày sinh phải là một ngày trong quá khứ.";
            }

            if ('' !== $rawGender) {
                $gender = $this->normalizeGender($rawGender);

                if (null === $gender) {
                    $errors[] = "Dòng {$rowNumber}: giới tính không hợp lệ (chỉ chấp nhận Nam/Nữ, 1/0, Male/Female hoặc M/F).";
                }
            } else {
                $gender = 1;
            }

            if ('' === $password) {
                $errors[] = "Dòng {$rowNumber}: thiếu mật khẩu.";
            } elseif (strlen($password) < 6) {
                $errors[] = "Dòng {$rowNumber}: mật khẩu phải có ít nhất 6 ký tự.";
            }

            if ('' !== $country) {
                if (mb_strlen($country) > 50) {
                    $errors[] = "Dòng {$rowNumber}: quốc gia không được vượt quá 50 ký tự.";
                }
            } else {
                $country = 'Việt Nam';
            }

            if (
                '' !== $facebookUrl
                && (mb_strlen($facebookUrl) > 500
                    || !filter_var($facebookUrl, FILTER_VALIDATE_URL)
                    || !preg_match('/^(https?:\/\/)?(www\.)?(facebook\.com|fb\.com)\/.+$/i', $facebookUrl))
            ) {
                $errors[] = "Dòng {$rowNumber}: link Facebook không đúng định dạng hoặc vượt quá 500 ký tự.";
            }

            if ('' !== $qrUrl && (mb_strlen($qrUrl) > 500 || !filter_var($qrUrl, FILTER_VALIDATE_URL))) {
                $errors[] = "Dòng {$rowNumber}: link QR kết bạn không đúng định dạng URL hoặc vượt quá 500 ký tự.";
            }

            if (
                mb_strlen($entranceLevel) > 100
                || ('' !== $entranceLevel && !preg_match('/^[\p{L}0-9\s\-_\.\+\/]+$/u', $entranceLevel))
            ) {
                $errors[] = "Dòng {$rowNumber}: trình độ đầu vào không hợp lệ hoặc vượt quá 100 ký tự.";
            }

            if (mb_strlen($handoverInformation) > 2000) {
                $errors[] = "Dòng {$rowNumber}: thông tin bàn giao không được vượt quá 2000 ký tự.";
            }

            if (count($errors) > $errorCountBeforeRow) {
                continue;
            }

            $validatedRows[] = [
                'masv' => $masv,
                'ho_ten' => $fullName,
                'hodem' => $hodem,
                'ten' => $ten,
                'ten_hien_thi' => $displayName,
                'email' => $email,
                'sdt_zalo_line' => $phone,
                'ngaysinh' => $birthday,
                'gioitinh' => $gender,
                'password' => $password,
                'quoc_gia' => $country,
                'link_facebook' => $facebookUrl,
                'link_qr_ket_ban' => $qrUrl,
                'thong_tin_ban_giao' => $handoverInformation,
                'trinh_do_dau_vao' => $entranceLevel,
            ];
        }

        return compact('errors', 'validatedRows');
    }

    /**
     * Normalize uploaded spreadsheet rows.
     *
     * @param array $sheetRows
     *
     * @return array
     */
    private function normalizeRows(array $sheetRows): array
    {
        $sheetRows = array_values(array_filter($sheetRows, static function ($row): bool {
            if (!is_array($row)) {
                return false;
            }

            return count(array_filter($row, static fn ($value): bool => null !== $value && '' !== trim((string)$value))) > 0;
        }));

        if (empty($sheetRows)) {
            return [];
        }

        $header = array_map(fn ($value): string => $this->normalizeHeader((string)$value), $sheetRows[0]);
        $hasHeader = count(array_filter($header)) > 0
            && count(array_intersect($header, ['masv', 'ho_ten', 'hodem', 'ten', 'email', 'sdt_zalo_line', 'dienthoai', 'ngaysinh', 'gioitinh', 'password'])) > 0;
        $dataRows = $hasHeader ? array_slice($sheetRows, 1) : $sheetRows;
        $fallbackColumns = [
            'masv',
            'hodem',
            'ten',
            'ten_hien_thi',
            'email',
            'password',
            'ngaysinh',
            'gioitinh',
            'quoc_gia',
            'sdt_zalo_line',
            'link_facebook',
            'link_qr_ket_ban',
            'trinh_do_dau_vao',
            'thong_tin_ban_giao',
        ];
        $rows = [];

        foreach ($dataRows as $index => $data) {
            $row = ['row_number' => $index + ($hasHeader ? 2 : 1)];

            foreach ($data as $columnIndex => $value) {
                $key = $hasHeader ? ($header[$columnIndex] ?? null) : ($fallbackColumns[$columnIndex] ?? null);

                if (!$key) {
                    continue;
                }

                $row[$key] = trim((string)$value);
            }

            $hasData = !empty(array_filter(
                $row,
                static fn ($value, $key): bool => 'row_number' !== $key && '' !== trim((string)$value),
                ARRAY_FILTER_USE_BOTH
            ));

            if ($hasData) {
                $rows[] = $row;
            }
        }

        return $rows;
    }

    /**
     * Normalize an import header to an internal field key.
     *
     * @param string $header
     *
     * @return string
     */
    private function normalizeHeader(string $header): string
    {
        $key = strtolower(trim($header));
        $key = str_replace([' ', '-', '.'], '_', $key);
        $key = strtr($key, [
            'à' => 'a', 'á' => 'a', 'ạ' => 'a', 'ả' => 'a', 'ã' => 'a',
            'â' => 'a', 'ầ' => 'a', 'ấ' => 'a', 'ậ' => 'a', 'ẩ' => 'a', 'ẫ' => 'a',
            'ă' => 'a', 'ằ' => 'a', 'ắ' => 'a', 'ặ' => 'a', 'ẳ' => 'a', 'ẵ' => 'a',
            'è' => 'e', 'é' => 'e', 'ẹ' => 'e', 'ẻ' => 'e', 'ẽ' => 'e',
            'ê' => 'e', 'ề' => 'e', 'ế' => 'e', 'ệ' => 'e', 'ể' => 'e', 'ễ' => 'e',
            'ì' => 'i', 'í' => 'i', 'ị' => 'i', 'ỉ' => 'i', 'ĩ' => 'i',
            'ò' => 'o', 'ó' => 'o', 'ọ' => 'o', 'ỏ' => 'o', 'õ' => 'o',
            'ô' => 'o', 'ồ' => 'o', 'ố' => 'o', 'ộ' => 'o', 'ổ' => 'o', 'ỗ' => 'o',
            'ơ' => 'o', 'ờ' => 'o', 'ớ' => 'o', 'ợ' => 'o', 'ở' => 'o', 'ỡ' => 'o',
            'ù' => 'u', 'ú' => 'u', 'ụ' => 'u', 'ủ' => 'u', 'ũ' => 'u',
            'ư' => 'u', 'ừ' => 'u', 'ứ' => 'u', 'ự' => 'u', 'ử' => 'u', 'ữ' => 'u',
            'ỳ' => 'y', 'ý' => 'y', 'ỵ' => 'y', 'ỷ' => 'y', 'ỹ' => 'y',
            'đ' => 'd',
        ]);

        return match ($key) {
            'masv', 'ma_sv', 'ma_hoc_vien', 'mahocvien', 'ma_hv', 'mahv', 'code', 'student_code', 'ma_sinh_vien' => 'masv',
            'ho_ten', 'hoten', 'full_name', 'fullname', 'ho_va_ten' => 'ho_ten',
            'ho_dem', 'hodem', 'ho', 'ho_va_dem', 'ho_lot' => 'hodem',
            'ten', 'name' => 'ten',
            'ten_hien_thi', 'display_name' => 'ten_hien_thi',
            'email', 'email_dang_nhap' => 'email',
            'sdt', 'dien_thoai', 'dienthoai', 'phone', 'zalo', 'line', 'sdt_zalo_line' => 'sdt_zalo_line',
            'ngay_sinh', 'ngaysinh', 'birthday', 'dob' => 'ngaysinh',
            'gioi_tinh', 'gioitinh', 'gender' => 'gioitinh',
            'mat_khau', 'password' => 'password',
            'quoc_gia', 'quocgia', 'country' => 'quoc_gia',
            'ghi_chu', 'thong_tin_ban_giao' => 'thong_tin_ban_giao',
            'facebook', 'link_facebook' => 'link_facebook',
            'qr', 'link_qr', 'link_qr_ket_ban' => 'link_qr_ket_ban',
            'trinh_do', 'trinh_do_dau_vao' => 'trinh_do_dau_vao',
            default => $key,
        };
    }

    /**
     * Normalize an import date value.
     *
     * @param mixed $value
     *
     * @return string|null
     */
    private function normalizeDate($value): ?string
    {
        $value = trim((string)$value);

        if ('' === $value) {
            return null;
        }

        if (is_numeric($value)) {
            try {
                return SpreadsheetDate::excelToDateTimeObject((float)$value)->format('Y-m-d');
            } catch (Throwable $exception) {
                return null;
            }
        }

        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y', 'm/d/Y'] as $format) {
            $date = DateTime::createFromFormat($format, $value);

            if ($date && $date->format($format) === $value) {
                return $date->format('Y-m-d');
            }
        }

        $timestamp = strtotime($value);

        return $timestamp ? date('Y-m-d', $timestamp) : null;
    }

    /**
     * Normalize an import gender value.
     *
     * @param mixed $value
     *
     * @return int|null
     */
    private function normalizeGender($value): ?int
    {
        $value = mb_strtolower(trim((string)$value), 'UTF-8');

        if (in_array($value, ['1', 'nam', 'male', 'm'], true)) {
            return 1;
        }

        if (in_array($value, ['0', 'nữ', 'nu', 'female', 'f'], true)) {
            return 0;
        }

        return null;
    }
}
