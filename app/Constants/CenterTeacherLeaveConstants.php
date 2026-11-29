<?php

namespace App\Constants;

class CenterTeacherLeaveConstants
{
    public const STATUS_PENDING = 'cho_duyet';
    public const STATUS_APPROVED = 'da_duyet';
    public const STATUS_REJECTED = 'tu_choi';

    public const APPROVED_STATUSES = [
        self::STATUS_APPROVED,
        'dong_y',
        'approved',
    ];

    public const STATUS_LABELS = [
        self::STATUS_PENDING => 'Chờ duyệt',
        self::STATUS_APPROVED => 'Đã duyệt',
        self::STATUS_REJECTED => 'Từ chối',
    ];

    public const QUOTA_HOLDING_STATUSES = [
        self::STATUS_PENDING,
        ...self::APPROVED_STATUSES,
    ];

    public const DEFAULT_MONTHLY_QUOTA = 4;
    public const RANGE_PREVIEW_LIMIT_DAYS = 7;
    public const MIN_VALID_YEAR = 1900;
    public const DATE_DISPLAY_FORMAT = 'd/m/Y';
    public const DATETIME_DISPLAY_FORMAT = 'd/m H:i';
    public const DATETIME_FULL_FORMAT = 'd/m/Y H:i';
    public const EMPTY_DISPLAY = '—';
    public const HOURS_BEFORE_TEACHER_LEAVE = 24;

    public const FLASH_CANCELLED = 'Đã hủy yêu cầu báo nghỉ';
    public const FLASH_CANCEL_NOT_ALLOWED = 'Chỉ có thể hủy đơn đang chờ duyệt.';
    public const FLASH_CANCEL_NOT_FOUND = 'Không tìm thấy yêu cầu báo nghỉ.';

    public const MSG_FROM_TO_REQUIRED = 'Vui lòng chọn từ ngày và đến ngày.';
    public const MSG_TEACHER_REQUIRED = 'Vui lòng chọn giảng viên.';
    public const MSG_SESSION_REQUIRED = 'Vui lòng chọn ít nhất một lớp/ngày nghỉ.';
    public const MSG_QUOTA_EXCEEDED = 'Số buổi chọn vượt quá phép còn lại trong tháng.';
    public const MSG_REASON_REQUIRED = 'Vui lòng nhập lý do báo nghỉ.';
    public const MSG_SAME_MONTH = 'Vui lòng chọn khoảng nghỉ trong cùng một tháng để tính phép tháng.';
    public const CONFIRM_CANCEL_TITLE = 'Hủy yêu cầu báo nghỉ';
    public const CONFIRM_CANCEL_MESSAGE = 'Bạn có chắc chắn muốn hủy yêu cầu báo nghỉ này?';
    public const CONFIRM_CANCEL_SUBMIT = 'Hủy đơn';
    public const CONFIRM_CANCEL_CLOSE = 'Đóng';
}
