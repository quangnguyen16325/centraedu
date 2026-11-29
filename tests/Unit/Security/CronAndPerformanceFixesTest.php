<?php

namespace Tests\Unit\Security;

use App\Console\Commands\CenterSyncXp;
use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterNotificationConstants;
use App\Handler\Center\HocVien\HocVienNotificationHandler;
use App\Repository\Center\NotificationRepository;
use App\Services\Center\CenterXpService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class CronAndPerformanceFixesTest extends TestCase
{
    /**
     * Ensure SendDeadlineReminders marks is_emailed = true on the right notification link.
     *
     * @return void
     */
    public function testSendDeadlineRemindersMarksNotificationAsEmailed(): void
    {
        Mail::fake();

        foreach (['table_exam', 'table_svlophocphan', 'table_exam_attempt', 'table_notifications', 'table_sinhvien'] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::create('table_exam', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('lophocphan_id');
            $table->string('title');
            $table->string('status');
            $table->dateTime('end_time');
        });
        Schema::create('table_svlophocphan', function (Blueprint $table): void {
            $table->unsignedBigInteger('idlop');
            $table->string('masv');
        });
        Schema::create('table_exam_attempt', function (Blueprint $table): void {
            $table->unsignedBigInteger('exam_id');
            $table->string('masv');
            $table->string('status');
        });
        Schema::create('table_sinhvien', function (Blueprint $table): void {
            $table->string('masv');
            $table->string('email')->nullable();
        });
        Schema::create('table_notifications', function (Blueprint $table): void {
            $table->id();
            $table->string('recipient_masv');
            $table->string('type');
            $table->string('title');
            $table->text('message');
            $table->string('link');
            $table->boolean('is_read')->default(false);
            $table->boolean('is_emailed')->default(false);
            $table->timestamps();
        });

        DB::table('table_exam')->insert([
            'id' => 42,
            'lophocphan_id' => 7,
            'title' => 'Midterm N4',
            'status' => 'published',
            'end_time' => now()->addDay(),
        ]);
        DB::table('table_svlophocphan')->insert(['idlop' => 7, 'masv' => 'SV001']);
        DB::table('table_sinhvien')->insert(['masv' => 'SV001', 'email' => 'sv001@example.com']);

        $exitCode = Artisan::call('reminders:send-deadline');

        $this->assertSame(0, $exitCode);

        $notification = DB::table('table_notifications')->where('recipient_masv', 'SV001')->first();
        $this->assertNotNull($notification);
        $this->assertSame('/sv/exam/42', $notification->link);
        $this->assertSame(1, (int)$notification->is_emailed);
    }

    /**
     * Ensure CenterAiAnalyze queries active enrollments with integer ENROLLMENT_STATUS_ACTIVE.
     *
     * @return void
     */
    public function testCenterAiAnalyzeUsesNumericActiveEnrollmentStatus(): void
    {
        $source = file_get_contents(app_path('Console/Commands/CenterAiAnalyze.php'));
        $this->assertIsString($source);
        $this->assertStringNotContainsString("->where('trang_thai', 'active')", $source);
        $this->assertStringNotContainsString("->where('sl.trang_thai', 'active')", $source);

        foreach ([
            'table_center_sv_lophocphan',
            'table_center_lophocphan',
            'table_sinhvien',
            'table_center_online_session',
            'table_center_diemdanh',
            'table_center_exam_attempt',
            'table_center_progress',
            'table_center_ai_alerts',
        ] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::create('table_center_lophocphan', function (Blueprint $table): void {
            $table->id();
            $table->string('ten_lop');
            $table->unsignedBigInteger('id_gv')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
        Schema::create('table_center_sv_lophocphan', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('center_lhp_id');
            $table->string('masv');
            $table->tinyInteger('trang_thai')->default(0);
            $table->timestamps();
        });
        Schema::create('table_sinhvien', function (Blueprint $table): void {
            $table->string('masv');
            $table->string('hodem')->nullable();
            $table->string('ten')->nullable();
        });
        Schema::create('table_center_online_session', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('center_lhp_id');
            $table->string('trang_thai');
            $table->date('ngay_hoc');
        });
        Schema::create('table_center_diemdanh', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('center_lhp_id');
            $table->string('masv');
            $table->string('trang_thai');
            $table->date('ngay');
        });
        Schema::create('table_center_exam_attempt', function (Blueprint $table): void {
            $table->id();
            $table->string('masv');
            $table->decimal('score', 5, 2);
            $table->string('status');
        });
        Schema::create('table_center_progress', function (Blueprint $table): void {
            $table->id();
            $table->string('masv');
            $table->timestamps();
        });
        Schema::create('table_center_ai_alerts', function (Blueprint $table): void {
            $table->id();
            $table->string('alert_type');
            $table->string('severity');
            $table->string('target_type');
            $table->string('target_id');
            $table->string('title');
            $table->text('description');
            $table->text('data_snapshot')->nullable();
            $table->boolean('is_resolved')->default(false);
            $table->timestamps();
        });

        DB::table('table_center_lophocphan')->insert(['id' => 1, 'ten_lop' => 'N5-A']);
        DB::table('table_sinhvien')->insert(['masv' => 'HV01', 'hodem' => 'Nguyen', 'ten' => 'An']);
        DB::table('table_center_sv_lophocphan')->insert([
            'center_lhp_id' => 1,
            'masv' => 'HV01',
            'trang_thai' => CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE,
            'created_at' => now()->subDays(30),
            'updated_at' => now()->subDays(30),
        ]);

        for ($i = 1; $i <= 3; $i++) {
            DB::table('table_center_online_session')->insert([
                'center_lhp_id' => 1,
                'trang_thai' => 'da_hoc',
                'ngay_hoc' => now()->subDays($i)->toDateString(),
            ]);
        }

        $exitCode = Artisan::call('center:ai-analyze');

        $this->assertSame(0, $exitCode);
        $this->assertSame(1, DB::table('table_center_ai_alerts')->where('alert_type', 'at_risk_student')->count());
        $this->assertSame(1, DB::table('table_center_ai_alerts')->where('alert_type', 'low_attendance_class')->count());
    }

    /**
     * Ensure CenterSyncXp computes dynamic --recent-hours window at execution time and Kernel avoids frozen dates.
     *
     * @return void
     */
    public function testCenterSyncXpSupportsDynamicRecentHoursAndKernelHasOverlappingGuards(): void
    {
        $xpService = Mockery::mock(CenterXpService::class);
        $xpService->shouldReceive('sync')
            ->once()
            ->with('all', now()->subHours(24)->toDateString(), null)
            ->andReturn(['video' => 0, 'live' => 0, 'test' => 0, 'homework' => 0, 'students' => 0]);

        $this->app->instance(CenterXpService::class, $xpService);
        $this->app->instance(CenterSyncXp::class, new CenterSyncXp($xpService));

        $exitCode = Artisan::call('center:xp-sync', ['--recent-hours' => 24]);
        $this->assertSame(0, $exitCode);

        $kernelSource = file_get_contents(app_path('Console/Kernel.php'));
        $this->assertIsString($kernelSource);
        $this->assertStringContainsString("center:xp-sync --recent-hours=24", $kernelSource);
        $this->assertStringNotContainsString("center:xp-sync --from=' . now()", $kernelSource);
        $this->assertStringContainsString("command('reminders:send-deadline')->dailyAt('07:00')->withoutOverlapping", $kernelSource);
        $this->assertStringContainsString("command('center:ai-analyze')->dailyAt('06:00')->withoutOverlapping", $kernelSource);
    }

    /**
     * Ensure HocVienNotificationHandler::markAllRead marks unread rows in a single batch without duplicates.
     *
     * @return void
     */
    public function testMarkAllReadInsertsBatchWithoutDuplicates(): void
    {
        foreach (['table_center_sv_lophocphan', 'table_center_notification', 'table_center_notification_read'] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::create('table_center_sv_lophocphan', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('center_lhp_id');
            $table->string('masv');
            $table->tinyInteger('trang_thai')->default(0);
        });
        Schema::create('table_center_notification', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->text('content')->nullable();
            $table->string('loai')->default('info');
            $table->string('hinh_thuc')->default('web');
            $table->string('target');
            $table->unsignedBigInteger('center_lhp_id')->nullable();
            $table->string('masv')->nullable();
            $table->string('sent_by')->nullable();
            $table->timestamp('created_at')->nullable();
        });
        Schema::create('table_center_notification_read', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('notification_id');
            $table->string('reader_type');
            $table->string('masv')->nullable();
            $table->string('reader_id')->nullable();
            $table->timestamp('read_at')->nullable();
        });

        DB::table('table_center_notification')->insert([
            ['id' => 1, 'title' => 'N1', 'target' => CenterNotificationConstants::TARGET_ALL_STUDENTS, 'created_at' => now()],
            ['id' => 2, 'title' => 'N2', 'target' => CenterNotificationConstants::TARGET_ALL_STUDENTS, 'created_at' => now()],
        ]);
        DB::table('table_center_notification_read')->insert([
            'notification_id' => 1,
            'reader_type' => CenterNotificationConstants::READER_TYPE_STUDENT,
            'masv' => 'HV99',
            'read_at' => now()->subHour(),
        ]);

        $handler = new HocVienNotificationHandler(new NotificationRepository());
        $handler->markAllRead('HV99');
        $handler->markAllRead('HV99');

        $this->assertSame(2, DB::table('table_center_notification_read')->where('masv', 'HV99')->count());
    }

    /**
     * Ensure no controller retains absurd 8000000-second time limits.
     *
     * @return void
     */
    public function testNoAbsurdEightMillionSecondTimeLimitsRemain(): void
    {
        $controllers = [
            app_path('Controller/KhaoThi/LophocphanController.php'),
            app_path('Controller/Admin/LophocphanController.php'),
            app_path('Controller/Khoa/LophocphanController.php'),
        ];

        foreach ($controllers as $path) {
            $content = file_get_contents($path);
            $this->assertIsString($content);
            $this->assertStringNotContainsString('set_time_limit(8000000)', $content);
        }
    }
}
