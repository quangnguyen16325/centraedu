<?php

namespace App\DTO\DBCL;

use Illuminate\Http\Request;

class CategoryDTO
{
    public function __construct(
        public readonly ?int $id,
        public readonly ?int $parentId,
        public readonly string $name,
        public readonly ?string $slug,
        public readonly string $khoa = 'khmt'
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            id: $request->input('idParent') ? (int)$request->input('idParent') : ($request->input('idChild') ? (int)$request->input('idChild') : null),
            parentId: $request->input('idChild') ? (int)$request->input('idChild') : 0,
            name: $request->input('nameParent', $request->input('nameChild', '')),
            slug: $request->input('slug'),
            khoa: $request->input('khoa', 'khmt')
        );
    }
}
