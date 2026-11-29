<?php

namespace App\Constants;

class CenterAttendanceConstants
{
    public const OVERVIEW_PER_PAGE = 10;
    public const ROLL_CALL_PER_PAGE = 15;
    public const SUMMARY_PER_PAGE = 15;

    public const LESSON_COUNT_MIN = 1;
    public const LESSON_COUNT_MAX = 3;
    public const LESSON_COUNT_INVALID_MESSAGE = 'Số bài đã dạy trong buổi phải từ 1 đến 3.';
    public const LESSON_OVERFLOW_WARNING = 'Lưu ý: lớp đã dạy %d bài, vượt tổng %d buổi%s. Vui lòng báo Phòng Đào tạo kiểm tra lại.';
    public const LESSON_OVERFLOW_NO_PROGRAM_COUNT = ' (chương trình chưa nhập số buổi học, đang tính theo số lịch đã xếp)';

    public const STATUS_PRESENT = 'present';
    public const STATUS_ABSENT = 'absent';
    public const STATUS_LATE = 'late';
    public const STATUS_EXCUSED = 'excused';

    public const STATUSES = [
        self::STATUS_PRESENT,
        self::STATUS_ABSENT,
        self::STATUS_LATE,
        self::STATUS_EXCUSED,
    ];

    public const STATUS_VIEW_DATA = [
        self::STATUS_PRESENT => ['class' => 'present', 'symbol' => '✓', 'title' => 'Có mặt'],
        self::STATUS_ABSENT => ['class' => 'absent', 'symbol' => '✗', 'title' => 'Vắng'],
        self::STATUS_LATE => ['class' => 'late', 'symbol' => 'T', 'title' => 'Trễ'],
        self::STATUS_EXCUSED => ['class' => 'excused', 'symbol' => 'P', 'title' => 'Có phép'],
    ];
}
