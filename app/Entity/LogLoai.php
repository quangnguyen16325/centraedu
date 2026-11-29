<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class LogLoai extends Model
{
    protected $table = 'table_log_loai';

    protected $fillable = [
        'ten',
        // add other fields
    ];

    public $timestamps = false;
}
