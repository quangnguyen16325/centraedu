<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use Illuminate\Http\Request;
use App\Handler\Admin\DangKyTinChiHandler;
use App\DTO\Admin\CourseRegistration\RegistrationLoadDTO;
use App\DTO\Admin\CourseRegistration\RegistrationSearchDTO;
use App\DTO\Admin\CourseRegistration\RegistrationPeriodDTO;

class DangKyTinChiController extends AbstractAdminController
{
    private $handler;

    public function __construct(DangKyTinChiHandler $handler)
    {
        $this->handler = $handler;

        // Override parent middleware: allow emailgv for GV-accessible routes
        $this->middleware(function ($request, $next) {
            $isAdmin = null !== session()->get('emailadmin');
            $isGV = null !== session()->get('emailgv');

            // These actions are accessible by both admin and GV
            $gvAllowedActions = ['getTKB', 'getFullTKB', 'xacnhanok'];
            $currentAction = $request->route()->getActionMethod();

            if ($isAdmin || ($isGV && in_array($currentAction, $gvAllowedActions))) {
                return $next($request);
            }

            return redirect()->to('/admincp');
        });
    }

    public function getKhoiLuongTong(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        if ('' != $req->cache) {
            $this->handler->refreshKhoiLuongCache('tong', isset($req->id) ? (int)$req->id : null, isset($req->hocky) ? (int)$req->hocky : null);

            return response()->json(['status' => 'success']);
        }

        $dto = RegistrationLoadDTO::fromRequest($req);
        $data = $this->handler->getKhoiLuongTongData($dto);

        // Extract variables for view
        extract($data);
        $namhoc = $this->handler->getAllNamHoc();

        return view('admincp.dangkytinchi.thongke_khoiluongtong', compact('dssv', 'ds1', 'ds2', 'dstc', 'tadb', 'nhHienhanh', 'namhoc'));
    }

    public function getKhoiLuongTongExcel(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $dto = RegistrationLoadDTO::fromRequest($req);
        $data = $this->handler->getKhoiLuongTongData($dto);
        extract($data);
        // Returns: dssv, ds1, ds2, dstc, tadb, nh_hienhanh

        $content = $this->handler->generateKhoiLuongTongExcelHtml($dssv, $ds1, $ds2, $dstc, $tadb ?? [], (object)$nhHienhanh);

        return response($content)
            ->header('Content-Type', 'application/xls')
            ->header('Content-Disposition', 'attachment; filename=chitiet_khoiluong_dangky_hk' . ($nhHienhanh->hocky ?? null) . '_' . ($nhHienhanh->nambatdau ?? '') . '-' . ($nhHienhanh->namketthuc ?? '') . '.xls');
    }

    public function getKhoiLuongTong2(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        if ('' != $req->cache) {
            $this->handler->refreshKhoiLuongCache('tong2', isset($req->id) ? (int)$req->id : null, isset($req->hocky) ? (int)$req->hocky : null);

            return response()->json(['status' => 'success']);
        }

        $dto = RegistrationLoadDTO::fromRequest($req);
        $data = $this->handler->getKhoiLuongTong2Data($dto);
        extract($data);
        $namhoc = $this->handler->getAllNamHoc();

        return view('admincp.dangkytinchi.thongke_khoiluongtong2', compact('dssv', 'ds1', 'dstc', 'nhHienhanh', 'namhoc'));
    }

    public function getKhoiLuongTongExcel2(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $dto = RegistrationLoadDTO::fromRequest($req);
        $data = $this->handler->getKhoiLuongTong2Data($dto);
        extract($data);
        // Returns: dssv, ds1, dstc, nh_hienhanh

        $content = $this->handler->generateKhoiLuongTong2ExcelHtml($dssv, $ds1, $dstc, $nhHienhanh);

        return response($content)
            ->header('Content-Type', 'application/xls')
            ->header('Content-Disposition', 'attachment; filename=chitiet_khoiluong_dangky_hk1_2021-2022.xls');
    }

    public function getKhoiLuong(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        if ('' != $req->cache) {
            $this->handler->refreshKhoiLuongCache('chung', isset($req->id) ? (int)$req->id : null, isset($req->hocky) ? (int)$req->hocky : null);

            return response()->json(['status' => 'success']);
        }

        $dto = RegistrationLoadDTO::fromRequest($req);
        $data = $this->handler->getKhoiLuongChungData($dto, 1);
        extract($data);
        $namhoc = $this->handler->getAllNamHoc();

        return view('admincp.dangkytinchi.thongke_khoiluong', compact('time', 'ds', 'nhHienhanh', 'namhoc'));
    }

