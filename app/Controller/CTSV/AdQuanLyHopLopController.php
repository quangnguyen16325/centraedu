<?php

namespace App\Controller\CTSV;

use App\Controller\Base\AbstractCTSVController;
use App\Handler\CTSV\AdQuanLyHopLopHandler;
use App\DTO\CTSV\MeetingFilterDTO;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdQuanLyHopLopController extends AbstractCTSVController
{
    protected $handler;

    public function __construct(AdQuanLyHopLopHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function listHopLopIndex(Request $request, $namhoc = null, $hocky = null)
    {
        $dto = MeetingFilterDTO::fromRequest($request, $namhoc, $hocky);
        $data = $this->handler->getHopLopIndexData($dto);

        return view('ctsv.hoplop.ListBienBan')->with($data);
    }

    public function listPhanHoiIndex(Request $request, $namhoc = null, $hocky = null)
    {
        if (null == session()->get('emailctsv') && null == session()->get('emailgv')) {
            return redirect()->to('/admincp/');
        }

        $email = session()->get('email');
        $ttGv = $this->handler->getTeacherByEmail($email);

        $dto = MeetingFilterDTO::fromRequest($request, $namhoc, $hocky);
        $data = $this->handler->getPhanHoiIndexData($dto);
        $data['ttGv'] = $ttGv;

        return view('ctsv.hoplop.ListPhanHoi')->with($data);
    }

    public function xemBienBanIndex(Request $request, $id)
    {
        $data = $this->handler->getBienBanDetails($request->id);

        //Thong tin ban can su
        $cansu = $this->handler->getClassOfficers($data->lopsh);

        return view('gvcn.hoplop.XemBienBan')->with([
            'id' => $id,
            'data' => $data,
            'cansu' => $cansu,
        ]);
    }

    public function getLinkBienBan(Request $request)
    {
        return redirect(route('ad.hoplop.listhoplop', ['namhoc' => $request->namhoc, 'hocky' => $request->hocky]));
    }

    public function getLinkPhanHoi(Request $request)
    {
        return redirect(route('ad.hoplop.tonghopphanhoi', ['namhoc' => $request->namhoc, 'hocky' => $request->hocky]));
    }

    public function getLinkDuKien(Request $request)
    {
        return redirect(route('ad.hoplop.noidungdukien', ['namhoc' => $request->namhoc, 'hocky' => $request->hocky]));
    }

    /**
     * NHÓM ROUTE XỬ LÝ
     * Phản hồi góp ý từ biên bản
     * @param $id int Mã biên bản
     */
    public function phanHoi(Request $request, $id)
    {
        $this->handler->updatePhanHoi($request->id, 'phanhoi', $request->phanhoi);

        return redirect()->back();
    }

    public function phanHoi2(Request $request, $id)
    {
        $this->handler->updatePhanHoi($request->id, 'phanhoi_khoa', $request->phanhoi_khoa);

        return redirect()->back();
    }

    public function phanHoi3(Request $request, $id)
    {
        $this->handler->updatePhanHoi($request->id, 'phanhoi_truong', $request->phanhoi_truong);

        return redirect()->back();
    }

    /**
     * NHÓM ROUTE XỬ LÝ
     * Duyệt GVCN
     * @param $id int Mã biên bản
     */
    public function duyetGvcn(Request $request, $id)
    {
        $this->handler->toggleApproval($id, 'xacnhan_gvcn');

        return back();
    }

    /**
     * NHÓM ROUTE XỬ LÝ
     * Duyệt Khoa
     * @param $id int Mã biên bản
     */
    public function duyetKhoa(Request $request, $id)
    {
        $this->handler->toggleApproval($id, 'xacnhan_khoa');

        return back();
    }

    /**
     * NHÓM ROUTE XỬ LÝ
     * Duyệt CTSV
     * @param $id int Mã biên bản
     */
    public function duyetCTSV(Request $request, $id)
    {
        $this->handler->toggleApproval($id, 'xacnhan_ctsv');

        return back();
    }

    /**
     * NHÓM ROUTE XỬ LÝ
     * Duyệt CTSV
     * @param $id int Mã biên bản
     */
    public function duyetBgh(Request $request, $id)
    {
        $this->handler->toggleApproval($id, 'xacnhan_bgh');

        return back();
    }

    public function noiDungDeXuatIndex(Request $request, $namhoc = null, $hocky = null)
    {
        $dto = MeetingFilterDTO::fromRequest($request, $namhoc, $hocky);
        $data = $this->handler->getDeXuatIndexData($dto);

        return view('ctsv.hoplop.ListDeXuat')->with($data);
    }

    public function duKienStore(Request $request)
    {
        $data = [
            'namhoc' => $request->namhoc,
            'hocky' => $request->hocky,
            'thang' => $request->thang,
            'noidung' => $request->noidung,
            'created_at' => Carbon::now(),
        ];

        $insert = $this->handler->createDuKien($data);

        return back();
    }

    public function duKienUpdate(Request $request)
    {
        $data = [
            'noidung' => $request->noidung,
            'updated_at' => Carbon::now(),
        ];

        $update = $this->handler->updateDuKien($request->id, $data);

        return back();
    }
}
