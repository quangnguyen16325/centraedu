<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class DanhGiaRenLuyen extends Model
{
    protected $table = 'table_danhgiarenluyen';

    protected $fillable = [
        'masv',
        'diem',
        'namhoc',
        'hocky',
        // add other fields
    ];

    public $timestamps = false;
}
