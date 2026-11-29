<?php

namespace App\Constants;

class BaoCaoConstants
{
    public const HOMEWORK_REPORT_PAGE_LENGTHS = [10, 20, 50];
    public const HOMEWORK_REPORT_SORT_LATEST = 'latest';
    public const HOMEWORK_REPORT_SORT_OLDEST = 'oldest';
    public const HOMEWORK_REPORT_SORT_OPTIONS = [self::HOMEWORK_REPORT_SORT_LATEST, self::HOMEWORK_REPORT_SORT_OLDEST];
    public const HOMEWORK_REPORT_DRAFT_STATUS = 'draft';
    public const HOMEWORK_REPORT_TITLE = 'Báo cáo kết quả bài tập về nhà Kaiwa';
    public const HOMEWORK_REPORT_SUBTITLE = 'Kết quả bài tập Kaiwa của từng học viên trong từng lớp';
    public const HOMEWORK_REPORT_EXPORT_TYPE = 'xlsx';
    public const HOMEWORK_REPORT_EXPORT_LABEL = 'Xuất Excel';
    public const HOMEWORK_REPORT_EXPORT_FILENAME_PREFIX = 'ket-qua-bai-tap-kaiwa-';
    public const HOMEWORK_REPORT_EXPORT_COLUMNS = [
        'Mã học viên',
        'Họ và tên',
        'Email',
        'Lớp Kaiwa',
        'Mã lớp',
        'Số bài phải làm',
        'Số bài đã nộp',
        'Số bài đã chấm',
        'Hoàn thành (%)',
        'Điểm trung bình (%)',
    ];

    public const FILTER_MODE_RANGE = 'range';
    public const FILTER_MODE_MONTH = 'month';
    public const FILTER_MODE_YEAR = 'year';

    public const FILTER_MODES = [
        self::FILTER_MODE_RANGE,
        self::FILTER_MODE_MONTH,
        self::FILTER_MODE_YEAR,
    ];

    public const PERIOD_DAY = 'day';
    public const PERIOD_WEEK = 'week';
    public const PERIOD_MONTH = 'month';
    public const PERIOD_YEAR = 'year';

    public const PERIODS = [
        self::PERIOD_DAY,
        self::PERIOD_WEEK,
        self::PERIOD_MONTH,
        self::PERIOD_YEAR,
    ];
    public const CLASS_HISTORY_PERIODS = [
        self::FILTER_MODE_RANGE,
        self::PERIOD_WEEK,
        self::PERIOD_MONTH,
        self::PERIOD_YEAR,
    ];
    public const CLASS_HISTORY_PERIOD_KEY_RANGE = 'range';
    public const CLASS_HISTORY_PERIOD_KEY_WEEK = 'week';
    public const CLASS_HISTORY_PERIOD_KEY_MONTH = 'month';
    public const CLASS_HISTORY_PERIOD_KEY_YEAR = 'year';

    public const DEFAULT_FILTER_MODE = self::FILTER_MODE_RANGE;
    public const DEFAULT_PERIOD = self::PERIOD_WEEK;
    public const DEFAULT_RANGE_WEEKS = 12;
    public const YEAR_OPTIONS_COUNT = 10;

    public const PERIOD_LABELS = [
        self::PERIOD_DAY => 'ngày',
        self::PERIOD_WEEK => 'tuần',
        self::PERIOD_MONTH => 'tháng',
        self::PERIOD_YEAR => 'năm',
    ];

    public const PERIOD_SQL_FORMATS = [
        self::PERIOD_DAY => '%Y-%m-%d',
        self::PERIOD_WEEK => '%x-W%v',
        self::PERIOD_MONTH => '%Y-%m',
        self::PERIOD_YEAR => '%Y',
    ];

    public const ERROR_INVALID_DATE_RANGE = 'Vui lòng chọn ngày bắt đầu không lớn hơn ngày kết thúc.';
    public const ERROR_FUTURE_DATE = 'Ngày tạo không được lớn hơn ngày hiện tại.';
    public const ERROR_INVALID_CLASS_HISTORY_PERIOD = 'Kỳ lọc không hợp lệ.';
    public const SURVEY_EMPTY_DISPLAY = '—';

    public const CLASS_HISTORY_ROLE_TEACHER = 'Giảng viên';
    public const CLASS_HISTORY_ROLE_STUDENT = 'Học viên';
    public const CLASS_HISTORY_ENTERED_LABEL = 'Vào';
    public const CLASS_HISTORY_NOT_ENTERED_LABEL = 'Chưa vào';
    public const CLASS_HISTORY_EMPTY_VALUE_LABEL = '-';
    public const CLASS_HISTORY_RESULT_CLASS_OPENED = 'Đã mở lớp';
    public const CLASS_HISTORY_RESULT_JOINED = 'Có tham gia';
    public const CLASS_HISTORY_RESULT_NOT_JOINED = 'Không tham gia';
    public const CLASS_HISTORY_RESULT_CLASS_NOT_STARTED = 'Lớp chưa mở';

    public const CLASS_HISTORY_RESULT_TEACHER_TAUGHT = 'Đã dạy';
    public const CLASS_HISTORY_RESULT_TEACHER_TEACHING = 'Đang dạy';
    public const CLASS_HISTORY_RESULT_TEACHER_NOT_TAUGHT = 'Không dạy';
    public const CLASS_HISTORY_RESULT_TEACHER_NOT_ENTERED = 'Chưa vào lớp';

    public const CLASS_HISTORY_RESULT_STUDENT_LEARNED = 'Đã học';
    public const CLASS_HISTORY_RESULT_STUDENT_LEARNING = 'Đang học';
    public const CLASS_HISTORY_RESULT_STUDENT_ABSENT = 'Vắng';
    public const CLASS_HISTORY_RESULT_STUDENT_NOT_ENTERED = 'Chưa vào lớp';

    public const CLASS_HISTORY_COLUMN_ID = 'ID';
    public const CLASS_HISTORY_COLUMN_CLASS_TIME = 'Thời gian lớp';
    public const CLASS_HISTORY_COLUMN_SESSION_SLOT = 'Ca học';
    public const CLASS_HISTORY_COLUMN_CLASS_NAME = 'Lớp học';
    public const CLASS_HISTORY_COLUMN_ROLE = 'Vai trò';
    public const CLASS_HISTORY_COLUMN_ACCOUNT = 'Tài khoản';
    public const CLASS_HISTORY_COLUMN_ATTENDANCE_STATUS = 'Trạng thái vào lớp';
    public const CLASS_HISTORY_COLUMN_JOINED_AT = 'Giờ vào';
    public const CLASS_HISTORY_COLUMN_LEFT_AT = 'Giờ ra';
    public const CLASS_HISTORY_COLUMN_PARTICIPATION_DURATION = 'Thời gian tham gia';
    public const CLASS_HISTORY_COLUMN_LEARNING_RESULT = 'Kết quả học';
    public const CLASS_HISTORY_COLUMN_SESSION_RESULT = 'Kết quả buổi học';

