<?php

namespace App\DTO\GV;

use App\DTO\BaseDTO;

class TeachingMaterialDTO extends BaseDTO
{
    public $giaotrinh;
    public $hocphan;
    public $mota;
    public $files;

    public function __construct(string $giaotrinh = null, string $hocphan = null, string $mota = null, $files = null)
    {
        $this->giaotrinh = $giaotrinh;
        $this->hocphan = $hocphan;
        $this->mota = $mota;
        $this->files = $files;
    }

    public function validate(): array
    {
        $errors = [];
        if (empty($this->giaotrinh)) {
            $errors['giaotrinh'] = 'Tên giáo trình không được để trống';
        }
        if (empty($this->hocphan)) {
            $errors['hocphan'] = 'Mã học phần không được để trống';
        }
        return $errors;
    }
}
