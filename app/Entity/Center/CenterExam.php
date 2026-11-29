<?php

namespace App\Entity\Center;

use App\Entity\Exam\ExamSchema;
use Illuminate\Database\Eloquent\Model;

/**
 * @property \Illuminate\Support\Carbon|null $start_time
 * @property \Illuminate\Support\Carbon|null $end_time
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class CenterExam extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_CLOSED = 'closed';

    public const STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_PUBLISHED,
        self::STATUS_CLOSED,
    ];

    public const EXAM_TYPES = ['multiple_choice', 'essay', 'mixed'];

    public const DEFAULT_EXAM_TYPE = 'multiple_choice';

    public const EXAM_KINDS = ['test', 'practice', 'mock_test'];

    public const DEFAULT_EXAM_KIND = 'test';

    public const MOCK_TEST_EXAM_KIND = 'mock_test';

    public const DOING_STATUSES = ['lam_truoc', 'lam_sau', 'btvn'];

    public const DEFAULT_DOING_STATUS = 'lam_truoc';

    public const AUDIENCE_MODES = ['student_only', 'guest_allowed'];

    public const DEFAULT_AUDIENCE_MODE = 'student_only';

    public const GUEST_AUDIENCE_MODE = 'guest_allowed';

    public const EXAM_MODES = ['basic_quiz', 'standard_exam', 'language_exam', 'advanced_custom'];

    public const DEFAULT_EXAM_MODE = 'standard_exam';

    public const LANGUAGE_CODES = ['en', 'ko', 'ja', 'zh'];

    public const STRUCTURE_MODES = ['manual', 'template'];

    public const DEFAULT_STRUCTURE_MODE = 'manual';

    public const GENERATION_MODES = ['fixed', 'random_per_student'];

    public const DEFAULT_GENERATION_MODE = 'fixed';

    public const PUBLIC_PRACTICE_MODES = ['strict_full', 'flexible_parts'];

    public const DEFAULT_PUBLIC_PRACTICE_MODE = 'strict_full';

    public const EXPLANATION_VISIBILITY_MODES = ['show', 'hide'];

    public const DEFAULT_EXPLANATION_VISIBILITY_MODE = 'show';

    protected $table = 'table_center_exam';

    protected $attributes = [
        'duration_minutes' => 60,
        'max_attempts' => 1,
        'pass_score' => '5.00',
        'status' => ExamSchema::DEFAULT_LIFECYCLE_STATUS,
        'exam_type' => self::DEFAULT_EXAM_TYPE,
        'exam_kind' => self::DEFAULT_EXAM_KIND,
        'doing_status' => self::DEFAULT_DOING_STATUS,
        'audience_mode' => self::DEFAULT_AUDIENCE_MODE,
        'exam_mode' => self::DEFAULT_EXAM_MODE,
        'structure_mode' => self::DEFAULT_STRUCTURE_MODE,
        'question_generation_mode' => self::DEFAULT_GENERATION_MODE,
        'total_score' => '10.00',
        'multiple_choice_score' => '10.00',
        'essay_score' => '0.00',
        'mc_count' => 0,
        'essay_count' => 0,
        'publish_grade' => false,
    ];

    protected $casts = [
        'center_lhp_id' => 'integer',
        'category_id' => 'integer',
        'duration_minutes' => 'integer',
        'max_attempts' => 'integer',
        'pass_score' => 'decimal:2',
        'total_score' => 'decimal:2',
        'multiple_choice_score' => 'decimal:2',
        'essay_score' => 'decimal:2',
        'mc_count' => 'integer',
        'essay_count' => 'integer',
        'publish_grade' => 'boolean',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'config_json' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function attempts()
    {
        return $this->hasMany(CenterExamAttempt::class, 'exam_id');
    }

    public function sessions()
    {
        return $this->hasMany(CenterExamSession::class, 'exam_id');
    }
}
