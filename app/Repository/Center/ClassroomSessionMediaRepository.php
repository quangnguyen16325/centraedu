<?php

namespace App\Repository\Center;

use Illuminate\Support\Facades\DB;

class ClassroomSessionMediaRepository
{
    /**
     * Find the next upcoming online session for a class.
     *
     * @param int $classId
     * @param string $todayDate
     *
     * @return object|null
     */
    public function findUpcomingSessionForClass(int $classId, string $todayDate): ?object
    {
        return DB::table('table_center_online_session')
            ->where('center_lhp_id', $classId)
            ->where('ngay_hoc', '>=', $todayDate)
            ->orderBy('ngay_hoc')
            ->orderBy('gio_bat_dau')
            ->first();
    }

    /**
     * Find an active recording for a class.
     *
     * @param int $classId
     *
     * @return object|null
     */
    public function findActiveRecordingByClassId(int $classId): ?object
    {
        return DB::table('table_center_classroom_recordings')
            ->where('center_lhp_id', $classId)
            ->where('status', 'recording')
            ->first();
    }

    /**
     * Find teacher profile information by email.
     *
     * @param string $email
     *
     * @return object|null
     */
    public function findTeacherByEmail(string $email): ?object
    {
        return DB::table('table_giangvien')
            ->where('email', $email)
            ->first();
    }
}
