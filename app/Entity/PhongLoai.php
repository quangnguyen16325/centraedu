<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class PhongLoai extends Model
{
    protected $table = 'table_phong_loai';

    protected $fillable = [
        'mota',
        'is_phong_lab',
    ];

    protected $casts = [
        'is_phong_lab' => 'boolean',
    ];

    public $timestamps = false;

    public function phongs()
    {
        return $this->hasMany(Phong::class, 'loai', 'id');
    }
}
