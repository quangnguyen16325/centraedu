<?php

namespace App\Services\Center;

use App\Constants\CenterClassSessionConstants;
use App\Repository\Center\CenterAttendanceRepository;
use App\Repository\Center\CenterZoomRegistrantRepository;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OnlineAttendanceService
{
    public function __construct(
        private readonly CenterAttendanceRepository $attendanceRepository,
        private readonly CenterZoomRegistrantRepository $zoomRegistrantRepository
    ) {
    }

    /**
     * Record one participant joining an online class.
     *
     * @param object $session
     * @param array $participant
     *
     * @return void
     */
    public function recordJoin(object $session, array $participant): void
    {
        if (!Schema::hasTable('table_center_online_attendance_log')) {
            return;
        }

        $masv = $this->resolveStudentCode($session, $participant);
        $identity = $this->participantIdentity($participant);
        $joinedAt = $this->payloadTime($participant['date_time'] ?? $participant['join_time'] ?? null);

        $openLog = $masv
            ? DB::table('table_center_online_attendance_log')
                ->where('online_session_id', $session->id)
                ->where('masv', $masv)
                ->whereNull('left_at')
                ->orderByDesc('id')
                ->first()
            : $this->openAttendanceLogQuery($session, $identity)->first();

        if ($openLog) {
            $this->markSessionStarted($session, $joinedAt);

            return;
        }

        DB::table('table_center_online_attendance_log')->insert([
            'online_session_id' => $session->id,
            'center_lhp_id' => $session->center_lhp_id,
            'masv' => $masv,
            'participant_id' => $identity['id'],
            'participant_email' => $identity['email'],
            'participant_name' => $identity['name'],
            'joined_at' => $joinedAt,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->markSessionStarted($session, $joinedAt);
    }

    /**
     * Record participant leaving and refresh attendance.
     *
     * @param object $session
     * @param array $participant
     *
     * @return void
     */
    public function recordLeave(object $session, array $participant): void
    {
        if (!Schema::hasTable('table_center_online_attendance_log')) {
            return;
        }

        $masv = $this->resolveStudentCode($session, $participant);
        $identity = $this->participantIdentity($participant);
        $leftAt = $this->payloadTime($participant['date_time'] ?? $participant['leave_time'] ?? null);

        if ($masv) {
            $query = DB::table('table_center_online_attendance_log')
                ->where('online_session_id', $session->id)
                ->where('masv', $masv)
                ->whereNull('left_at')
                ->orderByDesc('id');
        } else {
            $query = $this->openAttendanceLogQuery($session, $identity);
        }

        $log = $query->first();

        if (!$log) {
            return;
        }

        $joinedAt = $log->joined_at ? Carbon::parse($log->joined_at) : $leftAt;
        $durationSeconds = max(0, $joinedAt->diffInSeconds($leftAt));

        DB::table('table_center_online_attendance_log')
            ->where('id', $log->id)
            ->update([
                'left_at' => $leftAt,
                'duration_seconds' => $durationSeconds,
                'updated_at' => now(),
            ]);

        if ($log->masv) {
            $this->markAttendanceIfQualified($session, (string)$log->masv);
        }
    }

    /**
     * Finalize all open joins and refresh class attendance.
     *
     * @param object $session
     *
     * @return void
     */
    public function finalizeSession(object $session): void
    {
        if (!Schema::hasTable('table_center_online_attendance_log')) {
            return;
        }

        $endedAt = !empty($session->actual_end_at) ? Carbon::parse($session->actual_end_at) : now();
        $openLogs = DB::table('table_center_online_attendance_log')
            ->where('online_session_id', $session->id)
            ->whereNull('left_at')
            ->get();

        foreach ($openLogs as $log) {
            $joinedAt = $log->joined_at ? Carbon::parse($log->joined_at) : $endedAt;
            $effectiveEndedAt = $endedAt->gte($joinedAt) ? $endedAt : now();
            DB::table('table_center_online_attendance_log')
                ->where('id', $log->id)
                ->update([
                    'left_at' => $effectiveEndedAt,
                    'duration_seconds' => max(0, $joinedAt->diffInSeconds($effectiveEndedAt)),
                    'updated_at' => now(),
                ]);
        }

        $students = DB::table('table_center_online_attendance_log')
            ->where('online_session_id', $session->id)
            ->whereNotNull('masv')
            ->pluck('masv')
            ->unique();

        foreach ($students as $masv) {
            $this->markAttendanceIfQualified($session, (string)$masv);
        }
    }

    /**
     * Mark present when online duration reaches configured threshold.
     *
     * @param object $session
     * @param string $masv
     *
     * @return void
     */
    private function markAttendanceIfQualified(object $session, string $masv): void
    {
        $totalSeconds = (int)DB::table('table_center_online_attendance_log')
            ->where('online_session_id', $session->id)
            ->where('masv', $masv)
            ->sum('duration_seconds');
        $requiredSeconds = $this->requiredAttendanceSeconds($session);

        if ($requiredSeconds <= 0 || $totalSeconds < $requiredSeconds) {
            return;
        }

        $this->attendanceRepository->createAutomaticPresentIfMissing(
            (int)$session->center_lhp_id,
            $masv,
            (string)($session->ngay_hoc ?? $session->ngay),
            'Tự động ghi nhận từ thời lượng học trực tuyến.'
        );
    }

    /**
     * Mark online session as started when a participant joins.
     *
     * @param object $session
     * @param Carbon $joinedAt
     *
     * @return void
     */
    private function markSessionStarted(object $session, Carbon $joinedAt): void
    {
        if (in_array(
            $session->trang_thai ?? null,
            CenterClassSessionConstants::CLOSED_SESSION_STATUSES,
            true
        )) {
            return;
        }

        DB::table('table_center_online_session')
            ->where('id', $session->id)
            ->update([
                'actual_end_at' => null,
                'trang_thai' => 'dang_hoc',
                'updated_at' => now(),
            ]);

        DB::table('table_center_online_session')
            ->where('id', $session->id)
            ->whereNull('actual_start_at')
            ->update([
                'actual_start_at' => $joinedAt,
            ]);
    }

    /**
     * Resolve student code from participant payload.
     *
     * @param object $session
     * @param array $participant
     *
     * @return string|null
     */
    private function resolveStudentCode(object $session, array $participant): ?string
    {
        $registrantId = $participant['registrant_id'] ?? null;
        $participantId = $participant['participant_id'] ?? $participant['id'] ?? $participant['user_id'] ?? null;
        $email = $participant['email'] ?? $participant['user_email'] ?? null;
        $name = trim((string)($participant['user_name'] ?? $participant['participant_name'] ?? $participant['name'] ?? ''));

        if ($registrantId) {
            $studentCode = $this->zoomRegistrantRepository->findActiveStudentCodeByRegistrantId(
                (int)$session->id,
                (int)$session->center_lhp_id,
                (string)$registrantId
            );

            if ($studentCode) {
                return $studentCode;
            }
        }

        $query = DB::table('table_center_sv_lophocphan AS sl')
            ->leftJoin('table_sinhvien AS sv', 'sv.masv', '=', 'sl.masv')
            ->where('sl.center_lhp_id', $session->center_lhp_id)
            ->where('sl.trang_thai', 0);

        if ($email) {
            $byEmail = (clone $query)->where('sv.email', $email)->value('sl.masv');

            if ($byEmail) {
                return (string)$byEmail;
            }
        }

        if ($participantId) {
            $byParticipantId = (clone $query)->where('sl.masv', $participantId)->value('sl.masv');

            if ($byParticipantId) {
                return (string)$byParticipantId;
            }
        }

        if ('' !== $name) {
            $byCode = (clone $query)->where('sl.masv', $name)->value('sl.masv');

            if ($byCode) {
                return (string)$byCode;
            }
        }

        return null;
    }

    /**
     * Get participant identity fields.
     *
     * @param array $participant
     *
     * @return array
     */
    private function participantIdentity(array $participant): array
    {
        return [
            'id' => $participant['participant_uuid']
                ?? $participant['participant_user_id']
                ?? $participant['id']
                ?? $participant['user_id']
                ?? $participant['participant_id']
                ?? $participant['customer_key']
                ?? null,
            'email' => $participant['email'] ?? $participant['user_email'] ?? null,
            'name' => $participant['user_name'] ?? $participant['participant_name'] ?? $participant['name'] ?? null,
        ];
    }

    /**
     * Build query to find an open attendance log.
     *
     * @param object $session
     * @param array $identity
     *
     * @return Builder
     */
    private function openAttendanceLogQuery(object $session, array $identity): Builder
    {
        $query = DB::table('table_center_online_attendance_log')
            ->where('online_session_id', $session->id)
            ->whereNull('left_at')
            ->orderByDesc('id');

        if ($identity['email']) {
            return $query->where('participant_email', $identity['email']);
        }

        if ($identity['id']) {
            return $query->where('participant_id', $identity['id']);
        }

        return $query->where('participant_name', $identity['name']);
    }

    /**
     * Parse payload timestamp.
     *
     * @param string|null $value
     *
     * @return Carbon
     */
    private function payloadTime(?string $value): Carbon
    {
        return $value ? Carbon::parse($value) : Carbon::now();
    }

    /**
     * Calculate required seconds for attendance.
     *
     * @param object $session
     *
     * @return int
     */
    private function requiredAttendanceSeconds(object $session): int
    {
        $class = DB::table('table_center_lophocphan')->where('id', $session->center_lhp_id)->first();
        $config = json_decode((string)($class->cau_hinh_truc_tuyen ?? ''), true) ?: [];
        $threshold = max(1, min(100, (int)($config['attendance_threshold_percent']
            ?? $config['ti_le_diem_danh']
            ?? $config['phan_tram_co_mat']
            ?? $config['min_attendance_percent']
            ?? 70)));
        $sessionSeconds = $this->sessionDurationSeconds($session);

        return (int)ceil($sessionSeconds * $threshold / 100);
    }

    /**
     * Calculate actual or scheduled session duration.
     *
     * @param object $session
     *
     * @return int
     */
    private function sessionDurationSeconds(object $session): int
    {
        if (!empty($session->actual_start_at) && !empty($session->actual_end_at)) {
            return max(0, Carbon::parse($session->actual_start_at)->diffInSeconds(Carbon::parse($session->actual_end_at)));
        }

        if (!empty($session->actual_end_at)) {
            $firstJoinedAt = DB::table('table_center_online_attendance_log')
                ->where('online_session_id', $session->id)
                ->whereNotNull('joined_at')
                ->min('joined_at');

            if ($firstJoinedAt) {
                return max(0, Carbon::parse($firstJoinedAt)->diffInSeconds(Carbon::parse($session->actual_end_at)));
            }
        }

        if (!empty($session->gio_bat_dau) && !empty($session->gio_ket_thuc)) {
            $date = $session->ngay_hoc ?? $session->ngay ?? now()->toDateString();

            return max(0, Carbon::parse($date . ' ' . $session->gio_bat_dau)->diffInSeconds(Carbon::parse($date . ' ' . $session->gio_ket_thuc)));
        }

        return 0;
    }
}
