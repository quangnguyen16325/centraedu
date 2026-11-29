<?php

namespace App\Handler\CTSV;

use App\Handler\BaseHandler;
use Illuminate\Support\Facades\DB;

class AdSuKienHandler extends BaseHandler
{
    public function getSuKienCreateData()
    {
        $khoa = DB::table('table_lopsh')->distinct()->get('khoaK');
        $lopsh = DB::table('table_lopsh')->get();

        foreach ($khoa as $key1 => $item1) {
            $lop = [];

            foreach ($lopsh as $key2 => $item2) {
                if ($item2->khoaK == $item1->khoaK) {
                    array_push($lop, $item2);
                }
            }
            $item1->lopsh = $lop;
        }

        return $khoa;
    }
}
