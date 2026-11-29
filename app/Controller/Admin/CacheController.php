<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Handler\Admin\CacheHandler;

use App\Helpers\CacheHelper;
class CacheController extends AbstractAdminController
{
    private $handler;

    public function __construct(CacheHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    private function getNhHienHanh(?Request $req = null): object
    {
        $nh = $this->handler->getNamhocHienHanhFull();

        if ($req) {
            if (isset($req->id)) {
                $nh->id = $req->id;
            }

            if (isset($req->hocky)) {
                $nh->hocky = $req->hocky;
            }
        }

        return $nh;
    }

    private function storeJson(string $path, $data): void
    {
        CacheHelper::put($path, response()->json($data)->getContent());
    }

    public function cacheSiSo(Request $req = null)
    {
        $req = $req ?? request();
        $nh = $this->getNhHienHanh($req);
        $req->merge(['id' => $nh->id, 'hocky' => $nh->hocky]);
        $this->cacheLopHocPhan($req);
        $this->cacheLopHocPhanDoAn($req);
        $this->cacheHocPhiKhoaHeThong($req);
    }

    public function cacheHome(Request $req)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        $this->cache_Option($req);

        $noibat = $this->handler->getCmsArticles('thong-bao-chung', 16, 0, true);
        $this->storeJson('home/noibat.json', $noibat);

        foreach (['thong-bao-ctsv' => 'tintucctsv', 'thong-bao-khaothi' => 'tintuckhaothi', 'thong-bao-khtc' => 'tintuckhtc'] as $slug => $file) {
            $this->storeJson("home/{$file}.json", $this->handler->getCmsArticles($slug));
        }

        $namhoc = $this->handler->getNamhocHienHanh();
        $this->storeJson('home/namhoc.json', $namhoc);

        $doan = $this->handler->getDoanValues();
        $this->storeJson('home/doan_value2.json', $this->handler->getDoanHocPhan($doan->values));
        $this->storeJson('home/doan_dssinhvien.json', $this->handler->getDoanSinhVien());
        $this->storeJson('home/doan_info.json', $this->handler->getDoanInfo());
        $this->storeJson('home/doan_danhsachchitiet.json', $this->handler->getDoanChiTiet());

        $content = $this->phanluong();
        $this->storeJson('home/dangkytinchi.json', $content);
    }

    public function cache(Request $req)
    {
        return view('admincp.cache.cache');
    }

    public function cacheDSThi(Request $req)
    {
        $nh = $this->getNhHienHanh();
        $dsthi = $this->handler->getDsThi($nh->id, $nh->hocky);
        $this->storeJson("config/dsthi_{$nh->id}_{$nh->hocky}.json", $dsthi);

        $doan = $this->handler->getDoanThi($nh->id, $nh->hocky);
        $this->storeJson("config/doan_{$nh->id}_{$nh->hocky}.json", $doan);
    }

    public function cache_Option(Request $req)
    {
        $this->cacheAllNamHoc();
        $this->cacheHienHanh();
        $this->cacheHienHanh2();
        $this->cacheHienHanh3();
        $this->cacheOption();
        $this->cacheSiSo($req);
        $this->cacheHocPhiKhoaHeThong($req);
        $this->cacheStringLoaiHocPhan();
    }

    public function cache_TKB(Request $req)
    {
        $this->cacheDSThi($req);
    }

