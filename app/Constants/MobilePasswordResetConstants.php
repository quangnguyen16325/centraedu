<?php

namespace App\Constants;

class MobilePasswordResetConstants
{
    public const CHALLENGES = 'mobile_password_reset_challenges';
    public const LIMITS = 'mobile_password_reset_limits';
    public const LIFETIME_SECONDS = 900;
    public const MAX_FAILURES = 5;
    public const SMTP_TIMEOUT_SECONDS = 3;
    public const MIN_RESPONSE_MICROSECONDS = 5000000;
    public const ACCEPTED_MESSAGE = 'Nếu email này đã đăng ký, bạn sẽ nhận được mã xác nhận để đặt lại mật khẩu.';
    public const INVALID_MESSAGE = 'Mã xác nhận không hợp lệ hoặc đã hết hạn. Vui lòng gửi lại mã.';
}
