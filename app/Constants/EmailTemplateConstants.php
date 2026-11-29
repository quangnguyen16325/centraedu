<?php

namespace App\Constants;

class EmailTemplateConstants
{
    public const TABLE = 'table_center_email_templates';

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

    public const LANGUAGE_VI = 'vi';
    public const LANGUAGE_EN = 'en';
    public const LANGUAGE_JA = 'ja';
    public const LANGUAGE_KO = 'ko';
    public const LANGUAGE_ZH = 'zh';

    public const LANGUAGES = [
        self::LANGUAGE_VI,
        self::LANGUAGE_EN,
        self::LANGUAGE_JA,
        self::LANGUAGE_KO,
        self::LANGUAGE_ZH,
    ];

    public const LANGUAGE_LABELS = [
        self::LANGUAGE_VI => 'Tiếng Việt',
        self::LANGUAGE_EN => 'Tiếng Anh',
        self::LANGUAGE_JA => 'Tiếng Nhật',
        self::LANGUAGE_KO => 'Tiếng Hàn',
        self::LANGUAGE_ZH => 'Tiếng Trung',
    ];

    public const CATEGORY_CAMPAIGN = 'campaign';
    public const CATEGORY_SYSTEM = 'system';

    public const CATEGORIES = [
        self::CATEGORY_CAMPAIGN,
        self::CATEGORY_SYSTEM,
    ];

    public const CATEGORY_LABELS = [
        self::CATEGORY_CAMPAIGN => 'Truyền thông',
        self::CATEGORY_SYSTEM => 'Thông báo hệ thống',
    ];

    public const CATEGORY_BADGE_CLASSES = [
        self::CATEGORY_CAMPAIGN => 'email-template-category--campaign',
        self::CATEGORY_SYSTEM => 'email-template-category--system',
    ];

