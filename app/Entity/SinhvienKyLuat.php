<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class SinhvienKyLuat extends Model
{
    protected $table = 'table_sinhvien_kyluat';

    protected $fillable = [
        'masv',
        'namhoc',
        'hocky',
        'trangthai',
        // add other fields if needed
    ];

    public $timestamps = false;
}
