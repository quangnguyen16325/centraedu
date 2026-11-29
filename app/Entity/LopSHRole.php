<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

class LopSHRole extends Model
{
    protected $table = 'table_lopsh_roles';
    protected $primaryKey = 'id';

    protected $fillable = [
        'lopsh_id',
        'sinhvien_id',
        'role_id',
    ];

    const ROLE_LOP_TRUONG = 1;
    const ROLE_LOP_PHO = 2;
    const ROLE_BI_THU = 3;
    const ROLE_PHO_BI_THU = 4;
    const ROLE_UV_BCH = 5;

    public function sinhvien()
    {
        return $this->belongsTo(Sinhvien::class, 'sinhvien_id');
    }

    public function lopsh()
    {
        return $this->belongsTo(LopSH::class, 'lopsh_id');
    }
}
