<?php

namespace App\Controller\TaiVu;

use App\Controller\Base\AbstractTaiVuController;
use Illuminate\Http\Request;
use App\Handler\TaiVu\ThietLapHandler;

class ThietLapController extends AbstractTaiVuController
{
    private $handler;

    public function __construct(ThietLapHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function xemdongia(Request $request)
    {
        if (null == session()->get('emailtv')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getDonGia($request);

        return view('tv.thietlap.dongia', $data);
    }

    public function xemdongiaDS(Request $request, $courseId, $fieldId)
    {
        if (null == session()->get('emailtv')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getDonGiaDS($courseId, $fieldId);

        return view('tv.thietlap.dongia_ds', $data);
    }

    public function xemdongiaHinhThuc(Request $request)
    {
        if (null == session()->get('emailtv')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getDonGiaHinhThuc();

        return view('tv.thietlap.dongia_hinhthuc', $data);
    }

    public function xemdongiaKhoaHoc(Request $request)
    {
        if (null == session()->get('emailtv')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getDonGiaKhoaHoc($request);

        return view('tv.thietlap.dongia_khoahoc', $data);
    }

    public function getThietLap(Request $request)
    {
        if (null == session()->get('emailtv')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getThietLap();

        return view('tv.thietlap.thoigiannop', $data);
    }

    /**
     * @param Request $request
     */
    public function postThietLap(Request $request)
    {
        if (null == session()->get('emailtv')) {
            return redirect()->to('/admincp');
        }

        /** @var string $startDate */
        $startDate = $request->input('ngaybatdau', '');
        /** @var string $endDate */
        $endDate = $request->input('ngayketthuc', '');

        $data = $this->handler->updateThietLap($startDate, $endDate);

        return view('tv.thietlap.thoigiannop', $data);
    }

    /**
     * @param Request $request
     */
    public function capnhatDongia(Request $request)
    {
        if (null == session()->get('emailtv')) {
            return redirect()->to('/admincp');
        }
        /** @var int $id */
        $id = $request->input('id', 0);
        /** @var float $newPrice */
        $newPrice = $request->input('price', 0);

        return $this->handler->updateDonGia($id, $newPrice);
    }

    /**
     * @param Request $request
     * @param int $id
     */
    public function updateGiam(Request $request, $id)
    {
        if (null == session()->get('emailtv')) {
            return redirect()->to('/admincp');
        }

        /** @var string|null $cache */
        $cache = $request->input('cache', '');

        $data = $this->handler->updateGiam($cache);

        return view('tv.thietlap.thongke_khoiluongtong', $data);
    }

    public function updateGiam2(Request $request, $id)
    {
        if (null == session()->get('emailtv')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->updateGiam2();

        return view('tv.thietlap.thongke_khoiluongtong2', $data);
    }
}
