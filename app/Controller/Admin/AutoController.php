<?php

namespace App\Controller\Admin;

use Illuminate\Support\Facades\Storage;
use App\Controller\Base\AbstractAdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Handler\Admin\AutoHandler;

use App\Helpers\CacheHelper;
class AutoController extends AbstractAdminController
{
    private AutoHandler $handler;

    public function __construct(AutoHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    // ──────────────── Điểm danh auto ────────────────

    public function getDSLopHPDiemdanhAuto()
    {
        $academicYears = $this->handler->getNamhocList();
        $currentTerm = $this->handler->getNhHienHanh();
        $today = AutoHandler::convertDayToVietnamese();

        $now = getdate();
        $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];

        $classList = $this->handler->buildAttendanceLhpQuery($currentTerm['id'], $currentTerm['hocky'], $today)->get();
        $isAttendanceTaken = $this->handler->getDiemdanhStatus($currentDate);
        $isFullAttendance = $this->handler->getDiemdanhDayDu($currentDate);

        return view('admincp.diemdanh.ad_dslopdiemdanh_auto', [
            'dsLophp' => $classList,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $academicYears,
            'isdiemdanh' => $isAttendanceTaken,
            'isdaydu' => $isFullAttendance,
            'today' => $today,
        ]);
    }

    public function getDSLopHPDiemdanhTheoNgay()
    {
        $academicYears = $this->handler->getNamhocList();
        $currentTerm = $this->handler->getNhHienHanh();
        $today = AutoHandler::convertDayToVietnamese();

        $classList = $this->handler->buildAttendanceLhpQuery($currentTerm['id'], $currentTerm['hocky'], $today)->get();

        return view('admincp.diemdanhtudong.ad_dslopdiemdanh_lophocphan', [
            'dsLophp' => $classList,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $academicYears,
            'today' => $today,
        ]);
    }

    public function getDSLopHPDiemdanhTheoNgayPhong($phong)
    {
        $academicYears = $this->handler->getNamhocList();
        $currentTerm = $this->handler->getNhHienHanh();
        $today = AutoHandler::convertDayToVietnamese();

        $classList = $this->handler->buildAttendanceLhpQuery(
            $currentTerm['id'],
            $currentTerm['hocky'],
            $today,
            $phong
        )->get();

        return view('admincp.diemdanhtudong.ad_dslopdiemdanh_lophocphan', [
            'dsLophp' => $classList,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $academicYears,
            'today' => $today,
        ]);
    }

    public function getDSLopHPDiemdanhTheoNgayPhongRealTime($phong)
    {
        $tiets = AutoHandler::getCurrentTietValues();
        $academicYears = $this->handler->getNamhocList();
        $currentTerm = $this->handler->getNhHienHanh();
        $today = AutoHandler::convertDayToVietnamese();

        $classList = $this->handler->getRealtimeLhpQuery(
            $currentTerm['id'],
            $currentTerm['hocky'],
            $today,
            $phong,
            $tiets
        );

        return view('admincp.diemdanhtudong.ad_dslopdiemdanh_lophocphan', [
            'dsLophp' => $classList,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $academicYears,
            'today' => $today,
        ]);
    }

    public function getDSLopHPDiemdanhTheoNgayPhongRealTimeFull($phong)
    {
        $tiets = AutoHandler::getCurrentTietValues();
        $academicYears = $this->handler->getNamhocList();
        $currentTerm = $this->handler->getNhHienHanh();
        $today = AutoHandler::convertDayToVietnamese();

        $classList = $this->handler->getRealtimeLhpQuery(
            $currentTerm['id'],
            $currentTerm['hocky'],
            $today,
            $phong,
            $tiets
        );

        $studentList = null;

        if (null != $classList && count($classList) > 0 && null != $classList[0]->id) {
            $studentList = $this->handler->getDsSvByLhp($classList[0]->id);
        }

        return view('admincp.diemdanhtudong.ad_dslopdiemdanh_lophocphan_full', [
            'dsLophp' => $classList,
            'dsSv' => $studentList,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $academicYears,
            'today' => $today,
        ]);
    }

