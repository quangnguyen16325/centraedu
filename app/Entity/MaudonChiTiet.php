<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class MaudonChiTiet extends Model
{
    protected $table = 'table_maudon_chitiet';
    protected $primaryKey = 'id';
    public $timestamps = false; // Assuming no timestamps unless verified

    protected $fillable = [
        'maudon_id',
        'tentruong',
        'loai_id',
        'lienket',
        'mota',
        'batbuoc',
        // Add other fields as needed
    ];
}
