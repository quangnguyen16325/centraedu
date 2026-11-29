<?php

namespace Tests\Unit\Center;

use App\Mail\CenterTeacherLeaveApprovedMail;
use App\Repository\Center\AdminTeacherLeaveRepository;
use App\Services\Center\CenterTeacherLeaveApprovedEmailService;
use Illuminate\Support\Facades\Mail;
use Mockery;
use Tests\TestCase;

class TeacherLeaveApprovalEmailTest extends TestCase
{
    /**
     * Queue approval mail for the teacher and active students.
     *
     * @return void
     */
    public function testApprovalQueuesTeacherAndStudentEmails(): void
    {
        Mail::fake();
        config()->set('queue.center_leave_mail_connection', 'sync');
        config()->set('mail.from.address', 'verified-sender@edura.edu.vn');

        $repository = Mockery::mock(AdminTeacherLeaveRepository::class);
        $repository->shouldReceive('getApprovalEmailContext')->once()->with(7)->andReturn((object)[
            'teacher_email' => 'teacher@example.test',
            'teacher_code' => 'GV001',
            'teacher_name' => 'Giảng viên A',
            'ly_do' => 'Bận việc',
            'sessions' => collect([(object)[
                'center_lhp_id' => 42,
                'session_type' => 'online',
                'session_id' => 10,
                'ngay_nghi' => '2026-11-06',
                'ten_lop' => 'Lớp A',
                'ma_lop' => 'A01',
            ]]),
        ]);
        $repository->shouldReceive('getSessionTime')->once()->with('online', 10)->andReturn((object)[
            'gio_bat_dau' => '08:00:00',
            'gio_ket_thuc' => '09:00:00',
        ]);
        $repository->shouldReceive('getActiveStudentEmailsForClass')->once()->with(42)
            ->andReturn(collect(['student1@example.test', 'student2@example.test']));

        (new CenterTeacherLeaveApprovedEmailService($repository))->queueApprovedEmails(7);

        $teacherMail = null;
        Mail::assertQueued(CenterTeacherLeaveApprovedMail::class, 3);
        Mail::assertQueued(CenterTeacherLeaveApprovedMail::class, static function (CenterTeacherLeaveApprovedMail $mail) use (&$teacherMail): bool {
            if ('teacher' === $mail->recipientRole && $mail->hasTo('teacher@example.test')) {
                $teacherMail = $mail;

                return true;
            }

            return false;
        });
        $studentMail = null;
        Mail::assertQueued(CenterTeacherLeaveApprovedMail::class, static function (CenterTeacherLeaveApprovedMail $mail) use (&$studentMail): bool {
            if ('student' === $mail->recipientRole && $mail->hasTo('student1@example.test')) {
                $studentMail = $mail;

                return true;
            }

            return false;
        });
        Mail::assertQueued(CenterTeacherLeaveApprovedMail::class, static function (CenterTeacherLeaveApprovedMail $mail): bool {
            return 'student' === $mail->recipientRole && $mail->hasTo('student2@example.test');
        });

        $this->assertSame('Thứ 6, 06/11/2026', $teacherMail->leaveDateLabel);
        $this->assertSame('[Kotora] Đơn báo nghỉ dạy đã được phê duyệt', $teacherMail->build()->subject);
        $this->assertTrue($teacherMail->hasFrom('verified-sender@edura.edu.vn', 'Kotora'));
        $this->assertTrue($teacherMail->hasReplyTo('support@kotora.edu.vn', 'Kotora'));
        $teacherHtml = $teacherMail->render();
        $this->assertStringContainsString('Kính gửi Giảng viên GV001 - Giảng viên A,', $teacherHtml);
        $this->assertStringNotContainsString('Phòng Đào tạo Kotora thông báo đơn báo nghỉ dạy của bạn đã được phê duyệt.', $teacherHtml);
        $this->assertStringNotContainsString('<strong>Giảng viên:</strong>', $teacherHtml);
        $this->assertStringContainsString('Thời gian nghỉ:', $teacherHtml);
        $this->assertStringContainsString('Kính đề nghị giáo viên thông báo lịch dạy bù', $teacherHtml);
        $this->assertStringContainsString('Mọi thắc mắc, vui lòng liên hệ', $teacherHtml);
        $this->assertStringContainsString('support@kotora.edu.vn', $teacherHtml);
        $this->assertSame('[Kotora] Thông báo giảng viên nghỉ dạy', $studentMail->build()->subject);
        $studentHtml = $studentMail->render();
        $this->assertStringContainsString('Gửi: Học viên,', $studentHtml);
        $this->assertStringContainsString('GV001 - Giảng viên A', $studentHtml);
        $this->assertStringContainsString('Lịch dạy bù sẽ được giảng viên thông báo sau.', $studentHtml);
        $this->assertStringContainsString('Mọi thắc mắc, vui lòng liên hệ', $studentHtml);
        $this->assertStringNotContainsString('<table', $studentHtml);
    }
}
