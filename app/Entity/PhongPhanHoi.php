<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class PhongPhanHoi extends Model
{
    protected $table = 'table_phong_phanhoi';

    protected $fillable = [
        'phong_id',
        'loai_phanhoi',
        'noidung',
        'nguoi_gui',
        'vai_tro',
        'trangthai',
        'ghi_chu_xu_ly',
    ];

    public function phong()
    {
        return $this->belongsTo(Phong::class, 'phong_id', 'id');
    }
}
