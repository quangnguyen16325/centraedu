<?php

namespace Tests\Unit\Center;

use App\Mail\CenterStudentLeaveRequestMail;
use App\Repository\Center\HocVienDonNghiRepository;
use App\Services\Center\CenterStudentLeaveRequestEmailService;
use Illuminate\Support\Facades\Mail;
use Mockery;
use Tests\TestCase;

class StudentLeaveEmailContentTest extends TestCase
{
    /**
     * Build the teacher notice with the student's identity and session time.
     *
     * @return void
     */
    public function testTeacherNoticeUsesStudentLeaveCopy(): void
    {
        Mail::fake();
        config()->set('queue.center_leave_mail_connection', 'sync');
        config()->set('mail.from.address', 'verified-sender@edura.edu.vn');

        $repository = Mockery::mock(HocVienDonNghiRepository::class);
        $repository->shouldReceive('getLeaveNotificationContext')->once()
            ->with(42, 'SV001', 10, 'online')
            ->andReturn((object)[
                'student_name' => 'Nguyễn Văn A',
                'student_email' => 'student@example.test',
                'teacher_email' => 'teacher@example.test',
                'ten_lop' => 'Lớp A',
                'ma_lop' => 'A01',
                'session_start_time' => '08:00:00',
                'session_end_time' => '09:00:00',
            ]);

        (new CenterStudentLeaveRequestEmailService($repository))->queueApprovedEmails(
            42,
            'SV001',
            10,
            'online',
            '2026-11-06',
            'Bận việc',
            false
        );

        $teacherMail = null;
        $studentMail = null;
        Mail::assertQueued(CenterStudentLeaveRequestMail::class, 2);
        Mail::assertQueued(CenterStudentLeaveRequestMail::class, static function (CenterStudentLeaveRequestMail $mail) use (&$teacherMail): bool {
            if ('teacher' === $mail->recipientRole && $mail->hasTo('teacher@example.test')) {
                $teacherMail = $mail;

                return true;
            }

            return false;
        });
        Mail::assertQueued(CenterStudentLeaveRequestMail::class, static function (CenterStudentLeaveRequestMail $mail) use (&$studentMail): bool {
            if ('student' === $mail->recipientRole && $mail->hasTo('student@example.test')) {
                $studentMail = $mail;

                return true;
            }

            return false;
        });

        $this->assertSame('SV001 - Nguyễn Văn A', $teacherMail->studentLabel);
        $this->assertSame('Thứ 6, 06/11/2026', $teacherMail->leaveDateLabel);
        $this->assertSame('[Kotora] Thông báo học viên nghỉ học', $teacherMail->build()->subject);
        $this->assertTrue($teacherMail->hasFrom('verified-sender@edura.edu.vn', 'Kotora'));
        $this->assertTrue($teacherMail->hasReplyTo('support@kotora.edu.vn', 'Kotora'));
        $html = $teacherMail->render();
        $this->assertStringContainsString('Kính gửi Giáo viên', $html);
        $this->assertStringContainsString('SV001 - Nguyễn Văn A', $html);
        $this->assertStringContainsString('Thời gian nghỉ:', $html);
        $this->assertStringContainsString('08:00 - 09:00', $html);
        $this->assertStringContainsString('Bận việc', $html);
        $this->assertStringContainsString('Kính mong giáo viên nắm thông tin để phối hợp theo dõi tình hình học tập của học viên.', $html);
        $this->assertStringContainsString('Phòng Đào tạo Kotora', $html);
        $this->assertStringNotContainsString('<table', $html);
        $studentHtml = $studentMail->render();
        $this->assertStringContainsString('Gửi: Học viên SV001 - Nguyễn Văn A,', $studentHtml);
        $this->assertStringContainsString('Đơn xin nghỉ học của bạn đã được Phòng Đào tạo phê duyệt.', $studentHtml);
        $this->assertStringNotContainsString('Kính mong giáo viên nắm thông tin', $studentHtml);
    }
}
