<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class DonTuTrangThai extends Model
{
    protected $table = 'table_don_trangthai';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'tentrangthai',
        'ma_mau',
    ];
}
