<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class SinhvienKhenThuong extends Model
{
    protected $table = 'table_sinhvien_khenthuong';

    protected $fillable = [
        'masv',
        'namhoc',
        'hocky',
        'trangthai',
        // add other fields if needed
    ];

    public $timestamps = false;
}
