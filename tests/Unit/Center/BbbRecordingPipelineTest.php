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
use App\Validators\Request\Api\BbbWebhookValidator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class BbbRecordingPipelineTest extends TestCase
{
    /**
     * Treat a recording as stuck after the meeting length plus one hour.
     *
     * @return void
     */
    public function testStuckRecordingsFollowMeetingLength(): void
    {
        $service = new BbbRecordingService($this->createMock(BbbRecordingRepository::class));
        $recordings = collect([
            (object)['id' => 1, 'started_at' => '2026-11-08 09:00:00', 'ended_at' => '2026-11-08 11:00:00'],
            (object)['id' => 2, 'started_at' => '2026-11-08 11:00:00', 'ended_at' => '2026-11-08 11:10:00'],
            (object)['id' => 3, 'started_at' => null, 'ended_at' => '2026-11-08 12:00:00'],
        ]);

        $stuck = $service->filterStuckRecordings($recordings, Carbon::parse('2026-11-08 12:45:00'));

        $this->assertSame([2], $stuck->pluck('id')->all());
    }

    /**
     * Create a pending recording only when someone joined the meeting.
     *
     * @return void
     */
    public function testMeetingEndedNeedsParticipants(): void
    {
        $repository = $this->createMock(BbbRecordingRepository::class);
        $repository->method('getFirstJoinedAt')->willReturnOnConsecutiveCalls(null, '2026-11-08 11:14:00');
        $repository->expects($this->once())->method('createPendingRecording')->willReturn(true);
        $service = new BbbRecordingService($repository);
        $session = (object)['id' => 6777, 'center_lhp_id' => 229];

        $this->assertFalse($service->markMeetingEnded($session, Carbon::parse('2026-11-08 11:58:00')));
        $this->assertTrue($service->markMeetingEnded($session, Carbon::parse('2026-11-08 11:58:00')));
    }

    /**
     * Move to the upload stage only for successful presentation publishes.
     *
     * @return void
     */
    public function testPublishedEventMarksUploading(): void
    {
        $repository = $this->createMock(BbbRecordingRepository::class);
        $repository->expects($this->once())
            ->method('markUploading')
            ->with(6777, 'abc-1', $this->anything())
            ->willReturn(true);
        $service = new BbbRecordingService($repository);
        $session = (object)['id' => 6777];
        $at = Carbon::parse('2026-11-08 12:05:00');

        $this->assertFalse($service->markPublished($session, ['record-id' => 'abc-1', 'workflow' => 'video'], $at));
        $this->assertFalse($service->markPublished($session, ['record-id' => 'abc-1', 'success' => false], $at));
        $this->assertTrue($service->markPublished($session, ['record-id' => 'abc-1', 'workflow' => 'presentation', 'success' => true], $at));
    }

    /**
     * Accept BBB recording events in webhooks and keep rejecting unknown events.
     *
     * @return void
     */
    public function testWebhookValidatorAcceptsRecordingEvents(): void
    {
        $validator = new BbbWebhookValidator();

        $payload = $validator->validate($this->webhookRequest('rap-publish-ended'));
        $this->assertSame('rap-publish-ended', $payload['events'][0]['data']['id']);

        $this->expectException(ValidationException::class);
        $validator->validate($this->webhookRequest('something-else'));
    }

    /**
     * Fail the pipeline check when a recording is stuck or failed.
     *
     * @return void
     */
    public function testPipelineCheck(): void
    {
        Carbon::setTestNow('2026-11-08 15:00:00');

        $ok = $this->pipelineResult(collect([
            (object)['id' => 1, 'session_id' => 7, 'ten_lop' => 'N5', 'started_at' => '2026-11-08 14:00:00', 'ended_at' => '2026-11-08 14:50:00'],
        ]), collect());
        $stuck = $this->pipelineResult(collect([
            (object)['id' => 1, 'session_id' => 7, 'ten_lop' => 'N5', 'started_at' => '2026-11-08 11:00:00', 'ended_at' => '2026-11-08 11:30:00'],
        ]), collect());
        $failed = $this->pipelineResult(collect(), collect([
            (object)['id' => 2, 'session_id' => 8, 'ten_lop' => 'N3', 'bbb_error_message' => 'upload failed'],
        ]));

        Carbon::setTestNow();

        $this->assertSame(BbbOpsConstants::STATUS_OK, $ok['status']);
        $this->assertSame(BbbOpsConstants::STATUS_FAIL, $stuck['status']);
        $this->assertStringContainsString('N5 #7', $stuck['message']);
        $this->assertSame(BbbOpsConstants::STATUS_FAIL, $failed['status']);
        $this->assertStringContainsString('N3 #8', $failed['message']);
    }

    /**
     * Run the ops checks with stubbed recordings and return the pipeline result.
     *
     * @param mixed $processing
     * @param mixed $failed
     *
     * @return array
     */
    private function pipelineResult(mixed $processing, mixed $failed): array
    {
        $bbbService = $this->createMock(BbbService::class);
        $bbbService->method('isConfigured')->willReturn(false);
        $scalelite = $this->createMock(ScaleliteAdminService::class);
        $scalelite->method('isConfigured')->willReturn(false);
        $recordingRepository = $this->createMock(BbbRecordingRepository::class);
        $recordingRepository->method('getProcessingRecordings')->willReturn($processing);
        $recordingRepository->method('getRecentFailedRecordings')->willReturn($failed);

        $captured = [];
        $alertService = $this->createMock(BbbOpsAlertService::class);
        $alertService->method('record')->willReturnCallback(function (array $results) use (&$captured): array {
            $captured = $results;

            return ['alerts' => [], 'recoveries' => []];
        });

        (new BbbOpsHandler(
            $bbbService,
            $scalelite,
            $alertService,
            $this->createMock(BbbOpsCheckRepository::class),
            $recordingRepository,
            new BbbRecordingService($recordingRepository)
        ))->runChecks();

        return array_column($captured, null, 'key')[BbbOpsConstants::CHECK_RECORDING_PIPELINE];
    }

    /**
     * Build a signed-looking webhook request with one event.
     *
     * @param string $eventId
     *
     * @return Request
     */
    private function webhookRequest(string $eventId): Request
    {
        return Request::create('/api/internal/bbb/webhooks', 'POST', [
            'domain' => 'online.kotora.edu.vn',
            'timestamp' => 1793931742500,
            'event' => json_encode([[
                'data' => [
                    'id' => $eventId,
                    'attributes' => [
                        'meeting' => ['external-meeting-id' => 'lms-session-6777'],
                        'record-id' => 'abc-1',
                    ],
                    'event' => ['ts' => 1793931742500],
                ],
            ]]),
        ]);
    }
}
