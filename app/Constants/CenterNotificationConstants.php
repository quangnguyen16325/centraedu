<?php

namespace App\Constants;

class CenterNotificationConstants
{
    public const TYPE_INFO = 'info';
    public const TYPE_SUCCESS = 'success';
    public const TYPE_WARNING = 'warning';
    public const TYPE_URGENT = 'urgent';

    public const TARGET_ALL = 'all';
    public const TARGET_ALL_STUDENTS = 'all_students';
    public const TARGET_STUDENT = 'student';
    public const TARGET_ALL_TEACHERS = 'all_teachers';
    public const TARGET_TEACHER_SINGLE = 'teacher_single';
    public const TARGET_CLASS = 'class';
    public const TARGET_STAFF = 'staff';
    public const TARGET_ALL_PARENTS = 'all_parents';
    public const TARGET_PARENT_OF_CLASS = 'parent_of_class';
    public const TARGET_PARENT_OF_STUDENT = 'parent_of_student';

    public const RECIPIENT_SEARCH_TYPE_CLASS = 'class';
    public const RECIPIENT_SEARCH_TYPE_STUDENT = 'student';
    public const RECIPIENT_SEARCH_TYPE_TEACHER = 'teacher';
    public const RECIPIENT_SEARCH_TYPES = [
        self::RECIPIENT_SEARCH_TYPE_CLASS,
        self::RECIPIENT_SEARCH_TYPE_STUDENT,
        self::RECIPIENT_SEARCH_TYPE_TEACHER,
    ];
    public const RECIPIENT_SEARCH_MIN_LENGTH = 2;
    public const RECIPIENT_SEARCH_LIMIT = 20;

    public const ADMIN_NOTIFICATION_TARGETS = [
        self::TARGET_ALL,
        self::TARGET_ALL_STUDENTS,
        self::TARGET_CLASS,
        self::TARGET_STUDENT,
        self::TARGET_ALL_TEACHERS,
        self::TARGET_TEACHER_SINGLE,
        self::TARGET_STAFF,
        self::TARGET_ALL_PARENTS,
        self::TARGET_PARENT_OF_CLASS,
        self::TARGET_PARENT_OF_STUDENT,
    ];

    public const CHANNEL_WEB = 'web';
    public const CHANNEL_EMAIL = 'email';
    public const CHANNEL_APP = 'app';

    public const DELIVERY_METHOD_LABELS = [
        self::CHANNEL_WEB => 'Trong hệ thống',
        self::CHANNEL_EMAIL => 'Email',
        self::CHANNEL_APP => 'Ứng dụng',
    ];

    public const SYSTEM_SENDER = 'system';
    public const SENDER_FALLBACK = 'Phòng đào tạo';
    public const CERTIFICATE_NOTIFICATION_TITLE = 'Bạn đã nhận được chứng chỉ';
    public const CERTIFICATE_NOTIFICATION_CONTENT = 'Chúc mừng! Bạn đã nhận được chứng chỉ "%s" (mã %s).';

    public const READER_TYPE_TEACHER = 'teacher';
    public const READER_TYPE_STUDENT = 'student';

    public const CATEGORY_GENERAL = 'general';
    public const CATEGORY_MEETING = 'meeting';
    public const CATEGORY_CURRICULUM_UPDATE = 'curriculum_update';

    public const CATEGORY_LABELS = [
        self::CATEGORY_GENERAL => 'Thông báo chung',
        self::CATEGORY_MEETING => 'Lịch họp',
        self::CATEGORY_CURRICULUM_UPDATE => 'Cập nhật chương trình',
    ];

    public const CATEGORY_ICONS = [
        self::CATEGORY_GENERAL => 'fa-bell',
        self::CATEGORY_MEETING => 'fa-calendar',
        self::CATEGORY_CURRICULUM_UPDATE => 'fa-book',
    ];

    public const DASHBOARD_NOTIFICATION_LIMIT = 5;
    public const CONTENT_PREVIEW_LENGTH = 120;

    public const PANEL_TITLE_NOTIFICATIONS = 'Thông báo từ phòng đào tạo';
    public const PAGE_TITLE_NOTIFICATIONS = 'Lịch sử thông báo';
    public const EMPTY_NOTIFICATIONS = 'Chưa có thông báo nào.';
    public const VIEW_ALL_LABEL = 'Xem tất cả';
    public const MENU_LABEL = 'Thông báo';
    public const UNREAD_LABEL = 'Chưa đọc';
    public const READ_LABEL = 'Đã đọc';
    public const TOTAL_LABEL = 'tổng';

