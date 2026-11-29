<?php

namespace App\DTO\Admin\Academic;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class ExamGradeQueryDTO extends BaseDTO
{
    public function __construct(
        public ?int $id = null,
        public ?string $masv = null,
        public ?int $namhocId = null,
        public ?int $hocky = null,
        public ?int $lop = null,
        public ?string $thongtin = null,
        public ?int $loai = null
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        $id = $args[0] ?? ($request->route('id') ? (int) $request->route('id') : null);

        return new self(
            id: $id ? (int) $id : null,
            masv: $request->input('masv') ?: $request->input('maSV'),
            namhocId: $request->input('namhoc') ? (int) $request->input('namhoc') : null,
            hocky: $request->input('hocky') ? (int) $request->input('hocky') : null,
            lop: $request->input('lop') ? (int) $request->input('lop') : null,
            thongtin: $request->input('thongtin'),
            loai: $request->input('type') !== null ? (int) $request->input('type') : null
        );
    }
}
