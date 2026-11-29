<?php

namespace App\Handler\Admin;

use App\Handler\BaseHandler;
use Illuminate\Support\Facades\DB;
use App\Service\GiangvienService;
use App\DTO\Admin\Survey\ViecLamStatsDTO;

class KhaosatHandler extends BaseHandler
{
    private GiangvienService $giangvienService;

    public function __construct(GiangvienService $giangvienService)
    {
        $this->giangvienService = $giangvienService;
    }

    /**
     * Get active survey (shared across 4+ methods)
     */
    public function getActiveSurvey()
    {
        return DB::table('table_khaosat')->select('table_khaosat.*')->where('status', 1)->get();
    }

    /**
     * Check if student already registered for survey
     */
    public function hasExistingSurveyRegistration(int $dotId, int $hpId, string $masv): bool
    {
        $existing = DB::table('table_khaosat_chitiet')
            ->where('masv', $masv)
            ->where('hp_id', $hpId)
            ->where('dot_id', $dotId)
            ->count();

        return $existing > 0;
    }

    /**
     * Register student for survey (fixed: raw INSERT → query builder)
     */
    public function registerSurvey(int $dotId, int $hpId, string $masv): void
    {
        DB::table('table_khaosat_chitiet')->insert([
            'dot_id' => $dotId,
            'hp_id' => $hpId,
            'masv' => $masv,
            'ngaydangky' => now(),
        ]);
    }

    /**
     * Enable survey status
     */
    public function enableSurveyStatus(int $hpId, int $dotId): void
    {
        DB::table('table_khaosat_chitiet')
            ->where('hp_id', $hpId)
            ->where('dot_id', $dotId)
            ->update(['trangthai' => 1]);
    }

    /**
     * Remove student from survey (fixed: raw DELETE → query builder)
     */
    public function removeSurveyRegistration(int $hpId, string $masv, int $dotId): void
    {
        DB::table('table_khaosat_chitiet')
            ->where('hp_id', $hpId)
            ->where('masv', $masv)
            ->where('dot_id', $dotId)
            ->delete();
    }

    /**
     * Get survey statistics grouped by subject (parameterized - fixed SQL injection)
     */
    public function getThongKeHocGhep()
    {
        return DB::table('table_khaosat_chitiet AS a')
            ->join('table_hocphan AS b', 'a.hp_id', '=', 'b.id')
            ->join('table_khaosat AS c', 'a.dot_id', '=', 'c.id')
            ->where('c.loaikhaosat', 'LIKE', 'Học ghép')
            ->select('a.hp_id', 'a.dot_id', 'b.tenhocphan', DB::raw('COUNT(*) AS dem'))
            ->groupBy('a.hp_id', 'a.dot_id', 'b.tenhocphan')
            ->orderByDesc('dem')
            ->get();
    }

    /**
     * Build Thong Ke Hoc Ghep Data with prefetching.
     */
    public function buildThongKeHocGhepData($nhHienhanh)
    {
        $thongke = $this->getThongKeHocGhep();

        foreach ($thongke as $item) {
            $caclopdangco = DB::select('SELECT * FROM table_lophocphan WHERE id_hocphan = ? AND namhoc = ? AND hocky = ? ', [$item->hp_id, $nhHienhanh['id'] ?? null, $nhHienhanh['hocky'] ?? null]);

            foreach ($caclopdangco as $co) {
                $soluong = DB::select('SELECT COUNT(id) AS count FROM table_svlophocphan WHERE idlop = ?', [$co->id]);
                $co->count = $soluong[0]->count;
            }
            $item->caclopdangco = $caclopdangco;

            $dssinhvien = DB::select('SELECT a.*, b.* FROM table_khaosat_chitiet AS a, table_sinhvien AS b WHERE a.masv = b.masv AND a.hp_id=? AND a.dot_id=?', [$item->hp_id, 2]);
            $item->dssinhvien = $dssinhvien;

            // Re-assign emails specifically to top level item so we can pull all unique emails from $thongke easily.
            // In the view, they looped through $thongke and then pulled $d->email, wait!
            // In the view at line 76: foreach($thongke as $d) { $email_tv .= $d->email . ", "; }
            // $thongke object originally doesn't have an `email` property! This was probably a bug in their view Modal email list!
            // But if it expected email, we can generate it here:
            // Since there's a modal that iterates over $thongke to build an email string. Let's just collect emails to $item->emails.
            $emails = [];

            foreach ($dssinhvien as $sv) {
                if (!empty($sv->email)) {
                    $emails[] = $sv->email;
                }
            }
            $item->email = implode(', ', $emails);
        }

        return $thongke;
    }

