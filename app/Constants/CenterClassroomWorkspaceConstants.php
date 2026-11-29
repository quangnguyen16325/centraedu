<?php

namespace App\Constants;

class CenterClassroomWorkspaceConstants
{
    public const PROGRAM_LIBRARY_MATERIAL_LABEL = 'Thư viện chương trình';

    public const ROLE_ADMIN = 'admin';
    public const ROLE_TEACHER = 'teacher';
    public const ROLE_STUDENT = 'student';

    public const SOURCE_DOCUMENT = 'document';
    public const SOURCE_HOMEWORK = 'homework';
    public const SOURCE_UPLOAD = 'upload';
    public const SOURCE_WHITEBOARD = 'whiteboard';
    public const ATTACHABLE_SOURCE_TYPES = [
        self::SOURCE_DOCUMENT,
        self::SOURCE_HOMEWORK,
    ];

    public const MATERIAL_PDF = 'pdf';
    public const MATERIAL_PPTX = 'pptx';
    public const MATERIAL_FILE = 'file';
    public const MATERIAL_LINK = 'link';
    public const MATERIAL_WHITEBOARD = 'whiteboard';
    public const MATERIAL_TYPES_BY_EXTENSION = [
        'pdf' => self::MATERIAL_PDF,
        'pptx' => self::MATERIAL_PPTX,
    ];
    public const PRESENTATION_TYPES = [
        self::MATERIAL_PDF,
        self::MATERIAL_PPTX,
        self::MATERIAL_WHITEBOARD,
    ];

    public const NOTE_PERSONAL = 'personal';
    public const NOTE_SHARED = 'shared';
    public const NOTE_SCOPES = [
        self::NOTE_PERSONAL,
        self::NOTE_SHARED,
    ];
    public const SHARED_NOTE_OWNER = 'class';

    public const EVENT_PRESENTATION_OPEN = 'presentation_open';
    public const EVENT_PRESENTATION_PAGE = 'presentation_page';
    public const EVENT_PRESENTATION_CLOSE = 'presentation_close';
    public const EVENT_PRESENTATION_STATE_REQUEST = 'presentation_state_request';
    public const EVENT_PRESENTATION_STATE_RESPONSE = 'presentation_state_response';
    public const EVENT_ANNOTATION_DELTA = 'annotation_delta';
    public const EVENT_ANNOTATION_ACTION_BEGIN = 'annotation_action_begin';
    public const EVENT_ANNOTATION_SNAPSHOT = 'annotation_snapshot';
    public const EVENT_ANNOTATION_REFRESH = 'annotation_refresh';
    public const EVENT_ANNOTATION_PERMISSION_UPDATED = 'annotation_permission_updated';
    public const EVENT_SHARED_NOTE_UPDATED = 'shared_note_updated';
    public const SCHEMA_VERSION = 1;

    public const PERMISSION_STUDENT_ANNOTATE = 'student_can_annotate';
    public const CONFIG_FIELDS = [
        self::PERMISSION_STUDENT_ANNOTATE,
    ];

    public const MAX_UPLOAD_KILOBYTES = 51200;
    public const MAX_NOTE_LENGTH = 100000;
    public const MAX_ANNOTATION_LENGTH = 2000000;
    public const DOCUMENT_TYPE_OTHER = 'other';
    public const DOCUMENT_TYPES_BY_EXTENSION = [
        'pdf' => 'pdf',
        'ppt' => 'ppt',
        'pptx' => 'ppt',
        'doc' => 'word',
        'docx' => 'word',
        'xls' => 'excel',
        'xlsx' => 'excel',
    ];
    public const NOTE_ALLOWED_TAGS = [
        'div',
        'p',
        'br',
        'strong',
        'b',
        'em',
        'i',
        'ul',
        'ol',
        'li',
    ];
}
