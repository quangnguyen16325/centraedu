<?php

namespace App\DTO\Admin\Exam;

use App\DTO\BaseDTO;

class CheckExamPostponementDTO extends BaseDTO
{
    public $maSV;
    public $namhoc;
    public $hocky;

    public function __construct(?string $maSV, ?int $namhoc = null, ?int $hocky = null)
    {
        $this->maSV = $maSV ?? '';
        $this->namhoc = $namhoc ?? 0;
        $this->hocky = $hocky ?? 0;
    }

    /**
     * Validate DTO data
     */
    public function validate(): array
    {
        $errors = [];

        if (empty($this->maSV)) {
            $errors['maSV'] = 'Mã sinh viên không được để trống';
        }

        if ($this->namhoc <= 0) {
            $errors['namhoc'] = 'Năm học không hợp lệ';
        }

        if ($this->hocky <= 0 || $this->hocky > 3) {
            $errors['hocky'] = 'Học kỳ không hợp lệ';
        }

        return $errors;
    }
}
