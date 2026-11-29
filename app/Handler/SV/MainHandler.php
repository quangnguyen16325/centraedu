<?php

namespace App\Handler\SV;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Entity\Hocvu;
use App\Service\Admin\AcademicYearService;

use App\Helpers\CacheHelper;
class MainHandler
{
    private AcademicYearService $academicYearService;

    public function __construct(AcademicYearService $academicYearService)
    {
        $this->academicYearService = $academicYearService;
    }

    /**
     * Get student background info by email.
     */
    public function getStudentByEmail(string $email)
    {
        if (!CacheHelper::exists('config/sinhvien.json')) {
            return ['masv' => null, 'hodem' => null, 'ten' => null];
        }

        $svs = json_decode(CacheHelper::getRaw('config/sinhvien.json'), true);

        foreach ($svs as $sv) {
            if ($sv['email'] == $email) {
                return $sv;
            }
        }

        return ['masv' => null, 'hodem' => null, 'ten' => null];
    }

    /**
     * Get the current active academic year and semester.
     */
    public function getNamHocHienHanh()
    {
        return \App\Entity\Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky')
            ->where('hienhanh', 1)
            ->first();
    }

    /**
     * Get all academic years from config.
     */
    public function getNamHocConfigs()
    {
        return $this->academicYearService->getAllAcademicYears();
    }

