<?php

namespace App\Constants;

class CenterExamResultConstants
{
    public const ATTEMPT_TABLE = 'table_center_exam_attempt';

    public const EXAM_TABLE = 'table_center_exam';

    public const STUDENT_TABLE = 'table_sinhvien';

    public const LEAD_TABLE = 'table_center_leads';

    public const CLASS_TABLE = 'table_center_lophocphan';

    public const ENROLLMENT_TABLE = 'table_center_sv_lophocphan';

    public const PASS_SCORE = 5.0;

    public const RESULT_STATUS_FAILED = 'failed';

    public const RESULT_STATUS_PASSED = 'passed';

    public const RESULT_STATUS_ABSENT = 'absent';

    public const RESULT_STATUS_NEED_GRADING = 'need_grading';

    public const RESULT_STATUSES = [
        self::RESULT_STATUS_FAILED,
        self::RESULT_STATUS_PASSED,
        self::RESULT_STATUS_ABSENT,
        self::RESULT_STATUS_NEED_GRADING,
    ];

    public const RESULT_STATUS_LABELS = [
        self::RESULT_STATUS_FAILED => 'Chưa đạt',
        self::RESULT_STATUS_PASSED => 'Đạt',
        self::RESULT_STATUS_ABSENT => 'Bỏ thi',
        self::RESULT_STATUS_NEED_GRADING => 'Cần chấm',
    ];

    public const GRADING_STATUS_PENDING_ESSAY = 'pending_essay';

    public const ATTEMPT_STATUS_IN_PROGRESS = 'in_progress';

    public const EXAM_KIND_TEST = 'test';

    public const EXAM_KINDS = [
        BaoCaoConstants::EXAM_KIND_MOCK_TEST,
        self::EXAM_KIND_TEST,
    ];

    public const EXAM_KIND_LABELS = [
        BaoCaoConstants::EXAM_KIND_MOCK_TEST => 'Bài thi thử',
        self::EXAM_KIND_TEST => 'Bài thi chính thức',
    ];

    public const EMAIL_STATUS_SENT = 'sent';

    public const EMAIL_STATUS_PENDING = 'pending';

    public const EMAIL_STATUSES = [
        self::EMAIL_STATUS_SENT,
        self::EMAIL_STATUS_PENDING,
    ];

    public const EMAIL_STATUS_LABELS = [
        self::EMAIL_STATUS_SENT => 'Đã gửi',
        self::EMAIL_STATUS_PENDING => 'Chưa gửi',
    ];

    public const SORT_NEWEST = 'newest';

    public const SORT_OLDEST = 'oldest';

    public const SORT_SCORE_DESC = 'score_desc';

    public const SORT_SCORE_ASC = 'score_asc';

    public const DEFAULT_SORT = self::SORT_NEWEST;

    public const SORT_OPTIONS = [
        ['value' => self::SORT_NEWEST, 'label' => 'Mới nhất'],
        ['value' => self::SORT_OLDEST, 'label' => 'Cũ nhất'],
        ['value' => self::SORT_SCORE_DESC, 'label' => 'Điểm cao → thấp'],
        ['value' => self::SORT_SCORE_ASC, 'label' => 'Điểm thấp → cao'],
    ];

    public const FILTER_PARAM_CLASS = 'center_lhp_id';

    public const FILTER_PARAM_RESULT_STATUS = 'result_status';

    public const FILTER_PARAM_SORT = 'sort';

    public const FILTER_PARAM_LEVEL_CODE = 'level_code';

    public const FILTER_PARAM_SITE_CODE = 'site_code';

    public const SITE_CODES = ['edura', 'kotora'];

    public const SITE_FILTER_OPTIONS = [
        ['value' => 'edura', 'label' => 'Edura'],
        ['value' => 'kotora', 'label' => 'Kotora'],
    ];

    public const FILTER_PARAM_FROM = 'from';

    public const FILTER_PARAM_TO = 'to';

