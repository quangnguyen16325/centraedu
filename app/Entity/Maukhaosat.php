<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Maukhaosat extends Model
{
    /**
     * @var string
     */
    protected $table = 'khaosat_mau';
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'tenmau',
        'namhoc',
        'hocky',
        'trangthai',
    ];
}
