<?php

namespace App\Constants;

class CenterClassroomModerationConstants
{
    public const MEDIA_MICROPHONE = 'microphone';
    public const MEDIA_CAMERA = 'camera';
    public const MEDIA_SCREEN_SHARE = 'screen_share';
    public const MEDIA_SCREEN_SHARE_AUDIO = 'screen_share_audio';
    public const PERMISSION_ANNOTATION = 'annotation';
    public const MEDIA_SOURCES = [
        self::MEDIA_MICROPHONE,
        self::MEDIA_CAMERA,
        self::MEDIA_SCREEN_SHARE,
    ];
    public const RESTRICTION_SOURCES = [
        self::MEDIA_MICROPHONE,
        self::MEDIA_CAMERA,
        self::MEDIA_SCREEN_SHARE,
        self::PERMISSION_ANNOTATION,
    ];
    public const NON_MEDIA_RESTRICTION_SOURCES = [
        self::PERMISSION_ANNOTATION,
    ];

    public const ACTION_STOP = 'stop';
    public const ACTION_RESTRICT = 'restrict';
    public const ACTION_KICK = 'kick';
    public const ACTIONS = [
        self::ACTION_STOP,
        self::ACTION_RESTRICT,
        self::ACTION_KICK,
    ];

    public const EVENT_COMMAND = 'moderation_command';
    public const EVENT_STATE_UPDATED = 'moderation_state_updated';
    public const EVENT_SCREEN_SHARE_UPDATED = 'screen_share_updated';
    public const EVENT_LOWER_ALL_HANDS = 'lower_all_hands';
    public const TOPIC = 'classroom_moderation';
    public const SCHEMA_VERSION = 1;
    public const REASON_SCREEN_SHARE_BUSY = 'screen_share_busy';

    public const SCREEN_SHARE_LEASE_SECONDS = 30;
    public const SCREEN_SHARE_HEARTBEAT_SECONDS = 10;
    public const DEFAULT_STUDENT_SCREEN_SHARE_BLOCKED = true;
    public const DEFAULT_STUDENT_ANNOTATION_BLOCKED = true;
    public const MAX_IDENTITY_LENGTH = 150;

    public const RESTRICTION_COLUMNS = [
        self::MEDIA_MICROPHONE => 'microphone_blocked',
        self::MEDIA_CAMERA => 'camera_blocked',
        self::MEDIA_SCREEN_SHARE => 'screen_share_blocked',
        self::PERMISSION_ANNOTATION => 'annotation_blocked',
    ];
    public const RESTRICTION_STATE_KEYS = self::RESTRICTION_COLUMNS;
}
