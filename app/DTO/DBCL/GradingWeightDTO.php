<?php

namespace App\DTO\DBCL;

use Illuminate\Http\Request;

class GradingWeightDTO
{
    public function __construct(
        public readonly float $chuyen_can,
        public readonly float $bai_tap,
        public readonly float $giua_ky,
        public readonly float $cuoi_ky,
        public readonly float $do_an
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            chuyen_can: (float)$request->input('chuyen_can', 0),
            bai_tap: (float)$request->input('bai_tap', 0),
            giua_ky: (float)$request->input('giua_ky', 0),
            cuoi_ky: (float)$request->input('cuoi_ky', 0),
            do_an: (float)$request->input('do_an', 0)
        );
    }

    public function isValid(): bool
    {
        return ($this->chuyen_can + $this->bai_tap + $this->giua_ky + $this->cuoi_ky + $this->do_an) == 1.0;
    }
}
