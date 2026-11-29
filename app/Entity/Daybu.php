<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Daybu extends Model
{
    protected $table = 'table_daybu';

    protected $fillable = [
        'id_lhp',
        'phong',
        'ngaybaobu',
        'tiet',
        'huy',
        // add other fields
    ];

    public $timestamps = false;
}
