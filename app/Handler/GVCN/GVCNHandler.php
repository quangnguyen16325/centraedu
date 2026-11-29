<?php

namespace App\Handler\GVCN;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Helpers\CacheHelper;
use App\Entity\Namhoc;
use App\Entity\Hocvu;
use App\Entity\SVlophocphan;
use App\Entity\Lopsinhhoat;
use App\Entity\User;
use App\Service\NamhocService;
use App\Service\SinhvienService;
use App\Service\GiangvienService;
use App\DTO\GV\HomeroomFilterDTO;

class GVCNHandler
{
    private NamhocService $namhocService;
    private SinhvienService $sinhvienService;
    private GiangvienService $giangvienService;

    public function __construct(NamhocService $namhocService, SinhvienService $sinhvienService, GiangvienService $giangvienService)
    {
        $this->namhocService = $namhocService;
        $this->sinhvienService = $sinhvienService;
        $this->giangvienService = $giangvienService;
    }
    // ── Common Helpers ──

    public function getNhHienHanh()
    {
        return $this->namhocService->getCurrentTerm();
    }

    public function getNamhocList(): array
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->orderBy('nambatdau', 'desc')
            ->orderBy('id', 'desc')
            ->get()->toArray();
    }

    public function getGvByEmail(?string $email)
    {
        return $this->giangvienService->findByEmail($email);
    }

    // ── Class Access Verification ──

    /**
     * Check if a teacher owns the given class. Returns list of class IDs for the teacher.
     */
    public function getClassIdsForGv(int $gvId): array
    {
        return DB::table('table_lopsh')
            ->where('gv_id', $gvId)
            ->pluck('id')
            ->toArray();
    }

    /**
     * Verify teacher has access to the class. Returns the class or null.
     */
    public function verifyClassAccess(int $classId, ?int $gvId, bool $isAdmin = false, bool $isCtsv = false, bool $isPhutrach = false): ?object
    {
        $lopsh = Lopsinhhoat::query()->select('id', 'tenlop', 'ghichu', 'gv_id')
            ->where('id', $classId)->first();

        if (null == $lopsh) {
            if ($isAdmin) {
                return Lopsinhhoat::query()->select('id', 'tenlop', 'ghichu', 'gv_id')
                    ->where('id', $classId)->first();
            }

            return null;
        }

        if (null != $gvId) {
            $classIds = $this->getClassIdsForGv($gvId);

            if (!in_array($lopsh->id, $classIds)) {
                if (!$isCtsv && !$isPhutrach) {
                    return null; // Not authorized
                }
            }
        }

        return $lopsh;
    }

    // ── Student List Queries ──

    /**
     * Get students in a homeroom class with attendance info.
     * Used by getDSSVLSH, getDSSVLSHCovid, getDSSVLSHCovidExcel.
     */
    public function getStudentsByClass(int $classId)
    {
        return DB::table('table_sinhvien')
            ->where('table_sinhvien.lopsh_id', $classId)
            ->leftjoin('table_diemdanh', 'table_diemdanh.masv', '=', 'table_sinhvien.masv')
            ->leftjoin('table_sinhvien_chitiet', 'table_sinhvien_chitiet.masv', '=', 'table_sinhvien.masv')
            ->groupBy('table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten')
            ->orderByRaw('table_sinhvien.ten ASC, table_diemdanh.ngaynghi, table_sinhvien.hodem ASC, table_sinhvien.masv ASC')
            ->select(
                'table_sinhvien.id',
                'table_sinhvien.ghichu',
                'table_sinhvien_chitiet.dienthoai',
                'table_sinhvien_chitiet.dienthoaigiadinh',
                'table_sinhvien.masv',
                'table_sinhvien.email',
                'table_sinhvien.hodem',
                'table_sinhvien.ten'
            )
            ->get();
    }

    /**
     * Get students for NoHP view.
     */
    public function getStudentsByClassNoHP(int $classId)
    {
        return DB::table('table_sinhvien')
            ->where('table_sinhvien.lopsh_id', $classId)
            ->leftjoin('table_sinhvien_chitiet', 'table_sinhvien_chitiet.masv', '=', 'table_sinhvien.masv')
            ->leftjoin('table_diemdanh', 'table_diemdanh.masv', '=', 'table_sinhvien.masv')
            ->groupBy('table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten')
            ->orderByRaw('table_sinhvien.ten ASC, table_diemdanh.ngaynghi, table_sinhvien.hodem ASC, table_sinhvien.masv ASC')
            ->select(
                'table_sinhvien.id',
                'table_sinhvien.ghichu',
                'table_sinhvien_chitiet.dienthoai',
                'table_sinhvien_chitiet.dienthoaigiadinh',
                'table_sinhvien.masv',
                'table_sinhvien.email',
                'table_sinhvien.hodem',
                'table_sinhvien.ten'
            )
            ->get();
    }

    // COVID Students (Removed)

    // ── Class Data Helpers ──

    public function getKhoiluongByClass(HomeroomFilterDTO $dto): array
    {
        $all = CacheHelper::getList('config/dsdkkhoiluong_' . $dto->namhoc . '_' . $dto->hocky . '.json');

        return array_values(array_filter($all, fn ($ds) => isset($ds->cid) && $ds->cid == $dto->classId));
    }

    public function getHocphiByClass(HomeroomFilterDTO $dto): array
    {
        $all = CacheHelper::getList('config/dsdanophocphi_' . $dto->namhoc . '_' . $dto->hocky . '.json');

        return array_values(array_filter($all, fn ($ds) => isset($ds->cid) && $ds->cid == $dto->classId));
    }

    // ── Class Meeting ──

    public function getHopLopData(?int $gvId, HomeroomFilterDTO $dto, bool $isAdmin = false)
    {
        if ($isAdmin) {
            return DB::select(
                'SELECT * FROM table_lophocphan WHERE namhoc =? AND hocky =? AND id_hocphan = (SELECT `values` FROM table_hocphan_loai WHERE type = 3)',
                [$dto->namhoc, $dto->hocky]
            );
        }

        return DB::select(
            'SELECT * FROM table_lophocphan WHERE id_gv = ? AND namhoc =? AND hocky =? AND id_hocphan = (SELECT `values` FROM table_hocphan_loai WHERE type = 3)',
            [$gvId, $dto->namhoc, $dto->hocky]
        );
    }

    public function getGvPreference(string $email)
    {
        return DB::select(
            'SELECT a.namhoc, a.hocky, b.batdau, b.ketthuc, b.nambatdau, b.namketthuc FROM table_namhoc_hocky_hienhanh AS a, table_namhoc_hocky AS b WHERE a.namhoc = b.id AND a.hocky = b.hocky AND a.email = ?',
            [$email]
        );
    }

    // COVID Operations (Removed)

    // ── Grades ──

    public function getStudentGrades(string $masv): array
    {
        $doan = DB::table('table_hocphan_loai')->select('values')->where('type', '1')->first();
        $doanIds = explode(',', $doan->values);

        $gdtc = DB::table('table_hocphan_loai')->select('values')->where('type', '2')->first();
        $gdtcIds = explode(',', $gdtc->values);

        $diem = DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.hocky', '<>', 0)
            ->where('table_lophocphan.namhoc', '<>', 0)
            ->whereNull('table_lophocphan.lhp_id')
            ->whereNotIn('table_lophocphan.id_hocphan', $gdtcIds)
            ->orderBy('table_lophocphan.namhoc')
            ->orderBy('table_lophocphan.hocky')
            ->select(
                'table_lophocphan.namhoc',
                'table_lophocphan.hocky',
                'table_svlophocphan.isdanhgia',
                'table_lophocphan.trangthai AS ltrangthai',
                'table_svlophocphan.masv',
                'table_lophocphan.lhp_id',
                'table_lophocphan.id_hocphan AS hocphan_id',
                'table_hocphan.tenhocphan',
                'table_hocphan.sotc',
                'table_svlophocphan.idlop',
                'table_svlophocphan.lanhoc',
                'table_svlophocphan.diem',
                'table_svlophocphan.diem_phu',
                'table_svlophocphan.diemt10',
                'table_svlophocphan.diemt4',
                'table_svlophocphan.diemchu',
                'table_lophocphan.khaothi_sokhop'
            )
            ->get();

        $diemdoan = DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.hocky', '<>', 0)
            ->where('table_lophocphan.namhoc', '<>', 0)
            ->whereNotNull('table_lophocphan.lhp_id')
            ->whereIn('table_lophocphan.id_hocphan', $doanIds)
            ->orderBy('table_lophocphan.namhoc')
            ->orderBy('table_lophocphan.hocky')
            ->select(
                'table_lophocphan.namhoc',
                'table_lophocphan.hocky',
                'table_svlophocphan.isdanhgia',
                'table_lophocphan.trangthai AS ltrangthai',
                'table_svlophocphan.masv',
                'table_lophocphan.lhp_id',
                'table_lophocphan.id_hocphan AS hocphan_id',
                'table_hocphan.tenhocphan',
                'table_hocphan.sotc',
                'table_svlophocphan.idlop',
                'table_svlophocphan.lanhoc',
                'table_svlophocphan.diem',
                'table_svlophocphan.diem_phu',
                'table_svlophocphan.diemt10',
                'table_svlophocphan.diemt4',
                'table_svlophocphan.diemchu',
                'table_lophocphan.khaothi_sokhop'
            )
            ->get();

        $diem = $diem->merge($diemdoan);

        $diemkhac = DB::table('table_svlophocphan')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_svlophocphan.hocphan_id')
            ->join('table_lophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.ID')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_svlophocphan.hocky', 0)
            ->where('table_svlophocphan.namhoc', 0)
            ->orderBy('table_svlophocphan.namhoc')
            ->orderBy('table_svlophocphan.hocky')
            ->select(
                'table_lophocphan.lhp_id',
                'table_lophocphan.id_hocphan AS hocphan_id',
                'table_svlophocphan.diem_phu',
                'table_hocphan.tenhocphan',
                'table_hocphan.sotc',
                'table_svlophocphan.idlop',
                'table_svlophocphan.lanhoc',
                'table_svlophocphan.diem',
                'table_svlophocphan.diemt10',
                'table_svlophocphan.diemt4',
                'table_svlophocphan.diemchu',
                'table_svlophocphan.namhoc',
                'table_svlophocphan.hocky',
                'table_svlophocphan.masv'
            )
            ->get();

        $hocvu = Hocvu::query()->select('masv', 'namhoc', 'hocky', 'sotcDK', 'soTCMoi', 'diemTB4', 'diemTB10', 'diemHB', 'soTCTLhocki', 'diemTL4', 'diemTL10', 'soTCTL', 'xeploai')
            ->where('masv', $masv)
            ->orderBy('namhoc')->orderBy('hocky')
            ->get()->toArray();

        return compact('diem', 'diemkhac', 'hocvu');
    }

    // ── NoHP Data ──

    public function getNoHPKhoiluong(HomeroomFilterDTO $dto)
    {
        return DB::select(
            'SELECT SUM(d.soTC) AS sotc, a.masv, a.trangthai FROM table_svlophocphan AS a, table_sinhvien AS b, table_lopsh AS c, table_hocphan AS d, table_lophocphan AS e
            WHERE a.namhoc=? AND a.hocky=? AND a.masv = b.masv AND b.lopsh_id = c.id AND d.id = a.hocphan_id AND c.id=? AND e.lhp_id is null AND a.idlop = e.id 
            GROUP BY masv 
            HAVING a.trangthai <> 2',
            [$dto->namhoc, $dto->hocky, $dto->classId]
        );
    }

    public function getNoHPHocphi(HomeroomFilterDTO $dto)
    {
        return DB::select(
            'SELECT SUM(d.soTC), a.masv, a.trangthai FROM table_hocphi AS a, table_sinhvien AS b, table_lopsh AS c, table_hocphan AS d
            WHERE a.namhoc=? AND a.hocky=? AND a.masv = b.masv AND b.lopsh_id = c.id AND d.id = a.hocphan_id AND c.id=?
            GROUP BY masv 
            HAVING a.trangthai = 0',
            [$dto->namhoc, $dto->hocky, $dto->classId]
        );
    }

    public function getNoHPMiengiam(HomeroomFilterDTO $dto)
    {
        return DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->join('table_hocphi_miengiam', 'table_hocphi_miengiam.masv', '=', 'table_sinhvien.masv')
            ->leftjoin('table_hocphi', 'table_hocphi.masv', '=', 'table_svlophocphan.masv')
            ->where('table_sinhvien.lopsh_id', $dto->classId)
            ->where('table_hocphi_miengiam.namhoc', $dto->namhoc)
            ->where('table_hocphi_miengiam.hocky', $dto->hocky)
            ->orderBy('table_svlophocphan.masv')
            ->select('table_svlophocphan.masv')
            ->distinct('masv')
            ->get();
    }

    // ── All Students Data ──

    public function getAllStudents(HomeroomFilterDTO $dto)
    {
        return DB::select('SELECT DISTINCT(a.masv), b.hodem, b.ten, b.email FROM table_svlophocphan AS a, table_sinhvien AS b WHERE a.masv = b.masv AND a.hocky =' . $dto->hocky . ' AND a.namhoc = ' . $dto->namhoc);
    }

    public function getExemptStudents(HomeroomFilterDTO $dto)
    {
        return DB::select('SELECT masv FROM table_hocphi_miengiam WHERE namhoc=? AND hocky=? AND mien = 100', [$dto->namhoc, $dto->hocky]);
    }

    public function getExtendedStudents(HomeroomFilterDTO $dto)
    {
        return DB::select('SELECT masv FROM table_hocphi_giahan WHERE namhoc=? AND hocky=?', [$dto->namhoc, $dto->hocky]);
    }

    public function getHocvuStudents()
    {
        return DB::select('SELECT a.masv FROM table_hocvu_ketqua AS a, table_sinhvien AS b, table_namhoc_hocky AS c WHERE a.masv = b.masv AND a.namhoc = c.id ORDER BY a.namhoc, a.hocky');
    }

    public function getAllHocphi(HomeroomFilterDTO $dto)
    {
        return DB::select(
            'SELECT SUM(d.soTC), a.* FROM table_hocphi AS a, table_sinhvien AS b, table_lopsh AS c, table_hocphan AS d
            WHERE a.namhoc=? AND a.hocky=? AND a.masv = b.masv AND b.lopsh_id = c.id AND d.id = a.hocphan_id 
            GROUP BY masv 
            HAVING a.trangthai = 0',
            [$dto->namhoc, $dto->hocky]
        );
    }

    // ── Simple Updates ──

    public function saveNote(string $masv, string $ghichu): void
    {
        DB::table('table_sinhvien')->where('masv', $masv)->update(['ghichu' => $ghichu]);
    }

    public function saveKhaothi(int $lhpId, string $ghichu): void
    {
        DB::table('table_lophocphan')->where('id', $lhpId)->update(['khaothi_ghichu' => $ghichu]);
    }

    public function updateGvcn(int $classId, int $gvId): void
    {
        DB::table('table_lopsh')->where('id', $classId)->update(['gv_id' => $gvId]);
    }

    public function searchStudentByMasv(string $masv)
    {
        return DB::select('SELECT * FROM table_lopsh AS a, table_sinhvien AS b WHERE a.id = b.lopsh_id AND b.masv LIKE ?', [$masv]);
    }

    public function getVaccinationSummary()
    {
        return [];
    }

    // ── Additional Helper Methods for Controller Refactoring ──

    public function getClassesByGvId(int $gvId)
    {
        return Lopsinhhoat::query()->select('id', 'tenlop', 'ghichu')
            ->orderBy('stt')
            ->where('gv_id', $gvId)
            ->get()->toArray();
    }

    public function getAllClasses()
    {
        return Lopsinhhoat::query()->select('id', 'tenlop', 'ghichu')
            ->orderBy('stt')
            ->get()->toArray();
    }

    public function getAllClassesSimple()
    {
        return Lopsinhhoat::query()->select('id', 'tenlop', 'ghichu')->orderBy('stt')->get()->toArray();
    }

    public function getClassesByGvIdSimple(int $gvId)
    {
        return Lopsinhhoat::query()->select('id', 'tenlop', 'ghichu')
            ->orderBy('stt')
            ->where('gv_id', $gvId)
            ->get()->toArray();
    }

    public function getClassById(int $classId)
    {
        return Lopsinhhoat::query()->select('id', 'tenlop', 'ghichu', 'gv_id')
            ->where('id', $classId)
            ->first();
    }

    public function getCurrentSemesterConfig()
    {
        return $this->namhocService->getCurrentTerm();
    }

    public function getStudentByEmail(string $email)
    {
        return $this->sinhvienService->findByEmail($email);
    }

    public function getStudentById(int $id)
    {
        return $this->sinhvienService->findById($id);
    }

    public function getStudentByMasv(string $masv)
    {
        return $this->sinhvienService->findByMasv($masv);
    }

    public function getStudentLhpGrades(string $masv)
    {
        return SVlophocphan::query()->select('diem', 'diemt4', 'diemt10', 'diemchu', 'lanhoc')
            ->where('masv', $masv)
            ->get()->toArray();
    }

    public function getGvByUsername(string $username)
    {
        return $this->giangvienService->findByUsername($username, ['id', 'hodem', 'ten', 'email']);
    }

    public function getUserLevel(string $username)
    {
        return User::query()->select('id', 'level')->where('username', $username)->first();
    }

    /**
     * Update student residence address safely when the target column exists.
     *
     * @param string $masv
     * @param string|null $diachi
     *
     * @return int
     */
    public function updateNoiCuTru(string $masv, ?string $diachi): int
    {
        if (Schema::hasTable('table_sinhvien_chitiet') && Schema::hasColumn('table_sinhvien_chitiet', 'diachi')) {
            return DB::table('table_sinhvien_chitiet')
                ->where('masv', $masv)
                ->update(['diachi' => (string)$diachi]);
        }

        if (Schema::hasTable('table_sinhvien') && Schema::hasColumn('table_sinhvien', 'diachi')) {
            return DB::table('table_sinhvien')
                ->where('masv', $masv)
                ->update(['diachi' => (string)$diachi]);
        }

        return 0;
    }

    /**
     * Search students by full name substring.
     *
     * @param string $name
     *
     * @return array
     */
    public function searchStudentsByName(string $name): array
    {
        return DB::select(
            "SELECT masv, hodem, ten, lopsh_id FROM table_sinhvien WHERE CONCAT(hodem, ' ', ten) LIKE ? ORDER BY ten, hodem LIMIT 20",
            ['%' . $name . '%']
        );
    }
}
