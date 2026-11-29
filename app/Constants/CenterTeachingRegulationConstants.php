<?php

namespace App\Constants;

class CenterTeachingRegulationConstants
{
    public const TYPE_REGULATION = 'quy_che';
    public const TYPE_TEACHING_HOUR = 'gio_day';
    public const TYPE_ATTENDANCE = 'cham_cong';
    public const TYPE_OTHER = 'khac';
    public const TYPE_GENERAL = 'general';

    public const TYPE_LABELS = [
        self::TYPE_REGULATION => 'Quy chế',
        self::TYPE_TEACHING_HOUR => 'Giờ dạy',
        self::TYPE_ATTENDANCE => 'Chấm công',
        self::TYPE_OTHER => 'Khác',
        self::TYPE_GENERAL => 'Chung',
    ];

    public const SORT_OPTIONS = [
        'newest' => 'Mới nhất trước',
        'oldest' => 'Cũ nhất trước',
        'name' => 'A → Z',
    ];
}
