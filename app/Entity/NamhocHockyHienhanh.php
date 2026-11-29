<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class NamhocHockyHienhanh extends Model
{
    protected $table = 'table_namhoc_hocky_hienhanh';

    protected $fillable = [
        'email',
        'namhoc',
        'hocky',
        // add other fields if any
    ];

    public $timestamps = false;
}
