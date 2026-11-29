<?php

namespace App\Entity;

use App\Traits\NestedTreeNodeTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $MauTieuChi_Id
 * @property string $TenTieuChi
 * @property string $TenKhongDau
 * @property float $SoDiem
 * @property bool $isDiemHocTap
 * @property string|null $Css
 * @property int|null $parent_id
 * @property int $_lft
 * @property int $_rgt
 */
/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class TieuChiChiTiet extends Model
{
    use SoftDeletes;
    use NestedTreeNodeTrait;

    protected $table = 'table_drl_tieuchichitiet';
    public static $snakeAttributes = false;

    protected $fillable = [
        'MauTieuChi_Id',        //        'TieuChiChiTiet_Id',
        'TenTieuChi',
        'TenKhongDau',
        'SoDiem',
        'isDiemHocTap',
        'Css',
    ];

    protected $casts = [
        'created_at' => 'timestamp',
        'updated_at' => 'timestamp',
        'isDiemHocTap' => 'boolean',
    ];

    protected $hidden = [
        'TenKhongDau', 'deleted_at', 'created_at', 'updated_at', 'parent_id', '_lft', '_rgt', 'MauTieuChi_Id',
    ];
}
