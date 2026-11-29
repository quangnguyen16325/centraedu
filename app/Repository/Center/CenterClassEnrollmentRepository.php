<?php

namespace App\Repository\Center;

use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterClassSessionConstants;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

class CenterClassEnrollmentRepository
{
    /**
     * Add or reactivate one student enrollment.
     *
     * @param int $lhpId
     * @param string $masv
     *
     * @return bool
     */
    public function upsert(int $lhpId, string $masv): bool
    {
        return DB::table('table_center_sv_lophocphan')->updateOrInsert(
            ['center_lhp_id' => $lhpId, 'masv' => $masv],
            [
                'trang_thai' => CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE,
                'ngay_dang_ky' => now(),
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    /**
     * Add or reactivate multiple student enrollments.
     *
     * @param int $lhpId
     * @param array $masvList
     *
     * @return int
     */
    public function upsertMany(int $lhpId, array $masvList): int
    {
        if (empty($masvList)) {
            return 0;
        }

        $now = now();
        $rows = array_map(
            fn (string $masv): array => [
                'center_lhp_id' => $lhpId,
                'masv' => $masv,
                'trang_thai' => CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE,
                'ngay_dang_ky' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            $masvList
        );

        DB::table('table_center_sv_lophocphan')->upsert(
            $rows,
            ['center_lhp_id', 'masv'],
            ['trang_thai', 'ngay_dang_ky', 'updated_at']
        );

        return count($rows);
    }

    /**
     * Withdraw one student enrollment.
     *
     * @param int $lhpId
     * @param string $masv
     *
     * @return bool
     */
    public function remove(int $lhpId, string $masv): bool
    {
        return DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $lhpId)
            ->where('masv', $masv)
            ->update([
                'trang_thai' => CenterClassAssignmentConstants::ENROLLMENT_STATUS_WITHDRAWN,
                'updated_at' => now(),
            ]) > 0;
    }

    /**
     * Withdraw multiple student enrollments.
     *
     * @param int $lhpId
     * @param array $masvList
     *
     * @return int
     */
    public function removeMany(int $lhpId, array $masvList): int
    {
        if (empty($masvList)) {
            return 0;
        }

        return DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $lhpId)
            ->whereIn('masv', $masvList)
            ->update([
                'trang_thai' => CenterClassAssignmentConstants::ENROLLMENT_STATUS_WITHDRAWN,
                'updated_at' => now(),
            ]);
    }

    /**
     * Get enrolled student identifiers for a class.
     *
     * @param int $lhpId
     *
     * @return array
     */
    public function getStudentIds(int $lhpId): array
    {
        return DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $lhpId)
            ->where('trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->orderBy('masv')
            ->pluck('masv')
            ->unique()
            ->values()
            ->toArray();
    }

    /**
     * Count active students assigned to a class.
     *
     * @param int $classId
     *
     * @return int
     */
    public function countActiveStudents(int $classId): int
    {
        return DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $classId)
            ->where('trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->count();
    }

    /**
     * Get students assigned to a class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getClassStudents(int $classId): Collection
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_sinhvien AS student', 'enrollment.masv', '=', 'student.masv')
            ->where('enrollment.center_lhp_id', $classId)
            ->orderBy('student.ten')
            ->get([
                'enrollment.masv',
                'enrollment.trang_thai',
                'enrollment.diem_cuoi_ky',
                'student.hodem',
                'student.ten',
                'student.email',
            ]);
    }

    /**
     * Get students by identifiers.
     *
     * @param array $studentIds
     *
     * @return Collection
     */
    public function getStudentsByIds(array $studentIds): Collection
    {
        if (empty($studentIds)) {
            return collect();
        }

        return DB::table('table_sinhvien')
            ->whereIn('masv', $studentIds)
            ->get(['masv', 'hodem', 'ten', 'email']);
    }

    /**
     * Get class schedule data for student assignment.
     *
     * @param int $classId
     *
     * @return stdClass|null
     */
    public function getClassSchedule(int $classId): ?stdClass
    {
        return DB::table('table_center_lophocphan AS class')
            ->leftJoin(
                'table_center_classroom_config AS config',
                'class.id',
                '=',
                'config.center_lhp_id'
            )
            ->where('class.id', $classId)
            ->whereNull('class.deleted_at')
            ->first([
                'class.ngay_bat_dau',
                'class.ngay_ket_thuc',
                'class.cau_hinh_truc_tuyen',
                'class.lich_hoc',
                'config.room_type',
            ]);
    }

    /**
     * Get active online session slots for a class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getClassSessionSlots(int $classId): Collection
    {
        return DB::table('table_center_online_session')
            ->where('center_lhp_id', $classId)
            ->where(function ($query): void {
                $query->whereNull('trang_thai')
                    ->orWhere(
                        'trang_thai',
                        '!=',
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED
                    );
            })
            ->get(['ngay_hoc', 'gio_bat_dau', 'gio_ket_thuc']);
    }

    /**
     * Get student sessions on proposed dates.
     *
     * @param array $studentIds
     * @param array $dates
     * @param int $excludedClassId
     *
     * @return Collection
     */
    public function getStudentSessionsOnDates(
        array $studentIds,
        array $dates,
        int $excludedClassId
    ): Collection {
        return DB::table('table_center_online_session AS session')
            ->join(
                'table_center_lophocphan AS class',
                'session.center_lhp_id',
                '=',
                'class.id'
            )
            ->join(
                'table_center_sv_lophocphan AS enrollment',
                'class.id',
                '=',
                'enrollment.center_lhp_id'
            )
            ->leftJoin('table_sinhvien AS student', 'enrollment.masv', '=', 'student.masv')
            ->whereIn('session.ngay_hoc', $dates)
            ->whereIn('enrollment.masv', $studentIds)
            ->where('session.center_lhp_id', '!=', $excludedClassId)
            ->whereNull('class.deleted_at')
            ->where(function ($query): void {
                $query->whereNull('session.trang_thai')
                    ->orWhere(
                        'session.trang_thai',
                        '!=',
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED
                    );
            })
            ->where(
                'enrollment.trang_thai',
                CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE
            )
            ->get([
                'enrollment.masv',
                'student.hodem',
                'student.ten',
                'class.ten_lop',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
            ]);
    }

    /**
     * Keep only existing student identifiers.
     *
     * @param array $studentIds
     *
     * @return array
     */
    public function filterExistingStudentIds(array $studentIds): array
    {
        if (empty($studentIds)) {
            return [];
        }

        return DB::table('table_sinhvien')
            ->whereIn('masv', $studentIds)
            ->pluck('masv')
            ->toArray();
    }

    /**
     * Check whether a student exists.
     *
     * @param string $masv
     *
     * @return bool
     */
    public function studentExists(string $masv): bool
    {
        return DB::table('table_sinhvien')->where('masv', $masv)->exists();
    }

    /**
     * Check whether a student is already enrolled.
     *
     * @param int $lhpId
     * @param string $masv
     *
     * @return bool
     */
    public function enrollmentExists(int $lhpId, string $masv): bool
    {
        return DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $lhpId)
            ->where('masv', $masv)
            ->exists();
    }
}
