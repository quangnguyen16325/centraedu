<?php

namespace App\DTO\CTSV;

class StudentImportRowDTO
{
    public string $masv        = '';
    public string $hodem       = '';
    public string $ten         = '';
    public string $email       = '';
    public string $ngaysinh    = '';
    public string $gioitinh    = '';
    public string $dienthoai   = '';
    public string $diachi      = '';
    public string $queque      = '';
    public string $cmnd        = '';
    public string $dan_toc     = '';

    /** @var array<string> */
    public array $errors       = [];
    public bool $isDuplicate   = false;

    /**
     * Build a DTO from a CSV row array (keyed by header names).
     *
     * @param  array<string,string>  $row
     */
    public static function fromCsvRow(array $row): self
    {
        $dto = new self();

        $dto->masv      = trim($row['masv']      ?? '');
        $dto->hodem     = trim($row['hodem']     ?? '');
        $dto->ten       = trim($row['ten']       ?? '');
        $dto->email     = trim($row['email']     ?? '');
        $dto->ngaysinh  = trim($row['ngaysinh']  ?? '');
        $dto->gioitinh  = trim($row['gioitinh']  ?? '');
        $dto->dienthoai = trim($row['dienthoai'] ?? '');
        $dto->diachi    = trim($row['diachi']    ?? '');
        $dto->queque    = trim($row['queque']    ?? '');
        $dto->cmnd      = trim($row['cmnd']      ?? '');
        $dto->dan_toc   = trim($row['dan_toc']   ?? '');

        return $dto;
    }

    /**
     * Validate the DTO and populate $errors.
     */
    public function validate(): void
    {
        $this->errors = [];

        if (empty($this->masv)) {
            $this->errors[] = 'Mã SV là bắt buộc';
        } elseif (!preg_match('/^[A-Za-z0-9]+$/', $this->masv)) {
            $this->errors[] = 'Mã SV chỉ được chứa chữ và số';
        }

        if (empty($this->hodem)) {
            $this->errors[] = 'Họ đệm là bắt buộc';
        }

        if (empty($this->ten)) {
            $this->errors[] = 'Tên là bắt buộc';
        }

        if (!empty($this->email) && !filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $this->errors[] = 'Email không đúng định dạng';
        }

        if (!empty($this->ngaysinh)) {
            $d = \DateTime::createFromFormat('d/m/Y', $this->ngaysinh);
            if (!$d || $d->format('d/m/Y') !== $this->ngaysinh) {
                $this->errors[] = 'Ngày sinh phải có định dạng DD/MM/YYYY';
            }
        }

        if (!empty($this->gioitinh) && !in_array($this->gioitinh, ['Nam', 'Nu', 'Nữ'])) {
            $this->errors[] = 'Giới tính phải là "Nam" hoặc "Nu"';
        }

        if (!empty($this->dienthoai) && !preg_match('/^\d{9,11}$/', $this->dienthoai)) {
            $this->errors[] = 'Điện thoại phải từ 9-11 chữ số';
        }
    }

    public function isValid(): bool
    {
        return empty($this->errors);
    }

    /**
     * Convert ngaysinh from DD/MM/YYYY → Y-m-d for DB.
     */
    public function ngaysinhForDb(): ?string
    {
        if (empty($this->ngaysinh)) {
            return null;
        }
        $d = \DateTime::createFromFormat('d/m/Y', $this->ngaysinh);

        return $d ? $d->format('Y-m-d') : null;
    }

    /**
     * Normalize gioi tinh to "Nam"/"Nu".
     */
    public function gioitinhNormalized(): string
    {
        if (strtolower($this->gioitinh) === 'nữ' || strtolower($this->gioitinh) === 'nu') {
            return 'Nu';
        }

        return 'Nam';
    }
}
