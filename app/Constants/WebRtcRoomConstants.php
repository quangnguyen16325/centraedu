<?php

namespace App\Constants;

class WebRtcRoomConstants
{
    public const ROLE_ADMIN = 'admin';
    public const ROLE_TEACHER = 'teacher';
    public const ROLE_STUDENT = 'student';

    public const ROOM_STATUS_ACTIVE = 'active';
    public const ROOM_STATUS_ENDED = 'ended';

    public const ROOM_TYPE_LIVEKIT = 'livekit';

    public const TOKEN_SCOPE_PARTICIPANT = 'participant';
    public const TOKEN_SCOPE_RECORDER = 'recorder';

    public const LIFECYCLE_LEAVE = 'leave';
    public const LIFECYCLE_END_ALL = 'end_all';

    public const RECORDER_IDENTITY = 'RECORDER_BOT';
    public const RECORDER_DISPLAY_NAME = 'Hệ thống ghi hình';

    public const MIN_TOKEN_TTL_SECONDS = 300;
    public const MAX_TOKEN_TTL_SECONDS = 21600;
    public const RECORDER_TOKEN_TTL_SECONDS = 300;
    public const DEFAULT_TOKEN_TTL_SECONDS = 3600;
    public const TOKEN_TTL_GRACE_SECONDS = 300;
    public const TOKEN_TTL_NO_REMAINING_SECONDS = 0;

    public const CLOSED_SESSION_STATUSES = [
        CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
        CenterClassSessionConstants::SESSION_STATUS_COMPLETED_LEGACY,
        CenterClassSessionConstants::SESSION_STATUS_ENDED_LEGACY,
        CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
        CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
        CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
    ];

    public const WEBRTC_ROOM_TYPES = [
        MeetingPlatformConstants::WEBRTC,
        self::ROOM_TYPE_LIVEKIT,
    ];

    public const MANAGER_ROLES = [
        self::ROLE_ADMIN,
        self::ROLE_TEACHER,
    ];
}