    public const SEARCH_MAX_LENGTH = 255;

    public const LIST_PER_PAGE = 20;

    public const PAGE_TITLE = 'Kết quả học viên';

    public const PAGE_SUBTITLE = 'Tổng hợp kết quả thi của học viên theo lớp giảng dạy.';

    public const SEARCH_PLACEHOLDER = 'Tìm học viên hoặc tên bài thi...';

    public const SEARCH_LABEL = 'Tìm kiếm';

    public const CLASS_FILTER_LABEL = 'Lớp học';

    public const CLASS_FILTER_ALL = 'Tất cả';

    public const CLASS_FILTER_ICON = '📖';

    public const RESULT_STATUS_FILTER_LABEL = 'Trạng thái kết quả';

    public const RESULT_STATUS_FILTER_ALL = 'Tất cả';

    public const SORT_LABEL = 'Sắp xếp theo';

    public const ADVANCED_FILTER_LABEL = 'Lọc nâng cao';

    public const APPLY_FILTER_LABEL = 'Lọc';

    public const CLEAR_FILTER_LABEL = 'Xóa lọc';

    public const TOTAL_RECORDS_PREFIX = 'Tổng số ';

    public const TOTAL_RECORDS_SUFFIX = ' bản ghi';

    public const EMPTY_MESSAGE = 'Không có bản ghi thỏa mãn';

    public const EMPTY_DEFAULT_MESSAGE = 'Chưa có kết quả thi';

    public const FILTER_ALL_EXAM_KIND = 'Tất cả loại bài';

    public const FILTER_ALL_EMAIL_STATUS = 'Tất cả email';

    public const EXAM_KIND_FILTER_LABEL = 'Loại bài thi';

    public const EMAIL_STATUS_FILTER_LABEL = 'Trạng thái email';

    public const PENDING_SUBMIT_LABEL = 'Bài chưa Submit';

    public const COLUMN_STT = '#';

    public const COLUMN_STUDENT_CODE = 'MSSV';

    public const COLUMN_STUDENT_NAME = 'Họ tên';

    public const COLUMN_EXAM = 'Đề thi';

    public const COLUMN_SCORE = 'Điểm';

    public const COLUMN_STATUS = 'Trạng thái';

    public const COLUMN_EMAIL_STATUS = 'Trạng thái Email';

    public const COLUMN_TIME = 'Thời gian';

    public const COLUMN_ACTIONS = 'Thao tác';

    public const COLUMN_STUDENT = 'Học viên';

    public const COLUMN_STUDENT_EMAIL = 'Email';

    public const COLUMN_COURSE = 'Khóa học';

    public const COLUMN_QUESTION_COUNT = 'Số câu';

    public const COLUMN_EXAM_TIME = 'Thời gian thi';

    public const COLUMN_ATTEMPT_COUNT = 'Số lần làm';

    public const COURSE_TABLE = 'table_center_khoa_hoc';

    public const PROGRAM_TABLE = 'table_center_program';

    public const LABEL_EMAIL_SENT_PREFIX = 'Đã gửi báo kết quả lúc ';

    public const LABEL_EMAIL_PENDING = 'Chưa gửi';

    public const LABEL_EXPORT_PDF = 'Xuất PDF';

    public const LABEL_SEND_EMAIL = 'Gửi mail';

    public const LABEL_SEND_EMAIL_DISABLED = 'Chưa đủ dữ liệu';

    public const CONFIRM_SEND_EMAIL = 'Gửi email kết quả cho học viên này?';

