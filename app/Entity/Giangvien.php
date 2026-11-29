<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Giangvien extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_giangvien';
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'ma_gv',
        'hodem',
        'ten',
        'donvi_id',
        'is_gv',
        'phongban_id',
        'doanthe_id',
        'username',
        'password',
        'ngaysinh',
        'phone',
        'phone_cq',
        'chucdanh',
        'ngach',
        'chuc_doanthe',
        'chuc_chinhquyen',
        'email',
        'avatar_url',
        'website',
        'scv',
        'scholar',
        'fields',
    ];
}