    public function cacheAll(Request $req)
    {
        set_time_limit(0);
        $req->id = $req->id ?: 5;
        $req->hocky = $req->hocky ?: 2;

        $this->cacheAllNamHoc($req);
        $this->cacheTongKhoiLuong($req);

        if ('' != $req->dangkytinchi) {
            $this->cacheDotDangKy($req);
            $this->cacheDotDangKyTinChi($req);
            $this->cacheHocPhan();
            $this->cacheKhungChuongTrinh();
            $this->cacheLopHocPhan($req);
            $this->cacheSVLopHocPhan();
            $this->cacheGiangVien($req);
            $this->cacheLopHocPhanDoAn($req);
            $this->cacheHocPhiKhoaHeThong($req);

            $content = $this->phanluong();
            $this->storeJson('home/dangkytinchi.json', $content);
        } elseif ('' == $req->hocphi) {
            $this->cacheDotDangKy($req);
            $this->cacheHocPhiKhoaHeThong($req);
            $this->cacheHocPhan();
            $this->cacheSinhVien();
            $this->cacheSinhVienChiTiet();
            $this->cacheSinhVienFull();
            $this->cacheGiangVien();
            $this->cacheGiangVienFull();
            $this->cacheDonGiaHocPhi();
            $this->cacheDiem($req);
            $this->cacheSVTungDangKy();
            $this->cacheDotDangKyTinChi($req);
            $this->cacheKhungChuongTrinh();
            $this->cacheLopHocPhan($req);
            $this->cacheLopHocPhanDoAn($req);
            $this->cacheLichTrinh($req);
            $this->cacheMienGiamGiaHan($req);
            $this->cacheSLSVLopHocPhan($req);
            $this->cacheSLSVLopHocPhan2($req);
            $this->cacheLopSinhHoat();
            $this->cacheXuLyHocVu();
            $this->cacheTongKhoiLuong($req);
            $this->cacheTongKhoiLuong2($req);
            $this->cacheTongKhoiLuongChung($req);
            $this->cacheTongKhoiLuongChung2($req);
            $this->cacheDsdkkhoiluong($req);
            $this->cacheDsdanophocphi($req);
            $this->cacheGioGiang($req);
            $this->cacheHocPhi($req);
        } else {
            $this->cacheHocPhi($req);
            $this->cacheMienGiam($req);
        }
    }

    public function cacheMienGiamGiaHan($req)
    {
        $dsmiengiamfull = $this->handler->getMienGiamFull();
        $this->storeJson('config/miengiam_full.json', $dsmiengiamfull);

        $nh = $this->getNhHienHanh($req);
        $dsmiengiam = $this->handler->getMienGiamByNamHocHocKy($nh->id, $nh->hocky);
        $this->storeJson("config/miengiam_{$nh->id}_{$nh->hocky}.json", $dsmiengiam);

        $dsgiahan = $this->handler->getGiaHanByNamHocHocKy($nh->id, $nh->hocky);
        $this->storeJson("config/giahan_{$nh->id}_{$nh->hocky}.json", $dsgiahan);
    }

    public function cacheGioGiang($req)
    {
        ini_set('max_execution_time', 0);
        $nh = $this->getNhHienHanh($req);

        $dsTong = $this->handler->getDistinctGVIds($nh->hocky, $nh->id);
        $dsLophp = [];

        foreach ($dsTong as $gvId) {
            if (empty($gvId)) {
                continue;
            }

            $lopchunhiem = $this->handler->getLopChuNhiem($gvId);
            $dsLophp = array_merge($dsLophp, $lopchunhiem);

            $lophp = $this->handler->getLHPByGV($gvId, $nh->hocky, $nh->id);
            $dsLophp = array_merge($dsLophp, $lophp);
        }

        $this->storeJson("giogiang/_giogiang_{$nh->id}_{$nh->hocky}.json", $dsLophp);
        echo 'Cached OK';

        $lhpArray = [];
        $doan = $this->handler->getDoanValues();
        $hocphanId = explode(',', $doan->values);

        foreach ($dsLophp as $item) {
            try {
                $item->tenlop = str_replace('_', '', $item->tenlop);
                $item->tenlop = str_replace('*', ' (CĐ)', $item->tenlop);

                $tenlop = $item->tenlop . '_' . $item->id_gv;

                if (isset($item->id_hocphan) && (166 == $item->id_hocphan || 167 == $item->id_hocphan)) {
                    continue;
                }

                if (in_array($tenlop, $lhpArray)) {
                    continue;
                }
                $lhpArray[] = $tenlop;

                if ('lopsh' != $item->lhp_id) {
                    if (false !== strpos($tenlop, '(CĐ)')) {
                        $soluong = $this->handler->getStudentCountByLhp($item->id);
                    } elseif (null != $item->lhp_id && in_array($item->lhp_id, $hocphanId)) {
                        [$lon, $nho] = $this->handler->getDoanNhomCount($item->id);
                        $soluong = "$lon-$nho";
                    } else {
                        $soluong = $this->handler->getStudentCountByLhp($item->id);
                    }

                    $tenlop = str_slug($tenlop);
                    $this->storeJson("giogiang/{$nh->id}_{$nh->hocky} {$tenlop}.json", $soluong);
                    echo '<br/>- ' . $tenlop . ' - ' . $soluong . ' sv - Cached OK';
                }
            } catch (\Exception $e) {
            }
        }
        echo '<br/>Finish';
    }

