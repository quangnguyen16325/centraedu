<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Nganh extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_nganh';
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'manganh',
        'tennganh',
        'mota',
        'trangthai',
    ];
}
