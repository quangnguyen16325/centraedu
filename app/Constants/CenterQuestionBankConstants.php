<?php

namespace App\Constants;

class CenterQuestionBankConstants
{
    public const TABLE = 'table_center_question_bank';

    public const SUBJECT_TABLE = 'table_center_monhoc';

    public const CATEGORY_TABLE = 'table_center_category';

    public const LECTURE_TABLE = 'table_center_baigiang';

    public const STATUS_ACTIVE = 'active';

    public const STATUS_DRAFT = 'draft';

    public const STATUS_ARCHIVED = 'archived';

    public const STATUS_DEACTIVE = 'deactive';

    public const STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_ACTIVE,
        self::STATUS_ARCHIVED,
    ];

    public const STATUS_LABELS = [
        self::STATUS_DRAFT => 'Bản nháp',
        self::STATUS_ACTIVE => 'Công khai',
        self::STATUS_ARCHIVED => 'Lưu trữ',
        self::STATUS_DEACTIVE => 'Lưu trữ',
    ];

    public const ACCESS_PUBLIC = 1;

    public const ACCESS_PRIVATE = 0;

    public const ACCESS_VALUES = [
        self::ACCESS_PUBLIC,
        self::ACCESS_PRIVATE,
    ];

    public const ACCESS_LABELS = [
        self::ACCESS_PUBLIC => 'Công khai',
        self::ACCESS_PRIVATE => 'Cá nhân',
    ];

    public const ACCESS_ICONS = [
        self::ACCESS_PUBLIC => '🌐',
        self::ACCESS_PRIVATE => '🔒',
    ];

    public const ACCESS_SHORT_LABELS = [
        self::ACCESS_PUBLIC => 'Công khai',
        self::ACCESS_PRIVATE => 'Nội bộ',
    ];

    public const QUESTION_TYPE_LABELS = [
        'CHON_MOT' => '1 lựa chọn',
        'CHON_NHIEU' => 'Nhiều lựa chọn',
        'DUNG_SAI' => 'Đúng / Sai',
        'NOI' => 'Câu nối',
        'DIEN_KHYET' => 'Điền khuyết',
        'KEO_THA' => 'Kéo thả',
        'KEO_THA_CHU' => 'Sắp xếp',
        'CHON_TU_DROP' => 'Dropdown',
        'VUNG_NONG' => 'Vùng nóng',
        'AUDIO_CHON_TRANH' => 'Audio chọn tranh',
        'DOC_DOAN_TRAC_NGHIEM' => 'Đọc đoạn + TN',
        'TL_NGAN' => 'TL ngắn',
        'TL_DAI' => 'TL dài',
        'DICH_CAU' => 'Dịch câu',
        'DICH_DOAN' => 'Dịch đoạn',
        'VIET_LAI_CAU' => 'Viết lại câu',
        'TAI_FILE' => 'Nộp file',
        'GHI_AM' => 'Ghi âm',
        'CUM_CAU_HOI' => 'Cụm CH',
        'AUDIO_TRAC_NGHIEM' => 'Audio TN',
        'CHON_HINH_ANH' => 'Chọn hình ảnh',
    ];

    public const DIFFICULTY_DE = 'de';
    public const DIFFICULTY_TRUNG_BINH = 'trung_binh';
    public const DIFFICULTY_KHO = 'kho';

    public const DIFFICULTIES = [
        self::DIFFICULTY_DE,
        self::DIFFICULTY_TRUNG_BINH,
        self::DIFFICULTY_KHO,
    ];

    public const DIFFICULTY_LABELS = [
        self::DIFFICULTY_DE => 'Dễ',
        self::DIFFICULTY_TRUNG_BINH => 'Trung bình',
        self::DIFFICULTY_KHO => 'Khó',
    ];

    public const SORT_NEWEST = 'newest';
    public const SORT_OLDEST = 'oldest';
    public const DEFAULT_SORT = self::SORT_NEWEST;

    public const SORT_OPTIONS = [
        ['value' => self::SORT_NEWEST, 'label' => 'Mới nhất'],
        ['value' => self::SORT_OLDEST, 'label' => 'Cũ nhất'],
    ];

    public const SEARCH_MAX_LENGTH = 255;
    public const HOMEWORK_PICKER_PER_PAGE = 30;
    public const HOMEWORK_PICKER_TYPE_ALL = 'all';
    public const HOMEWORK_PICKER_TYPE_GROUP = 'group';
    public const HOMEWORK_PICKER_TYPE_SINGLE = 'single';
    public const HOMEWORK_PICKER_TYPES = [
        self::HOMEWORK_PICKER_TYPE_ALL,
        self::HOMEWORK_PICKER_TYPE_GROUP,
        self::HOMEWORK_PICKER_TYPE_SINGLE,
    ];
    public const FILTER_PARAM_ACCESS = 'is_public';
    public const FILTER_PARAM_SORT = 'sort';

    public const LABEL_IMPORT_FROM_FILE = 'Thêm câu hỏi từ tệp';
    public const LABEL_ADD_QUESTION = 'Thêm câu hỏi mới';
    public const LABEL_ADD_QUESTION_NOW = 'Thêm câu hỏi ngay';
    public const LABEL_DOWNLOAD_TEMPLATE = 'Tải tệp Excel mẫu';
    public const LABEL_SEARCH = 'Tìm kiếm';
    public const LABEL_SEARCH_PLACEHOLDER = 'Nhập từ khóa';
    public const LABEL_QUESTION_TYPE = 'Loại câu hỏi';
    public const LABEL_QUESTION_TYPE_EMPTY = 'Chọn loại câu hỏi';
    public const LABEL_ACCESS_FILTER = 'Trạng thái';
    public const LABEL_SORT = 'Sắp xếp';
    public const LABEL_ADVANCED_FILTER = 'Lọc nâng cao';
    public const LABEL_APPLY_FILTER = 'Lọc';
    public const LABEL_CLEAR_FILTER = 'Xóa lọc';
    public const LABEL_TOTAL_RECORDS_PREFIX = 'Tổng số ';
    public const LABEL_TOTAL_RECORDS_SUFFIX = ' bản ghi';
    public const LABEL_STAT_TOTAL_QUESTIONS = 'Tổng câu hỏi';
    public const LABEL_SUBJECT = 'Môn học';
    public const LABEL_STAT_CATEGORIES = 'Danh mục kho';
    public const LABEL_STAT_DIFFICULTY_GROUPS = 'Mức độ phân loại';
    public const LABEL_CLASSIFY = 'Phân loại';
    public const LABEL_FILTER_GROUP_REFINE = 'Tinh chỉnh';
    public const LABEL_CATEGORY = 'Danh mục';
    public const LABEL_FILTER_DIFFICULTY = 'Độ khó';
    public const LABEL_FILTER_TAG = 'Tag';
    public const LABEL_FILTER_CHAPTER_PLACEHOLDER = 'Chương...';
    public const LABEL_COLUMN_CONTENT = 'Nội dung câu hỏi';
    public const LABEL_COLUMN_TIME = 'Thời gian';
    public const LABEL_COLUMN_TAGS = 'Tags';
    public const LABEL_HAS_EXPLANATION = 'Có giải thích';
    public const LABEL_UNASSIGNED = 'Chưa gán';
    public const LABEL_PREVIEW = 'Xem phân tích';
    public const LABEL_EDIT = 'Sửa câu hỏi';
    public const LABEL_DELETE = 'Xóa';
    public const LABEL_CONFIRM_DELETE = 'Xác nhận xóa câu hỏi này?';
    public const LABEL_PAGINATION_META = 'Hiển thị %d-%d / %d câu hỏi';
    public const LABEL_IMPORT_FAILED = 'Nhập câu hỏi từ Excel chưa thành công';
    public const LABEL_IMPORT_MODAL_TITLE = 'Nhập câu hỏi từ Excel';
    public const LABEL_IMPORT_FILE = 'Tệp Excel / CSV *';
    public const LABEL_IMPORT_DEFAULT_SUBJECT = 'Môn học mặc định';
    public const LABEL_IMPORT_DEFAULT_CATEGORY = 'Danh mục mặc định';
    public const LABEL_IMPORT_DEFAULT_TAG = 'Từ khóa mặc định';
    public const LABEL_IMPORT_NONE = '-- Không gán --';
    public const LABEL_IMPORT_QUICK_CATEGORY_PLACEHOLDER = 'Nhập tên danh mục câu hỏi mới';
    public const LABEL_IMPORT_QUICK_CREATE = 'Tạo nhanh';
    public const LABEL_IMPORT_TAG_PLACEHOLDER = 'VD: toeic, reading, unit-1';
    public const LABEL_IMPORT_SUBMIT = 'Nhập câu hỏi';
    public const LABEL_DOWNLOAD_TEMPLATE_HINT = 'Tải tệp Excel mẫu đúng cấu trúc để nhập dữ liệu câu hỏi';
    public const LABEL_ACTIVE_FILTER_SUBJECT_FALLBACK = 'Môn #';
    public const LABEL_ACTIVE_FILTER_CATEGORY_FALLBACK = 'DM #';
    public const LABEL_ACTIVE_FILTER_CHAPTER_PREFIX = 'Ch. ';
    public const EMPTY_STATE_ICON = '❓';
    public const EMPTY_STATE_TITLE = 'Không có câu hỏi nào';
    public const PAGE_TITLE = 'Ngân hàng Câu hỏi';
    public const PAGE_SUBTITLE = 'Quản lý, phân loại và import câu hỏi trắc nghiệm, tự luận theo chuyên mục & môn học.';

    public const SAVE_ACTION_SAVE = 'save';

    public const SAVE_ACTION_SAVE_AND_CONTINUE = 'save_and_continue';

    public const SAVE_ACTIONS = [
        self::SAVE_ACTION_SAVE,
        self::SAVE_ACTION_SAVE_AND_CONTINUE,
    ];

    public const LABEL_CANCEL = 'Hủy';

    public const LABEL_SAVE = 'Lưu câu hỏi';

    public const LABEL_SAVE_AND_CONTINUE = 'Lưu và thêm câu khác';

    public const LABEL_STATUS = 'Trạng thái câu hỏi';

    public const LABEL_ACCESS = 'Hiển thị câu hỏi';

    public const LABEL_DESCRIPTION = 'Mô tả câu hỏi';

    public const LABEL_UPLOAD_FILE = 'Upload file <8MB';

    public const DESCRIPTION_MAX_LENGTH = 5000;

    public const LIST_PER_PAGE = 20;

    public const SEARCH_LIMIT = 20;

    public const MEDIA_UPLOAD_MAX_BYTES = 8388608;

    public const CATEGORY_TYPE_QUESTION_BANK = 'cauhoi';

    public const CATEGORY_TYPES = [
        'dethi',
        'monhoc',
        'tailieu',
        'baigiang',
        self::CATEGORY_TYPE_QUESTION_BANK,
    ];

    public const INDEX_PATH = CommonConstants::ADMIN_PATH . '/center/ngan-hang-cau-hoi';

    public const STORE_PATH = self::INDEX_PATH . '/them';

    public const UPDATE_PATH_PREFIX = self::INDEX_PATH . '/';

    public const UPDATE_PATH_SUFFIX = '/sua';

    public const DETAILS_PATH_SUFFIX = '/details';

    public const IMPORT_PATH = self::INDEX_PATH . '/import';

    public const DESTROY_PATH_SUFFIX = '/xoa';

    public const INDEX_ROUTE_PATTERN = 'admincp/center/ngan-hang-cau-hoi*';

    public const EXAM_ROUTE_PATTERN = 'admincp/center/thi*';

    public const ROUTE_INDEX = 'ad.center.qbank.index';

    public const ROUTE_IMPORT = 'ad.center.qbank.import';

    public const ROUTE_DOWNLOAD_TEMPLATE = 'download.template';

    public const ROUTE_CATEGORY_QUICK_CREATE = 'ad.center.category.quick_create';

    public const VIEW_INDEX = 'trungtam.questionbank.index';

    public const CKEDITOR_LOCAL_RELATIVE_PATH = 'vendor/unisharp/laravel-ckeditor/ckeditor.js';

    public const CKEDITOR_FALLBACK_URL = 'https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js';

    public const MESSAGE_CREATED = 'Đã thêm câu hỏi';

    public const MESSAGE_UPDATED = 'Đã cập nhật';

    public const MESSAGE_DELETED = 'Đã xóa';

    public const MESSAGE_QUESTION_NOT_FOUND = 'Không tìm thấy câu hỏi';

    public const MESSAGE_INVALID_PAYLOAD = 'Dữ liệu câu hỏi chưa hợp lệ.';

    public const QUESTION_COLUMNS = [
        'id',
        'noi_dung',
        'content_translations_json',
        'loai',
        'do_kho',
        'dap_an_a',
        'dap_an_b',
        'dap_an_c',
        'dap_an_d',
        'dap_an_dung',
        'giai_thich',
        'monhoc_id',
        'category_id',
        'chuong',
        'tag',
        'pairs_json',
        'options_json',
        'parent_id',
        'trang_thai',
        'is_public',
        'access_scope',
        'media_file',
        'file_dinh_kem',
        'mo_ta',
        'created_by',
        'created_at',
        'updated_at',
    ];

    public const SUBJECT_OPTION_COLUMNS = [
        'id',
        'ten_monhoc',
    ];

    public const CATEGORY_OPTION_COLUMNS = [
        'id',
        'ten',
        'loai',
        'thu_tu',
        'is_active',
    ];

    public const AUDIO_LECTURE_OPTION_COLUMNS = [
        'id',
        'ten',
        'url',
        'file_path',
        'loai',
    ];

    public const MESSAGE_INVALID_STATUS = 'Trạng thái câu hỏi không hợp lệ.';

    public const MESSAGE_INVALID_ACCESS = 'Quyền truy cập câu hỏi không hợp lệ.';

    public const MESSAGE_INVALID_DESCRIPTION = 'Mô tả câu hỏi vượt quá độ dài cho phép.';

    public const MESSAGE_INVALID_SAVE_ACTION = 'Hành động lưu không hợp lệ.';

    public const MESSAGE_INVALID_IMPORT = 'Tệp nhập câu hỏi chưa hợp lệ.';

    public const MESSAGE_IMPORT_SUCCESS_PREFIX = 'Đã nhập ';

    public const MESSAGE_IMPORT_SUCCESS_SUFFIX = ' câu hỏi.';

    public const MESSAGE_SAVE_CONTINUE_LOADING = 'Đang lưu...';

    public const MESSAGE_SAVE_CONTINUE_FAILED = 'Không thể lưu câu hỏi.';

    /**
     * Build shared question bank form labels and option values.
     *
     * @return array
     */
    public static function formConfig(): array
    {
        return [
            'statuses' => self::STATUSES,
            'status_labels' => self::STATUS_LABELS,
            'default_status' => self::STATUS_DRAFT,
            'access_values' => self::ACCESS_VALUES,
            'access_labels' => self::ACCESS_LABELS,
            'access_icons' => self::ACCESS_ICONS,
            'default_access' => self::ACCESS_PUBLIC,
            'label_status' => self::LABEL_STATUS,
            'label_access' => self::LABEL_ACCESS,
            'label_description' => self::LABEL_DESCRIPTION,
            'label_upload_file' => self::LABEL_UPLOAD_FILE,
            'label_cancel' => self::LABEL_CANCEL,
            'label_save' => self::LABEL_SAVE,
            'label_save_and_continue' => self::LABEL_SAVE_AND_CONTINUE,
            'save_action_save' => self::SAVE_ACTION_SAVE,
            'save_action_save_and_continue' => self::SAVE_ACTION_SAVE_AND_CONTINUE,
            'store_path' => self::STORE_PATH,
            'update_path_prefix' => self::UPDATE_PATH_PREFIX,
            'update_path_suffix' => self::UPDATE_PATH_SUFFIX,
            'details_path_suffix' => self::DETAILS_PATH_SUFFIX,
            'index_path' => self::INDEX_PATH,
            'import_path' => self::IMPORT_PATH,
            'destroy_path_suffix' => self::DESTROY_PATH_SUFFIX,
            'media_upload_max_bytes' => self::MEDIA_UPLOAD_MAX_BYTES,
            'ckeditor_local_relative_path' => self::CKEDITOR_LOCAL_RELATIVE_PATH,
            'ckeditor_fallback_url' => self::CKEDITOR_FALLBACK_URL,
            'message_created' => self::MESSAGE_CREATED,
            'message_save_continue_loading' => self::MESSAGE_SAVE_CONTINUE_LOADING,
            'message_save_continue_failed' => self::MESSAGE_SAVE_CONTINUE_FAILED,
        ];
    }
}
