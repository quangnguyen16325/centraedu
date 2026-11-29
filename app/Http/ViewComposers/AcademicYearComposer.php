<?php

namespace App\Http\ViewComposers;


use App\Helpers\CacheHelper;
use App\Helpers\NamHocHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AcademicYearComposer
{
    /**
     * Share academic year layout data.
     *
     * @param View $view
     *
     * @return void
     */
    public function compose(View $view): void
    {
        $allnamhoc = json_decode(CacheHelper::getRaw('config/namhoc.json') ?? '');

        if (empty($allnamhoc)) {
            $allnamhoc = DB::table('table_namhoc_hocky')
                ->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
                ->where('trangthai', 0)
                ->orderBy('nambatdau', 'desc')
                ->get()
                ->toArray();
        }

        $nh_hienhanh2_raw = json_decode(CacheHelper::getRaw('config/namhh.json') ?? '', true);

        if (empty($nh_hienhanh2_raw)) {
            $activeTerm = DB::table('table_namhoc_hocky')
                ->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai', 'batdaunamhoc')
                ->where('hienhanh', 1)
                ->first();
            $nh_hienhanh2_raw = $activeTerm ? (array)$activeTerm : [];
        }

        $nh_helper = NamHocHelper::getPreferredNamHoc();

        if ($nh_helper) {
            $nh_hienhanh2_raw['hocky'] = $nh_helper['hocky'];
            $nh_hienhanh2_raw['id'] = $nh_helper['id'];
            $nh_hienhanh2_raw['nambatdau'] = $nh_helper['nambatdau'];
            $nh_hienhanh2_raw['namketthuc'] = $nh_helper['namketthuc'];
        }

        if (session()->get('hocky')) {
            $nh_hienhanh2_raw['hocky'] = session()->get('hocky');
        }

        if (session()->get('namhoc')) {
            $nh_hienhanh2_raw['id'] = session()->get('namhoc');
        }

        $selectedYearObj = null;

        if (!empty($nh_hienhanh2_raw['id'])) {
            foreach ($allnamhoc as $nn) {
                if ($nn->id == $nh_hienhanh2_raw['id'] && $nn->hocky == $nh_hienhanh2_raw['hocky']) {
                    $selectedYearObj = $nn;
                    break;
                }
            }
        }

        if ($selectedYearObj) {
            $nh_hienhanh2_raw['nambatdau'] = $selectedYearObj->nambatdau;
            $nh_hienhanh2_raw['namketthuc'] = $selectedYearObj->namketthuc;
        }

        $hk_name = isset($nh_hienhanh2_raw['hocky']) && $nh_hienhanh2_raw['hocky'] == 3 ? 'Hè' : ($nh_hienhanh2_raw['hocky'] ?? '');
        $currentLabel = 'Học kỳ ' . $hk_name . ' - ' . ($nh_hienhanh2_raw['nambatdau'] ?? '') . '-' . ($nh_hienhanh2_raw['namketthuc'] ?? '');

        $view->with('allnamhoc', $allnamhoc);
        $view->with('currentAcademicYearLabel', $currentLabel);

        $viewName = $view->getName();
        
        if (str_contains($viewName, 'ad_master')) {
            $view->with('nh_hienhanh2', $nh_hienhanh2_raw);
        } else {
            $view->with('nh_hienhanh2', (object)$nh_hienhanh2_raw);
        }
    }
}
