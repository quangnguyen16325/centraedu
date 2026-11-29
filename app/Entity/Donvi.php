<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Donvi extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_donvi';
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'tendonvi',
        'email',
        'sdt',
        'trangthai',
        'is_tg',
    ];
}
