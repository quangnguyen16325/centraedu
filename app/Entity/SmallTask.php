<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class SmallTask extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_congvan_smalltasks';

    public $fillable = ['id_department', 'id_cong_van_den', 'content', 'deadline', 'id_user_to'];
    public $attributes = ['status' => 0];

    public function worker()
    {
        return $this->belongsTo('App\Entity\User', 'id_user_to');
    }
}