    public const CLASS_HISTORY_RETENTION_DAYS = 365;

    public const CLASS_HISTORY_STUDENT_DETAIL_PATH = '/admincp/center/bao-cao/ls-hoc-tap';
    public const CLASS_HISTORY_TEACHER_DETAIL_PATH = '/admincp/center/bao-cao/ls-day-gv';

    public const CLASS_HISTORY_PARTICIPANT_TYPE_STUDENT = 'student';
    public const CLASS_HISTORY_PARTICIPANT_TYPE_TEACHER = 'teacher';

    public const CLASS_HISTORY_PARTICIPANT_TYPES = [
        self::CLASS_HISTORY_PARTICIPANT_TYPE_STUDENT,
        self::CLASS_HISTORY_PARTICIPANT_TYPE_TEACHER,
    ];

    public const CLASS_HISTORY_DEFAULT_PARTICIPANT_TYPE = null;
    public const CLASS_HISTORY_PER_PAGE = 5;
    public const CLASS_HISTORY_EXPORT_BATCH_SIZE = 200;

    public const STUDENT_HISTORY_PER_PAGE = 20;
    public const STUDENT_HISTORY_CLASSES_PER_PAGE = 20;
    public const STUDENT_HISTORY_CHILD_ROWS_PER_PAGE = 20;
    public const STUDENT_HISTORY_DEFAULT_MONTHS = 2;
    public const STUDENT_HISTORY_SELECT_LIMIT = 20;
    public const STUDENT_HISTORY_EXPORT_TYPE = 'xlsx';
    public const STUDENT_HISTORY_LESSON_TYPE_ONLINE = 'Online';

    public const CLASS_HISTORY_FILTER_FROM = 'from';
    public const CLASS_HISTORY_FILTER_TO = 'to';
    public const CLASS_HISTORY_FILTER_CLASS_ID = 'lhp_id';
    public const CLASS_HISTORY_FILTER_STUDENT_ID = 'masv';
    public const CLASS_HISTORY_FILTER_TEACHER_ID = 'gv_id';

    public const CLASS_HISTORY_STATUS_LABELS = [
        CenterClassSessionConstants::SESSION_STATUS_LIVE => 'Đang diễn ra',
        CenterClassSessionConstants::SESSION_STATUS_COMPLETED => 'Đã hoàn thành',
        CenterClassSessionConstants::SESSION_STATUS_PENDING => 'Chưa học',
    ];

    public const CLASS_HISTORY_PERIOD_OPTIONS = [
        ['value' => self::FILTER_MODE_RANGE, 'label' => 'Khoảng ngày'],
        ['value' => self::PERIOD_WEEK, 'label' => 'Tuần'],
        ['value' => self::PERIOD_MONTH, 'label' => 'Tháng'],
        ['value' => self::PERIOD_YEAR, 'label' => 'Năm'],
    ];

    public const CLASS_HISTORY_STATUS_OPTIONS = [
        ['value' => CenterClassSessionConstants::SESSION_STATUS_LIVE, 'label' => 'Đang diễn ra'],
        ['value' => CenterClassSessionConstants::SESSION_STATUS_COMPLETED, 'label' => 'Đã hoàn thành'],
        ['value' => CenterClassSessionConstants::SESSION_STATUS_PENDING, 'label' => 'Chưa học'],
    ];

    public const CLASS_ASSIGNMENT_FILTER_MODES = [
        self::FILTER_MODE_RANGE,
        self::FILTER_MODE_MONTH,
    ];

    public const CLASS_ASSIGNMENT_FILTER_MODE_LABELS = [
        self::FILTER_MODE_RANGE => 'Khoảng ngày',
        self::FILTER_MODE_MONTH => 'Tháng',
    ];

    public const CLASS_ASSIGNMENT_DEFAULT_FILTER_MODE = self::FILTER_MODE_RANGE;

    public const CLASS_ASSIGNMENT_SUBJECT_ALL = 'all';
    public const CLASS_ASSIGNMENT_SUBJECT_TEACHER = 'teacher';
    public const CLASS_ASSIGNMENT_SUBJECT_STUDENT = 'student';

    public const CLASS_ASSIGNMENT_SUBJECTS = [
        self::CLASS_ASSIGNMENT_SUBJECT_ALL,
        self::CLASS_ASSIGNMENT_SUBJECT_TEACHER,
        self::CLASS_ASSIGNMENT_SUBJECT_STUDENT,
    ];

    public const CLASS_ASSIGNMENT_SUBJECT_LABELS = [
        self::CLASS_ASSIGNMENT_SUBJECT_ALL => 'Tất cả',
        self::CLASS_ASSIGNMENT_SUBJECT_TEACHER => 'Giảng viên',
        self::CLASS_ASSIGNMENT_SUBJECT_STUDENT => 'Học viên',
    ];

    public const CLASS_ASSIGNMENT_DEFAULT_SUBJECT = self::CLASS_ASSIGNMENT_SUBJECT_ALL;
    public const CLASS_ASSIGNMENT_SUBJECT_FILTER_LABEL = 'Đối tượng';
    public const CLASS_ASSIGNMENT_SUBMIT_LABEL = 'Lọc dữ liệu';
    public const CLASS_ASSIGNMENT_RESET_LABEL = 'Đặt lại';
    public const CLASS_ASSIGNMENT_STAT_TEACHER_LABEL = 'GV active chưa có lớp';
    public const CLASS_ASSIGNMENT_STAT_STUDENT_LABEL = 'HV chưa được xếp giáo viên';

    public const CLASS_ASSIGNMENT_TEACHER_WITHOUT_CLASS_KEY = 'active_teacher_without_class_count';
    public const CLASS_ASSIGNMENT_STUDENT_WITHOUT_TEACHER_KEY = 'student_without_teacher_count';
    public const CLASS_ASSIGNMENT_EMPTY_VALUE = '—';

    public const CLASS_ASSIGNMENT_STUDENT_REASON_WAITING = 'waiting_assignment';
    public const CLASS_ASSIGNMENT_STUDENT_REASON_NO_TEACHER = 'class_without_teacher';

    public const CLASS_ASSIGNMENT_STUDENT_REASON_LABELS = [
        self::CLASS_ASSIGNMENT_STUDENT_REASON_WAITING => 'Chưa được xếp lớp',
        self::CLASS_ASSIGNMENT_STUDENT_REASON_NO_TEACHER => 'Lớp chưa có giáo viên',
    ];

    public const CLASS_ASSIGNMENT_TEACHER_TABLE_TITLE = 'Giảng viên active chưa có lớp';
    public const CLASS_ASSIGNMENT_STUDENT_TABLE_TITLE = 'Học viên chưa được xếp giáo viên';
    public const CLASS_ASSIGNMENT_TEACHER_EMPTY_MESSAGE = 'Không có giảng viên active chưa có lớp.';
    public const CLASS_ASSIGNMENT_STUDENT_EMPTY_MESSAGE = 'Không có học viên chưa được xếp giáo viên.';

