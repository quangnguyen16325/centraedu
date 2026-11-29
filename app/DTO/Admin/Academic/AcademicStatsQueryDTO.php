<?php

namespace App\DTO\Admin\Academic;

use App\DTO\BaseDTO;

class AcademicStatsQueryDTO extends BaseDTO
{
    public function __construct(
        public ?string $khoasv = null,
        public ?int $namhocId = null,
        public ?int $hocky = null
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        return new self(
            khoasv: $request->input('khoasv'),
            namhocId: $request->input('namhoc') ? (int) $request->input('namhoc') : ($request->input('namhoc_id') ? (int) $request->input('namhoc_id') : null),
            hocky: $request->input('hocky') ? (int) $request->input('hocky') : null
        );
    }
}
