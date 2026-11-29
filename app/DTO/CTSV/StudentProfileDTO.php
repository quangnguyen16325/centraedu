<?php

namespace App\DTO\CTSV;

use App\DTO\BaseDTO;

class StudentProfileDTO extends BaseDTO
{
    public function __construct(
        public array $sinhvien,
        public array $chitiet
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        $data = $request->data ?? [];
        return new self(
            sinhvien: $data['sinhvien'] ?? [],
            chitiet: $data['chitiet'] ?? []
        );
    }
}
