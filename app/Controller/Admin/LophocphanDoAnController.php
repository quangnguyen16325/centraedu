<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Handler\Admin\LophocphanDoAnHandler;
use Illuminate\Http\RedirectResponse;
use App\DTO\Admin\ClassManagement\ProjectClassDTO;
use App\DTO\Admin\ClassManagement\ProjectStudentEnrollmentDTO;
use App\DTO\Admin\ClassManagement\DefenseRoundDTO;
use App\DTO\Admin\ClassManagement\ProjectCouncilDTO;
use App\DTO\Admin\ClassManagement\ProjectFilterDTO;

use App\Helpers\CacheHelper;
class LophocphanDoAnController extends AbstractAdminController
{
    protected $handler;

    public function __construct(LophocphanDoAnHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getDoiDoAn(Request $req)
    {
        // View requires namhoc list? No, redirects.
        // But logic fetches it.
        // Logic:
        // 1. Get current academic year (hienhanh)
        // 2. Override with GET params
        // 3. getStudentDoanIds

        // Use helper for consistent academic year selection
        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();

        $arrayName = [];
        $doan = CacheHelper::get('config/string_doan.json');
        $ar = $doan->values;

        $a = $this->handler->getStudentDoanIds($currentTerm['id'], $currentTerm['hocky'], $req->masv, $ar);

        if (0 == count($a)) {
            exit('SV không có bất cứ môn học đồ án trong học kỳ này');
        }

        return redirect()->route('ad.themSinhvienLHPDoAn', ['id' => $a[0]->id, 'masv' => $req->masv]);
    }

    public function getDSLopHPDoAnTongHop()
    {
        set_time_limit(0);

        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                if ('' == session()->get('emailphutrach')) {
                    return redirect()->route('ad.getLoginAD');
                }
            }
        }

        $ctx = $this->handler->getAdminContext();
        $namhoc = $ctx['namhoc'];
        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();


        // Get project types with counts
        $projectTypes = $this->handler->getProjectTypeCounts($currentTerm['id'], $currentTerm['hocky']);

        // Check view mode
        $viewMode = request()->get('view_mode', 'list');

        if ('dashboard' == $viewMode) {
            return view('admincp.doan.ad_tonghop_doan_dashboard', compact('currentTerm', 'namhoc', 'projectTypes'));
        }

