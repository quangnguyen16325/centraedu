<?php

namespace App\DTO\CSVC;

use Illuminate\Http\Request;

class RoomQueryDTO
{
    public function __construct(
        public readonly ?string $roomId = null
    ) {}

    public static function fromRequest(Request $request, ?string $id = null, ...$args): self
    {
        return new self(
            roomId: $id ?? $request->input('phong')
        );
    }
}
