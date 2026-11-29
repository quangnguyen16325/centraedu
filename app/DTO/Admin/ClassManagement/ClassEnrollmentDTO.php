<?php

namespace App\DTO\Admin\ClassManagement;

use Illuminate\Http\Request;

class ClassEnrollmentDTO
{
    public function __construct(
        public readonly int $classId = 0,
        public readonly array $studentIds = [],
        public readonly int $attemptNumber = 1,
        public readonly bool $ignoreConflict = false,
        public readonly bool $checkDktc = true
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        $studentIds = $request->input('student_ids', []);
        if (is_string($studentIds)) {
            $studentIds = array_filter(explode("\n", str_replace("\r", "", $studentIds)));
        }

        return new self(
            classId: (int)$request->input('id_lop'),
            studentIds: $studentIds,
            attemptNumber: (int)$request->input('lanhoc', 1),
            ignoreConflict: $request->boolean('ignore_conflict'),
            checkDktc: $request->boolean('check_dktc', true)
        );
    }
}