    public function getDSLopHPDiemdanhTheoNgayID($id)
    {
        $studentList = $this->handler->getDsSvByLhp($id);

        return view('admincp.diemdanhtudong.ad_diemdanh', ['dsSv' => $studentList]);
    }

    // ──────────────── Phòng rảnh (consolidated) ────────────────

    public function getPhongRanh($ngay, $tiet)
    {
        return response()->json($this->handler->findAvailableRooms($ngay, $tiet, 'all'), 200, [], JSON_UNESCAPED_UNICODE);
    }

    public function getPhongRanhDoAn($ngay, $tiet)
    {
        return response()->json($this->handler->findAvailableRooms($ngay, $tiet, 'doan'), 200, [], JSON_UNESCAPED_UNICODE);
    }

    public function getPhongRanhID($ngay, $tiet, $id)
    {
        return response()->json($this->handler->findAvailableRooms($ngay, $tiet, (string)$id), 200, [], JSON_UNESCAPED_UNICODE);
    }

    public function getPhongRanhTheoThu(Request $req, $tuan, $thu, $tiet)
    {
        $phong = $this->handler->findAvailableRoomsByDay($tuan, $thu, $tiet);

        return response()->json($phong, 200, [], JSON_UNESCAPED_UNICODE);
    }

    // ──────────────── Utility methods ────────────────

    public function sendmail(Request $request)
    {
        $emailContent = $request->input('content') .
            '<br><br>Đây là thư tự động từ hệ thống SICT System, vui lòng không phản hồi email này.';
        $adminEmail = 'natuan@cit.udn.vn';
        $teacherEmail = $request->email_gv;
        $lophp = $request->lophp;

        return view('gv.doan.sendmail', [
            'content_email' => $emailContent,
            'email_tv' => $adminEmail,
            'email_gv' => $teacherEmail,
            'lophp' => $lophp,
        ]);
    }

    public function getgv(Request $request)
    {
        return view('admincp.lophocphan.getgv');
    }

    public function getlistemail(Request $request)
    {
        $skuList = explode(PHP_EOL, $request->listemail);

        foreach ($skuList as $masv) {
            $select = $this->handler->getEmailByMasv(trim($masv));

            if ($select) {
                echo '<br/>' . $select->email;
            }
        }
    }

    public function postgv(Request $request)
    {
        $listgv = $request->tengv;
        $skuList = explode(PHP_EOL, $listgv);
        $output = $this->handler->getTeacherIdsByName($skuList);

        return view('admincp.lophocphan.getgv', compact('listgv', 'output'));
    }

    public function getlhp(Request $request)
    {
        return view('admincp.lophocphan.getlhp');
    }

    public function getlhpbymasv(Request $request)
    {
        return view('admincp.lophocphan.getlhpbymasv');
    }

    public function getsv(Request $request)
    {
        echo 'username,firstname,lastname,email<br/>';
        $output = $this->handler->getStudentTeacherList();

        foreach ($output as $line) {
            echo $line . '<br/>';
        }
    }

    public function gethocvu(Request $request)
    {
        $masvHc = CacheHelper::get('config/xulyhocvu.json');

        foreach ($masvHc as $m) {
            if ($request->masv == $m[1] && 7 != $m[2]) {
                $error = "<span style='color: red'><b>Lỗi: </b>Mã SV " . $m[1] . ' đã bị xử lý học vụ.</span><br/>';

                return response($error);
            }
        }
    }

    public function code(Request $request)
    {
        session_start();
        $randomNum = md5(random_bytes(64));
        $captchaCode = substr($randomNum, 0, 6);
        session()->put('code', $captchaCode);
        $layer = imagecreatetruecolor(168, 37);
        $captchaBg = imagecolorallocate($layer, 247, 174, 71);
        imagefill($layer, 0, 0, $captchaBg);
        $captchaTextColor = imagecolorallocate($layer, 0, 0, 0);
        imagestring($layer, 5, 55, 10, $captchaCode, $captchaTextColor);
        header('Content-type: image/jpeg');
        imagejpeg($layer);
    }

