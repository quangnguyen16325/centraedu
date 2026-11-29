<?php

namespace App\Constants;

class CenterDonNghiConstants
{
    public const STUDENT_MIN_ADVANCE_MINUTES = 120;

    public const STATUS_PENDING = 'cho_duyet';
    public const STATUS_APPROVED = 'dong_y';
    public const STATUS_REJECTED = 'tu_choi';
    public const STATUS_APPROVED_LEGACY = 'da_duyet';

    public const APPROVED_STATUSES = [
        self::STATUS_APPROVED,
        self::STATUS_APPROVED_LEGACY,
    ];

    public const TEACHER_APPROVED_STATUSES = [
        self::STATUS_APPROVED_LEGACY,
        self::STATUS_APPROVED,
        'approved',
    ];

    public const CANCEL_RESULT_NOT_FOUND = 'not_found';
    public const CANCEL_RESULT_NOT_PENDING = 'not_pending';
    public const CANCEL_RESULT_CANCELLED = 'cancelled';

    public const STATUS_LABELS = [
        self::STATUS_PENDING => 'Chờ phê duyệt',
        self::STATUS_APPROVED => 'Phê duyệt',
        self::STATUS_REJECTED => 'Không phê duyệt',
        self::STATUS_APPROVED_LEGACY => 'Phê duyệt',
    ];

    public const STATUS_FILTER_OPTIONS = [
        self::STATUS_PENDING => 'Chờ phê duyệt',
        self::STATUS_APPROVED => 'Phê duyệt',
        self::STATUS_REJECTED => 'Không phê duyệt',
    ];

    public const DEFAULT_STATUS_COUNTS = [
        'tong' => 0,
        self::STATUS_PENDING => 0,
        self::STATUS_APPROVED => 0,
        self::STATUS_REJECTED => 0,
    ];

    public const ACTION_APPROVE = 'dong_y';
    public const ACTION_REJECT = 'tu_choi';

    public const DEFAULT_PER_PAGE = 12;

    public const FILTER_PARAM_STATUS = 'trang_thai';
    public const FILTER_PARAM_STATUS_ALIAS = 'tt';
    public const FILTER_PARAM_CLASS = 'center_lhp_id';
    public const FILTER_PARAM_CLASS_ALIAS = 'lhp_id';
    public const FILTER_PARAM_SEARCH = 'search';
    public const FILTER_PARAM_SEARCH_ALIAS = 'kw';

    public const FLASH_APPROVED = 'Đã phê duyệt đơn nghỉ';
    public const FLASH_REJECTED = 'Đã từ chối đơn nghỉ';
    public const FLASH_REJECT_REASON_REQUIRED = 'Vui lòng nhập lý do từ chối.';

    public const REJECT_NOTE_MAX_LENGTH = 1000;
    public const REJECT_NOTE_LABEL = 'Lý do từ chối';
    public const REJECT_NOTE_PLACEHOLDER = 'Nhập lý do từ chối để học viên và phòng đào tạo theo dõi...';

    public const CONFIRM_APPROVE_TITLE = 'Phê duyệt đơn nghỉ';
    public const CONFIRM_APPROVE_MESSAGE = 'Bạn có chắc chắn muốn phê duyệt đơn nghỉ của %s?';
    public const CONFIRM_REJECT_TITLE = 'Không phê duyệt đơn nghỉ';
    public const CONFIRM_REJECT_MESSAGE = 'Bạn có chắc chắn muốn từ chối đơn nghỉ của %s?';
    public const CONFIRM_CANCEL_LABEL = 'Hủy';
    public const DETAIL_TITLE = 'Chi tiết đơn xin nghỉ';
    public const DETAIL_VIEW_LABEL = 'Xem chi tiết';
    public const DETAIL_CLOSE_LABEL = 'Đóng';
    public const DETAIL_SESSION_COUNT_LABEL = '1 buổi';
    public const EMPTY_DISPLAY = '—';
    public const EVIDENCE_URL_PREFIXES = ['http://', 'https://', '/'];

    public const CREATED_AT_FORMAT = 'H:i d/m/Y';
    public const LEAVE_DATE_FORMAT = 'd/m/Y';
    public const LEAVE_TIME_FORMAT = 'H:i';
}
