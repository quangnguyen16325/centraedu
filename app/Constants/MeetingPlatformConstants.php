<?php

namespace App\Constants;

class MeetingPlatformConstants
{
    public const WEBRTC = 'webrtc';
    public const ZOOM = 'zoom';
    public const GOOGLE_MEET = 'google_meet';
    public const JITSI = 'jitsi';
    public const BBB = 'bbb';
    public const LINK = 'link';
    public const EXTERNAL = 'external';

    public const SUPPORTED_ONLINE_PLATFORMS = [
        self::WEBRTC,
        self::ZOOM,
        self::GOOGLE_MEET,
        self::JITSI,
        self::BBB,
        self::LINK,
        self::EXTERNAL,
    ];

    public const WORKSPACE_MATERIAL_PLATFORMS = [
        self::WEBRTC,
        self::BBB,
    ];

    public const SESSION_MATERIAL_PLATFORMS = self::SUPPORTED_ONLINE_PLATFORMS;

    public const LABEL_WEBRTC = 'WebRTC';
    public const LABEL_ZOOM = 'Zoom';
    public const LABEL_GOOGLE_MEET = 'Google Meet';
    public const LABEL_JITSI = 'Jitsi Meet';
    public const LABEL_BBB = 'BigBlueButton';
    public const LABEL_LINK = 'Zoom/Meet';
    public const LABEL_EXTERNAL = 'Link ngoài';
    public const LABEL_DEFAULT = 'Trực tuyến';
    public const LABELS = [
        self::WEBRTC => self::LABEL_WEBRTC,
        self::ZOOM => self::LABEL_ZOOM,
        self::GOOGLE_MEET => self::LABEL_GOOGLE_MEET,
        self::JITSI => self::LABEL_JITSI,
        self::BBB => self::LABEL_BBB,
        self::LINK => self::LABEL_LINK,
        self::EXTERNAL => self::LABEL_EXTERNAL,
    ];
}
