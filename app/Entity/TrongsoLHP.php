<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class TrongsoLHP extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_trongso_lhp';
    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'id_lhp',
        'id_trongso',
        'trongso',
        'trangthai',
    ];
}
