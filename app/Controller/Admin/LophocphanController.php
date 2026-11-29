<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use Illuminate\Http\Request;
use App\Entity\Namhoc;
use App\Handler\Admin\LophocphanHandler;
use Illuminate\Support\Facades\Session;
use App\DTO\Admin\ClassManagement\AcademicContextDTO;
use App\DTO\Admin\ClassManagement\LophocphanFilterDTO;
use App\DTO\Admin\ClassManagement\ClassEnrollmentDTO;
use App\DTO\Admin\ClassManagement\ClassMemberQueryDTO;
use App\Helpers\CacheHelper;

class LophocphanController extends AbstractAdminController
{
    public function getDSLopHPDiemdanh(Request $request)
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
                return redirect()->to('/admincp');
            }
        }

        $context = $this->handler->getAdminContext();
        $namhoc = $context['namhoc'];
        $currentTermDto = AcademicContextDTO::fromRequest($request, $context['nhHienhanh']);
        $currentTerm = (object)$this->handler->applySessionOverrides($currentTermDto);

        $currentDate = date('Y-m-d');
        $today = date('N'); // 1 (Mon) - 7 (Sun)
        $dayMap = [1 => 'Hai', 2 => 'Ba', 3 => 'Tư', 4 => 'Năm', 5 => 'Sáu', 6 => 'Bảy', 7 => 'Chủ nhật'];
        $todayStr = $dayMap[$today] ?? '';

        if ($request->has('tuan')) {
            $tuanhientai = (int)$request->get('tuan');
        } else {
            // Using batdaunamhoc for actual date, as nambatdau is just the year (e.g., 2024)
            $startDate = isset($currentTerm->batdaunamhoc) ? $currentTerm->batdaunamhoc : (date('Y') . '-08-15'); // Fallback to mid-Aug if not set
            $khoangcach2 = strtotime($currentDate) - strtotime($startDate);
            $tuanhientai = (int)ceil(($khoangcach2 / (86400)) / 7);

            if ($tuanhientai <= 0) {
                $tuanhientai = 1;
            }
        }
        $tuanhientai2 = $tuanhientai;

        $compensatoryClasses = $this->handler->getBaoBu($currentTermDto, $currentDate);

        $classList = [];
        $arrayId = [];

        foreach ($compensatoryClasses as $b) {
            $b->thu = $todayStr;
            $b->tuan = $tuanhientai2;
            $b->phong = $b->tenphong;
            $b->tiet = str_replace('-', '->', $b->tiet);

            if (!in_array($b->bid, $arrayId)) {
                $b->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> HỌC BÙ " . $b->tenlop;
                $arrayId[] = $b->bid;
                $classList[] = $b;
            }
        }

        $doan = $this->handler->getDoanDiemdanh($currentTermDto, $currentDate);

        foreach ($doan as $b) {
            $b->chucdanh = '';
            $b->hodem = '';
            $b->ten = ''; // Fix undefined property $ten
            $b->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> <b>BẢO VỆ</b> " . $b->bten;
            $b->thu = $todayStr;
            $b->tuan = $tuanhientai2;
            $b->tiet = ''; // Provide a default tiet to prevent other undefined property errors
            $b->phong = ''; // Fix undefined property $phong
            $b->phone = '';
            $classList[] = $b;
        }

        $attendanceStatus = $this->handler->getDiemdanhStatus($currentDate);
        $fullAttendance = $this->handler->getDiemdanhDayDu($currentDate);

        $regularClasses = $this->handler->getRegularClassesForAttendance(new LophocphanFilterDTO(
            query: null,
            limit: 50,
            sortBy: null,
            dayOfWeek: $todayStr,
            room: null,
            period: null,
            weekNumber: $tuanhientai2,
            academicContext: $currentTermDto
        ));

        foreach ($regularClasses as $class) {
            $classList[] = $class;
        }

        $today = $todayStr;

        return view('admincp.diemdanh.ad_dslopdiemdanh', [
            'dsLophp' => $classList,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
            'isdiemdanh' => $attendanceStatus,
            'isdaydu' => $fullAttendance,
            'today' => $today,
            'tuanhientai' => $tuanhientai,
        ]);
    }

    public function getDSVang(Request $req)
    {
        if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
            if ('' == session()->get('emailphutrach')) {
                return redirect()->to('/admincp');
            }
        }

        $data = $this->handler->getDSVangFull(AcademicContextDTO::fromRequest($req));

        return view('admincp.diemdanh.ad_dsvang_full', $data);
    }

    public function getDSVangHomNay(Request $req)
    {
        if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
            if ('' == session()->get('emailphutrach')) {
                return redirect()->to('/admincp');
            }
        }

        $currentDate = date('Y-m-d');
        // We can reuse getDSVangFull and filter, or add a specific method.
        // For efficiency, let's just query what we need in handler or filter here if dataset is small.
        // Better: Add specific method in handler or use parameters.
        // Let's implement getAbsenteesByDateRange in Handler effectively.
        // For now, I will use a direct handler call similar to getDSVangFull but for specific date.

        $data = $this->handler->getDSVangByDate($currentDate, AcademicContextDTO::fromRequest($req));
        // data contains ['dsvang', 'nhHienhanh', 'namhoc']

        return view('admincp.diemdanh.ad_dsvang', $data);
    }

    public function getDSVangTuanNay(Request $req)
    {
        if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
            if ('' == session()->get('emailphutrach')) {
                return redirect()->to('/admincp');
            }
        }

        // Lấy danh sách vắng trong tuần hiện tại

        $data = $this->handler->getDSVangCurrentWeek(AcademicContextDTO::fromRequest($req));

        return view('admincp.diemdanh.ad_dsvang_tuannay', $data);
    }

    public function getDiemdanh($id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $result = $this->handler->getClassAttendance($id);
        $studentList = $result['dsSv'];
        $lop = $result['lop'];

        return view('admincp.diem.diemdanh.ad_diemdanh', [
            'dsSv' => $studentList,
            'lop' => $lop,
        ]);
    }

    public function getDiemdanhSV($masv)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $result = $this->handler->getStudentAttendanceDetails($masv);
        $absenceDetails = $result['chitietVang'];
        $studentInfo = $result['infoSv'];

        return view('admincp.diem.diemdanh.ad_chitietvang', [
            'chitietVang' => $absenceDetails,
            'infoSv' => $studentInfo,
        ]);
    }

    public function getDSLop()
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach')) {
                return redirect()->to('/admincp');
            }
        }

        $dslopsh = $this->handler->getClassListForAttendance();

        return view('admincp.diem.ad_danhsachlop', compact('dslopsh'));
    }

    public function getDSLopHP(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach')) {
                return redirect()->to('/admincp');
            }
        }
        app('App\Controller\Admin\CacheController')->cacheSLSVLopHocPhan2($req);
        $email = session()->get('email');

        if ('ptthanh@vku.udn.vn' == $email) {
            exit();
        }

        $data = $this->handler->getDSLopHP(LophocphanFilterDTO::fromRequest($req));
        $classList = $data['dsLophp'];
        $currentTerm = $data['nhHienhanh'];
        $namhoc = $data['namhoc'];

        $doan = $this->handler->getSpecialSubjectTypes(1);
        $doan_ids = $doan && !empty($doan->values) ? explode(',', $doan->values) : [];
        $gdtc_ids = [8, 18, 33, 50];

        return view('admincp.lophocphan.ad_dslophocphan', [
            'dsLophp' => $classList,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
            'doan_ids' => $doan_ids,
            'gdtc_ids' => $gdtc_ids,
        ]);
    }

    public function getDSLopHPCheck(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getDSLopHPCheck(LophocphanFilterDTO::fromRequest($req));

        return view('admincp.lophocphan.ad_dslophocphan_checksiso', $data);
    }

    public function getDSLopHPReport(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $result = $this->handler->getDSLopHPReport(LophocphanFilterDTO::fromRequest($req));

        if (is_string($result) && 'Cached OK' == $result) {
            exit('Cached OK');
        }

        return view('admincp.lophocphan.report.ad_dslophocphan_report', $result);
    }

    public function getDSLopHPReport2(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $result = $this->handler->getDSLopHPReport2(LophocphanFilterDTO::fromRequest($req));

        if (is_string($result) && 'Cached OK' == $result) {
            exit('Cached OK');
        }

        return view('admincp.lophocphan.report.ad_dslophocphan_report2', $result);
    }

    public function getDSLopHPReportExcel(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getDSLopHPReportExcelData(LophocphanFilterDTO::fromRequest($req));

        $currentTerm = $data['nhHienhanh'];
        $filename = 'chitiet_khoiluong_dangky_hk' . $currentTerm->hocky . '_' . $currentTerm->nambatdau . '-' . $currentTerm->namketthuc . '.xls';

        return response()->view('admincp.lophocphan.report.ad_dslophocphan_excel', $data)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function getDSLopTiengAnh(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $emailadmin = session()->get('emailadmin');
        $email = session()->get('email');

        $data = $this->handler->getDSLopTiengAnh(AcademicContextDTO::fromRequest($req));

        return view('admincp.lopkhac.ad_dslophocphantienganh', $data);
    }

    public function chodiemDSLopTiengAnh(Request $req, $id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $emailadmin = session()->get('emailadmin');
        $email = session()->get('email');

        $this->handler->updateTiengAnhGrades($id);

        Session::flash('flash_message', 'Đã cập nhật điểm A cho sinh viên miễn');

        $data = $this->handler->getDSLopTiengAnh();

        return view('admincp.lopkhac.ad_dslophocphantienganh', $data);
    }

    public function getDSlopGDPG(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }
        $emailadmin = session()->get('emailadmin');
        $email = session()->get('email');

        $data = $this->handler->getDSLopGDPG(AcademicContextDTO::fromRequest($req));

        return view('admincp.lopkhac.ad_dslophocphanGDGP', $data);
    }

    public function getDSlopGDTC(Request $req)
    {
        $data = $this->handler->getDSLopGDTC(AcademicContextDTO::fromRequest($req));

        return view('admincp.lopkhac.ad_dslophocphanGDTC', $data);
    }

    public function getTrongso($id)
    {
        $emailkhaothi = session()->get('emailkhaothi');

        if (null == session()->get('emailadmin')) {
            if (null == $emailkhaothi) {
                return redirect()->to('/admincp');
            }
        }

        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        $teacherInfo = $this->handler->getTeacherByEmail($email);
        $lophp = $this->handler->getLhpForEdit($id);

        $gradingWeights = $this->handler->getTrongsoDisplay($id);

        return view('admincp.lophocphan.set_trongso', [
            'ttGv' => $teacherInfo,
            'tsLhp' => $gradingWeights,
            'lophp' => $lophp,
        ]);
    }

    public function postTrongso(Request $request, $id)
    {
        $emailkhaothi = session()->get('emailkhaothi');

        if (null == session()->get('emailadmin')) {
            if (null == $emailkhaothi) {
                return redirect()->to('/admincp');
            }
        }

        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if ('' != $emailkhaothi) {
            $teacherInfo = $this->handler->getTeacherByEmail($email);
            $lophp = $this->handler->getLhpForEdit($id);

            $weights = $request->all();
            $success = $this->handler->updateClassGradingWeights($id, $weights);

            if (!$success) {
                return redirect()->route('gv.getTrongso', $id)->with(['flash_level' => 'unsuccess', 'flash_message' => 'Thay đổi không thành công! Tổng tỉ lệ phải bằng 100%']);
            }

            $gradingWeights = $this->handler->getTrongsoDisplay($id);

            return view('admincp.lophocphan.set_trongso', [
                'ttGv' => $teacherInfo,
                'tsLhp' => $gradingWeights,
                'lophp' => $lophp,
            ]);
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function getThemSVLHP($id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        $lophp = $this->handler->getLhpForEdit($id);
        $nh = CacheHelper::get('config/nh_hienhanh_dangky.json');

        if ('admin' == $emailadmin) {
            $server = $this->handler->getDktcServer();

            if (null == $server || 0 == count($server)) {
                Session::flash('flash_message', 'Lỗi: Không tìm thấy cấu hình đăng ký tín chỉ');

                return redirect()->to('/admincp');
            }

            $serverType = null;

            if ('1' == $server[0]->value1 && $lophp->namhoc == $nh->id && $lophp->hocky == $nh->hocky) {
                $serverType = 'dktc';
            }
            $dssvlhp = $this->handler->getStudentsInClass($id, $serverType);

            $hocphanId = $lophp->id_hocphan;
            $currentTerm = $this->handler->getNhHienHanh();

            if (!$currentTerm) {
                Session::flash('flash_message', 'Lỗi: Không tìm thấy năm học hiện hành');

                return redirect()->to('/admincp');
            }

            $miengiams = CacheHelper::getList('config/miengiam_' . $currentTerm['id'] . '_' . $currentTerm['hocky'] . '.json');
            $miengiam = array_map(fn ($m) => $m->masv, $miengiams);

            $giahans = CacheHelper::getList('config/giahan_' . $currentTerm['id'] . '_' . $currentTerm['hocky'] . '.json');
            $giahan = array_map(fn ($m) => $m->masv, $giahans);

            $classStats = $this->handler->getClassStats($id);

            $giangvienTen = $this->handler->getTeacherFullNameById($lophp['id_gv']);
            $danhsachchitiet_id = $this->handler->getTheoryClassIdByName(
                (string)$lophp['tenlop'],
                $currentTerm['hocky'],
                $currentTerm['id']
            );

            return view('admincp.lophocphan.them_svlophp', compact('dssvlhp', 'lophp', 'miengiam', 'giahan', 'id', 'classStats', 'giangvienTen', 'danhsachchitiet_id') + [
                'nhHienhanh' => $currentTerm,
                'hocphanId' => $hocphanId,
            ]);
        }

        // If not admin, redirect to admincp
        return redirect()->to('/admincp');
    }

    public function lanhoc($svid)
    {
        if (null != $svid) {
            $this->handler->toggleLanhoc($svid);
        }
    }

    public function postThemSVLHP(Request $request, $id)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        // $lophp is not needed for handler logic? Handler fetches it.
        // Handler needs: id, listsv, lanhoc, hocphan_id (from request or logic?)
        // In original code: $hocphanId = $request->hocphan_id;
        // Also checks 'chapnhantrung' from request.

        $server = $this->handler->getDktcServer();

        if (null == $server) {
            exit();
        }

        if ('admin' == $emailadmin) {
            $dto = ClassEnrollmentDTO::fromRequest($request);
            $errors = $this->handler->addStudentsToClass($dto);

            $errorString = implode('<br/>', $errors);

            if ($errorString) {
                Session::flash('flash_message', $errorString);
            }

            return redirect()->to('/admincp/them-sinh-vien-lhp/' . $id);
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function postXoaSVLHP(Request $request, $id)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        $server = $this->handler->getDktcServer();

        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        if ('admin' == $emailadmin) {
            $currentTerm = $this->handler->getNhHienHanh();

            $namhoc = trim($currentTerm->id);
            $hocky = trim($currentTerm->hocky);

            if ('1' == $server[0]->value1) {
                $this->handler->deleteSvLhp($id, 'dktc');
            } else {
                $this->handler->deleteSvLhp($id);
            }

            Session::flash('flash_message', 'Đã xóa thành công ra khỏi lớp học phần');

            return redirect()->back();
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function deleteAllSvlhp($id)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        if ('admin' == $emailadmin) {
            $currentTerm = $this->handler->getNhHienHanh();

            $namhoc = trim($currentTerm->id);
            $hocky = trim($currentTerm->hocky);

            $this->handler->deleteAllSvLhp($id);

            Session::flash('flash_message', 'Đã làm sạch lớp học phần');

            return redirect()->back();
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function getDSEmail(Request $req, $id)
    {
        $onlyActive = ('' == $req->tien);
        $emails = $this->handler->getStudentEmailsInClass($id, $onlyActive);

        foreach ($emails as $email) {
            echo $email . '<br/>';
        }
    }

    public function getDSEmailPublic($id)
    {
        $emails = $this->handler->getStudentEmailsInClass($id, false);

        foreach ($emails as $email) {
            echo $email . '<br/>';
        }
    }

    public function getDSMaSV($id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $studentIds = $this->handler->getStudentIdsInClass($id);

        foreach ($studentIds as $masv) {
            echo $masv . '<br/>';
        }
    }

    public function getChuyenSVLHP($id = null)
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach')) {
                return redirect()->to('/admincp');
            }
        }

        $sv = null;
        $lophp = [];
        $classStats = null;

        if (null != $id) {
            $svObj = $this->handler->getStudentForTransfer($id);

            if ($svObj) {
                $sv = [$svObj];
                $lophp = $this->handler->getLhpForChuyen($svObj->namhoc, $svObj->hocky, $svObj->hocphan_id);

                // Fetch class statistics
                $classStats = $this->handler->getClassStats($svObj->idlop);
            }
        }

        return view('admincp.lophocphan.chuyen_svlophp', compact('sv', 'lophp', 'classStats'));
    }

    public function postChuyenSVLHP(Request $request, $id)
    {
        $idLop = $request->id_lop;

        if (null != $idLop) {
            $temp = explode('_', $idLop);
            $idlop = $temp[0];
            $hocphanId = $temp[1];

            $this->handler->transferStudentToClass($id, $idlop, $hocphanId);

            return redirect()->to('/admincp/them-sinh-vien-lhp/' . $idlop);
        }

        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach')) {
                return redirect()->to('/admincp');
            }
        }

        $currentTerm = $this->handler->getNhHienHanh();
        $namhoc = trim($currentTerm['id']);
        $hocky = trim($currentTerm['hocky']);

        $listsv = $request->listsv;
        $lanhoc = $request->lanhoc ? $request->lanhoc : 1;
        $hocphanId = $request->hocphan_id;

        $masv = explode(PHP_EOL, $listsv);

        foreach ($masv as $s) {
            $s = trim($s);

            if ('' == $s) {
                continue;
            }
            $this->handler->addTransferStudent($id, $s, $hocphanId, $namhoc, $hocky, $lanhoc);
        }

        return redirect()->to('/admincp/them-sinh-vien-lhp/' . $id);
    }

    private LophocphanHandler $handler;

    public function __construct(LophocphanHandler $handler)
    {
        parent::__construct();
        set_time_limit(180);
        $this->handler = $handler;
    }

    public function getAddLHP(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $currentTermDto = AcademicContextDTO::fromRequest($req, (array)$this->handler->getCurrentAcademicYear());
        $currentTerm = (object)$this->handler->applySessionOverrides($currentTermDto);

        $dropdowns = $this->handler->getAddLhpDropdownData($currentTerm->id, $currentTerm->hocky);

        return view('admincp.lophocphan.ad_add_lophocphan_new', [
            'nhHienhanh' => $currentTerm,
            'dshp' => $dropdowns['dshp'],
            'loplythuyets' => $dropdowns['loplythuyets'],
            'giangviens' => $dropdowns['giangviens'],
            'phongs' => $dropdowns['phongs'],
        ]);
    }

    public function getAddLHPTKB(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $currentTermDto = AcademicContextDTO::fromRequest($req, (array)$this->handler->getCurrentAcademicYear());
        $currentTerm = (object)$this->handler->applySessionOverrides($currentTermDto);

        $dropdowns = $this->handler->getAddLhpDropdownData($currentTerm->id, $currentTerm->hocky);

        return view('admincp.lophocphan.ad_add_tkb_new', [
            'nhHienhanh' => $currentTerm,
            'dshp' => $dropdowns['dshp'],
            'loplythuyets' => $dropdowns['loplythuyets'],
            'giangviens' => $dropdowns['giangviens'],
            'phongs' => $dropdowns['phongs'],
        ]);
    }

    public function getAddLHPTKB2(Request $request)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        $currentTermDto = AcademicContextDTO::fromRequest($request, (array)$this->handler->getCurrentAcademicYear());
        $currentTerm = (object)$this->handler->applySessionOverrides($currentTermDto);

        $namhoc = $currentTerm->id;
        $hocky = $currentTerm->hocky;

        $dropdowns = $this->handler->getAddLhpNmnDropdownData($namhoc, $hocky);

        return view('admincp.lophocphan.ad_add_tkb_new_nmn', [
            'nhHienhanh' => $currentTerm,
            'dshp' => $dropdowns['dshp'],
            'loplythuyets' => $dropdowns['loplythuyets'],
            'giangviens' => $dropdowns['giangviens'],
            'phongs' => $dropdowns['phongs'],
            'namhoc' => $namhoc,
            'hocky' => $hocky,
        ]);
    }

    public function getAddLHPTKB3()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        $currentTerm = $this->handler->getCurrentAcademicYear();
        $dropdowns = $this->handler->getTeachersAndRoomsDropdownData();

        return view('admincp.lophocphan.ad_add_tkb_new_seminar', [
            'nhHienhanh' => $currentTerm,
            'giangviens' => $dropdowns['giangviens'],
            'phongs' => $dropdowns['phongs'],
        ]);
    }

    public function getAddLhptkbAjax(Request $req)
    {
        $tenlop = $req->tenlop;
        $truyvan = $this->handler->searchLopByName($tenlop, AcademicContextDTO::fromRequest($req));

        $co = [];

        foreach ($truyvan as $tr) {
            if (!in_array($tr->tenlop, $co)) {
                $co[] = $tr->tenlop;
                echo "<option value='" . $tr->tenlop . "'>" . $tr->tenlop . '</option>';
            }
        }
    }

    public function getAddLhptkbAjax2(Request $req)
    {
        $truyvan = $this->handler->searchGvByHocphan($req->id_hocphan);

        $co = [];

        foreach ($truyvan as $tr) {
            if (!in_array($tr->id, $co)) {
                $co[] = $tr->id;
                echo "<option value='" . $tr->id . "'>" . $tr->chucdanh . ' ' . $tr->hodem . ' ' . $tr->ten . '</option>';
            }
        }
    }

    public function postAddLHP(Request $request)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        // Validate required fields before hitting the database
        $tenlop = trim($request->tenlop ?? '');

        if (empty($tenlop)) {
            return redirect()->back()->withErrors(['tenlop' => 'Tên lớp học phần không được để trống'])->withInput();
        }

        if (empty($request->id_hocphan) || '(Lý thuyết)' === $request->id_hocphan) {
            return redirect()->back()->withErrors(['id_hocphan' => 'Vui lòng chọn học phần'])->withInput();
        }

        if (empty($request->id_gv) || '(Chọn)' === $request->id_gv) {
            return redirect()->back()->withErrors(['id_gv' => 'Vui lòng chọn giảng viên'])->withInput();
        }

        if ('admin' == $emailadmin) {
            $lhpId = $request->lhp_id ? $request->lhp_id : null;
            $lhpId = 0 == $lhpId ? null : $lhpId;

            $data = [
                'tenlop' => $request->tenlop,
                'soluong' => $request->soluong,
                'id_hocphan' => $request->id_hocphan,
                'lhp_id' => $lhpId,
                'chianhom' => $request->chianhom,
                'id_gv' => $request->id_gv,
                'namhoc' => $request->namhoc, // Will be overwritten if not set, handled in controller logic below
                'hocky' => $request->hocky,   // Will be overwritten
                'tuan' => str_replace(['"', ' '], '', $request->tuan ?? ''),
                'phong' => $request->phong ?? '',
                'thu' => $request->thu,
                'tiet' => $request->tiet,
                'trangthai' => 0,
            ];

            $currentTerm = $this->handler->getNhHienHanh();

            if ('' != $request->namhoc) {
                $data['namhoc'] = $request->namhoc;
            } else {
                $data['namhoc'] = $currentTerm->id;
            }

            if ('' != $request->hocky) {
                $data['hocky'] = $request->hocky;
            } else {
                $data['hocky'] = $currentTerm->hocky;
            }
            // Logic in original code says hocky = 3 force?
            // " if (isset($nhHienhanh)) { $nhHienhanh->hocky = 3; } " -> This seemed to modify the object but used ($nhHienhanh['hocky'] ?? null) (array access) in query.
            // Original: $nhHienhanh = Namhoc::select...->first(); (Object)
            // Then: if (isset($nhHienhanh)) { $nhHienhanh->hocky = 3; }
            // Then: insert ... $nhHienhanh['hocky'] ?? Wait, $nhHienhanh is object. ($nhHienhanh['hocky'] ?? null) works if it implements ArrayAccess or it was a typo in my reading.
            // Actually `first()` returns object. `($nhHienhanh['hocky'] ?? null)` would fail unless converted to array.
            // Original code: `$nhHienhanh = Namhoc::...->first();` -> returns Model (Object).
            // `($nhHienhanh['id'] ?? null)` works if Model implements ArrayAccess (Eloquent does).
            // Line 1761: `if (isset($nhHienhanh)) { $nhHienhanh->hocky = 3; }`
            // Line 1764: `... ($nhHienhanh['hocky'] ?? null) ...`
            // So it forced hocky = 3.

            // I will preserve this "hocky = 3" logic if it was intended for "Summer Semester" or similar?
            // Wait, looking at line 1761: `if (isset($nhHienhanh)) { $nhHienhanh->hocky = 3; }`
            // This looks like a hardcoded value for "Học kỳ hè" or testing?
            // But if request->hocky is set, it might override?
            // "if (''!= $request->hocky) { if (isset($nhHienhanh)) { $nhHienhanh->hocky = $request->hocky; } }"
            // THEN " if (isset($nhHienhanh)) { $nhHienhanh->hocky = 3; } " -> This invalidates the previous check!
            // I will Assume the original code wanted to force 3 ??? Or maybe it was a leftover debug.
            // However, to be safe, I should follow the code flow: it sets it to 3 at the end.
            $data['hocky'] = 3;

            $id = $this->handler->insertLophocphan($data);

            return redirect()->to('/admincp/trong-so/' . $id);
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function getEditLHP($id)
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailctsv')) {
                return redirect()->to('/admincp');
            }
        }

        $hpdoan = $this->handler->getLhpForEdit($id);
        $dropdowns = $this->handler->getEditLhpDropdownData($hpdoan->namhoc, $hpdoan->hocky);

        return view('admincp.lophocphan.ad_edit_lophocphan_new', [
            'id' => $id,
            'hpdoan' => $hpdoan,
            'dshp' => $dropdowns['dshp'],
            'giangviens' => $dropdowns['giangviens'],
            'phongs' => $dropdowns['phongs'],
            'loplythuyets' => $dropdowns['loplythuyets'],
        ]);
    }

    public function ajaxLopThucHanh($id)
    {
        ?>
        <option>(Thực hành)</option>
        <?php
        $nhHienhanh = $this->handler->getNhHienHanh();
        $namhoc = trim(($nhHienhanh->id ?? null));
        $hocky = trim(($nhHienhanh->hocky ?? null));

        $resultsLly = $this->handler->getLopThucHanh($namhoc, $hocky, $id);

        foreach ($resultsLly as $gv) {
            $selected = ''; ?>

            <option <?php echo $selected; ?> value="<?php echo $gv->id; ?>"><?php echo $gv->tenlop; ?> <?php echo $gv->id_elearning ? '' : 'Lớp thực hành ------------'; ?></option>
        <?php
        } ?>
<?php
    }

    public function postEditLHP(Request $request, $id)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailctsv')) {
                return redirect()->to('/admincp');
            }
        }

        if (true) {
            $lhpId = $request->lhp_id ? $request->lhp_id : null;
            $lhpId = '(Thực hành)' == $lhpId ? null : $lhpId;

            //TRUONG HOP LA LOP SINH HOAT CHU NHIEM LOP
            if (166 == $request->id_hocphan) {
                $lhpId = 166;
            }

            $tiet = $request->tiet;
            $tiet = str_replace(['->', '-'], ['-', '->'], $tiet); // This swap logic "-> to -" then "- to ->" ??
            // Original: $tiet = str_replace('->', '-', $tiet);
            //           $tiet = str_replace('-', '->', $tiet);
            // If input is "1->3", becomes "1-3", then "1->3". No change.
            // If input is "1-3", becomes "1->3".
            // So it normalizes to "->" format.
            $tiet = str_replace('->', '-', $tiet);
            $tiet = str_replace('-', '->', $tiet);

            $data = [
                'tenlop' => $request->tenlop,
                'soluong' => $request->soluong,
                'id_hocphan' => $request->id_hocphan,
                'lhp_id' => $lhpId,
                'id_gv' => $request->id_gv,
                'id_gv2' => $request->id_gv2,
                'tuan' => str_replace(['"', ' '], '', $request->tuan),
                'phong' => $request->phong,
                'thu' => $request->thu,
                'tiet' => $tiet,
            ];

            $this->handler->updateLophocphan($id, $data);

            $request->merge(['namhoc' => true]);
            app('App\Controller\Admin\CacheController')->cacheLopHocPhan($request);

            $chuyennganh = $this->handler->getSpecialSubjectTypes(6);

            // Handle return redirect
            $cn = explode(',', $chuyennganh->values);

            if (in_array($request->id_hocphan, $cn)) {
                return redirect()->to('admincp/thoi-khoa-bieu-nmn?nmn=true');
            } elseif (166 == $request->id_hocphan) {
                return redirect()->to('admincp/lich-gap-lop-chu-nhiem');
            } else {
                return redirect()->to('admincp/danh-sach-lopHP');
            }
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function getAddMuonPhong()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $email = session()->get('email');

        $emailadmin = session()->get('emailadmin');
        $dshp = $this->handler->getAllHocphan();
        $currentTerm = $this->handler->getCurrentAcademicYear();

        return view('admincp.lophocphan.ad_add_lophocphan_new', ['nhHienhanh' => $currentTerm]);
    }

    public function postAddMuonPhong(Request $request)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        if ('admin' == $emailadmin) {
            $lhpId = $request->lhp_id ? $request->lhp_id : null;
            $lhpId = 0 == $lhpId ? null : $lhpId;

            $currentTerm = $this->handler->getNhHienHanh();

            $data = [
                'tenlop' => $request->tenlop,
                'soluong' => $request->soluong,
                'id_hocphan' => $request->id_hocphan,
                'lhp_id' => $lhpId,
                'chianhom' => $request->chianhom,
                'id_gv' => $request->id_gv,
                'namhoc' => $currentTerm->id,
                'hocky' => $currentTerm->hocky,
                'tuan' => str_replace(['"', ' '], '', $request->tuan ?? ''),
                'phong' => $request->phong,
                'thu' => $request->thu,
                'tiet' => $request->tiet,
                'trangthai' => 0,
            ];

            $id = $this->handler->insertLophocphan($data);

            return redirect()->to('/admincp/trong-so/' . $id);
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function getEditMuonPhong($id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        $currentTerm = $this->handler->getNhHienHanh();

        $hpdoan = $this->handler->getLhpForEdit($id);
        $dropdowns = $this->handler->getEditLhpDropdownData($hpdoan->namhoc, $hpdoan->hocky);

        return view('admincp.lophocphan.ad_edit_lophocphan_new', [
            'id' => $id,
            'hpdoan' => $hpdoan,
            'dshp' => $dropdowns['dshp'],
            'giangviens' => $dropdowns['giangviens'],
            'phongs' => $dropdowns['phongs'],
            'loplythuyets' => $dropdowns['loplythuyets'],
        ]);
    }

    public function postEditMuonPhong(Request $request, $id)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        if ('admin' == $emailadmin) {
            $lhpId = $request->lhp_id ? $request->lhp_id : null;
            $lhpId = '(Thực hành)' == $lhpId ? null : $lhpId;

            $data = [
                'tenlop' => $request->tenlop,
                'soluong' => $request->soluong,
                'id_hocphan' => $request->id_hocphan,
                'lhp_id' => $lhpId,
                'id_gv' => $request->id_gv,
                'id_gv2' => $request->id_gv2,
                'tuan' => str_replace(['"', ' '], '', $request->tuan),
                'phong' => $request->phong,
                'thu' => $request->thu,
                'tiet' => $request->tiet,
            ];

            $this->handler->updateLophocphan($id, $data);

            return redirect()->to('admincp/danh-sach-lopHP');
        } else {
            return redirect()->to('/admincp/');
        }
    }

    /**
     * API endpoint to get class details including student list and attendance status
     */
    public function getClassDetails(Request $request, $id)
    {
        \Illuminate\Support\Facades\Log::info('API getClassDetails called with ID: ' . $id);

        $dto = ClassMemberQueryDTO::fromRequest($request);
        $data = $this->handler->getClassDetailsData($id, $dto);

        if (isset($data['error'])) {
            return response()->json($data, 404);
        }

        return response()->json($data);
    }
}
