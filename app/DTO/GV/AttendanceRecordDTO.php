<?php

namespace App\DTO\GV;

use App\DTO\BaseDTO;

class AttendanceRecordDTO extends BaseDTO
{
    public $masv;
    public $idlop;
    public $trangthai;
    public $currentDate;

    public function __construct(string $masv = null, $idlop = null, $trangthai = null, string $currentDate = null)
    {
        $this->masv = $masv;
        $this->idlop = $idlop;
        $this->trangthai = $trangthai;
        $this->currentDate = $currentDate;
    }

    public function validate(): array
    {
        $errors = [];
        if (empty($this->masv)) {
            $errors['masv'] = 'Mã sinh viên không được để trống';
        }
        if (empty($this->idlop)) {
            $errors['idlop'] = 'ID lớp không được để trống';
        }
        return $errors;
    }
}
