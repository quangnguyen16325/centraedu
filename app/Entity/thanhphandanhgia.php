<?php

namespace App\Entity;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class thanhphandanhgia extends Model
{
    // use HasFactory;
    public $timestamps = false; //set time to false
    protected $fillable = [
        'id', 'ten_thanhphandanhgia', 'id_baidanhgia',
    ];
    protected $primaryKey = 'id';
    protected $table = 'table_thanhphandanhgia';
}
