<?php

namespace App\Repository\Api;

use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterHomeworkConstants;
use App\Constants\CenterProgramConstants;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MobileDiscoveryRepository
{
    /**
     * Build the shared public course discovery scope.
     *
     * @return Builder
     */
    public function coursesQuery(): Builder
    {
        return DB::table('table_center_khoa_hoc AS kh')
            ->whereNull('kh.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('kh.trang_thai')->orWhere('kh.trang_thai', '')
                    ->orWhereIn('kh.trang_thai', CenterClassAssignmentConstants::ACTIVE_CLASS_STATUSES);
            })
            ->where(fn (Builder $query) => $query->whereNull('kh.ngay_ket_thuc')->orWhere('kh.ngay_ket_thuc', '>=', now()->toDateString()));
    }

    /**
     * Limit a course query to actual direct or pivot program assignments.
     *
     * @param Builder $query
     * @param int $programId
     *
     * @return void
     */
    public function filterCourseProgram(Builder $query, int $programId): void
    {
        $query->where(function (Builder $relation) use ($programId): void {
            $relation->where('kh.program_id', $programId)
                ->orWhereExists(function (Builder $pivot) use ($programId): void {
                    $pivot->selectRaw('1')->from('table_center_khoa_hoc_program AS kp')
                        ->whereColumn('kp.khoa_hoc_id', 'kh.id')->where('kp.program_id', $programId);
                });
        });
    }

    /**
     * Select active programs with an authorized class or discoverable course result.
     *
     * @param array $classProgramIds
     *
     * @return Collection
     */
    public function searchablePrograms(array $classProgramIds): Collection
    {
        $courses = $this->coursesQuery()->whereNotNull('kh.ten')
            ->where(function (Builder $relation): void {
                $relation->whereColumn('kh.program_id', 'program.id')
                    ->orWhereExists(function (Builder $pivot): void {
                        $pivot->selectRaw('1')->from('table_center_khoa_hoc_program AS kp')
                            ->whereColumn('kp.khoa_hoc_id', 'kh.id')
                            ->whereColumn('kp.program_id', 'program.id');
                    });
            })->selectRaw('1');

        return DB::table(CenterProgramConstants::TABLE . ' AS program')
            ->whereNull('program.deleted_at')
            ->where('program.trang_thai', CenterProgramConstants::STATUS_ACTIVE)
            ->where(function (Builder $query) use ($classProgramIds, $courses): void {
                $query->whereIn('program.id', $classProgramIds)->orWhereExists($courses);
            })
            ->orderBy('program.ten')->orderBy('program.id')
            ->get(['program.id', 'program.ten AS name']);
    }

    /**
     * Select class IDs that can yield a class or homework search result.
     *
     * @param array $classIds
     *
     * @return array
     */
    public function searchableClassIds(array $classIds): array
    {
        return empty($classIds) ? [] : DB::table('table_center_lophocphan AS class')
            ->whereIn('class.id', $classIds)
            ->where(function (Builder $query): void {
                $query->whereNotNull('class.ten_lop')
                    ->orWhereExists(function (Builder $homework): void {
                        $homework->selectRaw('1')->from('table_center_bai_tap AS homework')
                            ->whereColumn('homework.center_lhp_id', 'class.id')
                            ->whereNotNull('homework.ten')
                            ->where(fn (Builder $status) => $status->whereNull('homework.trang_thai')->orWhere('homework.trang_thai', '<>', CenterHomeworkConstants::STATUS_DRAFT));
                    });
            })->pluck('class.id')->all();
    }

    /**
     * Read minimal class context for authorized class IDs.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getClassContexts(array $classIds): Collection
    {
        return empty($classIds) ? collect() : DB::table('table_center_lophocphan AS class')
            ->leftJoin('table_center_khoa_hoc AS course', 'class.khoa_hoc_id', '=', 'course.id')
            ->whereIn('class.id', $classIds)
            ->get([
                'class.id', 'class.ten_lop', 'class.program_id', 'class.programs_json', 'class.khoa_hoc_id',
                'class.curriculum_override_json', 'class.so_luong_toi_da', 'class.trang_thai',
                'class.ngay_bat_dau', 'class.ngay_ket_thuc', 'course.trang_thai AS kh_trang_thai',
                'course.ngay_ket_thuc AS kh_ngay_ket_thuc',
            ]);
    }

    /**
     * Read referenced program labels without loading the complete catalog.
     *
     * @param array $ids
     *
     * @return Collection
     */
    public function programMetadata(array $ids): Collection
    {
        return empty($ids) ? collect() : DB::table('table_center_program')->whereIn('id', $ids)
            ->whereNull('deleted_at')->get(['id', 'ten'])->keyBy('id');
    }

    /**
     * Search discoverable courses without duplicating multi-program courses.
     *
     * @param string $term
     * @param int|null $programId
     *
     * @return Collection
     */
    public function searchCourses(string $term, ?int $programId): Collection
    {
        $query = $this->coursesQuery();

        if (null !== $programId) {
            $this->filterCourseProgram($query, $programId);
        }

        return $query->whereRaw("kh.ten LIKE ? ESCAPE '!'", [$this->pattern($term)])
            ->leftJoin('table_center_program AS p', 'kh.program_id', '=', 'p.id')
            ->orderByDesc('kh.id')->limit(20)
            ->get(['kh.id', 'kh.ten AS name', 'kh.thumbnail', 'kh.hoc_phi AS price', 'p.ten AS program_name']);
    }

    /**
     * Search only classes selected by the shared enrollment policy.
     *
     * @param array $classIds
     * @param string $term
     *
     * @return Collection
     */
    public function searchClasses(array $classIds, string $term): Collection
    {
        return empty($classIds) ? collect() : DB::table('table_center_lophocphan')
            ->whereIn('id', $classIds)
            ->whereRaw("ten_lop LIKE ? ESCAPE '!'", [$this->pattern($term)])
            ->orderByDesc('id')->limit(10)->get(['id', 'ten_lop AS name']);
    }

    /**
     * Search direct homework only within authorized class contexts.
     *
     * @param array $classIds
     * @param string $term
     *
     * @return Collection
     */
    public function searchHomework(array $classIds, string $term): Collection
    {
        return empty($classIds) ? collect() : DB::table('table_center_bai_tap')
            ->whereIn('center_lhp_id', $classIds)
            ->where(fn (Builder $query) => $query->whereNull('trang_thai')->orWhere('trang_thai', '<>', CenterHomeworkConstants::STATUS_DRAFT))
            ->whereRaw("ten LIKE ? ESCAPE '!'", [$this->pattern($term)])
            ->orderByDesc('id')->limit(5)->get(['id', 'ten AS name', 'han_nop AS deadline', 'center_lhp_id AS class_id']);
    }

    /**
     * Read public valid classes belonging to a course for count metadata.
     *
     * @param int $courseId
     *
     * @return Collection
     */
    public function courseClasses(int $courseId): Collection
    {
        return DB::table('table_center_lophocphan AS class')
            ->where('class.khoa_hoc_id', $courseId)->whereNull('class.deleted_at')
            ->whereIn('class.trang_thai', CenterClassAssignmentConstants::ACTIVE_CLASS_STATUSES)
            ->where(fn (Builder $query) => $query->whereNull('class.participant_visibility')->orWhere('class.participant_visibility', CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC))
            ->where(fn (Builder $query) => $query->whereNull('class.visibility')->orWhere('class.visibility', CenterClassLifecycleConstants::VISIBILITY_PUBLIC))
            ->orderBy('class.id')->get(['class.id', 'class.ten_lop AS name']);
    }

    /**
     * Derive bounded suggestions from real discoverable course names.
     *
     * @return Collection
     */
    public function popularSearches(): Collection
    {
        return $this->coursesQuery()->whereNotNull('kh.ten')->where('kh.ten', '<>', '')
            ->orderByDesc('kh.id')->limit(10)->get(['kh.id', 'kh.ten AS keyword']);
    }

    /**
     * Escape wildcard characters while keeping text search compatible.
     *
     * @param string $term
     *
     * @return string
     */
    private function pattern(string $term): string
    {
        return '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $term) . '%';
    }
}