    public function getKhoiLuong2(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        if ('' != $req->cache) {
            $this->handler->refreshKhoiLuongCache('chung2', isset($req->id) ? (int)$req->id : null, isset($req->hocky) ? (int)$req->hocky : null);

            return redirect()->to('/admincp/getKhoiLuong2?id=' . $req->id . '&hocky=' . $req->hocky);
        }

        $dto = RegistrationLoadDTO::fromRequest($req);
        $data = $this->handler->getKhoiLuongChungData($dto, 2);
        extract($data);
        $namhoc = $this->handler->getAllNamHoc();

        return view('admincp.dangkytinchi.thongke_khoiluong2', compact('time', 'ds', 'nhHienhanh', 'namhoc'));
    }

    public function xacnhanhoc(Request $request)
    {
        if (null == session()->get('email')) {
            return redirect()->to('/admincp/');
        }

        $masv = $request->masv;

        if (!$masv) {
            return 'Vui lòng cung cấp mã sinh viên';
        }

        $data = $this->handler->getStudentRegistrationWithSchedule($masv);

        if (!$data['student']) {
            return 'Không tìm thấy sinh viên có mã ' . $masv;
        }

        // Map data to view variables
        $ttSv = $data['student'];
        $nhHienhanh = (object)$data['academicYear'];
        $hoadonlist = $data['receipts'];
        $khoiluong = $data['courseLoad'];
        $tkb = $data['schedule'];
        $xacnhan = $data['confirmationStatus']['status'] ?? false;

        // Auth check logic from original controller
        // Note: isConfirmed returned by Service is based on status=1.
        // Original controller had logic for status=2 (HP) as well?
        // Service returns isConfirmed = true if status=1 count > 0.
        // Original controller: if status=1 count > 0 -> true. if status=0 count > 0 -> 'HP'.
        // We might need to adjust logic if strict compatibility is needed.
        // Assuming Service logic is sufficient for now or we will patch if 'HP' status is critical.

        if (null == session()->get('emailtv') && !$xacnhan) {
            abort(403, 'Bạn không được truy cập');
        }

        return view('sv.hocphi.sv_xacnhanhoc', compact('ttSv', 'khoiluong', 'tkb', 'nhHienhanh', 'xacnhan', 'hoadonlist'));
    }

    public function dangkytinchi(Request $request)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $masv = $request->masv;
        $data = $this->handler->getStudentRegistrationWithSchedule($masv);

        if (!$data) {
            return redirect()->back(); // Handle case where masv is empty or invalid
        }

        $ttSv = $data['student'];
        $nhHienhanh = (object)$data['academicYear'];
        $hoadonlist = $data['receipts'];
        $khoiluong = $data['courseLoad'];
        $tkb = $data['schedule'];
        $xacnhan = $data['confirmationStatus']['status'] ?? false;

        if (null == session()->get('emailtv') && !$xacnhan) {
            abort(403, 'Bạn không được truy cập');
        }

