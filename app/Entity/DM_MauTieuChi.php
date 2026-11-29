<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class DM_MauTieuChi extends Model
{
    use SoftDeletes;

    protected $table = 'table_drl_dm_mautieuchi';
    public static $snakeAttributes = false;

    protected $fillable = [
        'TenMauTieuChi',
        'TenKhongDau',
        'TongSoDiem',
        'PhatHanh',
    ];

    protected $casts = [
        'created_at' => 'timestamp',
        'updated_at' => 'timestamp',
    ];

    protected $hidden = [
        'TenKhongDau', 'deleted_at',
    ];

    public function tieuChiChiTiet()
    {
        return $this->hasMany(TieuChiChiTiet::class, 'MauTieuChiChiTiet_Id');
    }
}
