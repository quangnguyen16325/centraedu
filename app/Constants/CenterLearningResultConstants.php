<?php

namespace App\Constants;

class CenterLearningResultConstants
{
    public const LINE_JLPT = CenterClassTypeConstants::PROGRAM_LINE_JLPT;
    public const LINE_KAIWA = CenterClassTypeConstants::PROGRAM_LINE_KAIWA;

    public const LINES = [
        self::LINE_JLPT,
        self::LINE_KAIWA,
    ];

    public const LINE_LABELS = [
        self::LINE_JLPT => 'Kết quả học viên JLPT',
        self::LINE_KAIWA => 'Kết quả học viên Kaiwa',
    ];

    public const TAB_EXAMS = 'bai-thi';
    public const TAB_HOMEWORK = 'bai-tap';

    public const TAB_LABELS = [
        self::TAB_EXAMS => 'Bài thi / kiểm tra',
        self::TAB_HOMEWORK => 'Bài tập về nhà',
    ];

    public const EXCLUDED_EXAM_KINDS = [
        BaoCaoConstants::EXAM_KIND_MOCK_TEST,
    ];

    public const PAGE_TITLE = 'Kết quả học viên';
    public const PAGE_SUBTITLE = 'Chọn lớp để xem kết quả bài thi và bài tập về nhà của học viên.';

    public const VIEW_INDEX = 'trungtam.kqhocvien.index';
    public const VIEW_EXAMS = 'trungtam.kqthi.index';
    public const VIEW_HOMEWORK = 'trungtam.kqbaitap.index';

    public const ROUTE_INDEX = 'ad.center.kqhocvien.index';
    public const ROUTE_EXAMS = 'ad.center.kqhocvien.exams';
    public const ROUTE_HOMEWORK = 'ad.center.kqhocvien.homework';
}
