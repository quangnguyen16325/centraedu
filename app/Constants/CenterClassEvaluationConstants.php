<?php

namespace App\Constants;

class CenterClassEvaluationConstants
{
    public const REVIEWER_TEACHER = 'gv';
    public const REVIEWER_STUDENT = 'hv';

    public const SORT_LATEST = 'latest';
    public const SORT_OLDEST = 'oldest';
    public const SORT_HIGHEST = 'highest';
    public const SORT_LOWEST = 'lowest';

    public const SORT_VALUES = [
        self::SORT_LATEST,
        self::SORT_OLDEST,
        self::SORT_HIGHEST,
        self::SORT_LOWEST,
    ];

    public const SORT_OPTIONS = [
        ['value' => self::SORT_LATEST, 'label' => 'Phản hồi mới nhất'],
        ['value' => self::SORT_OLDEST, 'label' => 'Phản hồi cũ nhất'],
        ['value' => self::SORT_HIGHEST, 'label' => 'Điểm cao nhất'],
        ['value' => self::SORT_LOWEST, 'label' => 'Điểm thấp nhất'],
    ];

    public const CLASS_PAGE_SIZE = 12;
    public const SESSION_PAGE_SIZE = 10;
    public const REVIEW_PREVIEW_LIMIT = 3;
    public const UNLINKED_REVIEW_LIMIT = 50;
    public const SCORE_MIN = 1;
    public const SCORE_MAX = 5;
    public const LEGACY_SCORE_MAX = 10;
}
