<?php

namespace App\Controller\KhaoThi;

use App\Controller\Base\AbstractKhaoThiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Handler\KhaoThi\LichThiHandler;
use App\DTO\Admin\Exam\ExamScheduleDTO;
use App\DTO\Admin\Exam\ExamRoomDTO;
use App\DTO\Admin\Exam\ExamCouncilDTO;
use App\DTO\Admin\ClassManagement\AcademicContextDTO;

class LichThiController extends AbstractKhaoThiController
{
    private $handler;

    public function __construct(LichThiHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getDSLichThiHome(Request $req)
    {
        set_time_limit(0);
        include resource_path('views/home/common/path_config.php.inc');
        include_once resource_path('views/home/common/function.php');

        $currentTermDto = AcademicContextDTO::fromRequest($req, (array)$this->handler->getNhHienHanh());
        $nhHienhanh = (object)$this->handler->applySessionOverrides($currentTermDto);

        $ds = $this->handler->getExamScheduleHome($currentTermDto);

        return view('home.lichthi.viewall', compact('ds') + ['nhHienhanh' => $nhHienhanh]);
    }

    public function getDS(Request $req)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $currentTermDto = AcademicContextDTO::fromRequest($req, (array)$this->handler->getNhHienHanh());
        $nhHienhanh = (object)$this->handler->applySessionOverrides($currentTermDto);

        $namhoc = $this->handler->getNamhocList();
        $ds = $this->handler->getExamScheduleHome($currentTermDto);

        app('App\Controller\Admin\CacheController')->cacheDSThi($req);

        return view('khaothi.lichthi.viewall', compact('namhoc', 'ds') + ['nhHienhanh' => $nhHienhanh]);
    }

    public function getDSLai(Request $req)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $currentTermDto = AcademicContextDTO::fromRequest($req, (array)$this->handler->getNhHienHanh());
        $nhHienhanh = (object)$this->handler->applySessionOverrides($currentTermDto);

        $ds = $this->handler->getReExamSchedule($currentTermDto);
        $namhoc = $this->handler->getNamhocList();

