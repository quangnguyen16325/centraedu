<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class File extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_congvan_files';
}