    public function cacheStringLoaiHocPhan()
    {
        $types = ['2' => 'gdtc', '3' => 'lopsh', '1' => 'doan', '4' => 'muonphong', '5' => 'tadb'];
        $results = [];

        foreach ($types as $type => $name) {
            $row = $this->handler->getHocPhanLoaiByType($type);
            $results[$name] = $row->values;
        }

        $doan = $this->handler->getHocPhanLoaiByType('1');

        $this->storeJson('config/string_lopsh.json', $results['lopsh']);
        $this->storeJson('config/string_doan.json', $doan);
        $this->storeJson('config/string_gdtc.json', $results['gdtc']);
        $this->storeJson('config/string_muonphong.json', $results['muonphong']);
        $this->storeJson('config/string_tadb.json', $results['tadb']);
    }

    public function cacheTongKhoiLuong(Request $req)
    {
        $this->handler->cacheTongKhoiLuong(
            isset($req->id) ? (int)$req->id : null,
            isset($req->hocky) ? (int)$req->hocky : null
        );
        echo "Cached TongKhoiLuong<br/><a href='?hocphi=true'></a><br/><button onclick='window.history.back();'>Go Back</button>";
    }

    public function cacheTongKhoiLuong2(Request $req)
    {
        $this->handler->cacheTongKhoiLuong2(
            isset($req->id) ? (int)$req->id : null,
            isset($req->hocky) ? (int)$req->hocky : null
        );
        echo "Cached TongKhoiLuong Hoc ghep<br/><a href='?hocphi=true'></a><br/><button onclick='window.history.back();'>Go Back</button>";
    }

    public function cacheTongKhoiLuongChung(Request $req)
    {
        $this->handler->cacheTongKhoiLuongChung(
            isset($req->id) ? (int)$req->id : null,
            isset($req->hocky) ? (int)$req->hocky : null,
            false
        );
        echo "Cached TongKhoiLuong Chung<br/><button onclick='window.history.back();'>Go Back</button>";
    }

    public function cacheTongKhoiLuongChung2(Request $req)
    {
        $this->handler->cacheTongKhoiLuongChung(
            isset($req->id) ? (int)$req->id : null,
            isset($req->hocky) ? (int)$req->hocky : null,
            true
        );
        echo "Cached TongKhoiLuong Chung<br/><button onclick='window.history.back();'>Go Back</button>";
    }

    public function cacheMienGiam(Request $req)
    {
        /* Commented out in original */
    }