    public const ROUTE_NOTIFICATION_LIST = 'center.gv.notification';
    public const ROUTE_NOTIFICATION_READ = 'center.gv.notification.read';
    public const ROUTE_MEETING_DESTINATION = 'center.gv.tkb';
    public const ROUTE_CURRICULUM_DESTINATION = 'center.gv.program';
    public const VIEW_NOTIFICATION_LIST = 'trungtam.giangvien.thong_bao';

    public const CARD_CLASS_UNREAD = 'unread';
    public const CARD_CLASS_READ = 'read';

    public const TYPE_LABELS = [
        self::TYPE_INFO => 'Thông tin',
        self::TYPE_SUCCESS => 'Thành công',
        self::TYPE_WARNING => 'Cảnh báo',
        self::TYPE_URGENT => 'Khẩn cấp',
    ];

    public const TYPE_BADGE_COLORS = [
        self::TYPE_INFO => '#2563eb',
        self::TYPE_SUCCESS => '#059669',
        self::TYPE_WARNING => '#d97706',
        self::TYPE_URGENT => '#dc2626',
    ];

    public const TYPE_ICONS = [
        self::TYPE_INFO => 'fa-info-circle',
        self::TYPE_SUCCESS => 'fa-check-circle',
        self::TYPE_WARNING => 'fa-exclamation-triangle',
        self::TYPE_URGENT => 'fa-bullhorn',
    ];

    public const TARGET_SELECT_OPTIONS = [
        ['value' => self::TARGET_ALL, 'label' => '📢 Broadcast'],
        ['value' => self::TARGET_ALL_STUDENTS, 'label' => '🎓 Tất cả HV'],
        ['value' => self::TARGET_CLASS, 'label' => '🏫 Theo lớp'],
        ['value' => self::TARGET_ALL_TEACHERS, 'label' => '👨‍🏫 Giáo viên'],
        ['value' => self::TARGET_STAFF, 'label' => '🏢 Staff'],
        ['value' => self::TARGET_ALL_PARENTS, 'label' => '👨‍👩‍👦 Phụ huynh'],
    ];

    public const TARGET_MODAL_OPTIONS = [
        ['value' => self::TARGET_ALL_STUDENTS, 'label' => '🎓 Tất cả học viên'],
        ['value' => self::TARGET_ALL, 'label' => '📣 Tất cả (HV + GV + Staff + PH)'],
        ['value' => self::TARGET_CLASS, 'label' => '🏫 Theo lớp'],
        ['value' => self::TARGET_STUDENT, 'label' => '👤 Cá nhân HV'],
        ['value' => self::TARGET_ALL_TEACHERS, 'label' => '👨‍🏫 Tất cả giáo viên'],
        ['value' => self::TARGET_TEACHER_SINGLE, 'label' => '👤 GV cụ thể'],
        ['value' => self::TARGET_STAFF, 'label' => '🏢 Phòng đào tạo (Staff)'],
        ['value' => self::TARGET_ALL_PARENTS, 'label' => '👨‍👩‍👦 Tất cả phụ huynh'],
        ['value' => self::TARGET_PARENT_OF_CLASS, 'label' => '👪 PH của lớp'],
        ['value' => self::TARGET_PARENT_OF_STUDENT, 'label' => '👤 PH của HV cụ thể'],
    ];

    public const TYPE_SELECT_OPTIONS = [
        ['value' => self::TYPE_INFO, 'label' => 'ℹ️ Thông tin'],
        ['value' => self::TYPE_SUCCESS, 'label' => '✅ Thành công'],
        ['value' => self::TYPE_WARNING, 'label' => '⚠️ Cảnh báo'],
        ['value' => self::TYPE_URGENT, 'label' => '🚨 Khẩn cấp'],
    ];

    public const PARENT_RELATION_OPTIONS = [
        ['value' => 'cha_me', 'label' => '👨‍👩‍👦 Cha / Mẹ'],
        ['value' => 'ong_ba', 'label' => '👴 Ông / Bà'],
        ['value' => 'giam_ho', 'label' => '🤝 Giám hộ'],
    ];
}
