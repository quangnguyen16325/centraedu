<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class DoanHoidong extends Model
{
    protected $table = 'table_doan_hoidong';

    protected $fillable = [
        'ten',
        'dot_id',
        'phong_id',
        'thanhvien1',
        'thanhvien2',
        'ngaybatdau',
        'giovaosang',
        'tiet',
        // add other fields
    ];

    public $timestamps = false;
}
