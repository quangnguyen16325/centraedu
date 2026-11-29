<?php

namespace App\DTO\CTSV;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class StudentFilterDTO extends BaseDTO
{
    public function __construct(
        public ?string $masv = null,
        public ?string $lop = null,
        public ?string $nganh = null
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            masv: $request->masv,
            lop: $request->lop,
            nganh: $request->nganh
        );
    }
}
