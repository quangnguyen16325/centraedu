<?php

namespace Tests\Unit\Center;

use App\Constants\CenterMeetingAccessConstants;
use App\Constants\LiveSessionConstants;
use App\Services\Center\LiveSessionCardService;
use Carbon\Carbon;
use Tests\TestCase;

class LiveSessionCardServiceTest extends TestCase
{
    /**
     * Resolve each status from the current time and the teacher join buffer.
     *
     * @return void
     */
    public function testStatusFollowsTime(): void
    {
        $session = $this->sessionRow(['cau_hinh_truc_tuyen' => json_encode(['gv_vao_truoc' => 15])]);

        $this->assertSame(LiveSessionConstants::STATUS_UPCOMING, $this->statusAt($session, '10:00'));
        $this->assertSame(LiveSessionConstants::STATUS_OPEN, $this->statusAt($session, '10:46'));
        $this->assertSame(LiveSessionConstants::STATUS_LIVE, $this->statusAt($session, '11:20'));
        $this->assertSame(LiveSessionConstants::STATUS_ENDED, $this->statusAt($session, '12:01'));
    }

    /**
     * Offer a join link for online sessions that have not ended.
     *
     * @return void
     */
    public function testJoinUrlOnlyForActiveOnlineSessions(): void
    {
        $service = $this->app->make(LiveSessionCardService::class);
        $live = $service->buildCard($this->sessionRow(), $this->at('11:20'));
        $ended = $service->buildCard($this->sessionRow(), $this->at('12:30'));
        $offline = $service->buildCard($this->sessionRow(['learning_mode' => 'truc_tiep', 'phong' => 'A203']), $this->at('11:20'));

        $this->assertStringContainsString('/lop-hoc-online/6777/vao-lop', (string)$live['join_url']);
        $this->assertSame('11:00 – 12:00', $live['time_label']);
        $this->assertNull($ended['join_url']);
        $this->assertNull($offline['join_url']);
        $this->assertSame('A203', $offline['room']);
    }

    /**
     * Hide the join link for cancelled sessions and approved teacher leave.
     *
     * @return void
     */
    public function testCancelledAndLeaveSessionsAreFinal(): void
    {
        $service = $this->app->make(LiveSessionCardService::class);
        $cancelled = $service->buildCard($this->sessionRow(['trang_thai' => 'huy']), $this->at('11:20'));
        $leave = $service->buildCard($this->sessionRow(['is_leave' => true]), $this->at('11:20'));

        $this->assertSame(LiveSessionConstants::STATUS_CANCELLED, $cancelled['status']);
        $this->assertSame(LiveSessionConstants::STATUS_LEAVE, $leave['status']);
        $this->assertTrue($cancelled['is_final']);
        $this->assertNull($leave['join_url']);
    }

    /**
     * Use the student join buffer, the student meet route and the student class page.
     *
     * @return void
     */
    public function testStudentCard(): void
    {
        config(['app.is_center' => true]);
        $session = $this->sessionRow(['cau_hinh_truc_tuyen' => json_encode(['gv_vao_truoc' => 15, 'sv_vao_truoc' => 5])]);
        $service = $this->app->make(LiveSessionCardService::class);

        $teacherCard = $service->buildCard($session, $this->at('10:50'));
        $studentCard = $service->buildCard($session, $this->at('10:50'), CenterMeetingAccessConstants::ROLE_STUDENT);

        $this->assertSame(LiveSessionConstants::STATUS_OPEN, $teacherCard['status']);
        $this->assertSame(LiveSessionConstants::STATUS_UPCOMING, $studentCard['status']);
        $this->assertSame('/meet/6777', $studentCard['join_url']);
        $this->assertSame('/hoc-vien/lop-hoc/229', $studentCard['class_url']);
        $this->assertSame(LiveSessionConstants::STATUS_LEAVE, $service->buildCard(
            $this->sessionRow(['is_teacher_leave' => true]),
            $this->at('11:20'),
            CenterMeetingAccessConstants::ROLE_STUDENT
        )['status']);
    }

    /**
     * Keep only today's sessions and put the live one first.
     *
     * @return void
     */
    public function testTodayCardsPutLiveSessionFirst(): void
    {
        $cards = $this->app->make(LiveSessionCardService::class)->buildTodayCards([
            $this->sessionRow(['id' => 1, 'gio_bat_dau' => '19:00:00', 'gio_ket_thuc' => '20:00:00']),
            $this->sessionRow(['id' => 2, 'gio_bat_dau' => '08:00:00', 'gio_ket_thuc' => '09:00:00']),
            $this->sessionRow(['id' => 3]),
            $this->sessionRow(['id' => 4, 'ngay_hoc' => '2026-11-09']),
        ], $this->at('11:20'));

        $this->assertSame([3, 1, 2], array_column($cards, 'id'));
    }

    /**
     * Build a session row.
     *
     * @param array $overrides
     *
     * @return object
     */
    private function sessionRow(array $overrides = []): object
    {
        return (object)array_merge([
            'id' => 6777,
            'center_lhp_id' => 229,
            'ten_lop' => 'KHÓA HỌC TIẾNG NHẬT N5',
            'ngay_hoc' => '2026-11-08',
            'gio_bat_dau' => '11:00:00',
            'gio_ket_thuc' => '12:00:00',
            'noi_dung_giang' => 'Buổi 3',
            'trang_thai' => 'chua_hoc',
            'learning_mode' => 'truc_tuyen',
            'meeting_platform' => 'bbb',
            'cau_hinh_truc_tuyen' => null,
        ], $overrides);
    }

    /**
     * Resolve the status of a session at a time on 2026-11-08.
     *
     * @param object $session
     * @param string $time
     *
     * @return string
     */
    private function statusAt(object $session, string $time): string
    {
        return $this->app->make(LiveSessionCardService::class)->buildCard($session, $this->at($time))['status'];
    }

    /**
     * Build a time on 2026-11-08.
     *
     * @param string $time
     *
     * @return Carbon
     */
    private function at(string $time): Carbon
    {
        return Carbon::parse('2026-11-08 ' . $time);
    }
}
