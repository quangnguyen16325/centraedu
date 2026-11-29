<?php

namespace App\Constants;

class CenterTeacherDashboardConstants
{
    public const UPCOMING_DAYS = 7;
    public const UNGRADED_HOMEWORK_LIMIT = 10;
    public const TODAY_TASK_LIMIT = 15;
    public const MONTHLY_HOUR_DECIMALS = 1;
    public const MONTHLY_TEACHING_HOURS_LABEL = 'Giờ đã dạy (tháng)';
    public const MONTHLY_TEACHING_HOURS_HINT = 'Chỉ buổi đã học; giờ tính theo khung lịch (bắt đầu–kết thúc). Khớp trang Thống kê giờ giảng.';
    public const ROUTE_TEACHING_HOURS = 'center.gv.thongkegio';
    public const DEFAULT_TEACHING_HOUR_RATE = 150000;
    public const FILTER_DATE_RANGE_INVALID = 'Khoảng ngày không hợp lệ. Vui lòng chọn lại: “Từ ngày” phải nhỏ hơn “Đến ngày” (không được chọn cùng một ngày).';
    public const FILTER_APPLY_LABEL = 'Lọc';
    public const FILTER_RESET_LABEL = 'Đặt lại';

    public const DATE_DISPLAY_FORMAT = 'd/m/Y';
    public const DATETIME_DISPLAY_FORMAT = 'd/m/Y H:i';
    public const EMPTY_DATE_PLACEHOLDER = '—';
    public const META_SEPARATOR = ' · ';

    public const EMPTY_TODAY_SESSIONS = 'Hôm nay chưa có lịch dạy.';
    public const EMPTY_UPCOMING_SESSIONS = '7 ngày tới chưa có lịch dạy.';
    public const EMPTY_UNGRADED_HOMEWORK = 'Không có bài tập nào đang chờ chấm.';
    public const EMPTY_TODAY_TASKS = 'Không còn việc cần xử lý.';
    public const EMPTY_STUDENT_LEAVE = 'Chưa có đơn nghỉ học viên nào được duyệt.';

    public const PANEL_TITLE_TODAY_TASKS = 'Việc cần làm hôm nay';
    public const PANEL_TITLE_STUDENT_LEAVE = 'Danh sách đơn nghỉ học viên đã được duyệt';
    public const FLASH_STUDENT_LEAVE_NOT_FOUND = 'Không tìm thấy đơn nghỉ chờ duyệt trong lớp phụ trách.';

    public const FLASH_KEY_SUCCESS = 'flash_message';
    public const FLASH_KEY_ERROR = 'flash_error';

    public const TASK_TYPE_GRADE_HOMEWORK = 'grade_homework';
    public const TASK_TYPE_COMMENT = 'comment';
    public const TASK_TYPE_LEAVE_APPROVAL = 'leave_approval';
    public const TASK_TYPE_UPDATE_SCORE = 'update_score';

    public const TASK_TYPE_LABELS = [
        self::TASK_TYPE_GRADE_HOMEWORK => 'Chấm bài',
        self::TASK_TYPE_COMMENT => 'Nhận xét',
        self::TASK_TYPE_LEAVE_APPROVAL => 'Duyệt nghỉ học',
        self::TASK_TYPE_UPDATE_SCORE => 'Cập nhật điểm',
    ];

    public const TASK_TYPE_ICONS = [
        self::TASK_TYPE_GRADE_HOMEWORK => 'fa-pencil-square-o',
        self::TASK_TYPE_COMMENT => 'fa-commenting-o',
        self::TASK_TYPE_LEAVE_APPROVAL => 'fa-calendar-check-o',
        self::TASK_TYPE_UPDATE_SCORE => 'fa-graduation-cap',
    ];

    public const TASK_TYPE_BADGE_COLORS = [
        self::TASK_TYPE_GRADE_HOMEWORK => '#d97706',
        self::TASK_TYPE_COMMENT => '#2563eb',
        self::TASK_TYPE_LEAVE_APPROVAL => '#059669',
        self::TASK_TYPE_UPDATE_SCORE => '#7c3aed',
    ];

    public const TASK_ICON_FALLBACK = 'fa-circle';
    public const TASK_BADGE_COLOR_FALLBACK = '#64748b';

    public const TASK_TITLE_COMMENT = 'Nhận xét: %s';
    public const TASK_TITLE_LEAVE = 'Duyệt nghỉ: %s';
    public const TASK_TITLE_SCORE = 'Cập nhật điểm: %s';
    public const TASK_META_GRADE = '%s · %s · Nộp: %s';
    public const TASK_META_SIMPLE = '%s · %s';
    public const TASK_META_LEAVE = '%s · Ngày nghỉ: %s';

    public const ROUTE_HOMEWORK = 'center.gv.homework';
    public const ROUTE_HOMEWORK_GRADING = 'center.gv.homework.grading';
    public const ROUTE_MARKING_LIST = 'center.gv.marking_list';
    public const ROUTE_EXAM_ATTEMPT = 'center.gv.exam.attempt';
    public const ROUTE_STUDENT_LEAVE = 'center.gv.student_leave';
    public const ROUTE_STUDENT_LEAVE_APPROVE = 'center.gv.student_leave.approve';
    public const ROUTE_STUDENT_LEAVE_REJECT = 'center.gv.student_leave.reject';
    public const ROUTE_DASHBOARD = 'center.gv.dashboard';

    public const VIEW_DASHBOARD = 'trungtam.giangvien.dashboard';
    public const VIEW_STUDENT_LEAVE = 'trungtam.giangvien.don_nghi_hoc_vien';

    public const FALLBACK_UNKNOWN_CLASS = 'Không xác định lớp';
    public const FALLBACK_UNKNOWN_STUDENT = 'Không xác định học viên';
    public const FALLBACK_UNKNOWN_HOMEWORK = 'Bài tập';
    public const FALLBACK_UNKNOWN_EXAM = 'Bài kiểm tra';
}
