<?php

namespace App\Services;

use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterMeetingAccessConstants;
use App\Constants\MeetingPlatformConstants;
use Carbon\Carbon;

class MeetingAccessService
{
    /**
     * Buffer time in minutes before the session opens.
     */
    public const STUDENT_BUFFER_BEFORE = 10;

    public const TEACHER_BUFFER_BEFORE = 15;

    public function __construct(
        private readonly JitsiService $jitsiService
    ) {
    }

    /**
     * Check if a session's meeting link is currently accessible.
     *
     * @param object $session
     * @param string $role
     *
     * @return bool
     */
    public function isAccessible(
        object $session,
        string $role = CenterMeetingAccessConstants::ROLE_STUDENT
    ): bool {
        if ($this->isClosedStatus($session)) {
            return false;
        }

        $now = now();
        $dateField = $session->ngay ?? $session->ngay_hoc ?? now()->toDateString();
        $sessionDate = Carbon::parse($dateField);
        $bufferBefore = $this->resolveBufferBefore($session, $role);

        if (!empty($session->gio_bat_dau)) {
            $start = Carbon::parse($dateField . ' ' . $session->gio_bat_dau);
            $openTime = $start->copy()->subMinutes($bufferBefore);
        } else {
            $openTime = $sessionDate->copy()->startOfDay();
        }

        if (!empty($session->gio_ket_thuc)) {
            $end = Carbon::parse($dateField . ' ' . $session->gio_ket_thuc);
            $closeTime = $end->copy();
        } else {
            $closeTime = $sessionDate->copy()->endOfDay();
        }

        return $now->between($openTime, $closeTime);
    }

    /**
     * Check whether a session's meeting link is closed.
     *
     * @param object $session
     *
     * @return bool
     */
    public function isClosed(object $session): bool
    {
        if ($this->isClosedStatus($session)) {
            return true;
        }

        $dateField = $session->ngay ?? $session->ngay_hoc ?? now()->toDateString();

        if (empty($session->gio_ket_thuc)) {
            return now()->gt(Carbon::parse($dateField)->endOfDay());
        }

        return now()->gt(Carbon::parse($dateField . ' ' . $session->gio_ket_thuc));
    }

    /**
     * Get access status info for display.
     *
     * @param object $session
     * @param string $role
     *
     * @return array
     */
    public function getAccessStatus(
        object $session,
        string $role = CenterMeetingAccessConstants::ROLE_STUDENT
    ): array {
        if ($this->isClosedStatus($session)) {
            return [
                'accessible' => false,
                'status' => 'closed',
                'message' => 'Buổi học đã kết thúc',
            ];
        }

        $now = now();
        $dateField = $session->ngay ?? $session->ngay_hoc ?? now()->toDateString();
        $sessionDate = Carbon::parse($dateField);
        $bufferBefore = $this->resolveBufferBefore($session, $role);

        if (!empty($session->gio_bat_dau)) {
            $start = Carbon::parse($dateField . ' ' . $session->gio_bat_dau);
            $openTime = $start->copy()->subMinutes($bufferBefore);
        } else {
            $start = $sessionDate->copy()->startOfDay();
            $openTime = $start->copy();
        }

        if (!empty($session->gio_ket_thuc)) {
            $end = Carbon::parse($dateField . ' ' . $session->gio_ket_thuc);
            $closeTime = $end->copy();
        } else {
            $end = $sessionDate->copy()->endOfDay();
            $closeTime = $end->copy();
        }

        if ($now->lt($openTime)) {
            $minutesUntilOpen = (int)ceil($now->diffInMinutes($openTime));

            if ($minutesUntilOpen >= 60) {
                $remainingMinutes = $minutesUntilOpen % 60;
                $msg = 'Mở sau ' . intdiv($minutesUntilOpen, 60) . ' giờ'
                    . ($remainingMinutes > 0 ? ' ' . $remainingMinutes . ' phút' : '');
            } else {
                $msg = 'Mở sau ' . $minutesUntilOpen . ' phút';
            }

            return [
                'accessible' => false,
                'status' => 'upcoming',
                'message' => $msg,
                'opens_in_minutes' => $minutesUntilOpen,
                'opens_at' => $openTime->toIso8601String(),
                'server_time' => $now->toIso8601String(),
            ];
        }

        if ($now->gt($closeTime)) {
            return [
                'accessible' => false,
                'status' => 'closed',
                'message' => 'Buổi học đã kết thúc',
                'closed_since_minutes' => $closeTime->diffInMinutes($now),
            ];
        }

        $isInSession = $now->between($start, $end);

        return [
            'accessible' => true,
            'status' => $isInSession ? 'live' : 'open',
            'message' => $isInSession ? '🔴 Đang diễn ra' : 'Phòng đã mở',
        ];
    }

