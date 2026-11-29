<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class KhaoSatChiTiet extends Model
{
    protected $table = 'table_khaosat_chitiet';
    public $timestamps = false;

    protected $fillable = [
        'dot_id',
        'hp_id',
        'masv',
        'trangthai',
        'ngaydangky',
        // Add other fields
    ];
}
