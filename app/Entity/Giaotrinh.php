<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Giaotrinh extends Model
{
    /**
     * @var string
     */
    protected $table = 'giaotrinh';
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'tengiaotrinh',
        'hocphan',
        'mota',
        'link',
        'id_gv',
        'trangthai',
    ];
}
