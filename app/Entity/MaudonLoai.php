<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class MaudonLoai extends Model
{
    protected $table = 'table_maudon_loai';
    protected $primaryKey = 'loai_id'; // Based on query joining on loai_id
    public $timestamps = false;

    protected $fillable = [
        'tenloai',
        'input_type',
        'nullable',
    ];
}
