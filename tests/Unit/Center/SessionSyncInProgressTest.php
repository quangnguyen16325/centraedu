<?php

namespace Tests\Unit\Center;

use App\Services\Center\CenterClassSessionSyncService;
use Carbon\Carbon;
use ReflectionMethod;
use Tests\TestCase;

class SessionSyncInProgressTest extends TestCase
{
    /**
     * Keep a session that already started but has not ended.
     *
     * @return void
     */
    public function testInProgressSessionHasNotEnded(): void
    {
        $this->assertFalse($this->hasEnded(
            ['ngay_hoc' => '2026-11-08', 'gio_bat_dau' => '08:00:00', 'gio_ket_thuc' => '10:00:00'],
            '2026-11-08 09:30:00'
        ));
    }

    /**
     * Skip a session that has already ended.
     *
     * @return void
     */
    public function testFinishedSessionHasEnded(): void
    {
        $this->assertTrue($this->hasEnded(
            ['ngay_hoc' => '2026-11-08', 'gio_bat_dau' => '08:00:00', 'gio_ket_thuc' => '10:00:00'],
            '2026-11-08 10:00:00'
        ));
    }

    /**
     * Keep a session that starts later today.
     *
     * @return void
     */
    public function testUpcomingSessionHasNotEnded(): void
    {
        $this->assertFalse($this->hasEnded(
            ['ngay_hoc' => '2026-11-08', 'gio_bat_dau' => '20:00:00', 'gio_ket_thuc' => '21:00:00'],
            '2026-11-08 09:30:00'
        ));
    }

    /**
     * Call the private ended check on the sync service.
     *
     * @param array $session
     * @param string $now
     *
     * @return bool
     */
    private function hasEnded(array $session, string $now): bool
    {
        $service = $this->app->make(CenterClassSessionSyncService::class);
        $method = new ReflectionMethod($service, 'hasExpectedSessionEnded');

        return $method->invoke($service, $session, Carbon::parse($now));
    }
}