    public const CLASS_ASSIGNMENT_COLUMN_INDEX = 'STT';
    public const CLASS_ASSIGNMENT_COLUMN_TEACHER = 'Giảng viên';
    public const CLASS_ASSIGNMENT_COLUMN_TEACHER_CODE = 'Mã GV';
    public const CLASS_ASSIGNMENT_COLUMN_EMAIL = 'Email';
    public const CLASS_ASSIGNMENT_COLUMN_STUDENT = 'Học viên';
    public const CLASS_ASSIGNMENT_COLUMN_STUDENT_CODE = 'Mã HV';
    public const CLASS_ASSIGNMENT_COLUMN_COURSE = 'Khóa học';
    public const CLASS_ASSIGNMENT_COLUMN_CLASS = 'Lớp';
    public const CLASS_ASSIGNMENT_COLUMN_REASON = 'Tình trạng';
    public const CLASS_ASSIGNMENT_COLUMN_SINCE = 'Từ ngày';
    public const CLASS_ASSIGNMENT_COLUMN_ACTION = 'Thao tác';

    public const CLASS_ASSIGNMENT_TEACHER_TABLE_COLUMNS = [
        self::CLASS_ASSIGNMENT_COLUMN_INDEX,
        self::CLASS_ASSIGNMENT_COLUMN_TEACHER,
        self::CLASS_ASSIGNMENT_COLUMN_TEACHER_CODE,
        self::CLASS_ASSIGNMENT_COLUMN_EMAIL,
        self::CLASS_ASSIGNMENT_COLUMN_ACTION,
    ];

    public const CLASS_ASSIGNMENT_STUDENT_TABLE_COLUMNS = [
        self::CLASS_ASSIGNMENT_COLUMN_INDEX,
        self::CLASS_ASSIGNMENT_COLUMN_STUDENT,
        self::CLASS_ASSIGNMENT_COLUMN_STUDENT_CODE,
        self::CLASS_ASSIGNMENT_COLUMN_COURSE,
        self::CLASS_ASSIGNMENT_COLUMN_CLASS,
        self::CLASS_ASSIGNMENT_COLUMN_REASON,
        self::CLASS_ASSIGNMENT_COLUMN_SINCE,
        self::CLASS_ASSIGNMENT_COLUMN_ACTION,
    ];

    public const TEACHER_HISTORY_RESULT_SUCCESS = 'Đã dạy';
    public const TEACHER_HISTORY_RESULT_FAILED = 'Không dạy';
    public const TEACHER_HISTORY_RESULT_NOT_STARTED = 'Chưa dạy';
    public const TEACHER_HISTORY_RESULT_LIVE = 'Đang dạy';

    public const TEACHER_HISTORY_STATUS_RESULTS = [
        CenterClassSessionConstants::SESSION_STATUS_COMPLETED => self::TEACHER_HISTORY_RESULT_SUCCESS,
        CenterClassSessionConstants::SESSION_STATUS_LIVE => self::TEACHER_HISTORY_RESULT_LIVE,
        CenterClassSessionConstants::SESSION_STATUS_PENDING => self::TEACHER_HISTORY_RESULT_NOT_STARTED,
    ];

    public const TEACHER_HISTORY_STATUS_OPTIONS = [
        ['value' => 'da_hoan_thanh_thuc_te', 'label' => 'Đã dạy'],
        ['value' => CenterClassSessionConstants::SESSION_STATUS_LIVE, 'label' => 'Đang dạy'],
        ['value' => CenterClassSessionConstants::SESSION_STATUS_PENDING, 'label' => 'Chưa dạy'],
        ['value' => 'khong_dien_ra', 'label' => 'Không dạy'],
    ];

    public const TEACHER_HISTORY_PLATFORM_OPTIONS = [
        ['value' => MeetingPlatformConstants::WEBRTC, 'label' => 'WebRTC'],
        ['value' => MeetingPlatformConstants::JITSI, 'label' => 'Jitsi'],
        ['value' => MeetingPlatformConstants::ZOOM, 'label' => 'Zoom'],
        ['value' => MeetingPlatformConstants::BBB, 'label' => 'BigBlueButton'],
        ['value' => MeetingPlatformConstants::GOOGLE_MEET, 'label' => 'Google Meet'],
        ['value' => MeetingPlatformConstants::EXTERNAL, 'label' => 'Link ngoài'],
    ];

    public const TEACHER_HISTORY_PER_PAGE = 20;
    public const TEACHER_HISTORY_EXPORT_TYPE = 'xlsx';

    public const TEACHER_HISTORY_PLATFORM_VALUES = [
        MeetingPlatformConstants::WEBRTC,
        MeetingPlatformConstants::JITSI,
        MeetingPlatformConstants::ZOOM,
        MeetingPlatformConstants::BBB,
        MeetingPlatformConstants::GOOGLE_MEET,
        MeetingPlatformConstants::EXTERNAL,
    ];

    public const TEACHER_HISTORY_EMPTY_VALUE = '—';

    public const HOMEWORK_STATUS_DRAFT = 'draft';

    public const DASHBOARD_HOMEWORK_ASSIGNED_COUNT = 'assigned_count';
    public const DASHBOARD_HOMEWORK_DONE_STUDENTS_COUNT = 'done_students_count';
    public const DASHBOARD_HOMEWORK_ASSIGNED_STUDENTS_COUNT = 'assigned_students_count';
    public const DASHBOARD_HOMEWORK_SUBMISSIONS_COUNT = 'submissions_count';

    public const EXAM_KIND_MOCK_TEST = 'mock_test';
    public const EXAM_ATTEMPT_STATUS_SUBMITTED = 'submitted';
    public const EXAM_ATTEMPT_STATUS_GRADED = 'graded';
    public const EXAM_ATTEMPT_SUBMITTED_STATUSES = [
        self::EXAM_ATTEMPT_STATUS_SUBMITTED,
        self::EXAM_ATTEMPT_STATUS_GRADED,
    ];

    public const DASHBOARD_MOCK_EXAM_PARTICIPANTS_COUNT = 'participants_count';
    public const DASHBOARD_MOCK_EXAM_SUBMISSIONS_COUNT = 'submissions_count';
    public const DASHBOARD_MOCK_EXAM_LEVEL_COUNTS = 'level_counts';

    public const JLPT_LEVEL_N5 = 'N5';
    public const JLPT_LEVEL_N4 = 'N4';
    public const JLPT_LEVEL_N3 = 'N3';
    public const JLPT_LEVEL_N2 = 'N2';
    public const JLPT_LEVEL_N1 = 'N1';

    public const JLPT_LEVEL_CODES = [
        self::JLPT_LEVEL_N5,
        self::JLPT_LEVEL_N4,
        self::JLPT_LEVEL_N3,
        self::JLPT_LEVEL_N2,
        self::JLPT_LEVEL_N1,
    ];

