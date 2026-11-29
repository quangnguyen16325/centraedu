<?php

namespace App\Constants;

class JitsiClassroomConstants
{
    public const ALLOWED_ROOM_TYPES = [
        MeetingPlatformConstants::WEBRTC,
        MeetingPlatformConstants::JITSI,
        MeetingPlatformConstants::ZOOM,
        MeetingPlatformConstants::BBB,
    ];
    public const SUPPORTED_SESSION_PLATFORMS = [
        MeetingPlatformConstants::WEBRTC,
        MeetingPlatformConstants::JITSI,
        MeetingPlatformConstants::ZOOM,
        MeetingPlatformConstants::BBB,
        MeetingPlatformConstants::GOOGLE_MEET,
        MeetingPlatformConstants::EXTERNAL,
    ];

    public const PERMISSION_MUTE_OTHERS = 'can_mute_others';
    public const PERMISSION_KICK = 'can_kick';
    public const PERMISSION_RECORD = 'can_record';
    public const PERMISSION_LIVESTREAM = 'can_livestream';
    public const PERMISSION_SHARE_SCREEN = 'can_share_screen';
    public const PERMISSION_CHAT = 'can_chat';
    public const PERMISSION_RAISE_HAND = 'can_raise_hand';
    public const PERMISSION_REACTIONS = 'can_use_reactions';
    public const PERMISSION_SET_PASSWORD = 'can_set_password';
    public const PERMISSION_TOGGLE_LOBBY = 'can_toggle_lobby';
    public const PERMISSION_START_VIDEO = 'can_start_video';
    public const PERMISSION_WHITEBOARD = 'can_use_whiteboard';
    public const PERMISSION_BREAKOUT_ROOMS = 'can_use_breakout_rooms';
    public const PERMISSION_SHARE_DOCUMENT = 'can_share_document';
    public const PERMISSION_POLLS = 'can_use_polls';
    public const PERMISSION_ANNOTATE = 'can_annotate';

    public const TEACHER_PERMISSION_DEFAULTS = [
        self::PERMISSION_MUTE_OTHERS => true,
        self::PERMISSION_KICK => true,
        self::PERMISSION_RECORD => false,
        self::PERMISSION_LIVESTREAM => true,
        self::PERMISSION_SHARE_SCREEN => true,
        self::PERMISSION_CHAT => true,
        self::PERMISSION_RAISE_HAND => true,
        self::PERMISSION_REACTIONS => true,
        self::PERMISSION_SET_PASSWORD => true,
        self::PERMISSION_TOGGLE_LOBBY => true,
        self::PERMISSION_START_VIDEO => true,
        self::PERMISSION_WHITEBOARD => true,
        self::PERMISSION_BREAKOUT_ROOMS => true,
        self::PERMISSION_SHARE_DOCUMENT => true,
        self::PERMISSION_POLLS => true,
        self::PERMISSION_ANNOTATE => true,
    ];

    public const STUDENT_PERMISSION_DEFAULTS = [
        self::PERMISSION_MUTE_OTHERS => false,
        self::PERMISSION_KICK => false,
        self::PERMISSION_RECORD => false,
        self::PERMISSION_LIVESTREAM => false,
        self::PERMISSION_SHARE_SCREEN => false,
        self::PERMISSION_CHAT => true,
        self::PERMISSION_RAISE_HAND => true,
        self::PERMISSION_REACTIONS => true,
        self::PERMISSION_SET_PASSWORD => false,
        self::PERMISSION_TOGGLE_LOBBY => false,
        self::PERMISSION_START_VIDEO => true,
        self::PERMISSION_WHITEBOARD => false,
        self::PERMISSION_BREAKOUT_ROOMS => true,
        self::PERMISSION_SHARE_DOCUMENT => false,
        self::PERMISSION_POLLS => true,
        self::PERMISSION_ANNOTATE => false,
    ];

    public const PERMISSION_OPTIONS = [
        self::PERMISSION_MUTE_OTHERS => ['icon' => 'fa-microphone-slash', 'label' => 'Tắt mic người khác'],
        self::PERMISSION_KICK => ['icon' => 'fa-sign-out', 'label' => 'Kick khỏi phòng'],
        self::PERMISSION_RECORD => ['icon' => 'fa-video-camera', 'label' => 'Ghi hình'],
        self::PERMISSION_LIVESTREAM => ['icon' => 'fa-youtube-play', 'label' => 'Livestream YouTube'],
        self::PERMISSION_SHARE_SCREEN => ['icon' => 'fa-desktop', 'label' => 'Chia sẻ màn hình'],
        self::PERMISSION_CHAT => ['icon' => 'fa-comments', 'label' => 'Nhắn tin'],
        self::PERMISSION_RAISE_HAND => ['icon' => 'fa-hand-paper-o', 'label' => 'Giơ tay'],
        self::PERMISSION_REACTIONS => ['icon' => 'fa-smile-o', 'label' => 'Reactions'],
        self::PERMISSION_SET_PASSWORD => ['icon' => 'fa-key', 'label' => 'Đặt mật khẩu'],
        self::PERMISSION_TOGGLE_LOBBY => ['icon' => 'fa-shield', 'label' => 'Phòng chờ'],
        self::PERMISSION_START_VIDEO => ['icon' => 'fa-camera', 'label' => 'Bật camera'],
        self::PERMISSION_WHITEBOARD => ['icon' => 'fa-pencil-square-o', 'label' => 'Bảng trắng'],
        self::PERMISSION_BREAKOUT_ROOMS => ['icon' => 'fa-object-group', 'label' => 'Phòng nhóm (Breakout)'],
        self::PERMISSION_SHARE_DOCUMENT => ['icon' => 'fa-file-powerpoint-o', 'label' => 'Chia sẻ tài liệu/PDF/PPT'],
        self::PERMISSION_POLLS => ['icon' => 'fa-bar-chart', 'label' => 'Thăm dò ý kiến (Poll)'],
        self::PERMISSION_ANNOTATE => ['icon' => 'fa-paint-brush', 'label' => 'Ghi chú trình chiếu'],
    ];

    public const CONFIG_FIELDS = [
        'room_type',
        'zoom_link',
        'max_participants',
        'auto_record',
        'recording_quality',
        'storage_provider',
        'storage_folder',
        'retention_days',
        'enable_chat',
        'enable_screen_share',
        'enable_whiteboard',
        'youtube_stream_key',
        'youtube_rtmp_url',
        'jitsi_teacher_perms',
        'jitsi_student_perms',
    ];
}