    public function cacheHocPhi(Request $req)
    {
        $nh = $this->getNhHienHanh($req);

        $dssvlsh = $this->handler->getHocPhiSVLSH($nh->id, $nh->hocky);
        $dsmien = $this->handler->getMienGiamByNamHocHocKy($nh->id, $nh->hocky);
        $dsgiahan = $this->handler->getGiaHanByNamHocHocKy($nh->id, $nh->hocky);
        $dshocvu = $this->handler->getHocVuKetQua();
        $dsdanophocphi = $this->handler->getDaNopHocPhi($nh->id, $nh->hocky);
        $sv = $this->handler->getHocVuKetQuaFull();

        $tuyensinhrieng = $this->handler->getTuyenSinhRieng($nh->id);

        $prefix = "hocphi/{$nh->id}_{$nh->hocky}";
        $this->storeJson("{$prefix}/dssvlsh.json", $dssvlsh);
        $this->storeJson("{$prefix}/dsmien.json", $dsmien);
        $this->storeJson("{$prefix}/dsgiahan.json", $dsgiahan);
        $this->storeJson("{$prefix}/dshocvu.json", $dshocvu);
        $this->storeJson("{$prefix}/dsdanophocphi.json", $dsdanophocphi);
        $this->storeJson("{$prefix}/sv.json", $sv);
        $this->storeJson("{$prefix}/tuyensinhrieng.json", $tuyensinhrieng);

        app('App\Controller\TaiVu\HocphiController')->cacheNo($req);
    }

    public function cacheDotDangKy($req = null)
    {
        $nhHienhanhDangky = $this->handler->getDotDangKyHienHanh();

        if (null != $req) {
            if (isset($nhHienhanhDangky)) { $nhHienhanhDangky->id = $req->id; }
            if (isset($nhHienhanhDangky)) { $nhHienhanhDangky->hocky = $req->hocky; }
        }

        $this->storeJson('config/nh_hienhanh_dangky.json', $nhHienhanhDangky);
        echo 'Cached String: nh_hienhanh_dangky<br/>';

        $khaosat = $this->handler->getActiveKhaoSat();
        $this->storeJson('config/khaosat.json', $khaosat);
        echo 'Cached String: khaosat<br/>';
    }

    public function cacheDotDangKyTinChi($req = null)
    {
        $dot = $this->handler->getDotDangKyTinChi($req->id, $req->hocky);

        $this->storeJson("config/dot_{$req->id}_{$req->hocky}.json", $dot);
        echo 'Cached String: dot<br/>';
    }

    public function cacheKhungChuongTrinh()
    {
        $sv = $this->handler->getKhungChuongTrinhFull();
        $this->storeJson('config/khungchuongtrinh.json', $sv);
        echo 'Cached String: KhungChuongTrinh<br/>';
    }

    public function cacheSinhVien()
    {
        $sv = $this->handler->getSinhVienBasic();
        $this->storeJson('config/sinhvien.json', $sv);

        $sv = $this->handler->getSinhVienBasicWithContact();
        $this->storeJson('config/sinhvien3.json', $sv);
        echo 'Cached String: Sinhvien<br/>';
        $this->cacheSinhVien2();
    }

    public function cacheSinhVien2()
    {
        $sv = $this->handler->getSinhVienBasic2();
        $this->storeJson('config/sinhvien2.json', $sv);
    }

    public function cacheSinhVienChiTiet()
    {
        $sv = $this->handler->getSinhVienChiTiet();
        $this->storeJson('config/sinhvien_chitiet.json', $sv);

        $sv2 = $this->handler->getSinhVienWithAnhthe();

        $uutien = $this->handler->getAllMienGiamDescription();

        foreach ($sv2 as $s) {
            foreach ($uutien as $u) {
                if ($u->masv == $s->masv) {
                    $s->uutien = $u->description;
                    break;
                }
            }
        }

        $this->storeJson('config/sinhvien_full.json', $sv2);
        echo 'Cached String: Sinhvien_Chitiet<br/>';
    }

    public function cacheSinhVienFull()
    {
        $sinhvien = $this->handler->getSinhVienFullCombined();

        $this->storeJson('config/sinhvien_full2.json', $sinhvien);
        echo 'Cached String: Sinhvien_Chitiet_full<br/>';
    }

