<?php

namespace App\Constants;

class ZoomYouTubeLivestreamConstants
{
    public const STATUS_PREPARING = 'preparing';
    public const STATUS_PENDING = 'pending';
    public const STATUS_STARTING = 'starting';
    public const STATUS_LIVE = 'live';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_DONE = 'done';
    public const STATUS_FAILED = 'failed';
    public const ACTIVE_STATUSES = [
        self::STATUS_PREPARING,
        self::STATUS_PENDING,
        self::STATUS_STARTING,
        self::STATUS_LIVE,
        self::STATUS_PROCESSING,
    ];
    public const YOUTUBE_WATCH_URL = 'https://www.youtube.com/watch?v=';
    public const YOUTUBE_API_BASE_URL = 'https://www.googleapis.com/youtube/v3';
    public const GOOGLE_TOKEN_URL = 'https://oauth2.googleapis.com/token';
    public const POLL_DELAYS_SECONDS = [60, 180, 600, 1800, 3600];
    public const MAX_POLL_ATTEMPTS = 12;
    public const START_CLAIM_TIMEOUT_SECONDS = 90;
    public const PREPARATION_CLAIM_TIMEOUT_SECONDS = 300;
    public const CONFIGURATION_SOURCE_MANUAL = 'manual';
    public const CONFIGURATION_SOURCE_AUTOMATIC = 'automatic';
    public const DEFAULT_PRIVACY_STATUS = 'unlisted';
    public const ALLOWED_PRIVACY_STATUSES = ['private', 'unlisted', 'public'];
    public const STREAM_RESOLUTION = '720p';
    public const STREAM_FRAME_RATE = '30fps';
    public const STREAM_INGESTION_TYPE = 'rtmp';
}
