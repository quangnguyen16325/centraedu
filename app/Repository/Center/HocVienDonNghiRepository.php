<?php

namespace App\Repository\Center;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterClassTypeConstants;
use App\Constants\CenterDonNghiConstants;
use App\Constants\CenterTeacherLeaveConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

class HocVienDonNghiRepository
{
    /**
     * Get active classes for the student.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getStudentActiveClasses(string $masv): Collection
    {
        return DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_center_lophocphan AS l', 'sl.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_center_config_baonghi AS cfg', 'l.center_config_baonghi_id', '=', 'cfg.id')
            ->where('sl.masv', $masv)
            ->where('sl.trang_thai', 0)
            ->whereNull('l.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('l.participant_visibility')
                    ->orWhere(
                        'l.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->select(
                'l.id',
                'l.ten_lop',
                'l.ma_lop',
                DB::raw('COALESCE(NULLIF(l.so_buoi_hv_nghi_toi_da, 0), NULLIF(cfg.hv_max_leave_days, 0), 4) AS so_buoi_hv_nghi_toi_da')
            )
            ->orderBy('l.ten_lop')
            ->get();
    }

    /**
     * Get leave requests submitted by the student.
     *
     * @param string $masv
     *
     * @return LengthAwarePaginator
     */
    public function getStudentLeaves(string $masv, array $filters = []): LengthAwarePaginator
    {
        $usedLeaveSubQuery = DB::table('table_center_don_nghi AS dn_used')
            ->select('dn_used.center_lhp_id', 'dn_used.masv', DB::raw('COUNT(*) AS leave_used'))
            ->where('dn_used.trang_thai', '!=', CenterDonNghiConstants::STATUS_REJECTED)
            ->groupBy('dn_used.center_lhp_id', 'dn_used.masv');

        $query = DB::table('table_center_don_nghi AS dn')
            ->join('table_center_lophocphan AS l', 'dn.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_center_config_baonghi AS cfg', 'l.center_config_baonghi_id', '=', 'cfg.id')
            ->leftJoinSub($usedLeaveSubQuery, 'leave_stats', function ($join) {
                $join->on('dn.center_lhp_id', '=', 'leave_stats.center_lhp_id')
                    ->on(
                        DB::raw('dn.masv COLLATE utf8mb4_unicode_ci'),
                        '=',
                        DB::raw('leave_stats.masv COLLATE utf8mb4_unicode_ci')
                    );
            })
            ->where('dn.masv', $masv)
            ->whereNull('l.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('l.participant_visibility')
                    ->orWhere(
                        'l.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            });

        if (!empty($filters['center_lhp_id'])) {
            $query->where('dn.center_lhp_id', (int)$filters['center_lhp_id']);
        }

        if (!empty($filters['trang_thai'])) {
            $query->where('dn.trang_thai', $filters['trang_thai']);
        }

        if (!empty($filters['tu_ngay'])) {
            $query->whereDate('dn.ngay_nghi', '>=', $filters['tu_ngay']);
        }

        if (!empty($filters['den_ngay'])) {
            $query->whereDate('dn.ngay_nghi', '<=', $filters['den_ngay']);
        }

        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('dn.ly_do', 'LIKE', "%{$search}%")
                    ->orWhere('l.ten_lop', 'LIKE', "%{$search}%")
                    ->orWhere('l.ma_lop', 'LIKE', "%{$search}%");
            });
        }

