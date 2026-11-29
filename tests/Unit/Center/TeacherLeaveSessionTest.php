<?php

namespace Tests\Unit\Center;

use App\Constants\CenterLearningModeConstants;
use App\Handler\Center\GiangVien\GvCenterHandler;
use App\Repository\Center\TeacherLeaveRepository;
use App\Services\Center\CenterClassSessionSyncService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mockery;
use ReflectionMethod;
use Tests\TestCase;

class TeacherLeaveSessionTest extends TestCase
{
    /**
     * Keep same-day sessions separate and cancel only the approved one.
     *
     * @return void
     */
    public function testApprovedLeaveCancelsOnlyItsSelectedSession(): void
    {
        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');

        Schema::create('table_center_lophocphan', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('id_gv');
            $table->unsignedBigInteger('id_gv2')->nullable();
            $table->string('ten_lop');
            $table->string('participant_visibility')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
        Schema::create('table_center_online_session', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('center_lhp_id');
            $table->date('ngay_hoc');
            $table->time('gio_bat_dau');
            $table->time('gio_ket_thuc');
            $table->string('trang_thai');
            $table->text('ghi_chu')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
        Schema::create('table_center_lich_day', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('center_lhp_id');
            $table->date('ngay');
            $table->time('gio_bat_dau');
            $table->time('gio_ket_thuc');
            $table->string('trang_thai');
            $table->timestamp('updated_at')->nullable();
        });
        Schema::create('table_center_gv_baonghi', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('gv_id');
            $table->unsignedBigInteger('center_lhp_id');
            $table->date('ngay_nghi');
            $table->string('ly_do');
            $table->string('trang_thai');
            $table->boolean('huy')->default(false);
            $table->string('session_type')->nullable();
            $table->unsignedBigInteger('session_id')->nullable();
            $table->integer('so_tiet_nghi')->nullable();
            $table->unsignedBigInteger('duyet_boi')->nullable();
            $table->timestamp('duyet_luc')->nullable();
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
        });

        DB::table('table_center_lophocphan')->insert(['id' => 49, 'id_gv' => 7, 'ten_lop' => 'Demo test zoom']);
        DB::table('table_center_online_session')->insert([
            ['id' => 101, 'center_lhp_id' => 49, 'ngay_hoc' => '2026-10-28', 'gio_bat_dau' => '16:00:00', 'gio_ket_thuc' => '17:00:00', 'trang_thai' => 'chua_hoc'],
            ['id' => 102, 'center_lhp_id' => 49, 'ngay_hoc' => '2026-10-28', 'gio_bat_dau' => '16:35:00', 'gio_ket_thuc' => '17:00:00', 'trang_thai' => 'chua_hoc'],
        ]);

        $repository = app(TeacherLeaveRepository::class);
        $sessions = $repository->getTeacherRangeSessions(7, '2026-10-28', '2026-10-28');

        $this->assertSame([101, 102], $sessions->pluck('session_id')->all());

        $syncService = Mockery::mock(CenterClassSessionSyncService::class);
        $syncService->shouldReceive('synchronizeFuture')->twice()->with(49)->andReturn([]);
        $this->app->instance(CenterClassSessionSyncService::class, $syncService);

        $handler = app(GvCenterHandler::class);
        $created = $handler->createLeaveRequest([
            'gv_id' => 7,
            'from_date' => '2026-10-28',
            'to_date' => '2026-10-28',
            'selected_pairs' => ['online|101'],
            'ly_do' => 'Bận việc',
            'is_admin' => true,
        ]);

        $this->assertSame(1, $created);
        $this->assertSame([101], DB::table('table_center_gv_baonghi')->pluck('session_id')->all());
        $this->assertSame(1, $repository->getMonthlyLeaveUsage(7, '2026-10-01', '2026-10-31')['used']);

        $available = $handler->getLeaveRangeData(7, '2026-10-28', '2026-10-28', true)['sessions'];
        $this->assertTrue($available->firstWhere('session_id', 101)->already_requested);
        $this->assertFalse($available->firstWhere('session_id', 102)->already_requested);

        $repository->updateLeaveStatus(1, 'da_duyet');

        $this->assertSame('huy', DB::table('table_center_online_session')->where('id', 101)->value('trang_thai'));
        $this->assertSame('chua_hoc', DB::table('table_center_online_session')->where('id', 102)->value('trang_thai'));
        $this->assertSame(['online:101' => true], $repository->getApprovedSessionKeysForClass(49)->all());
        $this->assertFalse($repository->updateLeaveStatus(1, 'tu_choi'));
        $this->assertSame('da_duyet', DB::table('table_center_gv_baonghi')->where('id', 1)->value('trang_thai'));
        $this->assertFalse($repository->cancelLeaveRequest(1, 7));

        DB::table('table_center_gv_baonghi')->insert([
            'id' => 2,
            'gv_id' => 7,
            'center_lhp_id' => 49,
            'ngay_nghi' => '2026-10-28',
            'ly_do' => 'Bận việc khác',
            'trang_thai' => 'cho_duyet',
            'session_type' => 'online',
            'session_id' => 102,
            'created_at' => '2026-10-27 10:30:30',
        ]);

        $this->assertTrue($repository->updateLeaveStatus(2, 'dong_y'));
        $this->assertSame('huy', DB::table('table_center_online_session')->where('id', 102)->value('trang_thai'));
        $this->assertSame(['online:101' => true, 'online:102' => true], $repository->getApprovedSessionKeysForClass(49)->all());
        $this->assertSame(2, $repository->getMonthlyLeaveUsage(7, '2026-10-01', '2026-10-31')['used']);
    }