        return view('khaothi.lichthi.viewall_thilai', compact('namhoc', 'ds') + ['nhHienhanh' => $nhHienhanh]);
    }

    public function getThemLichThi(Request $req)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $currentTermDto = AcademicContextDTO::fromRequest($req, (array)$this->handler->getNhHienHanh());
        $nhHienhanh = (object)$this->handler->applySessionOverrides($currentTermDto);

        $hocphans = $this->handler->getHocphanListForExam($currentTermDto);
        $hinhthucs = $this->handler->getExamHinhthucList();

        return view('khaothi.lichthi.add_lichthi', compact('hocphans', 'hinhthucs') + ['nhHienhanh' => $nhHienhanh]);
    }

    public function getSuaLichThi($id, Request $req)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $lichthi = $this->handler->getExamScheduleById($id);

        if (null == $lichthi) {
            exit();
        }

        $currentTermDto = AcademicContextDTO::fromRequest($req, (array)$this->handler->getNhHienHanh());
        $nhHienhanh = (object)$this->handler->applySessionOverrides($currentTermDto);

        $hocphans = $this->handler->getHocphanListForExam($currentTermDto);
        $hinhthucs = $this->handler->getExamHinhthucList();

        return view('khaothi.lichthi.edit_lichthi', compact('lichthi', 'hocphans', 'hinhthucs') + ['nhHienhanh' => $nhHienhanh]);
    }

    public function postThemLichThi(Request $req)
    {
        $email = session()->get('email');

        $emailkhaothi = session()->get('emailkhaothi');

        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $currentTermDto = AcademicContextDTO::fromRequest($req, (array)$this->handler->getNhHienHanh());
        $nhHienhanh = (object)$this->handler->applySessionOverrides($currentTermDto);

        $dto = ExamScheduleDTO::fromRequest($req, $nhHienhanh ? ($nhHienhanh instanceof \Illuminate\Database\Eloquent\Model ? $nhHienhanh->toArray() : (array)$nhHienhanh) : []);
        $id = $this->handler->createExamSchedule($dto);

        Session::flash('flash_message', 'Bạn đã thêm lịch thi của học phần mới!');

        return redirect()->to('/khaothi/lichthi/danh-sach-phong-thi/' . $id);
    }

    public function postSuaLichThi(Request $req)
    {
        $email = session()->get('email');

        $emailkhaothi = session()->get('emailkhaothi');

        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $id = $req->id;
        $currentTermDto = AcademicContextDTO::fromRequest($req, (array)$this->handler->getNhHienHanh());
        $nhHienhanh = (object)$this->handler->applySessionOverrides($currentTermDto);

        $dto = ExamScheduleDTO::fromRequest($req, $nhHienhanh ? ($nhHienhanh instanceof \Illuminate\Database\Eloquent\Model ? $nhHienhanh->toArray() : (array)$nhHienhanh) : []);
        $this->handler->updateExamSchedule($id, $dto);

        Session::flash('flash_message', 'Bạn đã cập nhật lịch thi của học phần này!');

        return redirect()->to('/khaothi/lichthi/danh-sach-phong-thi/' . $id);
    }

    public function getDSPhongThi($id)
    {
        $email = session()->get('email');
        $emailkhaothi = session()->get('emailkhaothi');

        $hocphan = $this->handler->getExamScheduleInfo($id);

        if (null == $hocphan) {
            exit();
        }
        $nhHienhanh_dto = new AcademicContextDTO($hocphan[0]->namhoc, $hocphan[0]->hocky);
        $nhHienhanh = (object)$nhHienhanh_dto->toArray();

        $gv = $this->handler->getInvigilators($id, $nhHienhanh_dto);
        $ds = $this->handler->getExamRooms($id);

        // Prefetch student counts for exam rooms
        $examRoomIds = array_column($ds, 'aid');
        $examRoomStudentCountMap = $this->handler->getExamRoomStudentCountMap($examRoomIds);

        // Fetch related classes for this hocphan
        $dsLophp = $this->handler->getLopHpByHocphan($hocphan[0]->id_hocphan, $nhHienhanh_dto);

        // Project info
        $doanHocphanIds = $this->handler->getProjectHocphanIds();

        // Class student info
        $classStudentCountMap = $this->handler->getClassStudentCountMap($dsLophp, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));
        $classStudentMasvMap = $this->handler->getClassStudentMasvMap($dsLophp, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        // Scheduled student counts
        $scheduledCountMap = $this->handler->getScheduledStudentCountMap($hocphan[0]->id_hocphan, $classStudentMasvMap);

        $studentsInExamRoom = $this->handler->getStudentsInExamRoom($hocphan[0]->aid, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        return view('khaothi.lichthi.viewdanhsachphong', compact(
            'ds',
            'hocphan',
            'gv',
            'id',
            'studentsInExamRoom',
            'examRoomStudentCountMap',
            'dsLophp',
            'doanHocphanIds',
            'classStudentCountMap',
            'scheduledCountMap'
        ) + ['nhHienhanh' => $nhHienhanh]);
    }

    public function getThemPhong($id)
    {
        $email = session()->get('email');

        $emailkhaothi = session()->get('emailkhaothi');

        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        //$dshp = Hocphan::select('id','tenhocphan','sotc')->get()->toArray();

        return view('khaothi.lichthi.add_phong', compact('id'));
    }

    public function getSuaPhong($id)
    {
        $email = session()->get('email');

        $emailkhaothi = session()->get('emailkhaothi');

        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $lichthi = $this->handler->getExamRoomDetail($id);

        if (null == $lichthi) {
            exit();
        }
        //$dshp = Hocphan::select('id','tenhocphan','sotc')->get()->toArray();

        return view('khaothi.lichthi.sua_phong', compact('id', 'lichthi'));
    }

    public function postSuaPhong(Request $req, $id)
    {
        $email = session()->get('email');

        $emailkhaothi = session()->get('emailkhaothi');

        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $phongId = $req->phong;

        $this->handler->updateExamRoom($id, $phongId);
        Session::flash('flash_message', 'Bạn đã cập nhật phòng  thi thành công!');

        return redirect()->to('/khaothi/lichthi/danh-sach-phong-thi/' . $id);
    }

    public function postThemPhong(Request $req, $id)
    {
        $email = session()->get('email');

        $emailkhaothi = session()->get('emailkhaothi');

        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $dto = ExamRoomDTO::fromRequest($req, (int) $req->lichthi_id);
        $this->handler->createExamRoom($dto);

        return redirect()->to('/khaothi/lichthi/danh-sach-phong-thi/' . $id);
    }

    //KHONG DUOC BAO VE
    public function getDAKhongBaoVe(Request $request, $id = null)
    {
        set_time_limit(0);
        $email = session()->get('email');

        $emailadmin = session()->get('emailkhaothi');

        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $namhoc = $this->handler->getNamhocList();
        $nhHienhanh_dto = AcademicContextDTO::fromRequest($request, (array)$this->handler->getNhHienHanh());
        $nhHienhanh = (object)$this->handler->applySessionOverrides($nhHienhanh_dto);

        $dssvlhp = $this->handler->getDoAnKhongBaoVe($id);

        $dsLophp = $this->handler->getLopHpDoAn($id, $nhHienhanh_dto);

        return view('admincp.doan.ad_dskhongbaove_doan', compact('dssvlhp', 'namhoc', 'id') + ['dsLophp' => $dsLophp, 'nhHienhanh' => $nhHienhanh]);
    }

    //KHONG DUOC BAO VE
    public function getDAKhongBaoVeHome(Request $request, $id = null)
    {
        set_time_limit(0);
        include resource_path('views/home/common/path_config.php.inc');
        include_once resource_path('views/home/common/function.php');

        $namhoc = $this->handler->getNamhocList();
        $nhHienhanh_dto = AcademicContextDTO::fromRequest($request, (array)$this->handler->getNhHienHanh());
        $nhHienhanh = (object)$this->handler->applySessionOverrides($nhHienhanh_dto);

        $dssvlhp = $this->handler->getDoAnKhongBaoVe($id);

        $dsLophp = $this->handler->getLopHpDoAn($id, $nhHienhanh_dto);

        return view('admincp.doan.ad_dskhongbaove_doan_home', compact('dssvlhp', 'namhoc', 'id') + ['dsLophp' => $dsLophp, 'nhHienhanh' => $nhHienhanh]);
    }

    public function getDSLichThi(Request $request)
    {
        $currentTermDto = AcademicContextDTO::fromRequest($request, (array)$this->handler->getNhHienHanh());
        $nhHienhanh = (object)$this->handler->applySessionOverrides($currentTermDto);
        $namhoc = $this->handler->getNamhocList();

        return view('admincp.doan.hoidong.ad_dsdotbaove', compact('namhoc') + ['nhHienhanh' => $nhHienhanh]);
    }

    public function getDSHoiDong(Request $request, $id = null)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $currentTermDto = AcademicContextDTO::fromRequest($request, (array)$this->handler->getNhHienHanh());
        $nhHienhanh = (object)$this->handler->applySessionOverrides($currentTermDto);

        $namhoc = $this->handler->getNamhocList();
        $danhsachchitiet = $this->handler->getCouncilList($id);

        return view('admincp.doan.hoidong.ad_dshoidong', compact('id', 'namhoc', 'danhsachchitiet') + ['nhHienhanh' => $nhHienhanh]);
    }

    public function getInDSHoiDong(Request $request, $id = null)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $danhsachchitiet = $this->handler->getCouncilDetail($id);

        $currentTermDto = AcademicContextDTO::fromRequest($request, (array)$this->handler->getNhHienHanh());
        $nhHienhanh = (object)$this->handler->applySessionOverrides($currentTermDto);

        $namhoc = $this->handler->getNamhocList();
        $dssinhvien = $this->handler->getCouncilStudents($id);

        return view('admincp.doan.hoidong.ad_indshoidong', compact('namhoc', 'danhsachchitiet', 'dssinhvien', 'id') + ['nhHienhanh' => $nhHienhanh]);
    }

    public function getInDSHoiDong2(Request $request, $id = null)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $currentTermDto = AcademicContextDTO::fromRequest($request, (array)$this->handler->getNhHienHanh());
        $nhHienhanh = (object)$this->handler->applySessionOverrides($currentTermDto);

        $namhoc = $this->handler->getNamhocList();
        $danhsachchitiet = $this->handler->getCouncilDetail($id);
        $dssinhvien = $this->handler->getCouncilStudents($id);

        if (0 == count($dssinhvien)) {
            exit('Chưa có sv trong hội đồng');
        }

        return view('admincp.doan.hoidong.ad_indshoidong2', compact('namhoc', 'danhsachchitiet', 'dssinhvien', 'id') + ['nhHienhanh' => $nhHienhanh]);
    }

    public function getInDSHoiDong3(Request $request, $id = null)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $currentTermDto = AcademicContextDTO::fromRequest($request, (array)$this->handler->getNhHienHanh());
        $nhHienhanh = (object)$this->handler->applySessionOverrides($currentTermDto);
        $namhoc = $this->handler->getNamhocList();

        $danhsachchitiet = $this->handler->getCouncilDetail($id);
        $dssinhvien = $this->handler->getCouncilStudents($id);

        if (0 == count($dssinhvien)) {
            exit('Chưa có sv trong hội đồng');
        }

        return view('admincp.doan.hoidong.ad_indshoidong3', compact('namhoc', 'danhsachchitiet', 'dssinhvien', 'id') + ['nhHienhanh' => $nhHienhanh, 'lophp' => null]);
    }

    public function getInDSHoiDong4(Request $request, $id = null)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $currentTermDto = AcademicContextDTO::fromRequest($request, (array)$this->handler->getNhHienHanh());
        $nhHienhanh = (object)$this->handler->applySessionOverrides($currentTermDto);
        $namhoc = $this->handler->getNamhocList();

        $danhsachchitiet = $this->handler->getCouncilDetail($id);
        $dssinhvien = $this->handler->getCouncilStudents($id);

        if (0 == count($dssinhvien)) {
            exit('Chưa có sv trong hội đồng');
        }

        return view('admincp.doan.hoidong.ad_indiemhoidong', compact('namhoc', 'danhsachchitiet', 'dssinhvien', 'id') + ['nhHienhanh' => $nhHienhanh, 'lophp' => null]);
    }

    public function nhapdiemhoidong(Request $request, $id = null)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $currentTermDto = AcademicContextDTO::fromRequest($request, (array)$this->handler->getNhHienHanh());
        $nhHienhanh = (object)$this->handler->applySessionOverrides($currentTermDto);
        $namhoc = $this->handler->getNamhocList();

        $danhsachchitiet = $this->handler->getCouncilDetail($id);
        $tenhoidong = $danhsachchitiet[0]->ten;
        $dotnhapdiem = $this->handler->getFirstDotnhapdiem();
        $dssvlhp = $this->handler->getCouncilStudents($id);

        $tsLhp = $this->handler->getTrongsoLHPArray(752);
        $trongso = $this->handler->getGradingWeightsForLHP(752);

        $ttGv = null;
        $currentDate = null;
        $maxVangnghi = null;
        $arrVangnghi = null;

        return view('admincp.doan.hoidong.sv_diem_hoidong', compact('id', 'tenhoidong', 'dssvlhp', 'trongso', 'dotnhapdiem', 'currentDate') + ['ttGv' => $ttGv, 'tsLhp' => $tsLhp, 'max_vangnghi' => $maxVangnghi, 'arr_vangnghi' => $arrVangnghi, 'nhHienhanh' => $nhHienhanh]);
    }

    public function getInDSHoiDongHome($id = null)
    {
        include resource_path('views/home/common/path_config.php.inc');
        include_once resource_path('views/home/common/function.php');

        $email = session()->get('email');

        $emailadmin = session()->get('emailkhaothi');
        $info = $this->handler->getCouncilInfo($id);

        $namhoc = $this->handler->getNamhocList();

        $danhsachchitiet = $this->handler->getCouncilDetail($id);

        $dssinhvien = $this->handler->getCouncilStudents($id);

        if (!$dssinhvien) {
            exit();
        }

        //if (isset($nhHienhanh)) { $nhHienhanh->hocky = 1; }

        return view('admincp.doan.hoidong.ad_indshoidong_home', compact('info', 'namhoc', 'danhsachchitiet', 'dssinhvien', 'id'));
    }

    public function postThemSVVaoHoiDong(Request $request, $id)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailkhaothi');

        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin')) {
            if (null != session()->get('emailkhaothi')) {
            } else {
                return redirect()->to('/admincp');
            }
        }

        if ('' != $emailadmin) {
            $nhHienhanh = $this->handler->getContextForAddStudent($id);

            $namhoc = trim($nhHienhanh[0]->namhoc);
            $hocky = trim($nhHienhanh[0]->hocky);

            $listsv = $request->listsv;
            $hoidongId = $request->hoidong_id;

            $masv = explode(PHP_EOL, $listsv);

            $error = '';

            foreach ($masv as $s) {
                if ('' == $s) {
                    continue;
                }

                $s = strtoupper($s);

                //KIEM TRA CO PHAI SV HOP LE HAY KHONG
                $dacosv = $this->handler->checkStudentExists($s);

                if (0 == count($dacosv)) {
                    $error .= "<span style='color: red'><b>Lỗi: </b>Mã SV " . $s . ' không có trên hệ thống</span><br/>';
                } else {
                    //SV DA NGHI HOC
                    $dacosv = $this->handler->checkStudentStatus($s);

                    if (count($dacosv) > 0) {
                        $error .= "<span style='color: red'><b>Lỗi: </b>Mã SV " . $s . ' đã bị xử lý học vụ, ' . $dacosv[0]->status . '</span><br/>';
                    } else {
                        //@NEU 1 HOC KY HOC NHIEU MON DO AN THI PHAI KIEM TRA XEM HOC PHAN DO AN LA LOAI Giangvien
                        $hocphanId = $this->handler->getHocPhanDoAnForCouncil($id);

                        if (count($hocphanId) > 0) {
                            $hocphanid = $hocphanId[0]->id_hocphan;

                            $daco = $this->handler->findStudentLHP($s, $namhoc, $hocky, $hocphanid);

                            if (count($daco) > 0) {
                                $svLophocphanId = $daco[0]->id;

                                $this->handler->updateStudentCouncil($svLophocphanId, $hoidongId);
                            }
                        } else {
                            $daco = $this->handler->findStudentLHP($s, $namhoc, $hocky);

                            if (count($daco) > 0) {
                                $svLophocphanId = $daco[0]->id;

                                $this->handler->updateStudentCouncil($svLophocphanId, $hoidongId);
                            }
                        }
                    }
                }
            }

            return redirect()->to('/admincp/hoi-dong/in-danh-sach-hoi-dong/' . $hoidongId);
        } else {
            return redirect()->to('/admincp/');
        }
    }

    public function getDSLopHPThucTap(Request $req)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $namhoc = $this->handler->getNamhocList();
        $currentTermDto = AcademicContextDTO::fromRequest($req, (array)$this->handler->getNhHienHanh());
        $nhHienhanh = (object)$this->handler->applySessionOverrides($currentTermDto);

        $dsLophp = $this->handler->getInternshipClasses($currentTermDto);

        return view('admincp.doan.ad_dslophocphan_thuctap', compact('namhoc') + ['dsLophp' => $dsLophp, 'nhHienhanh' => $nhHienhanh]);
    }

    public function getAddHoiDong()
    {
        $email = session()->get('email');

        $emailadmin = session()->get('emailkhaothi');

        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        // $dshp variable was unused, removed direct Hocphan::select call

        return view('admincp.doan.hoidong.ad_add_hoidong');
    }

    public function postAddHoiDong(Request $request)
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailkhaothi');

        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        if ('' != $emailadmin) {
            $dto = ExamCouncilDTO::fromRequest($request);
            $id = $this->handler->createCouncil($dto);

            //THEM TRONG SO
            //GET TRONG SO (Default la: 0.3 0.7 hoac 0.5 0.5
            // Defaulting to 0.5/0.5 as per original logic if $trongso undefined
            $this->handler->addGradingWeight($id, 1, 0.5);
            $this->handler->addGradingWeight($id, 4, 0.5);

            return redirect()->to('/admincp/them-sinh-vien-lhp-doan/' . $id);
        } else {
            return redirect()->to('/admincp/');
        }
    }
}
