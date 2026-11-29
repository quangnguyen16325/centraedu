<?php

namespace App\Entity\Exam;

use Illuminate\Database\Eloquent\Model;

/**
 * @property \Illuminate\Support\Carbon|null $start_time
 * @property \Illuminate\Support\Carbon|null $end_time
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ExamFinalSession extends Model
{
    protected $table = 'table_exam_final_session';

    protected $attributes = [
        'max_attempts' => 1,
        'grading_policy' => ExamSchema::DEFAULT_GRADING_POLICY,
        'status' => ExamSchema::DEFAULT_SESSION_STATUS,
    ];

    protected $casts = [
        'exam_final_id' => 'integer',
        'lophocphan_id' => 'integer',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'duration_override' => 'integer',
        'max_attempts' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function examFinal()
    {
        return $this->belongsTo(ExamFinal::class, 'exam_final_id');
    }

    public function attempts()
    {
        return $this->hasMany(ExamFinalAttempt::class, 'session_id');
    }
}