    public const JFT_LEVEL_CODE = 'JFT';

    public const MOCK_EXAM_LEVEL_CODES = [
        ...self::JLPT_LEVEL_CODES,
        self::JFT_LEVEL_CODE,
    ];

    public const TEACHER_CLASS_HOURS_SORT_ASC = 'asc';
    public const TEACHER_CLASS_HOURS_SORT_DESC = 'desc';
    public const TEACHER_CLASS_HOURS_DEFAULT_SORT = self::TEACHER_CLASS_HOURS_SORT_DESC;
    public const TEACHER_CLASS_HOURS_PER_PAGE = 20;
    public const TEACHER_CLASS_HOURS_EMPTY_VALUE = '—';
    public const TEACHER_CLASS_HOURS_EXPORT_TYPE = 'xlsx';
    public const TEACHER_CLASS_HOURS_DATETIME_FORMAT = 'H:i d/m/Y';

    public const TEACHER_CLASS_HOURS_STATUS_LABELS = [
        CenterClassSessionConstants::SESSION_STATUS_COMPLETED => 'Đã hoàn thành',
        CenterClassSessionConstants::SESSION_STATUS_LIVE => 'Đang diễn ra',
        CenterClassSessionConstants::SESSION_STATUS_PENDING => 'Chưa học',
    ];

    public const TEACHER_CLASS_HOURS_STATUS_BADGE_CLASSES = [
        CenterClassSessionConstants::SESSION_STATUS_COMPLETED => 'rpt-badge-green',
        CenterClassSessionConstants::SESSION_STATUS_LIVE => 'rpt-badge-blue',
        CenterClassSessionConstants::SESSION_STATUS_PENDING => 'rpt-badge-yellow',
    ];

    public const TEACHER_CLASS_HOURS_COLUMN_STT = 'STT';
    public const TEACHER_CLASS_HOURS_COLUMN_TEACHER = 'Giảng viên';
    public const TEACHER_CLASS_HOURS_COLUMN_COURSE = 'Khóa học';
    public const TEACHER_CLASS_HOURS_COLUMN_CLASS = 'Lớp học';
    public const TEACHER_CLASS_HOURS_COLUMN_START = 'Thời gian bắt đầu';
    public const TEACHER_CLASS_HOURS_COLUMN_FINISH = 'Thời gian hoàn thành';
    public const TEACHER_CLASS_HOURS_COLUMN_TEACHING = 'Thời gian giảng dạy';
    public const TEACHER_CLASS_HOURS_COLUMN_ACTUAL_ACCESS = 'Thời lượng truy cập thực tế';

    public const TEACHER_CLASS_HOURS_TABLE_COLUMNS = [
        self::TEACHER_CLASS_HOURS_COLUMN_STT,
        self::TEACHER_CLASS_HOURS_COLUMN_TEACHER,
        self::TEACHER_CLASS_HOURS_COLUMN_COURSE,
        self::TEACHER_CLASS_HOURS_COLUMN_CLASS,
        self::TEACHER_CLASS_HOURS_COLUMN_START,
        self::TEACHER_CLASS_HOURS_COLUMN_FINISH,
        self::TEACHER_CLASS_HOURS_COLUMN_TEACHING,
        self::TEACHER_CLASS_HOURS_COLUMN_ACTUAL_ACCESS,
    ];

    public const TEACHER_CLASS_HOURS_SORT_OPTIONS = [
        ['value' => self::TEACHER_CLASS_HOURS_SORT_DESC, 'label' => 'Mới nhất → Cũ nhất'],
        ['value' => self::TEACHER_CLASS_HOURS_SORT_ASC, 'label' => 'Cũ nhất → Mới nhất'],
    ];

    public const TEACHER_CLASS_HOURS_SELECT_PLACEHOLDER = '-- Chọn giảng viên --';
    public const TEACHER_CLASS_HOURS_SELECT_PROMPT = 'Vui lòng chọn một giảng viên để xem báo cáo';
    public const TEACHER_CLASS_HOURS_SELECT_HINT = 'Báo cáo chỉ hiển thị thông tin của 1 giảng viên tại một thời điểm';
    public const TEACHER_CLASS_HOURS_EMPTY_DATA = 'Chưa có dữ liệu trong khoảng thời gian này';
    public const TEACHER_CLASS_HOURS_STAT_TOTAL_RECORDS = 'Tổng bản ghi';
    public const TEACHER_CLASS_HOURS_STAT_TOTAL = 'Tổng';
    public const TEACHER_CLASS_HOURS_STAT_COMPLETED = 'Hoàn thành';
    public const TEACHER_CLASS_HOURS_STAT_PENDING = 'Chưa học';
    public const TEACHER_CLASS_HOURS_STAT_SESSION_UNIT = 'buổi';
    public const TEACHER_CLASS_HOURS_EXPORT_LABEL = 'Xuất Excel';
    public const TEACHER_CLASS_HOURS_VIEW = 'trungtam.reports.teacher_class_hours';

    public const STUDENT_RESULTS_PAGE_SIZE = 10;
    public const STUDENT_RESULTS_DETAIL_PAGE_SIZE = 10;
    public const STUDENT_RESULTS_EMPTY_VALUE = '-';
    public const STUDENT_RESULTS_VIEW = 'trungtam.reports.student_results';
    public const STUDENT_RESULTS_EXPORT_FILENAME = 'ket_qua_hoc_tap.xls';

    public const STUDENT_RESULTS_LABEL_PASS = 'Đạt';
    public const STUDENT_RESULTS_LABEL_FAIL = 'Không đạt';

    public const STUDENT_RESULTS_SCORE_PASS_COLOR = '#059669';
    public const STUDENT_RESULTS_SCORE_FAIL_COLOR = '#dc2626';
    public const STUDENT_RESULTS_BADGE_PASS = 'rpt-badge-green';
    public const STUDENT_RESULTS_BADGE_FAIL = 'rpt-badge-red';

