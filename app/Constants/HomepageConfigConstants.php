<?php

namespace App\Constants;

class HomepageConfigConstants
{
    public const SETTINGS_GROUP = 'homepage';

    public const KEY_BANNER_TITLE = 'homepage.banner_title';

    public const KEY_BANNER_DESCRIPTION = 'homepage.banner_description';

    public const KEY_BANNER_BADGE_TEXT = 'homepage.banner_badge_text';

    public const KEY_BANNER_SEARCH_PLACEHOLDER = 'homepage.banner_search_placeholder';

    public const KEY_BANNER_PRIMARY_CTA = 'homepage.banner_primary_cta';

    public const KEY_BANNER_SECONDARY_CTA = 'homepage.banner_secondary_cta';

    public const KEY_COURSES_TITLE = 'homepage.courses_title';

    public const KEY_COURSES_SUBTITLE = 'homepage.courses_subtitle';

    public const KEY_COURSES_VIEW_ALL_LABEL = 'homepage.courses_view_all_label';

    public const KEY_COURSES_LIMIT = 'homepage.courses_limit';

    public const KEY_COURSES_IDS = 'homepage.courses_ids';

    public const KEY_FREE_COURSES_TITLE = 'homepage.free_courses_title';

    public const KEY_FREE_COURSES_SUBTITLE = 'homepage.free_courses_subtitle';

    public const KEY_FREE_COURSES_LIMIT = 'homepage.free_courses_limit';

    public const KEY_FREE_COURSES_IDS = 'homepage.free_courses_ids';

    public const KEY_FREE_REGISTER_TITLE = 'homepage.free_register_title';

    public const KEY_FREE_REGISTER_DESCRIPTION = 'homepage.free_register_description';

    public const KEY_FREE_REGISTER_BUTTON_LABEL = 'homepage.free_register_button_label';

    public const KEY_FREE_REGISTER_ENABLED = 'homepage.free_register_enabled';

    public const KEY_PARTNERS_TITLE = 'homepage.partners_title';

    public const KEY_PARTNERS_SUBTITLE = 'homepage.partners_subtitle';

    public const KEY_PARTNERS_ENABLED = 'homepage.partners_enabled';

    public const KEY_PARTNERS_ITEMS = 'homepage.partners_items';

    public const DEFAULT_BANNER_TITLE = 'Tích lũy kiến thức cùng Edura';

    public const DEFAULT_BANNER_DESCRIPTION = 'Học mọi lúc, mọi nơi cùng Edura. Hãy để chúng tôi đồng hành cùng bạn trên hành trình phát triển bản thân.';

    public const DEFAULT_BANNER_BADGE_TEXT = '{classes} lớp đang hoạt động';

    public const DEFAULT_BANNER_SEARCH_PLACEHOLDER = 'Bạn muốn học gì?';

    public const DEFAULT_BANNER_PRIMARY_CTA = 'Khám phá khóa học';

    public const DEFAULT_BANNER_SECONDARY_CTA = 'Đăng ký miễn phí';

    public const DEFAULT_COURSES_TITLE = 'Khóa học đang mở đăng ký';

    public const DEFAULT_COURSES_SUBTITLE = 'Đăng ký ngay để được ưu đãi tốt nhất';

    public const DEFAULT_COURSES_VIEW_ALL_LABEL = 'Xem tất cả';

    public const DEFAULT_COURSES_LIMIT = '8';

    public const DEFAULT_COURSES_IDS = '[]';

    public const DEFAULT_FREE_COURSES_LIMIT = '4';

    public const DEFAULT_FREE_COURSES_IDS = '[]';

    public const DEFAULT_FREE_REGISTER_TITLE = 'Sẵn sàng bắt đầu?';

    public const DEFAULT_FREE_REGISTER_DESCRIPTION = 'Tạo tài khoản miễn phí chỉ trong 30 giây. Nhận ngay quyền truy cập vào các khóa học miễn phí.';

