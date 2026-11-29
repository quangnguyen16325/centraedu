<?php

namespace App\Entity\Exam;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $lophocphan_id
 * @property string $title
 * @property int $duration_minutes
 * @property int $max_attempts
 * @property string $pass_score
 * @property \Illuminate\Support\Carbon|null $start_time
 * @property \Illuminate\Support\Carbon|null $end_time
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Exam extends Model
{
    protected $table = 'table_exam';

    protected $attributes = [
        'duration_minutes' => 60,
        'max_attempts' => 1,
        'pass_score' => '5.00',
        'status' => ExamSchema::DEFAULT_LIFECYCLE_STATUS,
    ];

    protected $casts = [
        'duration_minutes' => 'integer',
        'max_attempts' => 'integer',
        'pass_score' => 'decimal:2',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function sessions()
    {
        return $this->hasMany(ExamSession::class, 'exam_id');
    }

    public function attempts()
    {
        return $this->hasMany(ExamAttempt::class, 'exam_id');
    }

    public function questions()
    {
        return $this->hasMany(ExamQuestion::class, 'exam_id');
    }
}