    public const STUDENT_RESULTS_TITLE = 'Kết quả học tập của học viên';
    public const STUDENT_RESULTS_SUBTITLE = 'Điểm cuối kỳ, trạng thái đạt/không đạt theo lớp';
    public const STUDENT_RESULTS_SEARCH_PLACEHOLDER = 'Tìm MSSV, tên...';
    public const STUDENT_RESULTS_SORT_PLACEHOLDER = '-- Sắp xếp --';
    public const STUDENT_RESULTS_SORT_PROGRAM_DESC_LABEL = 'Số CT: Nhiều → Ít';
    public const STUDENT_RESULTS_SORT_PROGRAM_ASC_LABEL = 'Số CT: Ít → Nhiều';
    public const STUDENT_RESULTS_SORT_SCORE_DESC_LABEL = 'Điểm cao nhất: Cao → Thấp';
    public const STUDENT_RESULTS_SORT_SCORE_ASC_LABEL = 'Điểm cao nhất: Thấp → Cao';
    public const STUDENT_RESULTS_EXPORT_LABEL = 'Xuất Excel';
    public const STUDENT_RESULTS_EMPTY_MESSAGE = 'Chưa có dữ liệu';
    public const STUDENT_RESULTS_STAT_TOTAL = 'Tổng HV';
    public const STUDENT_RESULTS_STAT_AVG_SCORE = 'Điểm TB';
    public const STUDENT_RESULTS_STAT_PASSED = 'Đạt';
    public const STUDENT_RESULTS_STAT_FAILED = 'Chưa đạt';
    public const STUDENT_RESULTS_STAT_PASS_RATE = 'Tỷ lệ Đạt';
    public const STUDENT_RESULTS_DETAIL_BUTTON = 'Xem chi tiết';
    public const STUDENT_RESULTS_DETAIL_TITLE_PREFIX = 'Chi tiết chương trình học';
    public const STUDENT_RESULTS_CLOSE_LABEL = 'Đóng';

    public const STUDENT_RESULTS_SORT_PROGRAM_DESC = 'program_desc';
    public const STUDENT_RESULTS_SORT_PROGRAM_ASC = 'program_asc';
    public const STUDENT_RESULTS_SORT_SCORE_DESC = 'score_desc';
    public const STUDENT_RESULTS_SORT_SCORE_ASC = 'score_asc';

    public const STUDENT_RESULTS_COLUMN_INDEX = '#';
    public const STUDENT_RESULTS_COLUMN_STUDENT_CODE = 'MSSV';
    public const STUDENT_RESULTS_COLUMN_FULL_NAME = 'Họ tên';
    public const STUDENT_RESULTS_COLUMN_PROGRAM_COUNT = 'Số chương trình tham gia';
    public const STUDENT_RESULTS_COLUMN_HIGHEST_SCORE = 'Điểm cao nhất';
    public const STUDENT_RESULTS_COLUMN_INFO = 'Thông tin';
    public const STUDENT_RESULTS_COLUMN_COURSE_NAME = 'Tên khóa học';
    public const STUDENT_RESULTS_COLUMN_PROGRAM_NAME = 'Tên chương trình học';
    public const STUDENT_RESULTS_COLUMN_SCORE = 'Điểm đạt được';
    public const STUDENT_RESULTS_COLUMN_RESULT = 'Kết quả';

    public const STUDENT_RESULTS_TABLE_COLUMNS = [
        self::STUDENT_RESULTS_COLUMN_INDEX,
        self::STUDENT_RESULTS_COLUMN_STUDENT_CODE,
        self::STUDENT_RESULTS_COLUMN_FULL_NAME,
        self::STUDENT_RESULTS_COLUMN_PROGRAM_COUNT,
        self::STUDENT_RESULTS_COLUMN_HIGHEST_SCORE,
        self::STUDENT_RESULTS_COLUMN_INFO,
    ];

    public const STUDENT_RESULTS_DETAIL_COLUMNS = [
        self::STUDENT_RESULTS_COLUMN_COURSE_NAME,
        self::STUDENT_RESULTS_COLUMN_PROGRAM_NAME,
        self::STUDENT_RESULTS_COLUMN_SCORE,
        self::STUDENT_RESULTS_COLUMN_RESULT,
    ];

    public const STUDENT_RESULTS_SORT_OPTIONS = [
        ['value' => self::STUDENT_RESULTS_SORT_PROGRAM_DESC, 'label' => self::STUDENT_RESULTS_SORT_PROGRAM_DESC_LABEL],
        ['value' => self::STUDENT_RESULTS_SORT_PROGRAM_ASC, 'label' => self::STUDENT_RESULTS_SORT_PROGRAM_ASC_LABEL],
        ['value' => self::STUDENT_RESULTS_SORT_SCORE_DESC, 'label' => self::STUDENT_RESULTS_SORT_SCORE_DESC_LABEL],
        ['value' => self::STUDENT_RESULTS_SORT_SCORE_ASC, 'label' => self::STUDENT_RESULTS_SORT_SCORE_ASC_LABEL],
    ];

    public const STUDENT_STATUS_VIEW = 'trungtam.reports.student_status';
    public const STUDENT_STATUS_TITLE = 'Tình trạng học của học viên';
    public const STUDENT_STATUS_SUBTITLE = 'Báo cáo tình trạng các khóa học hiện tại của các học viên';
    public const STUDENT_STATUS_ADVANCED_FILTER_LABEL = 'Lọc nâng cao';
    public const STUDENT_STATUS_EXPORT_TYPE = 'xlsx';
    public const STUDENT_STATUS_EXPORT_LABEL = 'Xuất Excel';
    public const STUDENT_STATUS_EXPORT_FILENAME_PREFIX = 'tinh-trang-hoc-vien-';

    public const STUDENT_STATUS_COLUMN_STT = 'STT';
    public const STUDENT_STATUS_COLUMN_STUDENT = 'Học viên';
    public const STUDENT_STATUS_COLUMN_COURSE = 'Khóa học';
    public const STUDENT_STATUS_COLUMN_CLASS = 'Lớp học';
    public const STUDENT_STATUS_COLUMN_START = 'Thời gian bắt đầu';
    public const STUDENT_STATUS_COLUMN_END = 'Thời gian kết thúc';
    public const STUDENT_STATUS_COLUMN_ACCESS = 'Tình trạng truy cập';
    public const STUDENT_STATUS_COLUMN_AVG_SCORE = 'Điểm bình quân';
    public const STUDENT_STATUS_COLUMN_RESULT = 'Kết quả học tập';
    public const STUDENT_STATUS_COLUMN_LATE = 'Số buổi vào muộn';
    public const STUDENT_STATUS_COLUMN_LEAVE_OVER = 'Số buổi nghỉ quá quy định';

    public const STUDENT_STATUS_TABLE_COLUMNS = [
        self::STUDENT_STATUS_COLUMN_STT,
        self::STUDENT_STATUS_COLUMN_STUDENT,
        self::STUDENT_STATUS_COLUMN_COURSE,
        self::STUDENT_STATUS_COLUMN_CLASS,
        self::STUDENT_STATUS_COLUMN_START,
        self::STUDENT_STATUS_COLUMN_END,
        self::STUDENT_STATUS_COLUMN_ACCESS,
        self::STUDENT_STATUS_COLUMN_AVG_SCORE,
        self::STUDENT_STATUS_COLUMN_RESULT,
        self::STUDENT_STATUS_COLUMN_LATE,
        self::STUDENT_STATUS_COLUMN_LEAVE_OVER,
    ];

    public const TEACHER_WORKLOAD_SORT_HOURS_DESC = 'tong_gio_desc';
    public const TEACHER_WORKLOAD_SORT_HOURS_ASC = 'tong_gio_asc';
    public const TEACHER_WORKLOAD_SORT_CLASSES_DESC = 'tong_lop_desc';
    public const TEACHER_WORKLOAD_SORT_CLASSES_ASC = 'tong_lop_asc';