    public const DEFAULT_FREE_REGISTER_BUTTON_LABEL = 'Đăng ký ngay';

    public const DEFAULT_FREE_REGISTER_ENABLED = '1';

    public const DEFAULT_PARTNERS_TITLE = 'Đối tác của chúng tôi';

    public const DEFAULT_PARTNERS_SUBTITLE = 'Đồng hành cùng các tổ chức uy tín';

    public const DEFAULT_PARTNERS_ENABLED = '1';

    public const DEFAULT_PARTNERS_ITEMS = '[]';

    public const ENABLED_YES = '1';

    public const ENABLED_NO = '0';

    public const ENABLED_VALUES = [
        self::ENABLED_YES,
        self::ENABLED_NO,
    ];

    public const ENABLED_LABELS = [
        self::ENABLED_YES => 'Hiển thị',
        self::ENABLED_NO => 'Ẩn',
    ];

    public const COURSES_LIMIT_MIN = 1;

    public const COURSES_LIMIT_MAX = 24;

    public const COURSE_ACTIVE_STATUSES = [
        'active',
        'dang_dien_ra',
        'sap_mo',
    ];

    public const COURSE_STATUS_LABELS = [
        'active' => 'Hoạt động',
        'dang_dien_ra' => 'Đang diễn ra',
        'sap_mo' => 'Sắp mở',
    ];

    public const PARTNERS_MAX_ITEMS = 20;

    public const IMAGE_MAX_KB = 5120;

    public const IMAGE_MIMES = 'jpeg,png,jpg,gif,webp,svg';

    public const TITLE_MAX_LENGTH = 255;

    public const DESCRIPTION_MAX_LENGTH = 2000;

    public const LABEL_MAX_LENGTH = 100;

    public const URL_MAX_LENGTH = 500;

    public const PARTNER_NAME_MAX_LENGTH = 255;

    public const PARTNER_DESCRIPTION_MAX_LENGTH = 1000;

    public const UPLOAD_DIRECTORY = 'homepage';

    public const DEFAULT_LOGO_PATH = 'images/logo_site.png';

    public const PAGE_TITLE = 'Cấu hình nội dung trang chủ';

    public const PAGE_SUBTITLE = 'Quản lý Banner, khóa học, đăng ký miễn phí và đối tác hiển thị trên trang chủ website.';

    public const SECTION_BANNER = 'banner';

    public const SECTION_FREE_COURSES = 'free_courses';

    public const SECTION_COURSES = 'courses';

    public const SECTION_FREE_REGISTER = 'free_register';

    public const SECTION_PARTNERS = 'partners';

    public const SECTION_PARTNER_INFO = 'partner_info';

    public const SECTION_LABELS = [
        self::SECTION_BANNER => 'Banner',
        self::SECTION_FREE_COURSES => 'Khóa học miễn phí',
        self::SECTION_COURSES => 'Khóa học (card)',
        self::SECTION_FREE_REGISTER => 'Đăng ký miễn phí',
        self::SECTION_PARTNERS => 'Đối tác',
        self::SECTION_PARTNER_INFO => 'Thông tin đối tác',
    ];

    public const LABEL_BANNER_TITLE = 'Tiêu đề Banner';

    public const LABEL_BANNER_DESCRIPTION = 'Mô tả Banner';

    public const LABEL_BANNER_BADGE_TEXT = 'Nhãn badge Banner';

    public const LABEL_BANNER_SEARCH_PLACEHOLDER = 'Placeholder ô tìm kiếm';

    public const LABEL_BANNER_PRIMARY_CTA = 'Nút CTA chính';

    public const LABEL_BANNER_SECONDARY_CTA = 'Nút CTA phụ';

    public const LABEL_COURSES_TITLE = 'Tiêu đề khu vực khóa học';

    public const LABEL_COURSES_SUBTITLE = 'Mô tả khu vực khóa học';

    public const LABEL_COURSES_VIEW_ALL_LABEL = 'Nhãn liên kết xem tất cả';

