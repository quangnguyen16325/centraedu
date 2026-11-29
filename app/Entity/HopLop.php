<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class HopLop extends Model
{
    protected $table = 'table_lopsh_hoplop';
    protected $primaryKey = 'id';
    public $timestamps = true; // Based on created_at usage

    protected $fillable = [
        'lopsh',
        'thoigianhop',
        'chuongtrinh',
        'noidung',
        'gopy',
        'gvcn_nhanxet',
        'xacnhan_loptruong',
        'xacnhan_bithu',
        'xacnhan_gvcn',
        'xacnhan_khoa',
        'xacnhan_bgh',
        'xacnhan_ctsv',
        'phanhoi',
        'thoigianphanhoi',
        'thoigianduyet',
        'namhoc',
        'hocky',
        'thang',
        'nguoilapbienban',
        // Add other fields
    ];
}
