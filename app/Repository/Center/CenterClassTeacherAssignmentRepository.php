<?php

namespace App\Repository\Center;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterLearningModeConstants;
use Closure;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CenterClassTeacherAssignmentRepository
{
    /**
     * Run teacher assignment work in a database transaction.
     *
     * @param Closure $callback
     *
     * @return mixed
     */
    public function transaction(Closure $callback): mixed
    {
        return DB::transaction($callback);
    }

    /**
     * Lock teacher rows in deterministic order.
     *
     * @param array $teacherIds
     *
     * @return Collection
     */
    public function lockTeachers(array $teacherIds): Collection
    {
        if (empty($teacherIds)) {
            return collect();
        }

        return DB::table('table_giangvien')
            ->whereIn('id', $teacherIds)
            ->orderBy('id')
            ->lockForUpdate()
            ->get(['id']);
    }

    /**
     * Get classes with schedules in a date range.
     *
     * @param array $teacherIds
     * @param string $startDate
     * @param string $endDate
     * @param int|null $excludeClassId
     *
     * @return Collection
     */
    public function getClassesWithSchedules(
        array $teacherIds,
        string $startDate,
        string $endDate,
        ?int $excludeClassId = null
    ): Collection {
        $query = DB::table('table_center_lophocphan AS class')
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query) use ($startDate, $endDate): void {
                $query->whereDate('class.ngay_bat_dau', '<=', $endDate)
                    ->whereDate('class.ngay_ket_thuc', '>=', $startDate);
            })
            ->select([
                'class.id',
                'class.ten_lop',
                'class.ngay_bat_dau',
                'class.ngay_ket_thuc',
                'class.id_gv',
                'class.id_gv2',
                'class.gv_chinh_json',
                'class.gv_phu_json',
                'class.loai_hinh_hoc',
                'class.lich_hoc',
                'class.cau_hinh_truc_tiep',
                'class.cau_hinh_truc_tuyen',
            ]);

        $this->applyClassLifecycleFilter($query);
        $this->applyTeacherFilter($query, $teacherIds);

        if (null !== $excludeClassId) {
            $query->where('class.id', '!=', $excludeClassId);
        }

        return $query->get();
    }

    /**
     * Get persisted sessions assigned to selected teachers.
     *
     * @param array $teacherIds
     * @param string $startDate
     * @param string $endDate
     * @param int|null $excludeClassId
     *
     * @return Collection
     */
    public function getSessionsWithSchedules(
        array $teacherIds,
        string $startDate,
        string $endDate,
        ?int $excludeClassId = null
    ): Collection {
        $onlineQuery = DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'session.center_lhp_id')
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('session.trang_thai')
                    ->orWhereNotIn('session.trang_thai', CenterClassSessionConstants::CLOSED_SESSION_STATUSES);
            })
            ->whereBetween('session.ngay_hoc', [$startDate, $endDate])
            ->select([
                'session.center_lhp_id AS class_id',
                'session.ngay_hoc AS date',
                'session.gio_bat_dau AS start',
                'session.gio_ket_thuc AS end',
                'class.ten_lop AS class_name',
                'class.id_gv',
                'class.id_gv2',
                'class.gv_chinh_json',
                'class.gv_phu_json',
                DB::raw("'" . CenterLearningModeConstants::ONLINE_MODE . "' AS learning_mode"),
            ]);

        $offlineQuery = DB::table('table_center_lich_day AS session')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'session.center_lhp_id')
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('session.trang_thai')
                    ->orWhereNotIn('session.trang_thai', CenterClassSessionConstants::CLOSED_SESSION_STATUSES);
            })
            ->whereBetween('session.ngay', [$startDate, $endDate])
            ->select([
                'session.center_lhp_id AS class_id',
                'session.ngay AS date',
                'session.gio_bat_dau AS start',
                'session.gio_ket_thuc AS end',
                'class.ten_lop AS class_name',
                'class.id_gv',
                'class.id_gv2',
                'class.gv_chinh_json',
                'class.gv_phu_json',
                DB::raw("'" . CenterLearningModeConstants::OFFLINE_MODE . "' AS learning_mode"),
            ]);

        $this->applyClassLifecycleFilter($onlineQuery);
        $this->applyClassLifecycleFilter($offlineQuery);
        $this->applyTeacherFilter($onlineQuery, $teacherIds);
        $this->applyTeacherFilter($offlineQuery, $teacherIds);

        if (null !== $excludeClassId) {
            $onlineQuery->where('class.id', '!=', $excludeClassId);
            $offlineQuery->where('class.id', '!=', $excludeClassId);
        }

        return $onlineQuery->get()->merge($offlineQuery->get());
    }

    /**
     * Get selected teachers by identifier.
     *
     * @param array $teacherIds
     *
     * @return Collection
     */
    public function getTeachers(array $teacherIds): Collection
    {
        if (empty($teacherIds)) {
            return collect();
        }

        return DB::table('table_giangvien')
            ->whereIn('id', $teacherIds)
            ->select(['id', 'chucdanh', 'hodem', 'ten', 'email'])
            ->get()
            ->keyBy('id');
    }

    /**
     * Apply teacher assignment filters to a class query.
     *
     * @param Builder $query
     * @param array $teacherIds
     *
     * @return void
     */
    private function applyTeacherFilter(Builder $query, array $teacherIds): void
    {
        $query->where(function (Builder $query) use ($teacherIds): void {
            $query->whereIn('class.id_gv', $teacherIds)
                ->orWhereIn('class.id_gv2', $teacherIds);

            foreach ($teacherIds as $teacherId) {
                $query->orWhereJsonContains('class.gv_chinh_json', (int)$teacherId)
                    ->orWhereJsonContains('class.gv_chinh_json', (string)$teacherId)
                    ->orWhereJsonContains('class.gv_phu_json', (int)$teacherId)
                    ->orWhereJsonContains('class.gv_phu_json', (string)$teacherId);
            }
        });
    }

    /**
     * Exclude classes that cannot retain future sessions.
     *
     * @param Builder $query
     *
     * @return void
     */
    private function applyClassLifecycleFilter(Builder $query): void
    {
        $query->where(function (Builder $query): void {
            $query->whereNull('class.trang_thai')
                ->orWhereNotIn(
                    'class.trang_thai',
                    CenterClassLifecycleConstants::STATUSES_WITHOUT_FUTURE_SESSIONS
                );
        });
    }
}
