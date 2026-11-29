<?php

namespace App\Constants;

class CenterHomeworkConstants
{
    public const SOURCE_MODERN = 'modern';
    public const SOURCE_LEGACY = 'legacy';
    public const MISSING_HOMEWORK_LABEL = 'Không tìm thấy bài tập gốc';

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_CLOSED = 'closed';

    public const STATUS_LABELS = [
        self::STATUS_DRAFT => 'Nháp',
        self::STATUS_PUBLISHED => 'Công khai',
        self::STATUS_CLOSED => 'Đã đóng',
    ];

    public const STATUS_ICONS = [
        self::STATUS_DRAFT => 'fa-file-text-o',
        self::STATUS_PUBLISHED => 'fa-globe',
        self::STATUS_CLOSED => 'fa-lock',
    ];
}
