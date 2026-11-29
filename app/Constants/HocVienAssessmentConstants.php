<?php

namespace App\Constants;

class HocVienAssessmentConstants
{
    public const HOMEWORK_PDF_RATE_LIMITER = 'homework-pdf';
    public const HOMEWORK_PDF_REQUESTS_PER_MINUTE = 120;

    public const HOMEWORK_PREVIEW_RATE_LIMITER = 'homework-assignment-preview';
    public const HOMEWORK_PREVIEW_REQUESTS_PER_MINUTE = 20;

    public const HOMEWORK_WEBVIEW_TICKET_SECONDS = 120;
    public const HOMEWORK_WEBVIEW_TICKET_PREFIX = 'homework-webview:v1:';
    public const HOMEWORK_WEBVIEW_SESSION_KEY = 'mobile_homework_webview_scope';
    public const HOMEWORK_WEBVIEW_SESSION_SECONDS = 3600;
    public const HOMEWORK_WEBVIEW_BOOTSTRAP_ROUTE = 'mobile.homework.webview.bootstrap';
    public const HOMEWORK_WEBVIEW_ROUTE = 'mobile.homework.webview.consume';

    public const ATTEMPT_STATUS_IN_PROGRESS = 'in_progress';
    public const ATTEMPT_STATUS_SUBMITTED = 'submitted';
    public const HOMEWORK_SUBMISSION_STATUS_DRAFT = 'draft';
    public const HOMEWORK_SUBMIT_LOCK_PREFIX = 'mobile-homework-submit:';
    public const HOMEWORK_DRAFT_LOCK_PREFIX = 'mobile-homework-draft:';
    public const QUIZ_FILE_ANSWER_TYPES = ['TAI_FILE', 'GHI_AM', 'VIDEO'];
    public const QUIZ_AUDIO_MIME_TYPES = [
        'audio/3gpp',
        'audio/aac',
        'audio/mp4',
        'audio/mpeg',
        'audio/ogg',
        'audio/wav',
        'audio/webm',
        'audio/x-m4a',
    ];
    public const QUIZ_VIDEO_MIME_TYPES = ['video/3gpp', 'video/mp4', 'video/quicktime', 'video/webm'];
    public const QUIZ_DOCUMENT_MIME_TYPES = [
        'application/msword',
        'application/pdf',
        'application/vnd.ms-excel',
        'application/vnd.ms-powerpoint',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/zip',
        'image/jpeg',
        'image/png',
        'image/webp',
        'text/plain',
    ];
    public const MAX_HOMEWORK_FILES = 10;
    public const MAX_UPLOAD_SIZE_KB = 51200;
}
