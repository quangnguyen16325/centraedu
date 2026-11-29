<?php

namespace App\DTO\TrungTam;

use Illuminate\Http\Request;

class ScheduleQueryDTO
{
    public function __construct(
        public readonly int $namhocId = 0,
        public readonly int $hocky = 0,
        public readonly ?string $date = null,
        public readonly ?string $day = null,
        public readonly array $excludeCourseIds = [],
        public readonly array $filters = []
    ) {}

    public static function fromRequest(Request $request, int $namhocId, int $hocky, ?string $date = null, ?string $day = null, array $excludeCourseIds = [], ...$args): self
    {
        return new self(
            namhocId: $namhocId,
            hocky: $hocky,
            date: $date ?? $request->input('today'),
            day: $day ?? $request->input('thu'),
            excludeCourseIds: $excludeCourseIds,
            filters: [
                'giangvien' => $request->input('giangvien'),
                'khoa' => $request->input('khoa'),
                'hocphan' => $request->input('hocphan'),
                'sapxep' => $request->input('sapxep')
            ]
        );
    }
}
