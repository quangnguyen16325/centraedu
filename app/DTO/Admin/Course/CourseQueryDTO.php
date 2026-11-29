<?php

namespace App\DTO\Admin\Course;

use App\DTO\BaseDTO;

class CourseQueryDTO extends BaseDTO
{
    public function __construct(
        public ?string $khoa = null,
        public ?int $namhoc = null,
        public ?int $hocky = null
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        return new self(
            khoa: $request->input('khoa'),
            namhoc: $request->input('namhoc') ? (int) $request->input('namhoc') : null,
            hocky: $request->input('hocky') ? (int) $request->input('hocky') : null
        );
    }
}
