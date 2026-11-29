<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * SV Model - Sinh Viên (Student)
 *
 * @property int $id
 * @property string $MaSV
 * @property int $LopHoc_Id
 * @property string $HoTen
 * @property string $Email
 */
/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class SV extends Model
{
    use SoftDeletes;

    protected $table = 'table_sinhvien';
    public static $snakeAttributes = false;

    protected $fillable = [
        'MaSV',
        'LopHoc_Id',
        'HoTen',
        'Email',
    ];

    protected $casts = [
        'created_at' => 'timestamp',
        'updated_at' => 'timestamp',
    ];

    protected $hidden = [
        'deleted_at',
        'created_at',
        'updated_at',
    ];

    /**
     * Get the LopHoc that owns the SV
     */
    public function lopHoc()
    {
        return $this->belongsTo(DM_LopHoc::class, 'LopHoc_Id');
    }
}
