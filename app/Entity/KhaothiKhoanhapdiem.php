<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class KhaothiKhoanhapdiem extends Model
{
    protected $table = 'table_khaothi_khoanhapdiem';
    protected $fillable = ['id', 'idlop', 'khoagiuaky', 'khoathanhphan', 'khoacuoiky', 'khoagiuaky_giahan', 'khoathanhphan_giahan', 'khoacuoiky_giahan', 'xacnhangiuaky', 'xacnhanthanhphan', 'xacnhancuoiky'];
    public $timestamps = false;
}
