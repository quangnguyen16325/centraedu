<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class NoiDungDuKien extends Model
{
    protected $table = 'table_gvcn_noidungdukien';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'namhoc',
        'hocky',
        'thang',
        'noidung',
        // Add other fields
    ];
}
