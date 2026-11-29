<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class DM_LopHoc extends Model
{
    // use SoftDeletes;

    protected $table = 'table_lopsh';
    public static $snakeAttributes = false;

    protected $fillable = [
        // "id",
        // 'tenlop',
        // 'gv_id',
        // 'khoahoc_id',
        // 'loptruong_id',
        // 'khoaK',
        // 'namhoc',
        // 'ghichu',
        // 'trangthai'
    ];

    protected $casts = [
        'created_at' => 'timestamp',
        'updated_at' => 'timestamp',
    ];

    protected $hidden = [
        'deleted_at', 'created_at', 'updated_at', 'TenKhongDau',
    ];

    /**
     * Get the GV that owns the DM_LopHoc
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function GV()
    {
        return $this->belongsTo(GV::class, 'GV_Id');
    }

    public function roles()
    {
        return $this->hasMany(LopSHRole::class, 'lopsh_id');
    }
}