    /**
     * Get detailed survey stats by subject (parameterized - fixed SQL injection)
     */
    public function getThongKeHocGhepChiTiet(int $hocphanId)
    {
        return DB::table('table_khaosat_chitiet AS a')
            ->join('table_hocphan AS b', 'a.hp_id', '=', 'b.id')
            ->join('table_khaosat AS c', 'a.dot_id', '=', 'c.id')
            ->join('table_sinhvien AS d', 'a.masv', '=', 'd.masv')
            ->where('c.loaikhaosat', 'LIKE', 'Học ghép')
            ->where('b.id', $hocphanId)
            ->select('a.ngaydangky', 'a.hp_id', 'a.dot_id', 'b.tenhocphan', 'a.masv', 'd.hodem', 'd.ten', 'd.email')
            ->orderBy('a.ngaydangky')
            ->get();
    }

    /**
     * Get Thong Ke Chi Tiet Lop Hoc Phan Data
     */
    public function getThongKeChiTietLopHocPhanData(int $idlop, $dsLophp, $ttGv)
    {
        $thongke = DB::select('SELECT * FROM khaosat_traloi WHERE idlop = ?', [$idlop]);
        $thongkesv = DB::select('SELECT COUNT(*) AS count FROM table_svlophocphan WHERE trangthai = 0 AND idlop = ?', [$idlop]);

        $ds_lophp_gv = [];

        if (!empty($dsLophp)) {
            $gv_id = ('' != session()->get('emailkhaothi')) ? $dsLophp[0]->gv_id : $ttGv->id;
            $ds_lophp_gv = DB::select('SELECT a.* from table_khaosat_lophocphan AS a, table_lophocphan AS b WHERE a.idlop = b.id AND id_gv = ? AND b.namhoc = ? AND b.hocky = ?', [$gv_id, $dsLophp[0]->namhoc, $dsLophp[0]->hocky]);
        }

        return [
            'thongke' => $thongke,
            'thongkesv' => $thongkesv,
            'ds_lophp_gv' => $ds_lophp_gv,
        ];
    }

    /**
     * Get survey statistics for opening classes (fixed SQL injection)
     */
    public function getThongKeMoLop(int $dotId)
    {
        $thongke = DB::table('table_khaosat_chitiet AS a')
            ->join('table_hocphan AS b', 'a.hp_id', '=', 'b.id')
            ->where('a.dot_id', $dotId)
            ->select('a.hp_id', 'a.dot_id', 'b.tenhocphan', DB::raw('COUNT(*) AS dem'))
            ->groupBy('a.hp_id', 'a.dot_id', 'b.tenhocphan')
            ->orderByDesc('dem')
            ->get();

        $allDetails = DB::table('table_khaosat_chitiet AS a')
            ->join('table_sinhvien AS b', 'a.masv', '=', 'b.masv')
            ->where('a.dot_id', $dotId)
            ->select('a.hp_id', 'a.trangthai', 'b.email')
            ->get();

        $detailsByHpId = [];

        foreach ($allDetails as $d) {
            $detailsByHpId[$d->hp_id][] = $d;
        }

        foreach ($thongke as $t) {
            $details = $detailsByHpId[$t->hp_id] ?? [];

            $t->trangthai = count($details) > 0 ? $details[0]->trangthai : null;
            $t->has_details = count($details) > 0;

            $email_tv = '';

            foreach ($details as $d) {
                if (null != $d->email) {
                    $email_tv .= $d->email . ',';
                }
            }
            $t->email_tv = $email_tv;
        }

        return $thongke;
    }