    /**
     * Get the meeting URL for a session based on platform config.
     *
     * @param object $session
     * @param object|null $config
     * @param bool $isAdmin
     * @param string|null $role
     *
     * @return string|null
     */
    public function getMeetingUrl(
        object $session,
        ?object $config = null,
        bool $isAdmin = false,
        ?string $role = null
    ): ?string {
        $role ??= $isAdmin
            ? CenterMeetingAccessConstants::ROLE_TEACHER
            : CenterMeetingAccessConstants::ROLE_STUDENT;

        if (!$this->isAccessible($session, $role)) {
            return null;
        }

        $platform = $this->resolvePlatform($session, $config);

        $url = $session->link_meeting ?? $session->meeting_url ?? null;
        $sessionId = (int)data_get($session, 'id');

        $internalRoute = route('center.meet', ['sessionId' => $sessionId], false);
        $internalUrl = $url ? $internalRoute : null;

        return match ($platform) {
            MeetingPlatformConstants::WEBRTC => route('ad.center.classroom.join', $sessionId),
            MeetingPlatformConstants::ZOOM => $internalRoute,
            MeetingPlatformConstants::GOOGLE_MEET => ($session->google_meet_link ?? $url) ? route('center.meet', ['sessionId' => $sessionId], false) : null,
            MeetingPlatformConstants::JITSI => $this->buildJitsiUrl($session),
            MeetingPlatformConstants::BBB => $internalRoute,
            MeetingPlatformConstants::EXTERNAL => $internalUrl,
            default => $internalUrl,
        };
    }

    /**
     * Get the platform label and icon for display.
     *
     * @param string $platform
     *
     * @return array{label: string, icon: string, color: string, bg: string}
     */
    public static function getPlatformInfo(string $platform): array
    {
        return match ($platform) {
            MeetingPlatformConstants::WEBRTC => ['label' => MeetingPlatformConstants::LABEL_WEBRTC, 'icon' => 'fa-video-camera', 'color' => '#6366f1', 'bg' => '#eef2ff'],
            MeetingPlatformConstants::ZOOM => ['label' => MeetingPlatformConstants::LABEL_ZOOM, 'icon' => 'fa-video-camera', 'color' => '#2D8CFF', 'bg' => '#e8f4ff'],
            MeetingPlatformConstants::GOOGLE_MEET => ['label' => MeetingPlatformConstants::LABEL_GOOGLE_MEET, 'icon' => 'fa-google', 'color' => '#00897B', 'bg' => '#e0f2f1'],
            MeetingPlatformConstants::JITSI => ['label' => MeetingPlatformConstants::LABEL_JITSI, 'icon' => 'fa-graduation-cap', 'color' => '#1976d2', 'bg' => '#e3f2fd'],
            MeetingPlatformConstants::BBB => ['label' => MeetingPlatformConstants::LABEL_BBB, 'icon' => 'fa-desktop', 'color' => '#283593', 'bg' => '#e8eaf6'],
            MeetingPlatformConstants::LINK => ['label' => MeetingPlatformConstants::LABEL_LINK, 'icon' => 'fa-link', 'color' => '#2563eb', 'bg' => '#dbeafe'],
            MeetingPlatformConstants::EXTERNAL => ['label' => MeetingPlatformConstants::LABEL_EXTERNAL, 'icon' => 'fa-external-link', 'color' => '#64748b', 'bg' => '#f1f5f9'],
            default => ['label' => MeetingPlatformConstants::LABEL_DEFAULT, 'icon' => 'fa-globe', 'color' => '#64748b', 'bg' => '#f1f5f9'],
        };
    }

