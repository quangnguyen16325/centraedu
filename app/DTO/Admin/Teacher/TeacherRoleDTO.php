<?php

namespace App\DTO\Admin\Teacher;

use App\DTO\BaseDTO;

class TeacherRoleDTO extends BaseDTO
{
    public $id_gv;
    public $chucnangquanly;
    public $chucnanggiangday;
    public $chucnangnghiencuukhoahoc;
    public $chucnangphucvucongdong;
    public $slug;

    public function __construct(
        int $id_gv,
        $chucnangquanly = null,
        $chucnanggiangday = null,
        $chucnangnghiencuukhoahoc = null,
        $chucnangphucvucongdong = null,
        $slug = null
    ) {
        $this->id_gv = $id_gv;
        $this->chucnangquanly = $chucnangquanly;
        $this->chucnanggiangday = $chucnanggiangday;
        $this->chucnangnghiencuukhoahoc = $chucnangnghiencuukhoahoc;
        $this->chucnangphucvucongdong = $chucnangphucvucongdong;
        $this->slug = $slug;
    }

    /**
     * Validate DTO data
     */
    public function validate(): array
    {
        $errors = [];

        if ($this->id_gv <= 0) {
            $errors['id_gv'] = 'ID giảng viên không hợp lệ';
        }

        // At least one function must be assigned
        if (
            empty($this->chucnangquanly) &&
            empty($this->chucnanggiangday) &&
            empty($this->chucnangnghiencuukhoahoc) &&
            empty($this->chucnangphucvucongdong)
        ) {
            $errors['functions'] = 'Phải chọn ít nhất một chức năng';
        }

        return $errors;
    }
}
