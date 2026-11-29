<?php

namespace App\Constants;

class CenterSubjectConstants
{
    public const TABLE = 'table_center_monhoc';
    public const CODE_PREFIX = 'MH-';
    public const AUTO_CODE_LENGTH = 5;
    public const AUTO_CODE_MAX_ATTEMPTS = 3;
    public const DEFAULT_CREDITS = 0;
    public const MESSAGE_CODE_EXISTS = 'Mã môn học đã tồn tại.';
    public const MESSAGE_AUTO_CODE_FAILED = 'Không thể tạo mã môn học tự động. Vui lòng thử lại.';
    public const MESSAGE_UNAUTHORIZED = 'Unauthorized';
}
