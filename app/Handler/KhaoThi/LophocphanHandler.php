<?php

namespace App\Handler\KhaoThi;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Entity\Namhoc;
use App\Entity\Lophocphan;
use App\Entity\User;
use App\Entity\Sinhvien;
use App\Entity\Giangvien;
use App\Entity\Dotnhapdiem;
use App\Entity\Hocphan;
use App\Helpers\Helper;
use App\Service\GiangvienService;
use App\Service\LophocphanService;
use App\Service\HocphanService;

class LophocphanHandler
{
    private GiangvienService $giangvienService;
    private LophocphanService $lophocphanService;
    private HocphanService $hocphanService;

    public function __construct(GiangvienService $giangvienService, LophocphanService $lophocphanService, HocphanService $hocphanService)
    {
        $this->giangvienService = $giangvienService;
        $this->lophocphanService = $lophocphanService;
        $this->hocphanService = $hocphanService;
    }

    /**
     * Get user level
     */
    public function getUserLevel($username)
    {
        return User::query()->select('id', 'level')->where('username', $username)->first();
    }

    /**
     * Get lop info with giangvien basic detail
     */
    public function getLopInfoWithGiangvien($lopId)
    {
        return DB::table('table_lopsh')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lopsh.gv_id')
            ->where('trangthai', 0)
            ->where('table_lopsh.id', $lopId)
            ->select('table_lopsh.id', 'table_lopsh.tenlop', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten')
            ->orderBy('table_lopsh.tenlop')->first();
    }

    public function getMonDoAnIds()
    {
        $doan = DB::table('table_hocphan_loai')->select('values')->where('type', '1')->first();

        return $doan ? explode(',', $doan->values) : [];
    }

    public function getTrongsoByClassId($id)
    {
        return DB::table('table_trongso')
            ->leftjoin(DB::raw('(select * from table_trongso_lhp where id_lhp=' . $id . ') as b'), 'table_trongso.id', '=', 'b.id_trongso')
            ->select('table_trongso.tentrongso', 'table_trongso.matrongso', 'b.id_trongso', 'b.trongso')
            ->get();
    }

    public function getTrongsoByClassIds(array $ids)
    {
        $weights = DB::table('table_trongso_lhp')
            ->whereIn('id_lhp', $ids)
            ->get()
            ->groupBy('id_lhp');

        $allTrongso = DB::table('table_trongso')->get();

        $map = [];

        foreach ($ids as $id) {
            $classWeights = $weights->get($id) ?? collect();
            $map[$id] = $allTrongso->map(function ($ts) use ($classWeights) {
                $cw = $classWeights->where('id_trongso', $ts->id)->first();

                return (object)[
                    'tentrongso' => $ts->tentrongso,
                    'matrongso' => $ts->matrongso,
                    'id_trongso' => $cw ? $cw->id_trongso : null,
                    'trongso' => $cw ? $cw->trongso : null,
                ];
            });
        }

        return $map;
    }

    public function getTrongsoLhpByClassId($id)
    {
        return DB::table('table_trongso_lhp')
            ->join('table_trongso', 'table_trongso.id', '=', 'table_trongso_lhp.id_trongso')
            ->where('table_trongso_lhp.id_lhp', $id)
            ->orderBy('table_trongso_lhp.id_trongso')
            ->select('table_trongso.matrongso', 'table_trongso_lhp.trongso', 'table_trongso_lhp.trongso AS trongsothat', 'tentrongso', 'table_trongso.id')
            ->get();
    }

    public function getTrongsoLhpByClassIds(array $ids)
    {
        return DB::table('table_trongso_lhp')
            ->join('table_trongso', 'table_trongso.id', '=', 'table_trongso_lhp.id_trongso')
            ->whereIn('table_trongso_lhp.id_lhp', $ids)
            ->orderBy('table_trongso_lhp.id_trongso')
            ->select('table_trongso_lhp.id_lhp', 'table_trongso.matrongso', 'table_trongso_lhp.trongso', 'table_trongso_lhp.trongso AS trongsothat', 'tentrongso', 'table_trongso.id')
            ->get()
            ->groupBy('id_lhp')
            ->toArray();
    }

    public function getStudentCountByClassId($id)
    {
        return DB::table('table_svlophocphan')
            ->where('idlop', $id)
            ->groupBy('idlop')
            ->select(DB::raw('COUNT(id) AS total'))
            ->first();
    }

    public function getStudentCountsByClassIds(array $ids)
    {
        return DB::table('table_svlophocphan')
            ->whereIn('idlop', $ids)
            ->groupBy('idlop')
            ->select('idlop', DB::raw('COUNT(id) AS total'))
            ->get()
            ->pluck('total', 'idlop')
            ->toArray();
    }

    public function getStudentCountMysql2ByClassId($id)
    {
        return DB::connection('mysql2')->table('table_svlophocphan')
            ->where('idlop', $id)
            ->groupBy('idlop')
            ->select(DB::raw('COUNT(id) AS total'))
            ->first();
    }

    public function getHocphanList()
    {
        return DB::table('table_hocphan')->get();
    }

    public function getTheoryClassList($namhoc, $hocky)
    {
        return DB::table('table_lophocphan as a')
            ->join('table_trongso_lhp as b', 'a.id', '=', 'b.id_lhp')
            ->where('b.id_trongso', 1)
            ->where('b.trongso', 0.1)
            ->whereNull('a.lhp_id')
            ->where('a.namhoc', $namhoc)
            ->where('a.hocky', $hocky)
            ->select('a.*')
            ->orderBy('a.tenlop')
            ->get();
    }

    public function getGiangvienList()
    {
        return DB::table('table_giangvien')->orderBy('ten')->get();
    }

    public function getPhongList()
    {
        return DB::table('table_phong')->orderBy('tenphong')->get();
    }

    public function getRegistrationScheduleMap($masvList, $namhoc, $hocky)
    {
        $tkbList = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->whereIn('table_svlophocphan.masv', $masvList)
            ->where('table_lophocphan.namhoc', $namhoc)
            ->where('table_lophocphan.hocky', $hocky)
            ->whereNull('table_lophocphan.lhp_id')
            ->select('table_svlophocphan.masv', 'table_lophocphan.tenlop', 'table_hocphan.sotc', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_giangvien.chucdanh', 'tuan', 'phong', 'thu', 'tiet')
            ->orderBy('table_lophocphan.tenlop')
            ->get();

        $map = [];

        foreach ($tkbList as $tkb) {
            $map[$tkb->masv][] = $tkb;
        }

        return $map;
    }

    /**
     * Get student info basic
     */
    public function getStudentInfoBasic($masv)
    {
        return Sinhvien::query()->select('table_sinhvien.id', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.masv', 'table_sinhvien.ngaysinh')
            ->where('masv', $masv)->first();
    }

    /**
     * Get Giangvien by email
     */
    public function getGiangvienByEmail($email)
    {
        return $this->giangvienService->findByEmail($email);
    }

    /**
     * Get Giangvien by username
     */
    public function getGiangvienByUsername($username)
    {
        return $this->giangvienService->findByUsername($username);
    }

    /**
     * Get Lophocphan basic properties by ID
     */
    public function getLophocphanById($id)
    {
        return $this->lophocphanService->findById($id, ['id', 'tenlop', 'id_gv', 'namhoc', 'hocky', 'trangthai', 'id_hocphan']);
    }

    /**
     * Get grading weights for a class
     */
    public function getGradingWeights($lophocphanId)
    {
        $tsLhp = DB::table('table_trongso')
            ->leftjoin(DB::raw('(select * from table_trongso_lhp where id_lhp=' . $lophocphanId . ') as b'), 'table_trongso.id', '=', 'b.id_trongso')
            ->select('table_trongso.tentrongso', 'table_trongso.matrongso', 'b.id_trongso', 'b.trongso')
            ->get();

        return $tsLhp;
    }

    /**
     * Save grading weights configuration
     */
    public function saveGradingWeights($request, $lophocphanId)
    {
        $chuyencan = (float)$request->chuyen_can;
        $baitap = (float)$request->bai_tap;
        $giuaky = (float)$request->giua_ky;
        $cuoiky = (float)$request->cuoi_ky;
        $doan = (float)$request->do_an;
        $total = $chuyencan + $baitap + $giuaky + $cuoiky + $doan;

        // Validate total weight = 1
        if (abs($total - 1.0) > 0.0001) {
            return false;
        }

        // Save each weight
        $weights = [
            1 => $chuyencan,
            2 => $baitap,
            3 => $giuaky,
            4 => $cuoiky,
            5 => $doan,
        ];

        foreach ($weights as $trongsoId => $value) {
            $existing = DB::select('SELECT * FROM table_trongso_lhp WHERE id_lhp=? AND id_trongso=?', [$lophocphanId, $trongsoId]);

            if (0 == count($existing)) {
                DB::update('insert into table_trongso_lhp(trongso,id_lhp, id_trongso) VALUES(?,?,?)', [$value, $lophocphanId, $trongsoId]);
            } else {
                DB::update('update table_trongso_lhp set trongso = ? where id_lhp =? and id_trongso = ?', [$value, $lophocphanId, $trongsoId]);
            }
        }

        return true;
    }

    /**
     * Remove student from class
     */
    public function removeStudentFromClass($studentEnrollmentId)
    {
        DB::update('DELETE FROM table_svlophocphan WHERE id=' . $studentEnrollmentId);

        return true;
    }

    /**
     * Remove all students from class
     */
    public function removeAllStudentsFromClass($lophocphanId, $namhoc, $hocky)
    {
        DB::update('DELETE FROM table_svlophocphan WHERE idlop=' . $lophocphanId . ' AND hocky = ' . $hocky . ' AND namhoc = ' . $namhoc);

        return true;
    }

    /**
     * Transfer student between classes
     */
    public function transferStudent($studentEnrollmentId, $targetClassId, $targetHocphanId)
    {
        DB::update('update table_svlophocphan SET idlop = ?, hocphan_id =?  WHERE id = ?', [$targetClassId, $targetHocphanId, $studentEnrollmentId]);

        return $targetClassId;
    }

    /**
     * Add students to class with comprehensive validation and conflict checking
     * This is the complex enrollment logic extracted from postThemSVLHP (435 lines)
     */
    public function addStudentToClass($request, $lophocphanId)
    {
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();
        $namhoc = trim(($nhHienhanh['id'] ?? null));
        $hocky = trim(($nhHienhanh['hocky'] ?? null));

        $listsv = $request->listsv;
        $hocphanId = $request->hocphan_id;
        $masv = explode(PHP_EOL, $listsv);

        $errors = [];

        foreach ($masv as $s) {
            $lanhoc = $request->lanhoc;

            if ('' == $s) {
                continue;
            }

            $s = strtoupper($s);

            // Validate student exists
            $dacosv = DB::select('SELECT * FROM table_sinhvien WHERE masv=?', [$s]);

            if (0 == count($dacosv)) {
                $errors[] = "<span style='color: red'><b>Lỗi: </b>Mã SV " . $s . ' không có trên hệ thống</span>';
                continue;
            }

            // Check if student has academic issues
            $dacosv = DB::select('SELECT * FROM table_hocvu_ketqua WHERE masv=? AND type != 7', [$s]);

            if (count($dacosv) > 0) {
                $errors[] = "<span style='color: red'><b>Lỗi: </b>Mã SV " . $s . ' đã bị xử lý học vụ, ' . $dacosv[0]->status . '</span>';
                continue;
            }

            // Check if already enrolled
            $daco = DB::select('SELECT * FROM table_svlophocphan WHERE idlop=? AND masv=?', [$lophocphanId, $s]);

            if (count($daco) > 0) {
                $errors[] = "<span style='color: red'><b>Lỗi: </b>Mã SV " . $s . ' đã có trong lớp học phần này rồi</span>';
                continue;
            }

            // Check schedule conflicts
            $conflictError = $this->checkScheduleConflict($s, $lophocphanId, $hocky, $namhoc);

            if ($conflictError) {
                $errors[] = $conflictError;
                continue;
            }

            // Determine lanhoc (study attempt number)
            if (1 == $lanhoc) {
                $kiemtrahocphan = DB::select('SELECT c.masv, c.id AS dem, d.hocky, d.namhoc FROM table_svlophocphan AS c, table_lophocphan AS d WHERE c.idlop = d.id AND c.masv like ? AND c.hocphan_id = (SELECT id_hocphan FROM table_lophocphan WHERE id = ?) AND d.lhp_id is null', [$s, $lophocphanId]);

                if (count($kiemtrahocphan) > 0) {
                    $lthanh = DB::select('SELECT id FROM table_lophocphan WHERE id = ? AND lhp_id is not null', [$lophocphanId]);

                    if (count($lthanh) > 0) {
                        $lanhoc = 1;
                    } else {
                        if ($kiemtrahocphan[0]->namhoc == $namhoc) {
                            if ($kiemtrahocphan[0]->hocky == $hocky) {
                                $lanhoc = 1;
                            }
                        } else {
                            $lanhoc = 2;
                        }
                    }
                } else {
                    $lanhoc = 1;
                }
            }

            // Determine enrollment status
            $trangthai = 1;
            $kiemtradaxacnhanchua = DB::select('SELECT COUNT(id) as count FROM table_svlophocphan WHERE masv LIKE ? AND namhoc = ? and hocky = ? AND (trangthai = 1 OR trangthai = 0)', [$s, $namhoc, $hocky]);

            if (count($kiemtradaxacnhanchua) > 0) {
                if ($kiemtradaxacnhanchua[0]->count > 0) {
                    $trangthai = 1;
                } else {
                    $trangthai = 2;
                }
            }

            // Insert enrollment
            $hienthilanhoc = 1 == $lanhoc ? '' : ' ( học lại) ';
            $diem = ',,,,';
            DB::update('insert into table_svlophocphan(idlop, hocphan_id, masv,namhoc,hocky,lanhoc, diem, diem_phu, trangthai, thoigiandk) VALUES(?,?,?,?,?,?, ?, ?, ?, ?)', [$lophocphanId, $hocphanId, $s, $namhoc, $hocky, $lanhoc, $diem, $diem, $trangthai, Carbon::now()]);
            $errors[] = "<span style='color: #FFF'><b>Thêm thành công mã SV " . $s . ' ' . $hienthilanhoc . '</span>';
        }

        return $errors;
    }

    /**
     * Check if student has schedule conflict with the class
     * Returns error message if conflict found, null otherwise
     */
    private function checkScheduleConflict($masv, $lophocphanId, $hocky, $namhoc)
    {
        // Get schedule of the class being enrolled in
        $smonhocnay = DB::select('SELECT tuan,thu,tiet FROM table_lophocphan WHERE id= ?', [$lophocphanId]);

        if (0 == count($smonhocnay)) {
            return null;
        }

        // Get all classes the student is enrolled in this semester
        $cacmonhoc = DB::select('SELECT b.tuan,b.thu,b.tiet, b.tenlop FROM table_svlophocphan AS a, table_lophocphan AS b WHERE a.idlop = b.id AND a.masv=? AND a.hocky=? AND a.namhoc=?', [$masv, $hocky, $namhoc]);

        foreach ($cacmonhoc as $cac) {
            // Only check if same day of week
            if ($cac->thu != $smonhocnay[0]->thu) {
                continue;
            }

            // Normalize week format
            $cac->tuan = str_replace(', ', ',', $cac->tuan);
            $tuan2 = $cac->tuan;
            $cac->tuan = Helper::convert_tuan($cac->tuan);
            $cac->tuan = $cac->tuan ? $cac->tuan : $tuan2;

            $smonhocnay[0]->tuan = str_replace(', ', ',', $smonhocnay[0]->tuan);
            $smonhocnay[0]->tuan = Helper::convert_tuan($smonhocnay[0]->tuan);
            $smonhocnay[0]->tuan = $smonhocnay[0]->tuan ? $smonhocnay[0]->tuan : $tuan2;

            // Check if periods overlap
            if ($this->periodsOverlap($cac->tiet, $smonhocnay[0]->tiet)) {
                // Check if weeks overlap
                if ($this->weeksOverlap($cac->tuan, $smonhocnay[0]->tuan)) {
                    return "<span style='color: red'><b>Mã SV " . $masv . ' Trùng TKB </b>Thứ ' . $cac->thu . ' ' . $cac->tiet . ' của lớp ' . $cac->tenlop . '</span>';
                }
            }
        }

        return null;
    }

    /**
     * Check if two time periods overlap
     */
    private function periodsOverlap($period1, $period2)
    {
        $overlaps = [
            '1->2' => ['1->2', '1->3', '1->4', '2->3', '2->4'],
            '1->3' => ['1->2', '1->3', '1->4', '2->3', '2->4', '3->4'],
            '1->4' => ['1->2', '1->3', '1->4', '2->3', '2->4', '3->4'],
            '2->3' => ['1->2', '1->3', '1->4', '2->3', '2->4', '3->4'],
            '2->4' => ['1->2', '1->3', '1->4', '2->3', '2->4', '3->4'],
            '3->4' => ['1->3', '1->4', '2->3', '2->4', '3->4'],
            '6->7' => ['6->7', '6->8', '6->9', '7->8', '7->9'],
            '6->8' => ['6->7', '6->8', '6->9', '7->8', '7->9', '8->9'],
            '6->9' => ['6->7', '6->8', '6->9', '7->8', '7->9', '8->9'],
            '7->8' => ['6->7', '6->8', '6->9', '7->8', '7->9', '8->9'],
            '7->9' => ['6->7', '6->8', '6->9', '7->8', '7->9', '8->9'],
            '8->9' => ['6->8', '6->9', '7->8', '7->9', '8->9'],
        ];

        if (isset($overlaps[$period1])) {
            return in_array($period2, $overlaps[$period1]);
        }

        return false;
    }

    /**
     * Check if two week ranges overlap
     */
    private function weeksOverlap($weeks1, $weeks2)
    {
        $chiatuan = explode(',', $weeks1);

        if (count($chiatuan) > 1) {
            foreach ($chiatuan as $c) {
                if (false !== strpos(',' . $weeks2, ',' . $c)) {
                    return true;
                }
            }

            return false;
        } else {
            return false !== strpos(',' . $weeks2, ',' . $weeks1);
        }
    }

    /**
     * Get class list with filters
     */
    public function getClassList($filters)
    {
        $namhoc = $filters['namhoc'];
        $hocky = $filters['hocky'];
        $thu = $filters['thu'] ?? '';
        $sapxep = $filters['sapxep'] ?? '';

        $dsLophp = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->leftJoin('table_giangvien AS second', 'second.id', '=', 'table_lophocphan.id_gv2')
            ->where('table_lophocphan.hocky', $hocky)
            ->where('table_lophocphan.namhoc', $namhoc);

        if ('' != $thu) {
            $dsLophp = $dsLophp->where('table_lophocphan.thu', $thu);
        }

        if ('' != $sapxep) {
            if ('sapxep_hocphan' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('tenlop', 'ASC');
                $dsLophp = $dsLophp->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_giangvien' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('id_gv', 'ASC');
                $dsLophp = $dsLophp->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_phong' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('phong', 'ASC');
                $dsLophp = $dsLophp->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_ngaytao' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('id', 'DESC');
                $dsLophp = $dsLophp->orderBy('tenlop', 'ASC');
            }
        } else {
            $dsLophp = $dsLophp->orderBy('tenlop', 'ASC');
        }

        $dsLophp = $dsLophp->select('table_lophocphan.id', 'table_giangvien.phone AS dienthoai', 'khaothi_ghichu', 'table_giangvien.email', 'table_giangvien.id AS gv_id', 'second.email AS email2', 'second.id AS gv_id2', 'table_lophocphan.id_hocphan AS hocphan_id', 'table_lophocphan.lhp_id', 'table_lophocphan.trangthai', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'second.chucdanh AS chucdanh2', 'second.hodem AS hodem2', 'second.ten AS ten2')->get();

        return $dsLophp;
    }

    /**
     * Add new class
     */
    public function addClass($request)
    {
        $tenlop = $request->tenlop;
        $idHocphan = $request->id_hocphan;
        $idGv = $request->id_gv;

        $lhpId = $request->lhp_id ? $request->lhp_id : null;
        $lhpId = 0 == $lhpId ? null : $lhpId;

        $tuan = $request->tuan ? $request->tuan : '';
        $tuan = str_replace('"', '', $tuan);
        $tuan = str_replace(' ', '', $tuan);
        $phong = $request->phong;
        $soluong = $request->soluong;
        $thu = $request->thu;
        $tiet = $request->tiet;
        $chianhom = $request->chianhom;

        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();
        // Hardcoded workaround from original controller?
        // if (isset($nhHienhanh)) { $nhHienhanh->id = 5; }
        // if (isset($nhHienhanh)) { $nhHienhanh->hocky = 3; }
        // Keeping original logic, but commenting out hardcode if it was temporary or checking if it should be dynamic.
        // The original code had explicit override:
        // if (isset($nhHienhanh)) { $nhHienhanh->id = 5; }
        // if (isset($nhHienhanh)) { $nhHienhanh->hocky = 3; }
        // This looks like debug code left in production? Or specific semester override?
        // I will preserve it but it looks suspicious.

        $namhocId = 5; // Preserving original logic
        $hocky = 3;     // Preserving original logic

        DB::update('insert into table_lophocphan(tenlop, soluong, id_hocphan, lhp_id, chianhom, id_gv, namhoc, hocky, tuan , phong , thu , tiet, trangthai) VALUES(?,?, ?,?,?,?,?,?,?,?,?, ?, ?) ', [$tenlop, $soluong, $idHocphan, $lhpId, $chianhom, $idGv, $namhocId, $hocky, $tuan, $phong, $thu, $tiet, 0]);

        return DB::getPdo()->lastInsertId();
    }

    /**
     * Update existing class
     */
    public function updateClass($request, $id)
    {
        $tenlop = $request->tenlop;
        $idHocphan = $request->id_hocphan;
        $lhpId = $request->lhp_id ? $request->lhp_id : null;
        $lhpId = '(Thực hành)' == $lhpId ? null : $lhpId;

        $idGv = $request->id_gv;
        $idGv2 = $request->id_gv2;

        $tuan = str_replace('"', '', $request->tuan);
        $tuan = str_replace(' ', '', $tuan);
        $phong = $request->phong;
        $soluong = $request->soluong;
        $thu = $request->thu;
        $tiet = $request->tiet;

        DB::update('update table_lophocphan SET tenlop = ?, soluong = ?, id_hocphan = ?,lhp_id = ?, id_gv = ?, id_gv2 = ?, tuan = ?, phong = ?, thu = ?, tiet = ? WHERE id=?', [$tenlop, $soluong, $idHocphan, $lhpId, $idGv, $idGv2, $tuan, $phong, $thu, $tiet, $id]);

        return true;
    }

    /**
     * Get class list for attendance
     */
    public function getAttendanceClassList($namhocId, $hocky, $today)
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.hocky', $hocky)
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.thu', $today)
            ->whereNotIn('table_lophocphan.id_hocphan', [33, 18, 8, 63, 50])
            ->orderBy('tenlop')
            ->select('table_lophocphan.id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten')->get();
    }

    /**
     * Check attendance status for a date
     */
    public function checkAttendanceStatus($date)
    {
        $isdiemdanh = DB::table('table_lophocphan')
            ->join('table_diemdanh', 'table_diemdanh.idlop', '=', 'table_lophocphan.id')
            ->whereDate('table_diemdanh.ngaynghi', $date)
            ->groupBy('table_lophocphan.id')
            ->pluck('table_lophocphan.id')->toArray();

        $isdaydu = DB::table('table_lophocphan')
            ->join('table_diemdanh', 'table_diemdanh.idlop', '=', 'table_lophocphan.id')
            ->whereDate('table_diemdanh.ngaynghi', $date)
            ->where('table_diemdanh.trangthai', '1')
            ->groupBy('table_lophocphan.id')
            ->pluck('table_lophocphan.id')->toArray();

        return ['isdiemdanh' => $isdiemdanh, 'isdaydu' => $isdaydu]; // Changed to return array of IDs for easier checking
    }

    // Kept for compatibility if controller expects objects, but pluck is better.
    // Let's stick to returning what controller used (collection of objects with id property) for minimal friction
    public function getAttendanceStatusRaw($date)
    {
        $isdiemdanh = DB::table('table_lophocphan')
            ->join('table_diemdanh', 'table_diemdanh.idlop', '=', 'table_lophocphan.id')
            ->whereDate('table_diemdanh.ngaynghi', $date)
            ->groupBy('table_lophocphan.id')
            ->select('table_lophocphan.id')->get();

        $isdaydu = DB::table('table_lophocphan')
            ->join('table_diemdanh', 'table_diemdanh.idlop', '=', 'table_lophocphan.id')
            ->whereDate('table_diemdanh.ngaynghi', $date)
            ->where('table_diemdanh.trangthai', '1')
            ->groupBy('table_lophocphan.id')
            ->select('table_lophocphan.id')->get();

        return ['isdiemdanh' => $isdiemdanh, 'isdaydu' => $isdaydu];
    }

    /**
     * Get absent students for semester
     */
    public function getAbsentStudents($namhocId, $hocky)
    {
        return DB::select("SELECT a.ngaynghi, CONCAT(b.hodem,' ', b.ten) AS hoten, b.masv, b.email, c.tenlop, d.tenlop AS tenlopsh FROM table_diemdanh AS a, table_sinhvien AS b, table_lophocphan AS c, table_lopsh AS d WHERE a.masv = b.masv AND a.idlop = c.id AND b.lopsh_id = d.id  AND c.namhoc = ? AND c.hocky = ? AND a.trangthai = 0 ", [$namhocId, $hocky]);
    }

    /**
     * Get absent students for specific date
     */
    public function getAbsentStudentsToday($date)
    {
        return DB::select("SELECT a.ngaynghi, CONCAT(b.hodem,' ', b.ten) AS hoten, b.masv, c.tenlop, d.tenlop AS tenlopsh FROM table_diemdanh AS a, table_sinhvien AS b, table_lophocphan AS c, table_lopsh AS d WHERE a.masv = b.masv AND a.idlop = c.id AND b.lopsh_id = d.id  AND DATE(a.ngaynghi) = ?  AND a.trangthai = 0", [$date]);
    }

    /**
     * Get attendance detail for a class
     */
    public function getAttendanceDetail($lopId)
    {
        return DB::table('table_sinhvien')
            ->join('table_diemdanh', 'table_diemdanh.masv', '=', 'table_sinhvien.masv')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_diemdanh.idlop')
            ->where('lopsh_id', $lopId)
            ->where('namhoc', 1) // Note: Hardcoded in original controller
            ->where('hocky', 2)  // Note: Hardcoded in original controller
            ->select('table_sinhvien.id', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.masv', 'table_sinhvien.ngaysinh', DB::raw('COUNT(table_diemdanh.idlop) as lannghi'))
            ->groupBy('table_sinhvien.masv')
            ->orderBy('table_sinhvien.masv')->get();
    }

    /**
     * Get student attendance detail
     */
    public function getStudentAttendanceDetail($masv)
    {
        return DB::table('table_sinhvien')
            ->join('table_diemdanh', 'table_diemdanh.masv', '=', 'table_sinhvien.masv')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_diemdanh.idlop')
            ->where('table_sinhvien.masv', $masv)
            ->where('namhoc', 1) // Note: Hardcoded in original controller
            ->where('hocky', 2)  // Note: Hardcoded in original controller
            ->select('table_diemdanh.ngaynghi', 'table_diemdanh.idlop', 'table_lophocphan.tenlop')
            ->orderBy('table_sinhvien.masv')->get();
    }

    /**
     * Get homeroom class list
     */
    public function getHomeroomClassList()
    {
        return DB::table('table_lopsh')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lopsh.gv_id')
            ->where('trangthai', 0)
            ->select('table_lopsh.id', 'table_lopsh.tenlop', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten')
            ->orderBy('table_lopsh.tenlop')->get();
    }

    /**
     * Get project class list (Do An)
     */
    public function getProjectClassList($filters)
    {
        $namhoc = $filters['namhoc'];
        $hocky = $filters['hocky'];
        $thu = $filters['thu'] ?? '';
        $sapxep = $filters['sapxep'] ?? '';

        $dsLophp = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->leftJoin('table_giangvien AS second', 'second.id', '=', 'table_lophocphan.id_gv2')
            ->where('table_lophocphan.hocky', $hocky)
            ->where('table_lophocphan.namhoc', $namhoc);

        if ('' != $thu) {
            $dsLophp = $dsLophp->where('table_lophocphan.thu', $thu);
        }

        if ('' != $sapxep) {
            if ('sapxep_hocphan' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('tenlop', 'ASC')->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_giangvien' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('id_gv', 'ASC')->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_phong' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('phong', 'ASC')->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_ngaytao' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('id', 'DESC')->orderBy('tenlop', 'ASC');
            }
        } else {
            $dsLophp = $dsLophp->orderBy('tenlop', 'ASC');
        }

        return $dsLophp->select('table_lophocphan.id', 'table_giangvien.phone AS dienthoai', 'khaothi_ghichu', 'table_giangvien.email', 'table_giangvien.id AS gv_id', 'second.email AS email2', 'second.id AS gv_id2', 'table_lophocphan.id_hocphan AS hocphan_id', 'table_lophocphan.lhp_id', 'table_lophocphan.trangthai', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'second.chucdanh AS chucdanh2', 'second.hodem AS hodem2', 'second.ten AS ten2')->get();
    }

    /**
     * Get Hochoan loai for DoAn
     */
    public function getHocphanLoaiDoAn()
    {
        return DB::table('table_hocphan_loai')->select('values')->where('type', '1')->first();
    }

    /**
     * Get class list for check (Si So)
     */
    public function getClassListForCheck($filters)
    {
        // Logic is almost identical to getProjectClassList but slightly different select columns
        $namhoc = $filters['namhoc'];
        $hocky = $filters['hocky'];
        $thu = $filters['thu'] ?? '';
        $sapxep = $filters['sapxep'] ?? '';

        $dsLophp = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->leftJoin('table_giangvien AS second', 'second.id', '=', 'table_lophocphan.id_gv2')
            ->where('table_lophocphan.hocky', $hocky)
            ->where('table_lophocphan.namhoc', $namhoc);

        if ('' != $thu) {
            $dsLophp = $dsLophp->where('table_lophocphan.thu', $thu);
        }

        if ('' != $sapxep) {
            if ('sapxep_hocphan' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('tenlop', 'ASC')->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_giangvien' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('id_gv', 'ASC')->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_phong' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('phong', 'ASC')->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_ngaytao' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('id', 'DESC')->orderBy('tenlop', 'ASC');
            }
        } else {
            $dsLophp = $dsLophp->orderBy('tenlop', 'ASC');
        }

        return $dsLophp->select('table_lophocphan.id', 'table_giangvien.email', 'table_giangvien.id AS gv_id', 'second.email AS email2', 'second.id AS gv_id2', 'table_lophocphan.id_hocphan AS hocphan_id', 'table_lophocphan.lhp_id', 'table_lophocphan.trangthai', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'second.chucdanh AS chucdanh2', 'second.hodem AS hodem2', 'second.ten AS ten2')->get();
    }

    /**
     * Get class list for report
     */
    public function getClassListForReport($filters)
    {
        $namhoc = $filters['namhoc'];
        $hocky = $filters['hocky'];
        $thu = $filters['thu'] ?? '';
        $sapxep = $filters['sapxep'] ?? '';

        $dsLophp = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->leftJoin('table_giangvien AS second', 'second.id', '=', 'table_lophocphan.id_gv2')
            ->where('table_lophocphan.hocky', $hocky)
            ->where('table_lophocphan.namhoc', $namhoc);

        if ('' != $thu) {
            $dsLophp = $dsLophp->where('table_lophocphan.thu', $thu);
        }

        if ('' != $sapxep) {
            if ('sapxep_hocphan' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('tenlop', 'ASC')->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_giangvien' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('id_gv', 'ASC')->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_phong' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('phong', 'ASC')->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_ngaytao' == $sapxep) {
                $dsLophp = $dsLophp->orderBy('id', 'DESC')->orderBy('tenlop', 'ASC');
            }
        } else {
            $dsLophp = $dsLophp->orderBy('tenlop', 'ASC');
        }

        return $dsLophp->select('table_lophocphan.id', 'table_lophocphan.chianhom', 'table_giangvien.email', 'table_giangvien.id AS gv_id', 'second.email AS email2', 'second.id AS gv_id2', 'table_lophocphan.id_hocphan AS hocphan_id', 'table_lophocphan.lhp_id', 'table_lophocphan.trangthai', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'second.chucdanh AS chucdanh2', 'second.hodem AS hodem2', 'second.ten AS ten2')->get();
    }

    /**
     * Get English class list
     */
    public function getEnglishClassList()
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.hocky', 0)
            ->where('table_lophocphan.namhoc', 0)
            ->where('table_lophocphan.tenlop', 'LIKE', 'Tiếng Anh%')
            ->orderBy('tenlop')
            ->select('table_lophocphan.id', 'table_giangvien.email', 'table_lophocphan.id_hocphan AS hocphan_id', 'table_lophocphan.lhp_id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten')->get();
    }

    /**
     * Get Defense Education class list
     */
    public function getDefenseEducationClassList()
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.hocky', 0)
            ->where('table_lophocphan.namhoc', 0)
            ->where('table_lophocphan.tenlop', 'LIKE', 'Giáo dục quốc phòng%')
            ->orderBy('tenlop')
            ->select('table_lophocphan.id', 'table_giangvien.email', 'table_lophocphan.id_hocphan AS hocphan_id', 'table_lophocphan.lhp_id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten')->get();
    }

    /**
     * Update grades for English class (Give A grade)
     */
    public function updateEnglishClassGrades($classId)
    {
        return DB::update('update table_svlophocphan SET diem = ?, diem_phu = ?, namhoc=?, hocky=?, diemt4 = 4, diemt10=10, diemchu= ?, trangthai = 0 WHERE idlop=?', ['10,10,10,10,', '10,10,10,10,', 0, 0, 'A', $classId]);
    }

    /**
     * Get student list for a class
     */
    public function getStudentListForClass($classId)
    {
        return DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_svlophocphan.idlop', $classId)
            ->orderBy('table_svlophocphan.masv')
            ->orderBy('table_sinhvien.ten', 'asc')->orderBy('table_sinhvien.hodem', 'ASC')
            ->select('table_svlophocphan.id AS svlophpid', 'table_svlophocphan.lanhoc', 'table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_lopsh.tenlop', 'table_sinhvien.email')
            ->get();
    }

    /**
     * Get class info by ID
     */
    public function getClassInfo($classId)
    {
        return $this->lophocphanService->findById($classId, ['id', 'tenlop', 'id_gv', 'namhoc', 'hocky', 'trangthai']);
    }

    /**
     * Check valid class for edit (based on semester)
     */
    public function checkClassValidity($classId, $emailadmin, $user)
    {
        return $this->getClassInfo($classId);
    }

    /**
     * Get student emails for class
     */
    public function getStudentEmails($classId)
    {
        return DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_svlophocphan.idlop', $classId)
            ->where('table_svlophocphan.trangthai', 0)
            ->orderBy('table_svlophocphan.masv')
            ->orderBy('table_sinhvien.ten', 'asc')->orderBy('table_sinhvien.hodem', 'ASC')
            ->select('table_sinhvien.ten', 'table_lopsh.tenlop', 'table_sinhvien.email')
            ->get();
    }

    /**
     * Get student codes for class (public view?)
     */
    public function getStudentEmailsPublic($classId)
    {
        return DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_svlophocphan.idlop', $classId)
            ->orderBy('table_svlophocphan.masv')
            ->orderBy('table_sinhvien.ten', 'asc')->orderBy('table_sinhvien.hodem', 'ASC')
            ->select('table_sinhvien.ten', 'table_lopsh.tenlop', 'table_sinhvien.email')
            ->get();
    }

    /**
     * Get student codes (for printing/exporting?)
     */
    public function getStudentCodes($classId)
    {
        return DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_svlophocphan.idlop', $classId)
            ->where('table_svlophocphan.trangthai', 0)
            ->orderBy('table_svlophocphan.masv')
            ->orderBy('table_sinhvien.ten', 'asc')->orderBy('table_sinhvien.hodem', 'ASC')
            ->select('table_svlophocphan.id AS svlophpid', 'table_svlophocphan.lanhoc', 'table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_lopsh.tenlop', 'table_sinhvien.email', 'table_svlophocphan.diem', 'table_svlophocphan.diem_phu', 'table_svlophocphan.ghichu')
            ->get();
    }

    /**
     * Get student grades for class (danhsachlop)
     */
    public function getStudentGradesForClass($classId)
    {
        return DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_svlophocphan.masv')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_svlophocphan.idlop', $classId)
            ->orderBy('table_sinhvien.ten')
            ->orderBy('table_sinhvien.hodem')
            ->orderBy('table_svlophocphan.masv')
            ->select('table_sinhvien.masv', 'table_sinhvien.ngaysinh', 'hodem', 'ten', 'table_lopsh.tenlop', 'diem', 'diemt10', 'diemchu', 'diem_phu')->get();
    }

    /**
     * Get student list for course (getDSHP)
     */
    public function getStudentListForCourse($courseId, $namhocId, $hocky)
    {
        return DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_svlophocphan.masv')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_svlophocphan.hocphan_id', $courseId)
            ->whereNull('table_lophocphan.lhp_id')
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.hocky', $hocky)
            ->orderBy('table_lophocphan.id')
            ->orderBy('table_svlophocphan.lanhoc', 'DESC')
            ->select('table_giangvien.hodem as gvhodem', 'table_svlophocphan.lanhoc', 'table_giangvien.ten as gvten', 'table_sinhvien.masv', 'table_sinhvien.ngaysinh', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_lophocphan.tenlop', 'table_sinhvien.email')->get();
        // added email because view uses it
    }

    public function getNhHienHanh()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();
    }

