<?php

namespace App\Services\Center;

use App\Constants\BbbConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\MeetingPlatformConstants;
use App\Constants\OnlineSessionPresenceConstants;
use App\Repository\Center\OnlineSessionPresenceRepository;
use App\Services\BbbService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Throwable;

class OnlineSessionPresenceService
{
    /**
     * Create the read-only room presence service.
     *
     * @param OnlineSessionPresenceRepository $repository
     * @param BbbService $bbbService
     *
     * @return void
     */
    public function __construct(
        private readonly OnlineSessionPresenceRepository $repository,
        private readonly BbbService $bbbService
    ) {
    }

    /**
     * Read cached presence separately from scheduling and attendance mutations.
     *
     * @param int $sessionId
     *
     * @return array
     */
    public function snapshot(int $sessionId): array
    {
        $session = $this->repository->findSession($sessionId);
        abort_unless($session, 404);

        if (in_array($session->trang_thai, CenterClassSessionConstants::CLOSED_SESSION_STATUSES, true)
            || now()->gt(Carbon::parse($session->ngay_hoc . ' ' . ($session->gio_ket_thuc ?? '23:59:59')))) {
            return $this->unknown('Buổi học đã kết thúc') + ['polling_stopped' => true];
        }

        $key = OnlineSessionPresenceConstants::CACHE_PREFIX . $sessionId;
        $cached = Cache::get($key);

        if (is_array($cached)) {
            return $cached;
        }

        $lock = Cache::lock($key . ':lock', OnlineSessionPresenceConstants::LOCK_SECONDS);

        if (!$lock->get()) {
            return $this->unknown();
        }

        try {
            $result = $this->readPresence($session);
            Cache::put($key, $result, OnlineSessionPresenceConstants::CACHE_SECONDS);

            return $result;
        } catch (Throwable) {
            $result = $this->unknown();
            Cache::put($key, $result, OnlineSessionPresenceConstants::CACHE_SECONDS);

            return $result;
        } finally {
            $lock->release();
        }
    }

    /**
     * Classify unique participant identities without treating moderators as teachers.
     *
     * @param array $participants
     * @param array $identities
     * @param string $source
     *
     * @return array
     */
    public function summarize(array $participants, array $identities, string $source): array
    {
        $counts = ['teachers' => 0, 'students' => 0, 'guests' => 0];
        $seen = [];
        $present = [];

        foreach ($participants as $participant) {
            $keys = array_filter(array_map(static fn ($value) => strtolower(trim((string)$value)), $participant));
            $knownTeachers = array_intersect($keys, $identities['teachers']);
            $knownStudents = array_intersect($keys, $identities['students']);
            $known = $knownTeachers ?: $knownStudents;
            $id = $known ? (string)reset($known) : implode('|', $keys);

            if ('' === $id || isset($seen[$id])) {
                continue;
            }

            $seen[$id] = true;

            foreach ($known as $key) {
                $present[$key] = true;
            }
            $type = $knownTeachers ? 'teachers' : ($knownStudents ? 'students' : 'guests');
            $counts[$type]++;
        }

        $total = array_sum($counts);

        return $counts + [
            'state' => $total > 0 ? OnlineSessionPresenceConstants::STATE_LIVE : OnlineSessionPresenceConstants::STATE_EMPTY,
            'identities' => array_keys($present),
            'label' => $total > 0 ? 'Trong phòng · GV: ' . $counts['teachers'] . ' · HV: ' . $counts['students'] . ($counts['guests'] ? ' · Khách: ' . $counts['guests'] : '') : 'Chưa có GV/HV trong phòng',
            'source' => $source,
            'checked_at' => now()->toIso8601String(),
        ];
    }

    /**
     * Read provider presence without inferring it from the scheduled status.
     *
     * @param object $session
     *
     * @return array
     */
    private function readPresence(object $session): array
    {
        if (Carbon::parse($session->ngay_hoc . ' ' . $session->gio_bat_dau)->isAfter(now()->addHour())) {
            return $this->unknown('Chưa đến giờ học');
        }

        if (Carbon::parse($session->ngay_hoc)->isBefore(today())) {
            return $this->unknown('Không theo dõi trực tiếp buổi học của ngày trước');
        }

        $identities = $this->repository->identities($session);

        if (MeetingPlatformConstants::BBB === $session->meeting_platform) {
            $info = $this->bbbService->getMeetingInfo(BbbConstants::MEETING_ID_PREFIX . $session->id, OnlineSessionPresenceConstants::REQUEST_SECONDS);

            if (null === $info) {
                return $this->summarize([], $identities, 'BigBlueButton');
            }

            $attendees = $info['attendees']['attendee'] ?? [];
            $attendees = isset($attendees['userID']) ? [$attendees] : $attendees;
            $participants = [];

            foreach ($attendees as $attendee) {
                if (is_array($attendee)) {
                    $participants[] = [$attendee['externalUserID'] ?? '', $attendee['userID'] ?? ''];
                }
            }

            if ((int)($info['participantCount'] ?? 0) > 0 && [] === $participants) {
                return $this->unknown();
            }

            return $this->summarize($participants, $identities, 'BigBlueButton');
        }

        if (MeetingPlatformConstants::ZOOM === $session->meeting_platform) {
            $events = $this->repository->zoomEvents((int)$session->id);

            if ($events->isEmpty()) {
                return $this->unknown('Chưa nhận được tín hiệu vào/ra từ Zoom');
            }

            $result = $this->summarize($events->whereNull('left_at')->map(static fn ($event) => [$event->masv, $event->participant_email, $event->participant_id])->all(), $identities, 'Sự kiện vào/ra Zoom');
            $result['label'] .= ' · Theo tín hiệu Zoom';

            return $result;
        }

        return $this->unknown('Nền tảng chưa hỗ trợ trạng thái người trong phòng');
    }

    /**
     * Return an explicit unavailable status instead of claiming nobody is present.
     *
     * @param string $label
     *
     * @return array
     */
    private function unknown(string $label = 'Chưa xác minh được người trong phòng'): array
    {
        return ['state' => OnlineSessionPresenceConstants::STATE_UNKNOWN, 'label' => $label, 'source' => '', 'checked_at' => now()->toIso8601String()];
    }
}
