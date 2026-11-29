<?php

namespace App\Repository\Center;

use App\Constants\CenterAttendanceConstants;
use App\Constants\CenterClassSessionConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CenterAttendanceRepository
{
    /**
     * Paginate attendance records for a class on a specific date.
     *
     * @param int $classId
     * @param string $date
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function paginateByDate(int $classId, string $date, int $perPage): LengthAwarePaginator
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_sinhvien AS student', 'enrollment.masv', '=', 'student.masv')
            ->leftJoin('table_center_diemdanh AS attendance', function ($join) use ($classId, $date) {
                $join->on('attendance.masv', '=', 'enrollment.masv')
                    ->where('attendance.center_lhp_id', $classId)
                    ->where('attendance.ngay', $date);
            })
            ->where('enrollment.center_lhp_id', $classId)
            ->where('enrollment.trang_thai', 0)
            ->orderBy('student.ten')
            ->orderBy('student.hodem')
            ->select(
                'enrollment.masv',
                'attendance.trang_thai',
                'attendance.ghi_chu',
                'student.hodem',
                'student.ten',
                'student.email'
            )
            ->paginate($perPage);
    }

    /**
     * Paginate attendance dates for a class.
     *
     * @param int $classId
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function paginateAttendanceDates(int $classId, int $perPage): LengthAwarePaginator
    {
        return DB::table('table_center_diemdanh')
            ->where('center_lhp_id', $classId)
            ->groupBy('ngay')
            ->orderBy('ngay', 'desc')
            ->select('ngay')
            ->paginate($perPage);
    }

    /**
     * Get the active enrollment count for a class.
     *
     * @param int $classId
     *
     * @return int
     */
    public function getActiveEnrollmentCount(int $classId): int
    {
        return DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $classId)
            ->where('trang_thai', 0)
            ->count();
    }

    /**
     * Get attendance status totals for active students by date.
     *
     * @param int $classId
     * @param array $dates
     *
     * @return Collection
     */
    public function getDateStatusCounts(int $classId, array $dates): Collection
    {
        if ([] === $dates) {
            return collect();
        }

        return DB::table('table_center_diemdanh AS attendance')
            ->join('table_center_sv_lophocphan AS enrollment', function ($join) {
                $join->on('enrollment.masv', '=', 'attendance.masv')
                    ->on('enrollment.center_lhp_id', '=', 'attendance.center_lhp_id')
                    ->where('enrollment.trang_thai', 0);
            })
            ->where('attendance.center_lhp_id', $classId)
            ->whereIn('attendance.ngay', $dates)
            ->groupBy('attendance.ngay', 'attendance.trang_thai')
            ->select('attendance.ngay', 'attendance.trang_thai', DB::raw('COUNT(*) AS total'))
            ->get();
    }

    /**
     * Paginate enrolled students for an attendance summary.
     *
     * @param int $classId
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function paginateSummaryStudents(int $classId, int $perPage): LengthAwarePaginator
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_sinhvien AS student', 'enrollment.masv', '=', 'student.masv')
            ->where('enrollment.center_lhp_id', $classId)
            ->where('enrollment.trang_thai', 0)
            ->orderBy('student.ten')
            ->orderBy('student.hodem')
            ->select('student.masv', 'student.hodem', 'student.ten')
            ->paginate($perPage);
    }

    /**
     * Get attendance records for the displayed summary students.
     *
     * @param int $classId
     * @param array $studentCodes
     *
     * @return Collection
     */
    public function getSummaryRecords(int $classId, array $studentCodes): Collection
    {
        return DB::table('table_center_diemdanh')
            ->where('center_lhp_id', $classId)
            ->whereIn('masv', $studentCodes)
            ->select('masv', 'ngay', 'trang_thai')
            ->get();
    }

    /**
     * Get attendance dates for a class summary.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getSummaryDates(int $classId): Collection
    {
        return DB::table('table_center_diemdanh')
            ->where('center_lhp_id', $classId)
            ->distinct()
            ->orderBy('ngay')
            ->pluck('ngay');
    }

    /**
     * Check whether a student is actively enrolled in a class.
     *
     * @param int $classId
     * @param string $studentCode
     *
     * @return bool
     */
    public function isStudentEnrolled(int $classId, string $studentCode): bool
    {
        return DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $classId)
            ->where('masv', $studentCode)
            ->where('trang_thai', 0)
            ->exists();
    }

    /**
     * Check whether an attendance record exists.
     *
     * @param int $classId
     * @param string $studentCode
     * @param string $date
     *
     * @return bool
     */
    public function attendanceExists(int $classId, string $studentCode, string $date): bool
    {
        return DB::table('table_center_diemdanh')
            ->where('center_lhp_id', $classId)
            ->where('masv', $studentCode)
            ->where('ngay', $date)
            ->exists();
    }

    /**
     * Check whether a class has a non-cancelled session on a date.
     *
     * @param int $classId
     * @param string $date
     *
     * @return bool
     */
    public function scheduledSessionExists(int $classId, string $date): bool
    {
        $onlineSessionExists = DB::table('table_center_online_session')
            ->where('center_lhp_id', $classId)
            ->where('ngay_hoc', $date)
            ->whereNull('deleted_at')
            ->where(function ($query): void {
                $query->whereNull('trang_thai')
                    ->orWhereNotIn('trang_thai', [
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                    ]);
            })
            ->exists();

        if ($onlineSessionExists) {
            return true;
        }

        return DB::table('table_center_lich_day')
            ->where('center_lhp_id', $classId)
            ->where('ngay', $date)
            ->where(function ($query): void {
                $query->whereNull('trang_thai')
                    ->orWhereNotIn('trang_thai', [
                        CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                    ]);
            })
            ->exists();
    }

    /**
     * Get non-cancelled online session slots for attendance selection.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getOnlineSessionSlots(int $classId): Collection
    {
        return DB::table('table_center_online_session')
            ->where('center_lhp_id', $classId)
            ->whereNull('deleted_at')
            ->where(function ($query): void {
                $query->whereNull('trang_thai')
                    ->orWhereNotIn('trang_thai', [
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                    ]);
            })
            ->orderBy('ngay_hoc')
            ->orderBy('gio_bat_dau')
            ->get([
                'id',
                'center_lhp_id',
                'ngay_hoc',
                'gio_bat_dau',
                'gio_ket_thuc',
                'noi_dung_giang',
                'diem_danh_status',
            ]);
    }

    /**
     * Create an attendance record.
     *
     * @param array $data
     *
     * @return bool
     */
    public function createAttendance(array $data): bool
    {
        return DB::table('table_center_diemdanh')->insert($data);
    }

    /**
     * Create automatic online attendance without overwriting manual attendance.
     *
     * @param int $classId
     * @param string $studentCode
     * @param string $date
     * @param string $note
     *
     * @return bool
     */
    public function createAutomaticPresentIfMissing(
        int $classId,
        string $studentCode,
        string $date,
        string $note
    ): bool {
        return DB::transaction(function () use ($classId, $studentCode, $date, $note): bool {
            $exists = DB::table('table_center_diemdanh')
                ->where('center_lhp_id', $classId)
                ->where('masv', $studentCode)
                ->where('ngay', $date)
                ->lockForUpdate()
                ->exists();

            if ($exists) {
                return false;
            }

            return DB::table('table_center_diemdanh')->insert([
                'center_lhp_id' => $classId,
                'masv' => $studentCode,
                'ngay' => $date,
                'trang_thai' => CenterAttendanceConstants::STATUS_PRESENT,
                'ghi_chu' => $note,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }

    /**
     * Update an attendance record.
     *
     * @param int $classId
     * @param string $studentCode
     * @param string $date
     * @param array $data
     *
     * @return int
     */
    public function updateAttendance(int $classId, string $studentCode, string $date, array $data): int
    {
        return DB::table('table_center_diemdanh')
            ->where('center_lhp_id', $classId)
            ->where('masv', $studentCode)
            ->where('ngay', $date)
            ->update($data);
    }

    /**
     * Get attendance counts grouped by status.
     *
     * @param int $classId
     * @param string $date
     *
     * @return Collection
     */
    public function getStatusCounts(int $classId, string $date): Collection
    {
        return DB::table('table_center_diemdanh AS attendance')
            ->join('table_center_sv_lophocphan AS enrollment', function ($join) {
                $join->on('enrollment.masv', '=', 'attendance.masv')
                    ->on('enrollment.center_lhp_id', '=', 'attendance.center_lhp_id')
                    ->where('enrollment.trang_thai', 0);
            })
            ->where('attendance.center_lhp_id', $classId)
            ->where('attendance.ngay', $date)
            ->groupBy('attendance.trang_thai')
            ->select('attendance.trang_thai', DB::raw('COUNT(*) as total'))
            ->pluck('total', 'attendance.trang_thai');
    }

    /**
     * Get absence totals grouped by student code.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getAbsenceCounts(int $classId): Collection
    {
        return DB::table('table_center_diemdanh')
            ->where('center_lhp_id', $classId)
            ->where('trang_thai', CenterAttendanceConstants::STATUS_ABSENT)
            ->groupBy('masv')
            ->select('masv', DB::raw('COUNT(*) as so_vang'))
            ->orderBy('so_vang', 'desc')
            ->get();
    }

    /**
     * Get lesson content for a class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getLessonContents(int $classId): Collection
    {
        return DB::table('table_center_lhp_noidung AS content')
            ->leftJoin('table_hocphan_noidung AS syllabus', 'content.hocphan_noidung_id', '=', 'syllabus.id')
            ->where('content.center_lhp_id', $classId)
            ->orderBy('content.ngay_day', 'desc')
            ->select(
                'content.id',
                'content.center_lhp_id',
                'content.hocphan_noidung_id',
                'content.noidung',
                'content.ngay_day',
                'content.ghi_chu',
                'content.created_at',
                'content.updated_at',
                'syllabus.noidung_chuong'
            )
            ->get();
    }

    /**
     * Create lesson content.
     *
     * @param array $data
     *
     * @return int
     */
    public function createLessonContent(array $data): int
    {
        return DB::table('table_center_lhp_noidung')->insertGetId($data);
    }

    /**
     * Update lesson content.
     *
     * @param int $contentId
     * @param array $data
     *
     * @return int
     */
    public function updateLessonContent(int $contentId, array $data): int
    {
        return DB::table('table_center_lhp_noidung')
            ->where('id', $contentId)
            ->update($data);
    }

    /**
     * Delete lesson content.
     *
     * @param int $contentId
     *
     * @return int
     */
    public function deleteLessonContent(int $contentId): int
    {
        return DB::table('table_center_lhp_noidung')
            ->where('id', $contentId)
            ->delete();
    }

    /**
     * Get syllabus content for a course.
     *
     * @param int $courseId
     *
     * @return Collection
     */
    public function getSyllabusContent(int $courseId): Collection
    {
        return DB::table('table_hocphan_noidung')
            ->where('id_hocphan', $courseId)
            ->orderBy('buoi')
            ->select('id', 'noidung_chuong', 'buoi', 'buoi AS stt')
            ->get();
    }
}
