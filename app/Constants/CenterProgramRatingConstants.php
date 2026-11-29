<?php

namespace App\Constants;

class CenterProgramRatingConstants
{
    public const MAX_RATING = 5;

    public const STAR_FILLED = '★';
    public const STAR_EMPTY = '☆';

    public const ROUTE_INDEX = 'ad.center.dgchuongtrinh.index';
    public const ROUTE_SHOW = 'ad.center.dgchuongtrinh.show';
    public const VIEW_INDEX = 'trungtam.dgchuongtrinh.index';
    public const VIEW_SHOW = 'trungtam.dgchuongtrinh.show';

    public const PAGE_TITLE = 'Đánh giá chương trình học viên';
    public const PAGE_SUBTITLE = 'Điểm trung bình và số lượt đánh giá theo từng chương trình đào tạo';
    public const DETAIL_BUTTON = 'Chi tiết';
    public const BACK_LABEL = 'Danh sách chương trình';
    public const DETAIL_BADGE = 'Đánh giá CT';
    public const DETAIL_EMPTY_TITLE = 'Chưa có đánh giá';
    public const DETAIL_EMPTY_MESSAGE = 'Chưa có học viên đánh giá các lớp thuộc chương trình này.';
    public const LIST_PANEL_TITLE = 'Đánh giá theo học viên';
    public const LIST_PANEL_NOTE = 'Mỗi lượt ghi rõ học viên, điểm, nhận xét, lớp học và khóa học liên quan.';
    public const CLASS_LABEL = 'Lớp học';
    public const COURSE_LABEL = 'Khóa học';
    public const LATEST_LABEL = 'Phản hồi gần nhất';
    public const CLASS_COUNT_LABEL = 'lớp có đánh giá';
    public const NO_CODE_LABEL = 'Chưa có mã';
    public const EMPTY_VALUE = '—';
    public const EMPTY_MESSAGE = 'Chưa có chương trình nào.';
    public const EMPTY_FILTER_MESSAGE = 'Không tìm thấy chương trình phù hợp với bộ lọc hiện tại.';
    public const SEARCH_PLACEHOLDER = 'Tìm theo tên chương trình...';
    public const FILTER_LABEL = 'Bộ lọc';
    public const CLEAR_FILTER_LABEL = 'Xóa lọc';
    public const AVG_SCORE_LABEL = 'Điểm TB';
    public const TOTAL_PROGRAMS_LABEL = 'Tổng chương trình';
    public const RATING_COUNT_LABEL = 'lượt đánh giá';
    public const NO_RATING_LABEL = 'Chưa có đánh giá';

    public const STUDENT_REVIEWS_TITLE = 'Đánh giá của học viên';
    public const STUDENT_REVIEWS_EMPTY_MESSAGE = 'Chưa có nhận xét nào từ học viên';
    public const STUDENT_REVIEWS_ITEM_LABEL = 'đánh giá';
    public const STUDENT_REVIEWS_ANONYMOUS_NAME = 'Học viên ẩn danh';
    public const STUDENT_REVIEWS_PER_PAGE = 5;
    public const STUDENT_REVIEWS_DATETIME_FORMAT = 'd/m/Y H:i';
    public const STUDENT_REVIEWS_DATE_FORMAT = 'd/m/Y';
    public const STUDENT_REVIEWS_LOCALE = 'vi';
    public const STUDENT_REVIEWS_RELATIVE_DAY_LIMIT = 7;

    public const LEARNING_OUTCOMES_TITLE = 'KẾT QUẢ ĐẠT ĐƯỢC';
    public const LEARNING_OUTCOMES_OPEN_CLASS = 'open';
    public const RATING_BREAKDOWN_TOTAL_LABEL = 'Tổng số lượt đánh giá';
    public const DEFAULT_PER_PAGE = 10;
    public const ALLOWED_PER_PAGES = [10, 15, 20, 25, 50];

    public const RATING_SELECT_OPTIONS = [
        ['value' => '5', 'label' => '5 sao (Tuyệt vời)'],
        ['value' => '4', 'label' => '4 sao trở lên'],
        ['value' => '3', 'label' => '3 sao trở lên'],
        ['value' => '2', 'label' => '2 sao trở lên'],
        ['value' => '1', 'label' => '1 sao trở lên'],
        ['value' => 'unrated', 'label' => 'Chưa có đánh giá'],
    ];

    public const RATING_LEVEL_LABELS = [
        5 => 'Tuyệt vời',
        4 => 'Tốt',
        3 => 'Khá',
        2 => 'Kém',
        1 => 'Tồi tệ',
    ];

    public const KEYWORD_MAX_LENGTH = 255;
    public const TAB_MAX_LENGTH = 50;
}
