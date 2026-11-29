<?php

namespace App\Repository\Center;

use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterClassTypeConstants;
use App\Constants\CenterExamResultConstants;
use App\Constants\CenterLearningResultConstants;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

class CenterLearningResultRepository
{
    /**
     * Get non-deleted classes belonging to a program line.
     *
     * @param string $programLine
     * @param string $search
     *
     * @return Collection
     */
    public function getClassesByProgramLine(string $programLine, string $search = ''): Collection
    {
        $query = DB::table('table_center_lophocphan')
            ->whereNull('deleted_at')
            ->orderByDesc('ngay_bat_dau')
            ->orderByDesc('id');

        if ('' !== $search) {
            $query->where(function ($builder) use ($search): void {
                $builder->where('ten_lop', 'like', '%' . $search . '%')
                    ->orWhere('ma_lop', 'like', '%' . $search . '%');
            });
        }

        $classes = $query->get(['id', 'ten_lop', 'ma_lop', 'trang_thai', 'ngay_bat_dau', 'ngay_ket_thuc', 'program_id', 'programs_json', 'khoa_hoc_id']);
        $linesByClass = $this->resolveProgramLines($classes);

        return $classes
            ->filter(fn (stdClass $class): bool => in_array($programLine, $linesByClass[(int)$class->id] ?? [], true))
            ->values();
    }

    /**
     * Find a non-deleted class with its program lines.
     *
     * @param int $classId
     *
     * @return stdClass|null
     */
    public function findClassWithProgramLines(int $classId): ?stdClass
    {
        $class = DB::table('table_center_lophocphan')
            ->whereNull('deleted_at')
            ->where('id', $classId)
            ->first(['id', 'ten_lop', 'ma_lop', 'trang_thai', 'ngay_bat_dau', 'ngay_ket_thuc', 'program_id', 'programs_json', 'khoa_hoc_id']);

        if (!$class) {
            return null;
        }

        $class->program_lines = $this->resolveProgramLines(collect([$class]))[(int)$class->id] ?? [];

        return $class;
    }

    /**
     * Count active students and class exam attempts per class.
     *
     * @param array $classIds
     *
     * @return array
     */
    public function getClassStats(array $classIds): array
    {
        if (empty($classIds)) {
            return [];
        }

        $students = DB::table(CenterClassAssignmentConstants::ENROLLMENT_TABLE)
            ->whereIn('center_lhp_id', $classIds)
            ->where('trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->groupBy('center_lhp_id')
            ->selectRaw('center_lhp_id, COUNT(*) AS total')
            ->pluck('total', 'center_lhp_id');
        $classAttempts = DB::table(CenterExamResultConstants::ATTEMPT_TABLE . ' AS ea')
            ->join(CenterExamResultConstants::EXAM_TABLE . ' AS e', 'e.id', '=', 'ea.exam_id')
            ->whereIn('e.center_lhp_id', $classIds)
            ->whereNotNull('ea.masv')
            ->where(function ($builder): void {
                $builder->whereNull('e.exam_kind')
                    ->orWhereNotIn('e.exam_kind', CenterLearningResultConstants::EXCLUDED_EXAM_KINDS);
            })
            ->groupBy('e.center_lhp_id')
            ->selectRaw('e.center_lhp_id, COUNT(*) AS total')
            ->pluck('total', 'center_lhp_id');
        $sharedAttempts = DB::table(CenterExamResultConstants::ATTEMPT_TABLE . ' AS ea')
            ->join(CenterExamResultConstants::EXAM_TABLE . ' AS e', 'e.id', '=', 'ea.exam_id')
            ->join(CenterExamResultConstants::ENROLLMENT_TABLE . ' AS enrollment', function ($join): void {
                $join->whereRaw('enrollment.masv COLLATE utf8mb4_unicode_ci = ea.masv COLLATE utf8mb4_unicode_ci');
            })
            ->whereNull('e.center_lhp_id')
            ->whereIn('enrollment.center_lhp_id', $classIds)
            ->where('enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->where(function ($builder): void {
                $builder->whereNull('e.exam_kind')
                    ->orWhereNotIn('e.exam_kind', CenterLearningResultConstants::EXCLUDED_EXAM_KINDS);
            })
            ->groupBy('enrollment.center_lhp_id')
            ->selectRaw('enrollment.center_lhp_id, COUNT(*) AS total')
            ->pluck('total', 'center_lhp_id');

        $stats = [];

        foreach ($classIds as $classId) {
            $stats[$classId] = [
                'students' => (int)($students[$classId] ?? 0),
                'attempts' => (int)($classAttempts[$classId] ?? 0) + (int)($sharedAttempts[$classId] ?? 0),
            ];
        }

        return $stats;
    }