    /**
     * Get Thong Ke Hoc Ghep Chi Tiet with eager loaded data
     */
    public function buildHocGhepChiTietData(int $hocphanId, $nhHienhanh)
    {
        $thongke = $this->getThongKeHocGhepChiTiet($hocphanId);

        foreach ($thongke as $item) {
            $diemt4 = DB::select('SELECT diemt4 FROM table_svlophocphan WHERE masv = ? AND hocphan_id = ? AND lanhoc=1', [$item->masv, $item->hp_id]);
            $item->diemt4 = count($diemt4) > 0 ? $diemt4[0]->diemt4 : null;

            $kiemtratinhtrang = DB::select('SELECT b.tenlop, b.id,b.lhp_id FROM table_svlophocphan AS a, table_lophocphan AS b WHERE a.idlop = b.id AND a.masv = ? AND a.lanhoc = 2 AND a.hocphan_id = ? AND a.namhoc = ? AND a.hocky = ? ', [$item->masv, $item->hp_id, $nhHienhanh['id'] ?? null, $nhHienhanh['hocky'] ?? null]);
            $item->kiemtratinhtrang = $kiemtratinhtrang;

            $item->lophocphan2 = DB::table('table_lophocphan')
                ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
                ->where('table_svlophocphan.masv', $item->masv)
                ->where('table_lophocphan.namhoc', $nhHienhanh['id'] ?? null)
                ->where('table_lophocphan.hocky', $nhHienhanh['hocky'] ?? null)
                ->select('table_lophocphan.tenlop', 'table_lophocphan.tuan', 'table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.phong')
                ->get();

            $item->caclopdangco = [];
            $item->kiemtratinhtrang_lopthuchanh = [];
            $item->checkthuchanh = [];

            if (0 == count($kiemtratinhtrang)) {
                // No classes
                $caclopdangco = DB::select('SELECT id, tenlop, tuan, thu, tiet,phong FROM table_lophocphan WHERE id_hocphan = ? AND namhoc = ? AND hocky = ? ', [$item->hp_id, $nhHienhanh['id'] ?? null, $nhHienhanh['hocky'] ?? null]);

                foreach ($caclopdangco as $co) {
                    $soluong = DB::select('SELECT COUNT(id) AS count FROM table_svlophocphan WHERE idlop = ?', [$co->id]);
                    $co->count = $soluong[0]->count;
                }
                $item->caclopdangco = $caclopdangco;
            } else {
                $kiemtratinhtrang_lopthuchanh = DB::select('SELECT b.tenlop, b.id,b.lhp_id FROM table_svlophocphan AS a, table_lophocphan AS b WHERE a.idlop = b.id AND a.masv = ? AND a.lanhoc = 2 AND b.lhp_id = ? AND a.namhoc = ? AND a.hocky = ? ', [$item->masv, $kiemtratinhtrang[0]->id, $nhHienhanh['id'] ?? null, $nhHienhanh['hocky'] ?? null]);

                if (count($kiemtratinhtrang_lopthuchanh) > 0) {
                    $soluong = DB::select('SELECT COUNT(id) AS count FROM table_svlophocphan WHERE idlop = ?', [$kiemtratinhtrang_lopthuchanh[0]->lhp_id]);
                    $kiemtratinhtrang_lopthuchanh[0]->count = $soluong[0]->count;
                } else {
                    $checkthuchanh = DB::select('SELECT id, tenlop, thu, tiet FROM table_lophocphan WHERE lhp_id = ? AND namhoc = ? AND hocky = ? ', [$kiemtratinhtrang[0]->id, $nhHienhanh['id'] ?? null, $nhHienhanh['hocky'] ?? null]);

                    foreach ($checkthuchanh as $co) {
                        $soluong2 = DB::select('SELECT COUNT(id) AS count FROM table_svlophocphan WHERE idlop = ?', [$co->id]);
                        $co->count = $soluong2[0]->count;
                    }
                    $item->checkthuchanh = $checkthuchanh;
                }
                $item->kiemtratinhtrang_lopthuchanh = $kiemtratinhtrang_lopthuchanh;
            }
        }

        return $thongke;
    }

    /**
     * Get course exclusion lists (consolidated from 6× duplicate calls)
     */
    public function getExclusionLists(): array
    {
        $gdtc = DB::table('table_hocphan_loai')->select('values')->where('type', '2')->first();
        $gdtcValues = explode(',', $gdtc->values);
        $doan = DB::table('table_hocphan_loai')->select('values')->where('type', '1')->first();
        $doanValues = explode(',', $doan->values);

        return compact('gdtcValues', 'doanValues');
    }

