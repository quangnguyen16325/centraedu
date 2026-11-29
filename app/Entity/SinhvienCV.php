<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class SinhvienCV extends Model
{
    protected $table = 'table_sinhvien_cv';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'masv',
        'facebook',
        'instagram',
        'github',
        'linkedin',
        'diachi_cv',
        'dienthoai_cv',
        'kynang',
        'ngoaingu',
        'kinhnghiem',
        'gioithieu',
        'email_cv',
        // Add other fields as per DB schema
    ];
}
