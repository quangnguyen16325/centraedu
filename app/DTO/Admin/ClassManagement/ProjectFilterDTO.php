<?php

namespace App\DTO\Admin\ClassManagement;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class ProjectFilterDTO extends BaseDTO
{
    public function __construct(
        public int $namhoc,
        public int $hocky,
        public ?int $hocphanId = null,
        public ?string $phongbanId = null,
        public bool $isRaw = false,
        public array $doanIds = []
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        $currentTerm = $args[0] ?? null;
        return new self(
            namhoc: (int) ($request->input('namhoc') ?? ($currentTerm ? $currentTerm['id'] : 0)),
            hocky: (int) ($request->input('hocky') ?? ($currentTerm ? $currentTerm['hocky'] : 0)),
            hocphanId: $request->input('id') ? (int) $request->input('id') : null,
            phongbanId: $request->input('khoa') ?: null,
            isRaw: (bool) $request->input('is_raw', false),
            doanIds: $request->input('doan_ids') ?: []
        );
    }
}