    public function cacheHocPhan()
    {
        $hp = $this->handler->getHocPhanBasic();
        $this->storeJson('config/hp.json', $hp);

        $hp = $this->handler->getHocPhanFull();
        $this->storeJson('config/hp_full.json', $hp);
        echo 'Cached String: HP<br/>';
    }

    public function cacheGiangVien()
    {
        $hp = $this->handler->getGiangVienBasic();
        $this->storeJson('config/giangvien.json', $hp);
        echo 'Cached String: GiangVien<br/>';
        $this->cacheGiangVien2();
    }

    public function cacheGiangVien2()
    {
        $hp = $this->handler->getGiangVienEmail();
        $this->storeJson('config/giangvien3.json', $hp);
    }

    public function cacheGiangVienFull()
    {
        $gv = $this->handler->getGiangVienFull();
        $donvi = $this->handler->getAllDonVi();

        foreach ($donvi as $dv) {
            $temp = explode(',', $dv->phutrach_id);

            foreach ($temp as $t) {
                if ('' == $t) {
                    continue;
                }

                foreach ($gv as $g) {
                    if ($g->id == $t) {
                        $g->phutrach = $dv->id;
                    }
                }
            }
        }

        $this->storeJson('config/giangvien2.json', $gv);
        echo 'Cached String: GiangVien Full<br/>';
    }

    public function cacheDonGiaHocPhi()
    {
        $dongia = $this->handler->getDonGiaHocPhi();
        $this->storeJson('config/dongia_hocphi.json', $dongia);
        echo 'Cached String: Dongia_hocphi<br/>';
    }

    public function cacheLopHocPhan($req)
    {
        $nh = $this->getNhHienHanh();

        if (!isset($req->namhoc)) {
            $nh->id = $req->id;
            $nh->hocky = $req->hocky;
        }

        $lhp = $this->handler->getLopHocPhan($nh->id, $nh->hocky);

        if (2 == $nh->hocky) {
            $lhp = array_merge($lhp, $this->handler->getLopHocPhan($nh->id, 3));
        }
        $this->storeJson("config/lophocphan_{$nh->id}_{$nh->hocky}.json", $lhp);
        echo 'Cached String: lophocphan<br/>';
        $this->cacheLopHocPhan2($nh);

        $lhp2 = $this->handler->getLopHocPhan($nh->id, $nh->hocky, true);

        if (2 == $nh->hocky) {
            $lhp2 = array_merge($lhp2, $this->handler->getLopHocPhan($nh->id, 3, true));
        }
        $this->storeJson("config/lophocphan_chianhom_{$nh->id}_{$nh->hocky}.json", $lhp2);
        echo 'Cached String: lophocphan chianhom<br/>';
    }

    public function cacheLopHocPhan2($nhHienhanh = null)
    {
        if (null === $nhHienhanh) {
            $nhHienhanh = $this->getNhHienHanh();
        }
        $id = $nhHienhanh->id ?? null;
        $hocky = $nhHienhanh->hocky ?? null;

        $lophp = $this->handler->getLopHocPhanByNamHoc($id, $hocky);

        if (2 == $hocky) {
            $lophp2 = $this->handler->getLopHocPhanByNamHoc($id, 3);
            $lophp = $lophp->merge($lophp2);
        }
        $this->storeJson("config/lophocphan2_{$id}_{$hocky}.json", $lophp);

        // Also regenerate hocky=1 file when current term is hocky=2,
        // because DiemdanhHandler falls back to hocky=1 when a class is not found in hocky=2 cache.
        if (2 == $hocky) {
            $lophpHK1 = $this->handler->getLopHocPhanByNamHoc($id, 1);
            $this->storeJson("config/lophocphan2_{$id}_1.json", $lophpHK1);
            echo 'Cached String: lophocphan2 hocky=1 (fallback)<br/>';
        }
    }

