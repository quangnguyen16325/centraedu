<?php

namespace App\Constants;

class CenterClassTypeConstants
{
    public const ONE_ON_ONE = '11';
    public const GROUP = 'group';
    public const ONE_ON_ONE_MAX_STUDENTS = 1;

    public const PROGRAM_LINE_KAIWA = 'kaiwa';
    public const PROGRAM_LINE_JLPT = 'jlpt';
    public const PROGRAM_LINE_OTHER = 'other';
    public const CATEGORY_TYPE_PROGRAM_LINE = 'program_line';

    public const PROGRAM_LINES = [
        self::PROGRAM_LINE_KAIWA,
        self::PROGRAM_LINE_JLPT,
        self::PROGRAM_LINE_OTHER,
    ];

    public const PROGRAM_LINE_LABELS = [
        self::PROGRAM_LINE_KAIWA => 'Kaiwa',
        self::PROGRAM_LINE_JLPT => 'JLPT',
        self::PROGRAM_LINE_OTHER => 'Khác',
    ];

    public const SIZE_LABELS = [
        self::ONE_ON_ONE => '1:1',
        self::GROUP => 'Lớp nhóm',
    ];

    public const DASHBOARD_TOTAL_LABEL = 'Tổng số lớp';
    public const DASHBOARD_CLASSES_LABEL = 'Lớp học';
    public const DASHBOARD_SCOPE_NOTE = 'Số lớp hiện tại, không phụ thuộc bộ lọc ngày';
    public const INDEX_PATH = '/admincp/center/lop-hoc';
    public const PROGRAM_LINE_LEVEL_PATTERN = '/(^|[^a-z0-9])n[1-5]([^a-z0-9]|$)/';

    /**
     * Resolve Kaiwa/JLPT/Other line from a program row.
     *
     * @param object $program
     *
     * @return string
     */
    public static function resolveFromProgram(object $program): string
    {
        $stored = strtolower(trim((string)($program->program_line ?? '')));

        if (in_array($stored, [
            self::PROGRAM_LINE_KAIWA,
            self::PROGRAM_LINE_JLPT,
        ], true)) {
            return $stored;
        }

        $haystack = strtolower(trim((string)($program->ten ?? '') . ' ' . (string)($program->tags ?? '')));

        if (str_contains($haystack, self::PROGRAM_LINE_KAIWA)) {
            return self::PROGRAM_LINE_KAIWA;
        }

        if (
            str_contains($haystack, self::PROGRAM_LINE_JLPT)
            || (bool)preg_match(self::PROGRAM_LINE_LEVEL_PATTERN, $haystack)
        ) {
            return self::PROGRAM_LINE_JLPT;
        }

        return self::PROGRAM_LINE_OTHER;
    }
}
