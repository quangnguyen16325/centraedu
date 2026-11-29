<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class BaoNghi extends Model
{
    protected $table = 'table_baonghi';
    public $timestamps = false;
}
