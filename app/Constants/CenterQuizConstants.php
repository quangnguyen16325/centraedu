<?php

namespace App\Constants;

class CenterQuizConstants
{
    public const TABLE = 'table_center_quiz';
    public const ATTEMPT_TABLE = 'table_center_quiz_attempt';

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_CLOSED = 'closed';

    public const STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_PUBLISHED,
        self::STATUS_CLOSED,
    ];

    public const STATUS_LABELS = [
        self::STATUS_DRAFT => '📝 Nháp',
        self::STATUS_PUBLISHED => '✅ Phát hành',
        self::STATUS_CLOSED => '🔒 Đã đóng',
    ];

    public const STATUS_SELECT_OPTIONS = [
        [
            'value' => self::STATUS_DRAFT,
            'label' => '📝 Nháp',
            'title' => 'Nháp',
        ],
        [
            'value' => self::STATUS_PUBLISHED,
            'label' => '✅ Phát hành',
            'title' => 'Phát hành',
        ],
        [
            'value' => self::STATUS_CLOSED,
            'label' => '🔒 Đã đóng',
            'title' => 'Đã đóng',
        ],
    ];

    public const QUIZ_TYPE_MULTIPLE_CHOICE = 'multiple_choice';
    public const QUIZ_TYPE_MIXED = 'mixed';
    public const QUIZ_TYPE_ESSAY = 'essay';

    public const QUIZ_TYPES = [
        self::QUIZ_TYPE_MULTIPLE_CHOICE,
        self::QUIZ_TYPE_MIXED,
        self::QUIZ_TYPE_ESSAY,
    ];

    public const QUIZ_TYPE_LABELS = [
        self::QUIZ_TYPE_MULTIPLE_CHOICE => 'Trắc nghiệm',
        self::QUIZ_TYPE_MIXED => 'Hỗn hợp',
        self::QUIZ_TYPE_ESSAY => 'Tự luận',
    ];
}
