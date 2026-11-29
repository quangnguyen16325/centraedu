<?php

namespace App\DTO\DBCL;

use Illuminate\Http\Request;

class MinhChungDTO
{
    public function __construct(
        public readonly ?int $MinhChungID,
        public readonly ?string $NoiBanHanh
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            MinhChungID: $request->has('MinhChungID') ? (int)$request->input('MinhChungID') : null,
            NoiBanHanh: $request->input('NoiBanHanh')
        );
    }
}
