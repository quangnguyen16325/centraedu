<?php

namespace App\Handler\Admin;

use App\Handler\BaseHandler;
use App\Entity\Sinhvien;
use App\Entity\Hocvu;
use App\Entity\Lopsinhhoat;
use App\Service\NamhocService;
use App\Service\SinhvienService;
use App\Service\GiangvienService;
use App\Service\Admin\AcademicYearService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

use App\Helpers\CacheHelper;
class GVCNHandler extends BaseHandler
{
    private NamhocService $namhocService;
    private SinhvienService $sinhvienService;
    private GiangvienService $giangvienService;
    private AcademicYearService $academicYearService;

    public function __construct(NamhocService $namhocService, SinhvienService $sinhvienService, GiangvienService $giangvienService, AcademicYearService $academicYearService)
    {
        $this->namhocService = $namhocService;
        $this->sinhvienService = $sinhvienService;
        $this->giangvienService = $giangvienService;
        $this->academicYearService = $academicYearService;
    }

    /**
     * Get student info by id, masv, or email
     */
    public function findStudent(?int $id, ?string $masv, ?string $emailsv): ?object
    {
        if (!empty($emailsv)) {
            return $this->sinhvienService->findByEmail($emailsv);
        }

        if (!empty($masv)) {
            return $this->sinhvienService->findByMasv($masv);
        }

        return $this->sinhvienService->findById($id);
    }

    /**
     * Get grade data for a student
     */
    public function getGradeData(string $masv): array
    {
        $namhocArr = $this->academicYearService->getAllAcademicYears();
        // View (sv_diem.blade.php) accesses items as objects ($nnn->id), so convert arrays to objects
        $namhoc = json_decode(json_encode($namhocArr));
        $namhh = $this->namhocService->getCurrentTerm();

        $doan = DB::table('table_hocphan_loai')->select('values')->where('type', '1')->first();
        $doan = explode(',', $doan->values);

        $gdtc = DB::table('table_hocphan_loai')->select('values')->where('type', '2')->first();
        $gdtc = explode(',', $gdtc->values);

        $gradeSelect = [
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
            'table_svlophocphan.trangthai',
            'table_svlophocphan.diemt10',
            'table_svlophocphan.diemt4',
            'table_svlophocphan.diemchu',
            'table_lophocphan.khaothi_sokhop',
        ];

        $diem = DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.hocky', '<>', 0)
            ->where('table_lophocphan.namhoc', '<>', 0)
            ->whereNull('table_lophocphan.lhp_id')
            ->whereNotIn('table_lophocphan.id_hocphan', $gdtc)
            ->orderBy('table_lophocphan.namhoc')
            ->orderBy('table_lophocphan.hocky')
            ->select($gradeSelect)
            ->get();

        $diemdoan = DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.hocky', '<>', 0)
            ->where('table_lophocphan.namhoc', '<>', 0)
            ->whereNotNull('table_lophocphan.lhp_id')
            ->whereIn('table_lophocphan.id_hocphan', $doan)
            ->orderBy('table_lophocphan.namhoc')
            ->orderBy('table_lophocphan.hocky')
            ->select($gradeSelect)
            ->get();

        $diem = $diem->merge($diemdoan);

        $n = [];

        foreach ($diem as $d) {
            if (0 == $d->namhoc && 1 == $d->hocky) {
                continue;
            }
            $key = $d->namhoc . '_' . $d->hocky;

            if (!in_array($key, $n)) {
                $n[] = $key;
            }
        }

        $hocvu = Hocvu::query()->select('masv', 'namhoc', 'hocky', 'sotcDK', 'soTCMoi', 'diemTB4', 'diemTB10', 'diemHB', 'soTCTLhocki', 'diemTL4', 'diemTL10', 'soTCTL', 'xeploai')
            ->where('masv', $masv)->orderBy('namhoc')->orderBy('hocky')->get()->toArray();

        $diemkhac = DB::table('table_svlophocphan')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_svlophocphan.hocphan_id')
            ->join('table_lophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.ID')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_svlophocphan.hocky', 0)
            ->where('table_svlophocphan.namhoc', 0)
            ->orderBy('table_svlophocphan.namhoc')
            ->orderBy('table_svlophocphan.hocky')
            ->select(
                'table_svlophocphan.isdanhgia',
                'table_svlophocphan.diem_phu',
                'table_svlophocphan.masv',
                'table_lophocphan.lhp_id',
                'table_lophocphan.id_hocphan AS hocphan_id',
                'table_hocphan.tenhocphan',
                'table_hocphan.sotc',
                'table_svlophocphan.idlop',
                'table_svlophocphan.lanhoc',
                'table_svlophocphan.diem',
                'table_svlophocphan.diemt10',
                'table_svlophocphan.diemt4',
                'table_svlophocphan.diemchu',
                'table_svlophocphan.namhoc',
                'table_svlophocphan.hocky'
            )
            ->get();

        return compact('namhoc', 'n', 'diem', 'hocvu', 'diemkhac', 'namhh');
    }

    /**
     * Get class list for homeroom teacher management
     */
    public function getGVCNClassList(?string $khoa): array
    {
        $query = Lopsinhhoat::query()->select('table_lopsh.id', 'tenlop', 'ghichu')
            ->orderBy('tenlop')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lopsh.gv_id');

        if (null != $khoa) {
            $query = $query->where('table_giangvien.phongban_id', $khoa);
        }

        return $query->get()->toArray();
    }

