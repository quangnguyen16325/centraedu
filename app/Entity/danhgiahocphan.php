<?php

namespace App\Entity;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class danhgiahocphan extends Model
{
    // use HasFactory;
    public $timestamps = false; //set time to false
    protected $fillable = [
        'id', 'phuongphapdanhgia', 'trongsobaidanhgia', 'cdr_hocphan', 'id_baidanhgia', 'id_baidanhgia_parent', 'id_hocphan', 'khungchuongtrinh',
    ];
    protected $primaryKey = 'id_hocphan';
    protected $table = 'table_danhgiahocphan';
}