    /**
     * Show approved teacher leave separately from other cancelled sessions.
     *
     * @return void
     */
    public function testClassCardsDistinguishApprovedTeacherLeave(): void
    {
        $sessions = collect([
            (object)[
                'id' => 101,
                'learning_mode' => CenterLearningModeConstants::ONLINE_MODE,
                'ngay_hoc' => '2099-11-06',
                'gio_bat_dau' => '08:00:00',
                'gio_ket_thuc' => '09:00:00',
                'noi_dung_giang' => 'Buổi học',
                'room' => 'A1',
                'trang_thai' => 'huy',
                'meeting_platform' => 'zoom',
                'center_lhp_id' => 49,
                'teacher_leave_approved' => true,
            ],
            (object)[
                'id' => 102,
                'learning_mode' => CenterLearningModeConstants::OFFLINE_MODE,
                'ngay_hoc' => '2099-11-07',
                'gio_bat_dau' => '08:00:00',
                'gio_ket_thuc' => '09:00:00',
                'noi_dung_giang' => 'Buổi học',
                'room' => 'A1',
                'trang_thai' => 'cancelled',
                'teacher_leave_approved' => false,
            ],
            (object)[
                'id' => 103,
                'learning_mode' => CenterLearningModeConstants::ONLINE_MODE,
                'ngay_hoc' => '2099-11-08',
                'gio_bat_dau' => '08:00:00',
                'gio_ket_thuc' => '09:00:00',
                'noi_dung_giang' => 'Buổi học',
                'room' => 'A1',
                'trang_thai' => 'chua_hoc',
                'meeting_platform' => 'zoom',
                'center_lhp_id' => 49,
                'teacher_leave_approved' => false,
            ],
        ]);

        $cards = (new ReflectionMethod(GvCenterHandler::class, 'buildOnlineClassSessionCards'))
            ->invoke(app(GvCenterHandler::class), $sessions);

        $this->assertSame([103, 101, 102], $cards->pluck('id')->all());
        $cards = $cards->keyBy('id');
        $this->assertSame('Đã báo nghỉ', $cards->get(101)['status_label']);
        $this->assertSame('leave', $cards->get(101)['status_badge']);
        $this->assertNull($cards->get(101)['join_url']);
        $this->assertSame('Sắp diễn ra', $cards->get(103)['status_label']);
        $this->assertSame('upcoming', $cards->get(103)['status_badge']);
        $this->assertTrue($cards->get(103)['can_manage_materials']);
        $this->assertNotEmpty($cards->get(103)['join_message']);
        $this->assertSame('Đã hủy', $cards->get(102)['status_label']);
        $this->assertSame('cancelled', $cards->get(102)['status_badge']);
    }

    /**
     * Cancel every pending row in one submission without touching another submission.
     *
     * @return void
     */
    public function testCancelPendingSubmissionKeepsSeparateSameMinuteRequest(): void
    {
        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');

        Schema::create('table_center_gv_baonghi', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('gv_id');
            $table->unsignedBigInteger('center_lhp_id');
            $table->date('ngay_nghi');
            $table->string('ly_do');
            $table->string('trang_thai');
            $table->boolean('huy')->default(false);
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
        });

        DB::table('table_center_gv_baonghi')->insert([
            ['id' => 1, 'gv_id' => 7, 'center_lhp_id' => 49, 'ngay_nghi' => '2026-10-30', 'ly_do' => 'Bận việc', 'trang_thai' => 'cho_duyet', 'created_at' => '2026-10-28 10:30:01'],
            ['id' => 2, 'gv_id' => 7, 'center_lhp_id' => 50, 'ngay_nghi' => '2026-10-30', 'ly_do' => 'Bận việc', 'trang_thai' => 'cho_duyet', 'created_at' => '2026-10-28 10:30:01'],
            ['id' => 3, 'gv_id' => 7, 'center_lhp_id' => 49, 'ngay_nghi' => '2026-10-30', 'ly_do' => 'Bận việc', 'trang_thai' => 'cho_duyet', 'created_at' => '2026-10-28 10:30:30'],
        ]);

        $repository = app(TeacherLeaveRepository::class);

        $this->assertFalse($repository->cancelLeaveRequest(1, 8));
        $this->assertTrue($repository->cancelLeaveRequest(1, 7));
        $this->assertSame([1, 2], DB::table('table_center_gv_baonghi')->where('huy', true)->pluck('id')->all());
        $this->assertFalse($repository->updateLeaveStatus(2, 'da_duyet'));
        $this->assertSame('cho_duyet', DB::table('table_center_gv_baonghi')->where('id', 3)->value('trang_thai'));
    }
}
