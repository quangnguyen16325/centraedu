<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class LogSinhvien extends Model
{
    protected $table = 'table_log_sinhvien';

    protected $fillable = [
        'masv',
        'id_log_loai',
        'created_at',
    ];

    public $timestamps = true; // Assuming standard timestamps
}
