<?php

namespace App\Constants;

class SupportRequestConstants
{
    public const TABLE = 'table_center_support_requests';
    public const ROLE_STUDENT = 'student';

    public const SOURCE_CHANNELS = [
        'website' => 'Website',
        'zalo' => 'Zalo',
        'email' => 'Email',
        'phone' => 'Điện thoại',
        'other' => 'Khác',
    ];

    public const LIST_PER_PAGE = 10;

    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_RESOLVED = 'resolved';
    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_PROCESSING,
        self::STATUS_RESOLVED,
        self::STATUS_REJECTED,
    ];

    public const STATUS_LABELS = [
        self::STATUS_PENDING => 'Chờ xử lý',
        self::STATUS_PROCESSING => 'Đang xử lý',
        self::STATUS_RESOLVED => 'Đã xử lý',
        self::STATUS_REJECTED => 'Không xử lý',
    ];

    public const STATUS_BADGE_CLASSES = [
        self::STATUS_PENDING => 'badge-status-pending',
        self::STATUS_PROCESSING => 'badge-status-processing',
        self::STATUS_RESOLVED => 'badge-status-resolved',
        self::STATUS_REJECTED => 'badge-status-rejected',
    ];

    public const PRIORITY_LOW = 'low';
    public const PRIORITY_MEDIUM = 'medium';
    public const PRIORITY_HIGH = 'high';
    public const PRIORITY_URGENT = 'urgent';

    public const PRIORITIES = [
        self::PRIORITY_LOW,
        self::PRIORITY_MEDIUM,
        self::PRIORITY_HIGH,
        self::PRIORITY_URGENT,
    ];

    public const PRIORITY_LABELS = [
        self::PRIORITY_LOW => 'Thấp',
        self::PRIORITY_MEDIUM => 'Trung bình',
        self::PRIORITY_HIGH => 'Cao',
        self::PRIORITY_URGENT => 'Khẩn cấp',
    ];

    public const PRIORITY_BADGE_CLASSES = [
        self::PRIORITY_LOW => 'badge-priority-low',
        self::PRIORITY_MEDIUM => 'badge-priority-medium',
        self::PRIORITY_HIGH => 'badge-priority-high',
        self::PRIORITY_URGENT => 'badge-priority-urgent',
    ];

    public const CATEGORY_TECHNICAL = 'ky_thuat';
    public const CATEGORY_ACCOUNT = 'tai_khoan';
    public const CATEGORY_SCHEDULE = 'lich_hoc';
    public const CATEGORY_TUITION = 'hoc_phi';
    public const CATEGORY_FEATURE_REQUEST = 'tinh_nang_moi';
    public const CATEGORY_OTHER = 'khac';

    public const CATEGORIES = [
        self::CATEGORY_TECHNICAL => 'Hỗ trợ Kỹ thuật / LMS',
        self::CATEGORY_ACCOUNT => 'Tài khoản & Đăng nhập',
        self::CATEGORY_SCHEDULE => 'Lịch học & Lớp học',
        self::CATEGORY_TUITION => 'Học phí & Giao dịch',
        self::CATEGORY_FEATURE_REQUEST => 'Thêm tính năng mới',
        self::CATEGORY_OTHER => 'Vấn đề khác',
    ];

    public const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    public const MAX_FILE_SIZE_KB = 10240;
}
