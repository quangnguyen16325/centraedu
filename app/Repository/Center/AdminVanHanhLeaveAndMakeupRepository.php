<?php

namespace App\Repository\Center;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterDonNghiConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminVanHanhLeaveAndMakeupRepository
{
    /**
     * Get paginated student leave requests with quota aggregates.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getDonNghiRequests(array $filters, int $perPage): LengthAwarePaginator
    {
        $approvedStatuses = CenterDonNghiConstants::APPROVED_STATUSES;

        $usedLeaveSubQuery = DB::table('table_center_don_nghi AS dn_used')
            ->select('dn_used.center_lhp_id', 'dn_used.masv', DB::raw('COUNT(*) AS leave_used'))
            ->whereIn('dn_used.trang_thai', $approvedStatuses)
            ->groupBy('dn_used.center_lhp_id', 'dn_used.masv');

        $studentQuery = DB::table('table_center_don_nghi AS dn')
            ->leftJoin(
                'table_sinhvien AS sv',
                DB::raw('dn.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('sv.masv COLLATE utf8mb4_unicode_ci')
            )
            ->leftJoin('table_center_lophocphan AS l', 'dn.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_center_config_baonghi AS cfg', 'l.center_config_baonghi_id', '=', 'cfg.id')
            ->leftJoin('table_center_lich_day AS ld', 'dn.lich_day_id', '=', 'ld.id')
            ->leftJoin('table_center_online_session AS os', 'dn.online_session_id', '=', 'os.id')
            ->leftJoinSub($usedLeaveSubQuery, 'leave_stats', function ($join) {
                $join->on('dn.center_lhp_id', '=', 'leave_stats.center_lhp_id')
                    ->on(
                        DB::raw('dn.masv COLLATE utf8mb4_unicode_ci'),
                        '=',
                        DB::raw('leave_stats.masv COLLATE utf8mb4_unicode_ci')
                    );
            })
            ->select(
                'dn.id',
                'dn.center_lhp_id',
                'dn.masv',
                'dn.ly_do',
                'dn.trang_thai',
                'dn.duyet_boi',
                'dn.ngay_duyet',
                'dn.ghi_chu_duyet',
                'dn.ngay_nghi',
                'dn.file_minh_chung',
                'dn.created_at',
                'sv.email AS email',
                DB::raw('COALESCE(ld.gio_bat_dau, os.gio_bat_dau) AS lich_gio_bat_dau'),
                DB::raw('COALESCE(ld.gio_ket_thuc, os.gio_ket_thuc) AS lich_gio_ket_thuc'),
                DB::raw("COALESCE(TRIM(CONCAT(COALESCE(sv.hodem,''),' ',COALESCE(sv.ten,''))), dn.masv) AS ho_ten_sv"),
                'l.ten_lop',
                'l.ma_lop',
                DB::raw('COALESCE(NULLIF(l.so_buoi_hv_nghi_toi_da, 0), NULLIF(cfg.hv_max_leave_days, 0), 4) AS leave_quota'),
                DB::raw('COALESCE(leave_stats.leave_used, 0) AS leave_used'),
                DB::raw('CASE WHEN COALESCE(NULLIF(l.so_buoi_hv_nghi_toi_da, 0), NULLIF(cfg.hv_max_leave_days, 0), 4) IS NULL THEN NULL ELSE (COALESCE(NULLIF(l.so_buoi_hv_nghi_toi_da, 0), NULLIF(cfg.hv_max_leave_days, 0), 4) - COALESCE(leave_stats.leave_used, 0)) END AS leave_remaining'),
                DB::raw("'student' AS role"),
                DB::raw('NULL AS session_id'),
                DB::raw('NULL AS so_tiet_nghi')
            );

        $teacherSessionId = Schema::hasColumn('table_center_gv_baonghi', 'session_id')
            ? 'bn.session_id'
            : DB::raw('NULL AS session_id');

        $teacherQuery = DB::table('table_center_gv_baonghi AS bn')
            ->join('table_giangvien AS gv', 'bn.gv_id', '=', 'gv.id')
            ->leftJoin('table_center_lophocphan AS l', 'bn.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_center_config_baonghi AS cfg', 'l.center_config_baonghi_id', '=', 'cfg.id')
            ->where('bn.huy', false)
            ->select(
                'bn.id',
                'bn.center_lhp_id',
                'gv.email AS masv',
                'bn.ly_do',
                'bn.trang_thai',
                'bn.duyet_boi',
                'bn.duyet_luc AS ngay_duyet',
                DB::raw('NULL AS ghi_chu_duyet'),
                'bn.ngay_nghi',
                DB::raw('NULL AS file_minh_chung'),
                'bn.created_at',
                'gv.email AS email',
                DB::raw('NULL AS lich_gio_bat_dau'),
                DB::raw('NULL AS lich_gio_ket_thuc'),
                DB::raw("CONCAT(gv.hodem,' ',gv.ten) AS ho_ten_sv"),
                'l.ten_lop',
                'l.ma_lop',
                DB::raw('COALESCE(NULLIF(l.so_buoi_gv_nghi_toi_da, 0), NULLIF(cfg.gv_max_leave_days_monthly, 0), 2) AS leave_quota'),
                DB::raw("
                    (
                        SELECT COUNT(*)
                        FROM table_center_gv_baonghi
                        WHERE gv_id = bn.gv_id
                          AND center_lhp_id = bn.center_lhp_id
                          AND huy = 0
                          AND trang_thai IN ('da_duyet', 'dong_y')
                    ) AS leave_used
                "),
                DB::raw("
                    COALESCE(NULLIF(l.so_buoi_gv_nghi_toi_da, 0), NULLIF(cfg.gv_max_leave_days_monthly, 0), 2) - (
                        SELECT COUNT(*)
                        FROM table_center_gv_baonghi
                        WHERE gv_id = bn.gv_id
                          AND center_lhp_id = bn.center_lhp_id
                          AND huy = 0
                          AND trang_thai IN ('da_duyet', 'dong_y')
                    ) AS leave_remaining
                "),
                DB::raw("'teacher' AS role"),
                $teacherSessionId,
                'bn.so_tiet_nghi'
            );

        $approvedStatuses = CenterDonNghiConstants::APPROVED_STATUSES;
        $trangThai = $filters['trang_thai'] ?? null;
        $search = trim((string)($filters['search'] ?? ''));

        if ($trangThai) {
            if (CenterDonNghiConstants::STATUS_APPROVED === $trangThai) {
                $studentQuery->whereIn('dn.trang_thai', $approvedStatuses);
            } else {
                $studentQuery->where('dn.trang_thai', $trangThai);
            }
        }

        if (!empty($filters['center_lhp_id'])) {
            $studentQuery->where('dn.center_lhp_id', $filters['center_lhp_id']);
        }

        if (!empty($filters['tu_ngay'])) {
            $studentQuery->where('dn.ngay_nghi', '>=', $filters['tu_ngay']);
        }

        if (!empty($filters['den_ngay'])) {
            $studentQuery->where('dn.ngay_nghi', '<=', $filters['den_ngay']);
        }

        if ('' !== $search) {
            $studentQuery->where(function ($builder) use ($search) {
                $builder->where('dn.masv', 'like', '%' . $search . '%')
                    ->orWhere(DB::raw("TRIM(CONCAT(COALESCE(sv.hodem,''),' ',COALESCE(sv.ten,'')))"), 'like', '%' . $search . '%');
            });
        }

        if ($trangThai) {
            if (CenterDonNghiConstants::STATUS_APPROVED === $trangThai) {
                $teacherQuery->whereIn('bn.trang_thai', ['dong_y', 'da_duyet']);
            } else {
                $teacherQuery->where('bn.trang_thai', $trangThai);
            }
        }

        if (!empty($filters['center_lhp_id'])) {
            $teacherQuery->where('bn.center_lhp_id', $filters['center_lhp_id']);
        }

        if (!empty($filters['tu_ngay'])) {
            $teacherQuery->where('bn.ngay_nghi', '>=', $filters['tu_ngay']);
        }

        if (!empty($filters['den_ngay'])) {
            $teacherQuery->where('bn.ngay_nghi', '<=', $filters['den_ngay']);
        }

        if ('' !== $search) {
            $teacherQuery->where(function ($builder) use ($search) {
                $builder->where('gv.email', 'like', '%' . $search . '%')
                    ->orWhere(DB::raw("CONCAT(gv.hodem,' ',gv.ten)"), 'like', '%' . $search . '%');
            });
        }

        $role = $filters['role'] ?? null;

        if ('student' === $role) {
            $query = DB::table(DB::raw("({$studentQuery->toSql()}) AS combined"))
                ->mergeBindings($studentQuery);
        } elseif ('teacher' === $role) {
            $query = DB::table(DB::raw("({$teacherQuery->toSql()}) AS combined"))
                ->mergeBindings($teacherQuery);
        } else {
            $unionQuery = $studentQuery->unionAll($teacherQuery);
            $query = DB::table(DB::raw("({$unionQuery->toSql()}) AS combined"))
                ->mergeBindings($unionQuery);
        }

        $pending = CenterDonNghiConstants::STATUS_PENDING;
        $rejected = CenterDonNghiConstants::STATUS_REJECTED;

        $focus = (string)($filters['focus'] ?? '');

        if (preg_match('/^(student|teacher):([1-9][0-9]*)$/D', $focus, $focusMatches)) {
            $query->orderByRaw('CASE WHEN role = ? AND id = ? THEN 0 ELSE 1 END', [$focusMatches[1], (int)$focusMatches[2]]);
        }

        if (in_array($trangThai, $approvedStatuses, true)) {
            $justApproved = (string)($filters['just_approved'] ?? '');

            if (preg_match('/^(student|teacher):([1-9][0-9]*)$/D', $justApproved, $matches)) {
                $query->orderByRaw('CASE WHEN role = ? AND id = ? THEN 0 ELSE 1 END', [$matches[1], (int)$matches[2]]);
            }

            $query->orderByDesc('ngay_duyet')->orderByDesc('created_at');
        } else {
            $query->orderByRaw("CASE WHEN trang_thai = '{$pending}' THEN 1 WHEN trang_thai IN ('dong_y','da_duyet','dong_y_duyet') THEN 2 WHEN trang_thai = '{$rejected}' THEN 3 ELSE 4 END ASC")
                ->orderByDesc('created_at');
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Get leave request counts grouped by status.
     *
     * @return array
     */
    public function getDonNghiStatusCounts(string|null $role = null): array
    {
        $studentCounts = [];

        if (null === $role || 'student' === $role) {
            $studentCounts = DB::table('table_center_don_nghi')
                ->select('trang_thai', DB::raw('COUNT(*) as total'))
                ->groupBy('trang_thai')
                ->pluck('total', 'trang_thai')
                ->all();
        }

        $teacherCounts = [];

        if (null === $role || 'teacher' === $role) {
            $teacherCounts = DB::table('table_center_gv_baonghi')
                ->where(function ($q) {
                    $q->where('huy', false)->orWhereNull('huy');
                })
                ->select('trang_thai', DB::raw('COUNT(*) as total'))
                ->groupBy('trang_thai')
                ->pluck('total', 'trang_thai')
                ->all();
        }

        $result = [];

        foreach ($studentCounts as $status => $count) {
            $result[$status] = ($result[$status] ?? 0) + $count;
        }

        foreach ($teacherCounts as $status => $count) {
            $result[$status] = ($result[$status] ?? 0) + $count;
        }

        return $result;
    }