    /**
     * Build class list query with standard exclusions (consolidated from 6× duplicated queries)
     */
    public function buildClassListQuery(array|object $nhHienHanh, array $gdtcValues, array $doanValues, ?int $gvId = null, ?int $lhpId = null, bool $includeHocphan = false): \Illuminate\Database\Query\Builder
    {
        $query = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->leftJoin('table_giangvien AS second', 'second.id', '=', 'table_lophocphan.id_gv2')
            ->whereNotIn('table_lophocphan.id_hocphan', $gdtcValues)
            ->whereNotIn('table_lophocphan.id_hocphan', $doanValues)
            ->where('table_lophocphan.id_hocphan', '<>', 166)
            ->where('table_lophocphan.id_hocphan', '<>', 167);

        if ($includeHocphan) {
            $query->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
                ->where('table_hocphan.soTC', '<>', 0)
                ->whereNull('table_lophocphan.lhp_id');
        }

        if (null !== $gvId) {
            $query->where('table_lophocphan.id_gv', $gvId);
        }

        if (null !== $lhpId) {
            $query->where('table_lophocphan.id', $lhpId);
        } else {
            $hocky = is_array($nhHienHanh) ? ($nhHienHanh['hocky'] ?? null) : ($nhHienHanh->hocky ?? null);
            $id = is_array($nhHienHanh) ? ($nhHienHanh['id'] ?? null) : ($nhHienHanh->id ?? null);
            $query->where('table_lophocphan.hocky', $hocky)
                ->where('table_lophocphan.namhoc', $id);
        }

        return $query;
    }

    /** Standard select fields for class queries */
    public const CLASS_SELECT_FIELDS = [
        'table_lophocphan.id',
        'table_giangvien.phongban_id',
        'table_lophocphan.khaothi_ghichu',
        'table_lophocphan.chianhom',
        'table_giangvien.email',
        'table_giangvien.id AS gv_id',
        'second.email AS email2',
        'second.id AS gv_id2',
        'table_lophocphan.id_hocphan AS hocphan_id',
        'table_lophocphan.lhp_id',
        'table_lophocphan.trangthai',
        'tenlop',
        'soluong',
        'tuan',
        'phong',
        'thu',
        'tiet',
        'table_lophocphan.ghichu',
        'table_giangvien.chucdanh',
        'table_giangvien.phone AS dienthoai',
        'table_giangvien.hodem',
        'table_giangvien.ten',
        'second.chucdanh AS chucdanh2',
        'second.hodem AS hodem2',
        'second.ten AS ten2',
    ];

    public const CLASS_SELECT_FIELDS_SLIM = [
        'table_lophocphan.id',
        'table_lophocphan.namhoc',
        'table_lophocphan.hocky',
        'table_lophocphan.chianhom',
        'table_giangvien.email',
        'table_giangvien.id AS gv_id',
        'second.email AS email2',
        'second.id AS gv_id2',
        'table_lophocphan.id_hocphan AS hocphan_id',
        'table_lophocphan.lhp_id',
        'table_lophocphan.trangthai',
        'tenlop',
        'soluong',
        'tuan',
        'phong',
        'thu',
        'tiet',
        'table_lophocphan.ghichu',
        'table_giangvien.chucdanh',
        'table_giangvien.hodem',
        'table_giangvien.ten',
        'second.chucdanh AS chucdanh2',
        'second.hodem AS hodem2',
        'second.ten AS ten2',
    ];

    /**
     * Get distinct student MASVs who answered survey for a class (parameterized - fixed SQL injection)
     */
    public function getSurveyRespondents(int $classId): array
    {
        return DB::table('khaosat_traloi')
            ->where('idlop', $classId)
            ->distinct()
            ->pluck('masv')
            ->toArray();
    }

