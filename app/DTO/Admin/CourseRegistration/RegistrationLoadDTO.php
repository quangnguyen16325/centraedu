<?php

namespace App\DTO\Admin\CourseRegistration;

use Illuminate\Http\Request;

class RegistrationLoadDTO
{
    public function __construct(
        public readonly ?int $academicYearId,
        public readonly ?int $semester,
        public readonly bool $cache = false
    ) {}

    public static function fromRequest(Request $request, object|array|null $currentTerm = null, ...$args): self
    {
        $namhocId = $request->input('id') ?? $request->query('id'); // Note: 'id' is often used for namhoc in this module
        $hocky = $request->input('hocky') ?? $request->query('hocky');

        if (!$namhocId && $currentTerm) {
            $namhocId = $currentTerm['id'] ?? null;
        }

        if (!$hocky && $currentTerm) {
            $hocky = $currentTerm['hocky'] ?? null;
        }

        return new self(
            academicYearId: $namhocId ? (int)$namhocId : null,
            semester: $hocky ? (int)$hocky : null,
            cache: (bool)($request->input('cache') ?? false)
        );
    }

    public static function fromSession(Request $request, object|array|null $currentTerm = null): self
    {
        $namhocId = $request->session()->get('namhoc');
        $hocky = $request->session()->get('hocky');

        if (!$namhocId && $currentTerm) {
            $namhocId = $currentTerm['id'] ?? null;
        }

        if (!$hocky && $currentTerm) {
            $hocky = $currentTerm['hocky'] ?? null;
        }

        return new self(
            academicYearId: $namhocId ? (int)$namhocId : null,
            semester: $hocky ? (int)$hocky : null
        );
    }
}