    /**
     * Get student list for a class
     */
    public function getDSSVData(int $id, string $email): array
    {
        $ttGv = $this->giangvienService->findByEmail($email);
        $dsSv = Sinhvien::query()->select('table_sinhvien.id', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.masv', 'table_sinhvien.ngaysinh')
            ->where('lopsh_id', $id)->orderBy('masv')->get()->toArray();
        $lop = Lopsinhhoat::query()->select('tenlop')->where('id', $id)->first();

        return compact('dsSv', 'lop');
    }

    /**
     * Get student list for a homeroom class
     */
    public function getDSSVLSHData(int $id, string $email): array
    {
        $ttGv = $this->giangvienService->findByEmail($email);
        $lopsh = Lopsinhhoat::query()->select('id', 'tenlop', 'ghichu', 'gv_id')->where('id', $id)->first();

        $namhh = $this->academicYearService->getCurrentAcademicYear();
        $ngaybatdau = 1 == $namhh->hocky ? $namhh->nambatdau . '-08-10' : ($namhh->nambatdau) . '-12-24';

        $dssvlsh = DB::table('table_sinhvien')
            ->leftjoin('table_diemdanh', 'table_diemdanh.masv', '=', 'table_sinhvien.masv')
            ->where('table_sinhvien.lopsh_id', $id)
            ->groupBy('table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.email', 'table_sinhvien.dienthoai', 'table_sinhvien.dienthoaigiadinh', 'table_sinhvien.ghichu')
            ->orderByRaw('table_sinhvien.ten ASC, table_sinhvien.hodem ASC, table_sinhvien.masv ASC')
            ->select(
                'table_sinhvien.id',
                'table_diemdanh.ngaynghi',
                'table_sinhvien.masv',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                'table_sinhvien.email',
                'table_sinhvien.dienthoai',
                'table_sinhvien.dienthoaigiadinh',
                'table_sinhvien.ghichu',
                DB::raw('COUNT(table_diemdanh.ngaynghi) as songaynghi')
            )
            ->get();

        $dsdkkhoiluongAll = CacheHelper::getList('config/dsdkkhoiluong_' . $namhh->id . '_' . $namhh->hocky . '.json');
        $dsdkkhoiluong = [];

        foreach ($dsdkkhoiluongAll as $ds) {
            if ($ds->cid == $id) {
                $dsdkkhoiluong[] = $ds;
            }
        }

        $dsdanophocphi = DB::select('SELECT SUM(d.soTC), a.* FROM table_hocphi AS a, table_sinhvien AS b, table_lopsh AS c, table_hocphan AS d
		WHERE a.namhoc=? AND a.hocky=? AND a.masv = b.masv AND b.lopsh_id = c.id AND d.id = a.hocphan_id AND c.id=?
		GROUP BY masv HAVING a.trangthai = 0', [$namhh->id, $namhh->hocky, $id]);

        return compact('lopsh', 'dssvlsh', 'ttGv', 'ngaybatdau', 'dsdkkhoiluong', 'dsdanophocphi');
    }

    /**
     * Get aggregate data of all homeroom classes
     */
    public function getDSSVLSHTongHopData(string $email): array
    {
        $ttGv = $this->giangvienService->findByEmail($email);
        $lopsh = Lopsinhhoat::query()->select('id', 'tenlop', 'ghichu', 'gv_id')->get();

        $namhh = $this->namhocService->getCurrentTerm();
        $ngaybatdau = 1 == $namhh->hocky ? $namhh->nambatdau . '-08-10' : ($namhh->nambatdau) . '-12-24';

        $dssvlsh = DB::table('table_sinhvien')
            ->leftjoin('table_diemdanh', 'table_diemdanh.masv', '=', 'table_sinhvien.masv')
            ->groupBy('table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.dienthoai', 'table_sinhvien.dienthoaigiadinh')
            ->orderByRaw('table_sinhvien.ten ASC, table_sinhvien.hodem ASC, table_sinhvien.masv ASC')
            ->select(
                'table_sinhvien.id',
                'table_sinhvien.lopsh_id',
                'table_diemdanh.ngaynghi',
                'table_sinhvien.masv',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                'table_sinhvien.dienthoai',
                'table_sinhvien.dienthoaigiadinh',
                DB::raw('COUNT(table_diemdanh.ngaynghi) as songaynghi')
            )
            ->get();

        $dsdkkhoiluong = DB::select('SELECT SUM(d.soTC) AS sotc, a.* FROM table_svlophocphan AS a, table_sinhvien AS b, table_lopsh AS c, table_hocphan AS d, table_lophocphan AS e
		WHERE a.namhoc=? AND a.hocky=? AND a.masv = b.masv AND b.lopsh_id = c.id AND d.id = a.hocphan_id AND e.lhp_id is null AND a.idlop = e.id 
		GROUP BY masv 
		HAVING a.trangthai <> 2', [$namhh->id, $namhh->hocky]);

        $dsdanophocphi = DB::select('SELECT SUM(d.soTC), a.* FROM table_hocphi AS a, table_sinhvien AS b, table_lopsh AS c, table_hocphan AS d
		WHERE a.namhoc=? AND a.hocky=? AND a.masv = b.masv AND b.lopsh_id = c.id AND d.id = a.hocphan_id 
		GROUP BY masv 
		HAVING a.trangthai = 0', [$namhh->id, $namhh->hocky]);

        return compact('lopsh', 'dssvlsh', 'ttGv', 'ngaybatdau', 'dsdkkhoiluong', 'dsdanophocphi');
    }

    /**
     * Get class detail with homeroom teacher info
     */
    public function getChitietData(int $id): ?object
    {
        return DB::table('table_lopsh')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lopsh.gv_id')
            ->where('trangthai', 0)
            ->where('table_lopsh.id', $id)
            ->select('table_lopsh.id', 'table_lopsh.tenlop', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten')
            ->orderBy('table_lopsh.tenlop')
            ->first();
    }
}
