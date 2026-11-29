<?php

namespace App\Controller\TaiVu;

use App\Controller\Base\AbstractTaiVuController;
use App\Entity\HoaDon;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Handler\TaiVu\HocphiHandler;
use App\DTO\TaiVu\StudentTuitionQueryDTO;
use App\DTO\TaiVu\TuitionPaymentDTO;
use App\DTO\TaiVu\InvoiceQueryDTO;
use App\DTO\TaiVu\SpecialFeeInvoiceDTO;
use App\DTO\TaiVu\TuitionStatsQueryDTO;
use App\DTO\TaiVu\TuitionIssueCorrectionDTO;
use App\Helpers\CacheHelper;

class HocphiController extends AbstractTaiVuController
{
    private $handler;

    public function __construct(HocphiHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getForm()
    {
        if (null == session()->get('emailtv')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getTuitionFormData();

        return view('tv.hocphi.hocphiForm', $data);
    }

    public function getHPSV(Request $req)
    {
        if (!Auth::check()) {
            return redirect()->to('/admincp');
        }

        $dto = StudentTuitionQueryDTO::fromRequest($req);
        $data = $this->handler->getStudentTuitionData($dto);

        if (isset($data['error'])) {
            echo $data['error'];
            exit();
        }

        return view('tv.hocphi.ds-hocphi', $data);
    }

    public function getBienLai(Request $req)
    {
        if (null == session()->get('emailtv')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getReceiptData();
        $data['req'] = $req;

        return view('tv.hocphi.tra-cuu-bien-lai', $data);
    }

    public function postThuHocPhi(Request $req)
    {
        if (null == session()->get('emailtv')) {
            return redirect()->to('/admincp');
        }
        $email = session()->get('email');

        $user = $this->handler->getUserIdByEmail($email);

        $dto = TuitionPaymentDTO::fromRequest($req);

        return $this->handler->processTuitionPayment($dto, $user->id);
    }

    public function getXuatHoaDon(Request $req)
    {
        if (null == session()->get('emailctsv')) {
            if (null == session()->get('emailgv')) {
                return redirect()->to('/gv/');
            } else {
                return redirect()->to('/admincp/');
            }
        }

        $dto = InvoiceQueryDTO::fromRequest($req);
        $data = $this->handler->getInvoiceData($dto);

        if (isset($data['error'])) {
            exit($data['error']);
        }

        return view('tv.hocphi.hoadon', $data);
    }

    public function postXuatHoaDon(Request $req)
    {
        if (null == session()->get('emailtv')) {
            return redirect()->to('/admincp');
        }

        $dto = InvoiceQueryDTO::fromRequest($req);
        $data = $this->handler->createInvoiceFromFees($dto);

        if (isset($data['error'])) {
            exit($data['error']);
        }

        return view('tv.hocphi.hoadon', $data);
    }

    public function postXuatHoaDonKhac(Request $req)
    {
        if (null == session()->get('emailtv')) {
            return redirect()->to('/admincp');
        }

        $email = session()->get('email');
        $user = $this->handler->getUserIdByEmail($email);

        $dto = SpecialFeeInvoiceDTO::fromRequest($req);
        $data = $this->handler->createSpecialFeeInvoice($dto, $user->id);

        return view('tv.hocphi.hoadonkhac', $data);
    }

    public function getSuaHoaDon()
    {
        return redirect()->to('/admincp'); // Disabled as per original exit()
    }

    // ...

    public function getHPThongKe(Request $req)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        if (null == session()->get('emailtv')) {
            return redirect()->to('/admincp');
        }
        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $dto = TuitionStatsQueryDTO::fromRequest($req);

        if (!$dto->hocky) {
            $dto->hocky = ($nhHienhanh->hocky ?? null);
        }

        if (!$dto->namhoc) {
            $dto->namhoc = ($nhHienhanh->id ?? null);
        }

        $stats = $this->handler->getTuitionStats($dto);
        $dsdanop = $stats['dsdanop'];
        $dsdanopmoi = $stats['dsdanopmoi'];
        $dsdanophoclai = $stats['dsdanophoclai'];

        $khoankhac = $this->handler->getSpecialFees($dto, 2);
        $gdgp = $this->handler->getSpecialFees($dto, 3);

        $lop = $this->handler->getAllLopSinhHoat();
        $hoanlaiList = $this->handler->getFeeReductionsByTerm($dto->namhoc, $dto->hocky);

        return view('tv.hocphi.ds-da-nop', compact('namhoc', 'nhHienhanh', 'dsdanop', 'khoankhac', 'gdgp', 'dsdanophoclai', 'dsdanopmoi', 'lop', 'hoanlaiList'));
    }

    public function getHPThongKeHocMoi(Request $req)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        if (null == session()->get('emailtv')) {
            return redirect()->to('/admincp');
        }
        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $dto = TuitionStatsQueryDTO::fromRequest($req);

        if (!$dto->hocky) {
            $dto->hocky = ($nhHienhanh->hocky ?? null);
        }

        if (!$dto->namhoc) {
            $dto->namhoc = ($nhHienhanh->id ?? null);
        }

        if ('' != $dto->tenlop) {
            $stats = $this->handler->getTuitionStats($dto);
            $dsdanop = $stats['dsdanop'];

            $khoankhac = $this->handler->getSpecialFeesByClass($dto, 2);
            $gdgp = $this->handler->getSpecialFeesByClass($dto, 3);

            $dsdanopmoi = $stats['dsdanopmoi'];
            $dsdanophoclai = $stats['dsdanophoclai'];
        } else {
            $stats = $this->handler->getTuitionStats($dto);
            $dsdanop = $stats['dsdanop'];
            $dsdanopmoi = $stats['dsdanopmoi'];
            $dsdanophoclai = $stats['dsdanophoclai'];

            $khoankhac = $this->handler->getSpecialFees($dto, 2);
            $gdgp = $this->handler->getSpecialFees($dto, 3);
        }

        $lop = $this->handler->getAllLopSinhHoat();

        return view('tv.hocphi.ds-da-nop-hoc-moi', compact('namhoc', 'nhHienhanh', 'dsdanop', 'khoankhac', 'gdgp', 'dsdanophoclai', 'dsdanopmoi', 'lop'));
    }

    public function getHPThongKeHocLai(Request $req)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        if (null == session()->get('emailtv')) {
            return redirect()->to('/admincp');
        }
        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $dto = TuitionStatsQueryDTO::fromRequest($req);

        if (!$dto->hocky) {
            $dto->hocky = ($nhHienhanh->hocky ?? null);
        }

        if (!$dto->namhoc) {
            $dto->namhoc = ($nhHienhanh->id ?? null);
        }

        // Logic here mirroring getHPThongKeHocMoi
        if ('' != $dto->tenlop) {
            $stats = $this->handler->getTuitionStats($dto);
            $dsdanop = $stats['dsdanop'];
            $khoankhac = $this->handler->getSpecialFeesByClass($dto, 2);
            $gdgp = $this->handler->getSpecialFeesByClass($dto, 3);

            $dsdanopmoi = $stats['dsdanopmoi'];
            $dsdanophoclai = $stats['dsdanophoclai'];
        } else {
            $stats = $this->handler->getTuitionStats($dto);
            $dsdanop = $stats['dsdanop'];
            $dsdanopmoi = $stats['dsdanopmoi'];
            $dsdanophoclai = $stats['dsdanophoclai'];

            $khoankhac = $this->handler->getSpecialFees($dto, 2);
            $gdgp = $this->handler->getSpecialFees($dto, 3);
        }

        $lop = $this->handler->getAllLopSinhHoat();

        return view('tv.hocphi.ds-da-nop-hoc-lai', compact('namhoc', 'nhHienhanh', 'dsdanop', 'khoankhac', 'gdgp', 'dsdanophoclai', 'dsdanopmoi', 'lop'));
    }

