<?php

namespace App\DTO\CTSV;

use App\DTO\BaseDTO;

class MeetingFilterDTO extends BaseDTO
{
    public function __construct(
        public ?string $thang = null,
        public ?string $namhoc = null,
        public ?string $hocky = null
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        $namhoc = $args[0] ?? null;
        $hocky = $args[1] ?? null;
        return new self(
            thang: $request->thang,
            namhoc: $namhoc,
            hocky: $hocky
        );
    }
}
