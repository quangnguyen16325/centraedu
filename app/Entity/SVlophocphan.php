<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class SVlophocphan extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_svlophocphan';
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'idlop',
        'masv',
        'diem',
        'diemt4',
        'diemt10',
        'diemchu',
        'namhoc',
        'hocky',
        'lanhoc',
        'thoigiandk',
        'trangthai',
        'remember_token',
    ];
}