    /**
     * Get detailed survey respondents for a class including time (added for Admin detailed view)
     */
    public function getDetailedSurveyRespondents(int $classId)
    {
        // Use group by to avoid duplicate records if a student submitted multiple times, getting the latest submission time.
        return DB::table('khaosat_traloi AS a')
            ->join('table_sinhvien AS b', 'a.masv', '=', 'b.masv')
            ->where('a.idlop', $classId)
            ->select('a.masv', 'b.hodem', 'b.ten', DB::raw('MAX(a.created_at) as created_at'))
            ->groupBy('a.masv', 'b.hodem', 'b.ten')
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * Get survey answers for specific students in a class (parameterized - fixed SQL injection)
     */
    public function getSurveyAnswers(array $masvList, int $classId)
    {
        if (empty($masvList)) {
            return collect();
        }

        return DB::table('khaosat_traloi')
            ->whereIn('masv', $masvList)
            ->where('idlop', $classId)
            ->get();
    }

    /**
     * Get student count in a class (parameterized - fixed SQL injection)
     */
    public function getStudentCount(int $classId): int
    {
        return DB::table('table_svlophocphan')
            ->where('trangthai', 0)
            ->where('idlop', $classId)
            ->count();
    }

    /**
     * Calculate survey statistics (consolidated from 4× duplicated logic)
     * Returns: ['countsv', 'diemtotal', 'diemtb2', 'trungbinh', 'tluan'] or null if no responses
     */
    public function calculateSurveyStats(int $classId, bool $includeTrungbinh = true, bool $includeTuluan = false): ?array
    {
        $respondents = $this->getSurveyRespondents($classId);

        if (empty($respondents)) {
            return null;
        }

        $answers = $this->getSurveyAnswers($respondents, $classId);

        if ($answers->isEmpty()) {
            return null;
        }

        $diemtongtatca = 0;
        $countsv = 0;
        $trungbinh = array_fill(0, 17, 0);
        $masv = [];
        $tluan = [];

        foreach ($answers as $t) {
            if (in_array($t->masv, $masv)) {
                continue;
            }
            $masv[] = $t->masv;
            $countsv++;

            $diem = explode(',', $t->traloi);

            if ($includeTuluan && isset($t->tuluan)) {
                $tluan[] = $t->tuluan;
            }

            if ($includeTrungbinh && count($diem) > 1) {
                for ($i = 0; $i < min(17, count($diem)); $i++) {
                    $trungbinh[$i] += $diem[$i];
                }
            }

            $count = count($diem);
            $diemtb = array_sum($diem);

            if ($count > 0) {
                $diemtongtatca += $diemtb / $count;
            }
        }

        if (0 === $countsv) {
            return null;
        }

        $diemtotal = $diemtongtatca / $countsv;
        $diemtb2 = 0;

        if ($includeTrungbinh) {
            for ($i = 0; $i < 17; $i++) {
                $diemtb2 += $trungbinh[$i] / $countsv;
            }
        }

        return compact('countsv', 'diemtotal', 'diemtb2', 'trungbinh', 'tluan');
    }

    /**
     * Get GV survey scores for a semester (parameterized - fixed SQL injection)
     */
    public function getGvSurveyScores(int $gvId, int $namhoc, int $hocky)
    {
        return DB::table('table_khaosat_lophocphan AS a')
            ->join('table_lophocphan AS b', 'a.idlop', '=', 'b.id')
            ->where('b.id_gv', $gvId)
            ->where('b.namhoc', $namhoc)
            ->where('b.hocky', $hocky)
            ->get();
    }

    /**
     * Upsert survey result for a class (fixed: raw INSERT/UPDATE → query builder)
     */
    public function upsertSurveyResult(int $classId, string $soluong, float $tile, float $diemtb): void
    {
        $existing = DB::table('table_khaosat_lophocphan')->where('idlop', $classId)->count();

        if (0 === $existing) {
            DB::table('table_khaosat_lophocphan')->insert([
                'idlop' => $classId,
                'soluong' => $soluong,
                'tile' => $tile,
                'diemtrungbinh' => $diemtb,
            ]);
        } else {
            DB::table('table_khaosat_lophocphan')
                ->where('idlop', $classId)
                ->update([
                    'soluong' => $soluong,
                    'tile' => $tile,
                    'diemtrungbinh' => $diemtb,
                ]);
        }
    }

    /**
     * Get class student list for survey export (parameterized - fixed SQL injection)
     */
    public function getSurveyExportData(int $hpId, int $dotId)
    {
        return DB::table('table_khaosat_chitiet AS a')
            ->join('table_hocphan AS b', 'a.hp_id', '=', 'b.id')
            ->join('table_khaosat AS c', 'a.dot_id', '=', 'c.id')
            ->join('table_sinhvien AS d', 'a.masv', '=', 'd.masv')
            ->join('table_lopsh AS e', 'd.lopsh_id', '=', 'e.id')
            ->where('c.id', $dotId)
            ->where('b.id', $hpId)
            ->where('a.dot_id', $dotId)
            ->select('a.ngaydangky', 'a.hp_id', 'a.dot_id', 'b.tenhocphan', 'a.masv', 'd.dienthoai', 'd.ngaysinh', 'd.hodem', 'd.ten', 'd.email AS demail', 'e.*')
            ->orderBy('a.ngaydangky')
            ->get();
    }

    /**
     * Get MASV list for a survey subject (parameterized)
     */
    public function getMasvList(int $hpId, int $dotId)
    {
        return DB::table('table_khaosat_chitiet AS a')
            ->join('table_hocphan AS b', 'a.hp_id', '=', 'b.id')
            ->join('table_khaosat AS c', 'a.dot_id', '=', 'c.id')
            ->join('table_sinhvien AS d', 'a.masv', '=', 'd.masv')
            ->where('c.id', $dotId)
            ->where('b.id', $hpId)
            ->select('a.ngaydangky', 'a.hp_id', 'a.dot_id', 'b.tenhocphan', 'a.masv', 'd.hodem', 'd.ten', 'd.email')
            ->orderBy('a.ngaydangky')
            ->get();
    }

    /**
     * Get survey results for hoc phan satisfaction (fixed SQL injection)
     */
    public function getKhaoSatHocPhanByLevel(int $level, ?string $subquery = null)
    {
        $query = DB::table('table_khaosat_hocphan AS a')
            ->join('table_hocphan AS b', 'a.hocphan_id', '=', 'b.id')
            ->where('a.level', $level);

        if ($subquery) {
            $query->whereIn('a.hocphan_id', function ($q) use ($subquery) {
                $q->select('hocphan_id')
                    ->from('table_svlophocphan')
                    ->where('masv', $subquery)
                    ->whereNotIn('hocphan_id', [33, 18, 8, 63, 50, 11, 166, 167]);
            });

            return $query->select(DB::raw('COUNT(a.hocphan_id) AS count'), 'a.*', 'b.tenhocphan')
                ->groupBy('a.hocphan_id')
                ->get();
        }

        return $query->select('a.*', 'b.tenhocphan')->get();
    }

    /**
     * Get hocphan list for a student program (parameterized)
     */
    public function getHocPhanByMasv(string $masv)
    {
        return DB::table('table_svlophocphan AS a')
            ->join('table_hocphan AS b', 'a.hocphan_id', '=', 'b.id')
            ->where('a.masv', $masv)
            ->whereNotIn('a.hocphan_id', [33, 18, 8, 63, 50, 11, 166, 167])
            ->select('a.hocphan_id', 'b.tenhocphan')
            ->distinct()
            ->get();
    }

    /**
     * Get survey for job market
     */
    public function getViecLamStats(ViecLamStatsDTO $dto)
    {
        return DB::select('SELECT * FROM table_khaosat_vieclam WHERE namhoc = 4 AND hocky = 2 AND coviec = ?', [$dto->coviec]);
    }

    /**
     * Get student schedule for finding time slots (used in getTimThoiGian)
     */
    public function getStudentTimeSlots(string $masv, int $namhocId, int $hocky)
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->leftJoin('table_phong', 'table_phong.tenphong', '=', 'table_lophocphan.phong')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.hocky', $hocky)
            ->select('table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.phong')
            ->get();
    }

