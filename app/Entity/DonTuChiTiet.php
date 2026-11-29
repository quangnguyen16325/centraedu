<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class DonTuChiTiet extends Model
{
    protected $table = 'table_don_chitiet';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'don_id',
        'trangthai',
        'traloi_cauhoi',
        'traloi_taptin',
        'truong_id',
        'noidung',
        'enable',
    ];
}
