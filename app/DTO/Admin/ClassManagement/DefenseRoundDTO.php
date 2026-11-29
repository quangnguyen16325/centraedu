<?php

namespace App\DTO\Admin\ClassManagement;

use Illuminate\Http\Request;

class DefenseRoundDTO
{
    public function __construct(
        public readonly string $ten,
        public readonly int $id_hocphan,
        public readonly string $ngaybatdau,
        public readonly string $ngayketthuc,
        public readonly ?int $namhoc = null,
        public readonly ?int $hocky = null
    ) {}

    public static function fromRequest(Request $request, object|array $academicYear = [], ...$args): self
    {
        return new self(
            ten: $request->input('ten', ''),
            id_hocphan: (int)$request->input('id_hocphan', 0),
            ngaybatdau: $request->input('ngaybatdau', ''),
            ngayketthuc: $request->input('ngayketthuc', ''),
            namhoc: $academicYear['id'] ?? null,
            hocky: $academicYear['hocky'] ?? null
        );
    }
}