    public const LABEL_COURSES_LIMIT = 'Số khóa học tối đa (tự động)';

    public const LABEL_COURSES_IDS = 'Khóa học hiển thị';

    public const LABEL_FREE_COURSES_TITLE = 'Tiêu đề khu vực khóa học miễn phí';

    public const LABEL_FREE_COURSES_SUBTITLE = 'Mô tả khu vực khóa học miễn phí';

    public const LABEL_FREE_COURSES_LIMIT = 'Số khóa miễn phí tối đa (tự động)';

    public const LABEL_FREE_COURSES_IDS = 'Khóa học miễn phí hiển thị';

    public const LABEL_FREE_REGISTER_TITLE = 'Tiêu đề đăng ký miễn phí';

    public const LABEL_FREE_REGISTER_DESCRIPTION = 'Mô tả đăng ký miễn phí';

    public const LABEL_FREE_REGISTER_BUTTON_LABEL = 'Nhãn nút đăng ký';

    public const LABEL_FREE_REGISTER_ENABLED = 'Hiển thị khu vực đăng ký miễn phí';

    public const LABEL_PARTNERS_TITLE = 'Tiêu đề khu vực đối tác';

    public const LABEL_PARTNERS_SUBTITLE = 'Mô tả khu vực đối tác';

    public const LABEL_PARTNERS_ENABLED = 'Hiển thị khu vực đối tác';

    public const LABEL_PARTNER_NAME = 'Tên đối tác';

    public const LABEL_PARTNER_LOGO = 'Logo đối tác';

    public const LABEL_PARTNER_URL = 'Website đối tác';

    public const LABEL_PARTNER_DESCRIPTION = 'Thông tin đối tác';

    public const HINT_BANNER_BADGE = 'Nội dung này được hệ thống tự động cập nhật theo số lớp đang hoạt động.';

    public const HINT_COURSES_IDS = 'Chỉ hiện khóa đang hoạt động / sắp mở. Tick đúng khóa cần hiện trên trang chủ. Để trống để hệ thống tự chọn.';

    public const HINT_COURSES_LIMIT = 'Chỉ dùng khi không tick khóa học nào: số card tối đa hệ thống tự lấy.';

    public const HINT_FREE_COURSES_IDS = 'Chỉ liệt kê khóa miễn phí đang hoạt động / sắp mở. Tick khóa cần hiện. Để trống để hệ thống tự chọn.';

    public const HINT_FREE_COURSES_LIMIT = 'Chỉ dùng khi không tick khóa miễn phí nào: số card tối đa hệ thống tự lấy.';

    public const HINT_PARTNER_LOGO = 'Bắt buộc khi thêm đối tác. Hỗ trợ JPG, PNG, WEBP, SVG (tối đa 5MB).';

    public const HINT_PARTNERS = 'Không bắt buộc phải có đối tác. Khi thêm, cần nhập Tên đối tác và Logo. Website và thông tin có thể để trống.';

    public const FILE_CHOOSE_LABEL = 'Chọn tệp';

    public const FILE_EMPTY_LABEL = 'Chưa chọn tệp';

    public const FILE_HAS_LOGO_LABEL = 'Đã có logo';

    public const COURSE_SEARCH_PLACEHOLDER = 'Tìm nhanh khóa học...';

    public const COURSE_SEARCH_EMPTY_MESSAGE = 'Không tìm thấy khóa học phù hợp.';

    public const IMAGE_ACCEPT = '.jpeg,.jpg,.png,.gif,.webp,.svg,image/*';

    public const MESSAGE_UPLOAD_FAILED = 'Không thể đọc file logo đối tác.';

    public const BUTTON_SAVE = 'Lưu cấu hình trang chủ';

    public const BUTTON_ADD_PARTNER = '+ Thêm đối tác';

    public const BUTTON_REMOVE_PARTNER = 'Xóa';

    public const CONFIRM_REMOVE_PARTNER_TITLE = 'Xác nhận xóa đối tác';

