<?php

namespace App\DTO\GV\Research;

use App\DTO\BaseDTO;

class ResearchBookDTO extends BaseDTO
{
    public function __construct(
        public ?int $id = null,
        public ?string $tensach = null,
        public ?int $sochubien = null,
        public ?string $namxuatban = null,
        public ?string $nhaxuatban = null,
        public ?int $namhoc = null,
        public ?int $id_hoatdong = null,
        public ?int $lachubien = 0,
        public ?array $list_id_cactacgia_sach = null,
        public ?array $evidence_files = null
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        return new self(
            id: $request->input('id_hoatdong_loai2') ? (int) $request->input('id_hoatdong_loai2') : null,
            tensach: $request->input('tensach'),
            sochubien: $request->input('sochubien') ? (int) $request->input('sochubien') : null,
            namxuatban: $request->input('namxuatban'),
            nhaxuatban: $request->input('nhaxuatban'),
            namhoc: $request->input('namhoc') ? (int) $request->input('namhoc') : null,
            id_hoatdong: $request->input('id_hoatdong') ? (int) $request->input('id_hoatdong') : null,
            lachubien: $request->input('lachubien') ? (int) $request->input('lachubien') : 0,
            list_id_cactacgia_sach: $request->input('list_id_cactacgia_sach'),
            evidence_files: $request->file('filepond_sach')
        );
    }
}
