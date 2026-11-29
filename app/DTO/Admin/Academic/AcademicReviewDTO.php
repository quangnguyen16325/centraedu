<?php

namespace App\DTO\Admin\Academic;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class AcademicReviewDTO extends BaseDTO
{
    public function __construct(
        public int $lopshId,
        public int $namhocId,
        public int $hocky
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            lopshId: (int) ($request->input('lopsh') ?? $request->route('id')),
            namhocId: (int) $request->input('namhoc'),
            hocky: (int) $request->input('hocky')
        );
    }
}
