<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Province extends Model
{
    protected $table = 'table_static_provinces';
    protected $primaryKey = 'id';
    public $timestamps = false; // Assuming static table

    protected $fillable = [
        'name',
        'type',
    ];
}
