<?php

namespace App\Constants;

class CenterTeacherConstants
{
    public const TOTAL_LABEL = 'Tổng GV';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_PENDING = 'pending';
    public const STATUS_INACTIVE = 'inactive';

    public const STATUS_ORDER = [
        self::STATUS_ACTIVE,
        self::STATUS_INACTIVE,
        self::STATUS_PENDING,
    ];

    public const STATUS_LABELS = [
        self::STATUS_ACTIVE => 'Hoạt động',
        self::STATUS_PENDING => 'Chờ vào hệ thống',
        self::STATUS_INACTIVE => 'Vô hiệu hóa',
    ];

    public const DEFAULT_STATUS_COUNTS = [
        self::STATUS_ACTIVE => 0,
        self::STATUS_PENDING => 0,
        self::STATUS_INACTIVE => 0,
    ];
}
