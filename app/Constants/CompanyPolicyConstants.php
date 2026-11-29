<?php

namespace App\Constants;

class CompanyPolicyConstants
{
    public const TABLE = 'table_center_company_policies';

    public const STATUS_ACTIVE = 'active';

    public const STATUS_INACTIVE = 'inactive';

    public const STATUSES = [
        self::STATUS_ACTIVE,
        self::STATUS_INACTIVE,
    ];

    public const STATUS_LABELS = [
        self::STATUS_ACTIVE => 'Đang dùng',
        self::STATUS_INACTIVE => 'Ngừng dùng',
    ];

    public const STATUS_BADGE_CLASSES = [
        self::STATUS_ACTIVE => 'rpt-badge-green',
        self::STATUS_INACTIVE => 'rpt-badge-yellow',
    ];

    public const TYPE_TERMS = 'terms';

    public const TYPE_PRIVACY = 'privacy';

    public const TYPE_REFUND = 'refund';

    public const TYPE_COOKIE = 'cookie';

    public const TYPE_OTHER = 'other';

    public const TYPES = [
        self::TYPE_TERMS,
        self::TYPE_PRIVACY,
        self::TYPE_REFUND,
        self::TYPE_COOKIE,
        self::TYPE_OTHER,
    ];

    public const TYPE_LABELS = [
        self::TYPE_TERMS => 'Điều khoản sử dụng',
        self::TYPE_PRIVACY => 'Chính sách bảo mật',
        self::TYPE_REFUND => 'Chính sách hoàn tiền',
        self::TYPE_COOKIE => 'Chính sách cookie',
        self::TYPE_OTHER => 'Khác',
    ];

    public const PAGE_TITLE = 'Điều khoản & Chính sách công ty';

    public const PAGE_SUBTITLE = 'Danh sách các điều khoản và chính sách đã thiết lập trên hệ thống.';

    public const CREATE_PAGE_TITLE = 'Thêm điều khoản / chính sách';

    public const CREATE_PAGE_SUBTITLE = 'Nhập tiêu đề và nội dung điều khoản hoặc chính sách mới.';

    public const EDIT_PAGE_TITLE = 'Cập nhật điều khoản / chính sách';

    public const EDIT_PAGE_SUBTITLE = 'Chỉnh sửa tiêu đề và nội dung điều khoản hoặc chính sách.';

    public const EMPTY_MESSAGE = 'Chưa có điều khoản hoặc chính sách nào.';

    public const ERROR_MESSAGE = 'Không thể tải danh sách điều khoản và chính sách. Vui lòng thử lại.';

    public const SEARCH_PLACEHOLDER = 'Tìm theo tiêu đề...';

    public const FILTER_ALL_STATUS = '-- Tất cả trạng thái --';

    public const FILTER_ALL_TYPE = '-- Tất cả loại --';

    public const FILTER_LABEL = 'Lọc:';

    public const LOADING_LABEL = 'Đang tải...';

    public const SAVING_LABEL = 'Đang lưu...';

    public const TOTAL_LABEL = 'Tổng số';

    public const CREATE_BUTTON_LABEL = 'Thêm mới';

    public const SUBMIT_CREATE_LABEL = 'Lưu';

    public const SUBMIT_UPDATE_LABEL = 'Cập nhật';

    public const CANCEL_BUTTON_LABEL = 'Hủy';

    public const EDIT_BUTTON_LABEL = 'Sửa';

    public const REQUIRED_MARK = '*';

    public const ICON_CREATE = 'fa-plus-circle';

    public const ICON_EDIT = 'fa-pencil';

    public const COLUMN_STT = 'STT';

    public const COLUMN_TITLE = 'Tiêu đề';

    public const COLUMN_CONTENT = 'Nội dung';

    public const COLUMN_TYPE = 'Loại chính sách';

    public const COLUMN_STATUS = 'Trạng thái';

    public const COLUMN_CREATED_AT = 'Thời gian tạo';

    public const COLUMN_UPDATED_AT = 'Thời gian cập nhật';

    public const COLUMN_ACTIONS = 'Thao tác';

    public const MESSAGE_CREATED = 'Tạo điều khoản / chính sách thành công.';

    public const MESSAGE_CREATE_FAILED = 'Không thể tạo điều khoản / chính sách. Vui lòng thử lại.';

    public const MESSAGE_UPDATED = 'Cập nhật điều khoản / chính sách thành công.';

    public const MESSAGE_UPDATE_FAILED = 'Không thể cập nhật điều khoản / chính sách. Vui lòng thử lại.';

    public const MESSAGE_NOT_FOUND = 'Không tìm thấy điều khoản / chính sách.';

    public const VALIDATION_TITLE_REQUIRED = 'Vui lòng nhập tiêu đề.';

    public const VALIDATION_TITLE_MAX = 'Tiêu đề không được vượt quá :max ký tự.';

    public const VALIDATION_CONTENT_REQUIRED = 'Vui lòng nhập nội dung.';

    public const VALIDATION_TYPE_REQUIRED = 'Vui lòng chọn loại chính sách.';

    public const VALIDATION_TYPE_IN = 'Loại chính sách không hợp lệ.';

    public const VALIDATION_STATUS_REQUIRED = 'Vui lòng chọn trạng thái.';

    public const VALIDATION_STATUS_IN = 'Trạng thái không hợp lệ.';

    public const SEARCH_MAX_LENGTH = 100;

    public const TITLE_MAX_LENGTH = 255;

    public const LIST_COLUMNS = [
        'id',
        'title',
        'type',
        'content',
        'status',
        'created_at',
        'updated_at',
    ];

    public const DETAIL_COLUMNS = [
        'id',
        'title',
        'type',
        'content',
        'status',
        'created_by',
        'created_at',
        'updated_at',
    ];

    public const ROUTE_URI = 'dieu-khoan-chinh-sach';

    public const ROUTE_URI_CREATE = self::ROUTE_URI . '/them';

    public const ROUTE_URI_EDIT = self::ROUTE_URI . '/{id}/sua';

    public const ROUTE_URI_DESTROY = self::ROUTE_URI . '/{id}/xoa';

    public const INDEX_PATH = CommonConstants::ADMIN_PATH . '/center/' . self::ROUTE_URI;

    public const ROUTE_INDEX = 'ad.center.company_policy.index';

    public const ROUTE_CREATE = 'ad.center.company_policy.create';

    public const ROUTE_STORE = 'ad.center.company_policy.store';

    public const ROUTE_EDIT = 'ad.center.company_policy.edit';

    public const ROUTE_UPDATE = 'ad.center.company_policy.update';

    public const ROUTE_DESTROY = 'ad.center.company_policy.destroy';

    public const VIEW_INDEX = 'trungtam.company_policies.index';

    public const VIEW_FORM = 'trungtam.company_policies.form';

    public const DELETE_BUTTON_LABEL = 'Xóa';

    public const VIEW_BUTTON_LABEL = 'Xem';

    public const MESSAGE_DELETED = 'Xóa điều khoản / chính sách thành công.';

    public const MESSAGE_DELETE_FAILED = 'Không thể xóa điều khoản / chính sách. Vui lòng thử lại.';

    public const CONFIRM_DELETE_TITLE = 'Xóa điều khoản / chính sách';

    public const CONFIRM_DELETE_MESSAGE = 'Bạn có chắc chắn muốn xóa điều khoản/chính sách này không? Thao tác này không thể hoàn tác.';
}
