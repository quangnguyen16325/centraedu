<?php

namespace App\Constants;

class GvCenterConstants
{
    public const LIST_PER_PAGE = 12;

    public const FILTER_STATUS_ALL = 'all';
    public const SORT_NEXT_SESSION = 'next_session';
    public const SORT_CLASS_NAME = 'class_name';

    public const ALLOWED_SORTS = [
        self::SORT_NEXT_SESSION,
        self::SORT_CLASS_NAME,
    ];
}
