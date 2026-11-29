<?php

namespace App\DTO\PhuHuynh;

use Illuminate\Http\Request;

class ParentAuthDTO
{
    public function __construct(
        public ?string $masv,
        public ?string $cmnd
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            masv: $request->input('masv'),
            cmnd: $request->input('cmnd')
        );
    }
}
