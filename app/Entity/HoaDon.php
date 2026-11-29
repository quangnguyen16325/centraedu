<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class HoaDon extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_hocphi_loaikhoanthu';
    public $timestamps = false;
}
