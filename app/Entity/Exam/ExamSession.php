<?php

namespace App\Entity\Exam;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $exam_id
 * @property int $lophocphan_id
 * @property \Illuminate\Support\Carbon|null $start_time
 * @property \Illuminate\Support\Carbon|null $end_time
 * @property int $max_attempts
 * @property string $grading_policy
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ExamSession extends Model
{
    protected $table = 'table_exam_session';

    protected $attributes = [
        'max_attempts' => 1,
        'grading_policy' => ExamSchema::DEFAULT_GRADING_POLICY,
        'status' => ExamSchema::DEFAULT_SESSION_STATUS,
    ];

    protected $casts = [
        'exam_id' => 'integer',
        'lophocphan_id' => 'integer',
        'max_attempts' => 'integer',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }

    public function proctors()
    {
        return $this->hasMany(ExamSessionProctor::class, 'exam_session_id');
    }
}
