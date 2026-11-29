<?php

namespace App\Constants;

class OperationTicketConstants
{
    public const TABLE = 'table_center_operation_tickets';

    public const STATUS_OPEN = 'open';
    public const STATUS_RESOLVED = 'resolved';

    public const STATUSES = [
        self::STATUS_OPEN,
        self::STATUS_RESOLVED,
    ];

    public const STATUS_LABELS = [
        self::STATUS_OPEN => 'Chưa xử lý',
        self::STATUS_RESOLVED => 'Đã xử lý',
    ];

    public const STATUS_BADGE_CLASSES = [
        self::STATUS_OPEN => 'rpt-badge-yellow',
        self::STATUS_RESOLVED => 'rpt-badge-green',
    ];

    public const STATUS_FILTER_ALL = '';

    public const LIST_PER_PAGE = 20;

    public const TITLE_MAX_LENGTH = 255;

    public const STUDENT_CODE_MAX_LENGTH = 50;

    public const SEARCH_MAX_LENGTH = 100;

    public const DELETE_CONFIRM_WITH_TITLE = 'Bạn có chắc chắn muốn xóa ticket “%s”?';

    public const DELETE_CONFIRM_WITHOUT_TITLE = 'Bạn có chắc chắn muốn xóa ticket này?';

    public const DELETE_CONFIRM_HINT = 'Hành động này không thể hoàn tác.';
}