    public const ATTEMPT_LIST_COLUMNS = [
        'ea.id',
        'ea.exam_id',
        'ea.masv',
        'ea.score',
        'ea.answers',
        'ea.manual_grades',
        'ea.mc_score_earned',
        'ea.essay_score_earned',
        'ea.status',
        'ea.grading_status',
        'ea.participant_type',
        'ea.lead_id',
        'ea.submitted_at',
        'ea.started_at',
        'ea.created_at',
        'ea.result_email_sent',
        'ea.result_email_sent_at',
        'ea.correct_count',
        'ea.total_questions',
        'e.title',
        'e.total_score',
        'e.pass_points',
        'e.pass_score',
        'e.language_code',
        'e.config_json',
        'e.exam_kind',
        'e.framework_code',
        'e.level_code',
        'e.center_lhp_id',
        'class.ten_lop',
        'class.ma_lop',
        'course.ten AS course_name',
        'program.ten AS program_name',
        'sv.hodem',
        'sv.ten AS ten_sv',
        'sv.email AS student_email',
        'lead.ho_ten AS lead_ho_ten',
        'lead.email AS lead_email',
        'lead.phone AS lead_phone',
    ];

    public const CLASS_OPTION_COLUMNS = [
        'class.id',
        'class.ten_lop',
        'class.ma_lop',
    ];

    public const INDEX_PATH = CommonConstants::ADMIN_PATH . '/center/kq-thi';

    public const ROUTE_INDEX = 'ad.center.kqthi.index';

    public const ROUTE_SEND_EMAIL = 'ad.center.kqthi.send_email';

    public const ROUTE_EXPORT_PDF = 'ad.center.kqthi.export_pdf';

    public const ROUTE_DESTROY = 'ad.center.kqthi.destroy';

    public const ROUTE_PENDING_SUBMIT = 'ad.center.thithu.chua_submit.index';

    public const MOCK_INDEX_PATH = CommonConstants::ADMIN_PATH . '/center/kq-thi-thu';

    public const MOCK_ROUTE_INDEX = 'ad.center.kqthithu.index';

    public const MOCK_ROUTE_DETAIL = 'ad.center.kqthithu.detail';

    public const MOCK_ROUTE_SEND_EMAIL = 'ad.center.kqthithu.send_email';

    public const MOCK_ROUTE_EXPORT_PDF = 'ad.center.kqthithu.export_pdf';

    public const MOCK_ROUTE_DESTROY = 'ad.center.kqthithu.destroy';

    public const MOCK_PAGE_TITLE = 'Kết quả thi thử';

    public const MOCK_PAGE_SUBTITLE = 'Kết quả làm bài của khách vãng lai trên trang thi thử.';

    public const VIEW_INDEX = 'trungtam.kqthi.index';

    public const IMPORT_MAX_FILE_SIZE_KB = 5120;

    public const IMPORT_ALLOWED_MIMES = 'csv,txt';

    public const BATCH_SIZE = 100;

    public const ROUTE_DETAIL = 'ad.center.kqthi.detail';

    public const VIEW_DETAIL = 'trungtam.kqthi.show';

    public const DETAIL_PAGE_TITLE = 'Chi tiết kết quả bài thi';

    public const DETAIL_PAGE_SUBTITLE = 'Xem lượt làm bài và lời giải chi tiết từng câu hỏi';

    public const CARD_TITLE_TOTAL_SCORE = 'Tổng điểm';
    public const CARD_TITLE_TOTAL_TIME = 'Tổng thời gian';
    public const CARD_TITLE_ATTEMPT_DATE = 'Ngày tham gia';
    public const CARD_TITLE_ACCURACY_RATE = 'Tỷ lệ đúng';
    public const CARD_TITLE_TOTAL_QUESTIONS = 'Số câu hỏi';
    public const CARD_TITLE_STATUS = 'Trạng thái';

    public const ICON_TROPHY = 'fa-trophy';
    public const ICON_CLOCK = 'fa-clock-o';
    public const ICON_CALENDAR = 'fa-calendar';
    public const ICON_PIE_CHART = 'fa-pie-chart';
    public const ICON_LIST = 'fa-list-ol';
    public const ICON_CHECK_CIRCLE = 'fa-check-circle';
    public const ICON_TIMES_CIRCLE = 'fa-times-circle';
    public const ATTEMPT_STATUS_SUBMITTED = 'submitted';
}
