<?php

namespace App\Controller\GVCN;

use App\Controller\Base\AbstractGVCNController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Handler\GVCN\GVCNHandler;
use App\DTO\GV\HomeroomFilterDTO;
use App\Entity\Namhoc;

class GVCNController extends AbstractGVCNController
{
    protected GVCNHandler $handler;

    public function __construct(GVCNHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getBanCanSu()
    {
        set_time_limit(0);

        if (null == session()->get('emailctsv')) {
            if (null == session()->get('emailadmin')) {
                $email = session()->get('email');
                $ttGv = $this->handler->getGvByEmail($email);

                if (null == $ttGv) {
                    return redirect()->to('/gv/');
                }
                $lopsh = $this->handler->getClassesByGvId($ttGv->id);

                return view('gvcn.chunhiem.viewbancansu', compact('lopsh', 'ttGv'));
            }
        } elseif (null == session()->get('emailctsv') && null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $email = session()->get('email');
        $ttGv = $this->handler->getGvByEmail($email);

        if (null != session()->get('emailctsv')) {
            $lopsh = $this->handler->getAllClasses();
        } else {
            $lopsh = $this->handler->getClassesByGvId($ttGv->id);
        }

        return view('gvcn.chunhiem.list_bancansu', compact('lopsh', 'ttGv'));
    }

    public function getChiTiet($id)
    {
        header('Location: //chunhiem/gvcn/54?masv=21IT001');
        exit($id);
    }

    public function getHopLop()
    {
        // AbstractGVCNController middleware already checks emailgv, emailctsv, emailadmin
        // Only redirect if truly unauthenticated (no session at all)
        if (!Auth::check() && null == session()->get('emailgv') && null == session()->get('emailadmin')) {
            return redirect()->to('/gv/');
        }
        $email = session()->get('email');
        $ttGv = $this->handler->getGvByEmail($email);

        // Admin users may not have a GV record — that's OK, they can view all data
        $isAdmin = ('' != session()->get('emailadmin'));

        if (null == $ttGv && !$isAdmin) {
            return redirect()->to('/gv/');
        }

        $namhh = $this->handler->getCurrentSemesterConfig();

        if (null == $namhh) {
            return redirect()->to('/gv/');
        }

        $select = $this->handler->getGvPreference($email);

        if (count($select) > 0) {
            $namhh->id = $select[0]->namhoc;
            $namhh->hocky = $select[0]->hocky;
        }

        $dto = HomeroomFilterDTO::fromRequest(request());
        $dto->namhoc = $namhh->id;
        $dto->hocky = $namhh->hocky;

        // Admin sees all data; GV sees only their own classes
        $gvId = $ttGv ? $ttGv->id : null;
        $dsLophp = $this->handler->getHopLopData($gvId, $dto, $isAdmin);

        $namhoc = $this->handler->getNamhocList();

        $tuanhientai = \App\Helpers\NamHocHelper::getCurrentWeek(
            isset($_GET['tuan']) ? (int)$_GET['tuan'] : null
        );

        return view('gvcn.chunhiem.hoplop', compact('dsLophp', 'ttGv', 'namhoc', 'tuanhientai', 'namhh'));
    }

    public function getGVCN()
    {
        set_time_limit(0);

        if (null == session()->get('emailctsv') && null == session()->get('emailgv')) {
            return redirect()->to('/admincp/');
        } elseif (null == session()->get('emailctsv') && null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $email = session()->get('email');

        if (null == $email) {
            return redirect()->to('/admincp/');
        }

        $ttGv = $this->handler->getGvByEmail($email);

        if (null != session()->get('emailctsv')) {
            $lopsh = $this->handler->getAllClassesSimple();
        } else {
            $lopsh = $this->handler->getClassesByGvIdSimple($ttGv->id);
        }

        return view('gvcn.chunhiem.lopchunhiem', compact('lopsh', 'ttGv'));
    }

    public function getDSSVLSH($id)
    {
        $email = session()->get('email');

        if (null == $email) {
            return redirect()->to('/gv/');
        }

        if (null == session()->get('emailctsv') && null == session()->get('emailgv')) {
            return redirect()->to('/admincp/');
        }

        $ttGv = $this->handler->getGvByEmail($email);
        $lopsh = $this->handler->getClassById($id);

        $namhh = $this->handler->getCurrentSemesterConfig();

        $ngaybatdau = 1 == $namhh->hocky ? $namhh->nambatdau . '-08-10' : ($namhh->nambatdau) . '-12-24';

        $dto = HomeroomFilterDTO::fromRequest(request(), $id);
        $dto->namhoc = $namhh->id;
        $dto->hocky = $namhh->hocky;

        $dssvlsh = $this->handler->getStudentsByClassNoHP($id);

        $dsdkkhoiluong = $this->handler->getKhoiluongByClass($dto);

        $dsdanophocphi = $this->handler->getHocphiByClass($dto);

        return view('gvcn.chunhiem.sv_lopsinhhoat', compact('lopsh', 'dssvlsh', 'ttGv', 'dsdkkhoiluong', 'dsdanophocphi', 'ngaybatdau', 'id'));
    }

    public function getDSSVLSHCovid($id)
    {
        return redirect()->back()->with('error', 'Chức năng này hiện không còn khả dụng.');
    }

    public function getDSSVLSHCovidExcel($id)
    {
        return redirect()->back()->with('error', 'Chức năng này hiện không còn khả dụng.');
    }

    public function nhiemcovid(Request $id, $masv)
    {
        return redirect()->back()->with('error', 'Chức năng này hiện không còn khả dụng.');
    }

    public function capnhattiem()
    {
        return redirect()->back()->with('error', 'Chức năng này hiện không còn khả dụng.');
    }

    public function huykhaibao(Request $req)
    {
        return redirect()->back()->with('error', 'Chức năng này hiện không còn khả dụng.');
    }

    public function gvhuykhaibao($id)
    {
        return redirect()->back()->with('error', 'Chức năng này hiện không còn khả dụng.');
    }

    public function postcapnhattiem(Request $req)
    {
        return redirect()->back()->with('error', 'Chức năng này hiện không còn khả dụng.');
    }

    public function svbao()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        //MASV
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            exit();
        }
        $masv = $ttSv->masv;

        $hour = date('H');

        //$min = date('i');
        if (($hour > 6 && $hour < 10) || ($hour > 12 && $hour < 16)) {
            $content = 'Để ổn định sỉ số lớp học phần trước khi lớp bắt đầu 02 giờ, Hệ thống sẽ không ghi nhận khai báo:<br/>- Từ 6h00 - 10h00 (để cố định không biến động cho buổi sáng).<br/>- Từ 12h00 - 16h00 (để cố định không biến động cho buổi chiều).<br/>Sinh viên vui lòng quay lại khai báo sau.';
            exit($content);
            session()->put('flash_message', $content);

            return redirect()->back();
            exit();
        }

        $content = 'Sinh viên chú ý sau 07 ngày phải cập nhật lại thông tin tình trạng F0, sau 05 ngày phải cập nhật lại tình trang F1. Sinh viên phải chịu hoàn toàn trách nhiệm với dữ liệu khai báo của mình khi Phòng Công tác sinh viên thực hiện thanh tra, kiểm tra minh chứng dưa trên thời gian khai báo đã lưu trữ.<hr/><br/><br/><b>Ca bệnh xác định (F0) là một trong số các trường hợp sau</b>: </br>- Là người có kết quả xét nghiệm dương tính với virus SARS-CoV-2 bằng phương pháp phát hiện vật liệu di truyền của virus (PCR).</br>- Là người tiếp xúc gần (F1) và có kết quả xét nghiệm nhanh kháng nguyên dương tính với virus SARS-CoV-2.</br>- Là người có biểu hiện lâm sàng nghĩ mắc COVID-19 (ca bệnh nghi ngờ và có kết quả xét nghiệm nhanh kháng nguyên dương tính với vi rút SARS-CoV-2 và có yếu tố dịch tễ (không bao gồm F1).</br>- Là người có kết quả xét nghiệm nhanh kháng nguyên dương tính 2 lần liên tiếp (xét nghiệm lần 2 trong vòng 8 giờ kể từ khi có kết quả xét nghiệm lần 1 với virus SARS-CoV-2 và có yếu tố dịch tễ (không bao gồm F1).</br></br></br><b>Người tiếp xúc gần (F1) là một trong số các trường hợp sau:</b></br>- Người có tiếp xúc cơ thể trực tiếp (bắt tay, ôm, hôn, tiếp xúc trực tiếp dưới da, cơ thể...) với F0 trong thời kỳ lây truyền của F0.</br>- Người đeo khẩu trang có tiếp xúc, giao tiếp trong vòng 2 mét hoặc trong cùng không gian hẹp, kín và tối thiểu trong thời gian 15 phút với ca bệnh xác định (F0) khi đang trong thời kỳ lây truyền của F0.</br>- Người không đeo khẩu trang có tiếp xúc, giao tiếp gần trong vòng 2 mét hoặc ở trong cùng không gian hẹp, kín với F0 trong thời kỳ lây truyền của F0.</br></br>- Người trực tiếp chăm sóc, khám và điều trị ca bệnh xác định (F0) khi đang trong thời kỳ lây truyền của F0 mà không sử dụng đầy đủ các phương tiện phòng hộ cá nhân (PPE).';
        session()->put('flash_message', $content);

        return view('sv.baocao.covid', compact('ttSv'));
    }

    public function svnhiemcovid(Request $id)
    {
        return redirect()->back()->with('error', 'Chức năng này hiện không còn khả dụng.');
    }

    public function gvbao($id)
    {
        return redirect()->back()->with('error', 'Chức năng này hiện không còn khả dụng.');
    }

    public function gvnhiemcovid($id)
    {
        return redirect()->back()->with('error', 'Chức năng này hiện không còn khả dụng.');
    }

    public function getAdDiem(Request $req, $id)
    {
        set_time_limit(0);

        if (null == session()->get('emailctsv') && null == session()->get('emailgv')) {
            return redirect()->to('/admincp/');
        } elseif (null == session()->get('emailctsv') && null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $email = session()->get('email');

        if (null == $email) {
            exit();
        }
        $level = 2;

        $ttSv = $this->handler->getStudentById($id);

        if ('' != $req->masv) {
            $ttSv = $this->handler->getStudentByMasv($req->masv);
        }

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/gv/');
        }
        $masv = $ttSv->masv;

        $diem2 = $this->handler->getStudentLhpGrades($masv);
        $namhh = $this->handler->getCurrentSemesterConfig();

        //LẤY ID THỂ DỤC
        $gradeData = $this->handler->getStudentGrades($masv);
        $diem = $gradeData['diem'];
        $diemkhac = $gradeData['diemkhac'];
        $hocvu = $gradeData['hocvu'];

        $n = [];

        foreach ($diem as $d) {
            if (0 == $d->namhoc && 1 == $d->hocky) {
                continue;
            }

            if (!in_array($d->namhoc . '_' . $d->hocky, $n)) {
                $n[] = $d->namhoc . '_' . $d->hocky;
            }
        }

        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky')
            ->where('trangthai', 0)
            ->orderBy('nambatdau', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view('sv.diem.sv_diem', compact('ttSv', 'diem', 'diemkhac', 'hocvu', 'namhh', 'namhoc', 'n'));
    }

    public function savenoicutru(Request $request)
    {
        $email = session()->get('email');

        if (null == session()->get('email')) {
            return redirect()->to('/sv');
        }

        $ttSv = $this->handler->getStudentByEmail($email);
        $diachi = $request->diachi;

        $this->handler->updateNoiCuTru($ttSv->masv, $diachi);
    }

    public function getGVCNNoHP()
    {
        set_time_limit(0);

        if (null == session()->get('emailctsv') && null == session()->get('emailgv')) {
            return redirect()->to('/admincp/');
        } elseif (null == session()->get('emailctsv') && null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }
        $email = session()->get('email');

        if (null == $email) {
            exit();
        }

        $ttGv = $this->handler->getGvByEmail($email);

        if (null == session()->get('emailctsv') && null == session()->get('emailphutrach')) {
            $lopsh = $this->handler->getClassesByGvIdSimple($ttGv->id);
        } else {
            $lopsh = $this->handler->getAllClassesSimple();
        }

        $dshocvu = $this->handler->getHocvuStudents();

        return view('gvcn.chunhiem.lopchunhiem_nohp', compact('lopsh', 'ttGv', 'dshocvu'));
    }

    public function getDSSVLSHNoHP($id)
    {
        set_time_limit(0);

        if (null == session()->get('emailctsv') && null == session()->get('emailgv')) {
            return redirect()->to('/admincp/');
        } elseif (null == session()->get('emailctsv') && null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }
        $email = session()->get('email');

        if (null == $email) {
            exit();
        }
        $ttGv = $this->handler->getGvByEmail($email);

        if (null == session()->get('emailctsv')) {
            $lopsh = $this->handler->getClassById($id);
        } else {
            $lopsh = $this->handler->getClassById($id);
        }

        $namhh = $this->handler->getCurrentSemesterConfig();

        if (null != $lopsh && null == session()->get('emailctsv') && null == session()->get('emailadmin')) {
            $classIds = $this->handler->getClassIdsForGv($ttGv->id);

            if (!in_array($lopsh->id, $classIds)) {
                return redirect()->to('/chunhiem/lopcn-nohp')->with('flash_message', 'Bạn không có quyền truy cập lớp này.');
            }
        }

        if ($lopsh->id != $id) {
            $lopsh = $this->handler->getClassById($id);
        }
        $ngaybatdau = 1 == $namhh->hocky ? $namhh->nambatdau . '-08-10' : ($namhh->nambatdau) . '-12-24';

        $dssvlsh = $this->handler->getStudentsByClassNoHP($id);

        $namhoc = $this->handler->getNamhocList();

        $dto = HomeroomFilterDTO::fromRequest(request(), $id);
        $dto->namhoc = $namhh->id;
        $dto->hocky = $namhh->hocky;

        $dsdkkhoiluong = $this->handler->getNoHPKhoiluong($dto);

        $dsdanophocphi = $this->handler->getNoHPHocphi($dto);

        $dsmiengiam = $this->handler->getNoHPMiengiam($dto);

        return view('gvcn.chunhiem.sv_lopsinhhoat_nohp', compact('lopsh', 'dssvlsh', 'ttGv', 'dsdkkhoiluong', 'dsdanophocphi', 'ngaybatdau', 'id', 'dsmiengiam'));
    }

    public function doigvcn($id)
    {
        set_time_limit(0);

        if (null == session()->get('emailctsv') && null == session()->get('emailgv')) {
            return redirect()->to('/admincp/');
        } elseif (null == session()->get('emailctsv') && null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }
        $email = session()->get('email');

        if (null == $email) {
            $user = Auth::user()->username;
            $level = $this->handler->getUserLevel($user);
            $ttGv = $this->handler->getGvByUsername($user);
            $email = $ttGv->email;
        }
        $ttGv = $this->handler->getGvByEmail($email);

        if (null == session()->get('emailctsv')) {
            $lopsh = $this->handler->getClassById($id);
        } else {
            $lopsh = $this->handler->getClassById($id);
        }

        $namhh = $this->handler->getCurrentSemesterConfig();

        if (null != $lopsh) {
            $classIds = $this->handler->getClassIdsForGv($ttGv->id);

            if (!in_array($lopsh->id, $classIds)) {
                if (null == session()->get('emailctsv')) {
                    exit('');
                }
            }
        }

        if ($lopsh->id != $id) {
            $lopsh = $this->handler->getClassById($id);
        }

        return view('gvcn.chunhiem.doigvcn', compact('lopsh', 'id'));
    }

    public function postdoigvcn($id, $idGv)
    {
        $this->handler->updateGvcn($id, $idGv);

        return redirect()->back();
    }

    public function getAllNoHP()
    {
        set_time_limit(0);

        if (null == session()->get('emailctsv') && null == session()->get('emailgv')) {
            return redirect()->to('/admincp/');
        } elseif (null == session()->get('emailctsv') && null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $namhh = $this->handler->getCurrentSemesterConfig();

        $namhoc = $this->handler->getNamhocList();

        $ngaybatdau = 1 == $namhh->hocky ? $namhh->nambatdau . '-08-10' : ($namhh->nambatdau) . '-12-24';

        $dto = HomeroomFilterDTO::fromRequest(request());
        $dto->namhoc = $namhh->id;
        $dto->hocky = $namhh->hocky;

        $dssvlsh = $this->handler->getAllStudents($dto);

        $dsmien = $this->handler->getExemptStudents($dto);
        $dsgiahan = $this->handler->getExtendedStudents($dto);

        $dshocvu = $this->handler->getHocvuStudents();

        $dsdanophocphi = $this->handler->getAllHocphi($dto);

        return view('gvcn.chunhiem.sv_all_nohp', compact('namhoc', 'namhh', 'dshocvu', 'dssvlsh', 'dsdanophocphi', 'ngaybatdau', 'dsmien', 'dsgiahan'));
    }

    public function getAllNoHPHome()
    {
        set_time_limit(0);

        include resource_path('views/home/common/path_config.php.inc');
        include_once resource_path('views/home/common/function.php');

        $namhh = $this->handler->getCurrentSemesterConfig();

        $ngaybatdau = 1 == $namhh->hocky ? $namhh->nambatdau . '-08-10' : ($namhh->nambatdau) . '-12-24';

        $namhoc = $this->handler->getCurrentSemesterConfig();

        $dto = HomeroomFilterDTO::fromRequest(request());
        $dto->namhoc = $namhoc->id;
        $dto->hocky = $namhoc->hocky;

        $dssvlsh = $this->handler->getAllStudents($dto);

        $dsmien = $this->handler->getExemptStudents($dto);
        $dsgiahan = $this->handler->getExtendedStudents($dto);

        $dshocvu = $this->handler->getHocvuStudents();

        $dsdanophocphi = $this->handler->getAllHocphi($dto);

        return view('gvcn.chunhiem.sv_all_nohp_home', compact('namhoc', 'dssvlsh', 'dsdanophocphi', 'ngaybatdau', 'dsmien', 'dsgiahan', 'dshocvu'));
    }

    public function save_note(Request $request)
    {
        $id = $request->id;
        $ghichu = strip_tags($request->note);

        $this->handler->saveNote($id, $ghichu);
    }

    public function save_khaothi(Request $request)
    {
        $id = $request->id;
        $ghichu = strip_tags($request->note);

        $this->handler->saveKhaothi($id, $ghichu);
    }

    public function getTimNhanh(Request $req)
    {
        // Search by masv
        if ($req->masv && '' != $req->masv) {
            $a = $this->handler->searchStudentByMasv($req->masv);

            if (null == $a || 0 == count($a)) {
                return redirect()->to('/chunhiem/gvcn')->with('flash_message', 'Không tìm thấy sinh viên với mã: ' . $req->masv);
            }

            return redirect()->to('/chunhiem/gvcn/' . $a[0]->lopsh_id . '/?masv=' . $req->masv);
        }

        // Search by hoten
        if ($req->hoten && '' != $req->hoten) {
            $results = $this->handler->searchStudentsByName((string)$req->hoten);

            if (null == $results || 0 == count($results)) {
                return redirect()->to('/chunhiem/gvcn')->with('flash_message', 'Không tìm thấy sinh viên với tên: ' . $req->hoten);
            }

            // If only 1 result, go directly
            if (1 == count($results)) {
                return redirect()->to('/chunhiem/gvcn/' . $results[0]->lopsh_id . '/?masv=' . $results[0]->masv);
            }

            // Multiple results — show selection
            return view('gvcn.chunhiem.lopchunhiem_search', ['results' => $results]);
        }

        return redirect()->to('/chunhiem/gvcn')->with('flash_message', 'Vui lòng nhập mã SV hoặc họ tên để tìm kiếm.');
    }

    public function duyetkhoiluonghoctap()
    {
        set_time_limit(0);

        if (null == session()->get('emailctsv') && null == session()->get('emailgv')) {
            return redirect()->to('/admincp/');
        } elseif (null == session()->get('emailctsv') && null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $email = session()->get('email');

        if (null == $email) {
            return redirect()->to('/admincp/');
        }

        $ttGv = $this->handler->getGvByEmail($email);

        if (null != session()->get('emailctsv')) {
            $lopsh = $this->handler->getAllClassesSimple();
        } else {
            $lopsh = $this->handler->getClassesByGvIdSimple($ttGv->id);
        }

        return view('gvcn.chunhiem.duyetkhoiluonghoctap', compact('lopsh', 'ttGv'));
    }

    public function tonghoptiem()
    {
        return redirect()->back()->with('error', 'Chức năng này hiện không còn khả dụng.');
    }
}
