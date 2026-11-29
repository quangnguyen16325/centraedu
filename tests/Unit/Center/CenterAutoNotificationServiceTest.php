<?php

namespace Tests\Unit\Center;

use App\Constants\CenterNotificationConstants;
use App\Constants\CenterNotificationSettingConstants;
use App\Constants\EmailTemplateConstants;
use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use App\Handler\Center\Online\CenterOnlineSessionHandler;
use App\Jobs\SendNotificationEmailJob;
use App\Mail\CenterStudentAccountMail;
use App\Repository\Center\EmailTemplateRepository;
use App\Services\Center\CenterAutoNotificationService;
use App\Services\Center\CenterStudentAccountEmailService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;
use Tests\Unit\Center\Concerns\CreatesNotificationSettingSchema;

class CenterAutoNotificationServiceTest extends TestCase
{
    use CreatesNotificationSettingSchema;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createNotificationSettingSchema();
        Queue::fake();
    }

    /**
     * Seed ten system templates and default settings that keep current behaviour.
     *
     * @return void
     */
    public function testMigrationsSeedSystemTemplatesAndDefaults(): void
    {
        $settings = DB::table(CenterNotificationSettingConstants::TABLE)->get()->keyBy(static fn ($row): string => $row->event_key . ':' . $row->recipient);

        $expectedCount = count(CenterNotificationSettingConstants::DEFAULT_SETTINGS);
        $this->assertSame(10, DB::table(EmailTemplateConstants::TABLE)->where('category', EmailTemplateConstants::CATEGORY_SYSTEM)->count());
        $this->assertSame(10, DB::table(EmailTemplateConstants::TABLE)->where('category', EmailTemplateConstants::CATEGORY_CAMPAIGN)->count());
        $this->assertCount($expectedCount, $settings);
        $this->assertTrue((bool)$settings['account:student']->email_enabled);
        $this->assertNull($settings['account:student']->email_template_id);
        $this->assertTrue((bool)$settings['course_class:student']->in_app_enabled);
        $this->assertFalse((bool)$settings['course_class:student']->email_enabled);
        $this->assertFalse((bool)$settings['online_class:teacher']->in_app_enabled);
        $this->assertNotNull($settings['certificate:teacher']->email_template_id);
        $this->assertSame(
            10,
            app(EmailTemplateRepository::class)->getActiveForNotificationComposer()->count(),
            'The send form must only list campaign templates.'
        );

        (require base_path('database/migrations/2026_11_17_220000_add_category_and_system_templates_to_center_email_templates.php'))->up();
        (require base_path('database/migrations/2026_11_17_220100_create_table_center_notification_settings.php'))->up();
        $this->assertSame(20, DB::table(EmailTemplateConstants::TABLE)->count());
        $this->assertSame($expectedCount, DB::table(CenterNotificationSettingConstants::TABLE)->count());
    }

    /**
     * Keep in-app class notifications identical by default and send no email.
     *
     * @return void
     */
    public function testDefaultSettingsKeepInAppOnly(): void
    {
        $id = $this->service()->notifyClassStudents(CenterNotificationSettingConstants::EVENT_COURSE_CLASS, 21, [
            'title' => 'Thông báo hoãn học lớp Tiếng Nhật N4',
            'content' => 'Buổi học ngày 20/11/2026 tạm nghỉ.',
            'loai' => 'warning',
            'sent_by' => 'admin',
        ], ['ten_lop' => 'Tiếng Nhật N4']);

        $row = DB::table('table_center_notification')->find($id);
        $this->assertSame('Thông báo hoãn học lớp Tiếng Nhật N4', $row->title);
        $this->assertSame('warning', $row->loai);
        $this->assertSame(CenterNotificationConstants::CHANNEL_WEB, $row->hinh_thuc);
        $this->assertSame(CenterNotificationConstants::TARGET_CLASS, $row->target);
        $this->assertSame(21, (int)$row->center_lhp_id);
        $this->assertSame('admin', $row->sent_by);
        Queue::assertNothingPushed();
    }

    /**
     * Queue one personalised, escaped email per active student with an email address.
     *
     * @return void
     */
    public function testEmailUsesSelectedTemplatePerRecipient(): void
    {
        $this->setNotificationSetting(CenterNotificationSettingConstants::EVENT_COURSE_CLASS, CenterNotificationSettingConstants::RECIPIENT_STUDENT, true, true, 'notify_course_class_student_vi');

        $id = $this->service()->notifyClassStudents(CenterNotificationSettingConstants::EVENT_COURSE_CLASS, 21, [
            'title' => 'Thông báo lịch học bù - Tiếng Nhật N4',
            'content' => 'Lớp học bù <b>ngày 22/11</b> & phòng 301.',
        ], ['ten_lop' => 'Tiếng Nhật N4']);

        $this->assertSame('web,email', DB::table('table_center_notification')->where('id', $id)->value('hinh_thuc'));
        Queue::assertPushed(SendNotificationEmailJob::class, 2);
        Queue::assertPushed(SendNotificationEmailJob::class, function (SendNotificationEmailJob $job) use ($id): bool {
            return ['an@example.com'] === $job->emails
                && $id === $job->notificationId
                && '[Trung tâm ABC] Thông báo lịch học bù - Tiếng Nhật N4' === $job->emailSubject
                && str_contains($job->emailBody, 'Xin chào Nguyễn An')
                && str_contains($job->emailBody, 'Lớp học bù &lt;b&gt;ngày 22/11&lt;/b&gt; &amp; phòng 301.')
                && !str_contains($job->emailBody, '{{');
        });
        Queue::assertPushed(SendNotificationEmailJob::class, static fn (SendNotificationEmailJob $job): bool => ['binh@example.com'] === $job->emails);
    }

    /**
     * Send nothing when both channels are disabled.
     *
     * @return void
     */
    public function testDisabledSettingSendsNothing(): void
    {
        $this->setNotificationSetting(CenterNotificationSettingConstants::EVENT_COURSE_CLASS, CenterNotificationSettingConstants::RECIPIENT_TEACHER, false, false);

        $this->assertNull($this->service()->notifyTeacher(CenterNotificationSettingConstants::EVENT_COURSE_CLASS, 7, ['title' => 'Duyệt đơn báo nghỉ']));
        $this->assertSame(0, DB::table('table_center_notification')->count());
        Queue::assertNothingPushed();
    }

    /**
     * Queue email without an in-app row when only email is enabled.
     *
     * @return void
     */
    public function testEmailOnlySettingSkipsInAppRow(): void
    {
        $this->setNotificationSetting(CenterNotificationSettingConstants::EVENT_ONLINE_CLASS, CenterNotificationSettingConstants::RECIPIENT_TEACHER, false, true, 'notify_online_class_teacher_vi');

        $this->service()->notifyTeacherByEmail(CenterNotificationSettingConstants::EVENT_ONLINE_CLASS, 'mai.gv@example.com', ['title' => 'Lịch dạy trực tuyến mới'], [
            'ten_lop' => 'Tiếng Nhật N4',
            'ngay_hoc' => '20/11/2026',
        ]);

        $this->assertSame(0, DB::table('table_center_notification')->count());
        Queue::assertPushed(SendNotificationEmailJob::class, static function (SendNotificationEmailJob $job): bool {
            return ['mai.gv@example.com'] === $job->emails
                && 0 === $job->notificationId
                && str_contains($job->emailBody, 'Kính gửi Trần Thị Mai')
                && str_contains($job->emailBody, '20/11/2026');
        });
    }

    /**
     * Use the built-in credentials email until an account template is selected.
     *
     * @return void
     */
    public function testAccountEmailUsesBuiltInSenderUntilTemplateIsSelected(): void
    {
        $calls = 0;
        $sender = static function () use (&$calls): void {
            $calls++;
        };

        $this->service()->notifyStudent(CenterNotificationSettingConstants::EVENT_ACCOUNT, 'HV001', ['title' => 'Tài khoản'], [], $sender);
        $this->assertSame(1, $calls);
        Queue::assertNothingPushed();

        $this->setNotificationSetting(CenterNotificationSettingConstants::EVENT_ACCOUNT, CenterNotificationSettingConstants::RECIPIENT_STUDENT, false, true, 'notify_account_student_vi');
        $this->service()->notifyStudent(CenterNotificationSettingConstants::EVENT_ACCOUNT, 'HV001', ['title' => 'Tài khoản'], [
            'tai_khoan' => 'an@example.com',
            'mat_khau' => 'Abc@123',
        ], $sender);

        $this->assertSame(1, $calls);
        Queue::assertPushed(SendNotificationEmailJob::class, static function (SendNotificationEmailJob $job): bool {
            return str_contains($job->emailBody, 'an@example.com') && str_contains($job->emailBody, 'Abc@123');
        });
    }

    /**
     * Route student account credentials through the account setting.
     *
     * @return void
     */
    public function testStudentAccountServiceRespectsDisabledSetting(): void
    {
        Mail::fake();
        $this->app->instance('request', Request::create('https://kotora.edu.vn/dang-ky', 'POST'));

        $this->setNotificationSetting(CenterNotificationSettingConstants::EVENT_ACCOUNT, CenterNotificationSettingConstants::RECIPIENT_STUDENT, false, false);
        app(CenterStudentAccountEmailService::class)->sendRegistrationWelcome('an@example.com', 'Nguyễn An');
        Mail::assertNothingSent();

        $this->setNotificationSetting(CenterNotificationSettingConstants::EVENT_ACCOUNT, CenterNotificationSettingConstants::RECIPIENT_STUDENT, false, true, 'notify_account_student_vi');
        app(CenterStudentAccountEmailService::class)->sendRegistrationWelcome('an@example.com', 'Nguyễn An');

        Mail::assertSent(CenterStudentAccountMail::class, static fn (CenterStudentAccountMail $mail): bool => $mail->hasTo('an@example.com'));
    }

    /**
     * Fall back to built-in defaults when the settings table is missing.
     *
     * @return void
     */
    public function testFallsBackToDefaultsWhenSettingsTableIsMissing(): void
    {
        Schema::drop(CenterNotificationSettingConstants::TABLE);
        $service = $this->service();

        $this->assertTrue($service->getSetting(CenterNotificationSettingConstants::EVENT_COURSE_CLASS, CenterNotificationSettingConstants::RECIPIENT_STUDENT)['in_app']);
        $this->assertTrue($service->getSetting(CenterNotificationSettingConstants::EVENT_ACCOUNT, CenterNotificationSettingConstants::RECIPIENT_STUDENT)['email']);
        $this->assertFalse($service->getSetting(CenterNotificationSettingConstants::EVENT_ONLINE_CLASS, CenterNotificationSettingConstants::RECIPIENT_TEACHER)['email']);
    }

    /**
     * Escape body values, clean the subject and drop unknown variables.
     *
     * @return void
     */
    public function testRenderTemplateEscapesValues(): void
    {
        $rendered = $this->service()->renderTemplate((object)[
            'subject' => '{{tieu_de}} {{khong_ton_tai}}',
            'body' => '<p>{{noi_dung}}</p><p>{{khong_ton_tai}}</p>',
        ], [
            'tieu_de' => "<i>Lịch</i>\nmới",
            'noi_dung' => "Dòng 1\n<script>x</script>",
        ]);

        $this->assertSame('Lịch mới', $rendered['subject']);
        $this->assertSame("<p>Dòng 1<br />\n&lt;script&gt;x&lt;/script&gt;</p><p></p>", $rendered['body']);
    }

    /**
     * Notify the student and both class teachers when a class certificate is issued.
     *
     * @return void
     */
    public function testCertificateNotifiesClassTeachersWhenEnabled(): void
    {
        $this->setNotificationSetting(CenterNotificationSettingConstants::EVENT_CERTIFICATE, CenterNotificationSettingConstants::RECIPIENT_TEACHER, true, false);

        $this->service()->notifyCertificateIssued('HV001', 'CC-01', 'Hoàn thành N4', 21);

        $rows = DB::table('table_center_notification')->orderBy('id')->get();
        $this->assertCount(3, $rows);
        $this->assertSame(CenterNotificationConstants::CERTIFICATE_NOTIFICATION_TITLE, $rows[0]->title);
        $this->assertSame('HV001', $rows[0]->masv);
        $this->assertSame([7, 8], $rows->slice(1)->pluck('gv_id')->map('intval')->values()->all());
        $this->assertSame('Học viên Nguyễn An đã được cấp chứng chỉ "Hoàn thành N4" (số CC-01).', $rows[1]->content);
    }

    /**
     * Notify students and the teacher when an online session is created and the setting is on.
     *
     * @return void
     */
    public function testOnlineSessionCreationNotifiesClassAndTeacher(): void
    {
        Schema::create('table_center_lich_day', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('center_lhp_id');
            $table->string('email_gv');
            $table->date('ngay');
            $table->string('gio_bat_dau');
            $table->string('gio_ket_thuc');
            $table->string('link_meeting')->nullable();
            $table->text('noi_dung')->nullable();
            $table->string('created_by')->nullable();
            $table->timestamps();
        });
        $data = [
            'center_lhp_id' => 21,
            'email_gv' => 'mai.gv@example.com',
            'ngay' => '2026-11-20',
            'gio_bat_dau' => '19:00:00',
            'gio_ket_thuc' => '21:00:00',
            'link_meeting' => 'https://meet.example.com/n4',
        ];

        app(CenterOnlineSessionHandler::class)->createSession($data);
        $this->assertSame(0, DB::table('table_center_notification')->count());

        $this->setNotificationSetting(CenterNotificationSettingConstants::EVENT_ONLINE_CLASS, CenterNotificationSettingConstants::RECIPIENT_STUDENT, true, true, 'notify_online_class_student_vi');
        $this->setNotificationSetting(CenterNotificationSettingConstants::EVENT_ONLINE_CLASS, CenterNotificationSettingConstants::RECIPIENT_TEACHER, true, false);
        app(CenterOnlineSessionHandler::class)->createSession($data);

        $this->assertSame(
            ['class' => 'Lịch học trực tuyến mới - Tiếng Nhật N4', 'teacher_single' => 'Lịch dạy trực tuyến mới - Tiếng Nhật N4'],
            DB::table('table_center_notification')->pluck('title', 'target')->all()
        );
        Queue::assertPushed(SendNotificationEmailJob::class, 2);
        Queue::assertPushed(SendNotificationEmailJob::class, static function (SendNotificationEmailJob $job): bool {
            return str_contains($job->emailBody, '19:00 – 21:00') && str_contains($job->emailBody, 'https://meet.example.com/n4');
        });
    }

    /**
     * Notify teachers about exam sessions and students only for published exams.
     *
     * @return void
     */
    public function testExamSessionNotifiesStudentsOnlyForPublishedExams(): void
    {
        Schema::create('table_center_exam', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('center_lhp_id');
            $table->string('title');
            $table->string('status');
        });
        Schema::create('table_center_exam_session', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('exam_id');
            $table->string('ten')->nullable();
            $table->date('ngay_thi');
            $table->string('gio_bat_dau');
            $table->string('gio_ket_thuc')->nullable();
            $table->string('phong')->nullable();
            $table->integer('max_sv')->default(50);
            $table->string('status')->nullable();
            $table->string('created_by')->nullable();
            $table->timestamps();
        });
        DB::table('table_center_exam')->insert([
            ['id' => 31, 'center_lhp_id' => 21, 'title' => 'Thi cuối kỳ N4', 'status' => 'draft'],
            ['id' => 32, 'center_lhp_id' => 21, 'title' => 'Thi giữa kỳ N4', 'status' => 'published'],
        ]);
        $this->setNotificationSetting(CenterNotificationSettingConstants::EVENT_EXAM, CenterNotificationSettingConstants::RECIPIENT_STUDENT, true, false);
        $this->setNotificationSetting(CenterNotificationSettingConstants::EVENT_EXAM, CenterNotificationSettingConstants::RECIPIENT_TEACHER, true, false);
        $session = ['ngay_thi' => '2026-11-25', 'gio_bat_dau' => '08:00', 'phong' => 'P301', 'status' => 'open'];

        app(KiemTraCuoiHocPhanHandler::class)->createSession(31, $session);
        $this->assertSame(['teacher_single', 'teacher_single'], DB::table('table_center_notification')->pluck('target')->all());

        app(KiemTraCuoiHocPhanHandler::class)->createSession(32, $session);
        $latest = DB::table('table_center_notification')->where('title', 'Lịch thi mới - Thi giữa kỳ N4')->pluck('target')->sort()->values()->all();
        $this->assertSame(['class', 'teacher_single', 'teacher_single'], $latest);
        $this->assertSame(
            'Bài thi "Thi giữa kỳ N4" của lớp Tiếng Nhật N4 có suất thi ngày 25/11/2026 lúc 08:00 (P301).',
            DB::table('table_center_notification')->where('target', 'class')->value('content')
        );
    }

    /**
     * Resolve a fresh service so cached settings are reloaded.
     *
     * @return CenterAutoNotificationService
     */
    private function service(): CenterAutoNotificationService
    {
        return app(CenterAutoNotificationService::class);
    }
}