    /*
    function getHPThongKe(Request $req){
      if (!Auth::check() || session()->get('email') == null){
            return redirect()->to('/');
        }
        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();
        $hoadon= HoaDon::select('*')->first();
         $hoadonlist;
         $hoadonall;
        if((isset($req->start)) && (isset($req->end))){

             $hoadonlist = Hocphi::select('*','table_sinhvien.hodem as hodemsv','table_sinhvien.ten as tensv')
                    ->join('table_sinhvien','table_sinhvien.masv','table_hocphi.masv')
                    ->join('users','table_hocphi.nguoithu','users.id')
                    ->join('table_giangvien','table_giangvien.username','users.username')
                    ->join('table_lophocphan','lophocphan_id','table_lophocphan.id')
                    ->groupBy('sobienlai')
                    ->where('namhoc_thuhocphi',$req->namhoc)
                    ->where('ngaythu','<=',$req->end)
                    ->where('ngaythu','>=',$req->start)
                    ->where('hocky_thuhocphi',$req->hocky)
                    ->groupBy('sobienlai')
                    ->get();
             $hoadonall = Hocphi::select('*','table_sinhvien.hodem as hodemsv','table_sinhvien.ten as tensv')
                    ->join('table_sinhvien','table_sinhvien.masv','table_hocphi.masv')
                      ->join('users','table_hocphi.nguoithu','users.id')
                    ->join('table_giangvien','table_giangvien.username','users.username')
                    ->join('table_lophocphan','lophocphan_id','table_lophocphan.id')
                    ->where('namhoc_thuhocphi',$req->namhoc)
                    ->where('ngaythu','<=',$req->end)
                    ->where('ngaythu','>=',$req->start)
                    ->where('hocky_thuhocphi',$req->hocky)
                    ->get();
        }
        else{

        $hoadonlist = Hocphi::select('*','table_sinhvien.hodem as hodemsv','table_sinhvien.ten as tensv')
                    ->join('table_sinhvien','table_sinhvien.masv','table_hocphi.masv')
                     ->join('users','table_hocphi.nguoithu','users.id')
                    ->join('table_giangvien','table_giangvien.username','users.username')
                    ->join('table_lophocphan','lophocphan_id','table_lophocphan.id')
                    ->where('namhoc_thuhocphi',$req->namhoc)
                    ->where('hocky_thuhocphi',$req->hocky)
                    ->groupBy('sobienlai')
                    ->get();

                    die();
         $hoadonall = Hocphi::select('*','table_sinhvien.hodem as hodemsv','table_sinhvien.ten as tensv')
                    ->join('table_sinhvien','table_sinhvien.masv','table_hocphi.masv')
                       ->join('users','table_hocphi.nguoithu','users.id')
                    ->join('table_giangvien','table_giangvien.username','users.username')
                    ->join('table_lophocphan','lophocphan_id','table_lophocphan.id')
                    ->where('namhoc_thuhocphi',$req->namhoc)
                    ->where('hocky_thuhocphi',$req->hocky)
                    ->get();
        }
        return view('tv.hocphi.ds-hoadon',compact('namhoc','nhHienhanh','hoadonlist','hoadon','hoadonall'));
    }

    function postCamThiDoHocPhi(Request $req){
        if (!Auth::check() || session()->get('email') == null){
            return redirect()->to('/');
        }
        $chuanop = Hocphi::select('*')
                ->where('hocky',$req->hocky)
                ->where('namhoc',$req->namhoc)
                ->whereNull('dathu')
                ->get();
        foreach ($chuanop as $sv) {
            $baymau = SVlophocphan::select('*')
                    ->where('hocky',$req->hocky)
                    ->where('namhoc',$req->namhoc)
                    ->where('masv',$sv->masv)
                    ->where('hocphan_id',$sv->hocphan_id)
                    ->first();
            $baymau->trangthai=0;
            $baymau->save();
        }
        return "OK";
    }
    */

