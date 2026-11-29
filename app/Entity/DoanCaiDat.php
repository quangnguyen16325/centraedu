<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class DoanCaiDat extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_doan_caidat';
    public $timestamps = false;
}
