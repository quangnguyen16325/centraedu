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
class CenterQuizAttempt extends Model
{
    protected $table = 'table_center_quiz_attempt';

    protected $attributes = [
        'correct_count' => 0,
        'total_questions' => 0,
        'status' => ExamSchema::DEFAULT_QUIZ_ATTEMPT_STATUS,
    ];

    protected $casts = [
        'quiz_id' => 'integer',
        'answers' => 'array',
        'score' => 'decimal:2',
        'correct_count' => 'integer',
        'total_questions' => 'integer',
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
