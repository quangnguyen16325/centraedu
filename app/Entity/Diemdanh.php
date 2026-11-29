<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Diemdanh extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_diemdanh';
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'masv',
        'idlop',
        'ngaynghi',
        'ghichu',
        'trangthai',
    ];
}
