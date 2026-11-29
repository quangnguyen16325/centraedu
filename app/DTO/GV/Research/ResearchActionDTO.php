<?php

namespace App\DTO\GV\Research;

use App\DTO\BaseDTO;

class ResearchActionDTO extends BaseDTO
{
    public function __construct(
        public ?int $id_namhoc = null,
        public ?int $id_tacgia = null,
        public ?int $id_nckh = null,
        public ?string $loai_hoatdong = null,
        public ?string $noi_dung_sua = null
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        return new self(
            id_namhoc: $request->input('id_namhoc') ? (int) $request->input('id_namhoc') : null,
            id_tacgia: $request->input('id_tacgia') ? (int) $request->input('id_tacgia') : null,
            id_nckh: $request->input('id_nckh') ? (int) $request->input('id_nckh') : null,
            loai_hoatdong: $request->input('loai_hoatdong'),
            noi_dung_sua: $request->input('noi_dung_sua')
        );
    }
}
