<?php

namespace App\DTO\TCHC;

use Illuminate\Http\Request;

class CongvanDTO
{
    public function __construct(
        public readonly ?string $index = null,
        public readonly ?string $abstract = null,
        public readonly ?string $receive_date = null,
        public readonly ?string $release_date = null,
        public readonly ?int $id_type = null,
        public readonly ?int $id_from = null,
        public readonly ?int $id_don_vi = null,
        public readonly ?string $signed_by = null,
        public readonly ?int $type = 0,
        public readonly array $docs = []
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            index: $request->input('index'),
            abstract: $request->input('abstract'),
            receive_date: $request->input('receive_date'),
            release_date: $request->input('release_date'),
            id_type: $request->has('id_type') ? (int)$request->input('id_type') : null,
            id_from: $request->has('id_from') ? (int)$request->input('id_from') : null,
            id_don_vi: $request->has('id_don_vi') ? (int)$request->input('id_don_vi') : null,
            signed_by: $request->input('signed_by'),
            type: $request->has('type') ? (int)$request->input('type') : 0,
            docs: $request->file('docs', [])
        );
    }

    public function toArray(): array
    {
        return [
            'index' => $this->index,
            'abstract' => $this->abstract,
            'receive_date' => $this->receive_date,
            'release_date' => $this->release_date,
            'id_type' => $this->id_type,
            'id_from' => $this->id_from,
            'id_don_vi' => $this->id_don_vi,
            'signed_by' => $this->signed_by,
            'type' => $this->type,
        ];
    }
}
