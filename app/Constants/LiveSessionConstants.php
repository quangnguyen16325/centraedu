<?php

namespace App\Constants;

class LiveSessionConstants
{
    public const STATUS_LIVE = 'live';
    public const STATUS_OPEN = 'open';
    public const STATUS_UPCOMING = 'upcoming';
    public const STATUS_ENDED = 'ended';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_LEAVE = 'leave';

    public const JOINABLE_STATUSES = [
        self::STATUS_LIVE,
        self::STATUS_OPEN,
        self::STATUS_UPCOMING,
    ];

    public const ACTIVE_STATUSES = [
        self::STATUS_LIVE,
        self::STATUS_OPEN,
        self::STATUS_UPCOMING,
    ];

    public const STATUS_PRIORITY = [
        self::STATUS_LIVE => 0,
        self::STATUS_OPEN => 1,
        self::STATUS_UPCOMING => 2,
        self::STATUS_ENDED => 3,
        self::STATUS_LEAVE => 4,
        self::STATUS_CANCELLED => 5,
    ];

    public const STATUS_LABELS = [
        self::STATUS_LIVE => 'Đang diễn ra',
        self::STATUS_OPEN => 'Đã mở phòng',
        self::STATUS_UPCOMING => 'Sắp diễn ra',
        self::STATUS_ENDED => 'Đã kết thúc',
        self::STATUS_CANCELLED => 'Đã hủy',
        self::STATUS_LEAVE => 'Đã báo nghỉ',
    ];
}
