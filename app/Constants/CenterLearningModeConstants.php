<?php

namespace App\Constants;

class CenterLearningModeConstants
{
    public const OFFLINE_MODE = 'truc_tiep';
    public const ONLINE_MODE = 'truc_tuyen';
    public const VIDEO_MODE = 'video';
    public const VIDEO_TIME_SCHEDULED = 'theo_lich';
    public const VIDEO_TIME_FLEXIBLE = 'tuy_thich';
    public const VIDEO_OPEN_ALWAYS = 'luan_mo';
    public const VIDEO_OPEN_BY_DATE = 'theo_ngay';
    public const VIDEO_OPEN_AFTER_PREVIOUS = 'hoc_xong_bai_cu';
    public const VIDEO_OPEN_AFTER_EXAM = 'qua_de_thi';

    public const VIDEO_TIME_OPTIONS = [
        self::VIDEO_TIME_SCHEDULED,
        self::VIDEO_TIME_FLEXIBLE,
    ];

    public const VIDEO_OPEN_OPTIONS = [
        self::VIDEO_OPEN_ALWAYS,
        self::VIDEO_OPEN_BY_DATE,
        self::VIDEO_OPEN_AFTER_PREVIOUS,
        self::VIDEO_OPEN_AFTER_EXAM,
    ];

    public const ALLOWED_MODES = [
        self::OFFLINE_MODE,
        self::ONLINE_MODE,
        self::VIDEO_MODE,
    ];

    public const SESSION_MODES = [
        self::OFFLINE_MODE,
        self::ONLINE_MODE,
    ];

    public const WEEKDAY_ISO_MAP = [
        'T2' => 1,
        'T3' => 2,
        'T4' => 3,
        'T5' => 4,
        'T6' => 5,
        'T7' => 6,
        'CN' => 7,
    ];

    public const WEEKDAY_LABELS = [
        'T2' => 'Thứ 2',
        'T3' => 'Thứ 3',
        'T4' => 'Thứ 4',
        'T5' => 'Thứ 5',
        'T6' => 'Thứ 6',
        'T7' => 'Thứ 7',
        'CN' => 'Chủ nhật',
    ];

    public const CARBON_WEEKDAY_LABELS = [
        'CN',
        'Thứ 2',
        'Thứ 3',
        'Thứ 4',
        'Thứ 5',
        'Thứ 6',
        'Thứ 7',
    ];

    public const SCHEDULE_INPUTS = [
        self::OFFLINE_MODE => [
            'days' => 'of_lich_thu',
            'times' => 'of_lich_thu_gio',
            'label' => 'trực tiếp',
            'schedule_mode' => 'of_schedule_mode',
            'effective_date' => 'of_effective_date',
            'recurrence_weeks' => 'of_recurrence_weeks',
            'max_sessions' => 'of_max_sessions',
            'extra_slots' => 'of_extra_slots',
        ],
        self::ONLINE_MODE => [
            'days' => 'tt_lich_thu',
            'times' => 'tt_lich_thu_gio',
            'label' => 'trực tuyến',
            'schedule_mode' => 'tt_schedule_mode',
            'effective_date' => 'tt_effective_date',
            'recurrence_weeks' => 'tt_recurrence_weeks',
            'max_sessions' => 'tt_max_sessions',
            'extra_slots' => 'tt_extra_slots',
        ],
    ];
}
