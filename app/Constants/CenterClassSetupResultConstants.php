<?php

namespace App\Constants;

class CenterClassSetupResultConstants
{
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_SUCCESS = 'success';
    public const STATUS_FAILED = 'failed';

    public const STATUS_LABELS = [
        self::STATUS_PROCESSING => 'Đang xử lý',
        self::STATUS_SUCCESS => 'Thành công',
        self::STATUS_FAILED => 'Thất bại',
    ];

    public const STATUS_ALERT_CLASSES = [
        self::STATUS_PROCESSING => 'alert-info',
        self::STATUS_SUCCESS => 'alert-success',
        self::STATUS_FAILED => 'alert-danger',
    ];

    public const EXPORT_HEADINGS = [
        'STT',
        'Kết quả',
        'Tên lớp',
        'Mã lớp',
        'Học viên',
        'Giáo viên',
        'Thời gian lớp',
        'Buổi',
        'Ngày học',
        'Bắt đầu',
        'Kết thúc',
        'Loại buổi',
        'Nền tảng/Phòng',
        'Trạng thái lớp',
        'Trạng thái buổi',
        'Số buổi',
        'Ghi chú',
    ];

    public const MAX_ERROR_LENGTH = 1000;
}
