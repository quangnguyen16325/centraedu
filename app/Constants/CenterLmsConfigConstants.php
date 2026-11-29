<?php

namespace App\Constants;

class CenterLmsConfigConstants
{
    public const DEFAULT_PER_PAGE = 9;

    public const TYPE_MOODLE = 'moodle';
    public const TYPE_CANVAS = 'canvas';
    public const TYPE_SCORM = 'scorm';
    public const TYPE_ZOOM = 'zoom';
    public const TYPE_MEET = 'meet';
    public const TYPE_TEAMS = 'teams';
    public const TYPE_KHAC = 'khac';

    public const TYPES = [
        self::TYPE_MOODLE => 'Moodle',
        self::TYPE_CANVAS => 'Canvas',
        self::TYPE_SCORM => 'SCORM Cloud / LMS',
        self::TYPE_ZOOM => 'Zoom LMS',
        self::TYPE_MEET => 'Google Meet',
        self::TYPE_TEAMS => 'MS Teams',
        self::TYPE_KHAC => 'Khác',
    ];

    public const STATUS_ACTIVE = '1';
    public const STATUS_INACTIVE = '0';
}
