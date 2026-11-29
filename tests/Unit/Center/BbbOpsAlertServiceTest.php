<?php

namespace Tests\Unit\Center;

use App\Constants\BbbOpsConstants;
use App\Mail\BbbOpsAlertMail;
use App\Repository\Center\BbbOpsCheckRepository;
use App\Services\Center\BbbOpsAlertService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BbbOpsAlertServiceTest extends TestCase
{
    /**
     * Do not alert on the first failure.
     *
     * @return void
     */
    public function testFirstFailureDoesNotAlert(): void
    {
        $now = Carbon::parse('2026-11-08 10:00:00');

        $next = $this->service()->nextState(null, $this->checkResult(BbbOpsConstants::STATUS_FAIL), $now);

        $this->assertNull($next['event']);
        $this->assertSame(1, $next['row']['consecutive_failures']);
        $this->assertEquals($now, $next['row']['failing_since']);
        $this->assertNull($next['row']['alerted_at']);
    }

    /**
     * Alert once the failure repeats.
     *
     * @return void
     */
    public function testSecondFailureAlerts(): void
    {
        $now = Carbon::parse('2026-11-08 10:01:00');
        $previous = $this->previous(1, '2026-11-08 10:00:00', null);

        $next = $this->service()->nextState($previous, $this->checkResult(BbbOpsConstants::STATUS_FAIL), $now);

        $this->assertSame(BbbOpsConstants::EVENT_ALERT, $next['event']);
        $this->assertSame(2, $next['row']['consecutive_failures']);
        $this->assertSame('2026-11-08 10:00:00', $next['row']['failing_since']);
        $this->assertEquals($now, $next['row']['alerted_at']);
    }

    /**
     * Do not repeat an alert while the failure continues.
     *
     * @return void
     */
    public function testOngoingFailureDoesNotRepeatAlert(): void
    {
        $previous = $this->previous(5, '2026-11-08 10:00:00', '2026-11-08 10:01:00');

        $next = $this->service()->nextState(
            $previous,
            $this->checkResult(BbbOpsConstants::STATUS_FAIL),
            Carbon::parse('2026-11-08 10:05:00')
        );

        $this->assertNull($next['event']);
        $this->assertSame(6, $next['row']['consecutive_failures']);
        $this->assertSame('2026-11-08 10:01:00', $next['row']['alerted_at']);
    }

    /**
     * Send a recovery after an alerted failure clears.
     *
     * @return void
     */
    public function testRecoveryAfterAlert(): void
    {
        $previous = $this->previous(5, '2026-11-08 10:00:00', '2026-11-08 10:01:00');

        $next = $this->service()->nextState(
            $previous,
            $this->checkResult(BbbOpsConstants::STATUS_OK),
            Carbon::parse('2026-11-08 10:06:00')
        );

        $this->assertSame(BbbOpsConstants::EVENT_RECOVERY, $next['event']);
        $this->assertSame(0, $next['row']['consecutive_failures']);
        $this->assertNull($next['row']['failing_since']);
        $this->assertNull($next['row']['alerted_at']);
    }

    /**
     * Reset a single blip silently.
     *
     * @return void
     */
    public function testBlipRecoversSilently(): void
    {
        $previous = $this->previous(1, '2026-11-08 10:00:00', null);

        $next = $this->service()->nextState(
            $previous,
            $this->checkResult(BbbOpsConstants::STATUS_SKIPPED),
            Carbon::parse('2026-11-08 10:01:00')
        );

        $this->assertNull($next['event']);
        $this->assertSame(0, $next['row']['consecutive_failures']);
    }

    /**
     * Email every admin recipient once per run.
     *
     * @return void
     */
    public function testSendMailToAdminRecipients(): void
    {
        Mail::fake();
        config(['mail.admin.addresses' => ['ops@example.test', 'lead@example.test']]);

        $sent = $this->service()->sendMail([
            'alerts' => [$this->checkResult(BbbOpsConstants::STATUS_FAIL) + ['failing_since' => '10:00 08/11/2026']],
            'recoveries' => [],
        ]);

        $this->assertTrue($sent);
        Mail::assertSent(BbbOpsAlertMail::class, function (BbbOpsAlertMail $mail): bool {
            return $mail->hasTo('ops@example.test') && $mail->hasTo('lead@example.test');
        });
    }

    /**
     * Skip email when no admin recipient is configured.
     *
     * @return void
     */
    public function testSendMailWithoutRecipients(): void
    {
        Mail::fake();
        config(['mail.admin.addresses' => []]);

        $sent = $this->service()->sendMail([
            'alerts' => [$this->checkResult(BbbOpsConstants::STATUS_FAIL)],
            'recoveries' => [],
        ]);

        $this->assertFalse($sent);
        Mail::assertNothingSent();
    }

    /**
     * Build the service with a stubbed repository.
     *
     * @return BbbOpsAlertService
     */
    private function service(): BbbOpsAlertService
    {
        return new BbbOpsAlertService($this->createMock(BbbOpsCheckRepository::class));
    }

    /**
     * Build a check result.
     *
     * @param string $status
     *
     * @return array
     */
    private function checkResult(string $status): array
    {
        return [
            'key' => 'server:abc-1',
            'label' => 'Máy chủ online2.kotora.edu.vn (bbb2)',
            'status' => $status,
            'message' => 'Scalelite báo offline',
            'latency_ms' => null,
        ];
    }

    /**
     * Build a stored check state.
     *
     * @param int $failures
     * @param string|null $failingSince
     * @param string|null $alertedAt
     *
     * @return object
     */
    private function previous(int $failures, ?string $failingSince, ?string $alertedAt): object
    {
        return (object)[
            'consecutive_failures' => $failures,
            'failing_since' => $failingSince,
            'alerted_at' => $alertedAt,
        ];
    }
}
