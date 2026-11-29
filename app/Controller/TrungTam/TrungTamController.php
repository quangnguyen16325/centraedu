<?php

namespace App\Controller\TrungTam;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Controller\Base\AbstractTrungTamController;
use Illuminate\Support\Facades\Auth;
use App\Handler\TrungTam\TrungTamHandler;
use App\DTO\TrungTam\ScheduleQueryDTO;

use App\Helpers\CacheHelper;
class TrungTamController extends AbstractTrungTamController
{
    protected $handler;

    /*
     |--------------------------------------------------------------------------
     | Login Controller
     |--------------------------------------------------------------------------
     |
     | This controller handles authenticating users for the application and
     | redirecting them to your home screen. The controller uses a trait
     | to conveniently provide its functionality to your applications.
     |
     */
    public function __construct(TrungTamHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
        /*
         echo<<<EOF
         <!-- Latest compiled and minified CSS -->
         <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
         <!-- jQuery library -->
         <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
         <!-- Latest compiled JavaScript -->
         <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
         <div class="container">
         <img src="https://cdn.vku-udn.edu.vn/dktc/dktc.png" width="60%" /><br/>
         Lịch đăng ký học lại, học cải thiện: Từ 19h00 ngày 16/12/21 đến 15h00 ngày 17/12/21.<br/>
         Lịch đăng ký nhu cầu mở lớp, đăng ký lớp mở bổ sung: Từ 19h00 ngày 17/12/21 đến 15h00 ngày 18/12/21.<br/>         EOF;
         echo $content;
         die();         */

        include resource_path('views/home/common/path_config.php.inc');
        include_once resource_path('views/home/common/function.php');

        //  $this->middleware('auth');
    }

    public function dashboard()
    {
        $email = session()->get('email');
        $emailgv = session()->get('emailgv');

        $nhHienhanh = \App\Helpers\NamHocHelper::getPreferredNamHoc();

        $now = getdate();
        $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];
        $today = date('D');

        if (isset($_GET['today'])) {
            $current = $_GET['today'];
            $currents = explode('-', $current);

            if (count($currents) > 2) {
                $today = date('D', strtotime($current));
                $currentDate = $currents[2] . '/' . $currents[1] . '/' . $currents[0];
            }
        }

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

        $tuanhientai = \App\Helpers\NamHocHelper::getCurrentWeek(
            isset($_GET['tuan']) ? (int)$_GET['tuan'] : null
        );
        $tuanhientai2 = $tuanhientai;
        $gdtc = $this->handler->getGdtcCourseIds();

        $scheduleDto = new ScheduleQueryDTO(
            namhocId: (int)($nhHienhanh->id ?? null),
            hocky: (int)($nhHienhanh->hocky ?? null),
            date: $currentDate,
            day: $today,
            excludeCourseIds: $gdtc
        );

        $dsLophp = $this->handler->getClassesByDay($scheduleDto);
        $baobu2 = $this->handler->getMakeupClasses($scheduleDto);

        if (2 == ($nhHienhanh->hocky ?? null) && $tuanhientai < 25) {
            $scheduleDtoHk1 = new ScheduleQueryDTO(
                namhocId: (int)($nhHienhanh->id ?? null),
                hocky: 1,
                date: $currentDate,
                day: $today,
                excludeCourseIds: $gdtc
            );

            $dsLophp2 = $this->handler->getClassesByDay($scheduleDtoHk1);

            $dsLophp = $dsLophp->merge($dsLophp2);
            $baobu3 = $this->handler->getMakeupClasses($scheduleDtoHk1);

            $baobu2 = array_merge($baobu2, $baobu3);
        }

        if (2 == ($nhHienhanh->hocky ?? null)) {
            $scheduleDtoHk3 = new ScheduleQueryDTO(
                namhocId: (int)($nhHienhanh->id ?? null),
                hocky: 3,
                date: $currentDate,
                day: $today,
                excludeCourseIds: $gdtc
            );

            $dsLophp2 = $this->handler->getClassesByDay($scheduleDtoHk3);

            $dsLophp = $dsLophp->merge($dsLophp2);
        }

        $arrayId = [];

        foreach ($baobu2 as $b) {
            $b->thu = $today;
            $b->tuan = $tuanhientai2;
            $b->phong = $b->tenphong;
            $b->tiet = str_replace('-', '->', $b->tiet);

            if (!in_array($b->bid, $arrayId)) {
                $b->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> HỌC BÙ " . $b->tenlop;

                $arrayId[] = $b->bid;

                $dsLophp[] = $b;
            }
        }

        //HOI DONG
        $doan = $this->handler->getCommitteeSchedules($scheduleDto);

        foreach ($doan as $d) {
            $d->tuan = $tuanhientai;
        }
        /*
         foreach ($doan as $b){
         $b->id_gv = 0;
         $b->chucdanh = "";
         $b->hodem = "";
         $b->tenlop = "<img src='".env('CDN_URL')."/images/new.gif' /> <b>BẢO VỆ</b> ".$b->bten;
         $b->thu = $today;
         $b->tuan = $tuanhientai2;
         $b->phong = $b->phong;
         $dsLophp[] = $b;
         }*/

        $isdiemdanh = $this->handler->getAttendanceByDate($currentDate);
        $isdaydu = $this->handler->getCompleteAttendanceByDate($currentDate);

