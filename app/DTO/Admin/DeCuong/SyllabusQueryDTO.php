<?php

namespace App\DTO\Admin\DeCuong;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class SyllabusQueryDTO extends BaseDTO
{
    public function __construct(
        public ?string $query = null,
        public ?int $departmentId = null,
        public ?int $academicYearId = null
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            query: $request->input('query') ?: $request->input('tukhoa'),
            departmentId: (int)$request->input('id_khoa'),
            academicYearId: (int)$request->input('namhoc')
        );
    }
}
