<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class NoiBanHanh extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_congvan_noibanhanh';

    public $timestamps = false;
}
