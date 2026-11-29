<?php

namespace App\Constants;

class CenterXpLeaderboardConstants
{
    public const SCOPE_CLASS = 'class';
    public const SCOPE_PROGRAM = 'program';
    public const SCOPE_ALL = 'all';
    public const SCOPES = [self::SCOPE_CLASS, self::SCOPE_PROGRAM, self::SCOPE_ALL];
    public const PERIOD_DAY = 'day';
    public const PERIOD_WEEK = 'week';
    public const PERIOD_MONTH = 'month';
    public const PERIOD_ALL = 'all';
    public const PERIODS = [self::PERIOD_DAY, self::PERIOD_WEEK, self::PERIOD_MONTH, self::PERIOD_ALL];
    public const SOURCE_EXAM = 'exam';
    public const SOURCE_QUIZ = 'quiz';
    public const SOURCE_HOMEWORK = 'homework';
    public const SOURCE_VIDEO = 'video';
    public const SOURCE_LIVE = 'live';
    public const SOURCE_REWARD = 'reward';
    public const TOP_LIMIT = 50;
    public const DEFAULT_LIMIT = 10;
    public const MODE_LEDGER = 'ledger';
    public const MODE_LEGACY = 'legacy';
    public const COMPONENT_KEYS = ['academic', 'diligence', 'interaction', 'reward'];
    public const TIE_BREAK = 'total_points_desc_student_code_asc';
}
