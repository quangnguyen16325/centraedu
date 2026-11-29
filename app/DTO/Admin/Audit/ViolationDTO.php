<?php

namespace App\DTO\Admin\Audit;

use Illuminate\Http\Request;

class ViolationDTO
{
    public function __construct(
        public int $idlop,
        public int $loai,
        public string $mota,
        public ?string $minhchung,
        public string $ngayvipham,
        public string $tietvipham
    ) {}

    public static function fromRequest(Request $request, ?string $attachment = null, ...$args): self
    {
        return new self(
            idlop: (int)$request->input('idlop'),
            loai: (int)$request->input('loai'),
            mota: (string)$request->input('mota'),
            minhchung: $attachment,
            ngayvipham: (string)$request->input('ngayvipham'),
            tietvipham: (string)$request->input('tietvipham')
        );
    }
}
