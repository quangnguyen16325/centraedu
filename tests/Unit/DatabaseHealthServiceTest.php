<?php

namespace Tests\Unit;

use App\Constants\DatabaseHealthConstants;
use App\Mail\SystemAlertMail;
use App\Services\DatabaseHealthService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class DatabaseHealthServiceTest extends TestCase
{
    private const ERROR = 'SQLSTATE[HY000] [2002] Connection timed out';

    /**
     * Wait for a second failure before alerting.
     *
     * @return void
     */
    public function testFirstFailureDoesNotAlert(): void
    {
        $next = (new DatabaseHealthService())->nextState([], self::ERROR, Carbon::parse('2026-11-08 09:00:00'));

        $this->assertNull($next['event']);
        $this->assertSame(1, $next['state']['failures']);
        $this->assertNotNull($next['state']['failing_since']);
    }

    /**
     * Alert on the second consecutive failure.
     *
     * @return void
     */
    public function testSecondFailureAlerts(): void
    {
        $service = new DatabaseHealthService();
        $first = $service->nextState([], self::ERROR, Carbon::parse('2026-11-08 09:00:00'));
        $second = $service->nextState($first['state'], self::ERROR, Carbon::parse('2026-11-08 09:01:00'));

        $this->assertSame(DatabaseHealthConstants::EVENT_ALERT, $second['event']);
        $this->assertSame($first['state']['failing_since'], $second['state']['failing_since']);
    }

    /**
     * Remind every 10 minutes, then every 30 minutes once the outage passes 30 minutes.
     *
     * @return void
     */
    public function testReminderSchedule(): void
    {
        $service = new DatabaseHealthService();
        $start = Carbon::parse('2026-11-08T09:00:00+07:00');
        $state = [];
        $alertMinutes = [];

        for ($minute = 0; $minute <= 95; $minute++) {
            $next = $service->nextState($state, self::ERROR, $start->copy()->addMinutes($minute));
            $state = $next['state'];

            if (DatabaseHealthConstants::EVENT_ALERT === $next['event']) {
                $alertMinutes[] = $minute;
            }
        }

        $this->assertSame([1, 11, 21, 31, 61, 91], $alertMinutes);
    }

    /**
     * Send a recovery after an alerted outage.
     *
     * @return void
     */
    public function testRecoveryAfterAlert(): void
    {
        $next = (new DatabaseHealthService())->nextState([
            'failures' => 3,
            'failing_since' => '2026-11-08T09:00:00+07:00',
            'last_alert_at' => '2026-11-08T09:01:00+07:00',
        ], null, Carbon::parse('2026-11-08T09:03:00+07:00'));

        $this->assertSame(DatabaseHealthConstants::EVENT_RECOVERY, $next['event']);
        $this->assertSame(0, $next['state']['failures']);
        $this->assertNull($next['state']['last_alert_at']);
    }

    /**
     * Stay silent when a single failure clears.
     *
     * @return void
     */
    public function testBlipRecoversSilently(): void
    {
        $next = (new DatabaseHealthService())->nextState([
            'failures' => 1,
            'failing_since' => '2026-11-08T09:00:00+07:00',
            'last_alert_at' => null,
        ], null, Carbon::parse('2026-11-08T09:01:00+07:00'));

        $this->assertNull($next['event']);
    }

    /**
     * Email the admin recipients about an outage.
     *
     * @return void
     */
    public function testSendAlertMail(): void
    {
        Mail::fake();
        config(['mail.admin.addresses' => ['ops@example.test']]);
        $state = [
            'failures' => 2,
            'failing_since' => '2026-11-08T09:00:00+07:00',
            'last_alert_at' => '2026-11-08T09:01:00+07:00',
            'last_error' => self::ERROR,
        ];

        $sent = (new DatabaseHealthService())->sendMail(
            DatabaseHealthConstants::EVENT_ALERT,
            [],
            $state,
            Carbon::parse('2026-11-08T09:01:00+07:00')
        );

        $this->assertTrue($sent);
        Mail::assertSent(SystemAlertMail::class, function (SystemAlertMail $mail): bool {
            return $mail->hasTo('ops@example.test')
                && $mail->isIncident
                && in_array('Lỗi: ' . self::ERROR, $mail->lines, true);
        });
    }
}
