<?php

namespace App\Entity\Exam;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ExamFinal extends Model
{
    protected $table = 'table_exam_final';

    protected $attributes = [
        'duration_minutes' => 60,
        'total_score' => '10.00',
        'pass_score' => '5.00',
        'shuffle_questions' => false,
        'shuffle_options' => false,
        'status' => ExamSchema::DEFAULT_LIFECYCLE_STATUS,
    ];

    protected $casts = [
        'hocphan_id' => 'integer',
        'duration_minutes' => 'integer',
        'total_score' => 'decimal:2',
        'pass_score' => 'decimal:2',
        'shuffle_questions' => 'boolean',
        'shuffle_options' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function sessions()
    {
        return $this->hasMany(ExamFinalSession::class, 'exam_final_id');
    }
}
