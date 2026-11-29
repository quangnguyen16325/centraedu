<?php

namespace Tests\Unit\Center;

use App\Constants\CenterNotificationSettingConstants;
use App\Constants\EmailTemplateConstants;
use App\Http\Middleware\CenterUserAuthorizationMiddleware;
use App\Validators\Center\EmailTemplateValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;
use Tests\Unit\Center\Concerns\CreatesNotificationSettingSchema;

class NotificationSettingHttpTest extends TestCase
{
    use CreatesNotificationSettingSchema;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createNotificationSettingSchema();
        $this->withoutMiddleware(CenterUserAuthorizationMiddleware::class);
        config()->set('mail.driver', 'array');
        app()->forgetInstance('mail.manager');
        app()->forgetInstance('mailer');
        Mail::clearResolvedInstances();
    }

    /**
     * Render the settings page with all five targets and both recipient types.
     *
     * @return void
     */
    public function testShowsSettingsPage(): void
    {
        $response = $this->withSession($this->adminSession())->get('/admincp/center/cai-dat-thong-bao');

        $response->assertOk();

        foreach (CenterNotificationSettingConstants::EVENT_LABELS as $label) {
            $response->assertSee($label);
        }
        $response->assertSee('Chứng chỉ – Giáo viên');
        $this->assertSame(
            count(CenterNotificationSettingConstants::DEFAULT_SETTINGS),
            substr_count($response->getContent(), 'class="ns-recipient"')
        );
    }

    /**
     * Save the whole settings matrix from the form.
     *
     * @return void
     */
    public function testSavesSettingsMatrix(): void
    {
        $templateId = $this->templateId('notify_exam_teacher_vi');
        $settings = [];

        foreach (CenterNotificationSettingConstants::EVENTS as $event) {
            foreach (CenterNotificationSettingConstants::RECIPIENTS as $recipient) {
                $settings[$event][$recipient] = ['in_app' => '0', 'email' => '0', 'email_template_id' => ''];
            }
        }
        $settings['exam']['teacher'] = ['in_app' => '1', 'email' => '1', 'email_template_id' => (string)$templateId];

        $this->withSession($this->adminSession())
            ->post('/admincp/center/cai-dat-thong-bao', ['settings' => $settings])
            ->assertRedirect(route(CenterNotificationSettingConstants::ROUTE_INDEX))
            ->assertSessionHas('flash_message', CenterNotificationSettingConstants::MESSAGE_SAVED);

        $exam = DB::table(CenterNotificationSettingConstants::TABLE)->where('event_key', 'exam')->where('recipient', 'teacher')->first();
        $this->assertTrue((bool)$exam->in_app_enabled);
        $this->assertTrue((bool)$exam->email_enabled);
        $this->assertSame($templateId, (int)$exam->email_template_id);
        $this->assertSame('staff@kotora.edu.vn', $exam->updated_by);
        $this->assertSame(1, DB::table(CenterNotificationSettingConstants::TABLE)->where('in_app_enabled', true)->count());
        $this->assertNull(DB::table(CenterNotificationSettingConstants::TABLE)->where('event_key', 'account')->where('recipient', 'student')->value('email_template_id'));
    }

    /**
     * Reject a campaign template for an automatic notification.
     *
     * @return void
     */
    public function testRejectsCampaignTemplate(): void
    {
        $campaignId = (int)DB::table(EmailTemplateConstants::TABLE)->where('category', EmailTemplateConstants::CATEGORY_CAMPAIGN)->value('id');

        $this->withSession($this->adminSession())
            ->from('/admincp/center/cai-dat-thong-bao')
            ->post('/admincp/center/cai-dat-thong-bao', ['settings' => ['exam' => ['teacher' => ['email' => '1', 'email_template_id' => (string)$campaignId]]]])
            ->assertSessionHasErrors(['settings.exam.teacher.email_template_id' => CenterNotificationSettingConstants::MESSAGE_TEMPLATE_INVALID]);
    }

    /**
     * Send a rendered test email with sample values.
     *
     * @return void
     */
    public function testSendsRenderedTestEmail(): void
    {
        $this->withSession($this->adminSession())
            ->postJson('/admincp/center/cai-dat-thong-bao/gui-thu', [
                'event' => 'certificate',
                'recipient' => 'student',
                'email' => 'qa@example.com',
                'email_template_id' => $this->templateId('notify_certificate_student_vi'),
            ])
            ->assertOk()
            ->assertJson(['status' => 1, 'message' => 'Đã gửi email thử tới qa@example.com.']);

        $messages = app('mailer')->getSymfonyTransport()->messages();
        $this->assertCount(1, $messages);
        $message = $messages[0]->getOriginalMessage();
        $this->assertSame('[Trung tâm ABC] Chúc mừng bạn nhận chứng chỉ Chứng nhận hoàn thành khóa Tiếng Nhật N4', $message->getSubject());
        $this->assertStringContainsString('Xin chào Nguyễn Văn A', $message->getHtmlBody());
        $this->assertStringContainsString('CC-2026-0001', $message->getHtmlBody());
        $this->assertStringNotContainsString('{{', $message->getHtmlBody());
    }

    /**
     * Validate the test email address before sending.
     *
     * @return void
     */
    public function testRejectsInvalidTestEmail(): void
    {
        $this->withSession($this->adminSession())
            ->postJson('/admincp/center/cai-dat-thong-bao/gui-thu', ['event' => 'exam', 'recipient' => 'teacher', 'email' => 'not-an-email'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    /**
     * Allow supported variables only in system templates.
     *
     * @return void
     */
    public function testSystemTemplatesAcceptOnlySupportedVariables(): void
    {
        $validator = new EmailTemplateValidator();
        $base = ['language' => 'vi', 'name' => 'Mẫu thử', 'status' => 'active'];

        $validated = $validator->validateCreate(Request::create('/', 'POST', $base + [
            'category' => EmailTemplateConstants::CATEGORY_SYSTEM,
            'subject' => 'Lịch thi {{ten_bai_thi}}',
            'body' => '<p>Xin chào {{ ten_nguoi_nhan }}</p>',
        ]));
        $this->assertSame(EmailTemplateConstants::CATEGORY_SYSTEM, $validated['category']);

        try {
            $validator->validateCreate(Request::create('/', 'POST', $base + [
                'category' => EmailTemplateConstants::CATEGORY_SYSTEM,
                'subject' => 'Lịch thi',
                'body' => '<p>{{ho_ten}} {{ten_lop}}</p>',
            ]));
            $this->fail('Unknown variables must be rejected.');
        } catch (ValidationException $e) {
            $this->assertSame(['Mẫu có biến không được hỗ trợ: {{ho_ten}}.'], $e->errors()['body']);
        }

        $this->expectException(ValidationException::class);
        $validator->validateCreate(Request::create('/', 'POST', $base + [
            'subject' => 'Ưu đãi',
            'body' => '<p>{{ten_nguoi_nhan}}</p>',
        ]));
    }

    /**
     * Build a signed-in admin session.
     *
     * @return array
     */
    private function adminSession(): array
    {
        return [
            'emailtrungtam' => 'admin',
            'emailadmin' => 'staff@kotora.edu.vn',
            'email' => 'staff@kotora.edu.vn',
        ];
    }

    /**
     * Get a seeded template id by code.
     *
     * @param string $code
     *
     * @return int
     */
    private function templateId(string $code): int
    {
        return (int)DB::table(EmailTemplateConstants::TABLE)->where('code', $code)->value('id');
    }
}
