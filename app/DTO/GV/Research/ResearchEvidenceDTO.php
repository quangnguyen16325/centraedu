<?php

namespace App\DTO\GV\Research;

use App\DTO\BaseDTO;

class ResearchEvidenceDTO extends BaseDTO
{
    public function __construct(
        public ?int $id = null,
        public ?string $minhchung = null,
        public ?int $namhoc = null,
        public ?int $id_hoatdong = null,
        public ?array $evidence_files = null
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        return new self(
            id: $request->input('id_hoatdong_loai3') ? (int) $request->input('id_hoatdong_loai3') : null,
            minhchung: $request->input('minhchung'),
            namhoc: $request->input('namhoc') ? (int) $request->input('namhoc') : null,
            id_hoatdong: $request->input('id_hoatdong') ? (int) $request->input('id_hoatdong') : null,
            evidence_files: $request->file('filepond_3')
        );
    }
}
