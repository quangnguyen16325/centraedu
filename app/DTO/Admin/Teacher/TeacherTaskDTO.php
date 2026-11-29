<?php

namespace App\DTO\Admin\Teacher;

use App\DTO\BaseDTO;

class TeacherTaskDTO extends BaseDTO
{
    public function __construct(
        public ?int $id_gv = null,
        public ?string $chucnangquanly = null,
        public ?string $chucnanggiangday = null,
        public ?string $chucnangnghiencuukhoahoc = null,
        public ?string $chucnangphucvucongdong = null
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        return new self(
            id_gv: $request->input('id_gv') ? (int) $request->input('id_gv') : null,
            chucnangquanly: $request->input('chucnangquanly'),
            chucnanggiangday: $request->input('chucnanggiangday'),
            chucnangnghiencuukhoahoc: $request->input('chucnangnghiencuukhoahoc'),
            chucnangphucvucongdong: $request->input('chucnangphucvucongdong')
        );
    }
}
