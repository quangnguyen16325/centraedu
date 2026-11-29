<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class DoanDot extends Model
{
    protected $table = 'table_doan_dot';

    protected $fillable = [
        'ten',
        'namhoc',
        'hocky',
        // add other fields
    ];

    public $timestamps = false;
}
