<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class ReportFile extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_congvan_reportfiles';
}
