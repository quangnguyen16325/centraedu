<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Lophocphan extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_lophocphan';
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'malop',
        'tenlop',
        'id_hocphan',
        'soluong',
        'id_gv',
        'lhp_id',
        'tuan',
        'thu',
        'tiet',
        'phong',
        'namhoc',
        'hocky',
        'hocphi_hocmoi',
        'hocphi_hoclai',
        'ghichu',
        'trangthai',
        'sent',
        'thoigiannhapdiem',
    ];
}
