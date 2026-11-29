<?php

namespace App\DTO\Admin\ClassManagement;

use Illuminate\Http\Request;

class ProjectStudentEnrollmentDTO
{
    public function __construct(
        public readonly array $masvList,
        public readonly int $lanhoc,
        public readonly ?int $hocphanId
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        $listsv = $request->input('listsv', '');
        $masvArray = array_filter(array_map('trim', explode(PHP_EOL, $listsv)));

        return new self(
            masvList: $masvArray,
            lanhoc: (int)$request->input('lanhoc', 1),
            hocphanId: $request->has('hocphan_id') ? (int)$request->input('hocphan_id') : null
        );
    }
}
