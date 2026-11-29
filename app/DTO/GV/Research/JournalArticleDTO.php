<?php

namespace App\DTO\GV\Research;

use App\DTO\BaseDTO;

class JournalArticleDTO extends BaseDTO
{
    public function __construct(
        public ?int $id = null,
        public ?string $tenbaibao = null,
        public ?string $namxuatban = null,
        public ?string $tentapchi = null,
        public ?string $chiso_issn = null,
        public ?string $loai = null,
        public ?string $coquanxuatban = null,
        public ?string $thuoctrang = null,
        public ?int $namhoc = null,
        public ?int $id_hoatdong = null,
        public ?array $list_id_cactacgia = null,
        public ?array $evidence_files = null
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        return new self(
            id: $request->input('id_hoatdong_loai1') ? (int) $request->input('id_hoatdong_loai1') : null,
            tenbaibao: $request->input('tenbaibao'),
            namxuatban: $request->input('namxuatban'),
            tentapchi: $request->input('tentapchi'),
            chiso_issn: $request->input('chisoissn'),
            loai: $request->input('loai'),
            coquanxuatban: $request->input('coquanxuatban'),
            thuoctrang: $request->input('thuoctrang'),
            namhoc: $request->input('namhoc') ? (int) $request->input('namhoc') : null,
            id_hoatdong: $request->input('id_hoatdong') ? (int) $request->input('id_hoatdong') : null,
            list_id_cactacgia: $request->input('list_id_cactacgia'),
            evidence_files: $request->file('filepond')
        );
    }
}
