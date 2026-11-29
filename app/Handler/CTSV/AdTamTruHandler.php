<?php

namespace App\Handler\CTSV;

use App\Handler\BaseHandler;
use Illuminate\Support\Facades\DB;

class AdTamTruHandler extends BaseHandler
{
    public function getAllHocKy()
    {
        return DB::table('table_hocky')->get();
    }

    public function updateTamTruStatus($hockyId, $status)
    {
        return DB::table('table_hocky')->where('table_hocky.id', '=', $hockyId)->update(['tamtru' => $status]);
    }
}
