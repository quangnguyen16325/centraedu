<?php

namespace App\DTO\Admin\Academic;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class AcademicQueryDTO extends BaseDTO
{
    public function __construct(
        public ?int $namhoc = null,
        public ?int $hocky = null,
        public ?int $nganh = null,
        public ?int $page = null
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            namhoc: $request->input('namhoc') ? (int) $request->input('namhoc') : null,
            hocky: $request->input('hocky') ? (int) $request->input('hocky') : null,
            nganh: $request->input('nganh') ? (int) $request->input('nganh') : null,
            page: $request->input('page') ? (int) $request->input('page') : null
        );
    }
}