    public function xoaHoaDon(Request $request)
    {
        if (null == session()->get('emailtv')) {
            return redirect()->to('/admincp');
        }

        $dto = TuitionIssueCorrectionDTO::fromRequest($request);

        $countcapnhattrangthai = $this->handler->deleteInvoice($dto);

        session()->flash('flash_message', 'Đã cập nhật ' . $countcapnhattrangthai . ' bản ghi!');

        return redirect()->back();
    }

    public function getHPThongKeBHYT(Request $req)
    {
        if (null == session()->get('emailtv')) {
            return redirect()->to('/admincp');
        }
        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $dto = TuitionStatsQueryDTO::fromRequest($req);

        if (!$dto->hocky) {
            $dto->hocky = ($nhHienhanh->hocky ?? null);
        }

        if (!$dto->namhoc) {
            $dto->namhoc = ($nhHienhanh->id ?? null);
        }

        $khoankhac = $this->handler->getBasicSpecialFeeList($dto, 2);
        $bhyt_diengiai = $this->handler->getBhytDescriptionsByTerm($dto->namhoc, $dto->hocky);

        return view('tv.hocphi.thongke.bhyt', compact('namhoc', 'nhHienhanh', 'khoankhac', 'bhyt_diengiai'));
    }

    public function getHPThongKeGDQP(Request $req)
    {
        if (null == session()->get('emailtv')) {
            return redirect()->to('/admincp');
        }
        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $dto = TuitionStatsQueryDTO::fromRequest($req);

        if (!$dto->hocky) {
            $dto->hocky = ($nhHienhanh->hocky ?? null);
        }

        if (!$dto->namhoc) {
            $dto->namhoc = ($nhHienhanh->id ?? null);
        }

        $khoankhac = $this->handler->getDetailedSpecialFeeList($dto, 2);

        $gdgp = $this->handler->getDetailedSpecialFeeList($dto, 3);

        return view('tv.hocphi.thongke.gdqp', compact('namhoc', 'nhHienhanh', 'khoankhac', 'gdgp'));
    }

