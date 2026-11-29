<?php

namespace App\DTO\Admin\Audit;

use Illuminate\Http\Request;

class InspectionFilterDTO
{
    public function __construct(
        public ?string $today,
        public ?int $tuan
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            today: $request->query('today'),
            tuan: $request->query('tuan') ? (int)$request->query('tuan') : null
        );
    }
}