    public const DEFAULT_CAMPAIGN_TEMPLATES = [
        [
            'code' => 'campaign_course_opening_vi',
            'name' => 'Thông báo khai giảng',
            'subject' => 'Thông báo khai giảng khóa học mới',
            'body' => '<h2>Thông báo khai giảng</h2><p>Trung tâm trân trọng thông báo khóa học mới sắp được khai giảng.</p><p>Học viên vui lòng kiểm tra lịch học, phòng học và các tài liệu cần chuẩn bị trên hệ thống trước buổi học đầu tiên.</p><p>Nếu cần hỗ trợ, vui lòng liên hệ Phòng Đào tạo.</p><p>Trân trọng,<br><strong>Phòng Đào tạo</strong></p>',
        ],
        [
            'code' => 'campaign_holiday_schedule_vi',
            'name' => 'Thông báo lịch nghỉ',
            'subject' => 'Thông báo lịch nghỉ và kế hoạch học bù',
            'body' => '<h2>Thông báo lịch nghỉ</h2><p>Trung tâm thông báo lịch nghỉ theo kế hoạch chung.</p><p>Các buổi học trong thời gian nghỉ sẽ được sắp xếp học bù hoặc cập nhật lại trên hệ thống. Học viên vui lòng thường xuyên theo dõi lịch học để chủ động sắp xếp thời gian.</p><p>Trân trọng,<br><strong>Phòng Đào tạo</strong></p>',
        ],
        [
            'code' => 'campaign_schedule_change_vi',
            'name' => 'Thông báo thay đổi lịch học',
            'subject' => 'Thông báo điều chỉnh lịch học',
            'body' => '<h2>Thông báo điều chỉnh lịch học</h2><p>Trung tâm thông báo lịch học có thay đổi so với kế hoạch trước đó.</p><p>Học viên vui lòng kiểm tra thời gian và phòng học mới trên hệ thống, đồng thời có mặt đúng giờ để không ảnh hưởng đến tiến độ học tập.</p><p>Trân trọng,<br><strong>Phòng Đào tạo</strong></p>',
        ],
        [
            'code' => 'campaign_tuition_reminder_vi',
            'name' => 'Nhắc đóng học phí',
            'subject' => 'Nhắc hoàn tất học phí đúng hạn',
            'body' => '<h2>Nhắc hoàn tất học phí</h2><p>Trung tâm xin nhắc học viên hoàn tất học phí trong thời hạn đã thông báo.</p><p>Việc hoàn tất đúng hạn giúp đảm bảo quyền truy cập khóa học và các dịch vụ hỗ trợ không bị gián đoạn. Nếu đã thanh toán, vui lòng bỏ qua email này.</p><p>Trân trọng,<br><strong>Phòng Đào tạo</strong></p>',
        ],
        [
            'code' => 'campaign_exam_schedule_vi',
            'name' => 'Thông báo lịch thi hoặc kiểm tra',
            'subject' => 'Thông báo lịch thi và hướng dẫn chuẩn bị',
            'body' => '<h2>Thông báo lịch thi</h2><p>Trung tâm thông báo lịch thi hoặc kiểm tra đã được cập nhật trên hệ thống.</p><p>Học viên vui lòng kiểm tra thời gian, địa điểm, hình thức thi và chuẩn bị đầy đủ giấy tờ cần thiết. Vui lòng có mặt trước giờ thi theo hướng dẫn.</p><p>Trân trọng,<br><strong>Phòng Đào tạo</strong></p>',
        ],
        [
            'code' => 'campaign_event_invitation_vi',
            'name' => 'Thư mời sự kiện hoặc hội thảo',
            'subject' => 'Thư mời tham gia sự kiện của Trung tâm',
            'body' => '<h2>Thư mời tham gia sự kiện</h2><p>Trung tâm trân trọng kính mời Anh/Chị tham gia sự kiện sắp tới.</p><p>Chương trình là cơ hội để cập nhật thông tin, giao lưu và trao đổi cùng giảng viên và các học viên. Chi tiết thời gian, địa điểm và nội dung chương trình được công bố trên hệ thống.</p><p>Trân trọng,<br><strong>Ban Tổ chức</strong></p>',
        ],
        [
            'code' => 'campaign_course_survey_vi',
            'name' => 'Mời đánh giá khóa học',
            'subject' => 'Mời bạn chia sẻ đánh giá về khóa học',
            'body' => '<h2>Mời đánh giá khóa học</h2><p>Ý kiến của học viên là cơ sở quan trọng để Trung tâm cải thiện chất lượng giảng dạy và dịch vụ hỗ trợ.</p><p>Vui lòng dành ít phút hoàn thành khảo sát khóa học trên hệ thống. Mọi phản hồi sẽ được ghi nhận và sử dụng cho mục đích nâng cao chất lượng.</p><p>Trân trọng cảm ơn,<br><strong>Phòng Đào tạo</strong></p>',
        ],
        [
            'code' => 'campaign_post_course_care_vi',
            'name' => 'Chăm sóc học viên sau khóa học',
            'subject' => 'Cảm ơn bạn đã đồng hành cùng Trung tâm',
            'body' => '<h2>Cảm ơn bạn đã hoàn thành khóa học</h2><p>Trung tâm chân thành cảm ơn bạn đã tin tưởng và đồng hành trong suốt khóa học.</p><p>Chúc bạn tiếp tục duy trì việc học và vận dụng hiệu quả những kiến thức đã đạt được. Đội ngũ hỗ trợ luôn sẵn sàng đồng hành khi bạn cần tư vấn về lộ trình tiếp theo.</p><p>Trân trọng,<br><strong>Phòng Đào tạo</strong></p>',
        ],
        [
            'code' => 'campaign_new_course_vi',
            'name' => 'Giới thiệu khóa học mới',
            'subject' => 'Khám phá khóa học mới tại Trung tâm',
            'body' => '<h2>Khóa học mới dành cho bạn</h2><p>Trung tâm giới thiệu chương trình học mới được xây dựng theo lộ trình thực tế và phù hợp với nhu cầu của học viên.</p><p>Thông tin chi tiết về nội dung, lịch học và chính sách đăng ký đã được cập nhật trên hệ thống. Vui lòng liên hệ bộ phận tư vấn nếu bạn cần hỗ trợ lựa chọn khóa học.</p><p>Trân trọng,<br><strong>Trung tâm Đào tạo</strong></p>',
        ],
        [
            'code' => 'campaign_promotion_vi',
            'name' => 'Thông báo chương trình ưu đãi',
            'subject' => 'Thông báo chương trình ưu đãi dành cho học viên',
            'body' => '<h2>Chương trình ưu đãi dành cho học viên</h2><p>Trung tâm thông báo chương trình ưu đãi đang được áp dụng trong thời gian giới hạn.</p><p>Vui lòng xem điều kiện, thời hạn và phạm vi áp dụng trên hệ thống trước khi đăng ký. Bộ phận tư vấn sẵn sàng hỗ trợ nếu bạn cần thêm thông tin.</p><p>Trân trọng,<br><strong>Trung tâm Đào tạo</strong></p>',
        ],
    ];

    public const NAME_MAX_LENGTH = 255;
    public const SUBJECT_MAX_LENGTH = 255;
    public const CODE_MAX_LENGTH = 100;
    public const SEARCH_MAX_LENGTH = 100;
    public const CODE_FALLBACK_SLUG = 'template';
    public const CREATED_BY_FALLBACK = 'system';
    public const REQUIRED_MARK = '*';
    public const FLASH_LEVEL_KEY = 'flash_level';