    public const TEACHER_WORKLOAD_SORT_VALUES = [
        self::TEACHER_WORKLOAD_SORT_HOURS_DESC,
        self::TEACHER_WORKLOAD_SORT_HOURS_ASC,
        self::TEACHER_WORKLOAD_SORT_CLASSES_DESC,
        self::TEACHER_WORKLOAD_SORT_CLASSES_ASC,
    ];

    public const TEACHER_WORKLOAD_DEFAULT_SORT = self::TEACHER_WORKLOAD_SORT_HOURS_DESC;
    public const TEACHER_WORKLOAD_PER_PAGE = 20;
    public const TEACHER_WORKLOAD_EXPORT_TYPE = 'xlsx';
    public const TEACHER_WORKLOAD_EMPTY_VALUE = '—';
    public const TEACHER_WORKLOAD_TITLE = 'Tổng thời gian giảng dạy của giảng viên';
    public const TEACHER_WORKLOAD_SUBTITLE = 'Thống kê tổng số giờ dạy theo lịch của mỗi giảng viên';
    public const TEACHER_WORKLOAD_EXPORT_LABEL = 'Xuất Excel';
    public const TEACHER_WORKLOAD_TOTAL_LABEL = 'Tổng';
    public const TEACHER_WORKLOAD_TOTAL_TEACHERS_LABEL = 'giảng viên';
    public const TEACHER_WORKLOAD_DURATION_LABEL = 'Tổng thời gian theo lịch';
    public const TEACHER_WORKLOAD_EMPTY_MESSAGE = 'Chưa có dữ liệu';
    public const TEACHER_WORKLOAD_ERROR_MESSAGE = 'Không thể tải dữ liệu. Vui lòng thử lại.';
    public const TEACHER_WORKLOAD_EXPORT_FILENAME_PREFIX = 'thoi_luong_gv_toan_truong_';
    public const TEACHER_WORKLOAD_FILTER_PLACEHOLDER = 'Tên, mã GV, username, email...';

    public const TEACHER_WORKLOAD_COLUMN_TEACHER = 'Tên giảng viên';
    public const TEACHER_WORKLOAD_COLUMN_USERNAME = 'Mã giáo viên';
    public const TEACHER_WORKLOAD_COLUMN_EMAIL = 'Email';
    public const TEACHER_WORKLOAD_COLUMN_TOTAL_CLASSES = 'Tổng số lớp giảng dạy của GV';
    public const TEACHER_WORKLOAD_COLUMN_COMPLETED_SESSIONS = 'Số buổi hoàn thành';
    public const TEACHER_WORKLOAD_COLUMN_TOTAL_DURATION = 'Tổng thời gian theo lịch (giờ)';

    public const TEACHER_WORKLOAD_TABLE_COLUMNS = [
        self::TEACHER_WORKLOAD_COLUMN_TEACHER,
        self::TEACHER_WORKLOAD_COLUMN_USERNAME,
        self::TEACHER_WORKLOAD_COLUMN_EMAIL,
        self::TEACHER_WORKLOAD_COLUMN_TOTAL_CLASSES,
        self::TEACHER_WORKLOAD_COLUMN_COMPLETED_SESSIONS,
        self::TEACHER_WORKLOAD_COLUMN_TOTAL_DURATION,
    ];

    public const TEACHER_WORKLOAD_SORT_OPTIONS = [
        ['value' => self::TEACHER_WORKLOAD_SORT_HOURS_DESC, 'label' => 'Tổng Giờ (Nhiều -> Ít)'],
        ['value' => self::TEACHER_WORKLOAD_SORT_HOURS_ASC, 'label' => 'Tổng Giờ (Ít -> Nhiều)'],
        ['value' => self::TEACHER_WORKLOAD_SORT_CLASSES_DESC, 'label' => 'Tổng Lớp (Nhiều -> Ít)'],
        ['value' => self::TEACHER_WORKLOAD_SORT_CLASSES_ASC, 'label' => 'Tổng Lớp (Ít -> Nhiều)'],
    ];

    public const TEACHER_ATTENDANCE_PER_PAGE = 20;
    public const TEACHER_ATTENDANCE_EXPORT_BATCH_SIZE = 200;
    public const TEACHER_ATTENDANCE_EXPORT_TYPE = 'csv';
    public const TEACHER_ATTENDANCE_EXPORT_FILENAME_PREFIX = 'cham_cong_giang_vien_';
    public const TEACHER_ATTENDANCE_TITLE = 'Chấm công giảng viên';
    public const TEACHER_ATTENDANCE_SUBTITLE = 'Tổng hợp thời lượng và trạng thái tham gia lớp trực tuyến theo phân công giảng viên';
    public const TEACHER_ATTENDANCE_EXPORT_LABEL = 'Xuất CSV';
    public const TEACHER_ATTENDANCE_SEARCH_PLACEHOLDER = 'Tên, mã GV, email hoặc lớp...';
    public const TEACHER_ATTENDANCE_EMPTY_MESSAGE = 'Không có dữ liệu chấm công phù hợp';
    public const TEACHER_ATTENDANCE_ERROR_MESSAGE = 'Không thể tải báo cáo chấm công. Vui lòng thử lại.';
    public const TEACHER_ATTENDANCE_PAGINATION_LABEL = 'phân công';
    public const TEACHER_ATTENDANCE_EMPTY_VALUE = '—';
    public const TEACHER_ATTENDANCE_DURATION_LOG_SOURCE = 'Nhật ký tham gia';
    public const TEACHER_ATTENDANCE_DURATION_LEGACY_SOURCE = 'Dữ liệu buổi học cũ';
    public const TEACHER_ATTENDANCE_DURATION_MIXED_SOURCE = 'Nhật ký + dữ liệu buổi học cũ';
    public const TEACHER_ATTENDANCE_DURATION_UNAVAILABLE_SOURCE = 'Chưa có dữ liệu thực tế';

    public const TEACHER_ATTENDANCE_COLUMN_INDEX = 'STT';
    public const TEACHER_ATTENDANCE_COLUMN_TEACHER = 'Giảng viên';
    public const TEACHER_ATTENDANCE_COLUMN_CLASS = 'Lớp học';
    public const TEACHER_ATTENDANCE_COLUMN_SCHEDULED_DURATION = 'Thời lượng lịch';
    public const TEACHER_ATTENDANCE_COLUMN_ACTUAL_DURATION = 'Thời lượng thực tế';
    public const TEACHER_ATTENDANCE_COLUMN_COMPLETED = 'Buổi hoàn thành';
    public const TEACHER_ATTENDANCE_COLUMN_FAILED = 'Buổi thất bại';
    public const TEACHER_ATTENDANCE_COLUMN_TEACHER_ONLY = 'GV vào, HV không vào';
    public const TEACHER_ATTENDANCE_COLUMN_TEACHER_ABSENT = 'GV không vào';
    public const TEACHER_ATTENDANCE_COLUMN_STUDENT_VALID_LEAVE = 'HV nghỉ đúng quy định';
    public const TEACHER_ATTENDANCE_COLUMN_STUDENT_INVALID_LEAVE = 'HV nghỉ sai quy định';
    public const TEACHER_ATTENDANCE_COLUMN_TEACHER_VALID_LEAVE = 'GV nghỉ đúng quy định';
    public const TEACHER_ATTENDANCE_COLUMN_TEACHER_INVALID_LEAVE = 'GV nghỉ sai quy định';
    public const TEACHER_ATTENDANCE_COLUMN_ACTION = 'Thao tác';

