<?php

namespace App\Repository\Center;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OnlineSessionPresenceRepository
{
    /**
     * Read the session without changing its schedule or access state.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findSession(int $id): ?object
    {
        return DB::table('table_center_online_session AS s')
            ->join('table_center_lophocphan AS c', 'c.id', '=', 's.center_lhp_id')
            ->where('s.id', $id)->whereNull('s.deleted_at')->whereNull('c.deleted_at')
            ->first(['s.id', 's.center_lhp_id', 's.meeting_platform', 's.ngay_hoc', 's.gio_bat_dau', 's.gio_ket_thuc', 's.trang_thai', 'c.id_gv', 'c.id_gv2', 'c.gv_chinh_json', 'c.gv_phu_json']);
    }

    /**
     * Read assigned identities for classifying provider participants.
     *
     * @param object $session
     *
     * @return array
     */
    public function identities(object $session): array
    {
        $teacherIds = array_filter(array_merge([(int)$session->id_gv, (int)$session->id_gv2], json_decode($session->gv_chinh_json ?: '[]', true) ?: [], json_decode($session->gv_phu_json ?: '[]', true) ?: []));
        $teachers = DB::table('table_giangvien')->whereIn('id', $teacherIds)->pluck('email');
        $students = DB::table('table_center_sv_lophocphan AS e')
            ->join('table_sinhvien AS s', 's.masv', '=', 'e.masv')
            ->where('e.center_lhp_id', $session->center_lhp_id)->where('e.trang_thai', 0)
            ->get(['s.masv', 's.email']);

        return [
            'teachers' => $teachers->map(static fn ($email) => strtolower(trim((string)$email)))->filter()->all(),
            'students' => $students->flatMap(static fn ($student) => [$student->masv, $student->email])->map(static fn ($value) => strtolower(trim((string)$value)))->filter()->all(),
        ];
    }

    /**
     * Read the latest Zoom join and leave events already received by the LMS.
     *
     * @param int $sessionId
     *
     * @return Collection
     */
    public function zoomEvents(int $sessionId): Collection
    {
        return DB::table('table_center_online_attendance_log')->where('online_session_id', $sessionId)
            ->get(['masv', 'participant_id', 'participant_email', 'left_at', 'updated_at']);
    }
}
