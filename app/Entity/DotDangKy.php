<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class DotDangKy extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_dangkytinchi_dot';
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'tendotdangky',
        'loaidangky',
        'namhoc',
        'hocky',
        'status',
    ];
}
