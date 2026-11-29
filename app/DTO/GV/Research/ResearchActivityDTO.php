<?php

namespace App\DTO\GV\Research;

use App\DTO\BaseDTO;

class ResearchActivityDTO extends BaseDTO
{
    public function __construct(
        public ?int $id = null,
        public ?string $tenhoatdongnghiencuu = null,
        public ?float $diemcongtrinh = null,
        public ?int $giokhoahoc = null,
        public ?int $loai_hoatdong = null,
        public ?int $namhoc = null
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        return new self(
            id: $request->input('id_hoatdong') ? (int) $request->input('id_hoatdong') : null,
            tenhoatdongnghiencuu: $request->input('tenhoatdong_them') ?? $request->input('tenhoatdong_sua'),
            diemcongtrinh: $request->input('diemcongtrinh_them') ? (float) $request->input('diemcongtrinh_them') : ($request->input('diemcongtrinh_sua') ? (float) $request->input('diemcongtrinh_sua') : null),
            giokhoahoc: $request->input('giokhoahoc_them') ? (int) $request->input('giokhoahoc_them') : ($request->input('giokhoahoc_sua') ? (int) $request->input('giokhoahoc_sua') : null),
            loai_hoatdong: $request->input('loai_them') ? (int) $request->input('loai_them') : ($request->input('loai_sua') ? (int) $request->input('loai_sua') : null),
            namhoc: $request->input('id_namhoc') ? (int) $request->input('id_namhoc') : null
        );
    }
}
