<?php

namespace App\DTO\Admin\ClassManagement;

use Illuminate\Http\Request;

class ClassMemberQueryDTO
{
    public function __construct(
        public readonly ?string $dayOfWeek = null,
        public readonly ?int $weekNumber = null
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            $request->input('thu'),
            $request->has('tuan') ? (int)$request->input('tuan') : null
        );
    }
}
