<?php

namespace App\Constants;

class CenterVaoMuonConstants
{
    public const STATUS_ON_TIME = 'on_time';
    public const STATUS_LATE = 'late';
    public const STATUS_ABSENT = 'absent';
    public const STATUS_NOT_STARTED = 'not_started';
    public const STATUS_NO_DATA = 'no_data';

    public const STATUS_LABELS = [
        self::STATUS_ON_TIME => 'Đúng giờ',
        self::STATUS_LATE => 'Muộn',
        self::STATUS_ABSENT => 'Vắng mặt',
        self::STATUS_NOT_STARTED => 'Lớp chưa bắt đầu',
        self::STATUS_NO_DATA => 'Không vào lớp',
    ];

    public const STATUS_BADGE_CLASSES = [
        self::STATUS_ON_TIME => 'vm-status-on-time',
        self::STATUS_LATE => 'vm-status-late',
        self::STATUS_ABSENT => 'vm-status-absent',
        self::STATUS_NOT_STARTED => 'vm-status-not-started',
        self::STATUS_NO_DATA => 'vm-status-no-data',
    ];

    public const DEFAULT_LATE_GRACE_MINUTES = 5;
    public const DEFAULT_DATE_RANGE_DAYS = 14;
    public const PER_PAGE = 25;
    public const EMPTY_VALUE = '—';

    public const SORT_SCHEDULED_AT = 'scheduled_at';
    public const SORT_STUDENT_NAME = 'student_name';
    public const SORT_TEACHER_NAME = 'teacher_name';
    public const SORT_CLASS_NAME = 'class_name';
    public const SORT_ACTUAL_JOIN = 'actual_join';
    public const SORT_STATUS = 'status';

    public const SORT_ASC = 'asc';
    public const SORT_DESC = 'desc';
    public const DEFAULT_SORT = self::SORT_SCHEDULED_AT;
    public const DEFAULT_SORT_DIR = self::SORT_DESC;

    public const SORT_LABEL_SCHEDULED_AT = 'Lịch vào lớp';
    public const SORT_LABEL_STUDENT_NAME = 'Tên học viên';
    public const SORT_LABEL_TEACHER_NAME = 'Tên giảng viên';
    public const SORT_LABEL_CLASS_NAME = 'Lớp học';
    public const SORT_LABEL_ACTUAL_JOIN = 'Thời gian vào thực tế';
    public const SORT_LABEL_STATUS = 'Trạng thái';
    public const SORT_DIR_LABEL_DESC = 'Gần nhất';
    public const SORT_DIR_LABEL_ASC = 'Cũ nhất';

    public const SORT_OPTIONS = [
        ['value' => self::SORT_SCHEDULED_AT, 'label' => self::SORT_LABEL_SCHEDULED_AT],
        ['value' => self::SORT_STUDENT_NAME, 'label' => self::SORT_LABEL_STUDENT_NAME],
        ['value' => self::SORT_CLASS_NAME, 'label' => self::SORT_LABEL_CLASS_NAME],
        ['value' => self::SORT_ACTUAL_JOIN, 'label' => self::SORT_LABEL_ACTUAL_JOIN],
        ['value' => self::SORT_STATUS, 'label' => self::SORT_LABEL_STATUS],
    ];

    public const SORT_OPTIONS_TEACHER = [
        ['value' => self::SORT_SCHEDULED_AT, 'label' => self::SORT_LABEL_SCHEDULED_AT],
        ['value' => self::SORT_TEACHER_NAME, 'label' => self::SORT_LABEL_TEACHER_NAME],
        ['value' => self::SORT_CLASS_NAME, 'label' => self::SORT_LABEL_CLASS_NAME],
        ['value' => self::SORT_ACTUAL_JOIN, 'label' => self::SORT_LABEL_ACTUAL_JOIN],
        ['value' => self::SORT_STATUS, 'label' => self::SORT_LABEL_STATUS],
    ];

    public const SORT_DIR_OPTIONS = [
        ['value' => self::SORT_DESC, 'label' => self::SORT_DIR_LABEL_DESC],
        ['value' => self::SORT_ASC, 'label' => self::SORT_DIR_LABEL_ASC],
    ];

    public const CLASS_FILTER_ALL_LABEL = '-- Tất cả lớp --';

    public const STATUS_FILTER_ALL_LABEL = '-- Tất cả trạng thái --';

    public const STATUS_FILTER_OPTIONS = [
        ['value' => '', 'label' => self::STATUS_FILTER_ALL_LABEL],
        ['value' => self::STATUS_LATE, 'label' => self::STATUS_LABELS[self::STATUS_LATE]],
        ['value' => self::STATUS_ON_TIME, 'label' => self::STATUS_LABELS[self::STATUS_ON_TIME]],
        ['value' => self::STATUS_ABSENT, 'label' => self::STATUS_LABELS[self::STATUS_ABSENT]],
        ['value' => self::STATUS_NO_DATA, 'label' => self::STATUS_LABELS[self::STATUS_NO_DATA]],
        ['value' => self::STATUS_NOT_STARTED, 'label' => self::STATUS_LABELS[self::STATUS_NOT_STARTED]],
    ];

    public const COLUMN_CLASS_ID = 'ID lớp';
    public const COLUMN_ROLE = 'Đối tượng';
    public const COLUMN_STUDENT_NAME = 'Họ tên';
    public const COLUMN_STUDENT_EMAIL = 'Email';
    public const COLUMN_TEACHER_NAME = 'Họ tên';
    public const COLUMN_TEACHER_EMAIL = 'Email';
    public const COLUMN_CLASS_NAME = 'Lớp học';
    public const COLUMN_SCHEDULED_ENTRY = 'Thời gian vào lớp';
    public const COLUMN_ACTUAL_ENTRY = 'Thời gian thực tế vào lớp';
    public const COLUMN_SOURCE = 'Nguồn ghi nhận';
    public const COLUMN_STATUS = 'Trạng thái';
    public const COLUMN_REASON = 'Lý do';

