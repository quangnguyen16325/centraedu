<?php

namespace Tests\Unit\Center;

use App\Constants\CenterNotificationConstants;
use App\Handler\Center\Notification\NotificationHandler;
use App\Repository\Center\EmailTemplateRepository;
use App\Repository\Center\NotificationRepository;
use App\Repository\Center\NotificationTemplateRepository;
use App\Service\NotificationService;
use App\Validators\Request\NotificationValidator;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Mockery;
use Tests\TestCase;

class SystemPopupNotificationTest extends TestCase
{
    /**
     * Build popup data and automatically include the web channel.
     *
     * @return void
     */
    public function testBuildsScheduledPopupPayload(): void
    {
        $emailTemplateRepository = Mockery::mock(EmailTemplateRepository::class);
        $emailTemplateRepository->shouldReceive('findActiveById')->once()->with(12)->andReturn((object)[
            'id' => 12,
            'subject' => 'Thông báo bảo trì',
            'body' => '<p>Hệ thống tạm dừng trong 15 phút.</p>',
        ]);
        $handler = new NotificationHandler(
            Mockery::mock(NotificationRepository::class),
            new NotificationValidator(),
            Mockery::mock(NotificationService::class),
            $emailTemplateRepository,
            Mockery::mock(NotificationTemplateRepository::class)
        );
        $request = Request::create('/', 'POST', [
            'title' => 'Bảo trì hệ thống',
            'content' => 'Hệ thống tạm dừng trong 15 phút.',
            'loai' => CenterNotificationConstants::TYPE_WARNING,
            'target' => CenterNotificationConstants::TARGET_ALL,
            'channel_email' => '1',
            'email_template_id' => '12',
            'show_as_popup' => '1',
            'popup_starts_at' => '2026-11-15 20:00:00',
            'popup_ends_at' => '2026-11-15 21:00:00',
        ]);

        $payload = $handler->buildSendPayload($request, 'admin@example.com');

        $this->assertTrue($payload['notification']['show_as_popup']);
        $this->assertSame('2026-11-15 20:00:00', $payload['notification']['popup_starts_at']);
        $this->assertSame('2026-11-15 21:00:00', $payload['notification']['popup_ends_at']);
        $this->assertSame('email,web', $payload['notification']['hinh_thuc']);
        $this->assertSame(12, $payload['notification']['email_template_id']);
        $this->assertSame(
            '<p>Hệ thống tạm dừng trong 15 phút.</p>',
            $payload['delivery']['params']['email_body']
        );
    }

    /**
     * Reject a popup schedule ending before it starts.
     *
     * @return void
     */
    public function testRejectsInvalidPopupSchedule(): void
    {
        $this->expectException(ValidationException::class);

        (new NotificationValidator())->validateSendRequest(Request::create('/', 'POST', [
            'title' => 'Bảo trì hệ thống',
            'target' => CenterNotificationConstants::TARGET_ALL,
            'show_as_popup' => '1',
            'popup_starts_at' => '2026-11-15 21:00:00',
            'popup_ends_at' => '2026-11-15 20:00:00',
        ]));
    }
}
