<?php

namespace App\DTO\ThiGiuaKy;

use Illuminate\Http\Request;

class MidTermSearchDTO
{
    public function __construct(
        public ?string $searchKey = null,
        public ?string $gender = null
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            searchKey: $request->input('BookName'),
            gender: $request->input('Sex')
        );
    }
}
