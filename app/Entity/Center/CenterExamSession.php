<?php

namespace App\Entity\Center;

use App\Entity\Exam\ExamSchema;
use Illuminate\Database\Eloquent\Model;

/**
 * @property \Illuminate\Support\Carbon|null $ngay_thi
 * @property \Illuminate\Support\Carbon|null $gio_bat_dau
 * @property \Illuminate\Support\Carbon|null $gio_ket_thuc
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class CenterExamSession extends Model
{
    protected $table = 'table_center_exam_session';

    protected $attributes = [
        'max_sv' => 50,
        'status' => ExamSchema::DEFAULT_SESSION_STATUS,
    ];

    protected $casts = [
        'exam_id' => 'integer',
        'max_sv' => 'integer',
        'ngay_thi' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function exam()
    {
        return $this->belongsTo(CenterExam::class, 'exam_id');
    }
}
