<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class LopSH extends Model
{
    protected $table = 'table_lopsh';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'tenlop',
        'khoa_id',
        'loptruong_id',
        'bithu_id',
        'gv_id',
        // Add other fields as per DB schema
    ];

    public function roles()
    {
        return $this->hasMany(LopSHRole::class, 'lopsh_id');
    }
}