    /**
     * Get survey overview stats (soluong, tongsinhvien, tonglop)
     */
    public function getSurveyOverviewStats(): array
    {
        $soluong = DB::table('table_khaosat_hocphan')->distinct()->count('masv');

        // This query structure is preserved from controller but optimized to avoid string-subquery issue if possible
        // Original: "SELECT DISTINCT (masv) FROM table_sinhvien WHERE masv NOT IN ('SELECT masv FROM table_hocvu_ketqua') AND lopsh_id != 0"
        // It seems the original intention was a subquery.
        $tongsinhvien = DB::table('table_sinhvien')
            ->whereNotIn('masv', function ($q) {
                $q->select('masv')->from('table_hocvu_ketqua');
            })
            ->where('lopsh_id', '!=', 0)
            ->distinct()
            ->count('masv');

        $tonglop = DB::table('table_lopsh')->where('id', '!=', 0)->count();

        return compact('soluong', 'tongsinhvien', 'tonglop');
    }

    /**
     * Get detailed survey stats for a module
     */
    public function getSurveyDetailStats($hocphanId): array
    {
        $tenlop = DB::table('table_hocphan')->where('id', $hocphanId)->value('tenhocphan');
        $ids = DB::table('table_khaosat_hocphan')->where('hocphan_id', $hocphanId)->distinct()->pluck('id')->toArray();

        $levels = [0, 1, 2]; // khongcan, can, ratcan
        $results = [];

        foreach ($levels as $level) {
            $results[$level] = DB::table('table_khaosat_hocphan AS a')
                ->join('table_sinhvien AS b', 'a.masv', '=', 'b.masv')
                ->where('a.hocphan_id', $hocphanId)
                ->where('a.level', $level)
                ->whereIn('a.id', $ids)
                ->select('a.*', 'b.hodem', 'b.ten')
                ->get();
        }

        return [
            'tenlop' => $tenlop,
            'khongcan' => $results[0],
            'can' => $results[1],
            'ratcan' => $results[2],
        ];
    }

    /**
     * Get current semester preference for GV
     */
    public function getCurrentSemesterForGV($email)
    {
        return DB::table('table_namhoc_hocky_hienhanh')
            ->select('namhoc', 'hocky')
            ->where('email', $email)
            ->first();
    }