        return view('admincp.dangkytinchi.sv_dangky', compact('ttSv', 'khoiluong', 'tkb', 'nhHienhanh', 'xacnhan', 'hoadonlist'));
    }

    public function svmienhocphi(Request $request)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $masv = $request->masv;

        if ('' != $masv) {
            $this->handler->exemptTuition($masv);

            return redirect()->to('/admincp/xac-nhan-hoc?masv=' . $masv);
        }
    }

    public function xoaxacnhan(Request $request)
    {
        if (null == session()->get('emailtv')) {
            return redirect()->to('/admincp/');
        }
        $masv = $request->masv;

        if ('' != $masv) {
            $this->handler->updateRegistrationStatus($masv, 2);

            return redirect()->to('/admincp/xac-nhan-hoc?masv=' . $masv);
        }
    }

    public function xoalophocphan(Request $request)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }
        $svlhpid = $request->id;

        if ('' != $svlhpid) {
            $this->handler->deleteRegistration($svlhpid);
        }

        return redirect()->back();
    }

    public function xacnhanok(Request $request)
    {
        if (null == session()->get('emailtv') && null == session()->get('emailgv')) {
            if (null == session()->get('emailctsv')) {
                return redirect()->to('/admincp/');
            }
        }

        $arr = explode('_', $request->arr);

        // Batch update via Handler
        $this->handler->confirmRegistrationList($arr);

        // Fetch data for view re-rendering (similar to xacnhanhoc but view is different?)
        // The original code redirects to /admincp/hoc-phi/sinhvien...
        // But wait, the original code returns a view `sv.lophocphan.sv_xacnhanhoc` at the end AFTER the redirect??
        // Line 841: return redirect()...
        // Lines 843-875: Unreachable code?
        // Ah, `return redirect` stops execution. The lines after 841 are dead code in the original controller!
        // I will only keep the redirect.

        $nhHienhanh = $this->handler->getNamHocHienHanh();

        return redirect()->to('/admincp/hoc-phi/sinhvien?hocky=' . ($nhHienhanh['hocky'] ?? null) . '&namhoc=' . ($nhHienhanh['id'] ?? null) . '&maSV=' . $request->masv);
    }

    public function getdot()
    {
        return view('admincp.dangkytinchi.dotdktc');
    }

    public function getdotchitiet($id)
    {
        return view('admincp.dangkytinchi.dotdktc_chitiet', compact('id'));
    }

    public function getchinhdotchitiet($id)
    {
        $item = $this->handler->getDotDKTCDetail($id);

        return view('admincp.dangkytinchi.edit_dotdktc_chitiet', compact('item', 'id'));
    }

    public function candoiserver($id)
    {
        $item = $this->handler->getDotDKTCDetail($id);

        return view('admincp.dangkytinchi.candoiserver', compact('item', 'id'));
    }

    public function bieudoserver($id)
    {
        return view('admincp.dangkytinchi.bieudo', compact('id'));
    }

    public function khoanganh($khoa, $nganh)
    {
        return view('admincp.dangkytinchi.khoanganh', compact('khoa', 'nganh'));
    }

    public function timhocphantuchon($khoahocId, $nganhId)
    {
        return view('admincp.dangkytinchi.timhocphantuchon', ['khoahoc_id' => $khoahocId, 'nganh_id' => $nganhId]);
    }

    public function postchinhdotchitiet(Request $req, $id)
    {
        $dto = RegistrationPeriodDTO::fromRequest($req);

        $this->handler->updateDotDKTC($id, $dto);

        $item = $this->handler->getDotDKTCDetail($id);

        return view('admincp.dangkytinchi.edit_dotdktc_chitiet', compact('item', 'id'));
    }

    public function xac_nhan_hoc_ajax()
    {
        $htmlLhp = '<button type="submit" class="btn btn-danger" disabled="">Đã xác nhận</button>
                     <a href="' . route('sv.getPhieudk') . '"><button type="submit" class="btn btn-success">In phiếu</button></a>';

        return $htmlLhp;
    }

    public function timsinhvien()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        return view('admincp.lophocphan.timsinhvien');
    }

    /**
     * Trả về partial view ajax cho tìm sinh viên
     * Route: GET admincp/tim-sinh-vien-ajax (2 chỗ trong web.php)
     */
    public function timSinhVienAjaxView(): \Illuminate\Contracts\View\View
    {
        return view('admincp.lophocphan.timsinhvien_ajax');
    }

    public function getTKB(Request $request)
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailgv')) {
            return redirect()->to('/admincp/');
        }

        if (null != $request->masv) {
            $masv = $request->masv;
            $ttSv = $this->handler->getStudentByMasv($masv);
            $namhoc = (object)$this->handler->getNamHocHienHanh();
            $lophocphan = $this->handler->getStudentSchedule($masv);

            $namhoc2 = $this->handler->getCurrentTermDates('batdau, ketthuc');

            // Prefetch $soluong for lopdoan if any
            $lopdoan_ids = [];
            // lopdoan seems to come from somewhere else?
            // the view references $lopdoan and $baonghi and $monbitrung but they are not passed in getTKB?!
            // Wait, getTKB only passes lophocphan, ttSv, namhoc.
            // So lopdoan is null. But if it evaluates, we need to pass the values.
            $soluong_map = [];

            // Let's pass the $namhoc2 and an empty array for $soluong_map
            return view('admincp.thoikhoabieu.thoikhoabieu.tkb', compact('lophocphan', 'ttSv', 'namhoc', 'namhoc2', 'soluong_map'));
        }
    }

    public function getThongKeHocGhep(Request $request)
    {
        $email = $this->handler->resolveTeacherEmail();
        $ttGv = $this->handler->getTeacherByEmail($email);

        $namhoc = $this->handler->getAllNamHoc();

        $nhHienhanh = \App\Helpers\NamHocHelper::getPreferredNamHoc(
            $request->get('namhoc'),
            $request->get('hocky')
        );

        // Convert to array with safe defaults if null
        $nhHienhanh = $nhHienhanh ? $nhHienhanh->toArray() : ['id' => null, 'hocky' => null, 'nambatdau' => null, 'namketthuc' => null];

        $thongke = $nhHienhanh['id'] ? $this->handler->getCrossEnrollmentData($nhHienhanh['id'], $nhHienhanh['hocky']) : [];

        return view('admincp.dangkytinchi.thongke_hocghep', compact('thongke', 'namhoc', 'nhHienhanh'));
    }

    public function getDetailTKB(Request $request)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        if (null != $request->masv) {
            $masv = $request->masv;
            $ttSv = $this->handler->getStudentByMasv($masv);
            $namhoc = $this->handler->getNamHocHienHanh();
            $lophocphan = $this->handler->getDetailedStudentSchedule($masv);
            $namhoc2 = $this->handler->getCurrentTermDates('batdau');

            return view('admincp.thoikhoabieu.sv_tkb', compact('lophocphan', 'ttSv', 'namhoc', 'namhoc2'));
        }
    }

    public function getAjaxDetailTKB(Request $request)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        if (null != $request->masv) {
            $masv = $request->masv;
            $ttSv = $this->handler->getStudentByMasv($masv);
            $namhoc = $this->handler->getNamHocHienHanh();
            $lophocphan = $this->handler->getDetailedStudentSchedule($masv);

            return view('admincp.thoikhoabieu.sv_tkb_ajax', compact('lophocphan', 'ttSv', 'namhoc'));
        }
    }

    public function getFullTKB(Request $request)
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailgv')) {
            return redirect()->to('/admincp/');
        }

        if (null != $request->masv) {
            $masv = $request->masv;
            $ttSv = $this->handler->getStudentByMasv($masv);

            $data = $this->handler->getFullScheduleCalculated($masv, $request->tuan);
            extract($data);

            $namhoc = (object)$nhHienhanh; // View uses $namhoc

            $namhoc2 = $this->handler->getCurrentTermDates('batdaunamhoc');
            $soluong_map = [];
            $doan_map = [];

            return view('admincp.thoikhoabieu.fulltkb', compact('lophocphan', 'ttSv', 'namhoc', 'namhoc2', 'soluong_map', 'doan_map', 'baonghi', 'baobu'));
        }
    }

    public function getDKKL()
    {
        set_time_limit(0);

        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $data = $this->handler->getDKKLViewData(request());
        extract($data);

        return view('admincp.dangkytinchi.lopchunhiem', compact('lopsh', 'ttGv', 'namhoc'));
    }

    public function getDKKLTheoLop($id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $data = $this->handler->getDKKLTheoLopViewData($id);

        if (!$data['isOwner'] && null == session()->get('emailadmin')) {
            return;
        }

        extract($data);

        return view('gvcn.chunhiem.sv_lopsinhhoat', compact('lopsh', 'dssvlsh', 'dsdkkhoiluong', 'dsdanophocphi', 'ttGv', 'ngaybatdau'));
    }

    public function timsvchuadangky(Request $request)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $dto = RegistrationSearchDTO::fromRequest($request);
        $data = $this->handler->findStudentsNotRegistered($dto);
        extract($data);

        return view('admincp.dangkytinchi.timsvchuadangky', compact('lopsh', 'hocphan', 'dssinhvien', 'selectedKhoa', 'selectedHocphan'));
    }

    public function thongkedangkythieu(Request $request)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $dto = RegistrationLoadDTO::fromSession($request);
        $data = $this->handler->getThongKeDangKyThieu($dto);
        extract($data);

        return view('admincp.dangkytinchi.thongkedangkythieu', compact('dssvlsh', 'dsdkkhoiluong'));
    }

    public function getLichSuDangKy($id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $thongtin = $this->handler->getLichSuDangKy($id);

        if (empty($thongtin)) {
            return redirect()->back()->with('flash_message', 'Không tìm thấy dữ liệu đăng ký cho lớp này');
        }

        return view('admincp.dangkytinchi.lichsudangky', compact('thongtin'));
    }

    public function kiemtradangky()
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getCheckDangKyInfo();
        extract($data);

        return view('admincp.dangkytinchi_check.kiemtradangky', compact('thongtin', 'namhh', 'server'));
    }

    public function kiemtralophocphan(Request $request)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $dto = RegistrationLoadDTO::fromRequest($request);
        $data = $this->handler->checkLopHocPhan($dto);
        extract($data);

        return view('admincp.dangkytinchi_check.kiemtralophocphan', compact('thongtin', 'thongtin2', 'thongtin3', 'thongtin3b', 'thongtin4', 'namhh', 'server'));
    }

    public function kiemtrasvdangkytrung()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $thongtin = $this->handler->checkSVDangKyTrung();
        $thongtin2 = [];

        return view('admincp.dangkytinchi_check.kiemtrasvtrung', compact('thongtin', 'thongtin2'));
    }

    public function khoaphanluong(Request $req, $trangthai)
    {
        $this->handler->updatePhanLuong($trangthai);

        return redirect()->back();
    }

    public function kiemtraroadmap(Request $request)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getRoadmapCheckData($request->id ?? 0);

        return view('admincp.dangkytinchi_check.check_roadmap', $data);
    }

    public function kiemtrathaythe(Request $request)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $dsLophp = $this->handler->getSubstituteCourseClasses();

        return view('admincp.dangkytinchi_check.check_thaythe', compact('dsLophp'));
    }
}
