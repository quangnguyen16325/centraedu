<?php

namespace App\Entity\Center;

use Illuminate\Database\Eloquent\Model;

/**
 * Student registration for a center exam session (table_center_exam_session_sv).
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class CenterExamSessionStudent extends Model
{
    public const STATUSES = ['registered', 'attended', 'absent'];

    public const DEFAULT_STATUS = 'registered';

    protected $table = 'table_center_exam_session_sv';

    protected $attributes = [
        'status' => self::DEFAULT_STATUS,
    ];

    protected $casts = [
        'session_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function session()
    {
        return $this->belongsTo(CenterExamSession::class, 'session_id');
    }
}
