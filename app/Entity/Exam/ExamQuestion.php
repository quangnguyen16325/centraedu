<?php

namespace App\Entity\Exam;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ExamQuestion extends Model
{
    protected $table = 'table_exam_question';

    protected $attributes = [
        'type' => ExamSchema::DEFAULT_QUESTION_TYPE,
        'points' => '1.00',
        'sort_order' => 0,
    ];

    protected $casts = [
        'exam_id' => 'integer',
        'points' => 'decimal:2',
        'sort_order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }

    public function answers()
    {
        return $this->hasMany(ExamAnswer::class, 'question_id');
    }
}
