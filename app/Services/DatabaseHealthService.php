<?php

namespace App\Services;

use App\Constants\DatabaseHealthConstants;
use App\Mail\SystemAlertMail;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class DatabaseHealthService
{
    /**
     * Run a trivial query on the default connection.
     *
     * @return string|null
     */
    public function ping(): ?string
    {
        try {
            DB::connection()->select('select 1');
        } catch (Throwable $exception) {
            return mb_substr($exception->getMessage(), 0, 300);
        }

        return null;
    }

    /**
     * Load the stored health state from disk.
     *
     * @return array
     */
    public function loadState(): array
    {
        $path = storage_path(DatabaseHealthConstants::STATE_FILE);
        $state = is_file($path) ? json_decode((string)file_get_contents($path), true) : null;

        return is_array($state) ? $state : $this->emptyState();
    }

    /**
     * Save the health state to disk.
     *
     * @param array $state
     *
     * @return void
     */
    public function saveState(array $state): void
    {
        $path = storage_path(DatabaseHealthConstants::STATE_FILE);

        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0775, true);
        }

        file_put_contents($path, json_encode($state, JSON_PRETTY_PRINT), LOCK_EX);
    }

    /**
     * Compute the next health state and whether an alert or recovery email is due.
     *
     * @param array $state
     * @param string|null $error
     * @param CarbonInterface $now
     *
     * @return array{state: array, event: string|null}
     */
    public function nextState(array $state, ?string $error, CarbonInterface $now): array
    {
        $state = array_merge($this->emptyState(), $state);

        if (null === $error) {
            return [
                'state' => array_merge($this->emptyState(), ['checked_at' => $now->toIso8601String()]),
                'event' => null !== $state['last_alert_at'] ? DatabaseHealthConstants::EVENT_RECOVERY : null,
            ];
        }

        $state['failures'] = (int)$state['failures'] + 1;
        $state['failing_since'] ??= $now->toIso8601String();
        $state['last_error'] = $error;
        $state['checked_at'] = $now->toIso8601String();

        $isDue = null === $state['last_alert_at']
            || Carbon::parse($state['last_alert_at'])
                ->addMinutes($this->reminderInterval($state['failing_since'], $state['last_alert_at']))
                ->lessThanOrEqualTo($now);

        if ($state['failures'] < DatabaseHealthConstants::ALERT_AFTER_FAILURES || !$isDue) {
            return ['state' => $state, 'event' => null];
        }

        $state['last_alert_at'] = $now->toIso8601String();

        return ['state' => $state, 'event' => DatabaseHealthConstants::EVENT_ALERT];
    }

    /**
     * Email the admins about a database outage or recovery.
     *
     * @param string $event
     * @param array $previous
     * @param array $current
     * @param CarbonInterface $now
     *
     * @return bool
     */
    public function sendMail(string $event, array $previous, array $current, CarbonInterface $now): bool
    {
        $recipients = (array)config('mail.admin.addresses', []);
        $connection = config('database.default') . ' (' . config('database.connections.' . config('database.default') . '.host') . ')';

        if ([] === $recipients) {
            Log::warning('Database health email not sent: MAIL_ADMIN_ADDRESS is empty.', ['event' => $event]);

            return false;
        }

        $isAlert = DatabaseHealthConstants::EVENT_ALERT === $event;
        $failingSince = $isAlert ? $current['failing_since'] : $previous['failing_since'];
        $minutes = null === $failingSince ? null : (int)Carbon::parse($failingSince)->diffInMinutes($now);
        $lines = [
            'Kết nối: ' . $connection,
            'Bắt đầu lỗi: ' . (null === $failingSince ? 'không rõ' : Carbon::parse($failingSince)->format('H:i d/m/Y')),
            'Thời gian lỗi: ' . (null === $minutes ? 'không rõ' : $minutes . ' phút'),
        ];

        if ($isAlert) {
            $lines[] = 'Lỗi: ' . $current['last_error'];
            $lines[] = 'Nếu vẫn lỗi, email tiếp theo sau '
                . $this->reminderInterval($current['failing_since'], $current['last_alert_at'])
                . ' phút (10 phút một lần, sau 30 phút lỗi thì 30 phút một lần).';
        }

        $mail = new SystemAlertMail(
            $isAlert ? '[DB] Mất kết nối cơ sở dữ liệu' : '[DB] Đã kết nối lại cơ sở dữ liệu',
            $isAlert ? 'Website không kết nối được MySQL' : 'MySQL đã kết nối lại',
            $lines,
            $isAlert
        );

        try {
            Mail::to($recipients)->send($mail);
        } catch (Throwable $exception) {
            Log::error('Database health email failed: ' . $exception->getMessage());

            return false;
        }

        return true;
    }

    /**
     * Minutes to wait after an alert before reminding again.
     *
     * @param string|null $failingSince
     * @param string|null $lastAlertAt
     *
     * @return int
     */
    public function reminderInterval(?string $failingSince, ?string $lastAlertAt): int
    {
        if (null === $failingSince || null === $lastAlertAt) {
            return DatabaseHealthConstants::REMIND_EVERY_MINUTES;
        }

        $outageMinutes = Carbon::parse($failingSince)->diffInMinutes(Carbon::parse($lastAlertAt));

        return $outageMinutes < DatabaseHealthConstants::SLOW_REMIND_AFTER_MINUTES
            ? DatabaseHealthConstants::REMIND_EVERY_MINUTES
            : DatabaseHealthConstants::SLOW_REMIND_EVERY_MINUTES;
    }

    /**
     * Build the default health state.
     *
     * @return array
     */
    private function emptyState(): array
    {
        return [
            'failures' => 0,
            'failing_since' => null,
            'last_alert_at' => null,
            'last_error' => null,
            'checked_at' => null,
        ];
    }
}
