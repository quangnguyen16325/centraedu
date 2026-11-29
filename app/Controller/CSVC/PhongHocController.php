<?php

namespace App\Controller\CSVC;

use App\Controller\Base\AbstractCSVCController;
use Illuminate\Http\Request;
use App\Handler\CSVC\PhongHocHandler;
use App\DTO\CSVC\RoomQueryDTO;
use App\Entity\Phong;

class PhongHocController extends AbstractCSVCController
{
    private $handler;

    public function __construct(PhongHocHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function dashboard()
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailcsvc')) {
            return redirect()->to('/admincp/');
        }

        $data = $this->handler->getDashboard();

        return view('csvc.phonghoc.dashboard', $data);
    }

    public function thongke(Request $request)
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailcsvc')) {
            return redirect()->to('/admincp/');
        }

        $loaiId = $request->get('loai');
        $data = $this->handler->getThongKe($loaiId);

        return view('csvc.phonghoc.getthongke', $data);
    }

    public function danhsach(Request $request, $id = null)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $dto = RoomQueryDTO::fromRequest($request, $id);
        $data = $this->handler->getDanhSach($dto);

        return view('csvc.phonghoc.getdanhsach', $data);
    }

    public function danhsachHienThi(Request $request, $id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $dto = RoomQueryDTO::fromRequest($request, $id);
        $data = $this->handler->getDanhSachHienThi($dto);

        return view('csvc.phonghoc.getdanhsachHienThi', $data);
    }

    public function getThongKeMoLop()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $data = $this->handler->getThongKeMoLop();

        return view('admincp.khaosat.get_thongke_molop', $data);
    }

    public function storePhanHoi(Request $request)
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailcsvc')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $data = $request->only(['phong_id', 'loai_phanhoi', 'noidung', 'nguoi_gui', 'vai_tro']);
        $feedback = $this->handler->storeFeedback($data);

        return response()->json(['success' => true, 'data' => $feedback]);
    }

    public function phanHoiList()
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailcsvc')) {
            return redirect()->to('/admincp/');
        }

        $phongs = Phong::query()->orderBy('tenphong')->get();

        return view('csvc.phonghoc.phanhoi', compact('phongs'));
    }
}
