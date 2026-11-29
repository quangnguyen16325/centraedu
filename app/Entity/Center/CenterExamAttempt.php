<?php

namespace App\Entity\Center;

use App\Entity\Exam\ExamSchema;
use Illuminate\Database\Eloquent\Model;

/**
 * @property \Illuminate\Support\Carbon|null $started_at
 * @property \Illuminate\Support\Carbon|null $submitted_at
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class CenterExamAttempt extends Model
{
    public const GRADING_STATUSES = ['auto_graded', 'pending_essay', 'fully_graded'];

    public const DEFAULT_GRADING_STATUS = 'auto_graded';

    public const PARTICIPANT_TYPES = ['student', 'guest'];

    public const DEFAULT_PARTICIPANT_TYPE = 'student';

    protected $table = 'table_center_exam_attempt';

    protected $attributes = [
        'correct_count' => 0,
        'total_questions' => 0,
        'status' => ExamSchema::DEFAULT_ATTEMPT_STATUS,
        'grading_status' => self::DEFAULT_GRADING_STATUS,
        'participant_type' => self::DEFAULT_PARTICIPANT_TYPE,
        'result_email_sent' => false,
    ];

    protected $casts = [
        'exam_id' => 'integer',
        'user_id' => 'integer',
        'lead_id' => 'integer',
        'answers' => 'array',
        'manual_grades' => 'array',
        'score' => 'decimal:2',
        'essay_score_earned' => 'decimal:2',
        'mc_score_earned' => 'decimal:2',
        'correct_count' => 'integer',
        'total_questions' => 'integer',
        'result_email_sent' => 'boolean',
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
        'result_email_sent_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function exam()
    {
        return $this->belongsTo(CenterExam::class, 'exam_id');
    }
}
