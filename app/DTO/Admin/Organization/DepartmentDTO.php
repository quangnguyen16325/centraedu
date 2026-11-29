<?php

namespace App\DTO\Admin\Organization;

use App\DTO\BaseDTO;

class DepartmentDTO extends BaseDTO
{
    public function __construct(
        public string $tendonvi,
        public ?string $sdt = null,
        public ?string $email = null,
        public bool $is_tg = false
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        return new self(
            tendonvi: $request->input('tendonvi'),
            sdt: $request->input('sdt'),
            email: $request->input('email'),
            is_tg: !empty($request->input('thinhgiang'))
        );
    }
}
