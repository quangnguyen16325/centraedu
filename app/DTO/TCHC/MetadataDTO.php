<?php

namespace App\DTO\TCHC;

use Illuminate\Http\Request;

class MetadataDTO
{
    public function __construct(
        public readonly string $name = '',
        public readonly ?string $index = null
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            name: $request->input('name', ''),
            index: $request->input('index')
        );
    }
}
