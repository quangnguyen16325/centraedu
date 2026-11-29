<?php

namespace Tests\Unit\Center;

use App\Constants\CenterMeetingAccessConstants;
use App\Handler\Center\BbbWebhookHandler;
use App\Repository\Center\BbbRecordingRepository;
use App\Repository\Center\BbbWebhookRepository;
use App\Repository\Center\CenterOnlineSessionLifecycleRepository;
use App\Services\BbbPrejoinService;
use App\Services\Center\BbbRecordingService;
use App\Services\Center\OnlineAttendanceService;
use App\Validators\Request\Api\BbbWebhookValidator;
use InvalidArgumentException;
use ReflectionMethod;
use Tests\TestCase;

class BbbServerHostsTest extends TestCase
{
    private const LB_URL = 'https://lb.kotora.edu.vn/bigbluebutton/api/';
    private const BBB1_URL = 'https://online.kotora.edu.vn/bigbluebutton/api/';

    /**
     * Accept playback links from the BBB API host when no server hosts are configured.
     *
     * @return void
     */
    public function testRecordingAcceptsApiHostWithoutServerHosts(): void
    {
        config(['bbb.url' => self::BBB1_URL, 'bbb.server_hosts' => []]);

        $result = $this->recordingService()->storeCallback(
            $this->recordingPayload('https://online.kotora.edu.vn/playback/presentation/2.3/abc-1')
        );

        $this->assertSame(1, $result['id']);
    }

    /**
     * Accept playback links from a configured BBB server behind Scalelite.
     *
     * @return void
     */
    public function testRecordingAcceptsConfiguredServerHost(): void
    {
        config([
            'bbb.url' => self::LB_URL,
            'bbb.server_hosts' => ['online.kotora.edu.vn', 'online2.kotora.edu.vn'],
        ]);

        $service = $this->recordingService();

        $this->assertSame(1, $service->storeCallback(
            $this->recordingPayload('https://online.kotora.edu.vn/playback/presentation/2.3/abc-1')
        )['id']);
        $this->assertSame(1, $service->storeCallback(
            $this->recordingPayload('https://ONLINE2.kotora.edu.vn/playback/presentation/2.3/abc-1')
        )['id']);
    }

    /**
     * Reject playback links from hosts outside the configured list.
     *
     * @return void
     */
    public function testRecordingRejectsUnknownHost(): void
    {
        config(['bbb.url' => self::LB_URL, 'bbb.server_hosts' => ['online.kotora.edu.vn']]);

        $this->expectException(InvalidArgumentException::class);

        $this->recordingService()->storeCallback(
            $this->recordingPayload('https://online3.kotora.edu.vn/playback/presentation/2.3/abc-1')
        );
    }

    /**
     * Reject playback links on a non-default port for configured server hosts.
     *
     * @return void
     */
    public function testRecordingRejectsServerHostOnOtherPort(): void
    {
        config(['bbb.url' => self::LB_URL, 'bbb.server_hosts' => ['online.kotora.edu.vn']]);

        $this->expectException(InvalidArgumentException::class);

        $this->recordingService()->storeCallback(
            $this->recordingPayload('https://online.kotora.edu.vn:8443/playback/presentation/2.3/abc-1')
        );
    }

    /**
     * Use the BBB API host for prejoin links when no prejoin base URL is configured.
     *
     * @return void
     */
    public function testPrejoinFallsBackToApiHost(): void
    {
        config(['bbb.url' => self::BBB1_URL, 'bbb.prejoin_base_url' => '']);

        $this->assertStringStartsWith('https://online.kotora.edu.vn/prejoin/', $this->issuePrejoin());
    }

    /**
     * Use the configured prejoin base URL instead of the Scalelite host.
     *
     * @return void
     */
    public function testPrejoinUsesConfiguredBaseUrl(): void
    {
        config(['bbb.url' => self::LB_URL, 'bbb.prejoin_base_url' => 'https://online.kotora.edu.vn']);

        $this->assertStringStartsWith('https://online.kotora.edu.vn/prejoin/', $this->issuePrejoin());
    }

    /**
     * Accept webhooks from the API host and every configured BBB server host.
     *
     * @return void
     */
    public function testWebhookDomainAcceptsConfiguredHosts(): void
    {
        config([
            'bbb.url' => self::LB_URL,
            'bbb.webhook_domain' => 'online.kotora.edu.vn',
            'bbb.server_hosts' => ['online.kotora.edu.vn', 'online2.kotora.edu.vn'],
        ]);

        $this->assertTrue($this->hasValidWebhookDomain('online.kotora.edu.vn'));
        $this->assertTrue($this->hasValidWebhookDomain('Online2.kotora.edu.vn'));
        $this->assertFalse($this->hasValidWebhookDomain('online3.kotora.edu.vn'));
    }

    /**
     * Keep the single-host webhook check when no server hosts are configured.
     *
     * @return void
     */
    public function testWebhookDomainWithoutServerHosts(): void
    {
        config(['bbb.url' => self::BBB1_URL, 'bbb.webhook_domain' => '', 'bbb.server_hosts' => []]);

        $this->assertTrue($this->hasValidWebhookDomain('online.kotora.edu.vn'));
        $this->assertFalse($this->hasValidWebhookDomain('online2.kotora.edu.vn'));
        $this->assertFalse($this->hasValidWebhookDomain(''));
    }

    /**
     * Build a recording service with a stubbed repository.
     *
     * @return BbbRecordingService
     */
    private function recordingService(): BbbRecordingService
    {
        $repository = $this->createMock(BbbRecordingRepository::class);
        $repository->method('findSessionByMeetingId')->willReturn((object)['id' => 10]);
        $repository->method('saveCallback')->willReturn(['id' => 1, 'duplicate' => false]);

        return new BbbRecordingService($repository);
    }

    /**
     * Build a completed recording callback payload.
     *
     * @param string $playbackUrl
     *
     * @return array
     */
    private function recordingPayload(string $playbackUrl): array
    {
        return [
            'event_id' => 'event-1',
            'meeting_id' => 'lms-session-10',
            'recording_id' => 'abc-1',
            'file_id' => 'folder-1',
            'file_url' => 'https://drive.google.com/drive/folders/folder-1',
            'playback_url' => $playbackUrl,
            'size_bytes' => 1024,
            'duration_seconds' => 60,
            'format' => 'presentation',
            'status' => 'ready',
        ];
    }

    /**
     * Issue a prejoin URL for a test student.
     *
     * @return string
     */
    private function issuePrejoin(): string
    {
        return (new BbbPrejoinService())->issue(
            (object)['id' => 10, 'center_lhp_id' => 20],
            [
                'role' => CenterMeetingAccessConstants::ROLE_STUDENT,
                'id' => '30',
                'name' => 'Hoc vien',
            ]
        );
    }

    /**
     * Call the private webhook domain check.
     *
     * @param string $domain
     *
     * @return bool
     */
    private function hasValidWebhookDomain(string $domain): bool
    {
        $handler = new BbbWebhookHandler(
            $this->createMock(BbbWebhookValidator::class),
            $this->createMock(BbbWebhookRepository::class),
            $this->createMock(CenterOnlineSessionLifecycleRepository::class),
            $this->createMock(OnlineAttendanceService::class),
            $this->createMock(BbbRecordingService::class)
        );

        return (new ReflectionMethod($handler, 'hasValidDomain'))->invoke($handler, $domain);
    }
}
