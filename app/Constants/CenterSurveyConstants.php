<?php

namespace App\Constants;

class CenterSurveyConstants
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_CLOSED = 'closed';
    public const STATUS_DRAFT = 'draft';
    public const STATUS_UNKNOWN_LABEL = 'Chưa xác định';

    public const STATUS_LABELS = [
        self::STATUS_ACTIVE => 'Đang hoạt động',
        self::STATUS_CLOSED => 'Đã đóng',
        self::STATUS_DRAFT => 'Bản nháp',
    ];

    public const DEFAULT_PER_PAGE = 15;
    public const ALLOWED_PER_PAGES = [10, 15, 20, 25, 50];

    public const STYLE_GOOGLE_FORM = 'google_form';
    public const STYLE_PHIEU_DIEN = 'phieu_dien';
    public const DEFAULT_STYLE = self::STYLE_GOOGLE_FORM;

    public const STYLE_LABELS = [
        self::STYLE_GOOGLE_FORM => 'Google Form Style',
        self::STYLE_PHIEU_DIEN => 'Phiếu điền (BM.06.01.ĐT)',
    ];
}
