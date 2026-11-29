<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Phong extends Model
{
    protected $table = 'table_phong';

    protected $fillable = [
        'tenphong',
        'tenkhu',
        'loai',
        'loaiphong',
        'socho',
        'maychieu',
        'dieuhoa',
        'loa',
        'ghichu',
        'phongonline',
        'trangthai',
    ];

    protected $casts = [
        'maychieu' => 'boolean',
        'dieuhoa' => 'boolean',
        'loa' => 'boolean',
        'trangthai' => 'boolean',
    ];

    public $timestamps = false;

    /**
     * Relationship to room type (table_phong_loai)
     */
    public function loaiPhong()
    {
        return $this->belongsTo(PhongLoai::class, 'loai', 'id');
    }
}
