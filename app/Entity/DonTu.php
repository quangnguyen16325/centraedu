<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class DonTu extends Model
{
    protected $table = 'table_don';
    protected $primaryKey = 'id';
    public $timestamps = true;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'masv',
        'maudon_id',
        'thoigiantao',
        'trangthai',
        'thoigianhethan',
        'phongban_xuly',
        'namhoc',
        'hocky',
    ];
}
