<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Dotnhapdiem extends Model
{
    /**
     * @var string
     */
    protected $table = 'dotnhapdiem';
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'tendot',
        'ngaybatdau',
        'ngayketthuc',
        'idlop',
        'trongso',
        'namhoc',
        'hocky',
        'trangthai',
    ];
}
