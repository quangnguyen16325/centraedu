<?php

namespace App\Repository\Center;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterTeacherLeaveConstants;
use App\Constants\CenterClassSessionConstants;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TeacherLeaveRepository
{
    /**
     * Find teacher by email.
     *
     * @param string $email
     *
     * @return object|null
     */
    public function findTeacherByEmail(string $email): object|null
    {
        return DB::table('table_giangvien')
            ->where('email', $email)
            ->first();
    }

    /**
     * Get class ids assigned to a teacher.
     *
     * @param int $teacherId
     *
     * @return array
     */
    public function getTeacherClassIds(int $teacherId): array
    {
        return DB::table('table_center_lophocphan')
            ->where(function ($query) use ($teacherId) {
                $query->where('id_gv', $teacherId)
                    ->orWhere('id_gv2', $teacherId);
            })
            ->whereNull('deleted_at')
            ->where(function ($query): void {
                $query->whereNull('participant_visibility')
                    ->orWhere(
                        'participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->pluck('id')
            ->map(fn ($id) => (int)$id)
            ->all();
    }

    /**
     * Get classes assigned to a teacher.
     *
     * @param int $teacherId
     *
     * @return Collection
     */
    public function getTeacherClasses(int $teacherId): Collection
    {
        return DB::table('table_center_lophocphan')
            ->where(function ($query) use ($teacherId) {
                $query->where('id_gv', $teacherId)
                    ->orWhere('id_gv2', $teacherId);
            })
            ->whereNull('deleted_at')
            ->where(function ($query): void {
                $query->whereNull('participant_visibility')
                    ->orWhere(
                        'participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->select('id', 'ten_lop')
            ->orderBy('ten_lop')
            ->get();
    }

    /**
     * Get leave requests for teacher leave page.
     *
     * @param bool $isAdmin
     * @param int|null $teacherId
     *
     * @return Collection
     */
    public function getLeaveRequests(bool $isAdmin, int|null $teacherId): Collection
    {
        $query = DB::table('table_center_gv_baonghi AS bn')
            ->join('table_giangvien AS gv', 'bn.gv_id', '=', 'gv.id')
            ->leftJoin('table_center_lophocphan AS c', 'bn.center_lhp_id', '=', 'c.id')
            ->select(
                'bn.*',
                DB::raw("CONCAT(gv.hodem,' ',gv.ten) AS ho_ten_gv"),
                'gv.email AS email_gv',
                'c.ten_lop AS ten_lop'
            )
            ->where('bn.huy', false)
            ->orderByDesc('bn.id');

        if (!$isAdmin && $teacherId) {
            $query->where('bn.gv_id', $teacherId);
        }

        return $query->get();
    }

    /**
     * Get all teachers for admin leave form.
     *
     * @return Collection
     */
    public function getAllTeachers(): Collection
    {
        return DB::table('table_giangvien')
            ->select('id', 'hodem', 'ten', 'email')
            ->orderBy('ten')
            ->get();
    }

    /**
     * Get session date list by class id.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getSessionDatesByClassId(int $classId): Collection
    {
        $onlineSessions = DB::table('table_center_online_session')
            ->where('center_lhp_id', $classId)
            ->select('ngay_hoc as ngay', 'gio_bat_dau', 'gio_ket_thuc')
            ->get();
        $offlineSessions = DB::table('table_center_lich_day')
            ->where('center_lhp_id', $classId)
            ->select('ngay', 'gio_bat_dau', 'gio_ket_thuc')
            ->get();

        return $onlineSessions
            ->merge($offlineSessions)
            ->sortBy([
                ['ngay', 'asc'],
                ['gio_bat_dau', 'asc'],
            ])
            ->values();
    }

    /**
     * Get session keys covered by approved teacher leave requests.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getApprovedSessionKeysForClass(int $classId): Collection
    {
        return DB::table('table_center_gv_baonghi')
            ->where('center_lhp_id', $classId)
            ->where('huy', false)
            ->whereIn('trang_thai', CenterTeacherLeaveConstants::APPROVED_STATUSES)
            ->whereIn('session_type', [
                CenterClassSessionConstants::MODE_ONLINE,
                CenterClassSessionConstants::MODE_OFFLINE,
            ])
            ->whereNotNull('session_id')
            ->get(['session_type', 'session_id'])
            ->mapWithKeys(static fn (object $leave): array => [
                $leave->session_type . ':' . (int)$leave->session_id => true,
            ]);
    }

    /**
     * Get classes that have sessions in date range.
     *
     * @param int $teacherId
     * @param string $fromDate
     * @param string $toDate
     *
     * @return Collection
     */
    public function getTeacherRangeSessions(int $teacherId, string $fromDate, string $toDate): Collection
    {
        $onlineSessions = DB::table('table_center_online_session AS s')
            ->join('table_center_lophocphan AS c', 's.center_lhp_id', '=', 'c.id')
            ->where(function ($query) use ($teacherId) {
                $query->where('c.id_gv', $teacherId)
                    ->orWhere('c.id_gv2', $teacherId);
            })
            ->whereNull('c.deleted_at')
            ->whereNotNull('s.ngay_hoc')
            ->whereDate('s.ngay_hoc', '>=', $fromDate)
            ->whereDate('s.ngay_hoc', '<=', $toDate)
            ->whereDate('s.ngay_hoc', '>=', CenterTeacherLeaveConstants::MIN_VALID_YEAR . '-01-01')
            ->whereNull('s.deleted_at')
            ->where(function ($query): void {
                $query->whereNull('s.trang_thai')
                    ->orWhereNotIn('s.trang_thai', CenterClassSessionConstants::CLOSED_SESSION_STATUSES);
            })
            ->select('c.id AS center_lhp_id', 'c.ten_lop', 's.ngay_hoc', 's.gio_bat_dau', 's.gio_ket_thuc', 's.id AS session_id', DB::raw("'online' AS session_type"))
            ->get();
        $offlineSessions = DB::table('table_center_lich_day AS s')
            ->join('table_center_lophocphan AS c', 's.center_lhp_id', '=', 'c.id')
            ->where(function ($query) use ($teacherId) {
                $query->where('c.id_gv', $teacherId)
                    ->orWhere('c.id_gv2', $teacherId);
            })
            ->whereNull('c.deleted_at')
            ->whereNotNull('s.ngay')
            ->whereDate('s.ngay', '>=', $fromDate)
            ->whereDate('s.ngay', '<=', $toDate)
            ->whereDate('s.ngay', '>=', CenterTeacherLeaveConstants::MIN_VALID_YEAR . '-01-01')
            ->where(function ($query): void {
                $query->whereNull('s.trang_thai')
                    ->orWhereNotIn('s.trang_thai', CenterClassSessionConstants::CLOSED_SESSION_STATUSES);
            })
            ->select('c.id AS center_lhp_id', 'c.ten_lop', 's.ngay AS ngay_hoc', 's.gio_bat_dau', 's.gio_ket_thuc', 's.id AS session_id', DB::raw("'offline' AS session_type"))
            ->get();

        return $onlineSessions
            ->merge($offlineSessions)
            ->sortBy([
                ['ngay_hoc', 'asc'],
                ['gio_bat_dau', 'asc'],
            ])
            ->values();
    }

    /**
     * Find a leave request by id.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findLeaveById(int $id): object|null
    {
        return DB::table('table_center_gv_baonghi')
            ->where('id', $id)
            ->first();
    }

    /**
     * Count quota-holding teacher leave requests in month.
     *
     * @param int $teacherId
     * @param string $monthStart
     * @param string $monthEnd
     *
     * @return array
     */
    public function getMonthlyLeaveUsage(int $teacherId, string $monthStart, string $monthEnd): array
    {
        $counts = DB::table('table_center_gv_baonghi')
            ->select('trang_thai', DB::raw('COUNT(*) AS total'))
            ->where('gv_id', $teacherId)
            ->where('huy', false)
            ->whereIn('trang_thai', CenterTeacherLeaveConstants::QUOTA_HOLDING_STATUSES)
            ->whereDate('ngay_nghi', '>=', $monthStart)
            ->whereDate('ngay_nghi', '<=', $monthEnd)
            ->groupBy('trang_thai')
            ->pluck('total', 'trang_thai');

        $approved = (int)($counts[CenterTeacherLeaveConstants::STATUS_APPROVED] ?? 0)
            + (int)($counts['dong_y'] ?? 0)
            + (int)($counts['approved'] ?? 0);
        $pending = (int)($counts[CenterTeacherLeaveConstants::STATUS_PENDING] ?? 0);

        return [
            'approved' => $approved,
            'pending' => $pending,
            'used' => $approved + $pending,
        ];
    }

    /**
     * Create leave requests for selected class dates.
     *
     * @param array $rows
     *
     * @return void
     */
    public function insertLeaveRequests(array $rows): void
    {
        DB::table('table_center_gv_baonghi')->insert($rows);
    }

    /**
     * Update leave request status.
     *
     * @param int $id
     * @param string $status
     *
     * @return bool
     */
    public function updateLeaveStatus(int $id, string $status): bool
    {
        return DB::transaction(function () use ($id, $status): bool {
            $target = DB::table('table_center_gv_baonghi')->where('id', $id)->lockForUpdate()->first();

            if (!$target || $target->huy || CenterTeacherLeaveConstants::STATUS_PENDING !== $target->trang_thai) {
                return false;
            }

            $group = $this->leaveRequestGroupQuery($target)->lockForUpdate()->get(['id', 'trang_thai', 'huy']);

            if ($group->contains(fn (object $leave): bool => $leave->huy || CenterTeacherLeaveConstants::STATUS_PENDING !== $leave->trang_thai)) {
                return false;
            }

            DB::table('table_center_gv_baonghi')
                ->whereIn('id', $group->pluck('id'))
                ->update([
                    'trang_thai' => $status,
                    'duyet_boi' => 1,
                    'duyet_luc' => now(),
                    'updated_at' => now(),
                ]);

            if (in_array($status, CenterTeacherLeaveConstants::APPROVED_STATUSES, true)) {
                $this->cancelApprovedSessionsForRequest($id);
            }

            return true;
        });
    }

    /**
     * Cancel the exact sessions in an approved teacher leave request.
     *
     * @param int $id
     *
     * @return void
     */
    public function cancelApprovedSessionsForRequest(int $id): void
    {
        $target = DB::table('table_center_gv_baonghi')->where('id', $id)->first();

        if (!$target || !in_array($target->trang_thai, CenterTeacherLeaveConstants::APPROVED_STATUSES, true)) {
            return;
        }

        $leaves = $this->leaveRequestGroupQuery($target)
            ->where('huy', false)
            ->whereIn('trang_thai', CenterTeacherLeaveConstants::APPROVED_STATUSES)
            ->whereNotNull('session_id')
            ->get();

        foreach ($leaves as $leave) {
            if (!in_array($leave->session_type, ['online', 'offline'], true)) {
                continue;
            }

            $online = 'online' === $leave->session_type;
            $table = $online ? 'table_center_online_session' : 'table_center_lich_day';
            $dateColumn = $online ? 'ngay_hoc' : 'ngay';
            $status = $online
                ? CenterClassSessionConstants::SESSION_STATUS_CANCELLED
                : CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED;
            $query = DB::table($table)
                ->where('id', $leave->session_id)
                ->where('center_lhp_id', $leave->center_lhp_id)
                ->whereDate($dateColumn, $leave->ngay_nghi);

            if ($online) {
                $query->whereNull('deleted_at');
            }

            $values = ['trang_thai' => $status, 'updated_at' => now()];

            if ($online) {
                $values['ghi_chu'] = DB::raw("CASE WHEN ghi_chu LIKE '%[cancelled_schedule_slot]%' THEN ghi_chu ELSE CONCAT(COALESCE(ghi_chu, ''), '[cancelled_schedule_slot]') END");
            }

            $query->update($values);
        }
    }

    /**
     * Mark leave request as canceled.
     *
     * @param int $id
     * @param int|null $teacherId
     *
     * @return bool
     */
    public function cancelLeaveRequest(int $id, ?int $teacherId = null): bool
    {
        return DB::transaction(function () use ($id, $teacherId): bool {
            $target = DB::table('table_center_gv_baonghi')->where('id', $id)->lockForUpdate()->first();

            if (!$target || $target->huy || CenterTeacherLeaveConstants::STATUS_PENDING !== $target->trang_thai || (null !== $teacherId && $teacherId !== (int)$target->gv_id)) {
                return false;
            }

            $group = $this->leaveRequestGroupQuery($target)->lockForUpdate()->get(['id', 'trang_thai', 'huy']);

            if ($group->contains(fn (object $leave): bool => $leave->huy || CenterTeacherLeaveConstants::STATUS_PENDING !== $leave->trang_thai)) {
                return false;
            }

            DB::table('table_center_gv_baonghi')
                ->whereIn('id', $group->pluck('id'))
                ->update([
                    'huy' => true,
                    'updated_at' => now(),
                ]);

            return true;
        });
    }

    /**
     * Find rows submitted together for one leave request.
     *
     * @param object $target
     *
     * @return Builder
     */
    private function leaveRequestGroupQuery(object $target): Builder
    {
        return DB::table('table_center_gv_baonghi')
            ->where('gv_id', $target->gv_id)
            ->where('ngay_nghi', $target->ngay_nghi)
            ->where('ly_do', $target->ly_do)
            ->where('created_at', $target->created_at);
    }
}
