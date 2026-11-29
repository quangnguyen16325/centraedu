<?php

namespace App\DTO\Admin\Grade;

use App\DTO\BaseDTO;

class PrintGradeDTO extends BaseDTO
{
    public $maSV;
    public $namhoc;
    public $hocky;
    public $ck;
    public $cn;

    public function __construct(
        string $maSV,
        $namhoc = null,
        $hocky = null,
        $ck = false,
        $cn = false
    ) {
        $this->maSV = $maSV;
        $this->namhoc = $namhoc;
        $this->hocky = $hocky;
        $this->ck = $ck;
        $this->cn = $cn;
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

        // Validate student ID format (usually 10-12 digits)
        if (!empty($this->maSV) && !preg_match('/^[0-9]{8,12}$/', $this->maSV)) {
            $errors['maSV'] = 'Mã sinh viên không hợp lệ';
        }

        return $errors;
    }
}
