<?php

namespace App\DTO\DoanThanhNien;

use Illuminate\Http\Request;

class YouthUnionCommitteeDTO
{
    public function __construct(
        public ?int $id,
        public ?int $idbithu
    ) {}

    public static function fromRequest(Request $request, $id = null, ...$args): self
    {
        return new self(
            id: $id ?: $request->route('id'),
            idbithu: $request->route('idbithu') ?: $request->input('idbithu')
        );
    }
}
