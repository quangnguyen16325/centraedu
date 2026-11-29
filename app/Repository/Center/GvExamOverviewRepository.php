<?php

namespace App\Repository\Center;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class GvExamOverviewRepository
{
    /**
     * Paginate classes visible to the teacher.
     *
     * @param bool $isAdmin
     * @param array $classIds
     * @param string $search
     *
     * @return LengthAwarePaginator
     */
    public function paginateClasses(bool $isAdmin, array $classIds, string $search): LengthAwarePaginator
    {
        $query = DB::table('table_center_lophocphan')
            ->select('id', 'ten_lop', 'ma_lop');

        if (!$isAdmin) {
            $query->whereIn('id', $classIds ?: [0]);
        }

        if ('' !== $search) {
            $query->where(function ($query) use ($search) {
                $query->where('ten_lop', 'like', '%' . $search . '%')
                    ->orWhere('ma_lop', 'like', '%' . $search . '%');
            });
        }

        return $query->orderBy('ten_lop')->orderBy('id')->paginate(10, ['*'], 'classes_page');
    }

    /**
     * Get a class by id.
     *
     * @param int $classId
     *
     * @return object|null
     */
    public function findClass(int $classId): ?object
    {
        return DB::table('table_center_lophocphan')
            ->select('id', 'ten_lop', 'ma_lop')
            ->where('id', $classId)
            ->first();
    }

    /**
     * Get exams linked directly or through a program to a class.
     *
     * @param int $classId
     * @param array $programExamIds
     * @param string $search
     *
     * @return Collection
     */
    public function getClassExams(int $classId, array $programExamIds, string $search = ''): Collection
    {
        $query = DB::table('table_center_exam')
            ->where(function ($query) use ($classId, $programExamIds) {
                $query->where('center_lhp_id', $classId);

                if ($programExamIds) {
                    $query->orWhereIn('id', $programExamIds);
                }
            });

        if ('' !== $search) {
            $query->where('title', 'like', '%' . $search . '%');
        }

        return $query->orderByDesc('created_at')->orderByDesc('id')->get();
    }

    /**
     * Count exams assigned to each class.
     *
     * @param array $classIds
     * @param array $programExamIdsByClass
     *
     * @return array
     */
    public function countExamsByClass(array $classIds, array $programExamIdsByClass): array
    {
        $directIds = DB::table('table_center_exam')
            ->whereIn('center_lhp_id', $classIds)
            ->get(['id', 'center_lhp_id'])
            ->groupBy('center_lhp_id');
        $linkedIds = collect($programExamIdsByClass)->flatten()->unique()->values()->all();
        $existingLinkedIds = $linkedIds
            ? DB::table('table_center_exam')->whereIn('id', $linkedIds)->pluck('id')->map(fn ($id) => (int)$id)->all()
            : [];
        $counts = [];

        foreach ($classIds as $classId) {
            $ids = ($directIds->get($classId) ?? collect())->pluck('id')->map(fn ($id) => (int)$id)->all();
            $counts[$classId] = count(array_unique(array_merge(
                $ids,
                array_intersect($programExamIdsByClass[$classId] ?? [], $existingLinkedIds)
            )));
        }

        return $counts;
    }

    /**
     * Get submitted attempts for an exam and optional class.
     *
     * @param string $tableAttempt
     * @param string $testIdCol
     * @param int $examId
     * @param array $relatedClassIds
     * @param string $studentSearch
     *
     * @return Collection
     */
    public function getSubmittedAttempts(
        string $tableAttempt,
        string $testIdCol,
        int $examId,
        array $relatedClassIds,
        string $studentSearch
    ): Collection {
        $query = DB::table($tableAttempt . ' AS a')
            ->join(
                'table_sinhvien AS sv',
                DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('a.masv COLLATE utf8mb4_unicode_ci')
            )
            ->where('a.' . $testIdCol, $examId)
            ->whereNotNull('a.submitted_at')
            ->select('a.*', 'sv.hodem', 'sv.ten')
            ->orderByDesc('a.submitted_at')
            ->orderByDesc('a.id');

        if ($relatedClassIds) {
            $query->whereExists(function ($query) use ($relatedClassIds) {
                $query->selectRaw('1')
                    ->from('table_center_sv_lophocphan AS sl')
                    ->whereRaw('sl.masv COLLATE utf8mb4_unicode_ci = a.masv COLLATE utf8mb4_unicode_ci')
                    ->where('sl.trang_thai', 0)
                    ->whereIn('sl.center_lhp_id', $relatedClassIds);
            });
        }

        if ('' !== $studentSearch) {
            $query->where(function ($query) use ($studentSearch) {
                $query->where('a.masv', 'like', '%' . $studentSearch . '%')
                    ->orWhere('sv.hodem', 'like', '%' . $studentSearch . '%')
                    ->orWhere('sv.ten', 'like', '%' . $studentSearch . '%')
                    ->orWhereRaw("CONCAT_WS(' ', sv.hodem, sv.ten) LIKE ?", ['%' . $studentSearch . '%']);
            });
        }

        return $query->get();
    }
}
