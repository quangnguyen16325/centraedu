<?php

namespace App\Constants;

class SessionEvaluationConstants
{
    public const PUBLISHED = 'published';
    public const HIDDEN = 'hidden';
    public const SPAM = 'spam';
    public const WINDOW_DAYS = 30;
    public const MAX_COMMENT_LENGTH = 500;
    public const MAX_SUGGESTION_LENGTH = 300;
    public const FEEDBACK_PAGE_SIZE = 5;
    public const CONTENT_WRITTEN = 'written';
    public const CONTENT_SCORE_ONLY = 'score_only';
    public const CONTENT_LABELS = [
        self::CONTENT_WRITTEN => 'Có nhận xét / góp ý',
        self::CONTENT_SCORE_ONLY => 'Chỉ chấm sao',
    ];
    public const ACTION_LABELS = [
        self::PUBLISHED => 'Hiển thị / khôi phục đánh giá',
        self::HIDDEN => 'Ẩn đánh giá',
        self::SPAM => 'Đánh dấu rác',
    ];
    public const ACTION_ICONS = [
        self::PUBLISHED => 'fa-eye',
        self::HIDDEN => 'fa-eye-slash',
        self::SPAM => 'fa-trash-o',
    ];
    public const LABELS = [
        self::PUBLISHED => 'Đang hiển thị',
        self::HIDDEN => 'Đã ẩn',
        self::SPAM => 'Đánh dấu rác',
    ];
}