        $datenow = date('Y-m-d');

        if (isset($_GET['today'])) {
            $temp = explode('-', htmlspecialchars($_GET['today']));

            if (count($temp) > 2) {
                $datenow = (int)$temp[2] . '-' . (int)$temp[1] . '-' . (int)$temp[0];
            }
        }
        $preloadedData = $this->handler->getDashboardPreloadedData(($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), $tuanhientai, $datenow, $dsLophp);

        $viewData = array_merge(compact('dsLophp', 'nhHienhanh', 'isdiemdanh', 'isdaydu', 'today', 'doan'), $preloadedData);

        return view('trungtam.tkb', $viewData);
    }

    /* use AuthenticatesUsers;
     protected $redirectTo = '/home';
     public function username()
     {
     return 'username';
     }
     public function __construct()
     {
        parent::__construct();
     $this->middleware('guest')->except('logout');
     }*/

    /**
     * @param Request $req
     */
    public function getTKBPhongThucHanh(Request $req)
    {
        $namhoc = $this->handler->getNamhocInactive()->toArray();
        $nhHienhanh = $this->handler->getNamhocHienhanh();

        /** @var string|null $namhocInput */
        $namhocInput = $req->input('namhoc', '');

        if ('' != $namhocInput && $nhHienhanh) {
            if (isset($nhHienhanh)) { $nhHienhanh->id = $namhocInput; }
        }

        /** @var string|null $hockyInput */
        $hockyInput = $req->input('hocky', '');

        if ('' != $hockyInput && $nhHienhanh) {
            if (isset($nhHienhanh)) { $nhHienhanh->hocky = $hockyInput; }
        }

        //THU
        /** @var string|null $thu */
        $thu = $req->input('thu', '');

        $dto = ScheduleQueryDTO::fromRequest($req, (int)($nhHienhanh->id ?? 0), (int)($nhHienhanh->hocky ?? 0));
        $dsLophp = $this->handler->getScheduleForRoomView($dto);
        //a.*, b.soTC, b.tenhocphan, c.tenhinhthuc

        $phong = CacheHelper::get('config/table_phong.json');
        $nhHienhanh2 = CacheHelper::get('config/namhh2.json');

        $dsthi = json_decode(CacheHelper::getRaw('config/dsthi_' . ($nhHienhanh2->id ?? 0) . '_' . ($nhHienhanh2->hocky ?? 0) . '.json'));

        foreach ($dsthi as $thi) {
            $weekday = date('l', strtotime($thi->ngaythi));
            $weekday = strtolower($weekday);

            switch ($weekday) {
                case 'monday':
                    $weekday = 'Hai';
                    break;
                case 'tuesday':
                    $weekday = 'Ba';
                    break;
                case 'wednesday':
                    $weekday = 'Tư';
                    break;
                case 'thursday':
                    $weekday = 'Năm';
                    break;
                case 'friday':
                    $weekday = 'Sáu';
                    break;
                case 'saturday':
                    $weekday = 'Bảy';
                    break;
                default:
                    $weekday = 'CN';
                    break;
            }

            $tuanbatdau2 = $nhHienhanh2->batdaunamhoc;
            $ngaybatdau2 = strtotime($tuanbatdau2);
            $khoangcach2 = strtotime($thi->ngaythi) - $ngaybatdau2;
            $tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);

            foreach ($phong as $p) {
                if ($p->id == $thi->phong) {
                    $thi->phong = $p->tenphong;
                }
            }
            $thi->thu = $weekday;
            $thi->tuan = $tuanhientai;
            $thi->tenlop = 'Lịch thi ' . $thi->tenhocphan;
        }

        $doan = CacheHelper::get('config/doan_' . $nhHienhanh2->id . '_' . $nhHienhanh2->hocky . '.json');

        foreach ($doan as $da) {
            $weekday = date('l', strtotime($da->tuan));
            $weekday = strtolower($weekday);

            switch ($weekday) {
                case 'monday':
                    $weekday = 'Hai';
                    break;
                case 'tuesday':
                    $weekday = 'Ba';
                    break;
                case 'wednesday':
                    $weekday = 'Tư';
                    break;
                case 'thursday':
                    $weekday = 'Năm';
                    break;
                case 'friday':
                    $weekday = 'Sáu';
                    break;
                case 'saturday':
                    $weekday = 'Bảy';
                    break;
                default:
                    $weekday = 'CN';
                    break;
            }

            $tuanbatdau2 = $nhHienhanh2->batdaunamhoc;
            $ngaybatdau2 = strtotime($tuanbatdau2);
            $khoangcach2 = strtotime($da->tuan) - $ngaybatdau2;
            $tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);

            $da->tiet = str_replace('-', '->', $da->tiet);
            $da->tuan = $tuanhientai;
            $da->thu = $weekday;
            $da->tenlop = 'Bảo vệ hội đồng ' . $da->tenlop;
        }

        $dsLophp = $dsLophp->merge($dsthi);
        $dsLophp = $dsLophp->merge($doan);

        $phongs = [];

        foreach ($dsLophp as $d) {
            if (!in_array($d->phong, $phongs)) {
                $phongs[] = $d->phong;
            }
        }

        return view('home.thoikhoabieu.tkb_phong', compact('phongs', 'dsLophp', 'nhHienhanh', 'namhoc'));
    }
}
