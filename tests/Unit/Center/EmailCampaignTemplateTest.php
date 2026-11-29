<?php

namespace Tests\Unit\Center;

use App\Constants\CenterNotificationConstants;
use App\Constants\EmailTemplateConstants;
use App\Jobs\SendNotificationEmailJob;
use App\Repository\Center\EmailTemplateRepository;
use App\Repository\Center\NotificationRepository;
use App\Service\FcmService;
use App\Service\NotificationService;
use App\Validators\Center\EmailTemplateValidator;
use App\Validators\Request\NotificationValidator;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Mockery;
use Tests\TestCase;

class EmailCampaignTemplateTest extends TestCase
{
    /**
     * Provide ten unique campaign templates without dynamic placeholders.
     *
     * @return void
     */
    public function testProvidesSafeDefaultCampaignTemplates(): void
    {
        $templates = EmailTemplateConstants::DEFAULT_CAMPAIGN_TEMPLATES;
        $codes = array_column($templates, 'code');

        $this->assertCount(10, $templates);
        $this->assertCount(10, array_unique($codes));

        foreach ($templates as $template) {
            $this->assertNotSame('', trim($template['name']));
            $this->assertNotSame('', trim($template['subject']));
            $this->assertStringContainsString('<p>', $template['body']);
            $this->assertStringNotContainsString('{{', $template['subject'] . $template['body']);
        }
    }

    /**
     * Require an email template whenever the email channel is selected.
     *
     * @return void
     */
    public function testRequiresTemplateForEmailChannel(): void
    {
        $this->expectException(ValidationException::class);

        (new NotificationValidator())->validateSendRequest(Request::create('/', 'POST', [
            'title' => 'Thông báo lịch học',
            'target' => CenterNotificationConstants::TARGET_ALL_STUDENTS,
            'channel_email' => '1',
        ]));
    }

    /**
     * Reject dynamic placeholders in administrator-managed templates.
     *
     * @return void
     */
    public function testRejectsDynamicTemplateFields(): void
    {
        $this->expectException(ValidationException::class);

        (new EmailTemplateValidator())->validateCreate(Request::create('/', 'POST', [
            'language' => EmailTemplateConstants::LANGUAGE_VI,
            'name' => 'Mẫu có biến',
            'subject' => 'Xin chào {{ho_ten}}',
            'body' => '<p>Nội dung Email.</p>',
            'status' => EmailTemplateConstants::STATUS_ACTIVE,
        ]));
    }

    /**
     * Dispatch the selected database template to every email batch.
     *
     * @return void
     */
    public function testDispatchesSelectedTemplateContent(): void
    {
        Bus::fake();
        $repository = Mockery::mock(NotificationRepository::class);
        $repository->shouldReceive('resolveNotificationEmails')->once()->andReturn([
            'student@example.test',
        ]);
        $service = new NotificationService($repository, Mockery::mock(FcmService::class));

        $service->deliver(44, CenterNotificationConstants::CHANNEL_EMAIL, CenterNotificationConstants::TARGET_ALL_STUDENTS, [
            'email_subject' => 'Thông báo khai giảng',
            'email_body' => '<h2>Thông báo khai giảng</h2><p>Nội dung từ database.</p>',
        ], 'Tiêu đề Web', 'Nội dung Web');

        Bus::assertDispatched(SendNotificationEmailJob::class, static function (SendNotificationEmailJob $job): bool {
            return 'Thông báo khai giảng' === $job->emailSubject
                && str_contains((string)$job->emailBody, 'Nội dung từ database.');
        });
    }

    /**
     * Send the selected template HTML instead of the hard-coded fallback view.
     *
     * @return void
     */
    public function testJobSendsDatabaseTemplateHtml(): void
    {
        $message = Mockery::mock();
        $message->shouldReceive('to')->once()->with('student@example.test')->andReturnSelf();
        $message->shouldReceive('subject')->once()->with('Thông báo lịch nghỉ')->andReturnSelf();
        Mail::shouldReceive('html')->once()->with(
            '<h2>Thông báo lịch nghỉ</h2>',
            Mockery::on(static function (callable $callback) use ($message): bool {
                $callback($message);

                return true;
            })
        );
        $notificationTable = Mockery::mock();
        $notificationTable->shouldReceive('where')->once()->with('id', 55)->andReturnSelf();
        $notificationTable->shouldReceive('increment')->once()->with('email_sent_count', 1);
        DB::shouldReceive('table')->once()->with('table_center_notification')->andReturn($notificationTable);

        (new SendNotificationEmailJob(
            ['student@example.test'],
            'Tiêu đề Web',
            'Nội dung Web',
            55,
            'Thông báo lịch nghỉ',
            '<h2>Thông báo lịch nghỉ</h2>'
        ))->handle();
    }

    /**
     * Run the schema and seed migrations twice without creating duplicates.
     *
     * @return void
     */
    public function testCampaignMigrationsAreIdempotent(): void
    {
        $originalConnection = config('database.default');
        config()->set('database.connections.a3121_testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]);
        DB::purge('a3121_testing');
        DB::setDefaultConnection('a3121_testing');

        try {
            Schema::create(EmailTemplateConstants::TABLE, static function (Blueprint $table): void {
                $table->id();
                $table->string('code', 100)->nullable()->unique();
                $table->string('language', 10);
                $table->string('name');
                $table->string('subject');
                $table->longText('body')->nullable();
                $table->string('status', 30);
                $table->string('created_by', 100)->nullable();
                $table->timestamps();
            });
            Schema::create('table_center_notification', static function (Blueprint $table): void {
                $table->id();
                $table->string('hinh_thuc', 20)->default('web');
            });

            $schemaMigration = require base_path(
                'database/migrations/2026_11_16_080000_add_email_template_to_center_notifications.php'
            );
            $seedMigration = require base_path(
                'database/migrations/2026_11_16_090000_seed_default_center_email_templates.php'
            );
            $schemaMigration->up();
            $seedMigration->up();
            $seedMigration->up();

            $this->assertTrue(Schema::hasColumn('table_center_notification', 'email_template_id'));
            $this->assertSame(10, DB::table(EmailTemplateConstants::TABLE)->count());
            $this->assertSame(
                10,
                DB::table(EmailTemplateConstants::TABLE)
                    ->where('status', EmailTemplateConstants::STATUS_ACTIVE)
                    ->count()
            );

            (require base_path(
                'database/migrations/2026_11_17_220000_add_category_and_system_templates_to_center_email_templates.php'
            ))->up();
            $this->assertSame(20, DB::table(EmailTemplateConstants::TABLE)->count());
            $this->assertCount(10, (new EmailTemplateRepository())->getActiveForNotificationComposer());
        } finally {
            DB::purge('a3121_testing');
            DB::setDefaultConnection($originalConnection);
        }
    }
}
