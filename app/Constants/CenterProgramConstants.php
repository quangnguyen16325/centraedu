<?php

namespace App\Constants;

class CenterProgramConstants
{
    public const NAME_MAX_LENGTH = 100;

    public const TABLE = 'table_center_program';
    public const PROGRAM_EXAM_TABLE = 'table_center_program_exam';
    public const FAQ_TABLE = 'table_center_faq';

    public const COLUMN_YEU_CAU_CHUONG_TRINH = 'yeu_cau_chuong_trinh';
    public const COLUMN_MOTA = 'mota';
    public const COLUMN_MUC_TIEU = 'muc_tieu';
    public const COLUMN_DIEM_MANH = 'diem_manh';
    public const COLUMN_TAGS = 'tags';
    public const COLUMN_SO_BUOI_HOC = 'so_buoi_hoc';
    public const COLUMN_THUMBNAIL = 'thumbnail';
    public const COLUMN_QUY_DINH_DANG_KY = 'quy_dinh_dang_ky';
    public const COLUMN_DIEU_KIEN_TOT_NGHIEP = 'dieu_kien_tot_nghiep';
    public const COLUMN_SO_BUOI_NGHI_TOI_DA = 'so_buoi_nghi_toi_da';
    public const COLUMN_CERT_NAME = 'cert_name';
    public const COLUMN_CERT_TEMPLATE_ID = 'cert_template_id';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_DRAFT = 'draft';
    public const STATUS_ARCHIVED = 'archived';

    public const FILTER_PARAM_STATUS = 'status';

    public const DASHBOARD_STATUSES = [
        self::STATUS_ACTIVE,
        self::STATUS_ARCHIVED,
    ];

    public const DASHBOARD_STATUS_LABELS = [
        self::STATUS_ACTIVE => 'Công khai',
        self::STATUS_ARCHIVED => 'Cá nhân',
    ];

    public const DASHBOARD_TOTAL_LABEL = 'Tổng số chương trình';
    public const DASHBOARD_PROGRAMS_LABEL = 'Chương trình';
    public const DASHBOARD_SCOPE_NOTE = 'Số chương trình hiện tại theo trạng thái, không phụ thuộc bộ lọc ngày';

    public const ROUTE_INDEX = 'ad.center.program.index_v2';
    public const ROUTE_EDIT = 'ad.center.program.edit';
    public const ROUTE_STUDY = 'ad.center.program.study';
    public const INDEX_PATH = '/admincp/center/chuong-trinh';
    public const VIEW_DETAIL_PAGE = 'trungtam.program.detail_page';
    public const VIEW_DETAIL = 'trungtam.program.detail';
    public const VIEW_LEARNING_RULES_PARTIAL = 'trungtam.program.partials.learning_rules';
    public const VIEW_STUDENT_REVIEWS_PARTIAL = 'trungtam.program.partials.student_reviews';
    public const VIEW_FAQ_PARTIAL = 'trungtam.program.partials.program_faq';
    public const VIEW_VERSION_PARTIAL = 'trungtam.program.partials.program_versions';
    public const VIEW_CONTACT_PARTIAL = 'trungtam.program.partials.program_contact';
    public const VIEW_OVERVIEW_PARTIAL = 'trungtam.program.partials.program_overview';

    public const LEARN_BUTTON_LABEL = 'Vào học';
    public const EDIT_BUTTON_LABEL = 'Sửa';
    public const INDEX_BUTTON_LABEL = 'Danh sách CT';

    public const OVERVIEW_INTRO_TITLE = 'GIỚI THIỆU KHÓA HỌC';
    public const OVERVIEW_GOALS_TITLE = 'MỤC TIÊU KHÓA HỌC';
    public const OVERVIEW_STRENGTHS_TITLE = 'ĐIỂM MẠNH';
    public const OVERVIEW_EMPTY_DESCRIPTION = 'Chưa có mô tả.';
    public const OVERVIEW_EMPTY_FOCUS = 'Chưa cập nhật';
    public const OVERVIEW_EMPTY_GOALS = 'Chưa có mục tiêu khóa học.';
    public const OVERVIEW_EMPTY_STRENGTHS = 'Chưa có điểm mạnh.';
    public const OVERVIEW_EMPTY_SESSION = 'Chưa cập nhật số buổi học';
    public const OVERVIEW_SESSION_UNIT = 'buổi học';
    public const OVERVIEW_SESSION_PREFIX = 'Số buổi học: ';
    public const OVERVIEW_FOCUS_LABEL = 'Kiến thức trọng tâm:';
    public const OVERVIEW_CLASS_FORMAT = 'Hình thức lớp: chuẩn bị bài SCORM';
    public const OVERVIEW_SESSION_ICON = 'fa fa-calendar-check-o';
    public const OVERVIEW_FOCUS_ICON = 'fa fa-bookmark';
    public const OVERVIEW_CLASS_FORMAT_ICON = 'fa fa-laptop';
    public const OVERVIEW_LEARN_ICON = 'fa fa-play';
    public const OVERVIEW_EDIT_ICON = 'fa fa-edit';
    public const OVERVIEW_INDEX_ICON = 'fa fa-arrow-left';
    public const MESSAGE_NOT_FOUND = 'Không tìm thấy chương trình';
    public const FLASH_KEY = 'flash_message';

    public const TAB_OVERVIEW = 'overview';
    public const TAB_CONTENT = 'content';
    public const TAB_RULES = 'rules';
    public const TAB_FAQ = 'faq';
    public const TAB_CONTACT = 'contact';
    public const TAB_VERSION = 'version';

    public const DETAIL_TABS = [
        self::TAB_OVERVIEW,
        self::TAB_CONTENT,
        self::TAB_RULES,
        self::TAB_FAQ,
        self::TAB_CONTACT,
        self::TAB_VERSION,
    ];
}
