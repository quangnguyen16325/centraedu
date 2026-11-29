<?php

namespace App\Constants;

class CenterClassSessionConstants
{
    public const MODE_ONLINE = 'online';
    public const MODE_OFFLINE = 'offline';

    public const LIST_MAX_RANGE_DAYS = 92;

    public const LIST_FILTER_ALL = 'all';
    public const LIST_FILTER_SCHEDULED = 'scheduled';
    public const LIST_FILTER_LIVE = 'live';
    public const LIST_FILTER_COMPLETED = 'completed';
    public const LIST_FILTER_CANCELLED = 'cancelled';

    public const LIST_FILTER_STATUSES = [
        self::LIST_FILTER_ALL,
        self::LIST_FILTER_SCHEDULED,
        self::LIST_FILTER_LIVE,
        self::LIST_FILTER_COMPLETED,
        self::LIST_FILTER_CANCELLED,
    ];

    public const LIST_FILTER_LABELS = [
        self::LIST_FILTER_ALL => 'Tất cả trạng thái',
        self::LIST_FILTER_SCHEDULED => 'Sắp diễn ra',
        self::LIST_FILTER_LIVE => 'Đang diễn ra',
        self::LIST_FILTER_COMPLETED => 'Đã kết thúc',
        self::LIST_FILTER_CANCELLED => 'Đã hủy',
    ];

    public const LIST_SORT_NEWEST = 'newest';
    public const LIST_SORT_OLDEST = 'oldest';
    public const LIST_SORT_NEXT = 'next';

    public const LIST_SORT_OPTIONS = [
        self::LIST_SORT_NEWEST,
        self::LIST_SORT_OLDEST,
        self::LIST_SORT_NEXT,
    ];

    public const LIST_SORT_LABELS = [
        self::LIST_SORT_NEWEST => 'Lớp mới nhất',
        self::LIST_SORT_OLDEST => 'Lớp cũ nhất',
        self::LIST_SORT_NEXT => 'Buổi học gần nhất',
    ];

    public const MODE_FILTER_OPTIONS = [
        ['value' => self::MODE_ONLINE, 'label' => 'Trực tuyến', 'title' => 'Trực tuyến'],
        ['value' => self::MODE_OFFLINE, 'label' => 'Trực tiếp', 'title' => 'Trực tiếp'],
    ];

    public const PER_PAGE_OPTIONS = [
        ['value' => '10', 'label' => '10 dòng/trang', 'title' => '10 dòng/trang'],
        ['value' => '20', 'label' => '20 dòng/trang', 'title' => '20 dòng/trang'],
        ['value' => '50', 'label' => '50 dòng/trang', 'title' => '50 dòng/trang'],
    ];

    public const VIEW_STATUS_UPCOMING = 'upcoming';
    public const VIEW_STATUS_LIVE = 'live';
    public const VIEW_STATUS_ENDED = 'ended';
    public const VIEW_STATUS_CANCELLED = 'cancelled';

    public const VIEW_STATUS_LABELS = [
        self::VIEW_STATUS_UPCOMING => 'Sắp diễn ra',
        self::VIEW_STATUS_LIVE => 'Đang diễn ra',
        self::VIEW_STATUS_ENDED => 'Đã kết thúc',
        self::VIEW_STATUS_CANCELLED => 'Đã hủy',
    ];

    public const SESSION_STATUS_PENDING = 'chua_hoc';
    public const SESSION_STATUS_LIVE = 'dang_hoc';
    public const SESSION_STATUS_COMPLETED = 'da_hoc';
    public const SESSION_STATUS_CANCELLED = 'huy';
    public const SESSION_STATUS_CANCELLED_LEGACY = 'da_huy';
    public const SESSION_STATUS_COMPLETED_LEGACY = 'completed';
    public const SESSION_STATUS_ENDED_LEGACY = 'da_ket_thuc';
    public const OFFLINE_SESSION_STATUS_SCHEDULED = 'scheduled';
    public const OFFLINE_SESSION_STATUS_COMPLETED = 'completed';
    public const OFFLINE_SESSION_STATUS_CANCELLED = 'cancelled';

    public const IMMUTABLE_SESSION_STATUSES = [
        self::SESSION_STATUS_LIVE,
        self::SESSION_STATUS_COMPLETED,
        self::SESSION_STATUS_COMPLETED_LEGACY,
        self::SESSION_STATUS_ENDED_LEGACY,
    ];
    public const COMPLETED_SESSION_STATUSES = [
        self::SESSION_STATUS_COMPLETED,
        self::SESSION_STATUS_COMPLETED_LEGACY,
        self::SESSION_STATUS_ENDED_LEGACY,
    ];
    public const CLOSED_SESSION_STATUSES = [
        self::SESSION_STATUS_COMPLETED,
        self::SESSION_STATUS_COMPLETED_LEGACY,
        self::SESSION_STATUS_ENDED_LEGACY,
        self::SESSION_STATUS_CANCELLED,
        self::OFFLINE_SESSION_STATUS_CANCELLED,
        self::SESSION_STATUS_CANCELLED_LEGACY,
    ];

    public const AUTO_END_BATCH_SIZE = 50;
    public const AUTO_END_MAX_BATCH_SIZE = 200;
    public const AUTO_END_MAX_ATTEMPTS = 5;
    public const AUTO_END_GRACE_MINUTES = 0;
    public const AUTO_END_CLAIM_TIMEOUT_MINUTES = 10;
    public const AUTO_END_RETRY_DELAYS_MINUTES = [1, 2, 4, 8, 16];

    public const PLATFORMS_WITH_DYNAMIC_URL = [
        MeetingPlatformConstants::WEBRTC,
        MeetingPlatformConstants::JITSI,
        MeetingPlatformConstants::BBB,
    ];
}
