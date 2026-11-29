<?php

namespace App\Services\Center;

use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\CenterMeetingAccessConstants;
use App\Constants\LiveSessionConstants;
use App\Services\MeetingAccessService;
use Carbon\Carbon;
use Carbon\CarbonInterface;

class LiveSessionCardService
{
    public function __construct(
        private readonly MeetingAccessService $meetingAccessService
    ) {
    }

    /**
     * Build join cards for today's sessions, most relevant first.
     *
     * @param iterable $sessions
     * @param CarbonInterface|null $now
     * @param string $role
     *
     * @return list<array>
     */
    public function buildTodayCards(
        iterable $sessions,
        ?CarbonInterface $now = null,
        string $role = CenterMeetingAccessConstants::ROLE_TEACHER
    ): array {
        $now ??= now();
        $today = $now->toDateString();
        $cards = [];

        foreach ($sessions as $session) {
            if (Carbon::parse((string)$session->ngay_hoc)->toDateString() !== $today) {
                continue;
            }

            $cards[] = $this->buildCard($session, $now, $role);
        }

        usort($cards, static function (array $first, array $second): int {
            $priority = LiveSessionConstants::STATUS_PRIORITY;
            $byStatus = ($priority[$first['status']] ?? 9) <=> ($priority[$second['status']] ?? 9);

            return 0 !== $byStatus ? $byStatus : $first['start_at'] <=> $second['start_at'];
        });

        return $cards;
    }

    /**
     * Build the join card of one session for a teacher or a student.
     *
     * @param object $session
     * @param CarbonInterface|null $now
     * @param string $role
     *
     * @return array
     */
    public function buildCard(
        object $session,
        ?CarbonInterface $now = null,
        string $role = CenterMeetingAccessConstants::ROLE_TEACHER
    ): array {
        $now ??= now();
        $isTeacher = CenterMeetingAccessConstants::ROLE_STUDENT !== $role;
        $date = Carbon::parse((string)$session->ngay_hoc)->toDateString();
        $start = Carbon::parse($date . ' ' . (($session->gio_bat_dau ?? null) ?: '00:00:00'));
        $end = Carbon::parse($date . ' ' . (($session->gio_ket_thuc ?? null) ?: '23:59:59'));
        $isOnline = CenterLearningModeConstants::ONLINE_MODE === (string)($session->learning_mode
            ?? CenterLearningModeConstants::ONLINE_MODE);
        $openAt = $isOnline
            ? $start->copy()->subMinutes(
                $this->meetingAccessService->resolveBufferBefore($session, $role)
            )
            : $start->copy();
        $status = $this->resolveStatus($session, $now, $openAt, $start, $end);
        $platform = (string)(($session->meeting_platform ?? null) ?: ($session->room_type ?? ''));
        $canJoin = $isOnline && in_array($status, LiveSessionConstants::JOINABLE_STATUSES, true);

        return [
            'id' => (int)$session->id,
            'class_id' => (int)$session->center_lhp_id,
            'class_name' => (string)($session->ten_lop ?? ''),
            'title' => trim((string)($session->noi_dung_giang ?? '')) ?: 'Buổi học',
            'time_label' => $start->format('H:i') . ' – ' . $end->format('H:i'),
            'open_time_label' => $openAt->format('H:i'),
            'is_online' => $isOnline,
            'platform_label' => $isOnline
                ? ('' !== $platform ? MeetingAccessService::getPlatformInfo($platform)['label'] : 'Trực tuyến')
                : 'Trực tiếp',
            'room' => (string)($session->phong ?? $session->phong_lop ?? ''),
            'status' => $status,
            'status_label' => LiveSessionConstants::STATUS_LABELS[$status],
            'is_final' => !in_array($status, LiveSessionConstants::ACTIVE_STATUSES, true),
            'open_at' => $openAt->toIso8601String(),
            'start_at' => $start->toIso8601String(),
            'end_at' => $end->toIso8601String(),
            'join_url' => $canJoin ? $this->joinUrl((int)$session->id, $isTeacher) : null,
            'class_url' => $isTeacher
                ? route('center.gv.lophoc.detail', ['id' => (int)$session->center_lhp_id])
                : $this->studentBasePath() . '/lop-hoc/' . (int)$session->center_lhp_id,
        ];
    }

    /**
     * Build the join URL; the target route still checks access on the server.
     *
     * @param int $sessionId
     * @param bool $isTeacher
     *
     * @return string
     */
    private function joinUrl(int $sessionId, bool $isTeacher): string
    {
        return $isTeacher
            ? route('center.gv.lophoc_online.join', ['sessionId' => $sessionId])
            : route('center.meet', ['sessionId' => $sessionId], false);
    }

    /**
     * Resolve the student portal base path for the current site.
     *
     * @return string
     */
    private function studentBasePath(): string
    {
        return config('app.is_center') ? '/hoc-vien' : '/sv/center';
    }

    /**
     * Resolve the display status of a session at a given time.
     *
     * @param object $session
     * @param CarbonInterface $now
     * @param CarbonInterface $openAt
     * @param CarbonInterface $start
     * @param CarbonInterface $end
     *
     * @return string
     */
    private function resolveStatus(
        object $session,
        CarbonInterface $now,
        CarbonInterface $openAt,
        CarbonInterface $start,
        CarbonInterface $end
    ): string {
        if (!empty($session->is_leave)
            || !empty($session->teacher_leave_approved)
            || !empty($session->is_teacher_leave)) {
            return LiveSessionConstants::STATUS_LEAVE;
        }

        if (in_array($session->trang_thai ?? null, [
            CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
            CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
            CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
        ], true)) {
            return LiveSessionConstants::STATUS_CANCELLED;
        }

        if ($now->gt($end) || in_array($session->trang_thai ?? null, [
            CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
            CenterClassSessionConstants::SESSION_STATUS_COMPLETED_LEGACY,
            CenterClassSessionConstants::SESSION_STATUS_ENDED_LEGACY,
        ], true)) {
            return LiveSessionConstants::STATUS_ENDED;
        }

        if ($now->gte($start)) {
            return LiveSessionConstants::STATUS_LIVE;
        }

        return $now->gte($openAt)
            ? LiveSessionConstants::STATUS_OPEN
            : LiveSessionConstants::STATUS_UPCOMING;
    }
}
