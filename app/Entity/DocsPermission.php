<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class DocsPermission extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_congvan_docpermission';

    public function detail()
    {
        return $this->belongsTo('App\CongVanDen', 'id_cong_van_den')->with('tasks');
    }

    public function user()
    {
        return $this->belongsTo('App\Entity\User', 'id_user');
    }
}
