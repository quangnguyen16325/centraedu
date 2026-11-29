<?php

namespace App\Entity\Exam;

/**
 * Shared enum values for university exam tables (table_exam*).
 */
class ExamSchema
{
    public const LIFECYCLE_STATUSES = ['draft', 'published', 'closed'];

    public const DEFAULT_LIFECYCLE_STATUS = 'draft';

    public const SESSION_STATUSES = ['scheduled', 'open', 'closed'];

    public const DEFAULT_SESSION_STATUS = 'scheduled';

    public const GRADING_POLICIES = ['highest', 'latest', 'average'];

    public const DEFAULT_GRADING_POLICY = 'highest';

    public const ATTEMPT_STATUSES = ['in_progress', 'submitted', 'graded'];

    public const DEFAULT_ATTEMPT_STATUS = 'in_progress';

    public const QUESTION_TYPES = ['multiple_choice', 'true_false', 'essay'];

    public const DEFAULT_QUESTION_TYPE = 'multiple_choice';

    public const QUIZ_ATTEMPT_STATUSES = ['in_progress', 'submitted'];

    public const DEFAULT_QUIZ_ATTEMPT_STATUS = 'in_progress';
}
