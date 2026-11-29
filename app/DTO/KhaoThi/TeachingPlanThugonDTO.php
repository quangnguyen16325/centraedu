<?php

namespace App\DTO\KhaoThi;

use App\DTO\BaseDTO;

class TeachingPlanThugonDTO extends BaseDTO
{
    public function __construct(
        public ?array $ke_hoach_giang_day = [],
        public ?array $ke_hoach_giang_day_thuchanh = [],
        public ?int $id_hocphan = null,
        public ?int $id_khung = null
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        return new self(...$request->except('_token'));
    }
}
