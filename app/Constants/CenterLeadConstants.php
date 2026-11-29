<?php

namespace App\Constants;

class CenterLeadConstants
{
    public const STATUS_NEW = 'new';
    public const STATUS_CONTACTED = 'contacted';
    public const STATUS_CONVERTED = 'converted';
    public const STATUS_REJECTED = 'rejected';

    public const SOURCE_PUBLIC_EXAM = 'public_exam';
    public const SOURCE_WEB = 'web';
    public const TEST_CLEANUP_MAX_LEADS = 100;
    public const SOURCE_INTERNAL_STUDENT = 'internal_student';

    public const PARTICIPANT_TYPE_GUEST = 'guest';
    public const PARTICIPANT_TYPE_STUDENT = 'student';

    public const EXAM_KIND_MOCK_TEST = 'mock_test';
    public const EXAM_STATUS_PUBLISHED = 'published';

    public const AUDIENCE_MODE_GUEST_ALLOWED = 'guest_allowed';
    public const AUDIENCE_MODE_STUDENT_ONLY = 'student_only';

    public const DEFAULT_PER_PAGE = 15;
    public const ALLOWED_PER_PAGES = [10, 15, 20, 25, 30, 50];

    public const ATTEMPT_STATUS_SUBMITTED = 'submitted';
    public const ATTEMPT_STATUS_GRADED = 'graded';

    public const FIELD_SEARCH = 'search';
    public const FIELD_PARTICIPANT_NAME = 'participant_name';
    public const FIELD_PARTICIPANT_EMAIL = 'participant_email';
    public const FIELD_PARTICIPANT_PHONE = 'participant_phone';
    public const FIELD_PARTICIPANT_TYPE = 'participant_type';
    public const FIELD_MASV = 'masv';
    public const FIELD_EXAM_ID = 'exam_id';
    public const FIELD_ATTEMPT_STATUS = 'attempt_status';
    public const FIELD_LEAD_STATUS = 'lead_status';
    public const FIELD_SOURCE = 'source';
    public const FIELD_RESULT = 'result';
    public const FIELD_REGISTERED_AT = 'registered_at';
    public const FIELD_SCORE = 'score';

    public const OPERATOR_EQUALS = 'equals';
    public const OPERATOR_NOT_EQUALS = 'not_equals';
    public const OPERATOR_CONTAINS = 'contains';
    public const OPERATOR_NOT_CONTAINS = 'not_contains';
    public const OPERATOR_STARTS_WITH = 'starts_with';
    public const OPERATOR_ENDS_WITH = 'ends_with';
    public const OPERATOR_GREATER_THAN = 'greater_than';
    public const OPERATOR_GREATER_THAN_OR_EQUALS = 'greater_than_or_equals';
    public const OPERATOR_LESS_THAN = 'less_than';
    public const OPERATOR_LESS_THAN_OR_EQUALS = 'less_than_or_equals';
    public const OPERATOR_BETWEEN = 'between';
    public const OPERATOR_IS_EMPTY = 'is_empty';
    public const OPERATOR_IS_NOT_EMPTY = 'is_not_empty';

    public const OPERATOR_AND = 'AND';
    public const OPERATOR_OR = 'OR';

    public const SQL_BOOLEAN_AND = 'and';
    public const SQL_BOOLEAN_OR = 'or';

    public const RESULT_PASSED = 'passed';
    public const RESULT_FAILED = 'failed';
    public const RESULT_NOT_SUBMITTED = 'not_submitted';

    public const GENDER_MALE = 0;
    public const GENDER_FEMALE = 1;

    /**
     * Get label map for lead statuses.
     *
     * @return array
     */
    public static function getLeadStatusLabels(): array
    {
        return [
            self::STATUS_NEW => 'Mới',
            self::STATUS_CONTACTED => 'Đã liên hệ',
            self::STATUS_CONVERTED => 'Đã chuyển đổi',
            self::STATUS_REJECTED => 'Từ chối',
        ];
    }

    /**
     * Get CSS class map for lead status badges.
     *
     * @return array
     */
    public static function getLeadStatusClasses(): array
    {
        return [
            self::STATUS_NEW => 'lead-badge lead-new',
            self::STATUS_CONTACTED => 'lead-badge lead-contacted',
            self::STATUS_CONVERTED => 'lead-badge lead-converted',
            self::STATUS_REJECTED => 'lead-badge lead-rejected',
        ];
    }

    /**
     * Get label map for exam result filter.
     *
     * @return array
     */
    public static function getResultLabels(): array
    {
        return [
            self::RESULT_PASSED => 'Đạt',
            self::RESULT_FAILED => 'Chưa đạt',
            self::RESULT_NOT_SUBMITTED => 'Chưa nộp',
        ];
    }

    /**
     * Get label map for lead sources.
     *
     * @return array
     */
    public static function getSourceLabels(): array
    {
        return [
            self::SOURCE_PUBLIC_EXAM => 'Thi thử công khai',
            self::SOURCE_WEB => 'Website',
            self::SOURCE_INTERNAL_STUDENT => 'Học viên nội bộ',
        ];
    }

    /**
     * Get status metadata for detail view.
     *
     * @param string|null $status
     *
     * @return array
     */
    public static function getStatusMeta(?string $status): array
    {
        $meta = [
            self::STATUS_NEW => ['label' => 'Mới', 'class' => 'is-new', 'icon' => 'fa-star'],
            self::STATUS_CONTACTED => ['label' => 'Đã liên hệ', 'class' => 'is-contacted', 'icon' => 'fa-phone'],
            self::STATUS_CONVERTED => ['label' => 'Đã chuyển đổi', 'class' => 'is-converted', 'icon' => 'fa-check-circle'],
            self::STATUS_REJECTED => ['label' => 'Từ chối', 'class' => 'is-rejected', 'icon' => 'fa-ban'],
        ];

        return $meta[$status] ?? ['label' => ucfirst((string) $status), 'class' => 'is-default', 'icon' => 'fa-circle'];
    }

    /**
     * Get label for gender value.
     *
     * @param mixed $gender
     *
     * @return string
     */
    public static function getGenderLabel(mixed $gender): string
    {
        if (null === $gender || '' === $gender) {
            return '—';
        }

        return match ((int) $gender) {
            self::GENDER_FEMALE => 'Nữ',
            self::GENDER_MALE => 'Nam',
            default => '—',
        };
    }
}