    /**
     * Public endpoint to rebuild lophocphan2 cache only.
     * Supports ?redirect=URL to redirect back after rebuilding.
     */
    public function cacheLopHocPhan2Route(Request $req)
    {
        set_time_limit(0);
        $nh = $this->getNhHienHanh($req);
        $this->cacheLopHocPhan2($nh);

        // If redirect param is provided, redirect back to that page
        if ($req->has('redirect')) {
            $redirectUrl = $req->input('redirect');
            // Basic validation: must start with /
            if (str_starts_with($redirectUrl, '/')) {
                return redirect($redirectUrl)->with('success', 'Cache Lớp HP đã được nạp lại thành công!');
            }
        }

        echo 'Cached String: lophocphan2<br/>';
        echo '<br/><a href="javascript:history.back()" style="display:inline-block;padding:10px 20px;background:#2980b9;color:#fff;border-radius:5px;text-decoration:none;">← Quay lại</a>';
    }

    public function cacheLopHocPhanDoAn($req)
    {
        $nh = $this->getNhHienHanh();
        $nh->id = $req->id;
        $nh->hocky = $req->hocky;

        $dsLophp = $this->handler->getDoanLopHP($nh->id, $nh->hocky);
        $this->storeJson("config/lophocphan_doan_{$nh->id}_{$nh->hocky}.json", $dsLophp);

        $danhsachchitiet = $this->handler->getDoanChiTietSV($nh->id, $nh->hocky);

        foreach ($danhsachchitiet as $s) {
            if ('' != $s->nhom) {
                $nhom = $this->handler->getDoanNhomInfo($s->doan_chitiet_id);

                if (count($nhom) > 0) {
                    $s->tendetai = $nhom[0]->tendetai . '_';
                    $s->dinhhuong = $nhom[0]->dinhhuong;
                    $s->ketquadukien = $nhom[0]->ketquadukien;
                    $s->filedecuong = $nhom[0]->filedecuong;
                    $s->filebaocao = $nhom[0]->filebaocao;
                    $s->xacnhandecuong = $nhom[0]->xacnhandecuong;
                }
            }
        }
        $this->storeJson("config/lophocphan_lopdoan_{$nh->id}_{$nh->hocky}.json", $danhsachchitiet);

        $thoigianxacnhan = $this->handler->getThoiGianXacNhan();
        $this->storeJson("config/lophocphan_lopdoan_thoigian_{$nh->id}_{$nh->hocky}.json", $thoigianxacnhan);

        echo 'Cached String: lophocphan doan<br/>';
    }

    public function cacheLopSinhHoat()
    {
        $lopsh = $this->handler->getAllLopSinhHoat();
        $this->storeJson('config/lopsh.json', $lopsh);
        echo 'Cached String: Lop Sinh hoat<br/>';
    }

    public function cacheXuLyHocVu()
    {
        $xulyhocvu = $this->handler->getXuLyHocVu();
        $masvHc = [];

        foreach ($xulyhocvu as $xl) {
            $masvHc[] = [$xl->email, $xl->masv, $xl->type];
        }
        $this->storeJson('config/xulyhocvu.json', $masvHc);
        echo 'Cached String: xulyhocvu<br/>';
    }

    public function cacheHocPhiKhoaHeThong($req)
    {
        $nh = $this->getNhHienHanh();
        $khoahethong = $this->handler->getHocPhiKhoaHeThong($nh->id, $nh->hocky);
        $this->storeJson('config/hocphi_khoahethong.json', $khoahethong);
        echo 'Cached String: hocphi_khoahethong<br/>';
    }

    public function cacheHienHanh()
    {
        $namhh = $this->handler->getNamhocHienHanhFull();
        $this->storeJson('config/namhh.json', $namhh);
        echo 'Cached String: namhh<br/>';
    }

    public function cacheHienHanh2()
    {
        $namhh = $this->handler->getNamhocHienHanhFull();
        $this->storeJson('config/namhh2.json', $namhh);
        echo 'Cached String: namhh2-tuan<br/>';
    }

