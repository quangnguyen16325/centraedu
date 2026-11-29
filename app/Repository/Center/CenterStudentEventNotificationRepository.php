<?php

namespace App\Repository\Center;

use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterNotificationConstants;
use App\Constants\CenterNotificationSettingConstants;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CenterStudentEventNotificationRepository
{
    /**
     * Get online and offline class sessions starting inside a time window.
     *
     * @param Carbon $from
     * @param Carbon $to
     *
     * @return Collection
     */
    public function getSessionsStartingBetween(Carbon $from, Carbon $to): Collection
    {
        $dates = array_values(array_unique([$from->toDateString(), $to->toDateString()]));
        $window = [$from->toDateTimeString(), $to->toDateTimeString()];

        $onlineSessions = DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'session.center_lhp_id')
            ->whereNull('session.deleted_at')
            ->whereNull('class.deleted_at')
            ->whereIn('session.ngay_hoc', $dates)
            ->whereRaw('TIMESTAMP(session.ngay_hoc, session.gio_bat_dau) > ?', [$window[0]])
            ->whereRaw('TIMESTAMP(session.ngay_hoc, session.gio_bat_dau) <= ?', [$window[1]])
            ->where(function (Builder $query): void {
                $query->whereNull('session.trang_thai')
                    ->orWhereNotIn('session.trang_thai', [
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                    ]);
            })
            ->get([
                'session.center_lhp_id',
                'class.ten_lop',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
            ]);

        $offlineSessions = DB::table('table_center_lich_day AS session')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'session.center_lhp_id')
            ->whereNull('class.deleted_at')
            ->whereIn('session.ngay', $dates)
            ->whereRaw('TIMESTAMP(session.ngay, session.gio_bat_dau) > ?', [$window[0]])
            ->whereRaw('TIMESTAMP(session.ngay, session.gio_bat_dau) <= ?', [$window[1]])
            ->where(function (Builder $query): void {
                $query->whereNull('session.trang_thai')
                    ->orWhere('session.trang_thai', CenterClassSessionConstants::OFFLINE_SESSION_STATUS_SCHEDULED);
            })
            ->get([
                'session.center_lhp_id',
                'class.ten_lop',
                'session.ngay AS ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
            ]);

        return $onlineSessions->concat($offlineSessions)->values();
    }

    /**
     * Get open classes ending on one of the given dates.
     *
     * @param array $dates
     *
     * @return Collection
     */
    public function getClassesEndingOn(array $dates): Collection
    {
        return DB::table('table_center_lophocphan')
            ->whereNull('deleted_at')
            ->whereIn(DB::raw('DATE(ngay_ket_thuc)'), $dates)
            ->where(function (Builder $query): void {
                $query->whereNull('trang_thai')
                    ->orWhereNotIn('trang_thai', CenterClassLifecycleConstants::CLOSED_STATUSES);
            })
            ->get(['id', 'ten_lop', 'ngay_ket_thuc']);
    }

    /**
     * Get published class exams closing inside a time window.
     *
     * @param Carbon $from
     * @param Carbon $to
     *
     * @return Collection
     */
    public function getExamsClosingBetween(Carbon $from, Carbon $to): Collection
    {
        return DB::table('table_center_exam AS exam')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'exam.center_lhp_id')
            ->whereNull('class.deleted_at')
            ->where('exam.is_active', 1)
            ->where('exam.status', CenterNotificationSettingConstants::EXAM_STATUS_PUBLISHED)
            ->where('exam.end_time', '>', $from)
            ->where('exam.end_time', '<=', $to)
            ->where(function (Builder $query) use ($from): void {
                $query->whereNull('exam.start_time')
                    ->orWhere('exam.start_time', '<=', $from);
            })
            ->get([
                'exam.id',
                'exam.title',
                'exam.end_time',
                'exam.center_lhp_id',
                'class.ten_lop',
            ]);
    }

    /**
     * Get active students of a class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getActiveClassStudents(int $classId): Collection
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_sinhvien AS student', 'student.masv', '=', 'enrollment.masv')
            ->where('enrollment.center_lhp_id', $classId)
            ->where('enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->get(['student.masv', 'student.hodem', 'student.ten']);
    }

    /**
     * Get active class students who have not started an exam.
     *
     * @param int $classId
     * @param int $examId
     *
     * @return Collection
     */
    public function getClassStudentsWithoutAttempt(int $classId, int $examId): Collection
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->where('enrollment.center_lhp_id', $classId)
            ->where('enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->whereNotExists(function (Builder $query) use ($examId): void {
                $query->select(DB::raw(1))
                    ->from('table_center_exam_attempt AS attempt')
                    ->whereColumn('attempt.masv', 'enrollment.masv')
                    ->where('attempt.exam_id', $examId);
            })
            ->pluck('enrollment.masv');
    }

    /**
     * Get the student exam attempt with its exam title.
     *
     * @param int $attemptId
     *
     * @return object|null
     */
    public function findStudentAttempt(int $attemptId): ?object
    {
        return DB::table('table_center_exam_attempt AS attempt')
            ->join('table_center_exam AS exam', 'exam.id', '=', 'attempt.exam_id')
            ->where('attempt.id', $attemptId)
            ->first([
                'attempt.id',
                'attempt.masv',
                'attempt.status',
                'attempt.participant_type',
                'exam.title',
            ]);
    }

    /**
     * Check whether a student already received the same notification.
     *
     * @param string $masv
     * @param string $title
     * @param string $content
     * @param Carbon|null $since
     *
     * @return bool
     */
    public function studentNotificationExists(string $masv, string $title, string $content, ?Carbon $since = null): bool
    {
        return DB::table('table_center_notification')
            ->where('target', CenterNotificationConstants::TARGET_STUDENT)
            ->where('masv', $masv)
            ->where('title', $title)
            ->where('content', $content)
            ->when($since, fn (Builder $query) => $query->where('created_at', '>=', $since))
            ->exists();
    }
}
