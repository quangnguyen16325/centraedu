<?php

namespace App\Constants;

class CenterDeviceConstants
{
    public const ATTEMPT_TABLE = 'table_center_exam_attempt';

    public const DEVICE_TYPE = 'device_type';
    public const OS_NAME = 'os_name';
    public const BROWSER_NAME = 'browser_name';
    public const USER_AGENT = 'user_agent';
    public const REPORT_COLUMNS = [self::DEVICE_TYPE, self::OS_NAME, self::BROWSER_NAME];

    public const DEVICE_TYPE_MAX_LENGTH = 20;
    public const OS_NAME_MAX_LENGTH = 30;
    public const BROWSER_NAME_MAX_LENGTH = 30;
    public const USER_AGENT_MAX_LENGTH = 512;

    public const DEVICE_MOBILE = 'mobile';
    public const DEVICE_TABLET = 'tablet';
    public const DEVICE_DESKTOP = 'desktop';
    public const DEVICE_LABELS = [
        self::DEVICE_MOBILE => 'Điện thoại',
        self::DEVICE_TABLET => 'Máy tính bảng',
        self::DEVICE_DESKTOP => 'Máy tính',
    ];

    public const OS_PATTERNS = [
        'iOS' => '/iPhone|iPad|iPod/i',
        'Android' => '/Android/i',
        'Windows' => '/Windows/i',
        'ChromeOS' => '/CrOS/',
        'macOS' => '/Macintosh|Mac OS X/i',
        'Linux' => '/Linux|X11/i',
    ];

    public const IN_APP_BROWSER_PATTERNS = [
        'Zalo' => '/Zalo/i',
        'Messenger' => '/MessengerForiOS|MessengerLiteForiOS|FBAN\/Messenger|FB_IAB\/MESSENGER|Orca-Android/i',
        'Instagram' => '/Instagram/i',
        'TikTok Lite' => '/(?:AppName\/)?(?:musically_go|ultralite)(?:[\/ _;]|$)/i',
        'TikTok' => '/musical_ly|trill_|AppName\/trill(?:[\/ ;]|$)|com\.zhiliaoapp\.musically|BytedanceWebview|TikTok/i',
        'Facebook' => '/FBAN|FBAV|FB_IAB|FBIOS/i',
    ];

    public const BROWSER_PATTERNS = [
        'Cốc Cốc' => '/coc_coc_browser|CocCoc/i',
        'Edge' => '/Edg(?:e|A|iOS)?\//',
        'Opera' => '/OPR\/|OPT\/|OPiOS\/|Opera/',
        'Samsung Internet' => '/SamsungBrowser/i',
        'Firefox' => '/Firefox\/|FxiOS\//',
        'Chrome' => '/CriOS\/|Chrome\/|Chromium\//',
        'Safari' => '/Safari\//',
    ];

    public const OS_OTHER = 'Khác';
    public const BROWSER_OTHER = 'Khác';
    public const BROWSER_OTHER_IN_APP = 'Ứng dụng khác';
    public const UNKNOWN_LABEL = 'Chưa ghi nhận';
}
