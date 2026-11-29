<?php

namespace App\DTO\Admin\Course;

use App\DTO\BaseDTO;

class CourseUpdateDTO extends BaseDTO
{
    public function __construct(
        public array $mahocphan = [],
        public array $tenhocphan = [],
        public array $soTC = []
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        return new self(
            mahocphan: $request->input('mahocphan', []),
            tenhocphan: $request->input('tenhocphan', []),
            soTC: $request->input('soTC', [])
        );
    }
}
