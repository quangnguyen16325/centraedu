<?php

namespace App\DTO\Admin\Curriculum;

use App\DTO\BaseDTO;

class CurriculumCopyDTO extends BaseDTO
{
    public function __construct(
        public int $sourceId,
        public int $targetId,
        public array $options,
        public int $nambatdau
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        return new self(
            sourceId: (int) $request->input('id_khung_sao_chep'),
            targetId: (int) $request->input('id_khung_hien_tai'),
            options: [
                'po' => $request->input('sao_chep_po') === 'true',
                'plo' => $request->input('sao_chep_plo') === 'true',
                'hocphan' => $request->input('sao_chep_hocphan') === 'true',
                'decuong' => $request->input('sao_chep_decuong') === 'true',
            ],
            nambatdau: (int) $request->input('nambatdau')
        );
    }
}
