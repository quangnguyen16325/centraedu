<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class DonTuLog extends Model
{
    protected $table = 'table_don_logs';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'don_id',
        'trangthai',
        'noidung',
        'thoigian',
        'nguoithuchien',
        'an',
    ];
}
