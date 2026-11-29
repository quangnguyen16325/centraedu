<?php

namespace App\DTO\Admin\ClassManagement;

use Illuminate\Http\Request;

class AcademicContextDTO
{
    public function __construct(
        public readonly ?int $academicYearId = null,
        public readonly ?int $semester = null,
        public readonly bool $isHienHanh = false
    ) {}

    public static function fromRequest(Request $request, object|array|null $currentTerm = null, ...$args): self
    {
        $namhocId = $request->input('namhoc') ?? $request->query('namhoc');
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
            isHienHanh: !$request->has('namhoc') && !$request->has('hocky')
        );
    }

    public static function fromContext(array $context): self
    {
        return new self(
            academicYearId: $context['id'] ?? null,
            semester: $context['hocky'] ?? null,
            isHienHanh: (bool)($context['hienhanh'] ?? false)
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->academicYearId,
            'hocky' => $this->semester,
            'hienhanh' => $this->isHienHanh ? 1 : 0,
        ];
    }
}
