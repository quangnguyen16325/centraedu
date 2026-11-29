<?php

namespace App\Controller\GV;

use App\Controller\Base\AbstractGVController;
use Illuminate\Http\Request;
use App\Handler\GV\LophocphanHandler;
use App\DTO\GV\GradingViewDTO;
use App\DTO\GV\AttendanceRecordDTO;
use App\DTO\GV\TeachingMaterialDTO;
use App\DTO\GV\BatchScoreDTO;
use App\DTO\GV\GVAttendanceQueryDTO;

class LophocphanController extends AbstractGVController
{
    private $handler;

    public function __construct(LophocphanHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function saveCheckVangMat(Request $request)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $dto = new AttendanceRecordDTO(
            $request->input('masv'),
            $request->input('idlop'),
            $request->input('trangthai'),
            $request->input('currentDate')
        );

        if (empty($dto->masv)) {
            exit();
        }

        $this->handler->saveCheckVangMat($dto);
    }

    public function saveCheckCoMat(Request $request)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $dto = new AttendanceRecordDTO(
            $request->input('masv'),
            $request->input('idlop'),
            null,
            $request->input('currentDate')
        );

        if (empty($dto->masv)) {
            exit();
        }

        $this->handler->saveCheckCoMat($dto);
    }

    public function saveCheckPhep(Request $request)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $dto = new AttendanceRecordDTO(
            $request->input('masv'),
            $request->input('idlop'),
            null,
            $request->input('currentDate')
        );

        if (empty($dto->masv)) {
            exit();
        }

        $this->handler->saveCheckPhep($dto);
    }

    public function saveCheckDiTre(Request $request)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $dto = new AttendanceRecordDTO(
            $request->input('masv'),
            $request->input('idlop'),
            null,
            $request->input('currentDate')
        );

        if (empty($dto->masv)) {
            exit();
        }

        $this->handler->saveCheckDiTre($dto);
    }

    public function saveCheckHopLopVangMat(Request $request)
    {
        if (null == session()->get('loptruong') && null == session()->get('emailgv')) {
            exit();
        }

        $dto = new AttendanceRecordDTO(
            $request->input('masv'),
            $request->input('hoplop_id'),
            $request->input('trangthai'),
            $request->input('currentDate')
        );

        if (empty($dto->masv)) {
            exit();
        }

        $this->handler->saveCheckHopLopVangMat($dto);
    }

    public function saveCheckHopLopCoMat(Request $request)
    {
        if (null == session()->get('loptruong') && null == session()->get('emailgv')) {
            exit();
        }

        $dto = new AttendanceRecordDTO(
            $request->input('masv'),
            $request->input('hoplop_id'),
            null,
            $request->input('currentDate')
        );

        if (empty($dto->masv)) {
            exit();
        }

        $this->handler->saveCheckHopLopCoMat($dto);
    }

    public function getDSLHP(Request $req)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $dto = GVAttendanceQueryDTO::fromRequest($req);
        $email = $dto->email ?? session()->get('email');

        if (null == $email) {
            return redirect()->to('/gv/');
        }

        $data = $this->handler->getDSLHPData($email, $dto);

        // Map for view compatibility
        $data['dsLophp'] = $data['classList'];
        $data['ds_lophp_da_tochuc'] = $data['organizedClassList'];
        $data['ttGv'] = $data['teacherInfo'];
        $data['nhHienhanh'] = $data['currentTerm'];

        return view('gv.lophocphan.ds_lophocphan', $data);
    }

    public function getDSElearning(Request $req)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $dto = GVAttendanceQueryDTO::fromRequest($req);
        $email = $dto->email ?? session()->get('email');

        if (null == $email) {
            return redirect()->to('/gv/');
        }

        $data = $this->handler->getDSElearningData($email, $dto);

        // Map for view compatibility
        $data['dsLophp'] = $data['classList'];
        $data['ttGv'] = $data['teacherInfo'];
        $data['nhHienhanh'] = $data['currentTerm'];

        return view('gv.lophocphan.ds_lophocphan_elearning', $data);
    }

    public function getEmailToMaSV(Request $req)
    {
        echo $this->handler->getEmailToMaSV($req->list_email);
    }

    public function getMaSVToEmail(Request $req)
    {
        echo $this->handler->getMaSVToEmail($req->list_masv);
    }

    public function getLhp($hocky, $namhoc, $gvId)
    {
        return $this->handler->getLopHocPhanByHocKyNamHoc($hocky, $namhoc, $gvId);
    }

    public function getAjaxHocKy()
    {
        $hocky = request()->input('hocky');
        $namhoc = request()->input('namhoc');
        $gvId = request()->input('id_gv');
        $page = request()->input('page');

        return $this->handler->getAjaxScheduleRows($hocky, $namhoc, $gvId, $page);
    }

    public function getAjaxNamHoc()
    {
        $hocky = request()->input('hocky');
        $namhoc = request()->input('namhoc');
        session()->put('hocky', $hocky);
        session()->put('namhoc', $namhoc);

        return 1;
    }

    public function getSinhvien()
    {
        $data = $this->handler->getGradingOverviewData();

        return view('gv.lophocphan.diem_lophocphan', $data);
    }

    public function getNhapdiem(Request $req, $id)
    {
        $dto = GradingViewDTO::fromRequest($req);

        $errors = $dto->validate();

        if (!empty($errors)) {
            return redirect()->back()->with('error', reset($errors));
        }

        $data = $this->handler->getGradingViewData($dto, $id);

        if (null === $data) {
            return redirect('gv/');
        }

        if (isset($data['error'])) {
            return redirect()->back()->with('error', $data['error']);
        }

        if (isset($data['redirect'])) {
            return redirect($data['redirect']);
        }

        // Map key variables for view compatibility
        $data['thoigiankhoa'] = $data['lockTime'];
        $data['lophp'] = $data['classInfo'];
        $data['dssvlhp'] = $data['studentList'];
        $data['ttGv'] = $data['teacherInfo'];
        $data['trongso'] = $data['weights'];
        $data['dotnhapdiem'] = $data['gradingPeriod'];
        $data['tsLhp'] = $data['lhpWeights'];
        $data['max_vangnghi'] = $data['maxAbsence'];
        $data['arr_vangnghi'] = $data['absenceList'];
        $data['dsvangthi'] = $data['examAbsenceList'];

        return view('gv.lophocphan.sv_diem_lophocphan', $data);
    }

    public function getDiemHocPhan($id)
    {
        $dto = new GradingViewDTO('true');
        $data = $this->handler->getGradingViewData($dto, $id);

        if (isset($data['redirect'])) {
            return redirect()->to($data['redirect']);
        }

        if (isset($data['error'])) {
            echo $data['error'];
            exit();
        }

        if (null === $data) {
            return redirect()->to('/gv/');
        }

        // Map key variables for view
        $data['thoigiankhoa'] = $data['lockTime'];
        $data['lophp'] = $data['classInfo'];
        $data['dssvlhp'] = $data['studentList'];
        $data['ttGv'] = $data['teacherInfo'];
        $data['trongso'] = $data['weights'];
        $data['dotnhapdiem'] = $data['gradingPeriod'];
        $data['tsLhp'] = $data['lhpWeights'];
        $data['max_vangnghi'] = $data['maxAbsence'];
        $data['arr_vangnghi'] = $data['absenceList'];
        $data['dsvangthi'] = $data['examAbsenceList'];

        return view('gv.lophocphan.sv_diem_lophocphan_readonly', $data);
    }

    public function getDSGiaotrinh()
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }
        $email = session()->get('email');
        $data = $this->handler->getTeachingMaterialsData($email);

        if (isset($data['redirect'])) {
            return redirect()->to($data['redirect']);
        }

        // Map for view
        $data['ttGv'] = $data['teacherInfo'];
        $data['ds_giaotrinh'] = $data['materialList'];

        return view('gv.giaotrinh.list_giaotrinh', $data);
    }

    public function getGiaotrinh()
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }
        $email = session()->get('email');
        $data = $this->handler->getTeachingMaterialsAddData($email);

        // Map for view
        $data['ttGv'] = $data['teacherInfo'];

        return view('gv.giaotrinh.add_giaotrinh', $data);
    }

    public function postGiaotrinh(Request $request)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }
        $email = session()->get('email');

        $dto = new TeachingMaterialDTO(
            $request->input('giaotrinh'),
            $request->input('hocphan'),
            $request->input('mota'),
            $request->file('files')
        );

        $this->handler->handleTeachingMaterialCreation($dto, $email);

        return redirect()->route('gv.getDSGiaotrinh')->with(['flash_level' => 'success', 'flash_message' => 'Tạo mới thành công!']);
    }

    public function getGTDelete($id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }
        $this->handler->handleTeachingMaterialDeletion($id);

        return redirect()->route('gv.getDSGiaotrinh')->with(['flash_level' => 'success', 'flash_message' => 'Xóa Giáo trình này thành công!']);
    }

    public function getGTEdit($id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }
        $email = session()->get('email');
        $data = $this->handler->getTeachingMaterialEditData($id, $email);

        if (null === $data) {
            return redirect()->to('/gv/giaotrinh');
        }

        // Map for view
        $data['ttGv'] = $data['teacherInfo'];
        $data['giaotrinh'] = $data['material'];

        return view('gv.giaotrinh.edit_giaotrinh', $data);
    }

    public function postGTEdit(Request $request, $id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }
        $dto = new TeachingMaterialDTO(
            $request->input('giaotrinh'),
            $request->input('hocphan'),
            $request->input('mota'),
            $request->file('files')
        );

        $this->handler->handleTeachingMaterialUpdate($dto, $id);

        return redirect()->route('gv.getDSGiaotrinh')->with(['flash_level' => 'success', 'flash_message' => 'Chỉnh sửa thành công!']);
    }

    public function getDecuong($id)
    {
        // getDecuong seems to be identical to getGTEdit but with same view logic
        return $this->getGTEdit($id);
    }

    public function saveDiemLophocphan(Request $request)
    {
        $masv = $request->input('masv');
        $trongso = $request->input('trongso'); // chuyen_can, bai_tap, etc.
        $diem = $request->input('diem');
        $idlophp = $request->input('idlophp');

        return $this->handler->saveDiemSingular($masv, $idlophp, $trongso, $diem);
    }

    public function saveDiemLophocphanSv(Request $request)
    {
        $dto = new BatchScoreDTO(
            $request->input('masv'),
            null,
            $request->input('idlop')
        );

        $this->handler->saveDiemMultiple($dto);

        return redirect()->back();
    }

    public function saveDiemLophocphanDiemdanh(Request $request)
    {
        $dto = new BatchScoreDTO(
            $request->input('masv'),
            $request->input('diem'),
            $request->input('idlophp')
        );

        return $this->handler->saveDiemFromDiemDanh($dto);
    }

    public function getPhieu($masv)
    {
        $data = $this->handler->getStudentVoteData($masv);

        if (isset($data['redirect'])) {
            return redirect()->to($data['redirect']);
        }

        return view('admincp.lophocphan.phieukhoiluonghoctap', $data);
    }

    public function getAllPhieu($id)
    {
        $data = $this->handler->getClassVoteData($id);

        if (isset($data['redirect'])) {
            return redirect()->to($data['redirect']);
        }

        return view('admincp.lophocphan.all_phieukhoiluonghoctap', $data);
    }

    public function getAjaxHocKyAdmin()
    {
        $hocky = request()->input('hocky');
        $namhoc = request()->input('namhoc');
        $gvId = request()->input('id_gv');
        $page = request()->input('page');

        return $this->handler->getAdminScheduleRows($hocky, $namhoc, $gvId, $page);
    }

    public function getAjaxTietRanh()
    {
        $id = request()->input('id');
        $ngay = request()->input('ngay');
        $day = request()->input('day');

        return $this->handler->getAvailableSlots($id, $ngay, $day);
    }

    public function getAjaxTietRanh2()
    {
        header('Cache-Control: no-cache, must-revalidate'); // HTTP/1.1
        header('Expires: Sat, 26 Jul 1997 05:00:00 GMT'); // Date in the past

        $id = request()->input('id');
        $tuan = request()->input('tuan');
        $day = request()->input('day');

        echo $this->handler->getTeacherBusySlots($id, $tuan, $day);
    }

    public function getNhapdiemHoanThi(Request $req, $id)
    {
        $data = $this->handler->getMakeupGradingViewData($id);

        if (!$data) {
            return;
        }

        if (isset($data['redirect'])) {
            return redirect()->to($data['redirect']);
        }

        return view('gv.lophocphan.sv_diem_lophocphan_hoan', $data);
    }
}