    public const TEACHER_ATTENDANCE_TABLE_COLUMNS = [
        self::TEACHER_ATTENDANCE_COLUMN_INDEX,
        self::TEACHER_ATTENDANCE_COLUMN_TEACHER,
        self::TEACHER_ATTENDANCE_COLUMN_CLASS,
        self::TEACHER_ATTENDANCE_COLUMN_SCHEDULED_DURATION,
        self::TEACHER_ATTENDANCE_COLUMN_ACTUAL_DURATION,
        self::TEACHER_ATTENDANCE_COLUMN_COMPLETED,
        self::TEACHER_ATTENDANCE_COLUMN_FAILED,
        self::TEACHER_ATTENDANCE_COLUMN_TEACHER_ONLY,
        self::TEACHER_ATTENDANCE_COLUMN_TEACHER_ABSENT,
        self::TEACHER_ATTENDANCE_COLUMN_STUDENT_VALID_LEAVE,
        self::TEACHER_ATTENDANCE_COLUMN_STUDENT_INVALID_LEAVE,
        self::TEACHER_ATTENDANCE_COLUMN_TEACHER_VALID_LEAVE,
        self::TEACHER_ATTENDANCE_COLUMN_TEACHER_INVALID_LEAVE,
        self::TEACHER_ATTENDANCE_COLUMN_ACTION,
    ];

    public const SESSION_STATUS_PER_PAGE = 20;

    public const SESSION_STATUS_ALLOWED_STATUSES = [
        CenterClassSessionConstants::SESSION_STATUS_PENDING,
        CenterClassSessionConstants::SESSION_STATUS_LIVE,
        CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
        CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
    ];

    public const SESSION_STATUS_COMPLETED_ALIASES = [
        CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
        CenterClassSessionConstants::SESSION_STATUS_COMPLETED_LEGACY,
        CenterClassSessionConstants::SESSION_STATUS_ENDED_LEGACY,
    ];

    public const SESSION_STATUS_CANCELLED_ALIASES = [
        CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
        CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
        CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
    ];

    public const SESSION_STATUS_LABELS = [
        CenterClassSessionConstants::SESSION_STATUS_PENDING => 'Chưa học',
        CenterClassSessionConstants::SESSION_STATUS_LIVE => 'Đang diễn ra',
        CenterClassSessionConstants::SESSION_STATUS_COMPLETED => 'Đã hoàn thành',
        CenterClassSessionConstants::SESSION_STATUS_CANCELLED => 'Đã hủy',
    ];

    public const SESSION_STATUS_LEGACY_TO_CANONICAL = [
        CenterClassSessionConstants::SESSION_STATUS_COMPLETED_LEGACY => CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
        CenterClassSessionConstants::SESSION_STATUS_ENDED_LEGACY => CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
        CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY => CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
        CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED => CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
    ];

    public const SESSION_STATUS_BADGE_CLASSES = [
        CenterClassSessionConstants::SESSION_STATUS_PENDING => 'rpt-badge-blue',
        CenterClassSessionConstants::SESSION_STATUS_LIVE => 'rpt-badge-yellow',
        CenterClassSessionConstants::SESSION_STATUS_COMPLETED => 'rpt-badge-green',
        CenterClassSessionConstants::SESSION_STATUS_CANCELLED => 'rpt-badge-red',
    ];

    public const STUDENT_PROGRESS_PER_PAGE = 20;
    public const STUDENT_PROGRESS_VIEW = 'trungtam.reports.student_progress';
    public const STUDENT_PROGRESS_TITLE = 'Tiến độ học tập của học viên';
    public const STUDENT_PROGRESS_SUBTITLE = 'Tỷ lệ hoàn thành bài giảng theo từng học viên';
    public const STUDENT_PROGRESS_SEARCH_PLACEHOLDER = 'Tìm MSSV, tên...';
    public const STUDENT_PROGRESS_STAT_TOTAL = 'Tổng HV';
    public const STUDENT_PROGRESS_STAT_AVG_PCT = 'Tiến độ TB';
    public const STUDENT_PROGRESS_STAT_HIGH = 'Tốt (≥70%)';
    public const STUDENT_PROGRESS_STAT_LOW = 'Cần lưu ý (<40%)';
    public const STUDENT_PROGRESS_EMPTY_MESSAGE = 'Chưa có dữ liệu tiến độ học tập';

    public const ENROLLMENT_REPORT_PER_PAGE = 20;
    public const ENROLLMENT_STATUS_PENDING = 'cho_duyet';
    public const ENROLLMENT_STATUS_APPROVED = 'da_duyet';
    public const ENROLLMENT_STATUS_REJECTED = 'tu_choi';

    public const ENROLLMENT_STATUS_MAP = [
        self::ENROLLMENT_STATUS_PENDING => ['label' => 'Chờ duyệt', 'class' => 'pending'],
        self::ENROLLMENT_STATUS_APPROVED => ['label' => 'Đã duyệt', 'class' => 'approved'],
        self::ENROLLMENT_STATUS_REJECTED => ['label' => 'Từ chối', 'class' => 'rejected'],
    ];

    public const ENROLLMENT_EXPORT_FILENAME_PREFIX = 'bao_cao_dang_ky_';

    public const USER_ACCOUNTS_PER_PAGE = 15;
    public const USER_ACCOUNTS_VIEW = 'trungtam.reports.user_accounts';
    public const USER_ACCOUNTS_DEFAULT_PERIOD = self::PERIOD_MONTH;
    public const USER_ACCOUNTS_EXPORT_TYPE = 'xlsx';
    public const USER_ACCOUNTS_EXPORT_LABEL = 'Xuất Excel';
    public const USER_ACCOUNTS_EXPORT_FILENAME_PREFIX = 'tai-khoan-nguoi-dung-';

    public const USER_ACCOUNTS_ALLOWED_PERIODS = [
        self::PERIOD_DAY,
        self::PERIOD_WEEK,
        self::PERIOD_MONTH,
        self::PERIOD_YEAR,
    ];