    public const CONFIRM_REMOVE_PARTNER_MESSAGE = 'Bạn có chắc chắn muốn xóa đối tác này? Hành động này không thể hoàn tác.';

    public const CONFIRM_REMOVE_PARTNER_MESSAGE_NAMED = 'Bạn có chắc chắn muốn xóa đối tác “:name”? Hành động này không thể hoàn tác.';

    public const CONFIRM_REMOVE_PARTNER_BUTTON = 'Xóa đối tác';

    public const EMPTY_PARTNERS = 'Chưa có đối tác nào. Hãy thêm thông tin đối tác bên dưới.';

    public const EMPTY_COURSES_OPTION = '-- Chọn khóa học --';

    public const MESSAGE_UPDATED = 'Cập nhật cấu hình trang chủ thành công!';

    public const MESSAGE_UPDATE_FAILED = 'Có lỗi xảy ra khi cập nhật cấu hình trang chủ.';

    public const VALIDATION_BANNER_TITLE_REQUIRED = 'Vui lòng nhập tiêu đề Banner.';

    public const VALIDATION_BANNER_TITLE_MAX = 'Tiêu đề Banner không được vượt quá :max ký tự.';

    public const VALIDATION_BANNER_DESCRIPTION_MAX = 'Mô tả Banner không được vượt quá :max ký tự.';

    public const VALIDATION_BANNER_BADGE_MAX = 'Nhãn badge không được vượt quá :max ký tự.';

    public const VALIDATION_BANNER_SEARCH_MAX = 'Placeholder tìm kiếm không được vượt quá :max ký tự.';

    public const VALIDATION_BANNER_PRIMARY_CTA_MAX = 'Nút CTA chính không được vượt quá :max ký tự.';

    public const VALIDATION_BANNER_SECONDARY_CTA_MAX = 'Nút CTA phụ không được vượt quá :max ký tự.';

    public const VALIDATION_COURSES_TITLE_REQUIRED = 'Vui lòng nhập tiêu đề khu vực khóa học.';

    public const VALIDATION_COURSES_TITLE_MAX = 'Tiêu đề khóa học không được vượt quá :max ký tự.';

    public const VALIDATION_COURSES_SUBTITLE_MAX = 'Mô tả khóa học không được vượt quá :max ký tự.';

    public const VALIDATION_COURSES_VIEW_ALL_MAX = 'Nhãn xem tất cả không được vượt quá :max ký tự.';

    public const VALIDATION_COURSES_LIMIT_REQUIRED = 'Vui lòng nhập số khóa học tối đa.';

    public const VALIDATION_COURSES_LIMIT_INTEGER = 'Số khóa học tối đa phải là số nguyên.';

    public const VALIDATION_COURSES_LIMIT_BETWEEN = 'Số khóa học tối đa phải từ :min đến :max.';

    public const VALIDATION_COURSES_IDS_ARRAY = 'Danh sách khóa học không hợp lệ.';

    public const VALIDATION_COURSES_IDS_EXISTS = 'Khóa học được chọn không tồn tại.';

    public const VALIDATION_FREE_COURSES_TITLE_REQUIRED = 'Vui lòng nhập tiêu đề khu vực khóa học miễn phí.';

    public const VALIDATION_FREE_COURSES_TITLE_MAX = 'Tiêu đề khóa học miễn phí không được vượt quá :max ký tự.';

    public const VALIDATION_FREE_COURSES_SUBTITLE_MAX = 'Mô tả khóa học miễn phí không được vượt quá :max ký tự.';

    public const VALIDATION_FREE_COURSES_LIMIT_REQUIRED = 'Vui lòng nhập số khóa miễn phí tối đa.';

    public const VALIDATION_FREE_COURSES_LIMIT_INTEGER = 'Số khóa miễn phí tối đa phải là số nguyên.';

    public const VALIDATION_FREE_COURSES_LIMIT_BETWEEN = 'Số khóa miễn phí tối đa phải từ :min đến :max.';

