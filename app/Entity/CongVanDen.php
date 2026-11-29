<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class CongVanDen extends Model
{
    /**
     * @var string
     */
    protected $table = 'table_congvan_congvanden';

    /**
     * @var array<int, string>
     */
    protected $fillable = ['index', 'abstract', 'id_loai_cong_van', 'release_date', 'type',
     'effective_date', 'receive_date', 'summary', 'id_noi_ban_hanh', 'signed_by', 'local_index', ];

    public function from()
    {
        return $this->belongsTo('App\Entity\NoiBanHanh', 'id_noi_ban_hanh');
    }

    public function belongsToType()
    {
        return $this->belongsTo('App\Entity\LoaiCongVan', 'id_loai_cong_van');
    }

    public function filenames()
    {
        return $this->hasMany('App\Entity\File', 'id_cong_van');
    }
}
