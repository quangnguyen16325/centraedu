<?php

namespace App\Handler\Center;

use App\Constants\CenterMeetingAccessConstants;
use App\Constants\MeetingPlatformConstants;
use App\Repository\Center\CenterOnlineSessionRepository;
use App\Repository\Center\ZoomAccountRepository;
use App\Services\BbbPrejoinService;
use App\Services\BbbService;
use App\Services\Center\CenterZoomRegistrantService;
use App\Services\Center\OnlineAttendanceService;
use App\Services\MeetingAccessService;
use App\Services\ZoomService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use stdClass;
use Throwable;

class MeetHandler
{
    public function __construct(
        private readonly CenterOnlineSessionRepository $onlineSessionRepository,
        private readonly ZoomAccountRepository $zoomAccountRepository,
        private readonly MeetingAccessService $meetingAccessService,
        private readonly BbbService $bbbService,
        private readonly BbbPrejoinService $prejoinService,
        private readonly ZoomService $zoomService,
        private readonly OnlineAttendanceService $onlineAttendanceService,
        private readonly CenterZoomRegistrantService $zoomRegistrantService
    ) {
    }

    /**
     * Resolve meeting access and redirect.
     *
     * @param int $sessionId
     *
     * @return RedirectResponse
     */
    public function redirect(int $sessionId): RedirectResponse
    {
        $session = $this->onlineSessionRepository->findWithClass($sessionId);

        if (!$session) {
            abort(404);
        }

        $actor = $this->resolveActor($session);

        if (!$actor) {
            abort(403, 'Bạn không có quyền vào buổi học này.');
        }

        $role = $actor['role'];

        $isManager = in_array($role, [
            CenterMeetingAccessConstants::ROLE_ADMIN,
            CenterMeetingAccessConstants::ROLE_TEACHER,
        ], true);

        if (!$this->meetingAccessService->isAccessible($session, $role)) {
            return back()->with('flash_error', 'Chưa đến thời gian vào lớp hoặc buổi học đã đóng.');
        }

        if (
            MeetingPlatformConstants::ZOOM === $this->resolvePlatform($session)
            && empty($session->meeting_url)
            && empty($session->link_meeting)
            && ($isManager || $this->meetingAccessService->isAccessible($session, $role))
        ) {
            $session = $this->generateZoomLinkOnDemand($session);
        }

        $platform = $this->resolvePlatform($session);

        if (MeetingPlatformConstants::BBB === $platform) {
            if (!$this->bbbService->isConfigured()) {
                return back()->with(
                    'flash_error',
                    MeetingPlatformConstants::LABEL_BBB . ' chưa được cấu hình.'
                );
            }

            try {
                return redirect()->away($this->prejoinService->issue($session, $actor));
            } catch (Throwable) {
                return back()->with(
                    'flash_error',
                    'Không thể mở trang kiểm tra thiết bị. Vui lòng thử lại.'
                );
            }
        }

        $access = $this->resolveMeetingAccess($session, $actor);
        $url = $access['url'] ?? null;

        if (!$url) {
            return back()->with('flash_error', $access['error'] ?? 'Buổi học chưa có link phòng học.');
        }

        if (
            CenterMeetingAccessConstants::ROLE_TEACHER === $role
            && MeetingPlatformConstants::BBB !== $platform
        ) {
            $this->onlineSessionRepository->markTeacherJoined($sessionId);

            if (MeetingPlatformConstants::ZOOM !== $platform) {
                $this->onlineAttendanceService->recordJoin($session, [
                    'participant_id' => $actor['id'],
                    'email' => '' !== $actor['email'] ? $actor['email'] : null,
                    'user_name' => $actor['name'],
                ]);
            }
        }

        if (
            CenterMeetingAccessConstants::ROLE_STUDENT === $role
            && !in_array($platform, [MeetingPlatformConstants::ZOOM, MeetingPlatformConstants::BBB], true)
        ) {
            $this->recordStudentJoined($session, $actor);
        }

        return redirect()->away($url);
    }

    /**
     * Redirect a participant to their portal after a meeting.
     *
     * @return RedirectResponse
     */
    public function redirectAfterMeeting(): RedirectResponse
    {
        if (session('emailtrungtam') || session('emailadmin')) {
            return redirect()->route('ad.center.online.schedule');
        }

        if (session('is_center_gv')) {
            return redirect()->route('center.gv.dashboard');
        }

        if (session('is_center_sv')) {
            return redirect()->route('center.hv.dashboard');
        }

        return redirect('/');
    }

    /**
     * Resolve the authorized actor for a session.
     *
     * @param stdClass $session
     *
     * @return array{role: string, id: string, name: string, email: string}|null
     */
    private function resolveActor(object $session): ?array
    {
        if (session('emailtrungtam') || session('emailadmin')) {
            $email = (string)(session('emailtrungtam') ?: session('emailadmin'));
            $name = trim((string)(session('ho_ten') ?: session('ten') ?: $email));

            return $this->actor(CenterMeetingAccessConstants::ROLE_ADMIN, $email, $name, $email);
        }

        if (session('is_center_gv') && session('emailgv')) {
            $teacher = $this->onlineSessionRepository->findAssignedTeacher(
                (string)session('emailgv'),
                (int)$session->center_lhp_id
            );

            if ($teacher) {
                $name = trim(
                    ($teacher->chucdanh ?? '') . ' '
                    . ($teacher->hodem ?? '') . ' '
                    . ($teacher->ten ?? '')
                );

                return $this->actor(
                    CenterMeetingAccessConstants::ROLE_TEACHER,
                    (string)$teacher->email,
                    '' !== $name ? $name : (string)$teacher->email,
                    (string)$teacher->email
                );
            }
        }

        if (session('is_center_sv') && session('masv')) {
            $student = $this->onlineSessionRepository->findEnrolledStudent(
                (string)session('masv'),
                (int)$session->center_lhp_id
            );

            if ($student) {
                $name = trim(($student->hodem ?? '') . ' ' . ($student->ten ?? ''));

                return $this->actor(
                    CenterMeetingAccessConstants::ROLE_STUDENT,
                    (string)$student->masv,
                    '' !== $name ? $name : (string)$student->masv,
                    (string)($student->email ?? '')
                );
            }
        }

        return null;
    }

