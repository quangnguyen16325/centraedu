<?php

namespace App\Entity\Exam;

use Illuminate\Database\Eloquent\Model;

/**
 * @property \Illuminate\Support\Carbon|null $started_at
 * @property \Illuminate\Support\Carbon|null $submitted_at
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ExamAttempt extends Model
{
    protected $table = 'table_exam_attempt';

    protected $attributes = [
        'correct_count' => 0,
        'total_questions' => 0,
        'status' => ExamSchema::DEFAULT_ATTEMPT_STATUS,
    ];

    protected $casts = [
        'exam_id' => 'integer',
        'answers' => 'array',
        'score' => 'decimal:2',
        'correct_count' => 'integer',
        'total_questions' => 'integer',
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }
}
