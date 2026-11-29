<?php

namespace App\DTO\Admin\ClassManagement;

use Illuminate\Http\Request;

class LophocphanFilterDTO
{
    public function __construct(
        public readonly ?string $query = null,
        public readonly int $limit = 50,
        public readonly ?string $sortBy = null,
        public readonly ?string $dayOfWeek = null,
        public readonly ?string $room = null,
        public readonly ?string $period = null,
        public readonly ?int $weekNumber = null,
        public readonly ?AcademicContextDTO $academicContext = null
    ) {}

    public static function fromRequest(Request $request, object|array|null $currentTerm = null, ...$args): self
    {
        return new self(
            query: $request->input('tukhoa'),
            limit: (int)$request->input('limit', 50),
            sortBy: $request->input('sapxep'),
            dayOfWeek: $request->input('thu'),
            room: $request->input('phong'),
            period: $request->input('tiet'),
            weekNumber: $request->has('tuan') ? (int)$request->input('tuan') : null,
            academicContext: AcademicContextDTO::fromRequest($request, $currentTerm)
        );
    }
}