    public function kiemtratructrac(Request $req)
    {
        $dto = TuitionStatsQueryDTO::fromRequest($req);
        $masv = $dto->masv;
        $danop = $this->handler->checkTuitionIssues($masv, $dto->hocky, $dto->namhoc);

        $nop = '';
        $i = 0;

        if (count($danop) > 0) {
            foreach ($danop as $d) {
                $i++;
                $nop .= $d->hocphan_id;

                if ('' == $d->hocphan_id) {
                    continue;
                }

                if ($i < count($danop)) {
                    $nop .= ',';
                }
            }
        }

        if (',' == substr($nop, -1)) {
            $nop = substr($nop, 0, -1);
        }

        if ('' != $nop) {
            $this->handler->updateTuitionStatus($masv, $dto->hocky, $dto->namhoc, $nop);
        }

        return redirect()->back();
    }

    public function kiemtratructrac_all(Request $req)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        $dto = TuitionStatsQueryDTO::fromRequest($req);
        $masv = $dto->masv;
        $masvs = explode('_', $masv);
        $count = 0;
        $counts = 0;

        foreach ($masvs as $masv) {
            if ('' == $masv) {
                continue;
            }
            $danop = $this->handler->checkTuitionIssues($masv, $dto->hocky, $dto->namhoc);

            $nop = '';
            $i = 0;

            if (count($danop) > 0) {
                foreach ($danop as $d) {
                    $i++;
                    $nop .= $d->hocphan_id;

                    if ('' == $d->hocphan_id) {
                        continue;
                    }

                    if ($i < count($danop)) {
                        $nop .= ',';
                        $count++;
                    }
                }
            }

            if (',' == substr($nop, -1)) {
                $nop = substr($nop, 0, -1);
            }

            if ('' != $nop) {
                $this->handler->updateTuitionStatus($masv, $dto->hocky, $dto->namhoc, $nop);
                $counts++;
            }
        }

        session()->flash('flash_message', 'Bạn đã cập nhật được ' . $counts . ' trường hợp bị trục trặc (' . $count . ' bản ghi được update)!');