    public const PAGE_TITLE = 'Quản lý mẫu Email';
    public const PAGE_SUBTITLE = 'Danh sách các mẫu Email đã tạo trong hệ thống.';
    public const CREATE_PAGE_TITLE = 'Tạo mẫu Email';
    public const CREATE_PAGE_SUBTITLE = 'Nhập thông tin mẫu Email theo ngôn ngữ cần sử dụng.';
    public const EDIT_PAGE_TITLE = 'Chỉnh sửa mẫu Email';
    public const EDIT_PAGE_SUBTITLE = 'Cập nhật thông tin và nội dung mẫu Email.';
    public const EMPTY_MESSAGE = 'Chưa có mẫu Email nào.';
    public const ERROR_MESSAGE = 'Không thể tải danh sách mẫu Email. Vui lòng thử lại.';
    public const SEARCH_PLACEHOLDER = 'Tìm theo tên hoặc tiêu đề...';
    public const FILTER_ALL_STATUS = '-- Tất cả trạng thái --';
    public const FILTER_LABEL = 'Bộ lọc';
    public const LOADING_LABEL = 'Đang tải...';
    public const TOTAL_LABEL = 'Tổng mẫu';
    public const CREATE_BUTTON_LABEL = 'Tạo mẫu mới';
    public const SUBMIT_BUTTON_LABEL = 'Lưu mẫu';
    public const UPDATE_BUTTON_LABEL = 'Cập nhật mẫu';
    public const CANCEL_BUTTON_LABEL = 'Hủy';
    public const FIELD_SUBJECT_LABEL = 'Tiêu đề Email';
    public const FIELD_BODY_LABEL = 'Nội dung Email';

    public const COLUMN_STT = 'STT';
    public const COLUMN_LANGUAGE = 'Ngôn ngữ';
    public const COLUMN_NAME = 'Tên mẫu';
    public const COLUMN_SUBJECT = 'Tiêu đề';
    public const COLUMN_STATUS = 'Trạng thái';
    public const COLUMN_CREATED_AT = 'Thời gian tạo';
    public const COLUMN_UPDATED_AT = 'Thời gian cập nhật';
    public const COLUMN_ACTION = 'Thao tác';

    public const MESSAGE_CREATED = 'Tạo mẫu Email thành công.';
    public const MESSAGE_CREATE_FAILED = 'Không thể tạo mẫu Email. Vui lòng thử lại.';
    public const MESSAGE_UPDATED = 'Cập nhật mẫu Email thành công.';
    public const MESSAGE_UPDATE_FAILED = 'Không thể cập nhật mẫu Email. Vui lòng thử lại.';
    public const MESSAGE_DELETED = 'Xóa mẫu Email thành công.';
    public const MESSAGE_DELETE_FAILED = 'Không thể xóa mẫu Email. Vui lòng thử lại.';
    public const VALIDATION_LANGUAGE_REQUIRED = 'Vui lòng chọn ngôn ngữ.';
    public const VALIDATION_LANGUAGE_IN = 'Ngôn ngữ không hợp lệ.';
    public const VALIDATION_NAME_REQUIRED = 'Vui lòng nhập tên mẫu.';
    public const VALIDATION_NAME_MAX = 'Tên mẫu không được vượt quá :max ký tự.';
    public const VALIDATION_SUBJECT_REQUIRED = 'Vui lòng nhập tiêu đề Email.';
    public const VALIDATION_SUBJECT_MAX = 'Tiêu đề Email không được vượt quá :max ký tự.';
    public const VALIDATION_BODY_REQUIRED = 'Vui lòng nhập nội dung Email.';
    public const VALIDATION_DYNAMIC_FIELDS_NOT_ALLOWED = 'Mẫu Email truyền thông không hỗ trợ biến động dạng {{...}}.';
    public const VALIDATION_CATEGORY_IN = 'Loại mẫu không hợp lệ.';
    public const VALIDATION_UNKNOWN_VARIABLES = 'Mẫu có biến không được hỗ trợ: %s.';
    public const FIELD_CATEGORY_LABEL = 'Loại mẫu';
    public const FILTER_ALL_CATEGORY = '-- Tất cả loại mẫu --';
    public const VARIABLE_PATTERN = '/\{\{\s*([a-zA-Z0-9_]+)\s*\}\}/';
    public const VALIDATION_STATUS_IN = 'Trạng thái không hợp lệ.';

    public const ROUTE_INDEX = 'ad.center.email_template.index';
    public const ROUTE_CREATE = 'ad.center.email_template.create';
    public const ROUTE_STORE = 'ad.center.email_template.store';
    public const ROUTE_SHOW = 'ad.center.email_template.show';
    public const ROUTE_EDIT = 'ad.center.email_template.edit';
    public const ROUTE_UPDATE = 'ad.center.email_template.update';
    public const ROUTE_DESTROY = 'ad.center.email_template.destroy';
    public const ROUTE_UPLOAD_IMAGE = 'ad.center.email_template.upload_image';
    public const ROUTE_SEND = 'ad.center.email_template.send';
    public const VIEW_INDEX = 'trungtam.email_templates.index';
    public const VIEW_CREATE = 'trungtam.email_templates.create';
    public const VIEW_SHOW = 'trungtam.email_templates.show';
}
