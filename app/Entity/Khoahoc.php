<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Khoahoc extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_khoahoc';
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'khoahoc',
        'trangthai',
    ];
}
