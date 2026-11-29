<?php

namespace App\Constants;

class CenterClassroomRecordingConstants
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_LIVE = 'live';
    public const STATUS_RECORDING = 'recording';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_DONE = 'done';
    public const STATUS_FAILED = 'failed';
    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_LIVE,
        self::STATUS_RECORDING,
        self::STATUS_PROCESSING,
        self::STATUS_DONE,
        self::STATUS_FAILED,
    ];
    public const STORAGE_PROVIDER_LOCAL = 'local';
    public const STORAGE_PROVIDER_BOTH = 'both';
    public const STORAGE_PROVIDER_GOOGLE_DRIVE = 'google_drive';
    public const STORAGE_PROVIDER_GOOGLE_DRIVE_EDU = 'google_drive_edu';
    public const STORAGE_PROVIDER_YOUTUBE = 'youtube';
    public const STORAGE_PROVIDERS = [
        self::STORAGE_PROVIDER_LOCAL,
        self::STORAGE_PROVIDER_BOTH,
        self::STORAGE_PROVIDER_GOOGLE_DRIVE,
        self::STORAGE_PROVIDER_GOOGLE_DRIVE_EDU,
        self::STORAGE_PROVIDER_YOUTUBE,
    ];
    public const DRIVE_STORAGE_PROVIDERS = [
        self::STORAGE_PROVIDER_BOTH,
        self::STORAGE_PROVIDER_GOOGLE_DRIVE,
        self::STORAGE_PROVIDER_GOOGLE_DRIVE_EDU,
    ];
    public const SOURCE_CLASSROOM = 'classroom';
    public const SOURCE_BBB_SERVER = 'bbb_server';
    public const SOURCE_WEBRTC_UPLOAD = 'webrtc_upload';
    public const SOURCE_ZOOM_CLOUD = 'zoom_cloud';
    public const SOURCE_YOUTUBE_VOD = 'youtube_vod';
    public const SOURCES = [
        self::SOURCE_CLASSROOM,
        self::SOURCE_BBB_SERVER,
        self::SOURCE_WEBRTC_UPLOAD,
        self::SOURCE_ZOOM_CLOUD,
        self::SOURCE_YOUTUBE_VOD,
    ];
    public const SOURCE_LABELS = [
        self::SOURCE_CLASSROOM => 'Classroom',
        self::SOURCE_BBB_SERVER => 'BBB Server',
        self::SOURCE_WEBRTC_UPLOAD => 'WebRTC upload',
        self::SOURCE_ZOOM_CLOUD => 'Zoom Cloud',
        self::SOURCE_YOUTUBE_VOD => 'YouTube VOD',
    ];
    public const RECORD_TYPE_CLASSROOM = 'classroom';
    public const RECORD_TYPE_ZOOM = 'zoom';
    public const ADMIN_LIST_PER_PAGE = 25;
    public const CLASS_PREVIEW_LIMIT = 20;
    public const STUDENT_LIST_PER_PAGE = 12;
    public const STUDENT_CLASS_RECORDING_LIST_PER_PAGE = 10;
    public const STUDENT_RECORDING_PLATFORMS = [
        MeetingPlatformConstants::BBB,
        MeetingPlatformConstants::WEBRTC,
        MeetingPlatformConstants::ZOOM,
    ];
    public const FORMAT_MP4 = 'mp4';
    public const FORMAT_WEBM = 'webm';
    public const FORMAT_MP3 = 'mp3';
    public const FORMAT_PRESENTATION = 'presentation';
    public const BYTES_PER_MEGABYTE = 1048576;
    public const STUDENT_PLAYBACK_LABEL = 'Xem lại';
}