    public function cacheHienHanh3()
    {
        $hockyHienhanh = $this->handler->getNamHocHienHanhTableObjects();
        $this->storeJson('config/namhh3.json', $hockyHienhanh);
    }

    public function cacheOption()
    {
        $this->handler->cacheOptionData();
        echo 'Cached String: option<br/>';
    }

    public function cacheAllNamHoc()
    {
        $namhoc = $this->handler->getAllNamHoc();
        $this->storeJson('config/namhoc.json', $namhoc);
        echo 'Cached String: namhoc-all<br/>';
    }

    public function cacheSLSVLopHocPhan($req)
    {
        $nh = $this->getNhHienHanh();
        $nh->id = $req->id;
        $nh->hocky = $req->hocky;
        $slsvLhp = $this->handler->getSLSVLopHocPhan($nh->id, $nh->hocky);
        $this->storeJson('config/slsv_lhp.json', $slsvLhp);
        echo 'Cached String: lophocphan-SLSV<br/>';
    }

    public function cacheSVLopHocPhan()
    {
        echo 'Cached String: svlophocphan-SLSV<br/>';
    }

    public function cacheDiem($req)
    {
        for ($namhoc = 1; $namhoc <= 5; $namhoc++) {
            for ($hocky = 1; $hocky <= 2; $hocky++) {
                if (5 == $namhoc && 2 == $hocky) {
                    continue;
                }
                $data = $this->handler->getDiemByNamHocHocKy($namhoc, $hocky);
                $this->storeJson("diem/{$namhoc}_{$hocky}/diem_" . date('m-d-Y_hia') . '.json', $data);
            }
        }
        echo 'Cached String: DIEM<br/>';
    }

    public function cacheSVTungDangKy()
    {
        $slsvLhp = $this->handler->getSvTungDangKy();
        $this->storeJson('config/svtungdangky.json', $slsvLhp);
        echo 'Cached String: sv tungdangky<br/>';
    }

    public function cacheLichTrinh($req)
    {
        $nh = $this->getNhHienHanh();

        if (null != $req->id) {
            $nh->id = $req->id;
            $nh->hocky = $req->hocky;
        }
        $nguoiday = $this->handler->getLichTrinh($nh->id, $nh->hocky);
        $this->storeJson("config/lichtrinh_{$nh->id}_{$nh->hocky}.json", $nguoiday);
        echo "Cached String: LichTrinh {$nh->id}_{$nh->hocky}<br/>";
    }

    public function cacheSLSVLopHocPhan2($req)
    {
        $nh = $this->getNhHienHanh();

        if (null != $req->id) {
            $nh->id = $req->id;
            $nh->hocky = $req->hocky;
        }
        $slsvLhp = $this->handler->getSLSVLopHocPhan2($nh->id, $nh->hocky);
        $this->storeJson("config/slsv_lhp2_{$nh->id}_{$nh->hocky}.json", $slsvLhp);
    }

    public function cacheDsdkkhoiluong($req)
    {
        $nh = $this->getNhHienHanh();
        $nh->id = $req->id;
        $nh->hocky = $req->hocky;
        $dsdkkhoiluong = $this->handler->getDsDkKhoiLuong($nh->id, $nh->hocky);
        $this->storeJson("config/dsdkkhoiluong_{$nh->id}_{$nh->hocky}.json", $dsdkkhoiluong);
        echo "Cached String: dsdkkhoiluong_{$nh->id}_{$nh->hocky}<br/>";
    }

    public function cacheDsdanophocphi($req)
    {
        $nh = $this->getNhHienHanh();
        $nh->id = $req->id;
        $nh->hocky = $req->hocky;
        $dsdanophocphi = $this->handler->getDsDaNopHocPhi($nh->id, $nh->hocky);
        $this->storeJson("config/dsdanophocphi_{$nh->id}_{$nh->hocky}.json", $dsdanophocphi);
        echo "Cached String: dsdanophocphi_{$nh->id}_{$nh->hocky}<br/>";
    }