    /**
     * Get current week number based on academic year start
     */
    public function getCurrentWeek(): int
    {
        return \App\Helpers\NamHocHelper::getCurrentWeek();
    }

    /**
     * Get admin context (academic years + current year).
     */
    public function getAdminContext()
    {
        $namhoc = \App\Entity\Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)->get()->toArray();
        $nhHienhanh = \App\Entity\Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)->first();

        return [
            'namhoc' => $namhoc,
            'nhHienhanh' => $nhHienhanh ? $nhHienhanh->toArray() : [],
        ];
    }

    /**
     * Apply session overrides for academic year/semester.
     */
    public function applySessionOverrides(&$nhHienhanh, $req = null)
    {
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

        if ($req && isset($req->namhoc) && '' != $req->namhoc) {
            if (isset($nhHienhanh)) {
                $nhHienhanh['id'] = $req->namhoc;
            }
        }

        if ($req && isset($req->hocky) && '' != $req->hocky) {
            if (isset($nhHienhanh)) {
                $nhHienhanh['hocky'] = $req->hocky;
            }
        }
    }

    /**
     * Get teacher by email.
     */
    public function getTeacherByEmail($email, $fields = ['id', 'hodem', 'ten'])
    {
        if (empty($email)) {
            return null;
        }

        return $this->giangvienService->findByEmail($email, $fields);
    }

    /**
     * Get student by email.
     */
    public function getStudentByEmail($email)
    {
        return \App\Entity\Sinhvien::query()->select('id', 'hodem', 'ten', 'masv')->where('email', $email)->first();
    }

    /**
     * Get current academic year.
     */
    public function getCurrentAcademicYear()
    {
        $nh = \App\Entity\Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)->first();

        return $nh ?? null;
    }

    /**
     * Get data for getTimThoiGian.
     */
    public function findTimeThoiGian($id)
    {
        $khaosat = $this->getActiveSurvey();
        $thongke = $this->getMasvList($id, $khaosat[0]->id);
        $namhoc = $this->getCurrentAcademicYear();
        $hoc = [];

        foreach ($thongke as $k) {
            $lophocphan = $this->getStudentTimeSlots($k->masv, $namhoc['id'], $namhoc['hocky']);

            foreach ($lophocphan as $lhp) {
                $key = $lhp->thu . '_' . $lhp->tiet;

                if (!in_array($key, $hoc)) {
                    $hoc[] = $key;
                }
            }
        }
        sort($hoc);

        return $hoc;
    }

    /**
     * Get survey results map for a list of class IDs
     */
    public function getKhaoSatResultsMap(array $classIds): array
    {
        if (empty($classIds)) {
            return [];
        }

        $results = DB::table('table_khaosat_lophocphan')
            ->whereIn('idlop', $classIds)
            ->get();

        $map = [];

        foreach ($results as $r) {
            $map[$r->idlop] = $r;
        }

        return $map;
    }

    /**
     * Get survey questions by type/module (added for KhaosatController)
     */
    public function getCauhoikhaosat()
    {
        return \App\Entity\CauhoiKhaosat::query()->select('id', 'loai', 'cauhoi', 'namhoc', 'hocky', 'trangthai', 'mau_id')->get()->toArray();
    }

    /**
     * Get module, subject, and teacher info for survey (added for KhaosatController)
     */
    public function getLopHocPhanKhaoSat($idLhp)
    {
        $lhp = \App\Entity\Lophocphan::query()->select('tenlop', 'id_hocphan', 'id_gv', 'namhoc', 'hocky')->where('id', $idLhp)->first();
        $mahocphan = null;
        $gv = null;

        if ($lhp) {
            $mahocphan = \App\Entity\Hocphan::query()->select('mahocphan')->where('id', $lhp->id_hocphan)->first();
            $gv = \App\Entity\Giangvien::query()->select('id', 'hodem', 'ten', 'chucdanh')->where('id', $lhp->id_gv)->first();
        }

        return [
            'lhp' => $lhp,
            'mahocphan' => $mahocphan,
            'gv' => $gv,
        ];
    }

    /**
     * Save student answers to the survey (added for KhaosatController)
     */
    public function saveTraloiKhaosat($data)
    {
        $mauphieu = new \App\Entity\TraloiKhaosat();
        $mauphieu->traloi = $data['traloi'];
        $mauphieu->tuluan = $data['tuluan'];
        $mauphieu->masv = $data['masv'];
        $mauphieu->idlop = $data['idlop'];
        $mauphieu->id_gv = $data['id_gv'];
        $mauphieu->namhoc = $data['namhoc'];
        $mauphieu->hocky = $data['hocky'];
        $mauphieu->save();

        return $mauphieu;
    }

    /**
     * Get all active and inactive survey forms (added for KhaosatController)
     */
    public function getDsMauKhaosat()
    {
        return DB::table('khaosat_mau')
            ->join('table_namhoc_hocky', 'table_namhoc_hocky.id', '=', 'khaosat_mau.namhoc')
            ->where('khaosat_mau.trangthai', '!=', 2)
            ->select('khaosat_mau.id', 'tenmau', 'nambatdau', 'namketthuc', 'khaosat_mau.hocky', 'khaosat_mau.trangthai')->get();
    }

    /**
     * Get Giang vien by username
     */
    public function getGiangVienByUsername($username)
    {
        return \App\Entity\Giangvien::query()->select('id', 'hodem', 'ten')->where('username', $username)->first();
    }

    /**
     * Mark student as having completed survey for a class
     */
    public function markSvDanhGia(string $masv, int $idlop): void
    {
        DB::table('table_svlophocphan')
            ->where('masv', $masv)
            ->where('idlop', $idlop)
            ->update(['is_danhgia' => 1]);
    }

    /**
     * Create a new Mau Khao Sat record.
     */
    public function createMauKhaoSat(array $data): void
    {
        DB::table('khaosat_mau')->insert([
            'tenmau' => $data['tenmau'],
            'namhoc' => $data['namhoc'],
            'hocky' => $data['hocky'],
            'trangthai' => 1,
        ]);
    }

    /**
     * Soft-delete a Mau Khao Sat record (set trangthai = 2).
     */
    public function softDeleteMauKhaoSat(int $id): void
    {
        DB::table('khaosat_mau')->where('id', $id)->update(['trangthai' => 2]);
    }

    /**
     * Get data for Thong Ke Mo Lop 2
     */
    public function getThongKeMoLop2Data()
    {
        $sql = 'SELECT id, tenhocphan FROM table_hocphan WHERE trangthai = 0';
        $thongke = DB::select($sql);
        $hocvu = DB::select('select masv from table_sinhvien where (type = 2 OR type = 5 OR type = 4 OR type = 6) and table_sinhvien.lopsh_id !=0');
        $array_hocvu = '';

        foreach ($hocvu as $h) {
            $array_hocvu .= "'" . $h->masv . "',";
        }

        if (',' == substr($array_hocvu, -1)) {
            $array_hocvu = substr($array_hocvu, 0, -1);
        }

        foreach ($thongke as $t) {
            $queryChitiet = 'SELECT COUNT(masv),diem, masv, diemchu, diemt10 FROM table_svlophocphan WHERE hocphan_id = ' . $t->id . " AND (diemchu = 'F' OR diemchu = 'D') AND masv NOT IN (SELECT masv FROM table_svlophocphan WHERE hocphan_id = " . $t->id . ' AND lanhoc = 2)';

            if ('' != $array_hocvu) {
                $queryChitiet .= ' AND masv NOT IN(' . $array_hocvu . ')';
            }
            $queryChitiet .= ' GROUP by masv ORDER BY diemchu DESC, masv DESC';

            $chitiet = DB::select($queryChitiet);

            $hoclan2 = DB::select('SELECT COUNT(masv),diem, masv, diemchu, diemt10 FROM table_svlophocphan WHERE hocphan_id = ' . $t->id . " AND (diemchu = 'A' OR diemchu = 'B'  OR diemchu = 'C') AND lanhoc = 2 GROUP by masv ORDER BY diemchu DESC, masv DESC");
            $ii = 0;

            foreach ($chitiet as $c) {
                foreach ($hoclan2 as $hl) {
                    if ($hl->masv == $c->masv) {
                        unset($chitiet[$ii]);
                        break;
                    }
                }
                $ii++;
            }

            $d = [];
            $f = [];

            foreach ($chitiet as $c) {
                if (',,,,' != $c->diem && 'D' == $c->diemchu) {
                    $d[] = $c->masv;
                }

                if (',,,,' != $c->diem && 'F' == $c->diemchu) {
                    $f[] = $c->masv;
                }
            }

            $t->chitiet = $chitiet;
            $t->d_array = $d;
            $t->f_array = $f;
        }

        return $thongke;
    }

    /**
     * Find teacher record by ID.
     *
     * @param int $gvId
     *
     * @return object|null
     */
    public function getTeacherById(int $gvId): ?object
    {
        return DB::table('table_giangvien')->where('id', $gvId)->first();
    }
}
