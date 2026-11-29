<?php

namespace App\Controller\KhaoThi;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use App\Controller\Base\AbstractKhaoThiController;
use App\Handler\KhaoThi\NopDiemHandler;
use Illuminate\Http\Request;

use App\Helpers\CacheHelper;
class NopDiemController extends AbstractKhaoThiController
{
    protected $nopDiemHandler;

    public function __construct(NopDiemHandler $nopDiemHandler)
    {
        parent::__construct();
        $this->nopDiemHandler = $nopDiemHandler;
    }

    public function viewallgv()
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $namhoc = CacheHelper::get('config/namhh.json');

        if (session()->get('hocky')) {
            $namhoc->hocky = session()->get('hocky');
        }

        if (session()->get('namhoc')) {
            $namhoc->id = session()->get('namhoc');
        }

        $gvsRaw = $this->nopDiemHandler->getDsGiangVienNhapDiem($namhoc->id, $namhoc->hocky);
        $gvsData = [];

        foreach ($gvsRaw as $gv) {
            $lopsRaw = $this->nopDiemHandler->getDsLopHocPhanGV($gv->id, $namhoc->id, $namhoc->hocky);
            $lopsData = [];

            foreach ($lopsRaw as $l) {
                $status = $this->nopDiemHandler->getKhoaNhapDiemTatCaTrangThai($l->id);
                $khoaThanhPhan = null;
                $khoaGiuaKy = null;
                $khoaCuoiKy = null;

                if (count($status) > 0) {
                    $khoaGiuaKy = $status[0]->xacnhangiuaky;
                    $khoaThanhPhan = $status[0]->xacnhanthanhphan;
                    $khoaCuoiKy = $status[0]->xacnhancuoiky;
                }

                $sokhopRaw = $this->nopDiemHandler->getKhaoThiSokhop($l->id);
                $sokhop = $sokhopRaw ? $sokhopRaw->khaothi_sokhop : null;

                $lopsData[] = [
                    'id' => $l->id,
                    'malop' => $l->malop,
                    'tenlop' => $l->tenlop,
                    'xacnhangiuaky' => $khoaGiuaKy,
                    'xacnhanthanhphan' => $khoaThanhPhan,
                    'xacnhancuoiky' => $khoaCuoiKy,
                    'khaothi_sokhop' => $sokhop,
                ];
            }

            $gvsData[] = [
                'id' => $gv->id,
                'chucdanh' => $gv->chucdanh,
                'hodem' => $gv->hodem,
                'ten' => $gv->ten,
                'phone' => $gv->phone,
                'lops' => $lopsData,
            ];
        }

        return view('khaothi.nopdiem.viewnhapdiemgv', compact('gvsData'));
    }

    public function viewall(Request $req)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $namhoc = CacheHelper::get('config/namhh.json');

        if (session()->get('hocky')) {
            $namhoc->hocky = session()->get('hocky');
        }

        if (session()->get('namhoc')) {
            $namhoc->id = session()->get('namhoc');
        }

        $doan = CacheHelper::get('config/string_doan.json');
        $doan_value2 = explode(',', $doan->values);

        $gdtc = CacheHelper::get('config/string_gdtc.json');
        $gdtc_value2 = explode(',', $gdtc);

        $lophocphan = $this->nopDiemHandler->getViewAllLopHocPhan($namhoc->id, $namhoc->hocky, $doan_value2, $gdtc_value2);

        $trongsoMap = [];
        $khoadiemMap = [];

        foreach ($lophocphan as $lop) {
            $trongsoMap[$lop->idlop] = $this->nopDiemHandler->getTrongSoLhpAllKhoa($lop->id);
            $khoa = $this->nopDiemHandler->getKhoaNhapDiemTatCa($lop->idlop);
            $khoadiemMap[$lop->idlop] = count($khoa) > 0 ? $khoa[0] : null;
        }

        return view('khaothi.nopdiem.viewall', compact('req', 'lophocphan', 'trongsoMap', 'khoadiemMap'));
    }

    public function view($id)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $nhanbangdiem = $this->nopDiemHandler->getNhanBangDiem($id);

        return view('khaothi.nhanbangdiem.view', compact('nhanbangdiem'));
    }

    public function edit($id)
    {
        if (null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $email = session()->get('email');

        $gv = $this->nopDiemHandler->getGiangVienEdit($id);
        $dsDv = $this->nopDiemHandler->getDsDonVi();

        return view('canbo.thongtin.edit_canbo', compact('id', 'gv', 'dsDv'));
    }

    public function postedit(Request $Request, $id)
    {
        if (null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $email = session()->get('email');

        $data = [
            'hodem' => $Request->hodem,
            'ten' => $Request->ten,
            'username' => $Request->username,
            'phone' => $Request->phone,
            'chucdanh' => $Request->chucdanh,
            'email' => $Request->email,
            'donvi' => $Request->donvi,
        ];
        $this->nopDiemHandler->updateGiangVien($id, $data);

        return redirect()->route('canbo.viewcanbo', $id)->with(['flash_level' => 'success', 'flash_message' => 'Chỉnh sửa thành công cán bộ thành công!']);
    }

    public function luungay(Request $Request, $loai, $id)
    {
        if (null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $loai2 = '';

        if ('xacnhanthanhphan' == $loai) {
            $loai2 = 'Thành phần';
        }

        if ('xacnhangiuaky' == $loai) {
            $loai2 = 'Giữa kỳ';
        }

        if ('xacnhancuoiky' == $loai) {
            $loai2 = 'Cuối kỳ';
        }

        //KIEM TRA XEM THU DA CO CHUA
        $check = $this->nopDiemHandler->checkKhoaNhapDiem($id);

        if (null != $check) {
            if ('' != $Request->ngay) {
                $this->nopDiemHandler->updateKhoaNhapDiemWithNgay($loai, $Request->ngay, $id);
            } else {
                $this->nopDiemHandler->updateKhoaNhapDiemNow($loai, $id);
            }
        } else {
            //  die("da vao");
            //INSERT
            $this->nopDiemHandler->insertKhoaNhapDiem($loai, $Request->ngay, $id);
        }

        Session::flash('flash_message', 'Bạn đã thêm thực hiện xác nhận khóa điểm bảng điểm ' . $loai2 . '.<br/>Ngay từ bây giờ bạn có thể in bảng cứng. GV không được phép chỉnh sửa điểm khi đã bấm xác nhận.<br/>Nếu GV muốn chỉnh sửa điểm thì phải có Đơn được xác nhận từ Trưởng Khoa.');

        if ('xacnhanthanhphan' == $loai) {
            return redirect()->to('/gv/bang-diem-giua-ky/' . $id);
        }

        if ('xacnhancuoiky' == $loai) {
            return redirect()->to('/gv/bang-diem-cuoi-ky/' . $id);
        }

        return redirect()->to('gv/lophp');
    }
}
