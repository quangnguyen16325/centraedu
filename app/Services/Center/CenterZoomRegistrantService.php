<?php

namespace App\Services\Center;

use App\Constants\ZoomMeetingConstants;
use App\Repository\Center\CenterZoomRegistrantRepository;
use App\Repository\Center\ZoomAccountRepository;
use App\Services\ZoomService;
use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\Utils;
use Illuminate\Support\Facades\Cache;
use Throwable;

class CenterZoomRegistrantService
{
    public function __construct(
        private readonly ZoomService $zoomService,
        private readonly ZoomAccountRepository $zoomAccountRepository,
        private readonly CenterZoomRegistrantRepository $registrantRepository,
        private readonly ZoomMeetingConfigService $zoomMeetingConfigService
    ) {
    }

    /**
     * Resolve a personal Zoom join URL for one student.
     *
     * @param object $session
     * @param string $masv
     *
     * @return array
     */
    public function resolveStudentJoinUrl(object $session, string $masv): array
    {
        if ($this->zoomMeetingConfigService->isPublicAccessEnabled($session)) {
            $url = $session->meeting_url ?? $session->link_meeting ?? null;

            return $url
                ? $this->success((string)$url)
                : $this->error('Buổi học chưa có link Zoom công khai.');
        }

        if (empty($session->zoom_meeting_id)) {
            return $this->error('Buổi học chưa có Zoom meeting.');
        }

        $student = $this->getStudent($masv);

        if (!$student || empty($student['email'])) {
            return $this->error('Tài khoản học viên chưa có email để đăng nhập Zoom.');
        }

        $account = $this->getZoomAccount($session);

        if (!empty($session->zoom_account_id) && !$account) {
            return $this->error('Tài khoản Zoom của buổi học không còn hoạt động.');
        }

        $meetingJoinUrl = $this->zoomService->ensureMeetingSecurity((string)$session->zoom_meeting_id, $account);

        if (!$meetingJoinUrl) {
            return $this->error('Chưa thể tắt phòng chờ Zoom. Vui lòng liên hệ trung tâm kiểm tra cấu hình phòng.');
        }

        parse_str((string)parse_url($meetingJoinUrl, PHP_URL_QUERY), $meetingQuery);

        if (!is_string($meetingQuery['pwd'] ?? null) || '' === $meetingQuery['pwd']) {
            return $this->error('Zoom chưa trả link có mật mã. Vui lòng liên hệ trung tâm kiểm tra cấu hình nhúng mật mã.');
        }

        $lockKey = ZoomMeetingConstants::REGISTRANT_LOCK_PREFIX . $session->id . ':' . $masv;

        try {
            $result = Cache::lock($lockKey, ZoomMeetingConstants::REGISTRANT_LOCK_SECONDS)
                ->block(ZoomMeetingConstants::REGISTRANT_LOCK_WAIT_SECONDS, function () use ($session, $student, $account) {
                    return $this->registrantRepository->transaction(function () use ($session, $student, $account) {
                        return $this->resolveInsideLock($session, $student, $account);
                    });
                });

            if ($result['ok']) {
                $result['url'] = (string)Uri::withQueryValue(
                    Utils::uriFor($result['url']),
                    'pwd',
                    rawurlencode($meetingQuery['pwd'])
                );
            }

            return $result;
        } catch (Throwable $e) {
            return $this->error('Không thể tạo link Zoom cá nhân lúc này. Vui lòng thử lại.');
        }
    }

    /**
     * Resolve a personal Zoom join URL while the student lock is held.
     *
     * @param object $session
     * @param array $student
     * @param object|null $account
     *
     * @return array
     */
    private function resolveInsideLock(object $session, array $student, ?object $account): array
    {
        $registrant = $this->registrantRepository->findForUpdate((int)$session->id, $student['masv']);

        if ($this->isUsableRegistrant($registrant, $student['email'])) {
            return $this->success((string)$registrant->join_url);
        }

        if ($registrant && !$this->isSameEmail((string)$registrant->email, $student['email'])) {
            $cancelled = $this->cancelOldRegistrant($registrant, $session, $account);

            if (!$cancelled) {
                return $this->error('Email học viên đã thay đổi nhưng chưa hủy được link Zoom cũ.');
            }
        }

        $this->upsertPendingRegistrant($session, $student);

        $result = $this->zoomService->registerMeetingRegistrant(
            $account,
            (string)$session->zoom_meeting_id,
            $student
        );

        if (($result['duplicate'] ?? false) === true) {
            return $this->recoverDuplicateRegistrant($session, $student, $account, (string)($result['error'] ?? 'Duplicate registrant.'));
        }

        if (($result['ok'] ?? false) !== true) {
            $this->markRegistrantFailed($session, $student['masv'], (string)($result['error'] ?? 'Zoom registrant API failed.'));

            return $this->error('Zoom chưa tạo được link cá nhân cho học viên.');
        }

        $this->markRegistrantActive($session, $student, $result);

        return $this->success((string)$result['join_url']);
    }

    /**
     * Recover a duplicate Zoom registrant by listing registrants.
     *
     * @param object $session
     * @param array $student
     * @param object|null $account
     * @param string $apiError
     *
     * @return array
     */
    private function recoverDuplicateRegistrant(object $session, array $student, ?object $account, string $apiError): array
    {
        $registrant = $this->zoomService->findMeetingRegistrantByEmail(
            $account,
            (string)$session->zoom_meeting_id,
            $student['email']
        );

        if (!$registrant || empty($registrant['join_url'])) {
            $this->markRegistrantFailed($session, $student['masv'], $apiError);

            return $this->error('Zoom báo email đã đăng ký nhưng không lấy lại được link cá nhân.');
        }

        $this->markRegistrantActive($session, $student, [
            'registrant_id' => $registrant['id'] ?? ($registrant['registrant_id'] ?? null),
            'join_url' => $registrant['join_url'],
        ]);

        return $this->success((string)$registrant['join_url']);
    }