        return $query->select(
            'dn.id',
            'dn.masv',
            'dn.center_lhp_id',
            'dn.lich_day_id',
            'dn.online_session_id',
            'dn.ngay_nghi',
            'dn.ly_do',
            'dn.file_minh_chung',
            'dn.trang_thai',
            'dn.ghi_chu_duyet',
            'dn.duyet_boi',
            'dn.ngay_duyet',
            'dn.created_at',
            'dn.updated_at',
            'l.ten_lop',
            'l.ma_lop',
            DB::raw('COALESCE(NULLIF(l.so_buoi_hv_nghi_toi_da, 0), NULLIF(cfg.hv_max_leave_days, 0), 4) AS leave_quota'),
            DB::raw('COALESCE(leave_stats.leave_used, 0) AS leave_used')
        )
        ->orderByDesc('dn.id')
        ->paginate(10);
    }

    /**
     * Get leave quota and used leave counts for a specific student class.
     *
     * @param int $classId
     * @param string $masv
     *
     * @return array
     */
    public function getClassLeaveQuotaInfo(int $classId, string $masv): array
    {
        $classInfo = DB::table('table_center_lophocphan AS l')
            ->leftJoin('table_center_config_baonghi AS cfg', 'l.center_config_baonghi_id', '=', 'cfg.id')
            ->where('l.id', $classId)
            ->whereNull('l.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('l.participant_visibility')
                    ->orWhere(
                        'l.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->selectRaw('COALESCE(NULLIF(l.so_buoi_hv_nghi_toi_da, 0), NULLIF(cfg.hv_max_leave_days, 0), 4) AS max_allowed')
            ->first();

        $maxAllowed = $classInfo ? (int)$classInfo->max_allowed : 0;

        $usedCount = DB::table('table_center_don_nghi')
            ->where('center_lhp_id', $classId)
            ->where('masv', $masv)
            ->where('trang_thai', '!=', CenterDonNghiConstants::STATUS_REJECTED)
            ->count();

        return [
            'max_allowed' => $maxAllowed,
            'used_count' => $usedCount,
            'has_quota' => $maxAllowed > 0,
        ];
    }

    /**
     * Get recipients and class details for a leave request notification.
     *
     * @param int $classId
     * @param string $masv
     * @param int|null $sessionId
     * @param string|null $sessionType
     *
     * @return object|null
     */
    public function getLeaveNotificationContext(
        int $classId,
        string $masv,
        ?int $sessionId = null,
        ?string $sessionType = null
    ): ?object
    {
        $query = DB::table('table_center_lophocphan AS l')
            ->leftJoin('table_giangvien AS gv', 'l.id_gv', '=', 'gv.id')
            ->where('l.id', $classId)
            ->select('l.ten_lop', 'l.ma_lop', 'gv.email AS teacher_email')
            ->selectSub(
                DB::table('table_sinhvien')->select('email')->where('masv', $masv)->limit(1),
                'student_email'
            )
            ->selectSub(
                DB::table('table_sinhvien')
                    ->selectRaw("TRIM(CONCAT(COALESCE(hodem, ''), ' ', COALESCE(ten, ''))) AS student_name")
                    ->where('masv', $masv)
                    ->limit(1),
                'student_name'
            );

        if ($sessionId && in_array($sessionType, [
            CenterClassSessionConstants::MODE_ONLINE,
            CenterClassSessionConstants::MODE_OFFLINE,
        ], true)) {
            $sessionTable = CenterClassSessionConstants::MODE_ONLINE === $sessionType
                ? 'table_center_online_session'
                : 'table_center_lich_day';

            $query->selectSub(
                DB::table($sessionTable)
                    ->select('gio_bat_dau')
                    ->where('id', $sessionId)
                    ->where('center_lhp_id', $classId)
                    ->limit(1),
                'session_start_time'
            )->selectSub(
                DB::table($sessionTable)
                    ->select('gio_ket_thuc')
                    ->where('id', $sessionId)
                    ->where('center_lhp_id', $classId)
                    ->limit(1),
                'session_end_time'
            );
        }

        return $query->first();
    }

    /**
     * Create a leave request after locking its student-class scope.
     *
     * @param array $data
     *
     * @return array
     */
    public function createLeaveRequest(array $data): array
    {
        return DB::transaction(function () use ($data): array {
            DB::table('table_center_sv_lophocphan')
                ->where('masv', $data['masv'])
                ->where('center_lhp_id', $data['center_lhp_id'])
                ->select('id')
                ->lockForUpdate()
                ->first();

            if (!empty($data['idempotency_key'])) {
                $idempotent = DB::table('table_center_don_nghi')
                    ->where('masv', $data['masv'])
                    ->where('idempotency_key', $data['idempotency_key'])
                    ->select('id')
                    ->first();

                if ($idempotent) {
                    return [
                        'created' => false,
                        'idempotent' => true,
                        'id' => (int)$idempotent->id,
                        'auto_approved' => false,
                    ];
                }
            }

            $duplicateQuery = DB::table('table_center_don_nghi')
                ->where('masv', $data['masv'])
                ->where('center_lhp_id', $data['center_lhp_id'])
                ->where('trang_thai', '!=', CenterDonNghiConstants::STATUS_REJECTED);

            if (!empty($data['online_session_id'])) {
                $duplicateQuery->where('online_session_id', $data['online_session_id']);
            } elseif (!empty($data['lich_day_id'])) {
                $duplicateQuery->where('lich_day_id', $data['lich_day_id']);
            } else {
                $duplicateQuery->whereDate('ngay_nghi', $data['ngay_nghi']);
            }

            $duplicate = $duplicateQuery->select('id')->first();

            if ($duplicate) {
                return [
                    'created' => false,
                    'idempotent' => false,
                    'id' => (int)$duplicate->id,
                    'auto_approved' => false,
                ];
            }

            $quotaInfo = $this->getClassLeaveQuotaInfo($data['center_lhp_id'], $data['masv']);
            $isAutoApproved = $quotaInfo['has_quota'] && $quotaInfo['used_count'] < $quotaInfo['max_allowed'];

            if ($isAutoApproved) {
                $data['trang_thai'] = CenterDonNghiConstants::STATUS_APPROVED;
                $data['duyet_boi'] = 'Hệ thống';
                $data['ngay_duyet'] = now();
                $data['ghi_chu_duyet'] = 'Tự động duyệt.';
            }

            return [
                'created' => true,
                'idempotent' => false,
                'id' => DB::table('table_center_don_nghi')->insertGetId($data),
                'auto_approved' => $isAutoApproved,
            ];
        });
    }

    /**
     * Get non-rejected student leaves of classes, optionally for one student.
     *
     * @param array $classIds
     * @param string|null $masv
     *
     * @return Collection
     */
    public function getActiveLeavesForClasses(array $classIds, ?string $masv = null): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        return DB::table('table_center_don_nghi AS leave_request')
            ->leftJoin('table_sinhvien AS student', 'student.masv', '=', 'leave_request.masv')
            ->whereIn('leave_request.center_lhp_id', $classIds)
            ->where('leave_request.trang_thai', '!=', CenterDonNghiConstants::STATUS_REJECTED)
            ->when(null !== $masv, fn (Builder $query) => $query->where('leave_request.masv', $masv))
            ->select(
                'leave_request.masv',
                'leave_request.center_lhp_id',
                'leave_request.online_session_id',
                'leave_request.lich_day_id',
                'leave_request.ngay_nghi',
                'leave_request.trang_thai',
                'student.hodem',
                'student.ten'
            )
            ->get();
    }

    /**
     * Cancel the online session of an approved leave in a one-on-one class.
     *
     * @param int $leaveId
     *
     * @return stdClass|null
     */
    public function cancelOneOnOneOnlineSessionForLeave(int $leaveId): ?stdClass
    {
        return DB::transaction(function () use ($leaveId): ?stdClass {
            $session = DB::table('table_center_don_nghi AS dn')
                ->join('table_center_lophocphan AS l', 'l.id', '=', 'dn.center_lhp_id')
                ->join('table_center_online_session AS s', function ($join): void {
                    $join->on('s.id', '=', 'dn.online_session_id')
                        ->on('s.center_lhp_id', '=', 'dn.center_lhp_id');
                })
                ->where('dn.id', $leaveId)
                ->whereIn('dn.trang_thai', CenterDonNghiConstants::APPROVED_STATUSES)
                ->where('l.so_luong_toi_da', CenterClassTypeConstants::ONE_ON_ONE_MAX_STUDENTS)
                ->whereNull('s.deleted_at')
                ->where(function (Builder $query): void {
                    $query->whereNull('s.trang_thai')
                        ->orWhereNotIn('s.trang_thai', [
                            CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                            CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                            CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
                        ]);
                })
                ->lockForUpdate()
                ->select(
                    'dn.masv',
                    'dn.center_lhp_id',
                    'dn.online_session_id',
                    'l.ten_lop',
                    'l.ma_lop',
                    's.ngay_hoc',
                    's.gio_bat_dau',
                    's.gio_ket_thuc'
                )
                ->first();

            if (!$session) {
                return null;
            }

            DB::table('table_center_online_session')
                ->where('id', $session->online_session_id)
                ->update([
                    'trang_thai' => CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                    'ghi_chu' => DB::raw("CASE WHEN ghi_chu LIKE '%[cancelled_schedule_slot]%' THEN ghi_chu ELSE CONCAT(COALESCE(ghi_chu, ''), '[cancelled_schedule_slot]') END"),
                    'updated_at' => now(),
                ]);

            return $session;
        });
    }

    /**
     * Get class sessions list (both online and offline).
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getClassSessions(int $classId): Collection
    {
        $onlineSessions = DB::table('table_center_online_session')
            ->where('center_lhp_id', $classId)
            ->whereNull('deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('trang_thai')
                    ->orWhereNotIn('trang_thai', [
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                        CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
                    ]);
            })
            ->select('id', 'ngay_hoc AS ngay', 'gio_bat_dau', 'gio_ket_thuc')
            ->get()
            ->each(function (object $session): void {
                $session->is_online = true;
                $session->session_type = CenterClassSessionConstants::MODE_ONLINE;
            });

        $offlineSessions = DB::table('table_center_lich_day')
            ->where('center_lhp_id', $classId)
            ->where(function (Builder $query): void {
                $query->whereNull('trang_thai')
                    ->orWhereNotIn('trang_thai', [
                        CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                    ]);
            })
            ->select('id', 'ngay', 'gio_bat_dau', 'gio_ket_thuc')
            ->get()
            ->each(function (object $session): void {
                $session->is_online = false;
                $session->session_type = CenterClassSessionConstants::MODE_OFFLINE;
            });

        $teacherLeaveStatuses = [
            CenterTeacherLeaveConstants::STATUS_PENDING,
            ...CenterTeacherLeaveConstants::APPROVED_STATUSES,
        ];
        $reportedOnlineSessions = DB::table('table_center_gv_baonghi AS leave')
            ->join('table_center_online_session AS session', 'leave.session_id', '=', 'session.id')
            ->where('leave.center_lhp_id', $classId)
            ->where('leave.session_type', CenterClassSessionConstants::MODE_ONLINE)
            ->where('leave.huy', false)
            ->whereIn('leave.trang_thai', $teacherLeaveStatuses)
            ->whereNull('session.deleted_at')
            ->select('session.id', 'session.ngay_hoc AS ngay', 'session.gio_bat_dau', 'session.gio_ket_thuc')
            ->get()
            ->each(function (object $session): void {
                $session->is_online = true;
                $session->session_type = CenterClassSessionConstants::MODE_ONLINE;
            });
        $reportedOfflineSessions = DB::table('table_center_gv_baonghi AS leave')
            ->join('table_center_lich_day AS session', 'leave.session_id', '=', 'session.id')
            ->where('leave.center_lhp_id', $classId)
            ->where('leave.session_type', CenterClassSessionConstants::MODE_OFFLINE)
            ->where('leave.huy', false)
            ->whereIn('leave.trang_thai', $teacherLeaveStatuses)
            ->select('session.id', 'session.ngay', 'session.gio_bat_dau', 'session.gio_ket_thuc')
            ->get()
            ->each(function (object $session): void {
                $session->is_online = false;
                $session->session_type = CenterClassSessionConstants::MODE_OFFLINE;
            });

        return $onlineSessions
            ->concat($offlineSessions)
            ->concat($reportedOnlineSessions)
            ->concat($reportedOfflineSessions)
            ->unique(fn ($item) => $item->session_type . '_' . $item->id)
            ->sortBy('ngay')
            ->values();
    }

    /**
     * Get a class session by its source type.
     *
     * @param int $classId
     * @param int $sessionId
     * @param string $sessionType
     *
     * @return object|null
     */
    public function findClassSession(int $classId, int $sessionId, string $sessionType): ?object
    {
        if (CenterClassSessionConstants::MODE_ONLINE === $sessionType) {
            return DB::table('table_center_online_session')
                ->where('id', $sessionId)
                ->where('center_lhp_id', $classId)
                ->whereNull('deleted_at')
                ->where(function (Builder $query): void {
                    $query->whereNull('trang_thai')
                        ->orWhereNotIn('trang_thai', [
                            CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                            CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                            CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
                        ]);
                })
                ->select('id', 'ngay_hoc AS ngay', 'gio_bat_dau', 'gio_ket_thuc')
                ->first();
        }

        return DB::table('table_center_lich_day')
            ->where('id', $sessionId)
            ->where('center_lhp_id', $classId)
            ->where(function (Builder $query): void {
                $query->whereNull('trang_thai')
                    ->orWhereNotIn('trang_thai', [
                        CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                    ]);
            })
            ->select('id', 'ngay', 'gio_bat_dau', 'gio_ket_thuc')
            ->first();
    }

    /**
     * Get prior student leave requests with their session references.
     *
     * @param int $classId
     * @param string $masv
     *
     * @return Collection
     */
    public function getExistingLeaveSessions(int $classId, string $masv): Collection
    {
        return DB::table('table_center_don_nghi')
            ->where('masv', $masv)
            ->where('center_lhp_id', $classId)
            ->where('trang_thai', '!=', CenterDonNghiConstants::STATUS_REJECTED)
            ->get(['lich_day_id', 'online_session_id', 'ngay_nghi']);
    }

    /**
     * Check whether a leave request already exists for the selected session.
     *
     * @param int $classId
     * @param string $masv
     * @param int $sessionId
     * @param string $sessionType
     *
     * @return bool
     */
    public function hasExistingLeaveForSession(int $classId, string $masv, int $sessionId, string $sessionType): bool
    {
        $sessionColumn = CenterClassSessionConstants::MODE_ONLINE === $sessionType
            ? 'online_session_id'
            : 'lich_day_id';

        return DB::table('table_center_don_nghi')
            ->where('masv', $masv)
            ->where('center_lhp_id', $classId)
            ->where($sessionColumn, $sessionId)
            ->where('trang_thai', '!=', CenterDonNghiConstants::STATUS_REJECTED)
            ->exists();
    }

    /**
     * Get dates with any prior leave request from a student.
     *
     * @param int $classId
     * @param string $masv
     *
     * @return Collection
     */
    public function getExistingLeaveDates(int $classId, string $masv): Collection
    {
        return DB::table('table_center_don_nghi')
            ->where('masv', $masv)
            ->where('center_lhp_id', $classId)
            ->pluck('ngay_nghi');
    }

    /**
     * Get approved teacher leave dates for a class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getTeacherLeaveDates(int $classId): Collection
    {
        return DB::table('table_center_gv_baonghi')
            ->where('center_lhp_id', $classId)
            ->where('huy', false)
            ->whereIn('trang_thai', CenterDonNghiConstants::TEACHER_APPROVED_STATUSES)
            ->pluck('ngay_nghi');
    }

    /**
     * Get active teacher leave requests with their scheduled session references.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getTeacherLeaveSessions(int $classId): Collection
    {
        return DB::table('table_center_gv_baonghi')
            ->where('center_lhp_id', $classId)
            ->where('huy', false)
            ->whereIn('trang_thai', [
                CenterTeacherLeaveConstants::STATUS_PENDING,
                ...CenterTeacherLeaveConstants::APPROVED_STATUSES,
            ])
            ->get(['ngay_nghi', 'session_type', 'session_id']);
    }

    /**
     * Find student leave request by ID and student code.
     *
     * @param int $id
     * @param string $masv
     *
     * @return object|null
     */
    public function findLeaveByIdAndStudent(int $id, string $masv): ?object
    {
        return DB::table('table_center_don_nghi')
            ->where('id', $id)
            ->where('masv', $masv)
            ->select('id', 'trang_thai', 'file_minh_chung')
            ->first();
    }

    /**
     * Cancel a pending leave request atomically.
     *
     * @param int $id
     * @param string $masv
     *
     * @return array
     */
    public function cancelPendingLeave(int $id, string $masv): array
    {
        return DB::transaction(function () use ($id, $masv): array {
            $leave = DB::table('table_center_don_nghi')
                ->where('id', $id)
                ->where('masv', $masv)
                ->select('id', 'trang_thai', 'file_minh_chung')
                ->lockForUpdate()
                ->first();

            if (!$leave) {
                return ['status' => CenterDonNghiConstants::CANCEL_RESULT_NOT_FOUND];
            }

            if (CenterDonNghiConstants::STATUS_PENDING !== $leave->trang_thai) {
                return ['status' => CenterDonNghiConstants::CANCEL_RESULT_NOT_PENDING];
            }

            DB::table('table_center_don_nghi')
                ->where('id', $id)
                ->delete();

            return [
                'status' => CenterDonNghiConstants::CANCEL_RESULT_CANCELLED,
                'file_path' => $leave->file_minh_chung,
            ];
        });
    }

    /**
     * Find a leave request by its idempotency key.
     *
     * @param string $masv
     * @param string $idempotencyKey
     *
     * @return object|null
     */
    public function findLeaveByIdempotencyKey(string $masv, string $idempotencyKey): ?object
    {
        return DB::table('table_center_don_nghi')
            ->where('masv', $masv)
            ->where('idempotency_key', $idempotencyKey)
            ->select('id', 'trang_thai')
            ->first();
    }

    /**
     * Delete a leave request by ID.
     *
     * @param int $id
     *
     * @return int
     */
    public function deleteLeaveRequest(int $id): int
    {
        return DB::table('table_center_don_nghi')
            ->where('id', $id)
            ->delete();
    }
}
