<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Hocvu extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_hocvu';
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'masv',
        'namhoc',
        'hocky',
        'diemTB4',
        'diemTB10',
        'diemHB',
        'diemTL4',
        'diemTL10',
        'soTCDK',
        'soTCMoi',
        'soTCTLhocki',
        'soTCTL',
        'xeploai',
        'trangthai',
    ];
}
