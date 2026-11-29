<?php

namespace App\DTO\Admin\Student;

use Illuminate\Http\Request;

class StudentScoreQueryDTO
{
    public function __construct(
        public string $maSV,
        public ?int $namhoc,
        public ?int $hocky,
        public bool $fullHistory = false,
        public bool $academicYearOnly = false
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            maSV: (string)$request->input('maSV'),
            namhoc: $request->input('namhoc') ? (int)$request->input('namhoc') : null,
            hocky: $request->input('hocky') ? (int)$request->input('hocky') : null,
            fullHistory: 'true' === $request->input('ck'),
            academicYearOnly: 'true' === $request->input('cn')
        );
    }
}
