<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class TraloiKhaosat extends Model
{
    /**
     * @var string
     */
    protected $table = 'khaosat_traloi';
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'masv',
        'traloi',
        'tuluan',
        'idlop',
        'id_gv',
        'namhoc',
        'hocky',
    ];
}
