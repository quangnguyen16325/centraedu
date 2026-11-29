<?php

namespace App\Repository\Center;

use App\Constants\ZoomMeetingConstants;
use Closure;
use Illuminate\Support\Facades\DB;

class CenterZoomRegistrantRepository
{
    /**
     * Run registrant work in a database transaction.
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
     * Find and lock a student registrant row.
     *
     * @param int $sessionId
     * @param string $masv
     *
     * @return object|null
     */
    public function findForUpdate(int $sessionId, string $masv): ?object
    {
        return DB::table('table_center_zoom_registrants')
            ->where('online_session_id', $sessionId)
            ->where('masv', $masv)
            ->lockForUpdate()
            ->first();
    }

    /**
     * Create or update a student registrant row.
     *
     * @param int $sessionId
     * @param string $masv
     * @param array $data
     *
     * @return bool
     */
    public function upsert(int $sessionId, string $masv, array $data): bool
    {
        return DB::table('table_center_zoom_registrants')->updateOrInsert(
            [
                'online_session_id' => $sessionId,
                'masv' => $masv,
            ],
            $data
        );
    }

    /**
     * Update a registrant row by identifier.
     *
     * @param int $id
     * @param array $data
     *
     * @return bool
     */
    public function updateById(int $id, array $data): bool
    {
        return DB::table('table_center_zoom_registrants')
            ->where('id', $id)
            ->update($data) > 0;
    }

    /**
     * Update a student registrant row.
     *
     * @param int $sessionId
     * @param string $masv
     * @param array $data
     *
     * @return bool
     */
    public function updateByStudent(int $sessionId, string $masv, array $data): bool
    {
        return DB::table('table_center_zoom_registrants')
            ->where('online_session_id', $sessionId)
            ->where('masv', $masv)
            ->update($data) > 0;
    }

    /**
     * Find a student identity for Zoom registration.
     *
     * @param string $masv
     *
     * @return object|null
     */
    public function findStudent(string $masv): ?object
    {
        return DB::table('table_sinhvien')
            ->where('masv', $masv)
            ->first(['masv', 'email', 'hodem', 'ten']);
    }

    /**
     * Find an active student by the Zoom registrant identifier.
     *
     * @param int $sessionId
     * @param int $classId
     * @param string $registrantId
     *
     * @return string|null
     */
    public function findActiveStudentCodeByRegistrantId(
        int $sessionId,
        int $classId,
        string $registrantId
    ): ?string {
        $studentCode = DB::table('table_center_zoom_registrants AS registrant')
            ->join('table_center_sv_lophocphan AS enrollment', function ($join) use ($classId) {
                $join->on('enrollment.masv', '=', 'registrant.masv')
                    ->where('enrollment.center_lhp_id', $classId)
                    ->where('enrollment.trang_thai', ZoomMeetingConstants::ACTIVE_ENROLLMENT_STATUS);
            })
            ->where('registrant.online_session_id', $sessionId)
            ->where('registrant.registrant_id', $registrantId)
            ->value('registrant.masv');

        return $studentCode ? (string)$studentCode : null;
    }
}
