<?php

namespace App\DTO\GV;

use Illuminate\Http\Request;

class HomeroomFilterDTO
{
    public function __construct(
        public ?int $classId = null,
        public ?int $namhoc = null,
        public ?int $hocky = null,
        public ?int $thang = null
    ) {
    }

    public static function fromRequest(Request $request, ?int $classId = null, ...$args): self
    {
        return new self(
            $classId ?? $request->route('id') ?? $request->input('id'),
            $request->input('namhoc') ?? session()->get('namhoc'),
            $request->input('hocky') ?? session()->get('hocky'),
            $request->input('thang')
        );
    }
}