    public function postlhpmymasv(Request $request)
    {
        $listsv = $request->listsv;
        $skuList = explode(PHP_EOL, $listsv);
        $output = $this->handler->getStudentNamesByMasv($skuList);

        return view('admincp.lophocphan.getlhpbymasv', compact('listsv', 'output'));
    }

    public function postlhp(Request $request)
    {
        $listgv = $request->tenlop;
        $skuList = explode(PHP_EOL, $listgv);
        $output = $this->handler->getHocphanIdsByName($skuList);

        return view('admincp.lophocphan.getlhp', compact('listgv', 'output'));
    }

    public function posthp(Request $request)
    {
        $listgv = $request->tenlop;
        $skuList = explode(PHP_EOL, $listgv);
        $output = $this->handler->getUniqueHocphanNames($skuList);

        return view('admincp.lophocphan.getlhp', compact('listgv', 'output'));
    }

    public function getPhongTheoNgay()
    {
        $academicYears = $this->handler->getNamhocList();
        $currentTerm = $this->handler->getNhHienHanh();
        $today = AutoHandler::convertDayToVietnamese();

        $classList = $this->handler->getPhongTheoNgayClasses($currentTerm['id'], $currentTerm['hocky']);

        return view('admincp.thoikhoabieu.ad_lophocphan', [
            'dsLophp' => $classList,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $academicYears,
            'today' => $today,
        ]);
    }

    // ──────────────── Cảnh báo điểm ────────────────

    public static function canhbaodiem(Request $req = null)
    {
        if (null == session()->get('emailgv')) {
            return '';
        }

        $handler = app(AutoHandler::class);
        $data = $handler->getGradeWarnings(session()->get('emailgv'));

        if (!$data) {
            return '';
        }

        $organizedClasses = $data['organizedClasses'];
        $classList = $data['classList'];
        $academicYears = $data['academicYears'];
        $teacherInfo = $data['teacherInfo'];
        $currentTerm = $data['currentTerm'];
        $warningArray = $data['warningArray'];
        $lockedArray = $data['lockedArray'];

        if (null != $lockedArray[0] || null != $lockedArray[1] || null != $lockedArray[2]) {
            return view('gv.lophocphan.canhbaokhoahethong', [
                'ds_lophp_da_tochuc' => $organizedClasses,
                'dsLophp' => $classList,
                'namhoc' => $academicYears,
                'ttGv' => $teacherInfo,
                'nhHienhanh' => $currentTerm,
                'array_canhbao' => $warningArray,
                'array_khoa' => $lockedArray,
            ]);
        } elseif (null != $warningArray[0] || null != $warningArray[1] || null != $warningArray[2]) {
            return view('gv.lophocphan.canhbaonhapdiem', [
                'ds_lophp_da_tochuc' => $organizedClasses,
                'dsLophp' => $classList,
                'namhoc' => $academicYears,
                'ttGv' => $teacherInfo,
                'nhHienhanh' => $currentTerm,
                'array_canhbao' => $warningArray,
                'array_khoa' => $lockedArray,
            ]);
        }

        return '';
    }

    public static function svCanhbao(Request $req = null)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $handler = app(\App\Handler\Admin\AutoHandler::class);
        $projectArray = $handler->getStudentThesisWarnings(session()->get('email'));

        if (null != $projectArray) {
            return view('sv.canhbao.canhbaokhoahethong', ['array_doan' => $projectArray]);
        }
    }

    public function cacheversion(Request $req = null)
    {
        if ('mobile' == $req->type) {
            $option = CacheHelper::get('config/option.json');
            echo $option[3]->mota;
        }
    }

    public function dktc(Request $req = null)
    {
        echo <<<EOF
		<a href="/get-lhp">Lớp học phần</a><br/>
		<a href="/get-hp">Học phần</a><br/>
		<a href="/get-gv">Giảng viên</a><br/>

EOF;
    }
}
