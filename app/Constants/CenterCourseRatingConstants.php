<?php

namespace App\Constants;

class CenterCourseRatingConstants
{
    public const ROUTE_INDEX = 'ad.center.dgkhoahoc.index';
    public const ROUTE_SHOW = 'ad.center.dgkhoahoc.show';
    public const VIEW_INDEX = 'trungtam.dgkhoahoc.index';
    public const VIEW_SHOW = 'trungtam.dgkhoahoc.show';

    public const PAGE_TITLE = 'Đánh giá khóa học của học viên';
    public const PAGE_SUBTITLE = 'Điểm trung bình và số lượt đánh giá theo từng khóa học';
    public const DETAIL_BUTTON = 'Chi tiết';
    public const BACK_LABEL = 'Danh sách khóa học';
    public const DETAIL_BADGE = 'Đánh giá KH';
    public const DETAIL_EMPTY_TITLE = 'Chưa có đánh giá';
    public const DETAIL_EMPTY_MESSAGE = 'Chưa có học viên đánh giá các lớp thuộc khóa học này.';
    public const LIST_PANEL_TITLE = 'Đánh giá theo học viên';
    public const LIST_PANEL_NOTE = 'Mỗi lượt ghi rõ học viên, điểm, nhận xét, lớp học và chương trình liên quan.';
    public const CLASS_LABEL = 'Lớp học';
    public const PROGRAM_LABEL = 'Chương trình';
    public const LATEST_LABEL = 'Phản hồi gần nhất';
    public const CLASS_COUNT_LABEL = 'lớp có đánh giá';
    public const NO_CODE_LABEL = 'Chưa có mã';
    public const EMPTY_VALUE = '—';
    public const EMPTY_MESSAGE = 'Chưa có khóa học nào.';
    public const EMPTY_FILTER_MESSAGE = 'Không tìm thấy khóa học phù hợp với bộ lọc hiện tại.';
    public const SEARCH_PLACEHOLDER = 'Tìm theo tên khóa học...';
    public const FILTER_LABEL = 'Bộ lọc';
    public const CLEAR_FILTER_LABEL = 'Xóa lọc';
    public const AVG_SCORE_LABEL = 'Điểm TB';
    public const TOTAL_COURSES_LABEL = 'Tổng khóa học';
    public const RATING_COUNT_LABEL = 'lượt đánh giá';
    public const NO_RATING_LABEL = 'Chưa có đánh giá';
    public const DEFAULT_PER_PAGE = 10;
    public const ALLOWED_PER_PAGES = [10, 15, 20, 25, 50];
    public const KEYWORD_MAX_LENGTH = 255;
}