    /**
     * Get the latest leave requests of students and teachers.
     *
     * @param int $limit
     *
     * @return Collection
     */
    public function getRecentDonNghi(int $limit): Collection
    {
        $students = DB::table('table_center_don_nghi AS dn')
            ->leftJoin(
                'table_sinhvien AS sv',
                DB::raw('dn.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('sv.masv COLLATE utf8mb4_unicode_ci')
            )
            ->leftJoin('table_center_lophocphan AS l', 'dn.center_lhp_id', '=', 'l.id')
            ->orderByDesc('dn.created_at')
            ->limit($limit)
            ->select(
                'dn.id',
                'dn.trang_thai',
                'dn.ngay_nghi',
                'dn.created_at',
                'sv.email',
                'l.ten_lop',
                DB::raw("COALESCE(NULLIF(TRIM(CONCAT(COALESCE(sv.hodem,''),' ',COALESCE(sv.ten,''))), ''), dn.masv) AS ho_ten")
            )
            ->get()
            ->map(function ($row) {
                $row->role = 'student';

                return $row;
            });

        $teachers = DB::table('table_center_gv_baonghi AS bn')
            ->join('table_giangvien AS gv', 'bn.gv_id', '=', 'gv.id')
            ->leftJoin('table_center_lophocphan AS l', 'bn.center_lhp_id', '=', 'l.id')
            ->where('bn.huy', false)
            ->orderByDesc('bn.created_at')
            ->limit($limit)
            ->select(
                'bn.id',
                'bn.trang_thai',
                'bn.ngay_nghi',
                'bn.created_at',
                'gv.email',
                'l.ten_lop',
                DB::raw("TRIM(CONCAT(gv.hodem,' ',gv.ten)) AS ho_ten")
            )
            ->get()
            ->map(function ($row) {
                $row->role = 'teacher';

                return $row;
            });

        return $students->concat($teachers)
            ->sortByDesc('created_at')
            ->take($limit)
            ->values();
    }

    /**
     * Get the latest make-up class sessions from offline and online schedules.
     *
     * @param int $limit
     *
     * @return Collection
     */
    public function getRecentDayBu(int $limit): Collection
    {
        return DB::query()
            ->fromSub($this->buildDayBuUnionQuery(), 'm')
            ->join('table_center_lophocphan AS l', 'm.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_giangvien AS gv', function ($join) {
                $join->on(
                    DB::raw('m.email_gv COLLATE utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('gv.email COLLATE utf8mb4_unicode_ci')
                );
            })
            ->orderByDesc('m.created_at')
            ->orderByDesc('m.id')
            ->limit($limit)
            ->select(
                'm.id',
                'm.source',
                'm.ngay',
                'm.gio_bat_dau',
                'm.gio_ket_thuc',
                'm.created_at',
                'm.email_gv AS email',
                'l.ten_lop',
                DB::raw("TRIM(CONCAT(COALESCE(gv.hodem, ''), ' ', COALESCE(gv.ten, ''))) AS ho_ten")
            )
            ->get();
    }

    /**
     * Find a make-up session by source for cancellation.
     *
     * @param string $source
     * @param int $id
     *
     * @return object|null
     */
    public function findDayBuForCancel(string $source, int $id): ?object
    {
        return DB::query()
            ->fromSub($this->buildDayBuUnionQuery(), 'm')
            ->join('table_center_lophocphan AS l', 'm.center_lhp_id', '=', 'l.id')
            ->where('m.source', $source)
            ->where('m.id', $id)
            ->select('m.*', 'l.ten_lop', 'l.ma_lop', 'l.id_gv', 'l.id_gv2')
            ->first();
    }

    /**
     * Insert a make-up session into the online schedule.
     *
     * @param array $data
     *
     * @return int
     */
    public function insertOnlineDayBu(array $data): int
    {
        return DB::table('table_center_online_session')->insertGetId($data);
    }

    /**
     * Cancel a make-up session by source.
     *
     * @param string $source
     * @param int $id
     *
     * @return int
     */
    public function cancelDayBu(string $source, int $id): int
    {
        if ('online' === $source) {
            return DB::table('table_center_online_session')
                ->where('id', $id)
                ->where('ghi_chu', 'like', '%[is_bu]%')
                ->whereNull('deleted_at')
                ->update(['deleted_at' => now(), 'updated_at' => now()]);
        }

        return $this->deleteDayBu($id);
    }

    /**
     * Get active classes for leave request filter.
     *
     * @return Collection
     */
    public function getDonNghiClasses(): Collection
    {
        return DB::table('table_center_lophocphan')
            ->whereNull('deleted_at')
            ->select('id', 'ten_lop', 'ma_lop')
            ->orderBy('ten_lop')
            ->get();
    }

    /**
     * Get active student list for leave request creation dropdown.
     *
     * @return Collection
     */
    public function getDonNghiStudents(): Collection
    {
        return DB::table('table_sinhvien')
            ->whereNull('deleted_at')
            ->whereNotNull('masv')
            ->where('masv', '!=', '')
            ->select('masv', DB::raw("TRIM(CONCAT(COALESCE(hodem,''),' ',COALESCE(ten,''))) AS ho_ten"), 'email')
            ->orderBy('ten')
            ->get();
    }

    /**
     * Get active teacher list for leave request creation dropdown.
     *
     * @return Collection
     */
    public function getDonNghiTeachers(): Collection
    {
        return DB::table('table_giangvien')
            ->whereNull('deleted_at')
            ->select('id', 'ma_gv', DB::raw("TRIM(CONCAT(COALESCE(hodem,''),' ',COALESCE(ten,''))) AS ho_ten"), 'email')
            ->orderBy('ten')
            ->get();
    }

    /**
     * Get mapping of student identifiers to class IDs.
     *
     * @return array
     */
    public function getStudentClassMap(): array
    {
        $rows = DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_center_lophocphan AS l', 'sl.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_sinhvien AS sv', 'sl.masv', '=', 'sv.masv')
            ->whereNull('sv.deleted_at')
            ->whereNull('l.deleted_at')
            ->where(function ($q) {
                $q->whereNull('l.trang_thai')
                    ->orWhere('l.trang_thai', '!=', 'locked');
            })
            ->select('sl.masv', 'sv.email', 'sl.center_lhp_id')
            ->get();

        $map = [];

        foreach ($rows as $row) {
            $classId = (int)$row->center_lhp_id;

            if (!empty($row->masv)) {
                $map[(string)$row->masv][] = $classId;
            }

            if (!empty($row->email)) {
                $map[mb_strtolower((string)$row->email)][] = $classId;
            }
        }

        foreach ($map as $key => $classIds) {
            $map[$key] = array_values(array_unique($classIds));
        }

        return $map;
    }

    /**
     * Get mapping of teacher identifiers to class IDs.
     *
     * @return array
     */
    public function getTeacherClassMap(): array
    {
        $rows = DB::table('table_center_lophocphan AS l')
            ->whereNull('l.deleted_at')
            ->where(function ($q) {
                $q->whereNull('l.trang_thai')
                    ->orWhere('l.trang_thai', '!=', 'locked');
            })
            ->select([
                'l.id AS center_lhp_id',
                'l.id_gv',
                'l.id_gv2',
                'l.gv_chinh_json',
                'l.gv_phu_json',
            ])
            ->get();

        $teacherIdsByClass = [];

        foreach ($rows as $row) {
            $teacherIds = array_filter([(int)$row->id_gv, (int)$row->id_gv2]);

            foreach ([$row->gv_chinh_json, $row->gv_phu_json] as $encodedIds) {
                $decodedIds = json_decode((string)$encodedIds, true);

                if (is_array($decodedIds)) {
                    $teacherIds = array_merge($teacherIds, array_map('intval', $decodedIds));
                }
            }

            $teacherIdsByClass[(int)$row->center_lhp_id] = array_values(array_unique(array_filter($teacherIds)));
        }

        $teacherIds = array_values(array_unique(array_merge(...array_values($teacherIdsByClass))));
        $teachers = empty($teacherIds)
            ? collect()
            : DB::table('table_giangvien')
                ->whereIn('id', $teacherIds)
                ->whereNull('deleted_at')
                ->select(['id', 'ma_gv', 'email'])
                ->get()
                ->keyBy('id');

        $map = [];

        foreach ($teacherIdsByClass as $classId => $classTeacherIds) {
            foreach ($classTeacherIds as $teacherId) {
                $teacher = $teachers->get($teacherId);

                if (!$teacher) {
                    continue;
                }

                $map['id_' . $teacherId][] = $classId;

                if (!empty($teacher->ma_gv)) {
                    $map[(string)$teacher->ma_gv][] = $classId;
                }

                if (!empty($teacher->email)) {
                    $map[mb_strtolower((string)$teacher->email)][] = $classId;
                }
            }
        }

        foreach ($map as $key => $classIds) {
            $map[$key] = array_values(array_unique($classIds));
        }

        return $map;
    }

    /**
     * Get active classes for a student by student code (masv) and optional date.
     *
     * @param string $masv
     * @param string|null $date
     *
     * @return Collection
     */
    public function getDonNghiStudentClasses(string $masv, ?string $date = null): Collection
    {
        $query = DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_center_lophocphan AS l', 'sl.center_lhp_id', '=', 'l.id')
            ->where('sl.masv', $masv)
            ->whereNull('l.deleted_at');

        if (!empty($date)) {
            $query->where(function ($sub) use ($date) {
                $sub->whereIn('l.id', function ($q) use ($date) {
                    $q->select('center_lhp_id')
                        ->from('table_center_lich_day')
                        ->where('ngay', $date);
                })->orWhereIn('l.id', function ($q) use ($date) {
                    $q->select('center_lhp_id')
                        ->from('table_center_online_session')
                        ->where('ngay_hoc', $date)
                        ->whereNull('deleted_at');
                });
            });
        }

        return $query->select('l.id', 'l.ten_lop', 'l.ma_lop')
            ->orderBy('l.ten_lop')
            ->get();
    }

    /**
     * Get active classes for a teacher by teacher ID (id_gv) and optional date.
     *
     * @param int $teacherId
     * @param string|null $date
     *
     * @return Collection
     */
    public function getDonNghiTeacherClasses(int $teacherId, ?string $date = null): Collection
    {
        $query = DB::table('table_center_lophocphan')
            ->where(function ($q) use ($teacherId) {
                $q->where('id_gv', $teacherId)
                    ->orWhere('id_gv2', $teacherId);
            })
            ->whereNull('deleted_at');

        if (!empty($date)) {
            $query->where(function ($sub) use ($date) {
                $sub->whereIn('id', function ($q) use ($date) {
                    $q->select('center_lhp_id')
                        ->from('table_center_lich_day')
                        ->where('ngay', $date);
                })->orWhereIn('id', function ($q) use ($date) {
                    $q->select('center_lhp_id')
                        ->from('table_center_online_session')
                        ->where('ngay_hoc', $date)
                        ->whereNull('deleted_at');
                });
            });
        }

        return $query->select('id', 'ten_lop', 'ma_lop')
            ->orderBy('ten_lop')
            ->get();
    }

    /**
     * Create a new student leave request.
     *
     * @param array $data
     *
     * @return int
     */
    public function createStudentLeave(array $data): int
    {
        return DB::table('table_center_don_nghi')->insertGetId($data);
    }

    /**
     * Create a new teacher leave request.
     *
     * @param array $data
     *
     * @return int
     */
    public function createTeacherLeave(array $data): int
    {
        return DB::table('table_center_gv_baonghi')->insertGetId($data);
    }

    /**
     * Update leave request review status.
     *
     * @param int $id
     * @param array $payload
     *
     * @return int
     */
    public function updateDonNghiStatus(int $id, array $payload): int
    {
        return DB::table('table_center_don_nghi')
            ->where('id', $id)
            ->where('trang_thai', CenterDonNghiConstants::STATUS_PENDING)
            ->update($payload);
    }

    /**
     * Get class and teacher details for a leave approval notification.
     *
     * @param int $classId
     * @param string|null $masv
     *
     * @return object|null
     */
    public function getLeaveApprovalNotificationContext(int $classId, ?string $masv = null): ?object
    {
        $query = DB::table('table_center_lophocphan AS l')
            ->leftJoin('table_giangvien AS gv', 'l.id_gv', '=', 'gv.id')
            ->where('l.id', $classId);

        if ($masv) {
            $query->leftJoin('table_sinhvien AS sv', function ($join) use ($masv): void {
                $join->where('sv.masv', '=', $masv)
                    ->whereNull('sv.deleted_at');
            });

            return $query->select(
                'l.ten_lop',
                'l.ma_lop',
                'gv.email AS teacher_email',
                'sv.hodem AS sv_hodem',
                'sv.ten AS sv_ten'
            )->first();
        }

        return $query->select('l.ten_lop', 'l.ma_lop', 'gv.email AS teacher_email')
            ->first();
    }

    /**
     * Get paginated make-up class sessions list from offline and online schedules.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getDayBuList(array $filters, int $perPage = 10): LengthAwarePaginator
    {
        $query = DB::query()
            ->fromSub($this->buildDayBuUnionQuery(), 'm')
            ->join('table_center_lophocphan AS l', 'm.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_giangvien AS gv', function ($join) {
                $join->on(
                    DB::raw('m.email_gv COLLATE utf8mb4_unicode_ci'),
                    '=',
                    DB::raw('gv.email COLLATE utf8mb4_unicode_ci')
                );
            })
            ->leftJoin('table_center_gv_baonghi AS bn', 'm.gv_baonghi_id', '=', 'bn.id');

        if (!empty($filters['center_lhp_id'])) {
            $query->where('m.center_lhp_id', (int)$filters['center_lhp_id']);
        }

        if (!empty($filters['gv_id'])) {
            $teacherEmail = DB::table('table_giangvien')->where('id', (int)$filters['gv_id'])->value('email');

            if ($teacherEmail) {
                $query->where('m.email_gv', $teacherEmail);
            }
        }

        if (!empty($filters['tu_ngay'])) {
            $query->whereDate('m.ngay', '>=', $filters['tu_ngay']);
        }

        if (!empty($filters['den_ngay'])) {
            $query->whereDate('m.ngay', '<=', $filters['den_ngay']);
        }

        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('l.ten_lop', 'LIKE', "%{$search}%")
                    ->orWhere('l.ma_lop', 'LIKE', "%{$search}%")
                    ->orWhere(DB::raw("CONCAT(COALESCE(gv.hodem, ''), ' ', COALESCE(gv.ten, ''))"), 'LIKE', "%{$search}%")
                    ->orWhere('m.noi_dung', 'LIKE', "%{$search}%");
            });
        }

        if (!empty($filters['focus']) && preg_match('/^(offline|online):([1-9][0-9]*)$/D', (string)$filters['focus'], $focus)) {
            $query->orderByRaw('CASE WHEN m.source = ? AND m.id = ? THEN 0 ELSE 1 END', [$focus[1], (int)$focus[2]]);
        }

        return $query->select(
            'm.*',
            'l.ten_lop',
            'l.ma_lop',
            DB::raw("CONCAT(COALESCE(gv.hodem, ''), ' ', COALESCE(gv.ten, '')) AS ten_gv"),
            'gv.ma_gv',
            'bn.ngay_nghi AS original_leave_date',
            'bn.ly_do AS original_leave_reason'
        )
        ->orderByDesc('m.ngay')
        ->orderByDesc('m.id')
        ->paginate($perPage);
    }

    /**
     * Get statistics for make-up sessions.
     *
     * @return array
     */
    public function getDayBuStats(): array
    {
        $today = now()->toDateString();
        $base = fn () => DB::query()->fromSub($this->buildDayBuUnionQuery(), 'm');

        return [
            'total' => $base()->count(),
            'upcoming' => $base()->where('m.ngay', '>=', $today)->count(),
            'completed' => $base()->where('m.ngay', '<', $today)->count(),
        ];
    }

    /**
     * Get active classes list.
     *
     * @return Collection
     */
    public function getActiveClassesList(): Collection
    {
        return DB::table('table_center_lophocphan')
            ->select('id', 'ten_lop', 'ma_lop')
            ->orderBy('ten_lop')
            ->get();
    }

    /**
     * Get classes that can still receive a make-up session.
     *
     * @return Collection
     */
    public function getDayBuCreatableClasses(): Collection
    {
        return DB::table('table_center_lophocphan')
            ->whereNull('deleted_at')
            ->where(function ($query) {
                $query->whereNull('trang_thai')
                    ->orWhereNotIn('trang_thai', CenterClassLifecycleConstants::CLOSED_STATUSES);
            })
            ->select('id', 'ten_lop', 'ma_lop')
            ->orderBy('ten_lop')
            ->get();
    }

    /**
     * Get active teachers list.
     *
     * @return Collection
     */
    public function getActiveTeachersList(): Collection
    {
        return DB::table('table_giangvien')
            ->where('is_center', 1)
            ->select('id', DB::raw("CONCAT(COALESCE(hodem, ''), ' ', COALESCE(ten, '')) AS ho_ten"), 'email')
            ->orderBy('hodem')
            ->get();
    }

    /**
     * Get teachers assigned to a class, main teacher first.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getClassTeachers(int $classId): Collection
    {
        $class = DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->first(['id_gv', 'id_gv2', 'gv_chinh_json', 'gv_phu_json']);

        if (!$class) {
            return collect();
        }

        $ids = collect([$class->id_gv, $class->id_gv2]);

        foreach ([$class->gv_chinh_json, $class->gv_phu_json] as $json) {
            $decoded = json_decode((string)$json, true);

            if (is_array($decoded)) {
                $ids = $ids->merge($decoded);
            }
        }

        $ids = $ids->filter(fn ($id) => is_numeric($id) && (int)$id > 0)
            ->map(fn ($id) => (int)$id)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return collect();
        }

        return DB::table('table_giangvien')
            ->whereIn('id', $ids->all())
            ->select('id', 'email', DB::raw("TRIM(CONCAT(COALESCE(hodem, ''), ' ', COALESCE(ten, ''))) AS ho_ten"))
            ->orderByRaw('FIELD(id, ' . $ids->implode(',') . ')')
            ->get();
    }

    /**
     * Get approved leaves for teacher/class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getApprovedLeavesForClass(int $classId): Collection
    {
        return DB::table('table_center_gv_baonghi AS bn')
            ->join('table_giangvien AS gv', 'bn.gv_id', '=', 'gv.id')
            ->where('bn.center_lhp_id', $classId)
            ->where('bn.huy', false)
            ->whereIn('bn.trang_thai', ['da_duyet', 'dong_y', 'approved'])
            ->select(
                'bn.id',
                'bn.ngay_nghi',
                'bn.ly_do',
                DB::raw("CONCAT(COALESCE(gv.hodem, ''), ' ', COALESCE(gv.ten, '')) AS teacher_name"),
                'gv.id AS gv_id',
                'gv.email AS teacher_email'
            )
            ->orderByDesc('bn.ngay_nghi')
            ->get();
    }

    /**
     * Check if a teacher has a schedule conflict on a given date and time range.
     * Checks both offline (table_center_lich_day) and online (table_center_online_session) sessions.
     *
     * @param string $teacherEmail
     * @param string $date
     * @param string $startTime
     * @param string $endTime
     * @param int|null $ignoreId
     *
     * @return object|null
     */
    public function checkTeacherConflict(string $teacherEmail, string $date, string $startTime, string $endTime, ?int $ignoreId = null): ?object
    {
        $start = 5 === strlen($startTime) ? $startTime . ':00' : $startTime;
        $end = 5 === strlen($endTime) ? $endTime . ':00' : $endTime;

        $offlineQuery = DB::table('table_center_lich_day AS ld')
            ->join('table_center_lophocphan AS l', 'ld.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_giangvien AS gv1', 'l.id_gv', '=', 'gv1.id')
            ->leftJoin('table_giangvien AS gv2', 'l.id_gv2', '=', 'gv2.id')
            ->where(function ($q) use ($teacherEmail) {
                $q->where('ld.email_gv', $teacherEmail)
                  ->orWhere('gv1.email', $teacherEmail)
                  ->orWhere('gv2.email', $teacherEmail);
            })
            ->where('ld.ngay', $date)
            ->where(function ($q) use ($start, $end) {
                $q->where('ld.gio_bat_dau', '<', $end)
                   ->where('ld.gio_ket_thuc', '>', $start);
            })
            ->where(function ($q) {
                $q->whereNull('ld.trang_thai')
                  ->orWhere('ld.trang_thai', '!=', 'cancelled');
            });

        if ($ignoreId) {
            $offlineQuery->where('ld.id', '!=', $ignoreId);
        }

        $offlineConflict = $offlineQuery
            ->select('l.ten_lop', 'l.ma_lop', 'ld.gio_bat_dau', 'ld.gio_ket_thuc')
            ->first();

        if ($offlineConflict) {
            return $offlineConflict;
        }

        $teacherId = DB::table('table_giangvien')
            ->where('email', $teacherEmail)
            ->value('id');

        if (!$teacherId) {
            return null;
        }

        return DB::table('table_center_online_session AS os')
            ->join('table_center_lophocphan AS l', 'os.center_lhp_id', '=', 'l.id')
            ->where(function ($q) use ($teacherId) {
                $q->where('l.id_gv', $teacherId)
                  ->orWhere('l.id_gv2', $teacherId);
            })
            ->where('os.ngay_hoc', $date)
            ->where(function ($q) use ($start, $end) {
                $q->where('os.gio_bat_dau', '<', $end)
                   ->where('os.gio_ket_thuc', '>', $start);
            })
            ->where('os.trang_thai', '!=', 'huy')
            ->whereNull('os.deleted_at')
            ->select('l.ten_lop', 'l.ma_lop', 'os.gio_bat_dau', 'os.gio_ket_thuc')
            ->first();
    }

    /**
     * Check if a class has a schedule conflict on a given date and time range.
     * Checks both offline (table_center_lich_day) and online (table_center_online_session) sessions.
     *
     * @param int $classId
     * @param string $date
     * @param string $startTime
     * @param string $endTime
     * @param int|null $ignoreId
     *
     * @return object|null
     */
    public function checkClassConflict(int $classId, string $date, string $startTime, string $endTime, ?int $ignoreId = null): ?object
    {
        $start = 5 === strlen($startTime) ? $startTime . ':00' : $startTime;
        $end = 5 === strlen($endTime) ? $endTime . ':00' : $endTime;

        $offlineQuery = DB::table('table_center_lich_day AS ld')
            ->join('table_center_lophocphan AS l', 'ld.center_lhp_id', '=', 'l.id')
            ->where('ld.center_lhp_id', $classId)
            ->where('ld.ngay', $date)
            ->where(function ($q) use ($start, $end) {
                $q->where('ld.gio_bat_dau', '<', $end)
                   ->where('ld.gio_ket_thuc', '>', $start);
            })
            ->where(function ($q) {
                $q->whereNull('ld.trang_thai')
                  ->orWhere('ld.trang_thai', '!=', 'cancelled');
            });

        if ($ignoreId) {
            $offlineQuery->where('ld.id', '!=', $ignoreId);
        }

        $offlineConflict = $offlineQuery
            ->select('l.ten_lop', 'l.ma_lop', 'ld.gio_bat_dau', 'ld.gio_ket_thuc')
            ->first();

        if ($offlineConflict) {
            return $offlineConflict;
        }

        return DB::table('table_center_online_session AS os')
            ->join('table_center_lophocphan AS l', 'os.center_lhp_id', '=', 'l.id')
            ->where('os.center_lhp_id', $classId)
            ->where('os.ngay_hoc', $date)
            ->where(function ($q) use ($start, $end) {
                $q->where('os.gio_bat_dau', '<', $end)
                   ->where('os.gio_ket_thuc', '>', $start);
            })
            ->where('os.trang_thai', '!=', 'huy')
            ->whereNull('os.deleted_at')
            ->select('l.ten_lop', 'l.ma_lop', 'os.gio_bat_dau', 'os.gio_ket_thuc')
            ->first();
    }

    /**
     * Insert new make-up session record.
     *
     * @param array $data
     *
     * @return int
     */
    public function insertDayBu(array $data): int
    {
        return DB::table('table_center_lich_day')->insertGetId($data);
    }

    /**
     * Delete make-up session record by ID.
     *
     * @param int $id
     *
     * @return int
     */
    public function deleteDayBu(int $id): int
    {
        return DB::table('table_center_lich_day')
            ->where('id', $id)
            ->where('is_bu', true)
            ->delete();
    }

    /**
     * Build the union of offline and online make-up sessions.
     *
     * @return Builder
     */
    private function buildDayBuUnionQuery(): Builder
    {
        $offline = DB::table('table_center_lich_day AS ld')
            ->where('ld.is_bu', true)
            ->select(
                'ld.id',
                'ld.center_lhp_id',
                'ld.ngay',
                'ld.gio_bat_dau',
                'ld.gio_ket_thuc',
                'ld.phong_hoc',
                'ld.link_meeting',
                'ld.noi_dung',
                'ld.email_gv',
                'ld.gv_baonghi_id',
                'ld.created_at',
                DB::raw("'offline' AS source")
            );

        $online = DB::table('table_center_online_session AS os')
            ->whereNull('os.deleted_at')
            ->where('os.ghi_chu', 'like', '%[is_bu]%')
            ->select(
                'os.id',
                'os.center_lhp_id',
                'os.ngay_hoc AS ngay',
                'os.gio_bat_dau',
                'os.gio_ket_thuc',
                DB::raw("CASE os.meeting_platform WHEN 'zoom' THEN 'Zoom' WHEN 'bbb' THEN 'BigBlueButton' ELSE 'Online' END AS phong_hoc"),
                'os.meeting_url AS link_meeting',
                'os.noi_dung_giang AS noi_dung',
                DB::raw("CASE WHEN os.ghi_chu LIKE '%[gv:%' THEN SUBSTRING_INDEX(SUBSTRING_INDEX(os.ghi_chu, '[gv:', -1), ']', 1) ELSE NULL END AS email_gv"),
                DB::raw('NULL AS gv_baonghi_id'),
                'os.created_at',
                DB::raw("'online' AS source")
            );

        return $offline->unionAll($online);
    }
}