    /**
     * Get student grades (diem) joined with lophocphan and hocphan.
     */
    public function getDiem(string $masv, array $gdtcIds = [])
    {
        return DB::table('table_svlophocphan')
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
                'table_svlophocphan.trangthai',
                'table_svlophocphan.diemt10',
                'table_svlophocphan.diemt4',
                'table_svlophocphan.diemchu',
                'table_lophocphan.khaothi_sokhop'
            )
            ->get();
    }

    /**
     * Get project/thesis grades (diem doan).
     */
    public function getDiemDoan(string $masv, array $doanIds = [])
    {
        return DB::table('table_svlophocphan')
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
                'table_svlophocphan.trangthai',
                'table_svlophocphan.diemt10',
                'table_svlophocphan.diemt4',
                'table_svlophocphan.diemchu',
                'table_lophocphan.khaothi_sokhop'
            )
            ->get();
    }

    /**
     * Get other grades (diem khac, hk=0, nh=0).
     */
    public function getDiemKhac(string $masv)
    {
        return DB::table('table_svlophocphan')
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
    }

    /**
     * Get registration config (nam hoc hien hanh dang ky).
     */
    public function getNhHienHanhDangKy()
    {
        if (!CacheHelper::exists('config/nh_hienhanh_dangky.json')) {
            return null;
        }

        return CacheHelper::get('config/nh_hienhanh_dangky.json');
    }

    /**
     * Get academic results/stats (hocvu).
     */
    public function getHocVu(string $masv)
    {
        return Hocvu::query()->select(
            'masv',
            'namhoc',
            'hocky',
            'sotcDK',
            'soTCMoi',
            'diemTB4',
            'diemTB10',
            'diemHB',
            'soTCTLhocki',
            'diemTL4',
            'diemTL10',
            'soTCTL',
            'xeploai'
        )
            ->where('masv', $masv)
            ->orderBy('namhoc')
            ->orderBy('hocky')
            ->get()
            ->toArray();
    }

    /**
     * Get hocphan loai values (doan, gdtc).
     */
    public function getHocPhanLoai(int $type)
    {
        $res = DB::table('table_hocphan_loai')->select('values')->where('type', $type)->first();

        return (isset($res->values)) ? explode(',', $res->values) : [];
    }

    /**
     * Get registration periods (dot dang ky).
     */
    public function getDotDangKy()
    {
        return DB::select('SELECT id FROM table_dangkytinchi_dot WHERE loaidangky = 0 AND status = 1');
    }

    /**
     * Get registration details for a specific major/year.
     */
    public function getDotNganh($khoahocId, $nganhId, $dotId)
    {
        return DB::select(
            'SELECT a.* FROM table_dangkytinchi_dot_nganh AS a WHERE a.khoahoc_id = ? AND a.nganh_id = ? AND a.dot_id = ?',
            [$khoahocId, $nganhId, $dotId]
        );
    }

    /**
     * Get hocphan cache.
     */
    public function getHocPhanCache()
    {
        if (!CacheHelper::exists('config/hp.json')) {
            return [];
        }

        return CacheHelper::get('config/hp.json');
    }

    /**
     * Get giangvien cache.
     */
    public function getGiangVienConfigs()
    {
        if (!CacheHelper::exists('config/giangvien.json')) {
            return [];
        }

        return CacheHelper::get('config/giangvien.json');
    }

    /**
     * Get all lecturers from DB with their unit names.
     * Uses 2 queries as requested to avoid N+1 and complex joins if not needed.
     */
    public function getGiangVienList()
    {
        $ttGvs = \App\Entity\Giangvien::query()
            ->select('id', 'hodem', 'ten', 'phone', 'chucdanh', 'email', 'username', 'scv', 'scholar', 'donvi_id')
            ->orderByRaw("FIELD(chucdanh , 'ThS', 'TS', 'PGS.TS') DESC")
            ->where('email', '<>', '')
            ->where('phone', '<>', '')
            ->get();

        $donvis = DB::table('table_donvi')->select('id', 'tendonvi')->get()->pluck('tendonvi', 'id')->toArray();

        foreach ($ttGvs as $gv) {
            $gv->tendonvi = $donvis[$gv->donvi_id] ?? '';
        }

        return $ttGvs;
    }

    /**
     * Get classes by group (chianhom) for a semester.
     */
    public function getLopHocPhanChiaNhom(int $namhocId, int $hocky)
    {
        $path = "config/lophocphan_chianhom_{$namhocId}_{$hocky}.json";

        if (!CacheHelper::exists($path)) {
            return [];
        }

        return CacheHelper::get($path);
    }

    /**
     * Get lophocphan cache for a semester.
     */
    public function getLopHocPhanCache(int $namhocId, int $hocky)
    {
        $path = "config/lophocphan_{$namhocId}_{$hocky}.json";

        if (!CacheHelper::exists($path)) {
            return [];
        }

        return CacheHelper::get($path);
    }

    /**
     * Get current registrations for a student.
     */
    public function getStudentRegistrations(string $masv, int $namhocId, int $hocky)
    {
        return DB::select(
            'SELECT idlop FROM table_svlophocphan WHERE masv = ? AND namhoc = ? AND hocky = ?',
            [$masv, $namhocId, $hocky]
        );
    }

    /**
     * Get shared classes by group ID.
     */
    public function getHpChungByNhom(int $nhomId, int $namhocId, int $hocky)
    {
        return DB::select(
            'SELECT a.*, b.soTC FROM table_lophocphan AS a, table_hocphan AS b WHERE a.id_hocphan = b.id AND a.chianhom LIKE ? AND a.namhoc = ? AND a.hocky = ?',
            ["%,{$nhomId},%", $namhocId, $hocky]
        );
    }

    /**
     * Get detailed class info.
     */
    public function getLopHocPhanDetail(int $id)
    {
        return DB::table('table_lophocphan')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.id', $id)
            ->select('table_lophocphan.*', 'table_hocphan.tenhocphan', 'table_hocphan.soTC', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_giangvien.chucdanh')
            ->first();
    }

    /**
     * Get student profile by masv.
     */
    public function getStudentProfileByMasv(string $masv)
    {
        return DB::table('table_sinhvien')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->join('table_nganh', 'table_nganh.id', '=', 'table_sinhvien.nganh_id')
            ->join('table_khoahoc', 'table_khoahoc.id', '=', 'table_sinhvien.khoahoc_id')
            ->where('table_sinhvien.masv', $masv)
            ->select('masv', 'hodem', 'ten', 'ngaysinh', 'tenlop', 'tennganh', 'khoahoc')
            ->first();
    }

    /**
     * Get members of a class (lopsh).
     */
    public function getLopShMembers(int $lopShId)
    {
        return DB::select('SELECT a.email as aemail, a.*, b.* FROM table_sinhvien AS a, table_lopsh AS b WHERE b.id = a.lopsh_id AND a.lopsh_id = ?', [$lopShId]);
    }

    /**
     * Get detailed student info from JSON.
     */
    public function getStudentChiTietCache()
    {
        if (!CacheHelper::exists('config/sinhvien_chitiet.json')) {
            return [];
        }

        return CacheHelper::get('config/sinhvien_chitiet.json');
    }

    /**
     * Get detailed student info for a class with phone numbers.
     * Optimized O(N+M) instead of O(N*M).
     */
    public function getLopShMembersWithPhone(int $lopShId)
    {
        $members = $this->getLopShMembers($lopShId);
        $chitiet = $this->getStudentChiTietCache();

        $phoneMap = [];
        foreach ($chitiet as $c) {
            if (isset($c->masv)) {
                $phoneMap[$c->masv] = $c->dienthoai ?? '';
            }
        }

        foreach ($members as $m) {
            $m->dienthoai = $phoneMap[$m->masv] ?? '';
        }

        return $members;
    }

    /**
     * Get registration stats (total TC, total HP) for a semester.
     */
    public function getRegistrationStats(string $masv, int $namhocId, int $hocky)
    {
        return DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_svlophocphan.namhoc', $namhocId)
            ->where('table_svlophocphan.hocky', $hocky)
            ->whereNull('table_lophocphan.lhp_id')
            ->select(DB::raw('SUM(table_hocphan.sotc) as sotc, COUNT(table_hocphan.id) as sohocphan'))
            ->first();
    }

    /**
     * Get registration details (schedule, lecturer) for a semester.
     */
    public function getRegistrationDetails(string $masv, int $namhocId, int $hocky)
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.hocky', $hocky)
            ->whereNull('table_lophocphan.lhp_id')
            ->select('table_lophocphan.tenlop', 'table_hocphan.sotc', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_giangvien.chucdanh', 'tuan', 'phong', 'thu', 'tiet')
            ->orderBy('table_lophocphan.tenlop')
            ->get();
    }

    /**
     * Lấy danh sách lớp học phần theo id học phần, năm học, học kỳ (cho xem chi tiết lớp).
     * $bonus: điều kiện bổ sung SQL raw (WHERE clause)
     */
    public function getLhpByHocPhanId(int $hocPhanId, int $namhocId, int $hocky, string $bonus = ''): array
    {
        return DB::select(
            'SELECT lhp_id, soluong, id, thu, tiet, tuan, tenlop, id_hocphan, id_gv FROM table_lophocphan WHERE id_hocphan = ? AND namhoc = ? AND hocky = ? ' . $bonus . ' ORDER BY tenlop ASC, lhp_id ASC',
            [$hocPhanId, $namhocId, $hocky]
        );
    }

    /**
     * Get system options from config.
     */
    public function getOptions()
    {
        if (!CacheHelper::exists('config/option.json')) {
            return [];
        }

        return json_decode(CacheHelper::getRaw('config/option.json'));
    }

    /**
     * Check if student is processed (xulyhocvu.json).
     */
    public function isStudentProcessed(string $masv): bool
    {
        if (!CacheHelper::exists('config/xulyhocvu.json')) {
            return false;
        }

        $masvHc = json_decode(CacheHelper::getRaw('config/xulyhocvu.json'), true);

        foreach ($masvHc as $m) {
            if (isset($m[1]) && strtoupper($masv) == strtoupper($m[1])) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get schedule configuration.
     */
    public function getScheduleConfig()
    {
        return \App\Helpers\NamHocHelper::getPreferredNamHoc();
    }

    /**
     * Get list from JSON file in config directory.
     */
    public function getListFromJson(string $path)
    {
        if (!CacheHelper::exists('config/' . $path)) {
            return [];
        }

        return json_decode(CacheHelper::getRaw('config/' . $path));
    }

    /**
     * Get all academic years (table_namhoc).
     */
    public function getNamhocList(): array
    {
        return \Illuminate\Support\Facades\DB::table('table_namhoc_hocky')
            ->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->get()
            ->toArray();
    }

    /**
     * Get lophocphan list for student in specific semester.
     */
    public function getLopHocPhan(string $masv, int $namhocId, int $hocky)
    {
        return \Illuminate\Support\Facades\DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.hocky', $hocky)
            ->select('table_lophocphan.tenlop', 'table_lophocphan.id_hocphan', 'table_lophocphan.lhp_id', 'table_lophocphan.id', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_lophocphan.tuan', 'table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.phong', 'table_svlophocphan.trangthai', 'table_svlophocphan.masv')
            ->orderBy('table_lophocphan.tenlop')
            ->orderBy('table_lophocphan.lhp_id')
            ->get();
    }

    /**
     * Get cancelled classes (bao nghi) full range.
     */
    public function getBaoNghiFull(int $namhocId, int $hocky, string $startDate, string $endDate)
    {
        return \Illuminate\Support\Facades\DB::select(
            'SELECT DISTINCT(a.tenlop), a.id_hocphan, a.id, c.chucdanh, c.hodem, c.ten, a.phong AS tenphong, a.tiet, b.ngaybaonghi, a.hocky
             FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c
             WHERE a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND b.huy = 0 AND a.hocky = ?
             AND DATE(b.ngaybaonghi) >= ? AND DATE(b.ngaybaonghi) < ?
             ORDER BY b.ngaybaonghi DESC',
            [$namhocId, $hocky, $startDate, $endDate]
        );
    }

    /**
     * Get makeup classes (bao bu) full range.
     */
    public function getBaoBuFull(int $namhocId, string $startDate, string $endDate)
    {
        return \Illuminate\Support\Facades\DB::select(
            'SELECT DISTINCT(a.tenlop), a.id_hocphan, b.id AS bid, a.id, c.chucdanh, c.hodem, c.ten, a.phong AS tenphong, a.tiet, b.ngaybaobu, a.hocky, b.tiet, DATE(b.ngaybaobu) AS ngay, c.id AS id_gv
             FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c
             WHERE a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND b.huy = 0
             AND DATE(b.ngaybaobu) >= ? AND DATE(b.ngaybaobu) < ?
             ORDER BY ngaybaobu DESC',
            [$namhocId, $startDate, $endDate]
        );
    }
}
