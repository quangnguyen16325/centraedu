<?php

namespace App\Controller;

use App\Handler\Center\CenterFrontendHandler;
use App\Handler\Home\HomeHandler;
use App\Handler\SharedHandler;
use App\Helpers\CacheHelper;
use App\Helpers\NamHocHelper;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    protected $homeHandler;

    private CenterFrontendHandler $centerFrontendHandler;

    private SharedHandler $sharedHandler;

    /**
     * Create a new controller instance.
     *
     * @param HomeHandler $homeHandler
     * @param CenterFrontendHandler $centerFrontendHandler
     * @param SharedHandler $sharedHandler
     *
     * @return void
     */
    public function __construct(
        HomeHandler $homeHandler,
        CenterFrontendHandler $centerFrontendHandler,
        SharedHandler $sharedHandler
    ) {
        $this->homeHandler = $homeHandler;
        $this->centerFrontendHandler = $centerFrontendHandler;
        $this->sharedHandler = $sharedHandler;
        $content = CacheHelper::get('home/dangkytinchi.json');

        include resource_path('views/home/common/path_config.php.inc');
        include_once resource_path('views/home/common/function.php');
    }

    /**
     * Show the application dashboard.
     *
     * @return mixed
     */
    public function index()
    {
        if (config('app.is_center')) {
            $request = request();

            if ($this->centerFrontendHandler->isExamDomain($request)) {
                return view('center.test_online', $this->centerFrontendHandler->getOnlineTestData($request));
            }

            return view('center.home', $this->centerFrontendHandler->getHomeData());
        }

        //THONG BAO CHUNG
        $limit = 0;
        $offset = 8;

        try {
            // Đọc noibat từ JSON cache, nếu không có thì query DB trực tiếp
            $noibatJson = CacheHelper::exists('home/noibat.json')
                ? CacheHelper::get('home/noibat.json')
                : null;
            $resultsNoibat = (!empty($noibatJson))
                ? $noibatJson
                : $this->homeHandler->getCompactCmsNoiBat(0, 8);

            $resultsTintucchung = $resultsNoibat;
            $resultsTintucctsv = CacheHelper::exists('home/tintucctsv.json')
                ? CacheHelper::get('home/tintucctsv.json')
                : [];
            $resultsTintuckhaothi = CacheHelper::exists('home/tintuckhaothi.json')
                ? CacheHelper::get('home/tintuckhaothi.json')
                : [];
            $resultsTintuckhtc = CacheHelper::exists('home/tintuckhtc.json')
                ? CacheHelper::get('home/tintuckhtc.json')
                : [];
            $namhoc = \App\Helpers\NamHocHelper::getPreferredNamHoc();

            $GLOBALS['head']['HEADER_TITLE'] = 'Trang chủ';

            $baonghi = $this->homeHandler->getBaoNghi($namhoc->id, $namhoc->hocky);
            $baobu = $this->homeHandler->getBaoBu($namhoc->id, $namhoc->hocky);

            return view('home.index')->with([
                'results_noibat' => $resultsNoibat,
                'namhoc' => $namhoc,
                'results_tintucchung' => $resultsTintucchung,
                'results_tintucctsv' => $resultsTintucctsv,
                'results_tintuckhtc' => $resultsTintuckhtc,
                'baonghi' => $baonghi,
                'baobu' => $baobu,
                'results_tintuckhaothi' => $resultsTintuckhaothi,
            ]);
        } catch (Exception $e) {
            Log::error('Home index error: ' . $e->getMessage() . ' on line ' . $e->getLine(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString(),
            ]);

            return abort(500, 'Đã xảy ra lỗi. Vui lòng thử lại sau.');
        }

    }

    public function category($cSlug)
    {
        $resultsNoibat = CacheHelper::get('home/noibat.json');

        $limit = 0;
        $offset2 = 100;
        $offset1 = 8;

        $category = \App\Entity\CmsCategories::where('slug', $cSlug)->first();

        if (!$category) {
            return abort(404, 'Category not found');
        }

        $cSlug = $category->CategoryID;

        $results = $this->homeHandler->getCategoryCms($cSlug, $limit, $offset2);

        if (null != $results) {
            return view('home.category')->with([
                'results_noibat' => $resultsNoibat,
                'results' => $results,
            ]);
        }
    }

    public function detail($cSlug, $Slug, $id)
    {
        $dt = Carbon::now('Asia/Ho_Chi_Minh');

        $resultsNoibat = CacheHelper::get('home/noibat.json') ?? [];

        $cms = $this->homeHandler->getCmsDetail($id);

        if (null === $cms) {
            abort(404);
        }

        $this->homeHandler->incrementCmsViewCount($id, $cms->Count);

        return view('home.detail')->with([
            'results_noibat' => $resultsNoibat,
            'cms' => $cms,
            'dt' => $dt,
        ]);
    }

    public function compactDetail($cSlug, $Slug, $id)
    {
        $dt = Carbon::now('Asia/Ho_Chi_Minh');

        //header("Location: sv");
        //die();
        $limit = 0;
        $offset = 8;
        $resultsNoibat = $this->homeHandler->getCompactCmsNoiBat($limit, $offset);
        $cms = $this->homeHandler->getCmsById($id);

        if (null != $cms) {
            return view('home.compactdetail')->with([
                'results_noibat' => $resultsNoibat,
                'cms' => $cms,
                'dt' => $dt,
            ]);
        }
    }

    public function kehoachnam()
    {
        return view('home.kehoachnam');
    }

    public function policy()
    {
        return view('home.policy');
    }

    public function chuongtrinh()
    {
        $limit = 0;
        $offset = 8;
        $resultsNoibat = $this->homeHandler->getCompactCmsNoiBat($limit, $offset);

        return view('home.chuongtrinh')->with(['results_noibat' => $resultsNoibat]);
    }

    public function danhmucmonhoc()
    {
        $limit = 0;
        $offset = 8;
        $resultsNoibat = $this->homeHandler->getCompactCmsNoiBat($limit, $offset);

        return view('home.chuongtrinh')->with(['results_noibat' => $resultsNoibat]);
    }

    public function quytrinh_sinhvien()
    {
        $limit = 0;
        $offset = 800;
        $resultsNoibat = $this->homeHandler->getCompactCmsNoiBat($limit, $offset);
        $results = $this->homeHandler->getCmsQuyTrinh($limit, $offset);

        return view('home.quytrinh_sinhvien')->with(['results_noibat' => $resultsNoibat, 'results' => $results]);
    }

    public function TKBTheoNgay(Request $req)
    {
        $namhoc = CacheHelper::getList('config/namhoc.json');

        if (empty($namhoc)) {
            $namhoc = $this->homeHandler->getNamHocListForDropdown();
        }

        $nhHienhanh = CacheHelper::get('config/namhh.json') ?: $this->homeHandler->getNamHocHienHanhShort();

        if ('' != $req->namhoc) {
            if (isset($nhHienhanh)) { $nhHienhanh->id = $req->namhoc; }
        }

        if ('' != $req->hocky) {
            if (isset($nhHienhanh)) { $nhHienhanh->hocky = $req->hocky; }
        }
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

        //THU
        $thu = htmlspecialchars($req->thu);
        //THU
        $chianhom = $this->homeHandler->getChiaNhomLophocphan(($nhHienhanh->hocky ?? null), ($nhHienhanh->id ?? null));

        $nhom = htmlspecialchars($req->chianhom);
        $sapxep = htmlspecialchars($req->sapxep);
        $giangvien = htmlspecialchars($req->giangvien);
        $hocphan = htmlspecialchars($req->hocphan);

        $dsLophp = $this->homeHandler->getLophocphanTKBQuery(($nhHienhanh->hocky ?? null), ($nhHienhanh->id ?? null))
            ->where('table_lophocphan.id_hocphan', '<>', 166);

        if ('' != $thu) {
            $dsLophp = $dsLophp->where('table_lophocphan.thu', $thu);
        }

        if ('' != $giangvien) {
            $temp = explode(' ', $giangvien);

            if (count($temp) > 1) {
                $dsLophp = $dsLophp->where('table_giangvien.ten', 'LIKE', "%{$temp[count($temp) - 1]}%");
            } else {
                $dsLophp = $dsLophp->where('table_giangvien.ten', 'LIKE', "%{$giangvien}%")
                    ->orWhere('table_giangvien.hodem', 'LIKE', "%{$giangvien}%");
            }
        }

        if ('' != $hocphan) {
            $dsLophp = $dsLophp->where('table_lophocphan.tenlop', 'LIKE', "%{$hocphan}%");
        }

        if ('' != $nhom) {
            $dsLophp = $dsLophp->where('table_lophocphan.chianhom', $nhom);
        }

        if ('' != $sapxep) {
            if ('sapxep_hocphan' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_giangvien' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('id_gv', 'ASC');
            } elseif ('sapxep_phong' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('phong', 'ASC');
            }
        } else {
            $dsLophp = $dsLophp->orderBy('tenlop', 'ASC');
        }

        $dsLophp = $dsLophp->select('table_lophocphan.id', 'table_lophocphan.id_hocphan AS hocphan_id', 'table_lophocphan.lhp_id', 'tenlop', 'tuan', 'phong', 'thu', 'tiet', 'soluong', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten')->get();

        return view('home.thoikhoabieu.tkb_full', compact('namhoc', 'chianhom') + ['dsLophp' => $dsLophp, 'nhHienhanh' => $nhHienhanh]);
    }

    public function TKBSinhHoatLop(Request $req)
    {
        $namhoc = CacheHelper::get('config/namhoc.json');
        $nhHienhanh = $this->homeHandler->getNamHocHienHanhShort();

        if ('' != $req->namhoc) {
            if (isset($nhHienhanh)) { $nhHienhanh->id = $req->namhoc; }
        }

        if ('' != $req->hocky) {
            if (isset($nhHienhanh)) { $nhHienhanh->hocky = $req->hocky; }
        }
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

        //THU
        $thu = $req->thu;
        //THU
        $chianhom = $this->homeHandler->getChiaNhomLophocphan(($nhHienhanh->hocky ?? null), ($nhHienhanh->id ?? null));

        $sapxep = $req->sapxep;
        $giangvien = $req->giangvien;
        $hocphan = $req->hocphan;

        $dsLophp = $this->homeHandler->getLophocphanTKBQuery(($nhHienhanh->hocky ?? null), ($nhHienhanh->id ?? null))
            ->where('table_lophocphan.id_hocphan', 166);

        if ('' != $thu) {
            $dsLophp = $dsLophp->where('table_lophocphan.thu', $thu);
        }

        if ('' != $giangvien) {
            $temp = explode(' ', $giangvien);

            if (count($temp) > 1) {
                $dsLophp = $dsLophp->where('table_giangvien.ten', 'LIKE', "%{$temp[count($temp) - 1]}%");
            } else {
                $dsLophp = $dsLophp->where('table_giangvien.ten', 'LIKE', "%{$giangvien}%")
                    ->orWhere('table_giangvien.hodem', 'LIKE', "%{$giangvien}%");
            }
        }

        if ('' != $hocphan) {
            $dsLophp = $dsLophp->where('table_lophocphan.tenlop', 'LIKE', "%{$hocphan}%");
        }

        if ('' != $sapxep) {
            if ('sapxep_hocphan' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_giangvien' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('id_gv', 'ASC');
            } elseif ('sapxep_phong' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('phong', 'ASC');
            }
        } else {
            $dsLophp = $dsLophp->orderBy('tenlop', 'ASC');
        }

        $dsLophp = $dsLophp->select('table_lophocphan.id', 'table_lophocphan.id_hocphan AS hocphan_id', 'table_lophocphan.lhp_id', 'tenlop', 'tuan', 'phong', 'thu', 'tiet', 'soluong', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten')->get();

        return view('home.thoikhoabieu.tkb_full', compact('namhoc', 'chianhom') + ['dsLophp' => $dsLophp, 'nhHienhanh' => $nhHienhanh]);
    }

    public function getLopSinhHoat(Request $req)
    {
        $namhoc = $this->homeHandler->getNamHocChuaTrong();
        $nhHienhanh = $this->homeHandler->getNamHocHienHanhShort();

        $db = $this->homeHandler->getDsLopSh(3);
        $db2 = $this->homeHandler->getDsLopSh(5);
        $db3 = $this->homeHandler->getDsLopSh(4);

        return view('home.lopsinhhoat.danhsach', compact('namhoc', 'db', 'db2', 'db3') + ['nhHienhanh' => $nhHienhanh]);
    }

    public function getLopSinhHoatChiTiet(Request $req, $id)
    {
        if (null == $id) {
            exit();
        }

        if (!is_numeric($id)) {
            exit();
        }

        return view('home.lopsinhhoat.danhsachchitiet', compact('id'));
    }

    public function getEmailLopSinhHoat(Request $req, $id)
    {
        $db = $this->homeHandler->getEmailLopSinhHoat($id);

        if (null == $db) {
            exit();
        }

        foreach ($db as $d) {
            echo $d->email . '<br/>';
        }

        $email = $this->homeHandler->getEmailGiangVien($db[0]->gv_id);
        echo $email;
    }

    public function getTimSinhHoatChiTiet(Request $req)
    {
        $ten = $req->ten;

        if (null == $ten) {
            exit();
        }

        return view('home.lopsinhhoat.tim', compact('ten'));
    }

    public function TKBSeminar(Request $req)
    {
        $namhoc = CacheHelper::get('config/namhoc.json');
        $nhHienhanh = $this->homeHandler->getNamHocHienHanhShort();

        if ('' != $req->namhoc) {
            if (isset($nhHienhanh)) { $nhHienhanh->id = $req->namhoc; }
        }

        if ('' != $req->hocky) {
            if (isset($nhHienhanh)) { $nhHienhanh->hocky = $req->hocky; }
        }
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

        //THU
        $thu = $req->thu;
        //THU
        $chianhom = $this->homeHandler->getChiaNhomLophocphan(($nhHienhanh->hocky ?? null), ($nhHienhanh->id ?? null));

        $sapxep = $req->sapxep;
        $giangvien = $req->giangvien;
        $hocphan = $req->hocphan;

        $dsLophp = $this->homeHandler->getLophocphanTKBQuery(($nhHienhanh->hocky ?? null), ($nhHienhanh->id ?? null))
            ->where('table_lophocphan.id_hocphan', 167);

        if ('' != $thu) {
            $dsLophp = $dsLophp->where('table_lophocphan.thu', $thu);
        }

        if ('' != $giangvien) {
            $temp = explode(' ', $giangvien);

            if (count($temp) > 1) {
                $dsLophp = $dsLophp->where('table_giangvien.ten', 'LIKE', "%{$temp[count($temp) - 1]}%");
            } else {
                $dsLophp = $dsLophp->where('table_giangvien.ten', 'LIKE', "%{$giangvien}%")
                    ->orWhere('table_giangvien.hodem', 'LIKE', "%{$giangvien}%");
            }
        }

        if ('' != $hocphan) {
            $dsLophp = $dsLophp->where('table_lophocphan.tenlop', 'LIKE', "%{$hocphan}%");
        }

        if ('' != $sapxep) {
            if ('sapxep_hocphan' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_giangvien' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('id_gv', 'ASC');
            } elseif ('sapxep_phong' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('phong', 'ASC');
            }
        } else {
            $dsLophp = $dsLophp->orderBy('tenlop', 'ASC');
        }

        $dsLophp = $dsLophp->select('table_lophocphan.id', 'table_lophocphan.id_hocphan AS hocphan_id', 'table_lophocphan.lhp_id', 'tenlop', 'tuan', 'phong', 'thu', 'tiet', 'soluong', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten')->get();

        return view('home.thoikhoabieu.tkb_full', compact('namhoc', 'chianhom') + ['dsLophp' => $dsLophp, 'nhHienhanh' => $nhHienhanh]);
    }

    public function TKBThoiGianTrong(Request $req)
    {
        $tuan = $req->tuan;

        $namhoc = $this->homeHandler->getNamHocChuaTrong();
        $nhHienhanh = $this->homeHandler->getNamHocHienHanhShort();

        $dsgv = $this->homeHandler->getGiangVienTkb(($nhHienhanh->hocky ?? null), ($nhHienhanh->id ?? null));

        //GV DA CHON
        $obj = session()->get('gv');
        $dsgv2 = explode('_', $obj);
        $idGvs = '(';
        $ii = 0;

        if (0 == count($dsgv2) || (1 == count($dsgv2) && '' == $dsgv2[0])) {
            $idGvs .= '100000';
        } else {
            foreach ($dsgv2 as $d) {
                $ii++;
                $idGvs .= $d;

                if ($ii != count($dsgv2)) {
                    $idGvs .= ',';
                }
            }
        }
        $idGvs .= ')';
        $gvs = $this->homeHandler->getGiangVienTkbIn(($nhHienhanh->hocky ?? null), ($nhHienhanh->id ?? null), $idGvs);

        $lich = null;

        if (null != $gvs) {
            $lich = $this->homeHandler->getLichTuanGV(($nhHienhanh->hocky ?? null), ($nhHienhanh->id ?? null), $idGvs);
            //VIET THEM NHE LOAI TRU HUONG DAN DO AN RA

            $gvs = $this->homeHandler->getGiangVienTkbIn(($nhHienhanh->hocky ?? null), ($nhHienhanh->id ?? null), $idGvs);
        }

        return view('home.thoikhoabieu.thoigiantrong', compact('lich', 'dsgv', 'gvs', 'namhoc') + ['nhHienhanh' => $nhHienhanh]);
    }

    public function setGVThoiGianTrong(Request $req)
    {
        $gv = $req->id;
        $dsgv = session()->get('gv');

        if ('' != $gv) {
            if ('empty' == $gv) {
                session()->put('gv', null);

                return redirect('/thoi-khoa-bieu/thoi-gian-trong');
            }

            if ('' == $dsgv) {
                $dsgv = $gv;
                session()->put('gv', $dsgv);
            } else {
                //NEU TIM THAY GIONG THI THOI
                $khongco = false;
                $temp = explode('_', $dsgv);

                foreach ($temp as $b) {
                    if ($b == $gv) {
                        $khongco = true;
                        break;
                    }
                }

                if (!$khongco) {
                    $dsgv = $dsgv . '_' . $gv;
                    session()->put('gv', $dsgv);
                }
            }
        }
        //XOA TUY CHON
        $removeId = $req->remove_id;

        if ('' != $removeId) {
            if ('' == $dsgv) {
            } else {
                $dsgv = '_' . $dsgv . '_';

                //echo("Da vao".$dsgv);
                //echo "<br/>".$remove_id;
                $dsgv = str_replace('_' . $removeId . '_', '_', $dsgv);

                //die("<br/>Da vao".$dsgv);
                $dsgv = substr($dsgv, 1);
                $dsgv = substr($dsgv, 0, -1);

                session()->put('gv', $dsgv);
            }
        }

        return redirect('/thoi-khoa-bieu/thoi-gian-trong');
    }

    public function getNoiDungGiangDay($id)
    {
        if ('' == $id) {
            exit();
        }
        $nhHienhanh = $this->homeHandler->getNamHocHienHanhShort();
        $danhsachchitiet = $this->homeHandler->getNoiDungGiangDay($id);

        $lophp = $this->homeHandler->getLophpById($id);

        if (count($lophp) > 0) {
            $lichtrinh = $this->homeHandler->getHocphanNoidungByLhp($lophp[0]->id);

            if (0 == count($lichtrinh)) {
                $lichtrinh = $this->homeHandler->getHocphanNoidungByHp($lophp[0]->id_hocphan);
            }
            $hp = $this->homeHandler->getHocphanById($lophp[0]->id_hocphan);

            if (null == $hp) {
                exit();
            }

            $preloadedData = $this->sharedHandler->getNoiDungGiangDayPreloadedData($lophp, $nhHienhanh, $danhsachchitiet, $lichtrinh, true);
        } else {
            exit();
        }

        return view('home.lichtrinh.view_noidunggiangday', compact('danhsachchitiet', 'lichtrinh', 'lophp', 'id', 'hp', 'preloadedData') + ['nhHienhanh' => $nhHienhanh]);
    }

    public function getNoiDungGiangDayHocPhan($id)
    {
        if ('' == $id) {
            exit();
        }
        $nhHienhanh = $this->homeHandler->getNamHocHienHanhShort();

        $hp = null;
        $lophp = $this->homeHandler->getLophpById($id);

        if (0 == count($lophp)) {
            exit();
        }

        if ('' != $lophp) {
            $lichtrinh = $this->homeHandler->getHocphanNoidungByLhp($lophp[0]->id);

            if (0 == count($lichtrinh)) {
                $lichtrinh = $this->homeHandler->getHocphanNoidungByHp($lophp[0]->id_hocphan);
            }

            $hp = $this->homeHandler->getHocphanById($lophp[0]->id_hocphan);

            $danhsachchitiet = [];
            $preloadedData = $this->sharedHandler->getNoiDungGiangDayPreloadedData($lophp, $nhHienhanh, $danhsachchitiet, $lichtrinh, true);
        }

        return view('home.lichtrinh.view_noidunggiangday_hocphan', compact('lichtrinh', 'lophp', 'id', 'hp', 'preloadedData') + ['nhHienhanh' => $nhHienhanh]);
    }

    public function getTKBGV(Request $req)
    {
        $namhoc = $this->homeHandler->getNamHocChuaTrong();
        $nhHienhanh = $this->homeHandler->getNamHocHienHanhShort();

        if ('' != $req->namhoc) {
            if (isset($nhHienhanh)) { $nhHienhanh->id = $req->namhoc; }
        }

        if ('' != $req->hocky) {
            if (isset($nhHienhanh)) { $nhHienhanh->hocky = $req->hocky; }
        }

        //THU
        $thu = $req->thu;

        $sapxep = $req->sapxep;
        $giangvien = $req->giangvien;
        $hocphan = $req->hocphan;
        $khoa = $req->khoa;

        $dsLophp = $this->homeHandler->getLophocphanTKBQuery(($nhHienhanh->hocky ?? null), ($nhHienhanh->id ?? null));

        if ('' != $giangvien) {
            $temp = explode(' ', $giangvien);

            if (count($temp) > 1) {
                $dsLophp = $dsLophp->where('table_giangvien.ten', 'LIKE', "%{$temp[count($temp) - 1]}%");
            } else {
                $dsLophp = $dsLophp->where('table_giangvien.ten', 'LIKE', "%{$giangvien}%")
                    ->orWhere('table_giangvien.hodem', 'LIKE', "%{$giangvien}%");
            }
        }

        if (null != $khoa) {
            $dsLophp = $dsLophp->where('table_giangvien.phongban_id', $khoa);
        }

        $dsLophp = $dsLophp->select('table_lophocphan.id', 'table_lophocphan.id_gv', 'table_lophocphan.id_hocphan AS hocphan_id', 'table_lophocphan.lhp_id', 'tenlop', 'tuan', 'phong', 'thu', 'tiet', 'soluong', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten')->get();

        $gvs = [];

        foreach ($dsLophp as $d) {
            if (!in_array($d->id_gv . '_' . $d->hodem . ' ' . $d->ten, $gvs)) {
                $gvs[] = $d->id_gv . '_' . $d->hodem . ' ' . $d->ten;
            }
        }

        return view('home.thoikhoabieu.tkb_gv', compact('gvs', 'namhoc') + ['dsLophp' => $dsLophp, 'nhHienhanh' => $nhHienhanh]);
    }

    public function getTKBPhong(Request $req)
    {
        $namhoc = $this->homeHandler->getNamHocChuaTrong();
        $nhHienhanh = $this->homeHandler->getNamHocHienHanhFull();

        if ('' != $req->namhoc) {
            if (isset($nhHienhanh)) { $nhHienhanh->id = $req->namhoc; }
        }

        if ('' != $req->hocky) {
            if (isset($nhHienhanh)) { $nhHienhanh->hocky = $req->hocky; }
        }

        //THU
        $thu = $req->thu;

        $sapxep = $req->sapxep;
        $giangvien = $req->giangvien;
        $hocphan = $req->hocphan;
        $khoa = $req->khoa;

        $dsLophp = $this->homeHandler->getLophocphanTKBQuery(($nhHienhanh->hocky ?? null), ($nhHienhanh->id ?? null));

        if ('' != $giangvien) {
            $temp = explode(' ', $giangvien);

            if (count($temp) > 1) {
                $dsLophp = $dsLophp->where('table_giangvien.ten', 'LIKE', "%{$temp[count($temp) - 1]}%");
            } else {
                $dsLophp = $dsLophp->where('table_giangvien.ten', 'LIKE', "%{$giangvien}%")
                    ->orWhere('table_giangvien.hodem', 'LIKE', "%{$giangvien}%");
            }
        }

        if (null != $khoa) {
            $dsLophp = $dsLophp->where('table_giangvien.phongban_id', $khoa);
        }

        $dsLophp = $dsLophp->select('table_lophocphan.id', 'table_lophocphan.id_gv', 'table_lophocphan.id_hocphan AS hocphan_id', 'table_lophocphan.lhp_id', 'tenlop', 'tuan', 'phong', 'thu', 'tiet', 'soluong', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten')->get();
        //a.*, b.soTC, b.tenhocphan, c.tenhinhthuc

        $phong = CacheHelper::get('config/table_phong.json');
        $nhHienhanh2 = CacheHelper::get('config/namhh2.json');

        $dsthi = CacheHelper::get('config/dsthi_' . $nhHienhanh2->id . '_' . $nhHienhanh2->hocky . '.json');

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

        return view('home.thoikhoabieu.tkb_phong', compact('phongs', 'namhoc') + ['dsLophp' => $dsLophp, 'nhHienhanh' => $nhHienhanh]);
    }

    public function getBaoDayBuFull()
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        $namhoc = $this->homeHandler->getNamHocChuaTrong();
        $nhHienhanh = $this->homeHandler->getNamHocHienHanhShort();
        $level = 2;

        $dsLophp = $this->homeHandler->getLophocphanBaoBu(($nhHienhanh->hocky ?? null), ($nhHienhanh->id ?? null));

        /*$a = Lophocphan::select('id','tenlop','soluong','tuan','phong','thu','tiet','ghichu','id_gv')
         ->where('id_gv',$id_gv->id)->orderBy('tenl1op')->get()->toArray();*/
        return view('home.thongke.daybufull', compact('namhoc', 'level') + ['dsLophp' => $dsLophp, 'nhHienhanh' => $nhHienhanh]);
    }

    public function getBaoDayBuFull2()
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        $namhoc = $this->homeHandler->getNamHocChuaTrong();
        $nhHienhanh = $this->homeHandler->getNamHocHienHanhShort();
        $level = 2;

        $dsLophp = $this->homeHandler->getLophocphanBaoBu(($nhHienhanh->hocky ?? null), ($nhHienhanh->id ?? null));

        /*$a = Lophocphan::select('id','tenlop','soluong','tuan','phong','thu','tiet','ghichu','id_gv')
         ->where('id_gv',$id_gv->id)->orderBy('tenl1op')->get()->toArray();*/
        return view('home.thongke.daybufull2', compact('namhoc') + ['dsLophp' => $dsLophp, 'nhHienhanh' => $nhHienhanh]);
    }
}
