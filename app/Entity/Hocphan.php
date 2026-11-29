<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Hocphan extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_hocphan';
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'mahocphan',
        'tenhocphan',
        'id_hocphan',
        'soTC',
        'trangthai',
        'khoa',
    ];
}
