<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Doan extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_doan';
    protected $primaryKey = 'doan_chitiet_id';
    public $timestamps = false;
}
