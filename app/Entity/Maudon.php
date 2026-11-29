<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Maudon extends Model
{
    protected $table = 'table_maudon';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'tenmaudon',
        'donvi_id',
        'thoigianxuly',
        'cauhoi',
        'taptin',
        'truong',
        'mota',
        'trangthai',
        'file_id',
        'ghichu',
        'loai_id',
        'maudon_cha',
        'is_hienthi',
    ];
}
