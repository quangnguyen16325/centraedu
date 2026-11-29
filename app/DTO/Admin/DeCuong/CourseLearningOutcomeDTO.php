<?php

namespace App\DTO\Admin\DeCuong;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class CourseLearningOutcomeDTO extends BaseDTO
{
    public function __construct(
        public ?int $subjectId = null,
        public ?int $curriculumId = null,
        public ?string $content = null,
        public ?int $id = null
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            subjectId: (int)$request->input('id_hocphan'),
            curriculumId: (int)($request->input('id_khung') ?: $request->input('khungchuongtrinh')),
            content: $request->input('content') ?: $request->input('noidung_clo'),
            id: (int)$request->input('id_clo')
        );
    }
}
