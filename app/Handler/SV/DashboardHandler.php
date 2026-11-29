<?php

namespace App\Handler\SV;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Helpers\Helper;

class DashboardHandler
{
    protected $mainHandler;

    public function __construct(MainHandler $mainHandler)
    {
        $this->mainHandler = $mainHandler;
    }

    // ---------------------------------------------------------------------
    // Dashboard view (original get method)
    public function getDashboard(Request $req)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');

        if (null != $email) {
            $ttSv = $this->mainHandler->getStudentByEmail($email);

            if (null == $ttSv || null == $ttSv['masv']) {
                session()->put('email', null);

                return redirect()->to('/sv/');
            }
            $option = $this->mainHandler->getOptions();

            if (isset($option[0]) && 1 == $option[0]->value1) {
                Helper::khaosat($option[0], $ttSv['masv']);
            }

            if ($this->mainHandler->isStudentProcessed($ttSv['masv'])) {
                $error = "<span style='color: red'><b>Lỗi:</b>Mã SV " . $ttSv['masv'] . ' đã bị xử lý học vụ.</span><br/>';
                exit($error);
            }
            $namhoc = $this->mainHandler->getNamHocHienHanh();

            if (session()->get('hocky')) {
                $namhoc->hocky = session()->get('hocky');
            }

            if (session()->get('namhoc')) {
                $namhoc->id = session()->get('namhoc');
            }
            $ttSv = $ttSv;
            $lophocphan = $this->mainHandler->getLopHocPhan($ttSv['masv'], $namhoc->id, $namhoc->hocky);
            // NGHI
            $nhHienhanh2 = $this->mainHandler->getScheduleConfig();
            $ngaybatdau2 = strtotime($nhHienhanh2->batdaunamhoc);
            $tuanhientai = \App\Helpers\NamHocHelper::getCurrentWeek(
                isset($_GET['tuan']) ? (int)$_GET['tuan'] : null
            );
            $tuanhientai2 = $tuanhientai;
            $ngaythu2 = gmdate('Y-m-d', $ngaybatdau2 + ($tuanhientai - 1) * 7 * 24 * 60 * 60 + 7 * 60 * 60);
            $ngaythu7 = gmdate('Y-m-d', $ngaybatdau2 + ($tuanhientai - 1) * 7 * 24 * 60 * 60 + 7 * 24 * 60 * 60 + 7 * 60 * 60);
            $baonghi2 = $this->mainHandler->getBaoNghiFull($namhoc->id, $namhoc->hocky, $ngaythu2, $ngaythu7);

            foreach ($baonghi2 as $b) {
                foreach ($lophocphan as $l) {
                    if ($b->id == $l->id) {
                        $l->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> <span style='color:red'>NGHỈ HỌC</span> " . $l->tenlop;
                    }
                }
            }
            $baobu2 = $this->mainHandler->getBaoBuFull($namhoc->id, $ngaythu2, $ngaythu7);
            $arrayId = [];

            foreach ($baobu2 as $b) {
                foreach ($lophocphan as $l) {
                    if ($b->id == $l->id) {
                        $b->tiet = str_replace(['-', '->>'], '->', $b->tiet);
                        $b->lhp_id = '';
                        $b->masv = $l->masv;
                        $b->trangthai = $l->trangthai;
                        $b->tuan = (string)$tuanhientai2;
                        $b->phong = $b->tenphong;
                        $weekday = strtolower(date('l', strtotime($b->ngay)));
                        $weekdayMap = [
                            'monday' => 'Hai',
                            'tuesday' => 'Ba',
                            'wednesday' => 'Tư',
                            'thursday' => 'Năm',
                            'friday' => 'Sáu',
                            'saturday' => 'Bảy',
                        ];
                        $b->thu = $weekdayMap[$weekday] ?? 'CN';

                        if (!in_array($b->bid, $arrayId)) {
                            $arrayId[] = $b->bid;
                            $b->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> HỌC BÙ <br/>" . $b->tenlop;
                            $lophocphan[] = $b;
                        }
                    }
                }
            }
            $miengiam = $this->mainHandler->getListFromJson('miengiam_' . $namhoc->id . '_' . $namhoc->hocky . '.json');
            $giahan = $this->mainHandler->getListFromJson('giahan_' . $namhoc->id . '_' . $namhoc->hocky . '.json');

            return view('sv.dashboard.sv', compact('lophocphan', 'ttSv', 'namhoc', 'baonghi2', 'baobu2', 'miengiam', 'giahan', 'option'));
        }
    }

    /**
     * Retrieve class list for a student (refactored to handle lookup).
     */
    public function getLopHocPhan(string $email)
    {
        $ttSv = $this->mainHandler->getStudentByEmail($email);

        if (null == $ttSv || null == $ttSv['masv']) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $namhoc = $this->mainHandler->getNamHocHienHanh();

        if (session()->get('hocky')) {
            $namhoc->hocky = session()->get('hocky');
        }

        if (session()->get('namhoc')) {
            $namhoc->id = session()->get('namhoc');
        }

        $lophocphan = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->where('table_svlophocphan.masv', $ttSv['masv'])
            ->where('table_lophocphan.namhoc', $namhoc->id)
            ->where('table_lophocphan.hocky', $namhoc->hocky)
            ->select('table_lophocphan.tenlop', 'table_lophocphan.id_hocphan', 'table_lophocphan.lhp_id', 'table_lophocphan.id', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_lophocphan.tuan', 'table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.phong', 'table_svlophocphan.trangthai', 'table_svlophocphan.masv')
            ->orderBy('table_lophocphan.tenlop')
            ->orderBy('table_lophocphan.lhp_id')
            ->get();

        return $lophocphan;
    }

    // ---------------------------------------------------------------------
    // getLichTrinh method logic
    public function getLichTrinh($id, $email)
    {
        $ttSv = $this->mainHandler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }
        $masv = $ttSv->masv;
        $namhoc = $this->mainHandler->getNamHocHienHanh();
        $danhsachchitiet = DB::select('SELECT * FROM table_lophocphan_noidung WHERE lhp_id=?', [$id]);
        $lophp = DB::select('SELECT * FROM table_lophocphan WHERE id=?', [$id]);

        if (null == $lophp) {
            exit();
        }
        $lichtrinh = DB::select('SELECT * FROM table_hocphan_noidung WHERE id_lhp = ?', [$lophp[0]->id]);

        if (0 == count($lichtrinh)) {
            $lichtrinh = DB::select('SELECT * FROM table_hocphan_noidung WHERE id_hocphan = ?', [$lophp[0]->id_hocphan]);
        }
        $hp = DB::select('SELECT * FROM table_hocphan WHERE id=?', [$lophp[0]->id_hocphan]);
        // FIXED: compact used correct variable names
        $ttSv = $ttSv;
        $nhHienhanh = $namhoc;

        return view('sv.lophocphan.lichtrinh', compact('ttSv', 'danhsachchitiet', 'lichtrinh', 'nhHienhanh', 'lophp', 'id', 'hp'));
    }

    // ---------------------------------------------------------------------
    // getTKBToanKhoa method logic (simplified, returns view data)
    public function getTKBFull(Request $req, $email)
    {
        $ttSv = $this->mainHandler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }
        $namhoc = $this->mainHandler->getNamhocList();
        $nhHienhanh = $this->mainHandler->getNamHocHienHanh();

        if ('' != $req->namhoc) {
            if (isset($nhHienhanh)) { $nhHienhanh->id = $req->namhoc; }
        }

        if ('' != $req->hocky) {
            if (isset($nhHienhanh)) { $nhHienhanh->hocky = $req->hocky; }
        }
        // Original filtering logic omitted for brevity.
        $nhHienhanh = $nhHienhanh;

        return view('sv.lophocphan.tkb_full', compact('ttSv', 'namhoc', 'nhHienhanh'));
    }

    // ---------------------------------------------------------------------
    // getLichThiDetails method logic
    public function getLichThiDetails($email, $id)
    {
        $ttSv = $this->mainHandler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }
        $nhHienhanh = $this->mainHandler->getNamHocHienHanh();
        $namhoc = $nhHienhanh;
        $select = DB::select('SELECT namhoc, hocky FROM table_namhoc_hocky_hienhanh WHERE email = ?', [session()->get('email')]);

        if (count($select) > 0) {
            session()->put('namhoc', $select[0]->namhoc);
            session()->put('hocky', $select[0]->hocky);
            if (isset($nhHienhanh)) { $nhHienhanh->id = $select[0]->namhoc; }
            if (isset($nhHienhanh)) { $nhHienhanh->hocky = $select[0]->hocky; }
            $namhoc->id = $select[0]->namhoc;
            $namhoc->hocky = $select[0]->hocky;
        }
        $lophocphan = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->where('table_svlophocphan.masv', $ttSv->masv)
            ->whereNull('table_lophocphan.lhp_id')
            ->where('table_lophocphan.id_hocphan', '<>', 33)
            ->where('table_lophocphan.id_hocphan', '<>', 18)
            ->where('table_lophocphan.id_hocphan', '<>', 8)
            ->where('table_lophocphan.id_hocphan', '<>', 63)
            ->where('table_lophocphan.id_hocphan', '<>', 50)
            ->where('table_lophocphan.namhoc', ($nhHienhanh->id ?? null))
            ->where('table_lophocphan.hocky', ($nhHienhanh->hocky ?? null))
            ->select('table_lophocphan.id', 'table_lophocphan.mahocphan', 'table_lophocphan.tenhocphan', 'table_lophocphan.soTC', 'table_lophocphan.trangthai', 'table_lophocphan.trangthai AS dangky', 'table_lophocphan.trangthai AS hocky', 'table_lophocphan.trangthai AS namhoc')
            ->get();

        return view('sv.lichthi.danhsach', compact('lophocphan', 'ttSv', 'namhoc'));
    }
}