    public const VALIDATION_FREE_COURSES_IDS_ARRAY = 'Danh sách khóa học miễn phí không hợp lệ.';

    public const VALIDATION_FREE_COURSES_IDS_EXISTS = 'Khóa học miễn phí được chọn không hợp lệ.';

    public const VALIDATION_FREE_REGISTER_TITLE_REQUIRED = 'Vui lòng nhập tiêu đề đăng ký miễn phí.';

    public const VALIDATION_FREE_REGISTER_TITLE_MAX = 'Tiêu đề đăng ký miễn phí không được vượt quá :max ký tự.';

    public const VALIDATION_FREE_REGISTER_DESCRIPTION_MAX = 'Mô tả đăng ký miễn phí không được vượt quá :max ký tự.';

    public const VALIDATION_FREE_REGISTER_BUTTON_MAX = 'Nhãn nút đăng ký không được vượt quá :max ký tự.';

    public const VALIDATION_FREE_REGISTER_ENABLED_IN = 'Trạng thái hiển thị đăng ký miễn phí không hợp lệ.';

    public const VALIDATION_PARTNERS_TITLE_REQUIRED = 'Vui lòng nhập tiêu đề khu vực đối tác.';

    public const VALIDATION_PARTNERS_TITLE_MAX = 'Tiêu đề đối tác không được vượt quá :max ký tự.';

    public const VALIDATION_PARTNERS_SUBTITLE_MAX = 'Mô tả đối tác không được vượt quá :max ký tự.';

    public const VALIDATION_PARTNERS_ENABLED_IN = 'Trạng thái hiển thị đối tác không hợp lệ.';

    public const VALIDATION_PARTNERS_MAX = 'Chỉ được cấu hình tối đa :max đối tác.';

    public const VALIDATION_PARTNER_NAME_REQUIRED = 'Vui lòng nhập tên đối tác.';

    public const VALIDATION_PARTNER_NAME_MAX = 'Tên đối tác không được vượt quá :max ký tự.';

    public const VALIDATION_PARTNER_URL_MAX = 'Website đối tác không được vượt quá :max ký tự.';

    public const VALIDATION_PARTNER_URL_FORMAT = 'Website đối tác không đúng định dạng URL.';

    public const VALIDATION_PARTNER_DESCRIPTION_MAX = 'Thông tin đối tác không được vượt quá :max ký tự.';

    public const VALIDATION_PARTNER_LOGO_REQUIRED = 'Vui lòng chọn logo đối tác.';

    public const VALIDATION_PARTNER_LOGO_IMAGE = 'Logo đối tác phải là tập tin hình ảnh.';

    public const VALIDATION_PARTNER_LOGO_MIMES = 'Logo đối tác chỉ chấp nhận: JPEG, PNG, JPG, GIF, WEBP, SVG.';

    public const VALIDATION_PARTNER_LOGO_MAX = 'Dung lượng logo đối tác không được vượt quá 5MB.';

    public const FREE_COURSES_TITLE = 'Khóa học miễn phí';

    public const FREE_COURSES_SUBTITLE = 'Trải nghiệm học thử không giới hạn';

    public const FREE_BADGE_LABEL = 'MIỄN PHÍ';

    public const FREE_PRICE_LABEL = 'Học miễn phí';

    public const FREE_CARD_PRICE_LABEL = 'Miễn phí';

    public const REGISTER_NOW_LABEL = 'Đăng ký ngay';

    public const DATE_TBD_LABEL = 'TBD';

    public const WHY_US_TITLE = 'Tại sao bạn nên học tại {center}?';

    public const WHY_US_SUBTITLE = 'Tham gia các khóa học trên nền tảng uy tín hàng đầu';

    public const STAT_LABEL_COURSES = 'Khóa học';

    public const STAT_LABEL_STUDENTS = 'Học viên';

    public const STAT_LABEL_TEACHERS = 'Giảng viên';

    public const STAT_LABEL_CLASSES = 'Lớp hoạt động';

