<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class DonViPhongBan extends Model
{
    protected $table = 'table_donvi_phongban';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'tenphongkhoa',
        // Add other fields
    ];
}
