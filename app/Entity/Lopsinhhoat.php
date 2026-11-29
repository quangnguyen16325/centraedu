<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Lopsinhhoat extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_lopsh';
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'tenlop',
        'gv_id',
        'soluong',
        'khoahoc_id',
        'namhoc',
        'khoaK',
        'ghichu',
        'trangthai',
        'stt',
    ];
}
