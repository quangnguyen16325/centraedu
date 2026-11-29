<?php

namespace App\Handler\SV;

use App\Entity\DanhGiaRenLuyen;

class SvDanhGiaRenLuyenHandler
{
    /**
     * Get student conduct assessment list
     *
     * @param string $masv
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAssessmentList($masv)
    {
        return DanhGiaRenLuyen::query()->join('table_hocky', 'table_hocky.id', '=', 'table_dgrl.hocky_id')
            ->where('table_dgrl.masv', '=', $masv)
            ->get();
    }
}
