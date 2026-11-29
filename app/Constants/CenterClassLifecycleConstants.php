<?php

namespace App\Constants;

class CenterClassLifecycleConstants
{
    public const LIST_PER_PAGE = 15;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_LOCKED = 'locked';
    public const STATUS_CANCELLED = 'cancelled';

    public const CLOSED_STATUSES = [
        self::STATUS_LOCKED,
        self::STATUS_CANCELLED,
        'completed',
        'da_ket_thuc',
    ];

    public const ACTIVE_SESSION_CLASS_STATUSES = [
        self::STATUS_ACTIVE,
        'dang_day',
    ];

    public const VISIBILITY_PUBLIC = 'public';
    public const VISIBILITY_PRIVATE = 'private';

    public const PARTICIPANT_VISIBILITY_PUBLIC = 'public';
    public const PARTICIPANT_VISIBILITY_PRIVATE = 'private';

    public const ALLOWED_STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_ACTIVE,
        self::STATUS_LOCKED,
        self::STATUS_CANCELLED,
    ];

    public const OPEN_STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_ACTIVE,
    ];

    public const STATUSES_WITHOUT_FUTURE_SESSIONS = [
        self::STATUS_LOCKED,
        self::STATUS_CANCELLED,
    ];

    public const ALLOWED_VISIBILITIES = [
        self::VISIBILITY_PUBLIC,
        self::VISIBILITY_PRIVATE,
    ];

    public const ALLOWED_PARTICIPANT_VISIBILITIES = [
        self::PARTICIPANT_VISIBILITY_PUBLIC,
        self::PARTICIPANT_VISIBILITY_PRIVATE,
    ];

    public const STATUS_LABELS = [
        self::STATUS_DRAFT => 'Chưa diễn ra',
        self::STATUS_ACTIVE => 'Đang diễn ra',
        self::STATUS_LOCKED => 'Đã hoàn thành',
        self::STATUS_CANCELLED => 'Đã hủy',
    ];

    public const STATUS_BADGE_CLASSES = [
        self::STATUS_DRAFT => 'cd-badge-amber',
        self::STATUS_ACTIVE => 'cd-badge-green',
        self::STATUS_LOCKED => 'cd-badge-indigo',
        self::STATUS_CANCELLED => 'cd-badge-red',
    ];

    public const VISIBILITY_LABELS = [
        self::VISIBILITY_PUBLIC => 'Công khai',
        self::VISIBILITY_PRIVATE => 'Riêng tư',
    ];
}
