<?php

namespace App\Repository\Api;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterProgramConstants;
use App\Constants\CompanyPolicyConstants;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class InfoApiRepository
{
    public function __construct(
        private readonly MobileDiscoveryRepository $discoveryRepository
    ) {
    }

    /**
     * Read public programs backed by at least one discoverable course.
     *
     * @return Collection
     */
    public function getActivePrograms(): Collection
    {
        return DB::table('table_center_program')
            ->whereNull('deleted_at')
            ->where('trang_thai', CenterProgramConstants::STATUS_ACTIVE)
            ->whereExists(
                $this->discoveryRepository->coursesQuery()
                    ->where(function (Builder $relation): void {
                        $relation->whereColumn('kh.program_id', 'table_center_program.id')
                            ->orWhereExists(function (Builder $pivot): void {
                                $pivot->selectRaw('1')->from('table_center_khoa_hoc_program AS kp')
                                    ->whereColumn('kp.khoa_hoc_id', 'kh.id')
                                    ->whereColumn('kp.program_id', 'table_center_program.id');
                            });
                    })->selectRaw('1')
            )
            ->select('id', 'ma', 'ten AS name', 'mota AS description', 'thumbnail', 'video_intro_url',
                'gia_tu AS price_from', 'level', 'so_buoi_hoc AS total_sessions', 'tags')
            ->orderBy('ten')
            ->get();
    }

    /**
     * @param int $id
     *
     * @return object|null
     */
    public function getProgramById(int $id): ?object
    {
        return DB::table('table_center_program')
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->where('trang_thai', 'active')
            ->first();
    }

    /**
     * @param int $categoryId
     *
     * @return Collection
     */
    public function getSubjectsByCategoryId(int $categoryId): Collection
    {
        return DB::table('table_center_monhoc')
            ->where('category_id', $categoryId)
            ->where('is_active', 1)
            ->select('id', 'ma_monhoc AS code', 'ten_monhoc AS name', 'so_tin_chi AS credits', 'so_buoi AS sessions')
            ->get();
    }

    /**
     * @param int $programId
     *
     * @return Collection
     */
    public function getUpcomingClassesByProgramId(int $programId): Collection
    {
        return DB::table('table_center_lophocphan AS c')
            ->where('c.khoa_hoc_id', function ($q) use ($programId) {
                $q->select('id')->from('table_center_khoa_hoc')->where('program_id', $programId)->limit(1);
            })
            ->whereNull('c.deleted_at')
            ->where('c.trang_thai', 'active')
            ->where(function (Builder $query): void {
                $query->whereNull('c.participant_visibility')
                    ->orWhere(
                        'c.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->select('c.id', 'c.ten_lop AS name', 'c.ngay_bat_dau AS start_date', 'c.ngay_ket_thuc AS end_date')
            ->limit(10)
            ->get();
    }

    /**
     * Get active FAQ rows optionally filtered by program ID.
     *
     * @param int|null $programId
     *
     * @return Collection
     */
    public function getActiveFaqs(?int $programId = null): Collection
    {
        $query = DB::table('table_center_faq')
            ->where('is_active', 1)
            ->orderBy('thu_tu');

        if ($programId) {
            $query->where('program_id', $programId);
        }

        return $query
            ->select('id', 'cau_hoi AS question', 'tra_loi AS answer', 'program_id')
            ->get();
    }

    /**
     * Get high-level public statistics for the app info endpoint.
     *
     * @return array
     */
    public function getAppStats(): array
    {
        return [
            'programs' => DB::table('table_center_program')
                ->whereNull('deleted_at')
                ->where('trang_thai', 'active')
                ->count(),
            'courses' => DB::table('table_center_khoa_hoc')
                ->whereNull('deleted_at')
                ->count(),
            'students' => DB::table('table_sinhvien')
                ->where('is_center', 1)
                ->where('is_activated', 1)
                ->count(),
            'teachers' => DB::table('table_giangvien')
                ->where('is_center', 1)
                ->where('is_activated', 1)
                ->count(),
        ];
    }

    /**
     * Get active company policy rows optionally filtered by type.
     *
     * @param string|null $type
     *
     * @return Collection
     */
    public function getActiveCompanyPolicies(?string $type = null): Collection
    {
        $query = DB::table(CompanyPolicyConstants::TABLE)
            ->where('status', CompanyPolicyConstants::STATUS_ACTIVE)
            ->orderBy('id', 'asc');

        if ($type) {
            $query->where('type', $type);
        }

        return $query->get();
    }

    /**
     * Find one active company policy by numeric ID or type slug.
     *
     * @param string $typeOrId
     *
     * @return object|null
     */
    public function findActiveCompanyPolicy(string $typeOrId): ?object
    {
        $query = DB::table(CompanyPolicyConstants::TABLE)
            ->where('status', CompanyPolicyConstants::STATUS_ACTIVE);

        if (is_numeric($typeOrId)) {
            $query->where('id', (int)$typeOrId);
        } else {
            $query->where('type', $typeOrId);
        }

        return $query->first();
    }
}
