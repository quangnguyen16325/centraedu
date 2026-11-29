<?php

namespace App\DTO\Admin\Graduation;

use App\DTO\BaseDTO;

class GraduationQueryDTO extends BaseDTO
{
    public function __construct(
        public ?int $id = null,
        public ?string $masv = null,
        public ?int $lopsh = null,
        public ?int $namhoc = null,
        public ?int $hocky = null
    ) {}

    public static function fromRequest(\Illuminate\Http\Request $request, ...$args): self
    {
        $id = $args[0] ?? null;
        return new self(
            id: $id ?: $request->route('id'),
            masv: $request->input('masv'),
            lopsh: (int) $request->input('lopsh'),
            namhoc: $request->input('namhoc') ? (int) $request->input('namhoc') : null,
            hocky: $request->input('hocky') ? (int) $request->input('hocky') : null
        );
    }
}