    public function show_backup()
    {
        return response()->json([
            'disk' => CacheHelper::PRIVATE_DISK,
        ]);
    }

    public function phanluong()
    {
        $content = <<<EOF
	<!--
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<div class="container">
<img src="https://cdn.vku-udn.edu.vn/dktc/dktc.png" width="60%" />

<h3>- Quý thầy cô tương tác hệ thống đào tạo, điểm danh vui lòng truy cập: <a href="https://daotao.vku.udn.vn/gv"><button class="btn btn-success">daotao.vku.udn.vn/gv</button></a></h3>
-->
<h3>- Sinh viên tương tác hệ thống đào tạo vui lòng truy cập: <a href="https://daotao.vku.udn.vn/sv"><button class="btn btn-primary">daotao.vku.udn.vn/sv</button></a></h3>

<div class="alert alert-primary" role="alert">
<center><h3>PHÂN LUỒNG ĐĂNG KÝ TÍN CHỈ HỌC KỲ TỚI</h3></center>
</div>


EOF;

        $phanluong2 = $this->handler->getPhanLuong();
        $content .= <<<EOF



<table class="table table-bordered">
	<tr>
		<th>Các lớp ngành/chuyên ngành đăng ký</th>
		<th>1. Thời gian đăng ký theo khóa</th>
		<th>2. Thời gian đăng ký toàn trường</th>
		<th>3. Thời gian hiệu chỉnh đăng ký</th>
		<th>Địa chỉ máy chủ được phân luồng</th>
	</tr>
EOF;

        foreach ($phanluong2 as $pl) {
            $createdAt = Carbon::parse($pl->thoigianbatdau);
            $createdEnd = Carbon::parse($pl->thoigianketthuc);
            $createdAt2 = Carbon::parse($pl->thoigiantoantruongbatdau);
            $createdEnd2 = Carbon::parse($pl->thoigiantoantruongketthuc);
            $createdAt3 = Carbon::parse($pl->thoigianhieuchinhbatdau);
            $createdEnd3 = Carbon::parse($pl->thoigianhieuchinhketthuc);
            $content .= <<<EOF
	<tr>
		<td>{$pl->ghichu}</td>
		<td
EOF;

            if ($createdAt->isToday()) {
                $content .= " style='background: #d9edf7' ";
            }
            $content .= '>';

            if ('' == $pl->thoigianbatdau) {
                $content .= 'Lớp đã được sắp xếp đăng ký tín chỉ';
            } else {
                $content .= <<<EOF
	
	Bắt đầu: &nbsp;{$createdAt->format('H:i d/m/y')}<br/>Kết thúc: {$createdEnd->format('H:i d/m/y')}
EOF;
            }
            $content .= '</td><td';

            if ($createdAt2->isToday()) {
                $content .= " style='background: #d9edf7' ";
            }
            $content .= <<<EOF
	
	>Bắt đầu: &nbsp;{$createdAt2->format('H:i d/m/y')}<br/>Kết thúc: {$createdEnd2->format('H:i d/m/y')}</td>
		<td
EOF;

            if ($createdAt3->isToday()) {
                $content .= " style='background: #d9edf7' ";
            }
            $content .= '>';

            if ('' == $pl->thoigianbatdau) {
                $content .= '';
            } else {
                $content .= <<<EOF
		Bắt đầu: &nbsp;{$createdAt3->format('H:i d/m/y')}<br/>Kết thúc: {$createdEnd3->format('H:i d/m/y')}
EOF;
            }
            $content .= <<<EOF
		</td>
		
		<td><a href="http://{$pl->server}">{$pl->server}</a></td>
	</tr>
EOF;
        }
        $content .= <<<EOF

</table>
</div>
EOF;

        return $content;
    }
}
