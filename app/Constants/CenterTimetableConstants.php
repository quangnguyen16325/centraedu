<?php

namespace App\Constants;

class CenterTimetableConstants
{
    public const DAY_CODES = [
        'T2',
        'T3',
        'T4',
        'T5',
        'T6',
        'T7',
        'CN',
    ];

    public const DAY_LABELS = [
        'Thứ 2',
        'Thứ 3',
        'Thứ 4',
        'Thứ 5',
        'Thứ 6',
        'Thứ 7',
        'Chủ nhật',
    ];

    public const CALENDAR_COLOR_CLASSES = ['', 'c1', 'c2', 'c3', 'c4', 'c5', 'c6', 'c7'];

    public const SESSION_STATUS_LABELS = [
        'live' => 'Đang diễn ra',
        'open' => 'Sắp diễn ra',
        'upcoming' => 'Sắp diễn ra',
        'closed' => 'Đã kết thúc',
        'cancelled' => 'Đã hủy',
    ];

    public const DAY_NAMES = [
        'Chủ nhật',
        'Thứ 2',
        'Thứ 3',
        'Thứ 4',
        'Thứ 5',
        'Thứ 6',
        'Thứ 7',
    ];

    public const HOURLY_TIME_SLOTS = [
        '07:00-08:00',
        '08:00-09:00',
        '09:00-10:00',
        '10:00-11:00',
        '11:00-12:00',
        '13:00-14:00',
        '14:00-15:00',
        '15:00-16:00',
        '16:00-17:00',
        '18:00-19:00',
        '19:00-20:00',
        '20:00-21:00',
    ];
}
