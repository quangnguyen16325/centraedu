<?php

namespace App\Entity\Exam;

use Illuminate\Database\Eloquent\Model;

/**
 * @property \Illuminate\Support\Carbon|null $start_time
 * @property \Illuminate\Support\Carbon|null $end_time
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ExamFinalAttempt extends Model
{
    protected $table = 'table_exam_final_attempt';

    protected $attributes = [
        'status' => ExamSchema::DEFAULT_ATTEMPT_STATUS,
    ];

    protected $casts = [
        'session_id' => 'integer',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'score' => 'decimal:2',
        'answers' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function session()
    {
        return $this->belongsTo(ExamFinalSession::class, 'session_id');
    }
}
