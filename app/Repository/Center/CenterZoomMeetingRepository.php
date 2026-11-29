<?php

namespace App\Repository\Center;

use App\Constants\MeetingPlatformConstants;
use App\Constants\ZoomMeetingConstants;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CenterZoomMeetingRepository
{
    /**
     * Find one online session with class display data.
     *
     * @param int $sessionId
     *
     * @return object|null
     */
    public function findSessionWithClass(int $sessionId): ?object
    {
        return DB::table('table_center_online_session AS session')
            ->leftJoin('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_classroom_config AS config', 'session.center_lhp_id', '=', 'config.center_lhp_id')
            ->where('session.id', $sessionId)
            ->select($this->sessionMeetingFields())
            ->first();
    }

    /**
     * Get future Zoom meetings that require an invitee refresh.
     *
     * @param int $lhpId
     *
     * @return Collection
     */
    public function getSyncableMeetings(int $lhpId): Collection
    {
        return DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_classroom_config AS config', 'session.center_lhp_id', '=', 'config.center_lhp_id')
            ->where('session.center_lhp_id', $lhpId)
            ->whereRaw("COALESCE(NULLIF(TRIM(session.meeting_platform), ''), config.room_type) = ?", [MeetingPlatformConstants::ZOOM])
            ->whereNotNull('session.zoom_meeting_id')
            ->where('session.ngay_hoc', '>=', now()->toDateString())
            ->where(function ($query) {
                $query->whereNull('session.trang_thai')
                    ->orWhereNotIn('session.trang_thai', ZoomMeetingConstants::INACTIVE_SESSION_STATUSES);
            })
            ->get([
                'session.zoom_meeting_id',
                'session.zoom_account_id',
                'class.cau_hinh_truc_tuyen',
            ]);
    }

    /**
     * Get class teacher identifiers used to build invitees.
     *
     * @param int $lhpId
     *
     * @return object|null
     */
    public function getClassTeachers(int $lhpId): ?object
    {
        return DB::table('table_center_lophocphan')
            ->where('id', $lhpId)
            ->first(['id_gv', 'id_gv2', 'gv_chinh_json', 'gv_phu_json']);
    }

    /**
     * Get teacher emails by identifiers.
     *
     * @param array $teacherIds
     *
     * @return array
     */
    public function getTeacherEmails(array $teacherIds): array
    {
        if (empty($teacherIds)) {
            return [];
        }

        return DB::table('table_giangvien')
            ->whereIn('id', $teacherIds)
            ->pluck('email')
            ->toArray();
    }

    /**
     * Get active student emails for a class.
     *
     * @param int $lhpId
     *
     * @return array
     */
    public function getStudentEmails(int $lhpId): array
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_sinhvien AS student', 'enrollment.masv', '=', 'student.masv')
            ->where('enrollment.center_lhp_id', $lhpId)
            ->where('enrollment.trang_thai', ZoomMeetingConstants::ACTIVE_ENROLLMENT_STATUS)
            ->pluck('student.email')
            ->toArray();
    }

    /**
     * Check whether a class enables automatic recording.
     *
     * @param int $lhpId
     *
     * @return bool
     */
    public function isAutoRecordingEnabled(int $lhpId): bool
    {
        return (bool)DB::table('table_center_classroom_config')
            ->where('center_lhp_id', $lhpId)
            ->value('auto_record');
    }

    /**
     * Check whether a Zoom account has a session conflict.
     *
     * @param int $accountId
     * @param string $date
     * @param string $startTime
     * @param string $endTime
     * @param int|null $excludeSessionId
     *
     * @return bool
     */
    public function accountHasConflict(
        int $accountId,
        string $date,
        string $startTime,
        string $endTime,
        ?int $excludeSessionId = null
    ): bool {
        $query = DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->where('session.zoom_account_id', $accountId)
            ->where('session.ngay_hoc', $date)
            ->whereNull('class.deleted_at')
            ->where(function ($query) {
                $query->whereNull('session.trang_thai')
                    ->orWhereNotIn('session.trang_thai', ZoomMeetingConstants::INACTIVE_SESSION_STATUSES);
            })
            ->where(function ($query) use ($startTime, $endTime) {
                $query->where('session.gio_bat_dau', '<', $endTime)
                    ->where('session.gio_ket_thuc', '>', $startTime);
            });

        if ($excludeSessionId) {
            $query->where('session.id', '!=', $excludeSessionId);
        }

        return $query->exists();
    }

    /**
     * Update the Zoom meeting assigned to a session.
     *
     * @param int $sessionId
     * @param string $meetingUrl
     * @param string $meetingId
     * @param string|null $meetingUuid
     * @param string $recordingMode
     * @param int|null $accountId
     *
     * @return bool
     */
    public function updateSessionMeeting(
        int $sessionId,
        string $meetingUrl,
        string $meetingId,
        ?string $meetingUuid,
        string $recordingMode,
        ?int $accountId
    ): bool {
        return DB::table('table_center_online_session')
            ->where('id', $sessionId)
            ->update([
                'meeting_url' => $meetingUrl,
                'zoom_meeting_id' => $meetingId,
                'zoom_meeting_uuid' => $meetingUuid,
                'zoom_account_id' => $accountId,
                'recording_mode' => $recordingMode,
                'updated_at' => now(),
            ]) > 0;
    }

    /**
     * Replace a session meeting only when its current meeting is unchanged.
     *
     * @param int $sessionId
     * @param string $currentMeetingId
     * @param int $currentAccountId
     * @param string $meetingUrl
     * @param string $meetingId
     * @param string|null $meetingUuid
     * @param string $recordingMode
     * @param int $accountId
     *
     * @return bool
     */
    public function replaceSessionMeetingIfCurrent(
        int $sessionId,
        string $currentMeetingId,
        int $currentAccountId,
        string $meetingUrl,
        string $meetingId,
        ?string $meetingUuid,
        string $recordingMode,
        int $accountId
    ): bool {
        return DB::table('table_center_online_session')
            ->where('id', $sessionId)
            ->where('zoom_meeting_id', $currentMeetingId)
            ->where('zoom_account_id', $currentAccountId)
            ->update([
                'meeting_url' => $meetingUrl,
                'zoom_meeting_id' => $meetingId,
                'zoom_meeting_uuid' => $meetingUuid,
                'zoom_account_id' => $accountId,
                'recording_mode' => $recordingMode,
                'updated_at' => now(),
            ]) > 0;
    }

    /**
     * Get class sessions with missing Zoom meetings.
     *
     * @param int $lhpId
     *
     * @return Collection
     */
    public function getSessionsMissingMeeting(int $lhpId): Collection
    {
        return DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_classroom_config AS config', 'session.center_lhp_id', '=', 'config.center_lhp_id')
            ->where('session.center_lhp_id', $lhpId)
            ->whereNull('class.deleted_at')
            ->whereRaw("COALESCE(NULLIF(TRIM(session.meeting_platform), ''), config.room_type) = ?", [MeetingPlatformConstants::ZOOM])
            ->where(function ($query) {
                $query->whereNull('session.meeting_url')
                    ->orWhere('session.meeting_url', '')
                    ->orWhereNull('session.zoom_meeting_id')
                    ->orWhere('session.zoom_meeting_id', '');
            })
            ->where(function ($query) {
                $query->whereNull('session.trang_thai')
                    ->orWhereNotIn('session.trang_thai', ZoomMeetingConstants::INACTIVE_SESSION_STATUSES);
            })
            ->select($this->sessionMeetingFields())
            ->orderBy('session.ngay_hoc')
            ->orderBy('session.gio_bat_dau')
            ->get();
    }

    /**
     * Get today's sessions that are missing Zoom links.
     *
     * @param string $date
     * @param string $currentTime
     *
     * @return Collection
     */
    public function getScheduledSessionsMissingMeeting(string $date, string $currentTime): Collection
    {
        return DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_classroom_config AS config', 'session.center_lhp_id', '=', 'config.center_lhp_id')
            ->where('session.ngay_hoc', $date)
            ->where('session.gio_ket_thuc', '>=', $currentTime)
            ->where(function ($query) {
                $query->whereNull('session.meeting_url')
                    ->orWhere('session.meeting_url', '');
            })
            ->where(function ($query) {
                $query->whereNull('session.trang_thai')
                    ->orWhere('session.trang_thai', ZoomMeetingConstants::SESSION_STATUS_PENDING);
            })
            ->whereRaw("COALESCE(NULLIF(TRIM(session.meeting_platform), ''), config.room_type) = ?", [MeetingPlatformConstants::ZOOM])
            ->select($this->sessionMeetingFields())
            ->get();
    }

    /**
     * Get the selected fields for a session meeting.
     *
     * @return array
     */
    private function sessionMeetingFields(): array
    {
        return [
            'session.id',
            'session.center_lhp_id',
            'session.ngay_hoc',
            'session.gio_bat_dau',
            'session.gio_ket_thuc',
            'session.meeting_url',
            'session.zoom_meeting_id',
            'session.zoom_meeting_uuid',
            'session.zoom_account_id',
            'session.recording_mode',
            'session.meeting_platform',
            'session.trang_thai',
            'class.ten_lop',
            'class.ma_lop',
            'class.cau_hinh_truc_tuyen',
            'class.deleted_at AS class_deleted_at',
            'config.auto_record',
            'config.room_type',
        ];
    }
}
