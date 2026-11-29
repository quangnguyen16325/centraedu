<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class GiangVienChucNang extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_giangvien_chucnang';
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'id_gv',
        'chucnangquanly',
        'chucnanggiangday',
        'chucnangnghiencuukhoahoc',
        'chucnangphucvucongdong',
        'dateUpdated',
    ];
}
