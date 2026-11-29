<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $nambatdau
 * @property int $namketthuc
 * @property int $hocky
 * @property int $hienhanh
 * @property int $trangthai
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Namhoc extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_namhoc_hocky';
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'nambatdau',
        'namketthuc',
        'hocky',
        'hienhanh',
        'trangthai',
    ];
}
