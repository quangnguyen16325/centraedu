<?php

namespace App\DTO\DBCL;

use Illuminate\Http\Request;

class CmsQueryDTO
{
    public function __construct(
        public readonly int $idKhoa,
        public readonly int $pageStart = 0,
        public readonly int $pageShow = 10
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            idKhoa: (int)$request->input('id_khoa', 0),
            pageStart: (int)$request->input('pageStart', 0),
            pageShow: (int)$request->input('pageShow', 10)
        );
    }
}
