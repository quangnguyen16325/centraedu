<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class CauhoiKhaosat extends Model
{
    /**
     * @var string
     */
    protected $table = 'khaosat_cauhoi';
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'cauhoi',
        'mau_id',
        'loai',
        'namhoc',
        'hocky',
        'trangthai',
    ];
}
