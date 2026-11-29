<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Trongso extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_trongso';
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'tentrongso',
        'matrongso',
        'trongso',
        'trangthai',
    ];
}
