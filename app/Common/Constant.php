<?php

namespace App\Common;

class Constant
{
    public const SESSION_KEY = [
        'HocKyHienTai_Id' => 'HocKyHienTai_Id',
        'HocKys' => 'HocKys',
    ];

    public const PERMISSIONS = [
        'DANHGIA' => '',
        'CBL_DANHGIA' => '',
        'XEM_DANHGIA' => '',
        'XEM_ALL_DANHGIA' => '',
        'TONGHOP_DANHGIA' => '',
        'TONGHOP_DANHGIA_ALL' => '',
        'NHANXET_DANHGIA' => '',
        'NHANXET_DANHGIA_ALL' => '',
    ];

    public const ROLE_GUEST = 'guest';
    public const ROLE_STUDENT = 'student';
    public const JLPT_TOTAL_SCORE = 180;

    public const STUDENT_STATUS_PAGE_SIZE = 20;
    public const STUDENT_STATUS_PASS_SCORE_THRESHOLD = 5;

    public const STUDENT_STATUS_ACCESS_ACTIVE = 0;
    public const STUDENT_STATUS_ACCESS_INACTIVE = 1;

    public const STUDENT_STATUS_LATE_TARGET_STUDENT = 'hv';

    public const STUDENT_STATUS_EMPTY_DISPLAY = '—';
    public const STUDENT_STATUS_DATE_DISPLAY_FORMAT = 'd/m/Y';

    public const STUDENT_STATUS_FILTER_ALL_CLASS = '-- Tất cả lớp --';
    public const STUDENT_STATUS_FILTER_ALL_ACCESS = '-- Tất cả trạng thái --';
    public const STUDENT_STATUS_FILTER_ALL_RESULT = '-- Tất cả kết quả --';
    public const STUDENT_STATUS_SEARCH_PLACEHOLDER = '🔍 Tìm MSSV, họ tên, tên lớp...';
    public const STUDENT_STATUS_EMPTY_MESSAGE = 'Chưa có dữ liệu học viên';

    public const STUDENT_STATUS_ACCESS_LABELS = [
        self::STUDENT_STATUS_ACCESS_ACTIVE => 'Tham gia',
        self::STUDENT_STATUS_ACCESS_INACTIVE => 'Chưa học',
    ];

    public const STUDENT_STATUS_ACCESS_FILTER_LABELS = [
        self::STUDENT_STATUS_ACCESS_ACTIVE => 'Tham gia',
        self::STUDENT_STATUS_ACCESS_INACTIVE => 'Chưa học',
    ];

    public const STUDENT_STATUS_ACCESS_BADGE_CLASSES = [
        self::STUDENT_STATUS_ACCESS_ACTIVE => 'rpt-badge-green',
        self::STUDENT_STATUS_ACCESS_INACTIVE => 'rpt-badge-blue',
    ];

    public const STUDENT_STATUS_RESULT_PASS = 'pass';
    public const STUDENT_STATUS_RESULT_FAIL = 'fail';
    public const STUDENT_STATUS_RESULT_PENDING = 'pending';

    public const STUDENT_STATUS_RESULT_STATUSES = [
        self::STUDENT_STATUS_RESULT_PASS,
        self::STUDENT_STATUS_RESULT_FAIL,
        self::STUDENT_STATUS_RESULT_PENDING,
    ];

    public const STUDENT_STATUS_RESULT_LABELS = [
        self::STUDENT_STATUS_RESULT_PASS => 'Hoàn thành',
        self::STUDENT_STATUS_RESULT_FAIL => 'Không đạt',
        self::STUDENT_STATUS_RESULT_PENDING => 'Chưa hoàn thành',
    ];

    public const STUDENT_STATUS_RESULT_FILTER_LABELS = [
        self::STUDENT_STATUS_RESULT_PASS => 'Hoàn thành',
        self::STUDENT_STATUS_RESULT_FAIL => 'Không đạt',
        self::STUDENT_STATUS_RESULT_PENDING => 'Chưa hoàn thành',
    ];

    public const STUDENT_STATUS_RESULT_BADGE_CLASSES = [
        self::STUDENT_STATUS_RESULT_PASS => 'rpt-badge-green',
        self::STUDENT_STATUS_RESULT_FAIL => 'rpt-badge-red',
        self::STUDENT_STATUS_RESULT_PENDING => 'rpt-badge-blue',
    ];

    public const STUDENT_STATUS_LEAVE_APPROVED = 'dong_y';
    public const STUDENT_STATUS_LEAVE_APPROVED_LEGACY = 'da_duyet';

    public const STUDENT_STATUS_APPROVED_LEAVE_STATUSES = [
        self::STUDENT_STATUS_LEAVE_APPROVED,
        self::STUDENT_STATUS_LEAVE_APPROVED_LEGACY,
    ];

    public const STUDENT_STATUS_EXAM_SUBMITTED = 'submitted';
    public const STUDENT_STATUS_EXAM_GRADED = 'graded';

    public const STUDENT_STATUS_EXAM_SUBMITTED_STATUSES = [
        self::STUDENT_STATUS_EXAM_SUBMITTED,
        self::STUDENT_STATUS_EXAM_GRADED,
    ];

    public $API_DAOTAO_URI;
    public $API_DAOTAO_SECRET;

    public function __construct()
    {
        $this->API_DAOTAO_URI = env('API_DAOTAO_URI', 'localhost');
        $this->API_DAOTAO_SECRET = env('API_DAOTAO_SECRET', 'localhost');
    }
}
