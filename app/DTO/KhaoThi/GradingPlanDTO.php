<?php

namespace App\DTO\KhaoThi;

use App\DTO\BaseDTO;

class GradingPlanDTO extends BaseDTO
{
    public function __construct(
        public ?array $trong_so_thanh_phan = [],
        public ?array $bai_danh_gia = [],
        public ?array $chuan_dau_ra = [],
        public ?int $trong_so_thanh_phan_1 = 0,
        public ?int $trong_so_thanh_phan_2 = 0,
        public ?int $trong_so_thanh_phan_3 = 0,
        public ?int $trong_so_thanh_phan_4 = 0
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        return new self(...$request->all());
    }
}
