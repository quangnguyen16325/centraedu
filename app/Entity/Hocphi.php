<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Hocphi extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_hocphi';
    public $timestamps = false;
}
