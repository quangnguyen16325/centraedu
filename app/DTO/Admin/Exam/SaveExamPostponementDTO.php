<?php

namespace App\DTO\Admin\Exam;

use App\DTO\BaseDTO;

class SaveExamPostponementDTO extends BaseDTO
{
    public $masv;
    public $lop;
    public $thongtin;
    public $type;

    public function __construct(string $masv, int $lop, string $thongtin, int $type)
    {
        $this->masv = $masv;
        $this->lop = $lop;
        $this->thongtin = $thongtin;
        $this->type = $type;
    }

    /**
     * Validate DTO data
     */
    public function validate(): array
    {
        $errors = [];

        if (empty($this->masv)) {
            $errors['masv'] = 'Mã sinh viên không được để trống';
        }

        if ($this->lop <= 0) {
            $errors['lop'] = 'Lớp học phần không hợp lệ';
        }

        if (empty($this->thongtin)) {
            $errors['thongtin'] = 'Thông tin không được để trống';
        }

        if (!in_array($this->type, [1, 2])) {
            $errors['type'] = 'Loại không hợp lệ';
        }

        return $errors;
    }
}
