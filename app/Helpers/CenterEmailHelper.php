<?php
namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

/**
 * CenterEmailHelper
 * Gửi email thông báo cho học viên / giảng viên trung tâm
 */
class CenterEmailHelper
{
    /**
     * Gửi email thông báo chung
     */
    public static function send($to, $subject, $bodyHtml, $bodyText = '')
    {
        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->Host       = env('MAIL_HOST', 'smtp.gmail.com');
            $mail->SMTPAuth   = true;
            $mail->Username   = env('MAIL_USERNAME', '');
            $mail->Password   = env('MAIL_PASSWORD', '');
            $mail->SMTPSecure = env('MAIL_ENCRYPTION', PHPMailer::ENCRYPTION_STARTTLS);
            $mail->Port       = env('MAIL_PORT', 587);
            $mail->CharSet    = 'UTF-8';

            $mail->setFrom(env('MAIL_FROM_ADDRESS', 'no-reply@sict.udn.vn'), env('MAIL_FROM_NAME', 'Trung tâm Đào tạo'));
            $mail->addAddress($to);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = self::wrapTemplate($subject, $bodyHtml);
            $mail->AltBody = $bodyText ?: strip_tags($bodyHtml);

            $mail->send();
            return true;
        } catch (Exception $e) {
            Log::error("CenterEmail failed: $to - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Gửi thông báo suất thi mới cho học viên
     */
    public static function notifyExamSession($masv, $examSession)
    {
        $sv = DB::table('table_sinhvien')->where('masv', $masv)->first();
        if (!$sv || !$sv->email) return false;

        $body = "
            <p>Chào <strong>{$sv->hodem} {$sv->ten}</strong>,</p>
            <p>Một suất thi mới vừa được mở tại Trung tâm Đào tạo:</p>
            <table style='width:100%;border-collapse:collapse;margin:16px 0'>
                <tr><td style='padding:8px;border-bottom:1px solid #eee;color:#64748b'>Tên</td><td style='padding:8px;border-bottom:1px solid #eee;font-weight:600'>{$examSession->ten}</td></tr>
                <tr><td style='padding:8px;border-bottom:1px solid #eee;color:#64748b'>Ngày thi</td><td style='padding:8px;border-bottom:1px solid #eee;font-weight:600'>{$examSession->ngay_thi}</td></tr>
                <tr><td style='padding:8px;border-bottom:1px solid #eee;color:#64748b'>Thời lượng</td><td style='padding:8px;border-bottom:1px solid #eee;font-weight:600'>{$examSession->duration_minutes} phút</td></tr>
            </table>
            <p>Vui lòng đăng nhập hệ thống để xem chi tiết và đăng ký.</p>
        ";

        return self::send($sv->email, "📋 Suất thi mới: {$examSession->ten}", $body);
    }

    /**
     * Nhắc nhở bài tập sắp đến hạn (24h)
     */
    public static function remindHomeworkDeadline($masv, $homework)
    {
        $sv = \DB::table('table_sinhvien')->where('masv', $masv)->first();
        if (!$sv || !$sv->email) return false;

        $body = "
            <p>Chào <strong>{$sv->hodem} {$sv->ten}</strong>,</p>
            <p>Bài tập sau sắp đến hạn nộp:</p>
            <div style='background:#fef3c7;border-radius:10px;padding:16px;margin:16px 0'>
                <strong style='color:#92400e'>⏰ {$homework->tieu_de}</strong><br>
                <span style='font-size:13px;color:#64748b'>Hạn nộp: <strong>{$homework->han_nop}</strong></span>
            </div>
            <p>Vui lòng hoàn thành và nộp bài trước thời hạn.</p>
        ";

        return self::send($sv->email, "⏰ Nhắc nhở: BT \"{$homework->tieu_de}\" sắp hết hạn", $body);
    }

    /**
     * Gửi thông báo mới
     */
    public static function sendNotification($masv, $notification)
    {
        $sv = \DB::table('table_sinhvien')->where('masv', $masv)->first();
        if (!$sv || !$sv->email) return false;

        $icons = ['info' => 'ℹ️', 'warning' => '⚠️', 'success' => '✅', 'urgent' => '🚨'];
        $icon = $icons[$notification->loai] ?? 'ℹ️';

        $body = "
            <p>Chào <strong>{$sv->hodem} {$sv->ten}</strong>,</p>
            <p>Bạn có thông báo mới từ Trung tâm Đào tạo:</p>
            <div style='background:#f8fafc;border-radius:10px;padding:16px;margin:16px 0;border-left:4px solid #3b82f6'>
                <strong>{$icon} {$notification->title}</strong><br>
                <span style='font-size:13px;color:#475569;margin-top:8px;display:block'>{$notification->content}</span>
            </div>
            <p>Đăng nhập hệ thống để xem chi tiết.</p>
        ";

        return self::send($sv->email, "{$icon} {$notification->title}", $body);
    }

    /**
     * Gửi kết quả thi
     */
    public static function sendExamResult($masv, $examName, $score, $passed)
    {
        $sv = \DB::table('table_sinhvien')->where('masv', $masv)->first();
        if (!$sv || !$sv->email) return false;

        $statusEmoji = $passed ? '✅' : '❌';
        $statusText = $passed ? 'ĐẠT' : 'CHƯA ĐẠT';
        $bgColor = $passed ? '#d1fae5' : '#fee2e2';
        $textColor = $passed ? '#065f46' : '#991b1b';

        $body = "
            <p>Chào <strong>{$sv->hodem} {$sv->ten}</strong>,</p>
            <p>Kết quả bài thi của bạn đã có:</p>
            <div style='background:{$bgColor};border-radius:10px;padding:20px;margin:16px 0;text-align:center'>
                <div style='font-size:28px;margin-bottom:4px'>{$statusEmoji}</div>
                <div style='font-size:22px;font-weight:700;color:{$textColor}'>{$score}%</div>
                <div style='font-size:14px;font-weight:600;color:{$textColor}'>{$statusText}</div>
                <div style='font-size:12px;color:#64748b;margin-top:6px'>{$examName}</div>
            </div>
            <p>Đăng nhập hệ thống để xem chi tiết bài thi.</p>
        ";

        return self::send($sv->email, "{$statusEmoji} Kết quả thi: {$examName} - {$score}%", $body);
    }

    /**
     * HTML email template wrapper
     */
    private static function wrapTemplate($title, $bodyContent)
    {
        $year = date('Y');
        return "
        <!DOCTYPE html>
        <html><head><meta charset='UTF-8'></head>
        <body style='margin:0;padding:0;background:#f1f5f9;font-family:Segoe UI,Roboto,Helvetica Neue,Arial,sans-serif'>
            <div style='max-width:560px;margin:32px auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 2px 12px rgba(0,0,0,.06)'>
                <div style='background:linear-gradient(135deg,#1e40af,#3b82f6);padding:24px 28px;color:#fff'>
                    <h2 style='margin:0;font-size:18px;font-weight:700'>🎓 Trung tâm Đào tạo</h2>
                    <p style='margin:4px 0 0;opacity:.8;font-size:12px'>{$title}</p>
                </div>
                <div style='padding:28px;font-size:14px;color:#334155;line-height:1.6'>
                    {$bodyContent}
                    <div style='margin-top:24px;padding-top:16px;border-top:1px solid #e2e8f0;text-align:center'>
                        <a href='" . env('APP_URL', 'https://ptit.ig-sol.com') . "/center/hocvien'
                           style='display:inline-block;padding:10px 24px;background:linear-gradient(135deg,#1e40af,#3b82f6);color:#fff;text-decoration:none;border-radius:10px;font-weight:600;font-size:13px'>
                            Đăng nhập hệ thống
                        </a>
                    </div>
                </div>
                <div style='padding:16px 28px;background:#f8fafc;text-align:center;font-size:11px;color:#94a3b8'>
                    © {$year} Trung tâm Đào tạo · Đây là email tự động, vui lòng không trả lời.
                </div>
            </div>
        </body></html>";
    }
}
