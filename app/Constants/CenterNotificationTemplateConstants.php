<?php

namespace App\Constants;

class CenterNotificationTemplateConstants
{
    public const TABLE = 'table_center_notification_templates';
    public const SEED_CREATED_BY = 'system:a3124';

    public const NAME_MAX_LENGTH = 150;
    public const TITLE_MAX_LENGTH = 255;
    public const CONTENT_MAX_LENGTH = 5000;

    public const ERROR_BAG = 'notificationTemplate';
    public const FLASH_OPEN_LIST = 'notification_template_open';
    public const FLASH_HIGHLIGHT_ID = 'notification_template_highlight';
    public const REDIRECT_PATH = '/admincp/center/thong-bao';

    public const ROUTE_STORE = 'ad.center.notification.template.store';
    public const ROUTE_UPDATE = 'ad.center.notification.template.update';
    public const ROUTE_DELETE = 'ad.center.notification.template.delete';

    public const MESSAGE_CREATED = 'Đã tạo mẫu thông báo: %s';
    public const MESSAGE_UPDATED = 'Đã cập nhật mẫu thông báo: %s';
    public const MESSAGE_DELETED = 'Đã xóa mẫu thông báo: %s';

    public const VALIDATION_MESSAGES = [
        'template_name.required' => 'Vui lòng nhập tên mẫu.',
        'template_name.max' => 'Tên mẫu không được vượt quá :max ký tự.',
        'template_title.required' => 'Vui lòng nhập tiêu đề.',
        'template_title.max' => 'Tiêu đề không được vượt quá :max ký tự.',
        'template_content.required' => 'Vui lòng nhập nội dung.',
        'template_content.max' => 'Nội dung không được vượt quá :max ký tự.',
        'template_loai.required' => 'Vui lòng chọn loại thông báo.',
        'template_loai.in' => 'Loại thông báo không hợp lệ.',
        'template_default_target.in' => 'Đối tượng nhận mặc định không hợp lệ.',
    ];

    public const EMPTY_TEMPLATE = [
        'id' => '',
        'name' => '— Tự nhập nội dung —',
        'title' => '',
        'content' => '',
        'loai' => CenterNotificationConstants::TYPE_INFO,
        'default_target' => null,
    ];

    public const DEFAULT_TEMPLATES = [
        [
            'name' => 'Lịch thi / kiểm tra',
            'title' => 'Thông báo lịch thi',
            'content' => 'Kính gửi học viên, Trung tâm thông báo lịch thi sắp tới. Vui lòng kiểm tra thời gian, phòng thi và chuẩn bị giấy tờ cần thiết.',
            'loai' => CenterNotificationConstants::TYPE_INFO,
            'default_target' => null,
        ],
        [
            'name' => 'Nhắc lịch học',
            'title' => 'Nhắc lịch học tuần này',
            'content' => 'Nhắc nhở: Lớp học sẽ diễn ra theo lịch đã công bố. Học viên vui lòng điểm danh đúng giờ và chuẩn bị tài liệu học tập.',
            'loai' => CenterNotificationConstants::TYPE_INFO,
            'default_target' => null,
        ],
        [
            'name' => 'Nhắc học phí',
            'title' => 'Nhắc đóng học phí',
            'content' => 'Trung tâm nhắc học viên / phụ huynh hoàn tất học phí trong thời hạn quy định để không bị gián đoạn việc học.',
            'loai' => CenterNotificationConstants::TYPE_WARNING,
            'default_target' => null,
        ],
        [
            'name' => 'Thông báo nghỉ lễ',
            'title' => 'Thông báo lịch nghỉ',
            'content' => 'Trung tâm thông báo lịch nghỉ. Các buổi học trong thời gian nghỉ sẽ được sắp xếp bù hoặc thông báo lại sau.',
            'loai' => CenterNotificationConstants::TYPE_INFO,
            'default_target' => null,
        ],
        [
            'name' => 'Thông báo khẩn',
            'title' => 'Thông báo khẩn cấp',
            'content' => 'Thông báo khẩn từ Trung tâm đào tạo. Vui lòng xem chi tiết và phản hồi sớm nếu cần.',
            'loai' => CenterNotificationConstants::TYPE_URGENT,
            'default_target' => null,
        ],
        [
            'name' => 'Khai giảng khóa mới',
            'title' => 'Thông báo khai giảng khóa học mới',
            'content' => 'Trung tâm khai giảng khóa học mới. Học viên quan tâm vui lòng đăng ký hoặc liên hệ tư vấn để được hỗ trợ.',
            'loai' => CenterNotificationConstants::TYPE_SUCCESS,
            'default_target' => null,
        ],
        [
            'name' => 'Lịch họp',
            'title' => 'Thông báo lịch họp giảng viên',
            'content' => 'Phòng đào tạo kính mời quý Thầy/Cô tham dự buổi họp theo lịch đã thống nhất. Vui lòng sắp xếp thời gian và xác nhận tham dự.',
            'loai' => CenterNotificationConstants::TYPE_INFO,
            'default_target' => CenterNotificationConstants::TARGET_CLASS,
        ],
        [
            'name' => 'Cập nhật giáo trình',
            'title' => 'Thông báo cập nhật giáo trình',
            'content' => 'Phòng đào tạo thông báo có cập nhật giáo trình / tài liệu giảng dạy. Quý Thầy/Cô vui lòng xem nội dung mới và áp dụng theo hướng dẫn.',
            'loai' => CenterNotificationConstants::TYPE_SUCCESS,
            'default_target' => CenterNotificationConstants::TARGET_CLASS,
        ],
    ];
}
