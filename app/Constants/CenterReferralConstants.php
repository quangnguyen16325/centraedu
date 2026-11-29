<?php

namespace App\Constants;

class CenterReferralConstants
{
    public const UTM_SOURCE = 'utm_source';
    public const UTM_MEDIUM = 'utm_medium';
    public const UTM_CAMPAIGN = 'utm_campaign';
    public const UTM_LANDING_URL = 'utm_landing_url';
    public const UTM_COOKIE = 'edura_lead_utm';
    public const UTM_COOKIE_MINUTES = 60 * 24 * 30;
    public const UTM_SOURCE_MAX_LENGTH = 191;
    public const UTM_MEDIUM_MAX_LENGTH = 500;
    public const UTM_CAMPAIGN_MAX_LENGTH = 191;
    public const UTM_LANDING_URL_MAX_LENGTH = 2048;

    public const ATTRIBUTION_ALL = 'all';
    public const ATTRIBUTION_UTM = 'utm';
    public const ATTRIBUTION_DIRECT = 'direct';
    public const ATTRIBUTION_OPTIONS = [
        self::ATTRIBUTION_ALL => 'Tất cả nguồn',
        self::ATTRIBUTION_UTM => 'Có UTM',
        self::ATTRIBUTION_DIRECT => 'Không có UTM',
    ];

    public const COUNT_PEOPLE = 'people';
    public const COUNT_ATTEMPTS = 'attempts';
    public const COUNT_MODES = [self::COUNT_PEOPLE => 'Người tham gia', self::COUNT_ATTEMPTS => 'Lượt thi'];
    public const COMPLETION_ALL = 'all';
    public const COMPLETION_DONE = 'completed';
    public const COMPLETION_INCOMPLETE = 'incomplete';
    public const COMPLETION_OPTIONS = [self::COMPLETION_ALL => 'Tất cả', self::COMPLETION_DONE => 'Đã hoàn thành', self::COMPLETION_INCOMPLETE => 'Chưa hoàn thành'];

    public const DEFAULT_PER_PAGE = 20;
    public const PER_PAGE_OPTIONS = [20, 50, 100];

    public const TAB_LEADS = 'leads';
    public const TAB_REPORT = 'report';
    public const TAB_LINKS = 'links';
    public const LINK_TABLE = 'table_center_referral_links';
    public const LINK_IMPORT_LIMIT = 200;
    public const REPORT_BATCH_SIZE = 100;
    public const TRACKING_QUICK_LIMIT = 8;
    public const TRACKING_SELECTION_LIMIT = 50;
    public const REPORT_DIMENSIONS = [
        'utm_source' => 'UTM Source',
        'utm_medium' => 'UTM Medium',
        'utm_campaign' => 'Mã khóa (UTM Campaign)',
        'round' => 'Đợt thi',
        CenterDeviceConstants::DEVICE_TYPE => 'Thiết bị',
        CenterDeviceConstants::OS_NAME => 'Hệ điều hành',
        CenterDeviceConstants::BROWSER_NAME => 'Trình duyệt',
    ];
    public const REPORT_METRICS = [
        'participants' => ['label' => 'Tham gia thi', 'icon' => 'fa-users', 'type' => 'info'],
        'completed' => ['label' => 'Hoàn thành', 'icon' => 'fa-check-square-o', 'type' => 'purple'],
        'incomplete' => ['label' => 'Chưa hoàn thành', 'icon' => 'fa-pencil', 'type' => 'muted'],
        'passed' => ['label' => 'Đỗ', 'icon' => 'fa-trophy', 'type' => 'success'],
        'failed' => ['label' => 'Chưa đỗ', 'icon' => 'fa-repeat', 'type' => 'danger'],
        'pending' => ['label' => 'Chờ kết quả', 'icon' => 'fa-hourglass-half', 'type' => 'warning'],
    ];
}
