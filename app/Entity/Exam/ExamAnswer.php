<?php

namespace App\Entity\Exam;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ExamAnswer extends Model
{
    protected $table = 'table_exam_answer';

    protected $attributes = [
        'is_correct' => false,
        'sort_order' => 0,
    ];

    protected $casts = [
        'question_id' => 'integer',
        'is_correct' => 'boolean',
        'sort_order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function question()
    {
        return $this->belongsTo(ExamQuestion::class, 'question_id');
    }
}