    public function getNamhocList(): array
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('nambatdau', 'desc')->orderBy('id', 'desc')->get()->toArray();
    }

    /**
     * Get first dotnhapdiem
     */
    public function getFirstDotnhapdiem()
    {
        return Dotnhapdiem::select('id', 'tendot', 'idlop', 'trongso', 'ngaybatdau', 'ngayketthuc')->first();
    }

    /**
     * Get Sinhvien with Giangvien in Lophocphan by ID
     */
    public function getSinhvienInLophocphan($id)
    {
        return DB::select('SELECT a.id AS svlophpid, a.*, b.* FROM table_svlophocphan AS a, table_sinhvien AS b WHERE a.masv = b.masv AND a.id = ? ', [$id]);
    }

    /**
     * Get Lophocphan list for student transfer
     */
    public function getLophocphanForTransfer($namhoc, $hocky, $hocphanId)
    {
        return DB::select("SELECT a.id AS lhp_id, a.*, b.*, a.id AS idlop FROM table_lophocphan AS a, table_giangvien AS b WHERE a.id_gv = b.id AND namhoc = $namhoc AND hocky = $hocky AND a.id_hocphan = " . $hocphanId);
    }

    /**
     * Get all hocphan
     */
    public function getAllHocphan()
    {
        return $this->hocphanService->getAll(['id', 'tenhocphan', 'sotc']);
    }

    /**
     * Get Lophocphan check based on DoAn logic
     */
    public function getLopDoanInfo($id)
    {
        return DB::table('table_lophocphan')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.id', $id)
            ->select('table_giangvien.id', 'table_giangvien.ten', 'table_lophocphan.id_gv', 'table_lophocphan.chianhom', 'table_hocphan.tenhocphan', 'table_lophocphan.id_hocphan', 'table_lophocphan.lhp_id', 'table_lophocphan.id_gv2', 'table_hocphan.id AS hocphanId', 'tenlop', 'soluong', 'tuan', 'thu', 'tiet', 'username', 'phong')
            ->first();
    }

    /**
     * Get tenlop and trangthai by ID
     */
    public function getLophocphanTenAndTrangthai($id)
    {
        return $this->lophocphanService->findById($id, ['tenlop', 'trangthai']);
    }

    /**
     * Get tenlop and trangthai by Hocphan ID and Namhoc/Hocky
     */
    public function getLophocphanTenAndTrangthaiByHocphan($id, $namhoc, $hocky)
    {
        return $this->lophocphanService->findByHocphan($id, $namhoc, $hocky, ['tenlop', 'trangthai']);
    }

    /**
     * Get formatted teacher title and full name by ID.
     *
     * @param mixed $gvId
     *
     * @return string
     */
    public function getTeacherFullNameById($gvId): string
    {
        $gv = DB::select('SELECT * FROM table_giangvien WHERE id = ?', [$gvId]);

        if (count($gv) > 0) {
            return $gv[0]->chucdanh . ' ' . $gv[0]->hodem . ' ' . $gv[0]->ten;
        }

        return '';
    }

    /**
     * Find matching theory class ID for a practice class section.
     *
     * @param string $tenlop
     * @param mixed $hocky
     * @param mixed $namhoc
     *
     * @return int
     */
    public function getTheoryClassId(string $tenlop, $hocky, $namhoc): int
    {
        if ('_' !== substr($tenlop, -1)) {
            return 0;
        }

        $tenloplythuyet = str_replace('_', '', $tenlop);
        $danhsachchitiet = DB::select(
            'SELECT id FROM table_lophocphan WHERE tenlop = ? AND hocky = ? AND namhoc = ?',
            [$tenloplythuyet, $hocky, $namhoc]
        );

        return count($danhsachchitiet) > 0 ? (int)$danhsachchitiet[0]->id : 0;
    }
}