    /**
     * Resolve meeting access for the selected platform.
     *
     * @param stdClass $session
     * @param array{role: string, id: string, name: string, email: string} $actor
     *
     * @return array<string, mixed>
     */
    private function resolveMeetingAccess(object $session, array $actor): array
    {
        return in_array($actor['role'], CenterMeetingAccessConstants::MANAGER_ROLES, true)
            ? $this->resolveTeacherAccess($session)
            : $this->resolveStudentAccess($session);
    }

    /**
     * Generate a missing Zoom link while a participant is entering the session.
     *
     * @param object $session
     *
     * @return object
     */
    private function generateZoomLinkOnDemand(object $session): object
    {
        $sessionId = (int)$session->id;

        try {
            $this->zoomService->generateLinkForSession($session);
        } catch (Throwable $e) {
            Log::error('Zoom: On-demand session link generation failed', [
                'session_id' => $sessionId,
                'message' => $e->getMessage(),
            ]);
        }

        return $this->onlineSessionRepository->findWithClass($sessionId) ?? $session;
    }

    /**
     * Resolve student meeting URL.
     *
     * @param object $session
     *
     * @return array<string, mixed>
     */
    private function resolveStudentAccess(object $session): array
    {
        if (!empty($session->zoom_meeting_id)) {
            $masv = (string)session('masv');

            if ('' === $masv) {
                return $this->accessError('Không tìm thấy tài khoản học viên.');
            }

            return $this->zoomRegistrantService->resolveStudentJoinUrl($session, $masv);
        }

        $url = $this->resolveGenericMeetingUrl($session);

        return $url
            ? $this->accessSuccess($url)
            : $this->accessError('Buổi học chưa có link phòng học.');
    }

    /**
     * Resolve teacher meeting access.
     *
     * @param object $session
     *
     * @return array<string, mixed>
     */
    private function resolveTeacherAccess(object $session): array
    {
        $url = $this->resolveTeacherUrl($session);

        return $url
            ? $this->accessSuccess($url)
            : $this->accessError('Buổi học chưa có link phòng học.');
    }

    /**
     * Resolve generic meeting URL.
     *
     * @param object $session
     *
     * @return string|null
     */
    private function resolveGenericMeetingUrl(object $session): ?string
    {
        return $session->google_meet_link
            ?? $session->link_meeting
            ?? $session->meeting_url
            ?? null;
    }

    /**
     * Resolve teacher meeting URL.
     *
     * @param object $session
     *
     * @return string|null
     */
    private function resolveTeacherUrl(object $session): ?string
    {
        $platform = $session->meeting_platform ?? null;

        if (MeetingPlatformConstants::GOOGLE_MEET === $platform) {
            return $session->google_meet_link ?? $session->meeting_url ?? null;
        }

        if (empty($session->zoom_meeting_id)) {
            return $this->resolveGenericMeetingUrl($session);
        }

        $account = empty($session->zoom_account_id)
            ? null
            : $this->zoomAccountRepository->findActive((int)$session->zoom_account_id);

        if (!empty($session->zoom_account_id) && !$account) {
            return null;
        }

        return $this->zoomService->getStartUrl((string)$session->zoom_meeting_id, $account);
    }

    /**
     * Record student joining an online room.
     *
     * @param object $session
     * @param array{role: string, id: string, name: string, email: string} $actor
     *
     * @return void
     */
    private function recordStudentJoined(object $session, array $actor): void
    {
        $this->onlineAttendanceService->recordJoin($session, [
            'participant_id' => $actor['id'],
            'email' => '' !== $actor['email'] ? $actor['email'] : null,
            'user_name' => $actor['name'],
        ]);
    }

    /**
     * Build normalized actor data.
     *
     * @param string $role
     * @param string $id
     * @param string $name
     * @param string $email
     *
     * @return array{role: string, id: string, name: string, email: string}
     */
    private function actor(string $role, string $id, string $name, string $email): array
    {
        return [
            'role' => $role,
            'id' => $id,
            'name' => $name,
            'email' => $email,
        ];
    }

    /**
     * Resolve the effective platform for a session.
     *
     * @param object $session
     *
     * @return string
     */
    private function resolvePlatform(object $session): string
    {
        $platform = trim((string)($session->meeting_platform ?? ''));

        return '' !== $platform
            ? $platform
            : trim((string)($session->room_type ?? MeetingPlatformConstants::EXTERNAL));
    }

    /**
     * Return a successful meeting access result.
     *
     * @param string $url
     *
     * @return array{ok: true, url: string, error: null}
     */
    private function accessSuccess(string $url): array
    {
        return [
            'ok' => true,
            'url' => $url,
            'error' => null,
        ];
    }

    /**
     * Return a failed meeting access result.
     *
     * @param string $message
     *
     * @return array{ok: false, url: null, error: string}
     */
    private function accessError(string $message): array
    {
        return [
            'ok' => false,
            'url' => null,
            'error' => $message,
        ];
    }
}
