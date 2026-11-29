<?php

namespace App\Constants;

class WebsiteMetaConstants
{
    public const SETTINGS_GROUP = 'website_meta';

    public const KEY_TITLE = 'website_meta.title';
    public const KEY_DESCRIPTION = 'website_meta.description';
    public const KEY_KEYWORDS = 'website_meta.keywords';
    public const KEY_SITE_NAME = 'website_meta.site_name';
    public const KEY_IMAGE = 'website_meta.image';

    public const DEFAULT_TITLE = 'Edura — Tiếng Nhật cho người đi làm';
    public const DEFAULT_DESCRIPTION = 'Nền tảng đào tạo tiếng Nhật trực tuyến dành cho người đi làm.';
    public const DEFAULT_KEYWORDS = 'tiếng Nhật, học tiếng Nhật, Edura, JLPT';
    public const DEFAULT_SITE_NAME = 'Edura';
    public const DEFAULT_IMAGE = '';

    public const SETTING_DEFAULTS = [
        self::KEY_TITLE => self::DEFAULT_TITLE,
        self::KEY_DESCRIPTION => self::DEFAULT_DESCRIPTION,
        self::KEY_KEYWORDS => self::DEFAULT_KEYWORDS,
        self::KEY_SITE_NAME => self::DEFAULT_SITE_NAME,
        self::KEY_IMAGE => self::DEFAULT_IMAGE,
    ];

    public const TITLE_MAX_LENGTH = 120;
    public const DESCRIPTION_MAX_LENGTH = 320;
    public const KEYWORDS_MAX_LENGTH = 255;
    public const SITE_NAME_MAX_LENGTH = 120;
    public const IMAGE_MAX_KB = 5120;

    public const UPLOAD_DIRECTORY = 'website_meta';
    public const IMAGE_ACCEPT = '.jpeg,.jpg,.png,.gif,.webp,image/*';
    public const IMAGE_MIME_TYPES = [
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/webp',
    ];

    public const PAGE_TITLE = 'Quản lý thông tin Meta website';
    public const PAGE_SUBTITLE = 'Cấu hình tiêu đề, mô tả, từ khóa và ảnh dùng cho SEO / chia sẻ liên kết.';

    public const SECTION_BASIC_LABEL = 'Thông tin Meta cơ bản';
    public const SECTION_IMAGE_LABEL = 'Hình ảnh Meta';

    public const LABEL_TITLE = 'Meta Title';
    public const LABEL_DESCRIPTION = 'Meta Description';
    public const LABEL_KEYWORDS = 'Meta Keywords';
    public const LABEL_SITE_NAME = 'Tên website (Open Graph)';
    public const LABEL_IMAGE = 'Meta Image';
    public const BUTTON_REMOVE_IMAGE = 'Xóa';
    public const CONFIRM_REMOVE_IMAGE_TITLE = 'Xác nhận xóa ảnh Meta';
    public const CONFIRM_REMOVE_IMAGE_MESSAGE = 'Bạn có chắc chắn muốn xóa ảnh Meta hiện tại? Hành động này sẽ có hiệu lực sau khi lưu.';
    public const CONFIRM_REMOVE_IMAGE_BUTTON = 'Xóa ảnh';

    public const HINT_TITLE = 'Tiêu đề hiển thị trên tab trình duyệt và khi chia sẻ liên kết.';
    public const HINT_DESCRIPTION = 'Mô tả ngắn (khoảng 150–160 ký tự) phục vụ SEO và chia sẻ mạng xã hội.';
    public const HINT_KEYWORDS = 'Các từ khóa cách nhau bởi dấu phẩy.';
    public const HINT_SITE_NAME = 'Tên thương hiệu hiển thị trong thẻ Open Graph.';
    public const HINT_IMAGE = 'Ảnh khuyến nghị tỷ lệ 1200x630px, tối đa 5MB.';

    public const BUTTON_SAVE = 'Lưu cấu hình Meta';
    public const FILE_CHOOSE_LABEL = 'Chọn tệp';
    public const FILE_EMPTY_LABEL = 'Chưa chọn tệp';
    public const FILE_HAS_IMAGE_LABEL = 'Đã có ảnh';

    public const MESSAGE_UPDATED = 'Cập nhật thông tin Meta thành công!';
    public const MESSAGE_UPDATE_FAILED = 'Không thể cập nhật thông tin Meta. Vui lòng thử lại.';
    public const MESSAGE_UPLOAD_FAILED = 'Không thể tải lên ảnh Meta.';

    public const FLASH_SUCCESS = 'success';
    public const FLASH_ERROR = 'error';

    public const ROUTE_URI = 'thong-tin-meta';
    public const ROUTE_EDIT = 'ad.center.website_meta.edit';
    public const ROUTE_UPDATE = 'ad.center.website_meta.update';
    public const VIEW_EDIT = 'trungtam.website_meta.edit';

    public const MENU_LABEL = 'Thông tin Meta';

    public const OG_TYPE_WEBSITE = 'website';
    public const TWITTER_CARD_LARGE = 'summary_large_image';
    public const TWITTER_CARD_SUMMARY = 'summary';
}
