<?php

namespace App\Constants;

class CenterClassScheduleConstants
{
    public const MODE_AUTOMATIC = 'automatic';
    public const MODE_MANUAL = 'manual';
    public const SOURCE_AUTOMATIC = self::MODE_AUTOMATIC;
    public const SOURCE_MANUAL = self::MODE_MANUAL;
    public const CLASS_NAME_MANUAL = self::MODE_MANUAL;
    public const CLASS_NAME_AUTOMATIC = self::MODE_AUTOMATIC;
    public const LAYOUT_RECURRING = 'recurring';
    public const LAYOUT_DETAILED = 'detailed';
    public const LAYOUT_CYCLE = 'cycle';
    public const ALLOWED_MODES = [self::MODE_AUTOMATIC, self::MODE_MANUAL];
    public const ALLOWED_LAYOUTS = [self::LAYOUT_RECURRING, self::LAYOUT_DETAILED, self::LAYOUT_CYCLE];
    public const ALLOWED_SOURCES = [self::SOURCE_AUTOMATIC, self::SOURCE_MANUAL];
    public const ALLOWED_RECURRENCES = [1, 2, 3, 4];
    public const MAX_SESSIONS = 1000;
    public const CONFIG_KEYS = [
        'schedule_mode',
        'effective_date',
        'recurrence_weeks',
        'max_sessions',
    ];
}