    public const TABLE_COLUMNS = [
        self::COLUMN_CLASS_ID,
        self::COLUMN_ROLE,
        self::COLUMN_STUDENT_NAME,
        self::COLUMN_STUDENT_EMAIL,
        self::COLUMN_CLASS_NAME,
        self::COLUMN_SCHEDULED_ENTRY,
        self::COLUMN_ACTUAL_ENTRY,
        self::COLUMN_SOURCE,
        self::COLUMN_STATUS,
        self::COLUMN_REASON,
    ];

    public const TABLE_COLUMNS_TEACHER = [
        self::COLUMN_CLASS_ID,
        self::COLUMN_ROLE,
        self::COLUMN_TEACHER_NAME,
        self::COLUMN_TEACHER_EMAIL,
        self::COLUMN_CLASS_NAME,
        self::COLUMN_SCHEDULED_ENTRY,
        self::COLUMN_ACTUAL_ENTRY,
        self::COLUMN_SOURCE,
        self::COLUMN_STATUS,
        self::COLUMN_REASON,
    ];

    public const PAGE_TITLE = 'Lịch sử vào lớp của học viên và giáo viên';
    public const PAGE_SUBTITLE = 'Theo dõi lịch sử thời gian vào lớp trực tuyến của Học viên và Giảng viên';
    public const EMPTY_DATA = 'Không có dữ liệu phù hợp';
    public const STAT_TOTAL = 'Tổng';
    public const EXPORT_LABEL = 'Xuất CSV';
    public const FILTER_LABEL = 'Lọc';
    public const RESET_LABEL = 'Đặt lại';
    public const SEARCH_PLACEHOLDER = 'Tên HV / email / MSSV / lớp...';
    public const SEARCH_PLACEHOLDER_TEACHER = 'Tên GV / email / lớp...';
    public const TAB_STUDENT_LABEL = 'Học viên';
    public const TAB_TEACHER_LABEL = 'Giảng viên';
    public const RECORD_BUTTON_LABEL = 'Ghi nhận';
    public const RECORD_MODAL_TITLE = 'Ghi nhận vào muộn';
    public const EDIT_MODAL_TITLE = 'Sửa bản ghi';
    public const SAVE_BUTTON_LABEL = 'Lưu thay đổi';
    public const FIELD_TARGET_LABEL = 'Đối tượng';
    public const FIELD_EMAIL_OR_CODE_LABEL = 'Email / MSSV';
    public const FIELD_CLASS_LABEL = 'Lớp';
    public const FIELD_SESSION_LABEL = 'Buổi học trực tuyến';
    public const FIELD_DATE_LABEL = 'Ngày';
    public const FIELD_JOIN_TIME_LABEL = 'Giờ vào';
    public const FIELD_LATE_MINUTES_LABEL = 'Muộn (phút)';
    public const FIELD_REASON_LABEL = 'Lý do';
    public const PAGINATION_ITEM_LABEL = 'bản ghi';
    public const EXPORT_FILENAME_PREFIX = 'thoi_gian_vao_lop_';
    public const DATETIME_FORMAT = 'H:i d/m/Y';
    public const TIME_FORMAT = 'H:i';
    public const DATE_FORMAT = 'd/m/Y';
    public const DATE_INPUT_FORMAT = 'Y-m-d';

    public const VIEW_INDEX = 'trungtam.vaomuon.index';
    public const ROUTE_INDEX = 'ad.center.vaomuon.index';
    public const ROUTE_EXPORT = 'ad.center.vaomuon.export';
    public const ROUTE_SESSIONS = 'ad.center.vaomuon.sessions';
    public const ROUTE_UPDATE = 'ad.center.vaomuon.update';
    public const INDEX_PATH = CommonConstants::ADMIN_PATH . '/center/vao-muon';
    public const STORE_PATH = self::INDEX_PATH . '/them';
    public const SESSIONS_PATH = self::INDEX_PATH . '/sessions';
    public const UPDATE_PATH_PREFIX = self::INDEX_PATH . '/';
    public const UPDATE_PATH_SUFFIX = '/sua';
    public const FILTER_PARAM_TARGET = 'doi_tuong';

    public const TARGET_STUDENT = 'hv';
    public const TARGET_TEACHER = 'gv';
    public const REPORTER_TEACHER = 'giangvien';
    public const TEACHER_ATTENDANCE_REASON = 'Giảng viên ghi nhận đi muộn';

    public const TARGET_TABS = [
        ['value' => '', 'label' => '-- Tất cả đối tượng --'],
        ['value' => self::TARGET_STUDENT, 'label' => self::TAB_STUDENT_LABEL],
        ['value' => self::TARGET_TEACHER, 'label' => self::TAB_TEACHER_LABEL],
    ];

    public const TARGET_FORM_OPTIONS = [
        ['value' => self::TARGET_STUDENT, 'label' => self::TAB_STUDENT_LABEL],
        ['value' => self::TARGET_TEACHER, 'label' => self::TAB_TEACHER_LABEL],
    ];

    public const FLASH_RECORDED = 'Đã ghi nhận';
    public const FLASH_DELETED = 'Đã xóa';
    public const FLASH_UPDATED = 'Đã cập nhật bản ghi';
}
