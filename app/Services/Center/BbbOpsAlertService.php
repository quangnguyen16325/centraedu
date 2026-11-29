<?php

namespace App\Services\Center;

use App\Constants\BbbOpsConstants;
use App\Mail\BbbOpsAlertMail;
use App\Repository\Center\BbbOpsCheckRepository;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class BbbOpsAlertService
{
    public function __construct(
        private readonly BbbOpsCheckRepository $repository
    ) {
    }

    /**
     * Store check results and return the alerts and recoveries to send.
     *
     * @param array $results
     * @param bool $pruneServerChecks
     * @param CarbonInterface $now
     *
     * @return array{alerts: list<array>, recoveries: list<array>}
     */
    public function record(array $results, bool $pruneServerChecks, CarbonInterface $now): array
    {
        $previousStates = $this->repository->allKeyed();
        $events = ['alerts' => [], 'recoveries' => []];

        foreach ($results as $result) {
            $previous = $previousStates->get($result['key']);
            $next = $this->nextState($previous, $result, $now);

            $this->repository->save($result['key'], $next['row']);

            if (BbbOpsConstants::EVENT_ALERT === $next['event']) {
                $events['alerts'][] = array_merge($result, [
                    'failing_since' => $this->formatTime($next['row']['failing_since']),
                ]);
            } elseif (BbbOpsConstants::EVENT_RECOVERY === $next['event']) {
                $events['recoveries'][] = array_merge($result, [
                    'failing_since' => $this->formatTime($previous->failing_since ?? null),
                ]);
            }
        }

        if ($pruneServerChecks) {
            $serverKeys = array_values(array_filter(
                array_column($results, 'key'),
                static fn (string $key): bool => str_starts_with($key, BbbOpsConstants::CHECK_SERVER_PREFIX)
            ));

            $this->repository->deleteStaleServerChecks($serverKeys);
        }

        return $events;
    }

    /**
     * Compute the next stored state of a check and whether it raises an alert or a recovery.
     *
     * @param object|null $previous
     * @param array $result
     * @param CarbonInterface $now
     *
     * @return array{row: array, event: string|null}
     */
    public function nextState(?object $previous, array $result, CarbonInterface $now): array
    {
        $row = [
            'label' => mb_substr((string)$result['label'], 0, 255),
            'status' => $result['status'],
            'message' => null === $result['message'] ? null : mb_substr((string)$result['message'], 0, 500),
            'latency_ms' => $result['latency_ms'],
            'checked_at' => $now,
        ];
        $wasAlerted = null !== $previous && null !== $previous->alerted_at;

        if (BbbOpsConstants::STATUS_FAIL !== $result['status']) {
            return [
                'row' => array_merge($row, [
                    'consecutive_failures' => 0,
                    'failing_since' => null,
                    'alerted_at' => null,
                ]),
                'event' => $wasAlerted ? BbbOpsConstants::EVENT_RECOVERY : null,
            ];
        }

        $failures = (null === $previous ? 0 : (int)$previous->consecutive_failures) + 1;
        $shouldAlert = !$wasAlerted && $failures >= BbbOpsConstants::ALERT_AFTER_FAILURES;

        return [
            'row' => array_merge($row, [
                'consecutive_failures' => $failures,
                'failing_since' => $previous->failing_since ?? $now,
                'alerted_at' => $wasAlerted ? $previous->alerted_at : ($shouldAlert ? $now : null),
            ]),
            'event' => $shouldAlert ? BbbOpsConstants::EVENT_ALERT : null,
        ];
    }

    /**
     * Email alerts and recoveries to the admin recipients.
     *
     * @param array{alerts: list<array>, recoveries: list<array>} $events
     *
     * @return bool
     */
    public function sendMail(array $events): bool
    {
        if ([] === $events['alerts'] && [] === $events['recoveries']) {
            return false;
        }

        $recipients = (array)config('mail.admin.addresses', []);

        if ([] === $recipients) {
            Log::warning('BBB ops alert not sent: MAIL_ADMIN_ADDRESS is empty.', [
                'alerts' => array_column($events['alerts'], 'key'),
                'recoveries' => array_column($events['recoveries'], 'key'),
            ]);

            return false;
        }

        try {
            Mail::to($recipients)->send(new BbbOpsAlertMail($events['alerts'], $events['recoveries']));
        } catch (Throwable $exception) {
            Log::error('BBB ops alert email failed: ' . $exception->getMessage());

            return false;
        }

        return true;
    }

    /**
     * Format a stored timestamp for the alert email.
     *
     * @param mixed $value
     *
     * @return string|null
     */
    private function formatTime(mixed $value): ?string
    {
        if (null === $value || '' === $value) {
            return null;
        }

        return Carbon::parse($value)->format('H:i d/m/Y');
    }
}