    /**
     * Resolve the course name of each class, falling back to its program names.
     *
     * @param Collection $classes
     *
     * @return array
     */
    public function getCourseNames(Collection $classes): array
    {
        if ($classes->isEmpty()) {
            return [];
        }

        $courseIds = $classes->pluck('khoa_hoc_id')->filter()->map(fn ($id): int => (int)$id)->unique()->values()->all();
        $courseNames = empty($courseIds)
            ? collect()
            : DB::table('table_center_khoa_hoc')->whereIn('id', $courseIds)->pluck('ten', 'id');
        $programIdsByClass = [];

        foreach ($classes as $class) {
            $programIdsByClass[(int)$class->id] = array_values(array_unique(array_merge(
                $this->extractProgramIds($class->program_id ?? null),
                $this->extractProgramIds($class->programs_json ?? null)
            )));
        }

        $allProgramIds = array_values(array_unique(array_merge(...array_values($programIdsByClass ?: [[]]))));
        $programNames = empty($allProgramIds)
            ? collect()
            : DB::table('table_center_program')->whereIn('id', $allProgramIds)->pluck('ten', 'id');
        $names = [];

        foreach ($classes as $class) {
            $classId = (int)$class->id;
            $courseName = trim((string)($courseNames[(int)($class->khoa_hoc_id ?? 0)] ?? ''));

            if ('' === $courseName) {
                $courseName = collect($programIdsByClass[$classId])
                    ->map(fn (int $programId): string => trim((string)($programNames[$programId] ?? '')))
                    ->filter()
                    ->implode(', ');
            }

            $names[$classId] = $courseName;
        }

        return $names;
    }

    /**
     * Resolve Kaiwa/JLPT program lines for each class.
     *
     * @param Collection $classes
     *
     * @return array
     */
    private function resolveProgramLines(Collection $classes): array
    {
        if ($classes->isEmpty()) {
            return [];
        }

        $courseIds = $classes->pluck('khoa_hoc_id')->filter()->map(fn ($id): int => (int)$id)->unique()->values()->all();
        $courses = empty($courseIds)
            ? collect()
            : DB::table('table_center_khoa_hoc')->whereIn('id', $courseIds)->get(['id', 'program_id'])->keyBy('id');
        $coursePrograms = empty($courseIds)
            ? collect()
            : DB::table('table_center_khoa_hoc_program')
                ->whereIn('khoa_hoc_id', $courseIds)
                ->get(['khoa_hoc_id', 'program_id'])
                ->groupBy('khoa_hoc_id');
        $programIdsByClass = [];

        foreach ($classes as $class) {
            $programIds = array_merge(
                $this->extractProgramIds($class->programs_json ?? null),
                $this->extractProgramIds($class->program_id ?? null)
            );
            $courseId = (int)($class->khoa_hoc_id ?? 0);

            if ($courseId > 0) {
                $programIds = array_merge(
                    $programIds,
                    $this->extractProgramIds($courses->get($courseId)->program_id ?? null),
                    ($coursePrograms->get($courseId) ?? collect())->pluck('program_id')->map(fn ($id): int => (int)$id)->all()
                );
            }

            $programIdsByClass[(int)$class->id] = array_values(array_unique($programIds));
        }

        $allProgramIds = array_values(array_unique(array_merge(...array_values($programIdsByClass ?: [[]]))));
        $programs = empty($allProgramIds)
            ? collect()
            : DB::table('table_center_program')
                ->whereIn('id', $allProgramIds)
                ->get(['id', 'ten', 'tags', 'program_line'])
                ->keyBy('id');
        $linesByClass = [];

        foreach ($classes as $class) {
            $classId = (int)$class->id;
            $lines = [];

            foreach ($programIdsByClass[$classId] ?? [] as $programId) {
                $program = $programs->get($programId);

                if ($program) {
                    $lines[] = CenterClassTypeConstants::resolveFromProgram($program);
                }
            }

            if (empty($lines)) {
                $lines[] = CenterClassTypeConstants::resolveFromProgram((object)['ten' => $class->ten_lop ?? '', 'tags' => '']);
            }

            $linesByClass[$classId] = array_values(array_unique($lines));
        }

        return $linesByClass;
    }

    /**
     * Extract program ids from a scalar or JSON value.
     *
     * @param mixed $value
     *
     * @return array
     */
    private function extractProgramIds(mixed $value): array
    {
        if (is_numeric($value)) {
            return [(int)$value];
        }

        $decoded = json_decode((string)$value, true);

        if (!is_array($decoded)) {
            return [];
        }

        $ids = [];

        foreach ($decoded as $item) {
            $id = is_array($item) ? ($item['id'] ?? null) : $item;

            if (is_numeric($id)) {
                $ids[] = (int)$id;
            }
        }

        return array_values(array_unique($ids));
    }
}
