<?php

namespace App\Constants;

class ZoomMeetingConstants
{
    public const CONFIG_PUBLIC_ACCESS = 'zoom_public_access';
    public const APPROVAL_TYPE_AUTOMATIC = 0;
    public const APPROVAL_TYPE_NO_REGISTRATION = 2;
    public const SECURITY_CACHE_PREFIX = 'center_zoom_security:';
    public const SECURITY_CACHE_SECONDS = 3600;
    public const SECURITY_LOCK_SECONDS = 60;
    public const SECURITY_LOCK_WAIT_SECONDS = 5;
    public const DEFAULT_TIMEZONE = 'Asia/Ho_Chi_Minh';
    public const ACTIVE_ENROLLMENT_STATUS = 0;
    public const SESSION_STATUS_PENDING = 'chua_hoc';
    public const SESSION_STATUS_RUNNING = 'dang_hoc';
    public const SESSION_STATUS_COMPLETED = 'da_hoc';
    public const INACTIVE_SESSION_STATUSES = [
        'da_hoc',
        'completed',
        'da_ket_thuc',
        'huy',
        'cancelled',
        'da_huy',
    ];
    public const REGISTRANT_STATUS_PENDING = 'pending';
    public const REGISTRANT_STATUS_ACTIVE = 'active';
    public const REGISTRANT_STATUS_FAILED = 'failed';
    public const REGISTRANT_STATUS_SUPERSEDED = 'superseded';
    public const REGISTRANT_STATUS_CANCEL_FAILED = 'cancel_failed';
    public const REGISTRANT_LOCK_PREFIX = 'center_zoom_registrant:';
    public const REGISTRANT_LOCK_SECONDS = 10;
    public const REGISTRANT_LOCK_WAIT_SECONDS = 5;
    public const LINK_GENERATION_LOCK_PREFIX = 'center_zoom_link:';
    public const LINK_GENERATION_LOCK_SECONDS = 30;
    public const AUTO_RECORDING_CLOUD = 'cloud';
    public const AUTO_RECORDING_NONE = 'none';
    public const WEBHOOK_EVENT_URL_VALIDATION = 'endpoint.url_validation';
    public const WEBHOOK_EVENT_MEETING_STARTED = 'meeting.started';
    public const WEBHOOK_EVENT_PARTICIPANT_JOINED = 'meeting.participant_joined';
    public const WEBHOOK_EVENT_PARTICIPANT_LEFT = 'meeting.participant_left';
    public const WEBHOOK_EVENT_MEETING_ENDED = 'meeting.ended';
    public const WEBHOOK_EVENT_RECORDING_COMPLETED = 'recording.completed';
    public const WEBHOOK_SIGNATURE_HEADER = 'x-zm-signature';
    public const WEBHOOK_TIMESTAMP_HEADER = 'x-zm-request-timestamp';
    public const WEBHOOK_SIGNATURE_PREFIX = 'v0';
    public const WEBHOOK_TIMESTAMP_TOLERANCE_SECONDS = 300;
    public const RECORDING_FILE_STATUS_COMPLETED = 'completed';
    public const RECORDING_FILE_STATUS_PROCESSING = 'processing';
    public const RECORDING_FILE_STATUS_FAILED = 'failed';
    public const RECORDING_FILE_TYPE_MP4 = 'MP4';
    public const RECORDING_PLAYBACK_HOST_SUFFIX = '.zoom.us';
    public const LIVESTREAM_RESOLUTION_720P = '720p';
    public const LIVESTREAM_ACTION_START = 'start';
    public const LIVESTREAM_ACTION_STOP = 'stop';
}
