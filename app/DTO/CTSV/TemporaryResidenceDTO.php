<?php

namespace App\DTO\CTSV;

use App\DTO\BaseDTO;

class TemporaryResidenceDTO extends BaseDTO
{
    public function __construct(
        public ?string $namhoc_hocky = null,
        public ?string $sdtchuho = null,
        public ?string $xaphuong_id = null,
        public ?string $quanhuyen_id = null,
        public ?string $tinhthanh_id = null,
        public ?string $sonha = null,
        public ?string $thonto = null,
        public ?string $tenchuho = null,
        public ?string $thoigianbatdau = null,
        public ?bool $hienhanh = null
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        return new self(
            namhoc_hocky: $request->namhoc_hocky,
            sdtchuho: $request->sdtchuho,
            xaphuong_id: $request->xaphuong_id,
            quanhuyen_id: $request->quanhuyen_id,
            tinhthanh_id: $request->tinhthanh_id,
            sonha: $request->sonha,
            thonto: $request->thonto,
            tenchuho: $request->tenchuho,
            thoigianbatdau: $request->thoigianbatdau,
            hienhanh: $request->hienhanh ? true : false
        );
    }
}