    public const FEATURE_ONLINE_TITLE = 'Học online';

    public const FEATURE_ONLINE_DESC = 'Học mọi lúc, mọi nơi trên mọi thiết bị. Bài giảng được thiết kế tối ưu cho việc học trực tuyến.';

    public const FEATURE_TEACHER_TITLE = 'Giảng viên chuyên gia';

    public const FEATURE_TEACHER_DESC = 'Tìm người hướng dẫn phù hợp với bạn. Đội ngũ giảng viên giàu kinh nghiệm thực tế.';

    public const FEATURE_CERT_TITLE = 'Chứng chỉ hoàn thành';

    public const FEATURE_CERT_DESC = 'Nhận chứng chỉ khi hoàn thành khóa học. Tìm hiểu về tích biểu gia tạo của bạn.';

    public const ROUTE_URI = 'cau-hinh-trang-chu';

    public const ROUTE_EDIT = 'ad.center.homepage_config.edit';

    public const ROUTE_UPDATE = 'ad.center.homepage_config.update';

    public const VIEW_EDIT = 'trungtam.homepage_config.edit';

    public const MENU_LABEL = 'Cấu hình trang chủ';

    public const FLASH_SUCCESS = 'success';

    public const FLASH_ERROR = 'error';

    public const SETTING_DEFAULTS = [
        self::KEY_BANNER_TITLE => self::DEFAULT_BANNER_TITLE,
        self::KEY_BANNER_DESCRIPTION => self::DEFAULT_BANNER_DESCRIPTION,
        self::KEY_BANNER_BADGE_TEXT => self::DEFAULT_BANNER_BADGE_TEXT,
        self::KEY_BANNER_SEARCH_PLACEHOLDER => self::DEFAULT_BANNER_SEARCH_PLACEHOLDER,
        self::KEY_BANNER_PRIMARY_CTA => self::DEFAULT_BANNER_PRIMARY_CTA,
        self::KEY_BANNER_SECONDARY_CTA => self::DEFAULT_BANNER_SECONDARY_CTA,
        self::KEY_COURSES_TITLE => self::DEFAULT_COURSES_TITLE,
        self::KEY_COURSES_SUBTITLE => self::DEFAULT_COURSES_SUBTITLE,
        self::KEY_COURSES_VIEW_ALL_LABEL => self::DEFAULT_COURSES_VIEW_ALL_LABEL,
        self::KEY_COURSES_LIMIT => self::DEFAULT_COURSES_LIMIT,
        self::KEY_COURSES_IDS => self::DEFAULT_COURSES_IDS,
        self::KEY_FREE_COURSES_TITLE => self::FREE_COURSES_TITLE,
        self::KEY_FREE_COURSES_SUBTITLE => self::FREE_COURSES_SUBTITLE,
        self::KEY_FREE_COURSES_LIMIT => self::DEFAULT_FREE_COURSES_LIMIT,
        self::KEY_FREE_COURSES_IDS => self::DEFAULT_FREE_COURSES_IDS,
        self::KEY_FREE_REGISTER_TITLE => self::DEFAULT_FREE_REGISTER_TITLE,
        self::KEY_FREE_REGISTER_DESCRIPTION => self::DEFAULT_FREE_REGISTER_DESCRIPTION,
        self::KEY_FREE_REGISTER_BUTTON_LABEL => self::DEFAULT_FREE_REGISTER_BUTTON_LABEL,
        self::KEY_FREE_REGISTER_ENABLED => self::DEFAULT_FREE_REGISTER_ENABLED,
        self::KEY_PARTNERS_TITLE => self::DEFAULT_PARTNERS_TITLE,
        self::KEY_PARTNERS_SUBTITLE => self::DEFAULT_PARTNERS_SUBTITLE,
        self::KEY_PARTNERS_ENABLED => self::DEFAULT_PARTNERS_ENABLED,
        self::KEY_PARTNERS_ITEMS => self::DEFAULT_PARTNERS_ITEMS,
    ];
}
