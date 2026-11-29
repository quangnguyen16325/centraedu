<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Report extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_congvan_report';
}