        return view('admincp.doan.ad_tonghop_doan', compact('currentTerm', 'namhoc', 'projectTypes'));
    }

    public function getDSLopHPDoAn($id = null)
    {
        set_time_limit(0);

        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                if ('' == session()->get('emailphutrach')) {
                    return redirect()->route('ad.getLoginAD');
                }
            }
        }

        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');
        $khoa = '' == session()->get('emailphutrach') ? null : session()->get('emailphutrach');

        $namhoc = $this->handler->getAcademicYearOptions();
        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();

        // Use handler to get students
        $dssvlhp = $this->handler->getStudentsInLhpDoAn($id);

        //TRU THE DUC RA
        $doan = CacheHelper::get('config/string_doan.json');
        $doanValue2 = explode(',', $doan->values);

        $classList = $this->handler->getDslhpDoan(new ProjectFilterDTO(
            namhoc: (int) $currentTerm['id'],
            hocky: (int) $currentTerm['hocky'],
            hocphanId: $id ? (int) $id : null,
            phongbanId: $khoa,
            isRaw: false,
            doanIds: $doanValue2
        ));

        // Get project types with counts
        $projectTypes = $this->handler->getProjectTypeCounts($currentTerm['id'], $currentTerm['hocky']);

        // Check view mode
        $viewMode = request()->get('view_mode', 'list');

        if ('dashboard' == $viewMode) {
            // Return the specific dashboard (Charts + List)
            return view(
                'admincp.doan.ad_dslophocphan_dashboard',
                [
                    'dsLophp' => $classList,
                    'id' => $id,
                    'namhoc' => $namhoc,
                    'nhHienhanh' => $currentTerm,
                    'dssvlhp' => $dssvlhp,
                    'doan_value2' => $doanValue2,
                    'project_types' => $projectTypes,
                ]
            );
        }

        // Pass to view
        return view(
            'admincp.doan.ad_dslophocphan_doan',
            [
                'dsLophp' => $classList,
                'id' => $id,
                'namhoc' => $namhoc,
                'nhHienhanh' => $currentTerm,
                'dssvlhp' => $dssvlhp,
                'doan_value2' => $doanValue2,
                'project_types' => $projectTypes,
            ]
        );
    }

    public function getDSLopHPDoAnRaw($id = null)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->route('ad.getLoginAD');
        }

        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        $namhoc = $this->handler->getAcademicYearOptions();
        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();

        $dssvlhp = $this->handler->getStudentsInLhpDoAn($id);

        $classList = $this->handler->getDslhpDoan(new ProjectFilterDTO(
            namhoc: (int) $currentTerm['id'],
            hocky: (int) $currentTerm['hocky'],
            hocphanId: $id ? (int) $id : null,
            isRaw: true
        ));

        return view(
            'admincp.doan.ad_dslophocphan_doan_raw',
            [
                'dssvlhp' => $dssvlhp,
                'dsLophp' => $classList,
                'nhHienhanh' => $currentTerm,
                'namhoc' => $namhoc,
                'id' => $id,
            ]
        );
    }

    public function getDoAnChiTiet()
    {
        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                return redirect()->route('ad.getLoginAD');
            }
        }

        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        $namhoc = $this->handler->getAcademicYearOptions();
        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();

        $classList = $this->handler->getDetailLhpDoAn($currentTerm['id'], $currentTerm['hocky']);

        return view('admincp.doan.ad_dslophocphan_doan', [
            'dsLophp' => $classList,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
        ]);
    }

    public function themSVLHPDoAnChiTiet(Request $request, $id)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            return redirect()->route('ad.getLoginAD');
        }

        $this->handler->ensureDoanEntries($id);

        return redirect()->to('/admincp/them-sinh-vien-lhp-doan/' . $id);
    }

    public function getAddLHPDoAn()
    {
        $email = session()->get('email');

        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            return redirect()->route('ad.getLoginAD');
        }

        return view('admincp.doan.ad_add_lophocphandoan');
    }

    public function postAddLHPDoAn(Request $request): RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->route('ad.getLoginAD');
        }

        $ctx = $this->handler->getAdminContext();
        $dto = ProjectClassDTO::fromRequest($request);

        $id = $this->handler->createLhpDoan($dto, $ctx['nhHienhanh']['id'], $ctx['nhHienhanh']['hocky']);

        return redirect()->to('/admincp/them-sinh-vien-lhp-doan/' . $id);
    }

    public function getEditLHPDoAn($id)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if ('admin' == $emailadmin || '' != session()->get('emailphutrach')) {
            $hpdoan = $this->handler->getLhpDoAnForEdit($id);

            return view('admincp.doan.ad_edit_lophocphandoan', compact('hpdoan'));
        } else {
            return redirect()->route('ad.getLoginAD');
        }
    }

    public function getXoaLHPDoAn(Request $request, $id)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if ('admin' == $emailadmin || '' != session()->get('emailphutrach')) {
            $this->handler->deleteLhpDoan($id);

            Session::flash('flash_message', 'Đã xóa lớp học phần đồ án');

            return redirect()->back();
        } else {
            return redirect()->route('ad.getLoginAD');
        }
    }

    public function postEditLHPDoAn(Request $request): RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->route('ad.getLoginAD');
        }

        $dto = ProjectClassDTO::fromRequest($request);
        $this->handler->updateLhpDoan($request->id, $dto);

        return redirect()->route('ad.getDSLopHPDoAn');
    }

    public function getThemSVLHPDoAn($id)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach')) {
                return redirect()->route('ad.getLoginAD');
            }
        }

        $dssvlhp = $this->handler->getStudentsForAdd($id);

        $lophp = $this->handler->getLhpById($id);
        $hocphanId = $lophp ? $lophp->id_hocphan : null;

        return view('admincp.doan.them_svlophpdoan', [
            'dssvlhp' => $dssvlhp,
            'hocphanId' => $hocphanId,
            'lophp' => $lophp,
            'id' => $id,
        ]);
    }

    public function postThemSVLHPDoAn(Request $request): RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->route('ad.getLoginAD');
        }

        $ctx = $this->handler->getAdminContext();
        $dto = ProjectStudentEnrollmentDTO::fromRequest($request);

        $error = $this->handler->addStudentsToClass($dto, $request->id, $ctx['nhHienhanh']['id'], $ctx['nhHienhanh']['hocky']);

        if ($error) {
            Session::flash('flash_message', $error);
        }

        return redirect()->route('ad.themSinhvienLHPDoAn', ['id' => $request->id]);
    }

    public function duyetdecuong(Request $request, $id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->route('ad.getLoginAD');
        }

        $this->handler->updateDecuongStatus($id, 1);

        return redirect()->back();
    }

    public function khongduyetdecuong(Request $request, $id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->route('ad.getLoginAD');
        }

        $this->handler->updateDecuongStatus($id, 0);

        return redirect()->back();
    }

    public function xoalop(Request $request, $id)
    {
        // Note: keeping method name as is, though logic seems to be about resetting decuong status
        if (null == session()->get('emailadmin')) {
            return redirect()->route('ad.getLoginAD');
        }

        $this->handler->updateDecuongStatus($id, 0);

        return redirect()->back();
    }

    //KHONG DUOC BAO VE
    public function getDAKhongBaoVe($id = null)
    {
        set_time_limit(0);
        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                if ('' == session()->get('emailphutrach')) {
                    return redirect()->route('ad.getLoginAD');
                }
            }
        }
        $khoa = '' == session()->get('emailphutrach') ? null : session()->get('emailphutrach');
        $namhoc = $this->handler->getAcademicYearOptions();
        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();


        $dssvlhp = $this->handler->getStudentsInLhpDoAn($id);

        $classListTemp = CacheHelper::get(
            'config/lophocphan_doan_' . $currentTerm['id'] . '_' . $currentTerm['hocky'] . '.json'
        );
        $classList2 = [];
        $classList = [];
        //CHI TIET
        if (null != $id) {
            foreach ($classListTemp as $lhp) {
                if ($lhp->id_hocphan == $id) {
                    $classList2[] = $lhp;
                }
            }
        }

        if (null != session()->get('emailadmin') || null != session()->get('emailkhaothi')) {
            $classList = $classList2;
        } elseif (null != $khoa) {
            foreach ($classList2 as $lhp) {
                if ($lhp->phongban_id == $khoa) {
                    $classList[] = $lhp;
                }
            }
        }

        return view('admincp.doan.ad_dskhongbaove_doan', [
            'dssvlhp' => $dssvlhp,
            'dsLophp' => $classList,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
            'id' => $id,
        ]);
    }

    //KHONG DUOC BAO VE
    public function getDAKhongBaoVeHome($id = null)
    {
        set_time_limit(0);
        include resource_path('views/home/common/path_config.php.inc');
        include_once resource_path('views/home/common/function.php');

        $ctx = $this->handler->getAdminContext();
        $namhoc = $ctx['namhoc'];
        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();


        $doan = CacheHelper::get('config/string_doan.json');
        $doanValue2 = explode(',', $doan->values);
        $classList = $this->handler->getDslhpDoan(new ProjectFilterDTO(
            namhoc: (int) $currentTerm['id'],
            hocky: (int) $currentTerm['hocky'],
            hocphanId: $id ? (int) $id : null,
            isRaw: false,
            doanIds: $doanValue2
        ));

        $detailList = $this->handler->getDoAnNhomChiTiet($currentTerm['id'], $currentTerm['hocky']);
        CacheHelper::put(
            'config/lophocphan_lopdoan_' . $currentTerm['id'] . '_' . $currentTerm['hocky'] . '.json',
            response()->json($detailList)->getContent()
        );

        return view('home.doan.home_dskhongbaove_doan_home', [
            'dsLophp' => $classList,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
            'id' => $id,
        ]);
    }

    //AJAX KHONG DUOC BAO VE
    public function getAjaxDAKhongBaoVeHome(Request $req, $id)
    {
        $className = $req->tenlop;
        $lecturer = $req->giangvien;
        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();


        return view('home.doan.ajax_home_dskhongbaove_doan_home', [
            'id' => $id,
            'tenlop' => $className,
            'giangvien' => $lecturer,
            'nhHienhanh' => $currentTerm,
        ]);
    }

    //KHONG DUOC BAO VE
    public function getDABaoVeHome(Request $req, $id = null)
    {
        set_time_limit(0);
        include resource_path('views/home/common/path_config.php.inc');
        include_once resource_path('views/home/common/function.php');

        $namhoc = $this->handler->getAcademicYearOptions();
        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();


        // Note: original code calls getDslhpDoan with raw=true
        $classList = $this->handler->getDslhpDoan(new ProjectFilterDTO(
            namhoc: (int) $currentTerm['id'],
            hocky: (int) $currentTerm['hocky'],
            hocphanId: $id ? (int) $id : null,
            isRaw: true
        ));

        if (2 == $currentTerm['hocky']) {
            $classList2 = $this->handler->getDslhpDoan(new ProjectFilterDTO(
                namhoc: (int) $currentTerm['id'],
                hocky: 3,
                hocphanId: $id ? (int) $id : null,
                isRaw: true
            ));
            $classList = $classList->merge($classList2);
        }

        return view('home.doan.home_dsbaove_doan_home', [
            'dsLophp' => $classList,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
            'id' => $id,
        ]);
    }

    //AJAX KHONG DUOC BAO VE
    public function getAjaxDABaoVeHome(Request $req, $id)
    {
        $className = $req->tenlop;
        $lecturer = $req->giangvien;
        $stt = 0;

        return view('home.doan.ajax_home_dsbaove_doan_home', [
            'stt' => $stt,
            'id' => $id,
            'tenlop' => $className,
            'giangvien' => $lecturer,
        ]);
    }

    public function getDSDotBaoVe()
    {
        $email = session()->get('email');

        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                if ('' == session()->get('emailphutrach')) {
                    return redirect()->route('ad.getLoginAD');
                }
            }
        }
        $ctx = $this->handler->getAdminContext();
        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();
        $namhoc = $ctx['namhoc'];


        //if (isset($nhHienhanh)) { $nhHienhanh->hocky = 1; }

        return view('admincp.doan.hoidong.ad_dsdotbaove', [
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
        ]);
    }

    public function getThemDotBaoVe()
    {
        $email = session()->get('email');

        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                if ('' == session()->get('emailphutrach')) {
                    return redirect()->route('ad.getLoginAD');
                }
            }
        }
        $ctx = $this->handler->getAdminContext();
        $namhoc = $ctx['namhoc'];
        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();


        //if (isset($nhHienhanh)) { $nhHienhanh->hocky = 1; }

        return view('admincp.doan.hoidong.ad_them_dotbaove', [
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
        ]);
    }

    public function postThemDotBaoVe(Request $request): RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->route('ad.getLoginAD');
        }

        $ctx = $this->handler->getAdminContext();
        $dto = DefenseRoundDTO::fromRequest($request, $ctx['nhHienhanh']);

        if (count($this->handler->checkDefenseRoundExists($dto->id_hocphan, $dto->namhoc, $dto->hocky)) > 0) {
            Session::flash('flash_message', 'Dữ liệu đợt bảo vệ này đã được khởi tạo rồi');

            return redirect()->route('ad.getDSDotBaoVe');
        }

        $this->handler->createDefenseRound($dto);

        return redirect()->to('/admincp/do-an/de-cuong-doan/');
    }

    public function postSuaDotBaoVe(Request $request): RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->route('ad.getLoginAD');
        }

        $ctx = $this->handler->getAdminContext();
        $dto = DefenseRoundDTO::fromRequest($request, $ctx['nhHienhanh']);

        $this->handler->updateDefenseRound($request->id, $dto);

        Session::flash('flash_message', 'Đã cập nhật đợt bảo vệ thành công');

        return redirect()->route('ad.getDSDotBaoVe');
    }

    public function getSuaDotBaoVe($id)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                if ('' == session()->get('emailphutrach')) {
                    return redirect()->route('ad.getLoginAD');
                }
            }
        }

        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();
        $namhoc = $this->handler->getAcademicYearOptions();


        $chitiet = $this->handler->getDefenseRoundConfig($id);

        if (null == $chitiet) {
            exit();
        }

        return view('admincp.doan.hoidong.ad_sua_dotbaove', [
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
            'chitiet' => $chitiet,
            'id' => $id,
        ]);
    }

    public function getDSHoiDong($id = null)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                if ('' == session()->get('emailphutrach')) {
                    return redirect()->route('ad.getLoginAD');
                }
            }
        }

        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();

        $namhoc = $this->handler->getAcademicYearOptions();

        $detailList = $this->handler->getCouncils($id);
        $detailList2 = $this->handler->getAllCouncils();
        CacheHelper::put(
            'home/doan_danhsachchitiet.json',
            response()->json($detailList2)->getContent()
        );

        $studentListFull = $this->handler->getStudentDoanListFull();
        CacheHelper::put('home/doan_dssinhvien.json', response()->json($studentListFull)->getContent());

        return view('admincp.doan.hoidong.ad_dshoidong', [
            'id' => $id,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
            'danhsachchitiet' => $detailList,
        ]);
    }

    public function getInDSHoiDong($id = null)
    {
        $email = session()->get('email');
        $teacherInfo = $this->handler->getTeacherByEmail($email);
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                return redirect()->route('ad.getLoginAD');
            }
        }

        $detailList = $this->handler->getCouncilDetail($id);

        $res = $this->handler->getCouncilHocPhan($id);

        if (empty($res)) {
            exit();
        }
        $hocphanId = $res[0]->id_hocphan;

        $studentList = $this->handler->getStudentsByCouncil($id, $hocphanId);

        if (empty($studentList)) {
            exit('Chưa có sv trong hội đồng');
        }

        return view('admincp.doan.hoidong.ad_indshoidong', [
            'id' => $id,
            'danhsachchitiet' => $detailList,
            'dssinhvien' => $studentList,
        ]);
    }

    public function getInDSHoiDong2($id = null)
    {
        $email = session()->get('email');

        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                return redirect()->route('ad.getLoginAD');
            }
        }

        $ctx = $this->handler->getAdminContext();
        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();
        $namhoc = $ctx['namhoc'];


        $detailList = $this->handler->getCouncilDetailWithTeachers($id);
        $councilData = $this->handler->getCouncilStudents($id);

        if (!$councilData['hocphan_id']) {
            exit();
        }
        $studentList = $councilData['students'];

        if (0 == count($studentList)) {
            exit('Chưa có sv trong hội đồng');
        }

        return view(
            'admincp.doan.hoidong.ad_indshoidong2',
            [
                'nhHienhanh' => $currentTerm,
                'namhoc' => $namhoc,
                'danhsachchitiet' => $detailList,
                'dssinhvien' => $studentList,
                'id' => $id,
            ]
        );
    }

    public function getInDSHoiDong3($id = null)
    {
        $email = session()->get('email');

        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                return redirect()->route('ad.getLoginAD');
            }
        }

        $resolved = $this->handler->resolveCouncilAcademicYear($id);

        if (!$resolved) {
            exit();
        }
        $currentTerm = $resolved['nhHienhanh'];
        $namhoc = $this->handler->getAcademicYearOptions();

        $detailList = $this->handler->getCouncilDetailWithTeachers($id);
        $councilData = $this->handler->getCouncilStudents($id);

        if (!$councilData['hocphan_id']) {
            exit();
        }
        $studentList = $councilData['students'];

        if (0 == count($studentList)) {
            exit('Chưa có sv trong hội đồng');
        }

        return view(
            'admincp.doan.hoidong.ad_indshoidong3',
            [
                'nhHienhanh' => $currentTerm,
                'namhoc' => $namhoc,
                'danhsachchitiet' => $detailList,
                'dssinhvien' => $studentList,
                'id' => $id,
            ]
        );
    }

    public function getInDSHoiDong5($id = null)
    {
        $email = session()->get('email');

        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                return redirect()->route('ad.getLoginAD');
            }
        }

        $ctx = $this->handler->getAdminContext();
        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();
        $namhoc = $ctx['namhoc'];


        $detailList = $this->handler->getCouncilDetailWithTeachers($id);
        $councilData = $this->handler->getCouncilStudents($id);

        if (!$councilData['hocphan_id']) {
            exit();
        }
        $studentList = $councilData['students'];

        if (0 == count($studentList)) {
            exit('Chưa có sv trong hội đồng');
        }

        return view(
            'admincp.doan.hoidong.ad_indshoidong5',
            [
                'nhHienhanh' => $currentTerm,
                'namhoc' => $namhoc,
                'danhsachchitiet' => $detailList,
                'dssinhvien' => $studentList,
                'id' => $id,
            ]
        );
    }

    public function getInDSHoiDong4($id = null)
    {
        $email = session()->get('email');

        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                return redirect()->route('ad.getLoginAD');
            }
        }

        $ctx = $this->handler->getAdminContext();
        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();
        $namhoc = $ctx['namhoc'];


        $detailList = $this->handler->getCouncilDetailWithTeachers($id);

        $resolved = $this->handler->resolveCouncilAcademicYear($id);

        if (!$resolved) {
            exit();
        }
        $currentTerm = $resolved['nhHienhanh'];
        $hocphanId = $resolved['hocphan_id'];

        $councilData = $this->handler->getCouncilStudents($id);
        $studentList = $councilData['students'];

        if (0 == count($studentList)) {
            exit('Chưa có sv trong hội đồng');
        }

        return view(
            'admincp.doan.hoidong.ad_indiemhoidong',
            [
                'nhHienhanh' => $currentTerm,
                'namhoc' => $namhoc,
                'danhsachchitiet' => $detailList,
                'dssinhvien' => $studentList,
                'id' => $id,
            ]
        );
    }

    public function getInDSHoiDong6($id = null)
    {
        $email = session()->get('email');

        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                return redirect()->route('ad.getLoginAD');
            }
        }

        $resolved = $this->handler->resolveCouncilAcademicYear($id);

        if (!$resolved) {
            exit();
        }
        $currentTerm = $resolved['nhHienhanh'];
        $namhoc = $this->handler->getAcademicYearOptions();

        $detailList = $this->handler->getCouncilDetailWithTeachers($id);
        $councilData = $this->handler->getCouncilStudents($id);
        $studentList = $councilData['students'];

        if (0 == count($studentList)) {
            exit('Chưa có sv trong hội đồng');
        }

        return view(
            'admincp.doan.hoidong.ad_indiemhoidong_tonghop',
            [
                'nhHienhanh' => $currentTerm,
                'namhoc' => $namhoc,
                'danhsachchitiet' => $detailList,
                'dssinhvien' => $studentList,
                'id' => $id,
            ]
        );
    }

    public function getXemDiemHoiDong($id = null)
    {
        $email = session()->get('email');

        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                return redirect()->route('ad.getLoginAD');
            }
        }

        $namhoc = $this->handler->getAcademicYearOptions();

        $data = $this->handler->getCouncilGradeData($id, $email);

        if (!$data['hocphan_id']) {
            exit();
        }

        return view('admincp.doan.hoidong.xem_diem_hoidong', compact('id') + $data);
    }

    public function nhapdiemhoidong($id = null)
    {
        $email = session()->get('email');

        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                return redirect()->route('ad.getLoginAD');
            }
        }

        $namhoc = $this->handler->getAcademicYearOptions();

        $data = $this->handler->getCouncilGradeData($id, $email);

        if (!$data['hocphan_id']) {
            exit();
        }

        return view('admincp.doan.hoidong.sv_diem_hoidong', compact('id') + $data);
    }

    public function getDSHoiDongHome($id = null)
    {
        include resource_path('views/home/common/path_config.php.inc');
        include_once resource_path('views/home/common/function.php');
        $email = session()->get('email');

        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            return redirect()->route('ad.getLoginAD');
        }
        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();
        $currentTerm['id'] = 1; // original code fixes id=1

        $namhoc = $this->handler->getAcademicYearOptions();

        $detailList = $this->handler->getCouncilsByDot($id);

        //if (isset($nhHienhanh)) { $nhHienhanh->hocky = 1; }
        return view('home.doan.home_dshoidong_home', [
            'id' => $id,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
            'danhsachchitiet' => $detailList,
        ]);
    }

    public function getInDSHoiDongHome($id = null)
    {
        include resource_path('views/home/common/path_config.php.inc');
        include_once resource_path('views/home/common/function.php');

        $email = session()->get('email');

        $emailadmin = session()->get('emailadmin');

        $infoList = CacheHelper::get('home/doan_info.json');

        if (null == $infoList) {
            exit();
        }
        $selectedInfo = [];

        foreach ($infoList as $s) {
            if ($s->aid == $id) {
                $selectedInfo[] = $s;
                break;
            }
        }

        if (0 == count($selectedInfo)) {
            exit();
        }

        $detailListFull = CacheHelper::get('home/doan_danhsachchitiet.json');
        $detailList = [];

        foreach ($detailListFull as $s) {
            if ($s->aid == $id) {
                $detailList[] = $s;
            }
        }

        $dotInfo = $this->handler->getDotInfoById($selectedInfo[0]->dot_id);

        if (0 == count($dotInfo)) {
            exit();
        }

        $studentListFull = CacheHelper::get('home/doan_dssinhvien.json');

        if (!$studentListFull) {
            exit();
        }
        $studentList = [];

        foreach ($studentListFull as $s) {
            if ($s->hoidong_id == $id && $s->namhoc == $dotInfo[0]->namhoc && $s->hocky == $dotInfo[0]->hocky) {
                $studentList[] = $s;
            }
        }

        //if (isset($nhHienhanh)) { $nhHienhanh->hocky = 1; }
        if (null == $selectedInfo) {
            exit();
        }

        return view('home.doan.home_indshoidong_home', [
            'info' => $selectedInfo,
            'danhsachchitiet' => $detailList,
            'dssinhvien' => $studentList,
            'id' => $id,
        ]);

        return view('home.doan.home_indshoidong_home', [
            'info' => $selectedInfo,
            'danhsachchitiet' => $detailList,
            'dssinhvien' => $studentList,
            'id' => $id,
        ]);
    }

    public function getXemDSHoiDong($id = null)
    {
        $email = session()->get('email');

        $emailadmin = session()->get('emailadmin');

        $infoList = $this->handler->getAllCouncilInfos();

        if (null == $infoList) {
            exit();
        }
        $selectedInfo = [];

        foreach ($infoList as $s) {
            if ($s->aid == $id) {
                $selectedInfo[] = $s;

                break;
            }
        }

        if (0 == count($selectedInfo)) {
            exit();
        }

        $detailListFull = CacheHelper::get('home/doan_danhsachchitiet.json');
        $detailList = [];

        foreach ($detailListFull as $s) {
            if ($s->aid == $id) {
                $detailList[] = $s;
            }
        }

        $dotInfo = $this->handler->getDotInfoById($selectedInfo[0]->dot_id);

        if (0 == count($dotInfo)) {
            exit();
        }

        $studentListFull = CacheHelper::get('home/doan_dssinhvien.json');

        if (!$studentListFull) {
            exit();
        }
        $studentList = [];

        $hocphanId = $this->handler->getHocphanIdByCouncilId($id);

        if (0 == count($hocphanId)) {
            exit();
        }

        foreach ($studentListFull as $s) {
            if (
                $s->hoidong_id == $id
                && isset($s->namhoc) && $s->namhoc == $dotInfo[0]->namhoc
                && isset($s->hocky) && $s->hocky == $dotInfo[0]->hocky
                && $s->hocphan_id == $hocphanId[0]->id_hocphan
            ) {
                $studentList[] = $s;
            }
        }

        //if (isset($nhHienhanh)) { $nhHienhanh->hocky = 1; }
        if (null == $selectedInfo) {
            exit();
        }

        return view('gv.doan.hoidong.xem_dsbaove_doan', [
            'info' => $selectedInfo,
            'danhsachchitiet' => $detailList,
            'dssinhvien' => $studentList,
            'id' => $id,
        ]);
    }

    public function taidecuongdoan()
    {
        $namhoc = $this->handler->getAcademicYearOptions();
        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();


        return view('admincp.doan.decuong.list', [
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
        ]);
    }

    public function taidecuongdoanchitiet($id)
    {
        $email = session()->get('emailgv');

        if (!Auth::check() && null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $teacherInfo = $this->handler->getTeacherByEmail($email);
        $classInfo = $this->handler->getLhpById($id, ['id', 'tenlop', 'id_gv', 'namhoc', 'hocky']);

        $ctx = $this->handler->getAdminContext();
        $namhoc = $ctx['namhoc'];
        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();


        $classList = CacheHelper::get(
            'config/lophocphan_' . $currentTerm['id'] . '_' . $currentTerm['hocky'] . '.json'
        );
        $classDetails = [];
        $councilName = '';
        $lecturerList = '';

        foreach ($classList as $l) {
            if ($l->id_hocphan == $id) {
                $temp = (object)['tenlop' => null, 'tenhd' => null, 'id' => null];

                $temp->id = $l->id;
                $temp->tenlop = $l->tenlop;
                $lecturerList = CacheHelper::get('config/giangvien.json');

                foreach ($lecturerList as $g) {
                    if ($g->id == $l->id_gv) {
                        $temp->tenhd = $g->chucdanh . ' ' . $g->hodem . ' ' . $g->ten;
                        break;
                    }
                }

                $classDetails[] = $temp;
            }
        }

        if (null == $classDetails) {
            exit();
        }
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
			<td align="center" colspan="7" height="100">
				<span style=" font-size:18px;" class="title">
					<b>DANH SÁCH ĐỀ CƯƠNG CHI TIẾT CẦN ĐƯỢC DUYỆT
					<br/>
					<div style="text-transform: uppercase; font-size:18px;">' . $classDetails[0]->tenlop . '</div>
					</b>
				</span>
			</td>
			</tr>
			</table>
	<br/>
			<table border = "1"  style="font-family: Times !important" width="100%">
			<tr>
			<th width="5%">STT</th>
			<th width="5%">Tên đề tài</th>          
			<th width="">Kết quả dự kiến</th>          
			<th width="">Xác nhận đề cương</th>          
			<th width="">Tải về</th>          
			<th width="">Tên SV thực hiện</th>          
			<th width="">Email</th>          
			<th width="">GV hướng dẫn</th>          
			<th width="">Ghi chú</th>          
			</tr>
			<tr>
			</tr>
			';
        $stt = 0;
        $studentDetails = CacheHelper::get('config/sinhvien2.json');

        foreach ($classDetails as $classItem) {
            $studentProjects = $this->handler->getStudentProjectDetails($classItem->id);

            foreach ($studentProjects as $projectItem) {
                $projectName = $projectItem->tendetai;
                $expectedResult = $projectItem->ketquadukien;
                $fileOutline = $projectItem->filedecuong;
                $ten = '';
                $email = '';

                foreach ($studentDetails as $studentItem) {
                    if ($studentItem->masv == $projectItem->masv) {
                        $ten = $studentItem->hodem . ' ' . $studentItem->ten;
                        $email = $studentItem->email;

                        break;
                    }
                }

                $xacnhandecuong = !$projectItem->xacnhandecuong ? 'GV chưa xác nhận' : 'GV đã xác nhận rồi';

                if ('' != $projectItem->nhom) {
                    $xacnhandecuong = '';
                }
                $stt++;

                $projectItem->filedecuong = str_replace('|', '', $projectItem->filedecuong);
                $output .= '
				<tr>
				<td>' . $stt . '</td>
				<td>' . $projectItem->tendetai . '</td>
				<td>' . $projectItem->ketquadukien . '</td>
				<td>' . $xacnhandecuong . '</td><td>';

                if ('' != $projectItem->filedecuong) {
                    $output .= '
				<a href="' . url('/uploads/' . $projectItem->filedecuong) . '">Xem</a>
				';
                }
                $output .= '
				</td><td>' . $ten . '</td>
				<td>' . $email . '</td>
				<td>' . $classItem->tenhd . '</td>
				<td>' . $projectItem->ghichu . '</td>
				
				</tr>			';
            }
        }
        $output .= '</table>';
        header('Content-Type: application/xls');
        header('Content-Disposition: attachment; filename = Đề_Cương_Chi_Tiết_' . ($classDetails[0]->tenlop) . '.xls');
        echo $output;
        exit();
    }

    public function postThemSVVaoHoiDong(Request $request, $id): RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                return redirect()->route('ad.getLoginAD');
            }
        }

        $dto = ProjectStudentEnrollmentDTO::fromRequest($request);
        $error = $this->handler->addStudentsToCouncil($id, $dto);

        if ($error) {
            Session::flash('flash_message', $error);
        }

        return redirect()->to('/admincp/hoi-dong/in-danh-sach-hoi-dong/' . $id);
    }

    public function xoaSV(Request $request, $id)
    {
        $masv = $request->masv;

        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                return redirect()->route('ad.getLoginAD');
            }
        }

        $this->handler->removeStudentFromCouncil($id, $masv);

        return redirect()->to('/admincp/hoi-dong/in-danh-sach-hoi-dong/' . $id);
    }

    public function getDSLopHPThucTap(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->route('ad.getLoginAD');
        }

        $emailadmin = session()->get('emailadmin');
        $email = session()->get('email');

        $ctx = $this->handler->getAdminContext();
        $namhoc = $ctx['namhoc'];
        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();


        $classList = $this->handler->getThucTapClasses($currentTerm['id'], $currentTerm['hocky']);

        return view('admincp.doan.ad_dslophocphan_thuctap', [
            'dsLophp' => $classList,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
        ]);
    }

    public function getAddHoiDong()
    {
        $email = session()->get('email');

        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                return redirect()->route('ad.getLoginAD');
            }
        }

        return view('admincp.doan.hoidong.ad_add_hoidong');
    }

    public function postAddHoiDong(Request $request): RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                return redirect()->route('ad.getLoginAD');
            }
        }

        $dto = ProjectCouncilDTO::fromRequest($request);
        $this->handler->createCouncil($dto);

        Session::flash('flash_message', 'Đã tạo hội đồng thành công');

        return redirect()->to('/admincp/hoi-dong/danh-sach-hoi-dong/' . $request->input('dot_id'));
    }

    public function getEditHoiDong($id)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                return redirect()->route('ad.getLoginAD');
            }
        }

        $councilItem = $this->handler->getCouncilForEdit($id);

        return view('admincp.doan.hoidong.ad_edit_hoidong', [
            'item' => $councilItem,
        ]);
    }

    public function postEditHoiDong(Request $request): RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                return redirect()->route('ad.getLoginAD');
            }
        }

        $dto = ProjectCouncilDTO::fromRequest($request);
        $this->handler->updateCouncil($request->id, $dto);

        return redirect()->back();
    }

    public function getXoaHoiDong(Request $request)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                return redirect()->route('ad.getLoginAD');
            }
        }

        $this->handler->deleteCouncil($request->id);

        return redirect()->back();
    }

    public function xoaSuaDotBaoVe(Request $request)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } elseif (null != session()->get('emailphutrach')) {
            } else {
                return redirect()->route('ad.getLoginAD');
            }
        }

        $this->handler->deleteDefenseRound($request->id);

        return redirect()->back();
    }
}
