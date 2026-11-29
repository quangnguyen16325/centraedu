<?php

namespace App\Controller\CTSV;

use App\Controller\Base\AbstractCTSVController;

/**
 * Stub controller for Thu Tuc / Don Tu management
 * TODO: Implement all methods for the document management system
 */
class AdDonTuController extends AbstractCTSVController
{
    public function themDonIndex()
    {
        return view('errors.coming_soon', ['message' => 'Chức năng đang phát triển']);
    }

    public function maudonStore()
    {
        return redirect()->back();
    }

    public function danhSachMauView()
    {
        return view('errors.coming_soon', ['message' => 'Chức năng đang phát triển']);
    }

    public function chiTietMauView($mauId)
    {
        return view('errors.coming_soon', ['message' => 'Chức năng đang phát triển']);
    }

    public function maudonUpdate($mauId)
    {
        return redirect()->back();
    }

    public function xoaMau($mauId)
    {
        return redirect()->back();
    }

    public function ajaxTruong()
    {
        return response()->json([]);
    }

    public function ajaxSearchTruong()
    {
        return response()->json([]);
    }

    public function truongStore()
    {
        return redirect()->back();
    }

    public function danhSachHoSoIndex()
    {
        return view('errors.coming_soon', ['message' => 'Chức năng đang phát triển']);
    }

    public function ajaxDsHoSo()
    {
        return response()->json([]);
    }

    public function xemHoSo($donId)
    {
        return view('errors.coming_soon', ['message' => 'Chức năng đang phát triển']);
    }

    public function tiepNhanHoSo($donId)
    {
        return redirect()->back();
    }

    public function chuyenTiep($donId)
    {
        return redirect()->back();
    }

    public function duyet($donId)
    {
        return redirect()->back();
    }

    public function daXacNhan($donId)
    {
        return redirect()->back();
    }

    public function kinhanHoSo($donId)
    {
        return redirect()->back();
    }

    public function tuChoiHoSo($donId)
    {
        return redirect()->back();
    }

    public function thuTucDashboard()
    {
        return view('errors.coming_soon', ['message' => 'Chức năng đang phát triển']);
    }
}
