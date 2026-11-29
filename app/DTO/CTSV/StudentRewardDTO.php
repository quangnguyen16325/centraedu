<?php

namespace App\DTO\CTSV;

use App\DTO\BaseDTO;

class StudentRewardDTO extends BaseDTO
{
    public function __construct(
        public ?string $noidung = null,
        public ?string $capkhenthuong = null,
        public ?string $soquyetdinh = null,
        public ?int $namhoc = null,
        public ?int $hocky = null,
        public ?string $thoigian = null
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        return new self(
            noidung: $request->noidung,
            capkhenthuong: $request->capkhenthuong,
            soquyetdinh: $request->soquyetdinh,
            namhoc: $request->namhoc ? (int)$request->namhoc : null,
            hocky: $request->hocky ? (int)$request->hocky : null,
            thoigian: $request->thoigian
        );
    }
}