    public const USER_ACCOUNTS_TITLE = 'Tài khoản người dùng';
    public const USER_ACCOUNTS_SUBTITLE = 'Báo cáo các chỉ số người dùng theo từng thời điểm';
    public const USER_ACCOUNTS_STAT_TOTAL_LABEL = 'Tổng tài khoản';
    public const USER_ACCOUNTS_STAT_ACTIVE_LABEL = 'Đang hoạt động';
    public const USER_ACCOUNTS_STAT_NEW_LABEL = 'Tài khoản mới trong kỳ lọc';
    public const USER_ACCOUNTS_STAT_INACTIVE_LABEL = 'Chưa kích hoạt / vô hiệu';
    public const USER_ACCOUNTS_CHART_TITLE = 'Xu hướng tài khoản theo thời gian';
    public const USER_ACCOUNTS_TABLE_TITLE = 'Chi tiết chỉ số theo từng thời điểm';
    public const USER_ACCOUNTS_EXPORT_COLUMNS = [
        'Mốc thời gian',
        'Tổng tài khoản lũy kế',
        'Tài khoản mới',
        'Chưa kích hoạt / vô hiệu hiện tại',
    ];
    public const USER_ACCOUNTS_EMPTY_MESSAGE = 'Chưa có dữ liệu người dùng trong khoảng thời gian này';
    public const USER_ACCOUNTS_ERROR_MESSAGE = 'Không thể tải dữ liệu thống kê tài khoản. Vui lòng thử lại.';

    public const AI_INSIGHTS_PER_PAGE = 15;
    public const AI_INSIGHTS_VIEW = 'trungtam.reports.ai_alerts';

    public const AI_SEVERITY_CRITICAL = 'critical';
    public const AI_SEVERITY_WARNING = 'warning';
    public const AI_SEVERITY_INFO = 'info';

    public const AI_SEVERITY_ALLOWED = [
        self::AI_SEVERITY_CRITICAL,
        self::AI_SEVERITY_WARNING,
        self::AI_SEVERITY_INFO,
    ];

    public const AI_SEVERITY_LABELS = [
        self::AI_SEVERITY_CRITICAL => 'Nghiêm trọng',
        self::AI_SEVERITY_WARNING => 'Cảnh báo',
        self::AI_SEVERITY_INFO => 'Thông tin',
    ];

    public const AI_SEVERITY_BADGES = [
        self::AI_SEVERITY_CRITICAL => 'rpt-badge-red',
        self::AI_SEVERITY_WARNING => 'rpt-badge-yellow',
        self::AI_SEVERITY_INFO => 'rpt-badge-blue',
    ];

    public const AI_ALERT_TYPE_AT_RISK_STUDENT = 'at_risk_student';
    public const AI_ALERT_TYPE_FAILING_STUDENT = 'failing_student';
    public const AI_ALERT_TYPE_LOW_ATTENDANCE_CLASS = 'low_attendance_class';
    public const AI_ALERT_TYPE_INSTRUCTOR_OVERLOAD = 'instructor_overload';
    public const AI_ALERT_TYPE_ENROLLMENT_DROP = 'enrollment_drop';
    public const AI_ALERT_TYPE_INACTIVE_STUDENT = 'inactive_student';
    public const AI_ALERT_TYPE_DEADLINE_APPROACHING = 'deadline_approaching';
    public const AI_ALERT_TYPE_EXAM_ANOMALY = 'exam_anomaly';

    public const AI_ALERT_TYPES_ALLOWED = [
        self::AI_ALERT_TYPE_AT_RISK_STUDENT,
        self::AI_ALERT_TYPE_FAILING_STUDENT,
        self::AI_ALERT_TYPE_LOW_ATTENDANCE_CLASS,
        self::AI_ALERT_TYPE_INSTRUCTOR_OVERLOAD,
        self::AI_ALERT_TYPE_ENROLLMENT_DROP,
        self::AI_ALERT_TYPE_INACTIVE_STUDENT,
        self::AI_ALERT_TYPE_DEADLINE_APPROACHING,
        self::AI_ALERT_TYPE_EXAM_ANOMALY,
    ];

    public const AI_ALERT_TYPE_LABELS = [
        self::AI_ALERT_TYPE_AT_RISK_STUDENT => 'HV điểm danh thấp (<60%)',
        self::AI_ALERT_TYPE_FAILING_STUDENT => 'HV điểm thi thấp (<4.0)',
        self::AI_ALERT_TYPE_LOW_ATTENDANCE_CLASS => 'Lớp điểm danh thấp (<70%)',
        self::AI_ALERT_TYPE_INSTRUCTOR_OVERLOAD => 'GV quá tải (>30h/tuần)',
        self::AI_ALERT_TYPE_ENROLLMENT_DROP => 'Tuyển sinh giảm (>40%)',
        self::AI_ALERT_TYPE_INACTIVE_STUDENT => 'HV lâu không hoạt động (14+ ngày)',
        self::AI_ALERT_TYPE_DEADLINE_APPROACHING => 'Sắp đến hạn',
        self::AI_ALERT_TYPE_EXAM_ANOMALY => 'Bất thường kỳ thi',
    ];

    public const AI_STATUS_UNRESOLVED = 'unresolved';
    public const AI_STATUS_RESOLVED = 'resolved';
    public const AI_STATUS_UNREAD = 'unread';
    public const AI_STATUS_READ = 'read';

    public const AI_STATUS_ALLOWED = [
        self::AI_STATUS_UNRESOLVED,
        self::AI_STATUS_RESOLVED,
        self::AI_STATUS_UNREAD,
        self::AI_STATUS_READ,
    ];

    public const AI_STATUS_LABELS = [
        self::AI_STATUS_UNRESOLVED => 'Chờ xử lý',
        self::AI_STATUS_RESOLVED => 'Đã xử lý',
        self::AI_STATUS_UNREAD => 'Chưa đọc',
        self::AI_STATUS_READ => 'Đã đọc',
    ];

    public const AI_INSIGHTS_TITLE = 'AI Insights - Cảnh báo thông minh';
    public const AI_INSIGHTS_SUBTITLE = 'Hệ thống phân tích tự động phát hiện bất thường và đề xuất can thiệp sớm';
    public const AI_INSIGHTS_STAT_CRITICAL = 'Nghiêm trọng (Critical)';
    public const AI_INSIGHTS_STAT_WARNING = 'Cảnh báo (Warning)';
    public const AI_INSIGHTS_STAT_INFO = 'Thông tin (Info)';
    public const AI_INSIGHTS_STAT_UNRESOLVED = 'Cần xử lý';
    public const AI_INSIGHTS_STAT_TOTAL = 'Tổng cảnh báo';
    public const AI_INSIGHTS_EMPTY_MESSAGE = 'Hệ thống đang hoạt động tốt. Chưa tìm thấy cảnh báo phù hợp với bộ lọc.';
    public const AI_INSIGHTS_ERROR_MESSAGE = 'Không thể tải dữ liệu cảnh báo AI. Vui lòng thử lại.';
}
