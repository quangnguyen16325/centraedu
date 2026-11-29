<?php

namespace App\DTO\KhaoThi;

use App\DTO\BaseDTO;

class TeachingPlanDTO extends BaseDTO
{
    public function __construct(
        public ?array $ke_hoach_giang_day = [],
        public ?array $ke_hoach_giang_day_thuchanh = [],
        public ?array $bai_danh_gia = [],
        public ?array $chuan_dau_ra = [],
        public ?array $bai_danh_gia_thuchanh = [],
        public ?array $chuan_dau_ra_thuchanh = []
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        return new self(...$request->all());
    }
}
