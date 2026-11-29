<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class HocphiNganh extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_hocphi_nganh';
    /**
     * @var array<int, string>
     */
    protected $fillable = [
    ];
}
