<?php

namespace App\Controller\CTSV;

use App\Controller\Base\AbstractCTSVController;
use Illuminate\Http\Request;
use App\Handler\CTSV\QuanLyLopHandler;
use App\DTO\CTSV\TrainingEvaluationDTO;

class AdQuanLyLop extends AbstractCTSVController
{
    private $handler;

    public function __construct(QuanLyLopHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function danhSach()
    {
        $data = $this->handler->getDanhSach();

        return view('Admin.QuanLyLop.DanhSachLop', $data);
    }

    public function chiTiet(Request $request, $lopId)
    {
        $listsinhvien = $this->handler->getChiTiet($lopId);

        return view('Admin.QuanLyLop.ChiTietLop')->with([
            'listsinhvien' => $listsinhvien,
            'lop_id' => $request->lop_id,
        ]);
    }

    public function khenThuongKyLuat(Request $request, $lopId)
    {
        $data = $this->handler->getKhenThuongKyLuat($lopId);

        return view('Admin.QuanLyLop.KhenThuongKyLuat')->with(array_merge($data, [
            'lop_id' => $request->lop_id,
        ]));
    }

    public function diemRenLuyen(Request $request, $lopId)
    {
        $dto = TrainingEvaluationDTO::fromRequest($request);
        $dto->lop_id = $lopId;

        $data = $this->handler->getDiemRenLuyen($dto);

        return view('Admin.QuanLyLop.DiemRenLuyen')->with(array_merge($data, [
            'lop_id' => $lopId,
            'namhoc_hocky' => $request->hocky, // Preserve for view match if needed
        ]));
    }

    public function banCanSu(Request $request, $lopId)
    {
        $bancansu = $this->handler->getBanCanSu($lopId);

        return view('Admin.QuanLyLop.BanCanSu')->with([
            'bancansu' => $bancansu,
            'lop_id' => $lopId,
        ]);
    }

    public function boNhiemBanCanSu(Request $request, $lopId)
    {
        $data = $this->handler->getBoNhiemBanCanSuData($lopId);

        return view('Admin.QuanLyLop.BoNhiemBanCanSu')->with(array_merge($data, [
            'lop_id' => $lopId,
        ]));
    }

    public function boNhiemBanCanSuStore(Request $request, $lopId)
    {
        $this->handler->boNhiemBanCanSuStore($lopId, $request->all());

        return back();
    }

    /**
     * Danh sách SV chưa thuộc lớp sinh hoạt nào.
     */
    public function svChuaCoLopView(Request $request)
    {
        $sinhvien = $this->handler->getSvChuaCoLop();

        return view('Admin.QuanLyLop.SvChuaCoLop', compact('sinhvien'));
    }
}
