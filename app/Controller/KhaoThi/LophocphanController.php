<?php

namespace App\Controller\KhaoThi;

use App\Controller\Base\AbstractKhaoThiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Handler\KhaoThi\LophocphanHandler;
use App\Helpers\CacheHelper;

class LophocphanController extends AbstractKhaoThiController
{
    protected $handler;

    public function __construct(LophocphanHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
        set_time_limit(180);
    }

    public function getDSLopHPDiemdanh()
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $email = session()->get('email');

        $namhoc = $this->handler->getNamhocList();
        $nhHienhanh = $this->handler->getNhHienHanh();

        //$nhHienhanh = Namhoc::select('id','nambatdau','namketthuc','hocky','trangthai')->where('id',2)->first();

        $now = getdate();
        $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];
        $today = date('D');

        if ('Mon' == $today) {
            $today = 'Hai';
        } elseif ('Tue' == $today) {
            $today = 'Ba';
        } elseif ('Wed' == $today) {
            $today = 'Tư';
        } elseif ('Thu' == $today) {
            $today = 'Năm';
        } elseif ('Fri' == $today) {
            $today = 'Sáu';
        } elseif ('Sat' == $today) {
            $today = 'Bảy';
        } elseif ('Sat' == $today) {
            $today = 'Chủ nhật';
        }

        $dsLophp = $this->handler->getAttendanceClassList(($nhHienhanh['id'] ?? null), ($nhHienhanh['hocky'] ?? null), $today);

        $attendanceStatus = $this->handler->checkAttendanceStatus($currentDate);
        $isdiemdanh = $attendanceStatus['isdiemdanh'];
        $isdaydu = $attendanceStatus['isdaydu'];

        // Convert array to object collection style if view expects objects with id
        $isdiemdanhObj = [];

        foreach ($isdiemdanh as $id) {
            $obj = new \stdClass();
            $obj->id = $id;
            $isdiemdanhObj[] = $obj;
        }

        $isdayduObj = [];

        foreach ($isdaydu as $id) {
            $obj = new \stdClass();
            $obj->id = $id;
            $isdayduObj[] = $obj;
        }

        // Use the objects to match original view expectation
        $isdiemdanh = collect($isdiemdanhObj);
        $isdaydu = collect($isdayduObj);

        return view('admincp.diemdanh.ad_dslopdiemdanh', compact('dsLophp', 'nhHienhanh', 'namhoc', 'isdiemdanh', 'isdaydu', 'today'));
    }

    public function getDSVang()
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $email = session()->get('email');

        $namhoc = $this->handler->getNamhocList();
        $nhHienhanh = $this->handler->getNhHienHanh();

        $now = getdate();
        $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];

        $today = date('D');

        if ('Mon' == $today) {
            $today = 'Hai';
        } elseif ('Tue' == $today) {
            $today = 'Ba';
        } elseif ('Wed' == $today) {
            $today = 'Tư';
        } elseif ('Thu' == $today) {
            $today = 'Năm';
        } elseif ('Fri' == $today) {
            $today = 'Sáu';
        } elseif ('Sat' == $today) {
            $today = 'Bảy';
        } elseif ('Sat' == $today) {
            $today = 'Chủ nhật';
        }

        $dsvang = $this->handler->getAbsentStudents(($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        return view('admincp.diemdanh.ad_dsvang_full', compact('dsvang', 'nhHienhanh', 'namhoc'));
    }

    public function getDSVangHomNay()
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $email = session()->get('email');

        $namhoc = $this->handler->getNamhocList();
        $nhHienhanh = $this->handler->getNhHienHanh();

        $now = getdate();
        $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];

        $today = date('D');

        if ('Mon' == $today) {
            $today = 'Hai';
        } elseif ('Tue' == $today) {
            $today = 'Ba';
        } elseif ('Wed' == $today) {
            $today = 'Tư';
        } elseif ('Thu' == $today) {
            $today = 'Năm';
        } elseif ('Fri' == $today) {
            $today = 'Sáu';
        } elseif ('Sat' == $today) {
            $today = 'Bảy';
        } elseif ('Sat' == $today) {
            $today = 'Chủ nhật';
        }

        $dsvang = $this->handler->getAbsentStudentsToday($currentDate);

        return view('admincp.diemdanh.ad_dsvang', compact('dsvang', 'nhHienhanh', 'namhoc'));
    }

    public function getDiemdanh($id)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $user = \Illuminate\Support\Facades\Auth::user()->username;
        $userLevel = $this->handler->getUserLevel($user);
        $lop = $this->handler->getLopInfoWithGiangvien($id);

        $dsSv = $this->handler->getAttendanceDetail($id);

        return view('admincp.diem.diemdanh.ad_diemdanh', compact('dsSv', 'lop'));
    }

    public function getDiemdanhSV($masv)
    {
        $user = \Illuminate\Support\Facades\Auth::user()->username;
        $userLevel = $this->handler->getUserLevel($user);

        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $chitietVang = $this->handler->getStudentAttendanceDetail($masv);
        $infoSv = $this->handler->getStudentInfoBasic($masv);

        return view('admincp.diem.diemdanh.ad_chitietvang', compact('chitietVang', 'infoSv'));
    }

    public function getDSLop()
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $email = session()->get('email');

        $emailadmin = session()->get('emailkhaothi');

        $dslopsh = $this->handler->getHomeroomClassList();

        return view('admincp.diem.ad_danhsachlop', compact('dslopsh'));
    }

    public function getDSLopHP(Request $req)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $emailadmin = session()->get('emailkhaothi');
        $email = session()->get('email');

        if ('ptthanh@vku.udn.vn' == $email) {
            exit();
        }

        $namhoc = $this->handler->getNamhocList();

        $nhHienhanh = CacheHelper::get('config/namhh.json');

        if (session()->get('hocky')) {
            if (isset($nhHienhanh)) {
                $nhHienhanh->hocky = session()->get('hocky');
            }
        }

        if (session()->get('namhoc')) {
            if (isset($nhHienhanh)) {
                $nhHienhanh->id = session()->get('namhoc');
            }
        }

        $filters = [
            'namhoc' => ($nhHienhanh->id ?? null),
            'hocky' => ($nhHienhanh->hocky ?? null),
            'thu' => $req->thu,
            'sapxep' => $req->sapxep,
        ];

        $dsLophp = $this->handler->getClassList($filters);

        // Pre-calculate data for the view
        $tuanhientai = \App\Helpers\NamHocHelper::getCurrentWeek();

        $monDoAnIds = $this->handler->getMonDoAnIds();

        $classIds = $dsLophp->pluck('id')->toArray();
        $trongsoMap = $this->handler->getTrongsoByClassIds($classIds);

        return view('khaothi.lophocphan.ad_dslophocphan', compact('dsLophp', 'nhHienhanh', 'namhoc', 'tuanhientai', 'monDoAnIds', 'trongsoMap'));
    }

    public function getDSLopDoan(Request $req)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $emailadmin = session()->get('emailkhaothi');
        $email = session()->get('email');

        if ('ptthanh@vku.udn.vn' == $email) {
            exit();
        }

        $namhoc = $this->handler->getNamhocList();
        $nhHienhanh = CacheHelper::get('config/namhh.json');

        if (session()->get('hocky')) {
            if (isset($nhHienhanh)) {
                $nhHienhanh->hocky = session()->get('hocky');
            }
        }

        if (session()->get('namhoc')) {
            if (isset($nhHienhanh)) {
                $nhHienhanh->id = session()->get('namhoc');
            }
        }

        $filters = [
            'namhoc' => ($nhHienhanh->id ?? null),
            'hocky' => ($nhHienhanh->hocky ?? null),
            'thu' => $req->thu,
            'sapxep' => $req->sapxep,
        ];

        $dsLophp = $this->handler->getProjectClassList($filters);

        // Pre-calculate data for the view
        $tuanhientai = \App\Helpers\NamHocHelper::getCurrentWeek();

        $doan = $this->handler->getHocphanLoaiDoAn();
        $ldoan = explode(',', $doan->values);
        $monDoAnIds = $ldoan;

        $classIds = $dsLophp->pluck('id')->toArray();
        $trongsoMap = $this->handler->getTrongsoByClassIds($classIds);

        return view('khaothi.lophocphan.ad_dslopdoan', compact('dsLophp', 'nhHienhanh', 'namhoc', 'ldoan', 'tuanhientai', 'monDoAnIds', 'trongsoMap'));
    }

    public function getDSLopHPCheck(Request $req)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $emailadmin = session()->get('emailkhaothi');
        $email = session()->get('email');

        $namhoc = $this->handler->getNamhocList();
        $nhHienhanh = CacheHelper::get('config/namhh.json');

        if (session()->get('hocky')) {
            if (isset($nhHienhanh)) {
                $nhHienhanh->hocky = session()->get('hocky');
            }
        }

        if (session()->get('namhoc')) {
            if (isset($nhHienhanh)) {
                $nhHienhanh->id = session()->get('namhoc');
            }
        }

        $filters = [
            'namhoc' => ($nhHienhanh->id ?? null),
            'hocky' => ($nhHienhanh->hocky ?? null),
            'thu' => $req->thu,
            'sapxep' => $req->sapxep,
        ];

        $dsLophp = $this->handler->getClassListForCheck($filters);

        return view('khaothi.lophocphan.ad_dslophocphan_checksiso', compact('dsLophp', 'nhHienhanh', 'namhoc'));
    }

    public function getDSLopHPReport(Request $req)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $emailadmin = session()->get('emailkhaothi');
        $email = session()->get('email');

        if ('ptthanh@vku.udn.vn' == $email) {
            exit();
        }

        $namhoc = $this->handler->getNamhocList();
        $nhHienhanh = CacheHelper::get('config/namhh.json');

        if (session()->get('hocky')) {
            if (isset($nhHienhanh)) {
                $nhHienhanh->hocky = session()->get('hocky');
            }
        }

        if (session()->get('namhoc')) {
            if (isset($nhHienhanh)) {
                $nhHienhanh->id = session()->get('namhoc');
            }
        }

        $filters = [
            'namhoc' => ($nhHienhanh->id ?? null),
            'hocky' => ($nhHienhanh->hocky ?? null),
            'thu' => $req->thu,
            'sapxep' => $req->sapxep,
        ];

        $dsLophp = $this->handler->getClassListForReport($filters);

        // Pre-calculate data for the view
        $tuanhientai = \App\Helpers\NamHocHelper::getCurrentWeek();

        $classIds = $dsLophp->pluck('id')->toArray();
        $trongsoMap = $this->handler->getTrongsoLhpByClassIds($classIds);
        $studentCountMap = $this->handler->getStudentCountsByClassIds($classIds);

        return view('khaothi.lophocphan.ad_dslophocphan_report', compact('dsLophp', 'nhHienhanh', 'namhoc', 'tuanhientai', 'trongsoMap', 'studentCountMap'));
    }

    public function getDSLopTiengAnh(Request $req)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $emailadmin = session()->get('emailkhaothi');
        $email = session()->get('email');

        $dsLophp = $this->handler->getEnglishClassList();

        return view('admincp.lopkhac.ad_dslophocphantienganh', compact('dsLophp'));
    }

    public function chodiemDSLopTiengAnh(Request $req, $id)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $emailadmin = session()->get('emailkhaothi');
        $email = session()->get('email');

        $this->handler->updateEnglishClassGrades($id);

        Session::flash('flash_message', 'Đã cập nhật điểm A cho sinh viên miễn');

        $dsLophp = $this->handler->getEnglishClassList();

        return view('admincp.lopkhac.ad_dslophocphantienganh', compact('dsLophp'));
    }

    public function getDSlopGDPG(Request $req)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }
        $emailadmin = session()->get('emailkhaothi');
        $email = session()->get('email');

        $dsLophp = $this->handler->getDefenseEducationClassList();

        return view('admincp.lopkhac.ad_dslophocphanGDGP', compact('dsLophp'));
    }

    public function getTrongso($id)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $email = session()->get('email');
        $emailadmin = session()->get('emailkhaothi');

        if ('' != $emailadmin) {
            $ttGv = $this->handler->getGiangvienByEmail($email);
            $lophp = $this->handler->getLophocphanById($id);
        } else {
            if (null != $email) {
                $ttGv = $this->handler->getGiangvienByEmail($email);
            } else {
                $user = \Illuminate\Support\Facades\Auth::user()->username;
                $ttGv = $this->handler->getGiangvienByUsername($user);
            }
        }

        $tsLhp = $this->handler->getGradingWeights($id);

        return view('khaothi.lophocphan.set_trongso', compact('ttGv', 'tsLhp', 'lophp'));
    }

    public function postTrongso(Request $request, $id)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $email = session()->get('email');
        $emailadmin = session()->get('emailkhaothi');

        if ('' != $emailadmin) {
            $ttGv = $this->handler->getGiangvienByEmail($email);
            $lophp = $this->handler->getLophocphanById($id);

            $success = $this->handler->saveGradingWeights($request, $id);

            if (!$success) {
                return redirect()->route('gv.getTrongso', $id)->with(['flash_level' => 'unsuccess', 'flash_message' => 'Thay đổi không thành công!']);
            }

            $tsLhp = $this->handler->getGradingWeights($id);

            return view('khaothi.lophocphan.set_trongso', compact('ttGv', 'tsLhp', 'lophp'));
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function getThemSVLHP($id)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $email = session()->get('email');
        $emailadmin = session()->get('emailkhaothi');

        if ('emailkhaothi' != $emailadmin) {
            $dssvlhp = $this->handler->getStudentListForClass($id);
            $lophp = $this->handler->getLophocphanById($id);
            $hocphanId = $lophp->id_hocphan;
            $nhHienhanh = $this->handler->getNhHienHanh();

            $giangvienTen = $this->handler->getTeacherFullNameById($lophp->id_gv);
            $danhsachchitiet_id = $this->handler->getTheoryClassId(
                (string)$lophp->tenlop,
                $nhHienhanh->hocky ?? null,
                $nhHienhanh->id ?? null
            );

            return view('khaothi.lophocphan.them_svlophp', compact('dssvlhp', 'lophp', 'nhHienhanh', 'giangvienTen', 'danhsachchitiet_id') + [
                'hocphanId' => $hocphanId,
            ]);
        }
    }

    public function postThemSVLHP(Request $request, $id)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $emailadmin = session()->get('emailkhaothi');

        if ('' != $emailadmin) {
            $errors = $this->handler->addStudentToClass($request, $id);

            if (!empty($errors)) {
                $errorMessage = implode('<br/>', $errors);
                Session::flash('flash_message', $errorMessage);
            }

            return redirect()->to('/admincp/them-sinh-vien-lhp/' . $id);
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function postXoaSVLHP(Request $request, $id)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $emailadmin = session()->get('emailkhaothi');

        if ('' != $emailadmin) {
            $this->handler->removeStudentFromClass($id);
            Session::flash('flash_message', 'Đã xóa thành công ra khỏi lớp học phần');

            return redirect()->back();
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function XoaAllSVLHP($id)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $emailadmin = session()->get('emailkhaothi');

        if ('' != $emailadmin) {
            $nhHienhanh = $this->handler->getNhHienHanh();
            $namhoc = trim(($nhHienhanh['id'] ?? null));
            $hocky = trim(($nhHienhanh['hocky'] ?? null));

            $this->handler->removeAllStudentsFromClass($id, $namhoc, $hocky);

            Session::flash('flash_message', 'Đã xóa thành công ra khỏi lớp học phần');

            return redirect()->back();
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function getDSEmail($id)
    {
        $email = session()->get('email');

        $emailadmin = session()->get('emailkhaothi');

        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        if ('' != $emailadmin) {
            $ttGv = $this->handler->getGiangvienByEmail($email);
            $lophp = $this->handler->getLophocphanById($id);
        } else {
            if (null != $email) {
                $ttGv = $this->handler->getGiangvienByEmail($email);
            } else {
                $user = \Illuminate\Support\Facades\Auth::user()->username;

                $ttGv = $this->handler->getGiangvienByUsername($user);
            }

            $lophp = $this->handler->getLophocphanById($id);

            $namhh = $this->handler->getNhHienHanh();

            if ($lophp->namhoc != $namhh->id || $lophp->hocky != $namhh->hocky) {
                if ('' != $emailadmin) {
                } else {
                    if (1 == $lophp->trangthai) {
                        exit('Liên hệ với Phòng Khảo Thí để thực hiện thao tác trong quá khứ');
                    }
                }
            }

            if ($lophp->id_gv != $ttGv->id) {
                return;
            }
        }

        $now = getdate();
        $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];

        $nhHienhanh = $this->handler->getNhHienHanh();
        $dotnhapdiem = $this->handler->getFirstDotnhapdiem();

        $dssvlhp = $this->handler->getStudentEmails($id);

        foreach ($dssvlhp as $a) {
            echo $a->email . '<br/>';
        }
        //return view('khaothi.lophocphan.ad_dsemail',compact('dsLophp','nhHienhanh','namhoc'));
    }

    public function getDSEmailPublic($id)
    {
        $dssvlhp = $this->handler->getStudentEmailsPublic($id);

        foreach ($dssvlhp as $a) {
            echo $a->email . '<br/>';
        }
        //return view('khaothi.lophocphan.ad_dsemail',compact('dsLophp','nhHienhanh','namhoc'));
    }

    public function getDSMaSV($id)
    {
        $email = session()->get('email');

        $emailadmin = session()->get('emailkhaothi');

        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        if ('' != $emailadmin) {
            $ttGv = $this->handler->getGiangvienByEmail($email);
            $lophp = $this->handler->getLophocphanById($id);
        } else {
            if (null != $email) {
                $ttGv = $this->handler->getGiangvienByEmail($email);
            } else {
                $user = \Illuminate\Support\Facades\Auth::user()->username;

                $ttGv = $this->handler->getGiangvienByUsername($user);
            }

            $lophp = $this->handler->getLophocphanById($id);

            $namhh = $this->handler->getNhHienHanh();
            $namhh->hocky = 2;
            $namhh->id = 3;

            if ($lophp->namhoc != $namhh->id || $lophp->hocky != $namhh->hocky) {
                if ('' != $emailadmin) {
                } else {
                    if (1 == $lophp->trangthai) {
                        exit('Liên hệ với Phòng KT&ĐBCLGD để thực hiện thao tác trong quá khứ');
                    }
                }
            }

            if ($lophp->id_gv != $ttGv->id) {
                return;
            }
        }

        $dssvlhp = $this->handler->getStudentCodes($id);

        foreach ($dssvlhp as $a) {
            echo $a->masv . '<br/>';
        }
    }

    public function getChuyenSVLHP($id = null)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailkhaothi');

        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        if ('' != $emailadmin) {
            if (null != $id) {
                $sv = $this->handler->getSinhvienInLophocphan($id);

                $nhHienhanh = $this->handler->getNhHienHanh();

                $namhoc = $sv[0]->namhoc ? $sv[0]->namhoc : trim(($nhHienhanh['id'] ?? null));
                $hocky = $sv[0]->hocky ? $sv[0]->hocky : trim(($nhHienhanh['hocky'] ?? null));

                $lophp = $this->handler->getLophocphanForTransfer($namhoc, $hocky, $sv[0]->hocphan_id);

                //$sv = $daco[0]->id_hocphan;
            }

            return view('khaothi.lophocphan.chuyen_svlophp', compact('sv', 'lophp'));
        }
    }

    public function postChuyenSVLHP(Request $request, $id)
    {
        $idLop = $request->id_lop;

        if (null != $idLop) {
            $temp = explode('_', $idLop);
            $idlop = $temp[0];
            $hocphanId = $temp[1];

            $this->handler->transferStudent($id, $idlop, $hocphanId);

            return redirect()->to('/admincp/them-sinh-vien-lhp/' . $idlop);
        }

        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $emailadmin = session()->get('emailkhaothi');

        if ('' != $emailadmin) {
            $errors = $this->handler->addStudentToClass($request, $id);

            if (!empty($errors)) {
                $errorMessage = implode('<br/>', $errors);
                Session::flash('flash_message', $errorMessage);
            }

            return redirect()->to('/admincp/them-sinh-vien-lhp/' . $id);
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function getAddLHP()
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $email = session()->get('email');

        $emailadmin = session()->get('emailkhaothi');
        $dshp = $this->handler->getHocphanList();
        $nhHienhanh = $this->handler->getNhHienHanh();

        $namhoc = ($nhHienhanh['id'] ?? null);
        $hocky = ($nhHienhanh['hocky'] ?? null);

        $giangviens = $this->handler->getGiangvienList();
        $phongs = $this->handler->getPhongList();
        $loplythuyets = $this->handler->getTheoryClassList($namhoc, $hocky);

        return view('khaothi.lophocphan.ad_add_lophocphan_new', compact('dshp', 'nhHienhanh', 'giangviens', 'phongs', 'loplythuyets'));
    }

    public function postAddLHP(Request $request)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailkhaothi');

        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        if ('' != $emailadmin) {
            $id = $this->handler->addClass($request);

            return redirect()->to('/admincp/trong-so/' . $id);
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function getEditLHP($id)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $email = session()->get('email');

        $emailadmin = session()->get('emailkhaothi');
        $nhHienhanh = $this->handler->getNhHienHanh();
        $hpdoan = $this->handler->getLopDoanInfo($id);

        // hpdoan object might have different structure in KhaoThi handler. Let's make sure $hpdoan->namhoc is available or fallback
        $namhoc = $hpdoan->namhoc ?? ($nhHienhanh->id ?? null);
        $hocky = $hpdoan->hocky ?? ($nhHienhanh->hocky ?? null);

        $dshp = $this->handler->getHocphanList();
        $giangviens = $this->handler->getGiangvienList();
        $phongs = $this->handler->getPhongList();
        $loplythuyets = $this->handler->getTheoryClassList($namhoc, $hocky);

        return view('khaothi.lophocphan.ad_edit_lophocphan_new', compact('id', 'hpdoan', 'dshp', 'giangviens', 'phongs', 'loplythuyets'));
    }

    public function postEditLHP(Request $request, $id)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailkhaothi');

        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        if ('' != $emailadmin) {
            $this->handler->updateClass($request, $id);

            return redirect()->to('admincp/danh-sach-lopHP');
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function danhsachlop($id)
    {
        $email = session()->get('email');

        $nhHienhanh = $this->handler->getNhHienHanh();

        if (session()->get('hocky')) {
            if (isset($nhHienhanh)) {
                $nhHienhanh['hocky'] = session()->get('hocky');
            }
        }

        if (session()->get('namhoc')) {
            if (isset($nhHienhanh)) {
                $nhHienhanh['id'] = session()->get('namhoc');
            }
        }

        $namhoc = $this->handler->getNamhocList();

        $diemLhp = $this->handler->getStudentGradesForClass($id);

        $tenlop = $this->handler->getLophocphanTenAndTrangthai($id);

        $trongso = $this->handler->getGradingWeights($id);

        $output = '
		<table width="100%" style="font-family: Times !important">
		<tr>
		<td colspan="3" align="center" width="55%">ĐẠI HỌC ĐÀ NẴNG</td>
		<td colspan="3" align="center" width="45%"><b>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</b></td>
		</tr>
		<tr>
		<td colspan="3" align="center"><b>TRƯỜNG ĐẠI HỌC CNTT & TT VIỆT - HÀN</b></td>
		<td colspan="3" align="center"><b>Độc lập - Tự do - Hạnh phúc</b></td>
		</tr>

		<tr>
		<td colspan="3" align="center">-----------------***-----------------</td>
		<td colspan="3" align="center">      -------------***-------------</td>
		</tr>

		<tr>
		<td align="center" colspan="7" height="100"><span style=" font-size:15px;" class="title"><b>DANH SÁCH SINH VIÊN LỚP HỌC PHẦN
		<br/>
		<div style="text-transform: uppercase; font-size:15px;">' . $tenlop->tenlop . '</div>
		</b></span></td>
		</tr>
		</table>
<br/>
		<table border = "1"  style="font-family: Times !important" width="100%">
		 <thead>
		<tr class="headings">
			<th class="column-title"># </th>
			<th class="column-title">Mã sinh viên</th>
			<th colspan="2" class="column-title" align="center">Họ và tên </th>
			<th class="column-title">Lớp SH</th>
			<th class="column-title">Điểm CC </th>
			<th class="column-title">Điểm Bài tập </th>
			<th class="column-title">Điểm Giữa kỳ </th>
			<th class="column-title">Điểm Cuối kỳ </th>
			<th class="column-title">Điểm Đồ án </th>
			<th class="column-title">Điểm Điểm T10 </th>
			<th class="column-title">Điểm Điểm Chữ </th>
		
		</tr>
		</thead>

		<tbody>
		';
        $stt = 0;

        foreach ($diemLhp as $item) {
            $stt++;
            $item->diem = ',,,,' != $item->diem ? $item->diem : $item->diem_phu;

            $diemItem = explode(',', $item->diem);
            $output .= '
			<tr>
			    <td align="center" class=" ">' . $stt . '</td>
					<td class=" "><b>' . $item->masv . '</b></td>
					<td align="left" class=" ">' . $item->hodem . '</td>
					<td align="left" class=" "><b>' . $item->ten . '</b></td>
					<td align="center" class=" ">' . $item->tenlop . '</td>
					
					<td align="center" class=" ">' . $diemItem[0] . '</td>
					<td align="center" class=" ">' . $diemItem[1] . '</td>
					<td align="center" class=" ">' . $diemItem[2] . '</td>
					<td align="center" class=" ">' . $diemItem[3] . '</td>
					<td align="center" class=" ">' . $diemItem[4] . '</td>
					<td align="center" class=" "><b>' . $item->diemt10 . '</b></td>
					

			</tr>			';
        }
        $output .= '</table>';

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment; filename = dslop-' . ($tenlop->tenlop) . '.xls');
        echo $output;
    }

    public function getDiemHocPhan()
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp/');
        }
        $email = session()->get('email');

        $nhHienhanh = $this->handler->getNhHienHanh();

        if (session()->get('hocky')) {
            if (isset($nhHienhanh)) {
                $nhHienhanh['hocky'] = session()->get('hocky');
            }
        }

        if (session()->get('namhoc')) {
            if (isset($nhHienhanh)) {
                $nhHienhanh['id'] = session()->get('namhoc');
            }
        }
        $namhoc = $this->handler->getNamhocList();

        return view('admincp.diem.diem.ad_thongkediemlophocphan', compact('nhHienhanh', 'namhoc'));
    }

    public function getDiemHocPhanExcel()
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp/');
        }
        $email = session()->get('email');

        $nhHienhanh = $this->handler->getNhHienHanh();

        if (session()->get('hocky')) {
            if (isset($nhHienhanh)) {
                $nhHienhanh['hocky'] = session()->get('hocky');
            }
        }

        if (session()->get('namhoc')) {
            if (isset($nhHienhanh)) {
                $nhHienhanh['id'] = session()->get('namhoc');
            }
        }
        $namhoc = $this->handler->getNamhocList();

        return view('admincp.diem.diem.ad_thongkediemlophocphan_excel', compact('nhHienhanh', 'namhoc'));
    }

    public function getDSHP($id)
    {
        $email = session()->get('email');

        $nhHienhanh = $this->handler->getNhHienHanh();

        if (session()->get('hocky')) {
            if (isset($nhHienhanh)) {
                $nhHienhanh['hocky'] = session()->get('hocky');
            }
        }

        if (session()->get('namhoc')) {
            if (isset($nhHienhanh)) {
                $nhHienhanh['id'] = session()->get('namhoc');
            }
        }

        $namhoc = $this->handler->getNamhocList();

        $diemLhp = $this->handler->getStudentListForCourse($id, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        $tenlop = $this->handler->getLophocphanTenAndTrangthaiByHocphan($id, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));
        $tenlops = $tenlop ? $tenlop->tenlop : '';

        $trongso = $this->handler->getGradingWeights($id);

        $output = '
		<table width="100%" style="font-family: Times !important">
		<tr>
		<td colspan="3" align="center" width="55%">ĐẠI HỌC ĐÀ NẴNG</td>
		<td colspan="3" align="center" width="45%"><b>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</b></td>
		</tr>

		<tr>
		<td colspan="3" align="center"><b>TRƯỜNG ĐẠI HỌC CNTT & TT VIỆT - HÀN</b></td>
		<td colspan="3" align="center"><b>Độc lập - Tự do - Hạnh phúc</b></td>
		</tr>

		<tr>
		<td colspan="3" align="center">-----------------***-----------------</td>
		<td colspan="3" align="center">      -------------***-------------</td>
		</tr>

		<tr>
		<td align="center" colspan="7" height="100"><span style=" font-size:15px;" class="title"><b>DANH SÁCH SINH VIÊN HỌC PHẦN
		<br/>
		<div style="text-transform: uppercase; font-size:15px;">' . $tenlops . '</div>
		</b></span></td>
		</tr>
		</table>
<br/>
		<table border = "1"  style="font-family: Times !important" width="100%">
		 <thead>
		<tr class="headings">
			<th class="column-title"># </th>
			<th class="column-title">Mã sinh viên</th>
			<th colspan="2" class="column-title" align="center">Họ và tên </th>
			<th class="column-title">Email</th>
			<th class="column-title">Lớp học phần</th>
			<th class="column-title">Nhóm</th>
			<th class="column-title">Lần học</th>
			<th class="column-title">GVHD</th>
			
		
		</tr>
		</thead>

		<tbody>
		';
        $stt = 0;
        $masv = [];

        foreach ($diemLhp as $item) {
            $stt++;

            if (!in_array($item->masv, $masv)) {
                $masv[] = $item->masv;
            } else {
                continue;
            }
            $temp = explode('(', $item->tenlop);
            $nhom = '';

            if (count($temp) > 1) {
                $nhom = str_replace(')', '', $temp[1]);
            }

            if (!isset($item->email)) {
                $item->email = '';
            }
            $output .= '
			<tr>
			    <td align="center" class=" ">' . $stt . '</td>
					<td class=" "><b>' . $item->masv . '</b></td>
					<td align="left" class=" ">' . $item->hodem . '</td>
					<td align="left" class=" "><b>' . $item->ten . '</b></td>
					<td align="center" class=" ">' . $item->email . '</td>
					<td align="center" class=" ">' . $item->tenlop . '</td>
					<td align="center" class=" ">' . $nhom . '</td>
					<td align="center" class=" ">' . $item->lanhoc . '</td>
					<td align="center" class=" ">' . $item->gvhodem . ' ' . $item->gvten . '</td>
					
					
					

			</tr>			';
        }
        $output .= '</table>';

        //header("Content-Type: application/xls");
        //header("Content-Disposition: attachment; filename = ".($tenlop->tenlop).".xls");
        echo $output;
    }
}
