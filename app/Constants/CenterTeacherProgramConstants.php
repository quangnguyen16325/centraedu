<?php

namespace App\Constants;

class CenterTeacherProgramConstants
{
    public const VIEW_INDEX = 'trungtam.giangvien.chuong_trinh';
    public const ROUTE_INDEX = 'center.gv.program';
    public const ROUTE_CLASS_DETAIL = 'center.gv.lophoc.detail';

    public const DEFAULT_THUMBNAIL_CONFIG = 'site_assets.public_images_default2';
    public const DESCRIPTION_LIMIT = 100;

    public const CATEGORY_TYPES = ['chuong_trinh', 'general'];

    public const SORT_NEWEST = 'newest';
    public const SORT_OLDEST = 'oldest';
    public const SORT_NAME_ASC = 'name_asc';
    public const SORT_NAME_DESC = 'name_desc';

    public const SORT_OPTIONS = [
        self::SORT_NEWEST,
        self::SORT_OLDEST,
        self::SORT_NAME_ASC,
        self::SORT_NAME_DESC,
    ];

    public const SORT_LABELS = [
        self::SORT_NEWEST => 'Mới nhất',
        self::SORT_OLDEST => 'Cũ nhất',
        self::SORT_NAME_ASC => 'Tên A-Z',
        self::SORT_NAME_DESC => 'Tên Z-A',
    ];

    public const DEFAULT_SORT = self::SORT_NEWEST;

    public const SEARCH_MAX_LENGTH = 255;

    public const PAGE_TITLE = 'Chương trình giảng dạy';
    public const PAGE_SUBTITLE = 'Theo dõi các chương trình bạn đang tham gia giảng dạy dưới dạng thẻ trực quan.';
    public const LIST_TITLE = 'Danh sách chương trình của tôi';
    public const LIST_SUBTITLE = 'Tìm kiếm nhanh theo tên, lọc theo danh mục và sắp xếp danh sách chương trình.';

    public const SEARCH_PLACEHOLDER = 'Tìm theo tên chương trình...';
    public const CATEGORY_ALL_LABEL = 'Tất cả danh mục';
    public const SORT_LABEL = 'Sắp xếp';
    public const FILTER_SUBMIT_LABEL = 'Lọc';
    public const FILTER_CLEAR_LABEL = 'Đặt lại';

    public const STAT_PROGRAM_LABEL = 'Chương trình phụ trách';
    public const STAT_CLASS_LABEL = 'Lớp học phần';
    public const STAT_STUDENT_LABEL = 'Học viên liên quan';
    public const STAT_MATERIAL_LABEL = 'Học liệu liên quan';

    public const EMPTY_MESSAGE = 'Chưa có chương trình nào được phân công cho giảng viên này.';
    public const EMPTY_FILTER_MESSAGE = 'Không tìm thấy chương trình phù hợp với bộ lọc hiện tại.';

    public const VERSION_LABEL_PREFIX = 'Phiên bản:';
    public const AUTHOR_LABEL_PREFIX = 'Tác giả:';
    public const VERSION_EMPTY = '—';
    public const AUTHOR_EMPTY = 'Chưa cập nhật';
    public const DESCRIPTION_EMPTY = 'Chưa có mô tả cho chương trình này.';
    public const DURATION_EMPTY = '0:00:00';

    public const LESSON_BADGE_ICON = 'fa-book';
    public const DURATION_BADGE_ICON = 'fa-clock-o';
    public const STUDENT_BADGE_ICON = 'fa-users';
    public const EMPTY_ICON = 'fa-graduation-cap';
    public const CARD_FALLBACK_URL = '#';
}
