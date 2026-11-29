<?php

namespace Tests\Unit\Center;

use App\Constants\CenterDonNghiConstants;
use App\Constants\CenterNotificationConstants;
use App\Handler\Center\HocVien\HocVienDonNghiHandler;
use App\Repository\Center\HocVienDonNghiRepository;
use App\Services\Center\CenterLeaveEvidenceService;
use App\Services\Center\CenterStudentLeaveRequestEmailService;
use App\Services\Center\CenterStudentLeaveSessionCancellationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mockery;
use Tests\TestCase;

class StudentLeaveApprovalFlowTest extends TestCase
{
    /**
     * Use the saved approval result when notifying about an approved leave.
     *
     * @return void
     */
    public function testApprovedLeaveQueuesEmailAndNotifiesStudent(): void
    {
        $this->assertSubmissionNotifications(true);
    }

    /**
     * Keep a pending leave from triggering approval notifications.
     *
     * @return void
     */
    public function testPendingLeaveDoesNotQueueApprovalEmail(): void
    {
        $this->assertSubmissionNotifications(false);
    }

    /**
     * Reject a student leave request inside the two-hour notice period.
     *
     * @return void
     */
    public function testLeaveRequestIsRejectedLessThanTwoHoursBeforeClass(): void
    {
        Carbon::setTestNow('2099-11-05 06:01:00');

        try {
            $repository = Mockery::mock(HocVienDonNghiRepository::class);
            $repository->shouldReceive('getStudentActiveClasses')->once()->with('SV001')
                ->andReturn(collect([(object)['id' => 1]]));
            $repository->shouldReceive('findClassSession')->once()->with(1, 10, 'online')
                ->andReturn((object)[
                    'id' => 10,
                    'ngay' => '2099-11-05',
                    'gio_bat_dau' => '08:00:00',
                ]);
            $repository->shouldReceive('getTeacherLeaveSessions')->once()->with(1)->andReturn(collect());
            $repository->shouldReceive('hasExistingLeaveForSession')->once()
                ->with(1, 'SV001', 10, 'online')->andReturn(false);

            $handler = new HocVienDonNghiHandler(
                $repository,
                Mockery::mock(CenterLeaveEvidenceService::class),
                Mockery::mock(CenterStudentLeaveRequestEmailService::class),
                Mockery::mock(CenterStudentLeaveSessionCancellationService::class)
            );
            $result = $handler->submitLeaveRequest('SV001', new Request([
                'center_lhp_id' => 1,
                'lich_day_id' => 'online|10',
                'ly_do' => 'Bận việc',
            ]));

            $this->assertFalse($result['ok']);
            $this->assertStringContainsString('2 tiếng', $result['message']);
        } finally {
            Carbon::setTestNow();
        }
    }

    /**
     * Submit a leave and assert notifications follow the saved status.
     *
     * @param bool $autoApproved
     *
     * @return void
     */
    private function assertSubmissionNotifications(bool $autoApproved): void
    {
        Carbon::setTestNow('2099-11-05 06:00:00');

        try {
            $repository = Mockery::mock(HocVienDonNghiRepository::class);
            $evidence = Mockery::mock(CenterLeaveEvidenceService::class);
            $emailService = Mockery::mock(CenterStudentLeaveRequestEmailService::class);
            $notificationTable = Mockery::mock();
            $targets = [];

            $repository->shouldReceive('getStudentActiveClasses')->once()->with('SV001')
                ->andReturn(collect([(object)['id' => 1]]));
            $repository->shouldReceive('findClassSession')->once()->with(1, 10, 'online')
                ->andReturn((object)[
                    'id' => 10,
                    'ngay' => '2099-11-05',
                    'gio_bat_dau' => '08:00:00',
                    'gio_ket_thuc' => '09:00:00',
                ]);
            $repository->shouldReceive('getTeacherLeaveSessions')->once()->with(1)->andReturn(collect());
            $repository->shouldReceive('hasExistingLeaveForSession')->once()
                ->with(1, 'SV001', 10, 'online')->andReturn(false);
            $repository->shouldReceive('createLeaveRequest')->once()
                ->with(Mockery::on(static fn (array $data): bool => CenterDonNghiConstants::STATUS_PENDING === $data['trang_thai']))
                ->andReturn(['created' => true, 'id' => 99, 'auto_approved' => $autoApproved]);
            $repository->shouldReceive('getLeaveNotificationContext')->once()->with(1, 'SV001')
                ->andReturn((object)['ten_lop' => 'Lớp A', 'ma_lop' => 'A01']);

            $evidence->shouldReceive('store')->once()->with(null)->andReturn(null);
            $emailService->shouldReceive('queueApprovedEmails')->times($autoApproved ? 1 : 0)
                ->with(1, 'SV001', 10, 'online', '2099-11-05', 'Bận việc', true);

            DB::shouldReceive('table')->with('table_center_notification')
                ->times($autoApproved ? 2 : 1)->andReturn($notificationTable);
            $notificationTable->shouldReceive('insert')->times($autoApproved ? 2 : 1)
                ->andReturnUsing(static function (array $data) use (&$targets): bool {
                    $targets[] = $data['target'];

                    return true;
                });

            $sessionCancellation = Mockery::mock(CenterStudentLeaveSessionCancellationService::class);
            $sessionCancellation->shouldReceive('cancelOneOnOneOnlineSession')->times($autoApproved ? 1 : 0);

            $handler = new HocVienDonNghiHandler($repository, $evidence, $emailService, $sessionCancellation);
            $result = $handler->submitLeaveRequest('SV001', new Request([
                'center_lhp_id' => 1,
                'lich_day_id' => 'online|10',
                'ly_do' => 'Bận việc',
            ]));

            $this->assertTrue($result['ok']);
            $this->assertSame(
                $autoApproved
                    ? [CenterNotificationConstants::TARGET_STAFF, CenterNotificationConstants::TARGET_STUDENT]
                    : [CenterNotificationConstants::TARGET_STAFF],
                $targets
            );
        } finally {
            Carbon::setTestNow();
        }
    }
}
