<?php

namespace App\Constants;

class JlptExamLeaderboardConstants
{
    public const TEACHER_TABLE = 'table_giangvien';

    public const SOURCE_TYPE_QUIZ = 'quiz';
    public const SOURCE_TYPE_EXAM = 'exam';

    public const EXAM_WEIGHT = 4;
    public const QUIZ_WEIGHT = 2;
    public const EXAM_COUNT_BONUS = 20;
    public const QUIZ_COUNT_BONUS = 10;
    public const MAX_PERCENT = 100.0;
    public const SCORE_DECIMALS = 1;
    public const TOP_RANK_LIMIT = 3;
    public const PER_PAGE = 5;

    public const QUERY_PAGE = 'page';
    public const PAGINATION_VIEW = 'center.partials.center_pagination';
    public const CSS_PATH = 'css/jlpt-exam-leaderboard.css';
    public const SCRIPT_PATH = 'js/jlpt-exam-leaderboard.js';
    public const TAB_KEY = 'exam-leaderboard';
    public const VARIANT = 'exam';
    public const HAS_ROWS_KEY = 'has_attempts';
    public const PAYLOAD_HAS_ROWS = 'has_rows';

    public const SESSION_ADMIN_EMAIL = 'emailtrungtam';
    public const SESSION_TEACHER_EMAIL = 'emailgv';
    public const SESSION_MASV = 'masv';
    public const SESSION_IS_STUDENT = 'is_center_sv';
    public const SESSION_IS_TEACHER = 'is_center_gv';

    public const MESSAGE_UNAUTHORIZED = 'Unauthorized';
    public const MESSAGE_FORBIDDEN = 'Bạn không có quyền xem bảng xếp hạng lớp này.';
    public const MESSAGE_NOT_FOUND = 'Không tìm thấy lớp học.';
    public const MESSAGE_NOT_JLPT = 'Bảng xếp hạng bài thi chỉ áp dụng cho lớp JLPT.';
    public const MESSAGE_NO_STUDENTS = 'Lớp học chưa có học viên.';
    public const MESSAGE_NO_SCORES = 'Chưa có kết quả bài kiểm tra hoặc bài thi thử.';
    public const MESSAGE_LOAD_ERROR = 'Không thể tải bảng xếp hạng. Vui lòng thử lại.';
    public const MESSAGE_LOADING = 'Đang tải bảng xếp hạng...';
    public const FORMULA_NOTE = 'Điểm xếp hạng = điểm thi (kiểm tra + thi thử) × 4 + điểm quiz × 2 + thưởng số bài, lấy điểm tốt nhất mỗi bài.';

    public const TITLE = 'Bảng xếp hạng bài thi';
    public const COL_RANK = 'Hạng';
    public const COL_STUDENT = 'Học viên';
    public const COL_TEST = 'Bài kiểm tra';
    public const COL_MOCK = 'Bài thi thử';
    public const COL_POINTS = 'Điểm xếp hạng';
    public const YOU_BADGE = 'Bạn';
    public const ITEM_LABEL = 'học viên';
    public const SCORE_SUFFIX = '%';
}