    /**
     * Cancel old Zoom registrant when the student email changed.
     *
     * @param object $registrant
     * @param object $session
     * @param object|null $account
     *
     * @return bool
     */
    private function cancelOldRegistrant(object $registrant, object $session, ?object $account): bool
    {
        if (empty($registrant->registrant_id)) {
            $this->registrantRepository->updateById((int)$registrant->id, [
                'status' => ZoomMeetingConstants::REGISTRANT_STATUS_SUPERSEDED,
                'last_error' => null,
                'updated_at' => now(),
            ]);

            return true;
        }

        $cancelled = $this->zoomService->cancelMeetingRegistrant(
            $account,
            (string)$session->zoom_meeting_id,
            (string)$registrant->registrant_id,
            (string)$registrant->email
        );

        $this->registrantRepository->updateById((int)$registrant->id, [
            'status' => $cancelled
                ? ZoomMeetingConstants::REGISTRANT_STATUS_SUPERSEDED
                : ZoomMeetingConstants::REGISTRANT_STATUS_CANCEL_FAILED,
            'last_error' => $cancelled ? null : 'Cannot cancel old Zoom registrant after student email changed.',
            'updated_at' => now(),
        ]);

        return $cancelled;
    }

    /**
     * Create or update the local pending registrant row.
     *
     * @param object $session
     * @param array $student
     *
     * @return void
     */
    private function upsertPendingRegistrant(object $session, array $student): void
    {
        $this->registrantRepository->upsert(
            (int)$session->id,
            $student['masv'],
            [
                'email' => $student['email'],
                'full_name' => $student['full_name'],
                'zoom_meeting_id' => $session->zoom_meeting_id,
                'zoom_account_id' => $session->zoom_account_id ?? null,
                'registrant_id' => null,
                'join_url' => null,
                'status' => ZoomMeetingConstants::REGISTRANT_STATUS_PENDING,
                'last_error' => null,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    /**
     * Mark a local registrant row as active.
     *
     * @param object $session
     * @param array $student
     * @param array $result
     *
     * @return void
     */
    private function markRegistrantActive(object $session, array $student, array $result): void
    {
        $this->registrantRepository->updateByStudent((int)$session->id, $student['masv'], [
            'email' => $student['email'],
            'full_name' => $student['full_name'],
            'zoom_meeting_id' => $session->zoom_meeting_id,
            'zoom_account_id' => $session->zoom_account_id ?? null,
            'registrant_id' => $result['registrant_id'] ?? null,
            'join_url' => $result['join_url'] ?? null,
            'status' => ZoomMeetingConstants::REGISTRANT_STATUS_ACTIVE,
            'last_error' => null,
            'registered_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Mark a local registrant row as failed.
     *
     * @param object $session
     * @param string $masv
     * @param string $error
     *
     * @return void
     */
    private function markRegistrantFailed(object $session, string $masv, string $error): void
    {
        $this->registrantRepository->updateByStudent((int)$session->id, $masv, [
            'status' => ZoomMeetingConstants::REGISTRANT_STATUS_FAILED,
            'last_error' => $error,
            'updated_at' => now(),
        ]);
    }

    /**
     * Return current student identity for Zoom.
     *
     * @param string $masv
     *
     * @return array|null
     */
    private function getStudent(string $masv): ?array
    {
        $student = $this->registrantRepository->findStudent($masv);

        if (!$student) {
            return null;
        }

        $firstName = trim((string)($student->hodem ?? ''));
        $lastName = trim((string)($student->ten ?? ''));
        $fullName = trim($firstName . ' ' . $lastName);
        $fallbackName = (string)$student->masv;

        return [
            'masv' => (string)$student->masv,
            'email' => strtolower(trim((string)$student->email)),
            'full_name' => '' !== $fullName ? $fullName : $fallbackName,
            'first_name' => '' !== $firstName ? $firstName : $fallbackName,
            'last_name' => '' !== $lastName ? $lastName : $fallbackName,
        ];
    }

    /**
     * Get the active Zoom account for a session.
     *
     * @param object $session
     *
     * @return object|null
     */
    private function getZoomAccount(object $session): ?object
    {
        if (empty($session->zoom_account_id)) {
            return null;
        }

        return $this->zoomAccountRepository->findActive((int)$session->zoom_account_id);
    }

    /**
     * Check whether a cached registrant row can be reused.
     *
     * @param object|null $registrant
     * @param string $email
     *
     * @return bool
     */
    private function isUsableRegistrant(?object $registrant, string $email): bool
    {
        return $registrant
            && ZoomMeetingConstants::REGISTRANT_STATUS_ACTIVE === $registrant->status
            && !empty($registrant->join_url)
            && $this->isSameEmail((string)$registrant->email, $email);
    }

    /**
     * Check whether two email values are the same.
     *
     * @param string $first
     * @param string $second
     *
     * @return bool
     */
    private function isSameEmail(string $first, string $second): bool
    {
        return 0 === strcasecmp(trim($first), trim($second));
    }

    /**
     * Return a successful URL result.
     *
     * @param string $url
     *
     * @return array
     */
    private function success(string $url): array
    {
        return [
            'ok' => true,
            'url' => $url,
            'error' => null,
        ];
    }

    /**
     * Return an error result.
     *
     * @param string $message
     *
     * @return array
     */
    private function error(string $message): array
    {
        return [
            'ok' => false,
            'url' => null,
            'error' => $message,
        ];
    }
}
