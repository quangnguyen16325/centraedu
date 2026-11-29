<?php

namespace App\Constants;

class HocVienLearningContentConstants
{
    public const DOCX_PREVIEW_TICKET_SCOPE = 'learning-docx';
    public const DOCX_PREVIEW_SESSION_KEY = 'mobile_docx_preview';
    public const DOCX_PREVIEW_SESSION_SECONDS = 900;
    public const DOCX_PREVIEW_BOOTSTRAP_ROUTE = 'mobile.content.preview.bootstrap';
    public const DOCX_PREVIEW_CONSUME_ROUTE = 'mobile.content.preview.consume';
    public const DOCX_PREVIEW_VIEW_ROUTE = 'mobile.content.preview.view';
    public const VIDEO_METADATA_BATCH_SIZE = 50;
    public const VIDEO_METADATA_REPAIR_LOCK = 'video-duration-repair';
    public const VIDEO_METADATA_REPAIR_LOCK_SECONDS = 60;
    public const PLAYBACK_CACHE_PREFIX = 'student-playback:v1:';
    public const PLAYBACK_CACHE_HOURS = 2;
    public const PLAYBACK_MAX_INTERVAL_SECONDS = 30;
    public const PLAYBACK_COMPLETION_RATIO = 0.95;
    public const DEFAULT_PER_PAGE = 20;
    public const MAX_PER_PAGE = 100;
    public const CATEGORY_LESSON = 'lesson';
    public const CATEGORY_MATERIAL = 'material';
    public const CATEGORY_ASSESSMENT = 'assessment';
    public const CONTENT_TYPE_LESSON = self::CATEGORY_LESSON;
    public const MATERIAL_TYPES = [
        'document',
        'doc',
        'docx',
        'pdf',
        'ppt',
        'pptx',
        'word',
        'excel',
        'xls',
        'xlsx',
        'zip',
        'file',
    ];
    public const ASSESSMENT_TYPES = ['homework', 'quiz', 'center_exam'];
    public const PREVIEWABLE_EXTENSIONS = ['pdf', 'jpg', 'jpeg', 'png', 'webp', 'gif', 'txt'];
    public const MIME_TYPES = [
        'pdf' => 'application/pdf',
        'doc' => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'xls' => 'application/vnd.ms-excel',
        'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'ppt' => 'application/vnd.ms-powerpoint',
        'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'zip' => 'application/zip',
        'txt' => 'text/plain',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp',
        'gif' => 'image/gif',
        'mp4' => 'video/mp4',
        'webm' => 'video/webm',
        'mov' => 'video/quicktime',
        'avi' => 'video/x-msvideo',
        'mkv' => 'video/x-matroska',
        'mp3' => 'audio/mpeg',
        'wav' => 'audio/wav',
        'ogg' => 'audio/ogg',
        'm4a' => 'audio/mp4',
    ];
}
