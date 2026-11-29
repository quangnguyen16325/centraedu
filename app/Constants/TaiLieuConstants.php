<?php

namespace App\Constants;

class TaiLieuConstants
{
    public const TYPE_VIDEO = 'video';
    public const TYPE_AUDIO = 'audio';
    public const TYPE_PDF = 'pdf';
    public const TYPE_PPT = 'ppt';
    public const TYPE_YOUTUBE = 'youtube';
    public const TYPE_DRIVE = 'drive';
    public const TYPE_FLASHCARD = 'flashcard';
    public const TYPE_DIALOGUE = 'dialogue';
    public const TYPE_VOCABULARY = 'vocabulary';
    public const TYPE_SCORM = 'scorm';
    public const TYPE_XAPI = 'xapi';
    public const TYPE_HOMEWORK_TEMPLATE = 'homework_template';
    public const TYPE_SPEAKING_PROMPT = 'speaking_prompt';
    public const TYPE_AI_PROMPT = 'ai_prompt';
    public const TYPE_WORD = 'word';
    public const TYPE_EXCEL = 'excel';
    public const TYPE_IMAGE = 'image';
    public const TYPE_ARCHIVE = 'archive';
    public const TYPE_OTHER = 'other';

    /**
     * All 14 supported learning material types
     */
    public const ALL_TYPES = [
        self::TYPE_VIDEO,
        self::TYPE_AUDIO,
        self::TYPE_PDF,
        self::TYPE_PPT,
        self::TYPE_YOUTUBE,
        self::TYPE_DRIVE,
        self::TYPE_FLASHCARD,
        self::TYPE_DIALOGUE,
        self::TYPE_VOCABULARY,
        self::TYPE_SCORM,
        self::TYPE_XAPI,
        self::TYPE_HOMEWORK_TEMPLATE,
        self::TYPE_SPEAKING_PROMPT,
        self::TYPE_AI_PROMPT,
    ];

    /**
     * Content/Payload-based material types (no mandatory file upload)
     */
    public const CONTENT_TYPES = [
        self::TYPE_FLASHCARD,
        self::TYPE_DIALOGUE,
        self::TYPE_VOCABULARY,
        self::TYPE_HOMEWORK_TEMPLATE,
        self::TYPE_SPEAKING_PROMPT,
        self::TYPE_AI_PROMPT,
    ];

    /**
     * URL/Link-based material types (no mandatory file upload)
     */
    public const LINK_TYPES = [
        self::TYPE_YOUTUBE,
        self::TYPE_DRIVE,
    ];

    /**
     * Get options array for form selects
     *
     * @return array
     */
    public static function getSelectOptions(): array
    {
        return [
            ['value' => self::TYPE_PDF, 'label' => 'PDF - File tài liệu PDF', 'title' => 'PDF', 'attributes' => []],
            ['value' => self::TYPE_PPT, 'label' => 'Slide PPT - Bài trình chiếu PowerPoint', 'title' => 'Slide PPT', 'attributes' => []],
            ['value' => self::TYPE_VIDEO, 'label' => 'Video - Video bài giảng MP4 / WebM', 'title' => 'Video', 'attributes' => []],
            ['value' => self::TYPE_AUDIO, 'label' => 'Audio - File âm thanh MP3 / WAV', 'title' => 'Audio', 'attributes' => []],
            ['value' => self::TYPE_YOUTUBE, 'label' => 'Link Youtube - Đường dẫn Youtube Video', 'title' => 'Link Youtube', 'attributes' => []],
            ['value' => self::TYPE_DRIVE, 'label' => 'Link Drive - Đường dẫn Google Drive', 'title' => 'Link Drive', 'attributes' => []],
            ['value' => self::TYPE_FLASHCARD, 'label' => 'Flashcard - Thẻ ghi nhớ từ vựng / khái niệm', 'title' => 'Flashcard', 'attributes' => []],
            ['value' => self::TYPE_DIALOGUE, 'label' => 'Mẫu hội thoại - Đoạn hội thoại mẫu', 'title' => 'Mẫu hội thoại', 'attributes' => []],
            ['value' => self::TYPE_VOCABULARY, 'label' => 'Từ vựng - Danh sách từ vựng & nghĩa', 'title' => 'Từ vựng', 'attributes' => []],
            ['value' => self::TYPE_SCORM, 'label' => 'SCORM - Gói học liệu chuẩn SCORM', 'title' => 'SCORM', 'attributes' => []],
            ['value' => self::TYPE_XAPI, 'label' => 'XAPI - Gói học liệu chuẩn xAPI', 'title' => 'XAPI', 'attributes' => []],
            ['value' => self::TYPE_HOMEWORK_TEMPLATE, 'label' => 'Homework Template - Mẫu bài tập về nhà', 'title' => 'Homework Template', 'attributes' => []],
            ['value' => self::TYPE_SPEAKING_PROMPT, 'label' => 'Prompt cho luyện nói - Đề bài / kịch bản luyện nói', 'title' => 'Prompt cho luyện nói', 'attributes' => []],
            ['value' => self::TYPE_AI_PROMPT, 'label' => 'AI Prompt - Câu lệnh mẫu cho AI (ChatGPT/Claude)', 'title' => 'AI Prompt', 'attributes' => []],
        ];
    }
}
