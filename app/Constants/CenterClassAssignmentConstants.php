<?php

namespace App\Constants;

class CenterClassAssignmentConstants
{
    public const REQUEST_STATUS_PENDING = 'pending';
    public const REQUEST_STATUS_PROCESSING = 'processing';
    public const REQUEST_STATUS_ASSIGNED = 'assigned';
    public const REQUEST_STATUS_CANCELLED = 'cancelled';
    public const REQUEST_STATUS_ALL = 'all';

    public const REQUEST_STATUSES = [
        self::REQUEST_STATUS_PENDING,
        self::REQUEST_STATUS_PROCESSING,
        self::REQUEST_STATUS_ASSIGNED,
        self::REQUEST_STATUS_CANCELLED,
    ];

    public const REQUEST_STATUS_FILTERS = [
        '',
        self::REQUEST_STATUS_PENDING,
        self::REQUEST_STATUS_PROCESSING,
        self::REQUEST_STATUS_ASSIGNED,
        self::REQUEST_STATUS_CANCELLED,
    ];

    public const OPEN_REQUEST_STATUSES = [
        self::REQUEST_STATUS_PENDING,
        self::REQUEST_STATUS_PROCESSING,
    ];

    public const REQUEST_STATUS_SORT_ORDER = [
        self::REQUEST_STATUS_PENDING,
        self::REQUEST_STATUS_PROCESSING,
        self::REQUEST_STATUS_ASSIGNED,
        self::REQUEST_STATUS_CANCELLED,
    ];

    public const CLASS_STATUS_ACTIVE = 'active';
    public const CLASS_STATUS_IN_PROGRESS = 'dang_dien_ra';
    public const CLASS_STATUS_UPCOMING = 'sap_mo';
    public const CLASS_STATUS_ACTIVE_LEGACY = '1';
    public const CLASS_STATUS_COMPLETED = 'da_ket_thuc';
    public const CLASS_STATUS_COMPLETED_LEGACY = 'completed';

    public const ACTIVE_CLASS_STATUSES = [
        self::CLASS_STATUS_ACTIVE,
        self::CLASS_STATUS_IN_PROGRESS,
        self::CLASS_STATUS_UPCOMING,
        self::CLASS_STATUS_ACTIVE_LEGACY,
    ];

    public const CLASS_STATUS_LOCKED = 'locked';
    public const CLASS_STATUS_CANCELLED = 'cancelled';

    public const STUDENT_CLASS_STATUSES = [
        self::CLASS_STATUS_ACTIVE,
        self::CLASS_STATUS_IN_PROGRESS,
        self::CLASS_STATUS_UPCOMING,
        self::CLASS_STATUS_ACTIVE_LEGACY,
        self::CLASS_STATUS_COMPLETED,
        self::CLASS_STATUS_COMPLETED_LEGACY,
        self::CLASS_STATUS_LOCKED,
        self::CLASS_STATUS_CANCELLED,
    ];

    public const ENROLLMENT_TABLE = 'table_center_sv_lophocphan';
    public const ENROLLMENT_STATUS_ACTIVE = 0;
    public const ENROLLMENT_STATUS_WITHDRAWN = 2;

    public const LEARNING_STATUS_ACTIVE = 'learning';
    public const LEARNING_STATUS_NO_ACTIVE_CLASS = 'no_active_class';

    public const LIST_PER_PAGE = 25;
}
