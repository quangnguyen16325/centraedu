<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class LoaiCongVan extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_congvan_loaicongvan';
    public $timestamps = false;
}