    /**
     * Build meeting data for a session view.
     *
     * @param object $session
     * @param string $role
     * @param object|null $config
     * @param bool $isAdmin
     * @param string|null $classroomRoute
     *
     * @return array{
     *     access: array<string, bool|float|int|string>,
     *     has_meeting_link: bool,
     *     is_closed: bool,
     *     join_url: string|null,
     *     platform: string,
     *     platform_info: array{label: string, icon: string, color: string, bg: string}
     * }
     */
    public function getSessionViewData(
        object $session,
        string $role = CenterMeetingAccessConstants::ROLE_STUDENT,
        ?object $config = null,
        bool $isAdmin = false,
        ?string $classroomRoute = null
    ): array {
        $platform = $this->resolvePlatform($session, $config);
        $access = $this->getAccessStatus($session, $role);
        $isClosed = $this->isClosed($session);
        $joinUrl = null;

        if ($access['accessible'] && !$isClosed) {
            if ($classroomRoute && in_array($platform, [
                MeetingPlatformConstants::WEBRTC,
                MeetingPlatformConstants::JITSI,
            ], true)) {
                $joinUrl = route($classroomRoute, ['sessionId' => (int)data_get($session, 'id')]);
            } else {
                $joinUrl = $this->getMeetingUrl($session, $config, $isAdmin, $role);
            }
        }

        return [
            'access' => $access,
            'has_meeting_link' => null !== $joinUrl,
            'is_closed' => $isClosed,
            'join_url' => $joinUrl,
            'platform' => $platform,
            'platform_info' => self::getPlatformInfo($platform),
        ];
    }

    /**
     * Resolve minutes before start time by role.
     *
     * @param object $session
     * @param string $role
     *
     * @return int
     */
    public function resolveBufferBefore(object $session, string $role): int
    {
        $isTeacher = in_array($role, CenterMeetingAccessConstants::MANAGER_ROLES, true);
        $default = $isTeacher
            ? self::TEACHER_BUFFER_BEFORE
            : self::STUDENT_BUFFER_BEFORE;
        $config = json_decode((string)($session->cau_hinh_truc_tuyen ?? ''), true);

        if (!is_array($config)) {
            return $default;
        }

        $key = $isTeacher
            ? 'gv_vao_truoc'
            : 'sv_vao_truoc';
        $minutes = $config[$key] ?? null;

        return is_numeric($minutes) ? max(0, (int)$minutes) : $default;
    }

    /**
     * Build a JWT-authenticated Jitsi Meet URL for a session.
     *
     * @param object $session
     *
     * @return string|null
     */
    private function buildJitsiUrl(object $session): ?string
    {
        if (!$this->jitsiService->isConfigured()) {
            return null;
        }

        $classId = $session->center_lhp_id ?? 0;
        $sessionId = $session->id ?? null;
        $userEmail = session()->get('email') ?? session()->get('emailtrungtam') ?? 'guest';
        $userName = session()->get('ten') ?? session()->get('ho_ten') ?? $userEmail;
        $isTeacher = null !== session()->get('emailtrungtam');

        $joinInfo = $this->jitsiService->getJoinInfo(
            $classId,
            $sessionId,
            $userEmail,
            $userName,
            $isTeacher
        );

        return $joinInfo['url'];
    }

    /**
     * Resolve the effective meeting platform.
     *
     * @param object $session
     * @param object|null $config
     *
     * @return string
     */
    private function resolvePlatform(object $session, ?object $config = null): string
    {
        $platform = trim((string)($session->meeting_platform ?? ''));

        if ('' !== $platform) {
            return $platform;
        }

        return trim((string)(
            $config->room_type
            ?? $session->room_type
            ?? MeetingPlatformConstants::EXTERNAL
        ));
    }

    /**
     * Check whether session status means the meeting is closed.
     *
     * @param object $session
     *
     * @return bool
     */
    private function isClosedStatus(object $session): bool
    {
        return in_array(
            $session->trang_thai ?? null,
            CenterClassSessionConstants::CLOSED_SESSION_STATUSES,
            true
        );
    }
}
