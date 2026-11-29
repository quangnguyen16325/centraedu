<?php

namespace App\Constants;

class ZoomAccountTypeConstants
{
    public const BASIC = 1;
    public const LICENSED = 2;
    public const UNASSIGNED = 4;
    public const NONE = 99;

    public const LABELS = [
        self::BASIC => 'Basic',
        self::LICENSED => 'Licensed',
        self::UNASSIGNED => 'Chưa cấp quyền Meetings',
        self::NONE => 'Không có quyền Meetings',
    ];
}
