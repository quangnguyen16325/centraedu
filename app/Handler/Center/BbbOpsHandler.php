<?php

namespace App\Handler\Center;

use App\Constants\BbbOpsConstants;
use Illuminate\Support\Collection;
use App\Services\Center\BbbRecordingService;
use App\Repository\Center\BbbRecordingRepository;
use App\Constants\BbbRecordingConstants;
use App\Repository\Center\BbbOpsCheckRepository;
use App\Services\BbbService;
use App\Services\Center\BbbOpsAlertService;
use App\Services\Center\ScaleliteAdminService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class BbbOpsHandler
{
    public function __construct(
        private readonly BbbService $bbbService,
        private readonly ScaleliteAdminService $scaleliteAdminService,
        private readonly BbbOpsAlertService $alertService,
        private readonly BbbOpsCheckRepository $repository,
        private readonly BbbRecordingRepository $recordingRepository,
        private readonly BbbRecordingService $recordingService
    ) {
    }

    /**
     * Run all BBB checks, store their state and email new alerts and recoveries.
     *
     * @return array{checks: int, failed: int, alerts: int, recoveries: int, mailed: bool}
     */
    public function runChecks(): array
    {
        $results = [$this->checkBbbApi()];
        $servers = null;

        if ($this->scaleliteAdminService->isConfigured()) {
            [$adminResult, $servers] = $this->checkScaleliteAdmin();
            $results[] = $adminResult;

            if (null !== $servers) {
                $results[] = $this->checkCapacity($servers);
            }

            foreach ($servers ?? [] as $server) {
                $results[] = $this->checkServer($server);
            }
        }

        $results[] = $this->checkRecordingPipeline();

        $events = $this->alertService->record($results, null !== $servers, now());
        $mailed = $this->alertService->sendMail($events);

        return [
            'checks' => count($results),
            'failed' => count(array_filter(
                $results,
                static fn (array $result): bool => BbbOpsConstants::STATUS_FAIL === $result['status']
            )),
            'alerts' => count($events['alerts']),
            'recoveries' => count($events['recoveries']),
            'mailed' => $mailed,
        ];
    }

    /**
     * Collect live server, meeting and check data for the admin page.
     *
     * @return array
     */
    public function getDashboardData(): array
    {
        $servers = [];
        $serverError = null;

        if ($this->scaleliteAdminService->isConfigured()) {
            try {
                $servers = $this->scaleliteAdminService->getServers();
                $servers = $this->decorateServersForDashboard($servers);
            } catch (Throwable $exception) {
                $serverError = $exception->getMessage();
            }
        } else {
            $serverError = 'Chưa cấu hình BBB_SCALELITE_ADMIN_URL.';
        }

        $meetings = [];
        $meetingError = null;

        if ($this->bbbService->isConfigured()) {
            try {
                $meetings = $this->bbbService->getMeetings();
            } catch (Throwable $exception) {
                $meetingError = $exception->getMessage();
            }
        } else {
            $meetingError = 'BBB chưa được cấu hình.';
        }

        $checks = $this->repository->allKeyed()->values()->map(function (object $check): object {
            $check->failing_since_label = $this->formatTime($check->failing_since, 'H:i d/m');
            $check->checked_at_label = $this->formatTime($check->checked_at, 'H:i:s d/m');

            return $check;
        });
        $meetings = array_map(function (array $meeting): array {
            $meeting['started_at_label'] = empty($meeting['createTime'])
                ? null
                : Carbon::createFromTimestampMs((int)$meeting['createTime'])
                    ->timezone((string)config('app.timezone'))
                    ->format('H:i d/m');

            return $meeting;
        }, $meetings);

        return [
            'servers' => $servers,
            'serverError' => $serverError,
            'meetings' => $meetings,
            'meetingError' => $meetingError,
            'checks' => $checks,
            'lastCheckedAt' => $this->formatTime($checks->max('checked_at'), 'H:i:s d/m/Y'),
            'bbbHost' => (string)parse_url((string)config('bbb.url', ''), PHP_URL_HOST),
            'alertRecipients' => (array)config('mail.admin.addresses', []),
            'stats' => [
                'servers' => count($servers),
                'online' => count(array_filter(
                    $servers,
                    static fn (array $server): bool => BbbOpsConstants::SERVER_ONLINE === ($server['online'] ?? null)
                )),
                'meetings' => count($meetings),
                'participants' => array_sum(array_map(
                    static fn (array $meeting): int => (int)($meeting['participantCount'] ?? 0),
                    $meetings
                )),
            ],
        ];
    }

    /**
     * Change the Scalelite state of a BBB server.
     *
     * @param string $serverId
     * @param string $action
     * @param string $actor
     *
     * @throws InvalidArgumentException|RuntimeException
     *
     * @return string
     */
    public function updateServerState(string $serverId, string $action, string $actor): string
    {
        if (!in_array($action, BbbOpsConstants::ACTIONS, true)) {
            throw new InvalidArgumentException('Thao tác không hợp lệ.');
        }

        $server = $this->scaleliteAdminService->getServer($serverId);

        if (BbbOpsConstants::ACTION_DISABLE === $action && $this->hasLoad($server)) {
            throw new RuntimeException(
                'Máy chủ ' . $server['host'] . ' vẫn đang có lớp. Hãy xả tải (cordon) và chờ lớp kết thúc rồi mới tắt.'
            );
        }

        $updated = $this->scaleliteAdminService->updateServerState($serverId, $action);

        Log::info('BBB server state changed in Scalelite.', [
            'server' => $updated['host'],
            'from' => $server['state'] ?? null,
            'to' => $updated['state'] ?? null,
            'actor' => $actor,
        ]);

        return 'Đã chuyển ' . $updated['host'] . ' sang trạng thái ' . ($updated['state'] ?? $action) . '.';
    }

    /**
     * Check the BBB API configured in BBB_URL.
     *
     * @return array
     */
    private function checkBbbApi(): array
    {
        $label = 'API BBB (' . (parse_url((string)config('bbb.url', ''), PHP_URL_HOST) ?: 'chưa cấu hình') . ')';

        if (!$this->bbbService->isConfigured()) {
            return $this->result(BbbOpsConstants::CHECK_BBB_API, $label, BbbOpsConstants::STATUS_SKIPPED, 'BBB chưa được cấu hình.');
        }

        $startedAt = hrtime(true);

        try {
            $meetings = $this->bbbService->getMeetings();
        } catch (Throwable $exception) {
            return $this->result(
                BbbOpsConstants::CHECK_BBB_API,
                $label,
                BbbOpsConstants::STATUS_FAIL,
                $exception->getMessage(),
                $this->elapsedMs($startedAt)
            );
        }

        return $this->result(
            BbbOpsConstants::CHECK_BBB_API,
            $label,
            BbbOpsConstants::STATUS_OK,
            count($meetings) . ' lớp đang chạy',
            $this->elapsedMs($startedAt)
        );
    }

    /**
     * Expire recordings that never came back, then report stuck and failed BBB recordings.
     *
     * @return array
     */
    private function checkRecordingPipeline(): array
    {
        $label = 'Pipeline recording BBB';
        $now = now();

        try {
            $expired = $this->recordingRepository->expirePendingRecordings(
                $now->copy()->subHours(BbbRecordingConstants::PENDING_EXPIRE_HOURS),
                BbbRecordingConstants::EXPIRED_MESSAGE
            );
            $processing = $this->recordingRepository->getProcessingRecordings();
            $stuck = $this->recordingService->filterStuckRecordings($processing, $now);
            $failed = $this->recordingRepository->getRecentFailedRecordings(
                $now->copy()->subHours(BbbRecordingConstants::FAILED_ALERT_HOURS)
            );
        } catch (Throwable $exception) {
            return $this->result(
                BbbOpsConstants::CHECK_RECORDING_PIPELINE,
                $label,
                BbbOpsConstants::STATUS_FAIL,
                'Không đọc được dữ liệu recording: ' . $exception->getMessage()
            );
        }

        if ($stuck->isEmpty() && $failed->isEmpty()) {
            return $this->result(
                BbbOpsConstants::CHECK_RECORDING_PIPELINE,
                $label,
                BbbOpsConstants::STATUS_OK,
                $processing->count() . ' bản ghi đang xử lý, không có lỗi'
            );
        }

        $parts = [];

        if ($stuck->isNotEmpty()) {
            $parts[] = $stuck->count() . ' bản ghi xử lý quá lâu (' . $this->describeRecordings($stuck) . ')';
        }

        if ($failed->isNotEmpty()) {
            $parts[] = $failed->count() . ' bản ghi lỗi trong ' . BbbRecordingConstants::FAILED_ALERT_HOURS
                . ' giờ qua (' . $this->describeRecordings($failed) . ')'
                . ($expired > 0 ? ', trong đó ' . $expired . ' vừa hết hạn chờ' : '');
        }

        return $this->result(
            BbbOpsConstants::CHECK_RECORDING_PIPELINE,
            $label,
            BbbOpsConstants::STATUS_FAIL,
            implode('; ', $parts)
        );
    }

    /**
     * Describe recordings by class name and session id for alert messages.
     *
     * @param Collection $recordings
     *
     * @return string
     */
    private function describeRecordings(Collection $recordings): string
    {
        $labels = $recordings->take(5)->map(static fn (object $recording): string => trim(
            ($recording->ten_lop ?? 'Lớp') . ' #' . (int)$recording->session_id
        ))->all();

        return implode(', ', $labels) . ($recordings->count() > 5 ? ', …' : '');
    }

    /**
     * Check the Scalelite admin API and return the server list when it responds.
     *
     * @return array{0: array, 1: list<array>|null}
     */
    private function checkScaleliteAdmin(): array
    {
        $label = 'API quản trị Scalelite';
        $startedAt = hrtime(true);

        try {
            $servers = $this->scaleliteAdminService->getServers();
        } catch (Throwable $exception) {
            return [
                $this->result(
                    BbbOpsConstants::CHECK_SCALELITE_ADMIN,
                    $label,
                    BbbOpsConstants::STATUS_FAIL,
                    $exception->getMessage(),
                    $this->elapsedMs($startedAt)
                ),
                null,
            ];
        }

        return [
            $this->result(
                BbbOpsConstants::CHECK_SCALELITE_ADMIN,
                $label,
                BbbOpsConstants::STATUS_OK,
                count($servers) . ' máy chủ',
                $this->elapsedMs($startedAt)
            ),
            $servers,
        ];
    }

    /**
     * Decorate Scalelite servers with visual indicators and hardware specs.
     *
     * @param array $servers
     *
     * @return array
     */
    private function decorateServersForDashboard(array $servers): array
    {
        return array_map(function (array $server): array {
            $load = (float)($server['load'] ?? 0);
            $isOnline = BbbOpsConstants::SERVER_ONLINE === ($server['online'] ?? null);
            $state = (string)($server['state'] ?? '');

            if (!$isOnline || BbbOpsConstants::SERVER_STATE_DISABLED === $state) {
                $server['load_tone'] = 'neutral';
                $server['load_label'] = 'Offline';
                $server['load_percent'] = 0;
            } elseif ($load >= 70) {
                $server['load_tone'] = 'red';
                $server['load_label'] = 'Tải cao';
                $server['load_percent'] = min(100, (int)$load);
            } elseif ($load >= 30) {
                $server['load_tone'] = 'amber';
                $server['load_label'] = 'Tải vừa';
                $server['load_percent'] = (int)$load;
            } else {
                $server['load_tone'] = 'green';
                $server['load_label'] = 'Tải nhẹ';
                $server['load_percent'] = max(4, (int)$load);
            }

            return $server;
        }, $servers);
    }

    /**
     * Check one BBB server as reported by Scalelite.
     *
     * @param array $server
     *
     * @return array
     */
    private function checkServer(array $server): array
    {
        $key = BbbOpsConstants::CHECK_SERVER_PREFIX . (string)($server['id'] ?? '');
        $tag = trim((string)($server['tag'] ?? ''));
        $label = 'Máy chủ ' . $server['host'] . ('' !== $tag ? ' (' . $tag . ')' : '');
        $state = (string)($server['state'] ?? '');

        if (BbbOpsConstants::SERVER_STATE_DISABLED === $state) {
            return $this->result($key, $label, BbbOpsConstants::STATUS_SKIPPED, 'Đang tắt (disabled)');
        }

        if (BbbOpsConstants::SERVER_ONLINE !== ($server['online'] ?? null)) {
            return $this->result($key, $label, BbbOpsConstants::STATUS_FAIL, 'Scalelite báo offline, trạng thái ' . $state);
        }

        if (!$this->hasReportedLoad($server)) {
            return $this->result(
                $key,
                $label,
                BbbOpsConstants::STATUS_FAIL,
                'Online nhưng Scalelite chưa có số tải, kiểm tra container scalelite-poller'
            );
        }

        return $this->result(
            $key,
            $label,
            BbbOpsConstants::STATUS_OK,
            'Online, ' . $state . ', tải ' . ($server['load'] ?? 0)
        );
    }

    /**
     * Check that Scalelite has at least one server able to take new meetings.
     *
     * @param array $servers
     *
     * @return array
     */
    private function checkCapacity(array $servers): array
    {
        $available = array_filter($servers, fn (array $server): bool => $this->canTakeMeetings($server));
        $label = 'Máy nhận lớp mới';

        if ([] === $available) {
            return $this->result(
                BbbOpsConstants::CHECK_SCALELITE_CAPACITY,
                $label,
                BbbOpsConstants::STATUS_FAIL,
                'Không có máy nào vừa enabled, vừa online, vừa có số tải: tạo lớp sẽ lỗi "Could not find any available servers"'
            );
        }

        return $this->result(
            BbbOpsConstants::CHECK_SCALELITE_CAPACITY,
            $label,
            BbbOpsConstants::STATUS_OK,
            implode(', ', array_column($available, 'host'))
        );
    }

    /**
     * Check whether Scalelite can place new meetings on a server.
     *
     * @param array $server
     *
     * @return bool
     */
    private function canTakeMeetings(array $server): bool
    {
        return BbbOpsConstants::SERVER_STATE_ENABLED === ($server['state'] ?? null)
            && BbbOpsConstants::SERVER_ONLINE === ($server['online'] ?? null)
            && $this->hasReportedLoad($server);
    }

    /**
     * Check whether the Scalelite poller has reported a load for a server.
     *
     * @param array $server
     *
     * @return bool
     */
    private function hasReportedLoad(array $server): bool
    {
        return isset($server['load']) && '' !== (string)$server['load'] && is_numeric($server['load']);
    }

    /**
     * Check whether a Scalelite server still carries users.
     *
     * @param array $server
     *
     * @return bool
     */
    private function hasLoad(array $server): bool
    {
        return BbbOpsConstants::SERVER_ONLINE === ($server['online'] ?? null)
            && (float)($server['load'] ?? 0) > 0;
    }

    /**
     * Build a check result.
     *
     * @param string $key
     * @param string $label
     * @param string $status
     * @param string|null $message
     * @param int|null $latencyMs
     *
     * @return array
     */
    private function result(string $key, string $label, string $status, ?string $message, ?int $latencyMs = null): array
    {
        return [
            'key' => $key,
            'label' => $label,
            'status' => $status,
            'message' => $message,
            'latency_ms' => $latencyMs,
        ];
    }

    /**
     * Format a stored timestamp for display.
     *
     * @param mixed $value
     * @param string $format
     *
     * @return string|null
     */
    private function formatTime(mixed $value, string $format): ?string
    {
        if (null === $value || '' === $value) {
            return null;
        }

        return Carbon::parse($value)->format($format);
    }

    /**
     * Milliseconds elapsed since a high-resolution start time.
     *
     * @param int $startedAt
     *
     * @return int
     */
    private function elapsedMs(int $startedAt): int
    {
        return (int)round((hrtime(true) - $startedAt) / 1_000_000);
    }
}
