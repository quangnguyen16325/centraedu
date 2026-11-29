<?php

namespace App\Constants;

class ZoomRecordingModeConstants
{
    public const ZOOM_CLOUD = 'zoom_cloud';
    public const YOUTUBE = 'youtube';
    public const BOTH = 'both';
    public const DISABLED = 'disabled';
    public const DEFAULT = self::BOTH;
    public const VALUES = [
        self::ZOOM_CLOUD,
        self::YOUTUBE,
        self::BOTH,
        self::DISABLED,
    ];
    public const LABELS = [
        self::ZOOM_CLOUD => 'Chỉ Zoom Cloud',
        self::YOUTUBE => 'Chỉ YouTube',
        self::BOTH => 'Zoom Cloud và YouTube',
        self::DISABLED => 'Không tự động ghi hình',
    ];

    /**
     * Check whether a mode records to Zoom Cloud.
     *
     * @param string|null $mode
     *
     * @return bool
     */
    public static function usesZoomCloud(?string $mode): bool
    {
        return in_array($mode ?? self::DEFAULT, [self::ZOOM_CLOUD, self::BOTH], true);
    }

    /**
     * Check whether a mode streams to YouTube.
     *
     * @param string|null $mode
     *
     * @return bool
     */
    public static function usesYouTube(?string $mode): bool
    {
        return in_array($mode ?? self::DEFAULT, [self::YOUTUBE, self::BOTH], true);
    }
}