        return redirect()->back();
    }

    public function getHPThongKeGDTC(Request $req)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        if (null == session()->get('emailtv')) {
            return redirect()->to('/admincp');
        }
        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $dto = TuitionStatsQueryDTO::fromRequest($req);

        if (!$dto->hocky) {
            $dto->hocky = ($nhHienhanh->hocky ?? null);
        }

        if (!$dto->namhoc) {
            $dto->namhoc = ($nhHienhanh->id ?? null);
        }

        // Original code had unused queries for dsdanopmoi and dsdanophoclai. Removed them.
        $gdtc = $this->handler->getGDTCStats($dto);

        return view('tv.hocphi.thongke.gdtc', compact('namhoc', 'nhHienhanh', 'gdtc', 'req'));
    }

    public function thongkeHPTrucTrac(Request $req)
    {
        ini_set('max_execution_time', 0);

        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $dto = TuitionStatsQueryDTO::fromRequest($req);

        if (!$dto->hocky) {
            $dto->hocky = ($nhHienhanh->hocky ?? null);
        }

        if (!$dto->namhoc) {
            $dto->namhoc = ($nhHienhanh->id ?? null);
        }

        if ('true' == $dto->cache) {
            $this->handler->getTuitionIssues($dto->namhoc, $dto->hocky, true);
            exit('Xong');
        }

        $data = $this->handler->getTuitionIssues($dto->namhoc, $dto->hocky, false);
        $tructrac1 = $data['tructrac1'];
        $tructrac2 = $data['tructrac2'];
        $matlop = $data['matlop'];

        return view('tv.hocphi.thongke.tructrac', compact('namhoc', 'nhHienhanh', 'tructrac1', 'tructrac2', 'matlop', 'req'));
    }

    public function khacPhucTrucTrac(Request $req)
    {
        $dto = TuitionIssueCorrectionDTO::fromRequest($req);

        $this->handler->fixTuitionIssue($dto);

        //session()->flash('flash_message', 'Đã cập nhật lại sinh viên về tình trạng học phí');
        //return redirect()->back();
        exit('Updated');
    }

    public function thongkeHPTrucTrac2(Request $req)
    {
        ini_set('max_execution_time', 0);

        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $dto = TuitionStatsQueryDTO::fromRequest($req);

        if (!$dto->hocky) {
            $dto->hocky = ($nhHienhanh->hocky ?? null);
        }

        if (!$dto->namhoc) {
            $dto->namhoc = ($nhHienhanh->id ?? null);
        }

        $tructrac2 = $this->handler->getTuitionIssuesType2($dto->namhoc, $dto->hocky);

        return view('tv.hocphi.thongke.tructrac2', compact('namhoc', 'nhHienhanh', 'tructrac2', 'req'));
    }

    public function getTuyenSinhRieng(Request $req)
    {
        ini_set('max_execution_time', 0);

        if (null == session()->get('emailtv') && null == session()->get('emailadmin') && null == session()->get('emailctsv')) {
            return redirect()->to('/admincp');
        }
        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $dto = TuitionStatsQueryDTO::fromRequest($req);

        if (!$dto->namhoc) {
            $dto->namhoc = ($nhHienhanh->id ?? null);
        }

        if (!$dto->hocky) {
            $dto->hocky = ($nhHienhanh->hocky ?? null);
        }

        $data = $this->handler->getTuyenSinhRiengData($dto);
        $tsr = $data['tsr'];
        $tsr_details = $data['tsr_details'];

        return view('tv.hocphi.thongke.tuyensinhrieng', compact('tsr', 'namhoc', 'req', 'nhHienhanh', 'tsr_details'));
    }

    public function getGiam(Request $req)
    {
        if (null == session()->get('emailtv') && null == session()->get('emailadmin') && null == session()->get('emailctsv')) {
            return redirect()->to('/admincp');
        }
        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $dto = TuitionStatsQueryDTO::fromRequest($req);

        if (!$dto->namhoc) {
            $dto->namhoc = ($nhHienhanh->id ?? null);
        }

        if (!$dto->hocky) {
            $dto->hocky = ($nhHienhanh->hocky ?? null);
        }

        $miengiam = $this->handler->getDiscounts($dto);

        return view('tv.hocphi.thongke.giam', compact('namhoc', 'nhHienhanh', 'miengiam', 'req'));
    }

    public function getThongKeMienGiam(Request $req)
    {
        if (null == session()->get('emailtv') && null == session()->get('emailadmin') && null == session()->get('emailctsv')) {
            return redirect()->to('/admincp');
        }
        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $dto = TuitionStatsQueryDTO::fromRequest($req);

        if (!$dto->namhoc) {
            $dto->namhoc = ($nhHienhanh->id ?? null);
        }

        if (!$dto->hocky) {
            $dto->hocky = ($nhHienhanh->hocky ?? null);
        }

        $miengiam = $this->handler->getExemptions($dto);
        $miengiam_details = $this->handler->getExemptionDetailsForStudents($miengiam, $dto->namhoc, $dto->hocky);

        return view('tv.hocphi.thongke.miengiam', compact('namhoc', 'nhHienhanh', 'miengiam', 'req', 'miengiam_details'));
    }

    public function getThongKeGiaHan(Request $req)
    {
        if (null == session()->get('emailtv') && null == session()->get('emailadmin') && null == session()->get('emailctsv')) {
            return redirect()->to('/admincp');
        }
        $namhoc = $this->handler->getNamHocList();

        $dsmiengiamfull = $this->handler->getFullExemptions();

        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $dto = TuitionStatsQueryDTO::fromRequest($req);

        if (!$dto->hocky) {
            $dto->hocky = ($nhHienhanh->hocky ?? null);
        }

        if (!$dto->namhoc) {
            $dto->namhoc = ($nhHienhanh->id ?? null);
        }

        //DANH SACH CAC SINH VIEN DUOC GIAM HOC PHI
        $dsmiengiam = $this->handler->getExemptionsByNamHocHocKy($dto->namhoc, $dto->hocky);
        CacheHelper::put('config/miengiam_' . $dto->namhoc . '_' . $dto->hocky . '.json', response()->json($dsmiengiam)->getContent());

        //DANH SACH CAC SINH VIEN GIA HAN

        $dsgiahan = $this->handler->getExtensionsSimple($dto->namhoc, $dto->hocky);

        CacheHelper::put('config/giahan_' . $dto->namhoc . '_' . $dto->hocky . '.json', response()->json($dsgiahan)->getContent());

        if (!$dto->hocky) {
            $dto->hocky = ($nhHienhanh->hocky ?? null);
        }

        if (!$dto->namhoc) {
            $dto->namhoc = ($nhHienhanh->id ?? null);
        }

        $giahan = $this->handler->getExtensions($dto);

        $dsdanopmoi = $this->handler->getPaidStudentsSimple($dto->namhoc, $dto->hocky);

        return view('tv.hocphi.thongke.giahan', compact('namhoc', 'nhHienhanh', 'giahan', 'dsdanopmoi'));
    }

    public function getXoaGiaHan(Request $req)
    {
        if (null == session()->get('emailtv') && null == session()->get('emailadmin') && null == session()->get('emailctsv')) {
            return redirect()->to('/admincp');
        }
        $dto = TuitionStatsQueryDTO::fromRequest($req);
        $masv = $dto->masv;
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        if (!$dto->hocky) {
            $dto->hocky = ($nhHienhanh->hocky ?? null);
        }

        if (!$dto->namhoc) {
            $dto->namhoc = ($nhHienhanh->id ?? null);
        }

        $this->handler->removeExtension($masv, $dto->namhoc, $dto->hocky);
        session()->flash('flash_message', 'Đã xóa sinh viên ra danh sách gia hạn');

        return redirect()->back();
    }

    public function getThemXoaGiaHan(Request $req)
    {
        if (null == session()->get('emailtv') && null == session()->get('emailadmin') && null == session()->get('emailctsv')) {
            return redirect()->to('/admincp');
        }
        $dto = TuitionStatsQueryDTO::fromRequest($req);
        $masv = $dto->masv;
        $mota = $dto->mota;

        $nhHienhanh = $this->handler->getNamHocHienHanh();

        if (!$dto->hocky) {
            $dto->hocky = ($nhHienhanh->hocky ?? null);
        }

        if (!$dto->namhoc) {
            $dto->namhoc = ($nhHienhanh->id ?? null);
        }

        if ('null' == $masv || 'null' == $mota) {
            session()->flash('flash_message', 'Vui lòng nhập lại chính xác thông tin');
        } else {
            $this->handler->addExtension($masv, $mota, $dto->namhoc, $dto->hocky);
            session()->flash('flash_message', 'Đã thêm sinh viên vào danh sách gia hạn');
        }

        return redirect()->back();
    }

    /**
     * Show the "Thêm gia hạn" page with tabs for single/batch import
     */
    public function getThemGiaHan()
    {
        if (null == session()->get('emailtv') && null == session()->get('emailadmin') && null == session()->get('emailctsv')) {
            return redirect()->to('/admincp');
        }
        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        return view('tv.hocphi.thongke.them-gia-han', compact('namhoc', 'nhHienhanh'));
    }

    /**
     * Handle single student gia hạn add (POST form)
     */
    public function postThemGiaHanSingle(Request $req)
    {
        if (null == session()->get('emailtv') && null == session()->get('emailadmin') && null == session()->get('emailctsv')) {
            return redirect()->to('/admincp');
        }

        $masv = strtoupper(trim($req->input('masv')));
        $mota = trim($req->input('mota'));
        $namhoc = $req->input('namhoc');
        $hocky = $req->input('hocky');

        $nhHienhanh = $this->handler->getNamHocHienHanh();

        if (!$hocky) {
            $hocky = ($nhHienhanh->hocky ?? null);
        }

        if (!$namhoc) {
            $namhoc = ($nhHienhanh->id ?? null);
        }

        if (!$masv || !$mota) {
            session()->flash('flash_message', 'Vui lòng nhập đầy đủ thông tin mã SV và lý do gia hạn.');

            return redirect()->back();
        }

        // Check student exists
        $sv = $this->handler->findStudentBasicByMasv($masv);

        if (!$sv) {
            session()->flash('flash_message', 'Không tìm thấy sinh viên với mã: ' . $masv);

            return redirect()->back();
        }

        $this->handler->addExtension($masv, $mota, $namhoc, $hocky);
        session()->flash('flash_message', 'Đã thêm sinh viên ' . $masv . ' vào danh sách gia hạn.');

        return redirect()->route('ad.getMienGiamGiaHan', ['namhoc' => $namhoc, 'hocky' => $hocky]);
    }

    /**
     * Handle batch CSV import for gia hạn (JSON API)
     */
    public function postThemGiaHanBatch(Request $req)
    {
        if (null == session()->get('emailtv') && null == session()->get('emailadmin') && null == session()->get('emailctsv')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $rows = $req->input('rows', []);
        $namhoc = $req->input('namhoc');
        $hocky = $req->input('hocky');

        $nhHienhanh = $this->handler->getNamHocHienHanh();

        if (!$hocky) {
            $hocky = ($nhHienhanh->hocky ?? null);
        }

        if (!$namhoc) {
            $namhoc = ($nhHienhanh->id ?? null);
        }

        $inserted = 0;
        $skipped = 0;

        foreach ($rows as $row) {
            $masv = strtoupper(trim($row['masv'] ?? ''));
            $description = trim($row['description'] ?? '');

            if (!$masv || !$description) {
                $skipped++;
                continue;
            }

            // Check student exists
            $sv = $this->handler->findStudentBasicByMasv($masv);

            if (!$sv) {
                $skipped++;
                continue;
            }

            // Check if already exists in gia hạn for this term
            if ($this->handler->hasExtensionForTerm($masv, $namhoc, $hocky)) {
                $skipped++;
                continue;
            }

            $this->handler->addExtension($masv, $description, $namhoc, $hocky);
            $inserted++;
        }

        return response()->json([
            'inserted' => $inserted,
            'skipped' => $skipped,
        ]);
    }

    /**
     * AJAX: Check if a student exists by masv
     */
    public function checkSVExists(Request $req)
    {
        $masv = strtoupper(trim($req->input('masv', '')));

        if (!$masv) {
            return response()->json(['exists' => false]);
        }

        $sv = $this->handler->findStudentBasicByMasv($masv);

        if ($sv) {
            return response()->json(['exists' => true, 'name' => $sv->hodem . ' ' . $sv->ten]);
        }

        return response()->json(['exists' => false]);
    }

    public function cacheNo(Request $req)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $dto = TuitionStatsQueryDTO::fromRequest($req);

        if (!$dto->hocky) {
            $dto->hocky = ($nhHienhanh->hocky ?? null);
        }

        if (!$dto->namhoc) {
            $dto->namhoc = ($nhHienhanh->id ?? null);
        }

        $dssvlsh = CacheHelper::get('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/dssvlsh.json');

        if (empty($dssvlsh)) {
            $dssvlsh = $this->handler->getEnrolledStudentsForTuitionCache($dto->namhoc, $dto->hocky);

            if ($dssvlsh->isEmpty()) {
                return view('tv.hocphi.luu_cache', [
                    'namhoc' => $namhoc,
                    'nhHienhanh' => $nhHienhanh,
                    'cacheEmpty' => true,
                    'hocky' => $dto->hocky,
                    'namhocId' => $dto->namhoc,
                    'themmoi' => 0,
                ]);
            }

            // Save the generated dssvlsh.json to cache
            CacheHelper::put(
                'hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/dssvlsh.json',
                response()->json($dssvlsh)->getContent()
            );
        }

        $themmoi = 0;

        foreach ($dssvlsh as $item) {
            $hocphi = $this->handler->getSvLopHocPhanList($item->masv, $dto->namhoc, $dto->hocky);
            CacheHelper::put('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/' . $item->masv . '.json', response()->json($hocphi)->getContent());
            $themmoi++;

            $khoiluong = $this->handler->getKhoiLuongSV($item->masv, $dto->namhoc, $dto->hocky);
            CacheHelper::put('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/khoiluong_' . $item->masv . '.json', response()->json($khoiluong)->getContent());
            $themmoi++;
        }

        return view('tv.hocphi.luu_cache', [
            'namhoc' => $namhoc,
            'nhHienhanh' => $nhHienhanh,
            'cacheEmpty' => false,
            'hocky' => $dto->hocky,
            'namhocId' => $dto->namhoc,
            'themmoi' => $themmoi,
        ]);
    }

    public function ajaxCacheNo(Request $req)
    {
        ini_set('max_execution_time', 0);
        $dto = TuitionStatsQueryDTO::fromRequest($req);
        $hocphi = $this->handler->getSvLopHocPhanList($dto->masv, $dto->namhoc, $dto->hocky);

        // WRITE CACHE
        CacheHelper::put('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/' . $dto->masv . '.json', response()->json($hocphi)->getContent());
    }

    public function thongkeNoHP(Request $req)
    {
        ignore_user_abort(true);
        ini_set('max_execution_time', 0);

        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $dto = TuitionStatsQueryDTO::fromRequest($req);

        if (!$dto->hocky) {
            $dto->hocky = ($nhHienhanh->hocky ?? null);
        }

        if (!$dto->namhoc) {
            $dto->namhoc = ($nhHienhanh->id ?? null);
        }

        // Override nhHienhanh with dto values so view filter shows correct selection
        if (isset($nhHienhanh)) {
            $nhHienhanh->hocky = $dto->hocky;
            $nhHienhanh->id = $dto->namhoc;
        }

        if ('' != $dto->lopsh_id) {
            $dssvlsh = $this->handler->getDSSVLSH($dto->lopsh_id, $dto->namhoc, $dto->hocky);
            $lopsh = $this->handler->getLopSHById($dto->lopsh_id);

            if (null != $lopsh) {
                $arrayId = [];
                $email = session()->get('email');
                $ttGv = $this->handler->getGiangVienByEmail($email);

                $lopsh2 = $this->handler->getLopSHByGV($ttGv->id);

                foreach ($lopsh2 as $ab) {
                    $arrayId[] = $ab->id;
                }

                if (in_array($lopsh[0]->bid, $arrayId)) {
                } else {
                    exit('');
                }
            }
        } else {
            //read cache
            $dssvlsh = CacheHelper::get('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/dssvlsh.json') ?? [];
            $lopsh = '';
        }
        $dsmien = null;
        $dsgiahan = null;
        $dshocvu = null;
        $dsdanophocphi = null;
        $sv = null;
        $tuyensinhrieng = null;

        if (CacheHelper::exists('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/dsmien.json')) {
            $dsmien = CacheHelper::get('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/dsmien.json');
        }

        if (CacheHelper::exists('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/dsgiahan.json')) {
            $dsgiahan = CacheHelper::get('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/dsgiahan.json');
        }

        if (CacheHelper::exists('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/dshocvu.json')) {
            $dshocvu = CacheHelper::get('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/dshocvu.json');
        }

        if (CacheHelper::exists('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/dsdanophocphi.json')) {
            $dsdanophocphi = CacheHelper::get('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/dsdanophocphi.json');
        }

        if (CacheHelper::exists('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/sv.json')) {
            $sv = CacheHelper::get('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/sv.json');
        }

        if (CacheHelper::exists('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/tuyensinhrieng.json')) {
            $tuyensinhrieng = CacheHelper::get('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/tuyensinhrieng.json');
        }

        $hoadon_map = $this->handler->getUnitPriceMapByNamHoc($dto->namhoc);

        return view('tv.hocphi.thongke.notien', compact('namhoc', 'nhHienhanh', 'dsdanophocphi', 'dssvlsh', 'dsmien', 'dsgiahan', 'dshocvu', 'sv', 'tuyensinhrieng', 'lopsh', 'hoadon_map'));
    }

    public function thongkeNoHP_Excel(Request $req)
    {
        ignore_user_abort(true);
        ini_set('max_execution_time', 0);

        $namhoc = $this->handler->getNamHocList();
        $nhHienhanh = $this->handler->getNamHocHienHanh();

        $dto = TuitionStatsQueryDTO::fromRequest($req);

        if (!$dto->hocky) {
            $dto->hocky = ($nhHienhanh->hocky ?? null);
        }

        if (!$dto->namhoc) {
            $dto->namhoc = ($nhHienhanh->id ?? null);
        }

        if ('' != $dto->lopsh_id) {
            $dssvlsh = $this->handler->getDSSVLSH($dto->lopsh_id, $dto->namhoc, $dto->hocky);

            $lopsh = $this->handler->getLopSHById($dto->lopsh_id);
        } else {
            //read cache
            $dssvlsh = CacheHelper::get('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/dssvlsh.json') ?? [];
            $lopsh = '';
        }

        $dsmien = null;
        $dsgiahan = null;
        $dshocvu = null;
        $dsdanophocphi = null;
        $sv = null;
        $tuyensinhrieng = null;

        if (CacheHelper::exists('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/dsmien.json')) {
            $dsmien = CacheHelper::get('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/dsmien.json');
        }

        if (CacheHelper::exists('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/dsgiahan.json')) {
            $dsgiahan = CacheHelper::get('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/dsgiahan.json');
        }

        if (CacheHelper::exists('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/dshocvu.json')) {
            $dshocvu = CacheHelper::get('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/dshocvu.json');
        }

        if (CacheHelper::exists('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/dsdanophocphi.json')) {
            $dsdanophocphi = CacheHelper::get('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/dsdanophocphi.json');
        }

        if (CacheHelper::exists('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/sv.json')) {
            $sv = CacheHelper::get('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/sv.json');
        }

        if (CacheHelper::exists('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/tuyensinhrieng.json')) {
            $tuyensinhrieng = CacheHelper::get('hocphi/' . $dto->namhoc . '_' . $dto->hocky . '/tuyensinhrieng.json');
        }

        $hoadon_map = $this->handler->getUnitPriceMapByNamHoc($nhHienhanh->id ?? null);

        return view('tv.hocphi.thongke.notien_excel', compact('namhoc', 'nhHienhanh', 'dsdanophocphi', 'dssvlsh', 'dsmien', 'dsgiahan', 'dshocvu', 'sv', 'tuyensinhrieng', 'lopsh', 'hoadon_map'));
    }
}
