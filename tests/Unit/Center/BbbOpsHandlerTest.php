<?php

namespace Tests\Unit\Center;

use App\Constants\BbbOpsConstants;
use App\Handler\Center\BbbOpsHandler;
use App\Repository\Center\BbbOpsCheckRepository;
use App\Repository\Center\BbbRecordingRepository;
use App\Services\BbbService;
use App\Services\Center\BbbOpsAlertService;
use App\Services\Center\BbbRecordingService;
use App\Services\Center\ScaleliteAdminService;
use Tests\TestCase;

class BbbOpsHandlerTest extends TestCase
{
    /**
     * Fail the capacity check when the only enabled server has no reported load.
     *
     * @return void
     */
    public function testCapacityFailsWithoutReportedLoad(): void
    {
        $results = $this->runWithServers([
            ['id' => 'a', 'host' => 'online.kotora.edu.vn', 'state' => 'enabled', 'online' => 'online', 'load' => null],
        ]);

        $this->assertSame(BbbOpsConstants::STATUS_FAIL, $results[BbbOpsConstants::CHECK_SCALELITE_CAPACITY]['status']);
        $this->assertSame(BbbOpsConstants::STATUS_FAIL, $results['server:a']['status']);
    }

    /**
     * Fail the capacity check when every server is cordoned or disabled.
     *
     * @return void
     */
    public function testCapacityFailsWhenNoServerIsEnabled(): void
    {
        $results = $this->runWithServers([
            ['id' => 'a', 'host' => 'online.kotora.edu.vn', 'state' => 'cordoned', 'online' => 'online', 'load' => '3.0'],
            ['id' => 'b', 'host' => 'online2.kotora.edu.vn', 'state' => 'disabled', 'online' => 'offline', 'load' => null],
        ]);

        $this->assertSame(BbbOpsConstants::STATUS_FAIL, $results[BbbOpsConstants::CHECK_SCALELITE_CAPACITY]['status']);
        $this->assertSame(BbbOpsConstants::STATUS_OK, $results['server:a']['status']);
        $this->assertSame(BbbOpsConstants::STATUS_SKIPPED, $results['server:b']['status']);
    }

    /**
     * Pass the capacity check when one server can take meetings.
     *
     * @return void
     */
    public function testCapacityPassesWithAvailableServer(): void
    {
        $results = $this->runWithServers([
            ['id' => 'a', 'host' => 'online.kotora.edu.vn', 'state' => 'enabled', 'online' => 'online', 'load' => '0.0'],
            ['id' => 'b', 'host' => 'online2.kotora.edu.vn', 'state' => 'disabled', 'online' => 'offline', 'load' => null],
        ]);

        $this->assertSame(BbbOpsConstants::STATUS_OK, $results[BbbOpsConstants::CHECK_SCALELITE_CAPACITY]['status']);
        $this->assertSame('online.kotora.edu.vn', $results[BbbOpsConstants::CHECK_SCALELITE_CAPACITY]['message']);
    }

    /**
     * Run the checks with a stubbed Scalelite server list and capture the results.
     *
     * @param array $servers
     *
     * @return array<string, array>
     */
    private function runWithServers(array $servers): array
    {
        $bbbService = $this->createMock(BbbService::class);
        $bbbService->method('isConfigured')->willReturn(true);
        $bbbService->method('getMeetings')->willReturn([]);

        $scalelite = $this->createMock(ScaleliteAdminService::class);
        $scalelite->method('isConfigured')->willReturn(true);
        $scalelite->method('getServers')->willReturn($servers);

        $captured = [];
        $alertService = $this->createMock(BbbOpsAlertService::class);
        $alertService->method('record')->willReturnCallback(
            function (array $results) use (&$captured): array {
                $captured = $results;

                return ['alerts' => [], 'recoveries' => []];
            }
        );
        $alertService->method('sendMail')->willReturn(false);

        $recordingRepository = $this->createMock(BbbRecordingRepository::class);
        $recordingRepository->method('getProcessingRecordings')->willReturn(collect());
        $recordingRepository->method('getRecentFailedRecordings')->willReturn(collect());

        $handler = new BbbOpsHandler(
            $bbbService,
            $scalelite,
            $alertService,
            $this->createMock(BbbOpsCheckRepository::class),
            $recordingRepository,
            $this->createMock(BbbRecordingService::class)
        );
        $handler->runChecks();

        return array_column($captured, null, 'key');
    }
}
