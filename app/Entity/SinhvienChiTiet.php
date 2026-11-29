<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class SinhvienChiTiet extends Model
{
    protected $table = 'table_sinhvien_chitiet';

    protected $fillable = [
        'masv',
        'dienthoaigiadinh',
        'avatar',
        'ma_bhyt',
        'dienthoai',
        'facebook',
        'tamtru_id',
    ];

    public $timestamps = false; // Usually detail tables might not have checks
}
