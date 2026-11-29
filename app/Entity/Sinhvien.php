<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Sinhvien extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_sinhvien';
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'masv',
        'hodem',
        'ten',
        'ngaysinh',
        'khoahoc_id',
        'lopsh_id',
        'nganh_id',
        'ctdt_id',
        'trangthai',
    ];
}
