<?php

namespace App\Handler\Center\Online;

use App\Constants\CenterClassSessionConstants;
use App\Repository\Center\CenterZoomMeetingRepository;
use App\Repository\Center\ZoomWebhookRepository;
use App\Services\Center\OnlineAttendanceService;
use App\Services\ZoomService;
use Carbon\Carbon;

class ZoomGenerateLinksHandler
{
    public function __construct(
        private readonly ZoomService $zoomService,
        private readonly CenterZoomMeetingRepository $meetingRepository,
        private readonly ZoomWebhookRepository $webhookRepository,
        private readonly OnlineAttendanceService $attendanceService
    ) {
    }

    /**
     * Generate Zoom links for sessions in the early access window.
     *
     * @param bool $dryRun
     *
     * @return array
     */
    public function handle(bool $dryRun): array
    {
        $now = now();
        $date = $now->toDateString();
        $currentTime = $now->format('H:i:s');
        $sessions = $this->meetingRepository
            ->getScheduledSessionsMissingMeeting($date, $currentTime)
            ->filter(fn ($session) => $this->shouldGenerateForEarlyAccessWindow($session, $now))
            ->values();
        $results = [];
        $created = 0;
        $failed = 0;

        foreach ($sessions as $session) {
            $account = $this->zoomService->findAvailableAccount(
                $session->ngay_hoc,
                $session->gio_bat_dau,
                $session->gio_ket_thuc,
                (int)$session->id
            );

            if ($dryRun) {
                $results[] = [
                    'session' => $session,
                    'success' => null !== $account,
                    'message' => $account
                        ? "[DRY-RUN] Would use: {$account->ten} ({$account->email})"
                        : '[DRY-RUN] No available Zoom account',
                ];

                continue;
            }

            $success = $this->zoomService->generateLinkForSession($session);
            $results[] = [
                'session' => $session,
                'success' => $success,
                'message' => $success ? 'Created Zoom meeting' : 'Failed to create Zoom meeting',
            ];

            if ($success) {
                $created++;
            } else {
                $failed++;
            }
        }

        $autoMarked = $dryRun
            ? 0
            : $this->completeDueSessions($now);

        return compact('date', 'currentTime', 'sessions', 'results', 'created', 'failed', 'autoMarked');
    }

    /**
     * Close due Zoom sessions and finalize attendance in a bounded batch.
     *
     * @param Carbon $now
     *
     * @return int
     */
    private function completeDueSessions(Carbon $now): int
    {
        $completed = 0;
        $sessions = $this->webhookRepository->getDueSessions($now, CenterClassSessionConstants::AUTO_END_BATCH_SIZE);

        foreach ($sessions as $session) {
            $endedAt = Carbon::parse($session->ngay_hoc . ' ' . $session->gio_ket_thuc);

            if ($this->webhookRepository->markEnded((int)$session->id, $session->actual_start_at, $endedAt)) {
                $session->actual_end_at = $endedAt;
                $this->attendanceService->finalizeSession($session);
                $completed++;
            }
        }

        return $completed;
    }

    /**
     * Check whether the early access window has opened.
     *
     * @param object $session
     * @param Carbon $now
     *
     * @return bool
     */
    private function shouldGenerateForEarlyAccessWindow(object $session, Carbon $now): bool
    {
        $config = json_decode((string)($session->cau_hinh_truc_tuyen ?? ''), true);
        $teacherEarlyMinutes = is_array($config) && is_numeric($config['gv_vao_truoc'] ?? null)
            ? max(0, (int)$config['gv_vao_truoc'])
            : 15;
        $studentEarlyMinutes = is_array($config) && is_numeric($config['sv_vao_truoc'] ?? null)
            ? max(0, (int)$config['sv_vao_truoc'])
            : 10;
        $start = Carbon::parse($session->ngay_hoc . ' ' . $session->gio_bat_dau);

        return $start->copy()->subMinutes(max($teacherEarlyMinutes, $studentEarlyMinutes))->lte($now);
    }
}
