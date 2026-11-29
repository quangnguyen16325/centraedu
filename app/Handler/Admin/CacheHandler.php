<?php

namespace App\Handler\Admin;

use App\Handler\BaseHandler;
use App\Helpers\CacheHelper;
use Illuminate\Support\Facades\DB;

class CacheHandler extends BaseHandler
{
    /* ────────────── CMS (mysql2 connection) ────────────── */

    public function getCmsArticles(string $slug, int $limit = 10, int $offset = 0, bool $includeStar = false)
    {
        $query = DB::table('table_cms AS a')
            ->join('table_cms_categories AS b', 'a.CategoryID', '=', 'b.CategoryID')
            ->select('a.*', 'b.slug AS cSlug', 'a.Title_l0 AS Title', 'a.DateUpdated AS UpdatedDate', 'b.*');

        if ($includeStar) {
            $query->where(function ($q) use ($slug) {
                $q->where(function ($q2) use ($slug) {
                    $q2->where('a.Status', 1)->where('b.slug', $slug);
                })->orWhere('a.Star', 1);
            });
        } else {
            $query->where('b.slug', $slug);
        }

        return $query->orderByDesc('UpdatedDate')->offset($offset)->limit($limit)->get();
    }

    /* ────────────── Namhoc / Config ────────────── */

    public function getNamhocHienHanh()
    {
        return DB::table('table_namhoc_hocky')->select('id', 'hocky')->where('hienhanh', 1)->first();
    }

    public function getNamhocHienHanhFull()
    {
        return DB::table('table_namhoc_hocky')
            ->select('id', 'nambatdau', 'namketthuc', 'hocky', 'batdaunamhoc', 'trangthai', 'batdau', 'ketthuc')
            ->where('hienhanh', 1)
            ->first();
    }

    public function getAllNamHoc()
    {
        // Equivalent to Namhoc::query()->select(...)->where('trangthai', 0)->get()->toArray()
        return DB::table('table_namhoc_hocky')
            ->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->orderBy('nambatdau', 'desc') // Assuming default sort, or add if needed
            ->get()
            ->map(function ($item) {
                return (array)$item;
            }) // Convert to array to match toArray()
            ->toArray();
    }

    public function getNamHocHienHanhTable()
    {
        return DB::table('table_namhoc_hocky_hienhanh')->select('email', 'namhoc', 'hocky')->get()->map(function ($item) {
            return (array)$item;
        })->toArray(); // DB::select returns array of objects, need to verify usages. Actually DB::select returns array of stdClass.
    }

    // Correction: DB::select returns array of stdClass objects.
    // The previous code using Namhoc::...->toArray() returned array of arrays.
    // So getAllNamHoc should return array of arrays.
    // But getNamHocHienHanhTable in controller was DB::select, so it returned array of objects.

    public function getNamHocHienHanhTableObjects()
    {
        return DB::table('table_namhoc_hocky_hienhanh')->select('email', 'namhoc', 'hocky')->get()->toArray();
    }

    public function getAllOptions()
    {
        return DB::table('table_options')->get()->toArray();
    }

    public function getAllPhong()
    {
        return DB::table('table_phong')->get()->toArray();
    }

    public function getHocPhanLoaiByType($type)
    {
        return DB::table('table_hocphan_loai')->select('values')->where('type', $type)->first();
    }

    public function getDoanValues()
    {
        $doan = DB::table('table_hocphan_loai')->select('values')->where('type', '1')->first();

        return $doan;
    }

    public function getDoanHocPhan(string $values)
    {
        $ids = array_map('intval', explode(',', $values));

        return DB::table('table_hocphan')
            ->whereIn('id', $ids)
            ->select('id', 'tenhocphan')
            ->orderBy('tenhocphan')
            ->get();
    }

    /* ────────────── Đồ án  ────────────── */

    public function getDoanSinhVien()
    {
        return DB::table('table_doan AS a')
            ->join('table_svlophocphan AS b', 'a.sv_lophocphan_id', '=', 'b.id')
            ->join('table_sinhvien AS c', 'b.masv', '=', 'c.masv')
            ->join('table_lopsh AS d', 'c.lopsh_id', '=', 'd.id')
            ->select('a.ghichu', 'a.hoidong_id', 'b.hocphan_id', 'a.nhom', 'a.doan_chitiet_id', 'c.email', 'a.tendetai', 'a.dinhhuong', 'a.ketquadukien', 'a.filedecuong', 'a.xacnhandecuong', 'a.filebaocao', 'a.chophepbaove', 'b.namhoc', 'b.hocky', 'c.masv', 'c.hodem', 'c.ten', 'c.ngaysinh', 'd.tenlop', 'b.diem')
            ->get();
    }

    public function getDoanInfo()
    {
        return DB::table('table_doan_hoidong AS a')
            ->join('table_doan_dot AS b', 'a.dot_id', '=', 'b.id')
            ->join('table_namhoc_hocky AS c', function ($j) {
                $j->on('b.namhoc', '=', 'c.id')->on('b.hocky', '=', 'c.hocky');
            })
            ->select('a.id as aid', 'a.*', 'b.*', 'c.nambatdau', 'c.namketthuc')
            ->get();
    }

    public function getDoanChiTiet()
    {
        return DB::table('table_doan_hoidong AS a')
            ->join('table_phong AS b', 'a.phong_id', '=', 'b.id')
            ->join('table_giangvien AS c', 'a.thanhvien1', '=', 'c.id')
            ->join('table_giangvien AS d', 'a.thanhvien2', '=', 'd.id')
            ->select(
                'a.id as aid',
                'a.*',
                'b.*',
                DB::raw("CONCAT(c.chucdanh, ' ', c.hodem, ' ', c.ten) AS tenthanhvien1"),
                DB::raw("CONCAT(d.chucdanh, ' ', d.hodem, ' ', d.ten) AS tenthanhvien2")
            )
            ->get();
    }

    /* ────────────── Lịch thi ────────────── */

    public function getDsThi(int $namhocId, int $hocky)
    {
        return DB::table('table_lichthi AS a')
            ->join('table_hocphan AS b', 'a.id_hocphan', '=', 'b.id')
            ->join('table_lichthi_hinhthuc AS c', 'a.id_hinhthuc', '=', 'c.id')
            ->join('table_lichthi_chitiet AS d', 'a.id', '=', 'd.lichthi_id')
            ->where('a.namhoc', $namhocId)
            ->where('a.hocky', $hocky)
            ->select('a.id', DB::raw("'' as id_gv"), 'b.id AS hocphan_id', DB::raw("'' AS lhp_id"), 'b.tenhocphan AS tenhocphan', DB::raw("'' AS tuan"), 'd.phong_id as phong', 'a.ngaythi', 'd.xuat_thi as tiet', DB::raw("'' AS soluong"), DB::raw("'' AS chucdanh"), DB::raw("'' AS hodem"), DB::raw("'' AS ten"))
            ->get();
    }

    public function getDoanThi(int $namhocId, int $hocky)
    {
        return DB::table('table_doan_hoidong AS a')
            ->join('table_doan_dot AS b', 'a.dot_id', '=', 'b.id')
            ->join('table_phong AS c', 'a.phong_id', '=', 'c.id')
            ->join('table_giangvien AS d', 'a.thanhvien1', '=', 'd.id')
            ->join('table_giangvien AS e', 'a.thanhvien2', '=', 'e.id')
            ->where('b.namhoc', $namhocId)
            ->where('b.hocky', $hocky)
            ->select('a.id AS id', DB::raw("'' AS id_gv"), DB::raw("'' AS hocphan_id"), DB::raw("'' AS lhp_id"), 'b.ten AS tenlop', 'a.ngaybatdau AS tuan', 'c.tenphong AS phong', DB::raw("'' AS thu"), 'a.tiet', DB::raw("'' AS soluong"), DB::raw("'' AS chucdanh"), DB::raw("'' AS hodem"), DB::raw("'' AS ten"))
            ->get();
    }

    /* ────────────── Giờ giảng ────────────── */

    /**
     * Get distinct GV IDs teaching in semester (parameterized - fixed SQL injection)
     */
    public function getDistinctGVIds(int $hocky, int $namhocId): array
    {
        $gv1 = DB::table('table_lophocphan AS a')
            ->join('table_giangvien AS b', 'a.id_gv', '=', 'b.id')
            ->where('b.email', '<>', '')
            ->where('a.hocky', $hocky)
            ->where('a.namhoc', $namhocId)
            ->distinct()
            ->pluck('a.id_gv')
            ->toArray();

        $gv2 = DB::table('table_lophocphan AS a')
            ->join('table_giangvien AS b', 'a.id_gv2', '=', 'b.id')
            ->where('b.email', '<>', '')
            ->where('a.hocky', $hocky)
            ->where('a.namhoc', $namhocId)
            ->distinct()
            ->pluck('a.id_gv2')
            ->toArray();

        return array_unique(array_merge($gv1, $gv2));
    }

    /**
     * Get LHP list for a GV (parameterized - fixed SQL injection)
     */
    public function getLHPByGV(int $gvId, int $hocky, int $namhocId)
    {
        return DB::table('table_lophocphan AS a')
            ->join('table_giangvien AS b', function ($join) {
                $join->on('a.id_gv', '=', 'b.id')->orOn('a.id_gv2', '=', 'b.id');
            })
            ->join('table_hocphan AS c', 'a.id_hocphan', '=', 'c.id')
            ->where('b.id', $gvId)
            ->where('a.hocky', $hocky)
            ->where('a.namhoc', $namhocId)
            ->select(
                DB::raw('(SELECT COUNT(id) FROM table_lophocphan WHERE lhp_id = a.id) AS lythuyet'),
                DB::raw("'' AS trongso"),
                'b.email',
                'a.id_gv',
                'a.id_gv2',
                'b.chucdanh',
                'b.hodem',
                'b.ten',
                'c.soTC',
                'a.lhp_id',
                'a.id AS id',
                'a.tenlop',
                'a.soluong',
                'a.tuan',
                'a.phong',
                'a.thu',
                'a.tiet',
                'a.id_hocphan',
                'a.id_hocphan AS idd',
                'a.ghichu'
            )
            ->orderBy('a.tenlop')
            ->get()
            ->toArray();
    }

    /**
     * Get lop chu nhiem for a GV (parameterized - fixed SQL injection)
     */
    public function getLopChuNhiem(int $gvId)
    {
        return DB::table('table_lopsh AS a')
            ->join('table_giangvien AS b', 'a.gv_id', '=', 'b.id')
            ->where('b.id', $gvId)
            ->select(
                DB::raw("'0' AS lythuyet"),
                DB::raw("'' AS trongso"),
                'b.email',
                'a.gv_id AS id_gv',
                DB::raw("'' as id_gv2"),
                'b.chucdanh',
                'b.hodem',
                'b.ten',
                DB::raw("'' AS soTC"),
                DB::raw("'lopsh' AS lhp_id"),
                'a.id',
                DB::raw("CONCAT('Chủ nhiệm lớp ', a.tenlop) AS tenlop"),
                DB::raw("'' AS id_hocphan"),
                DB::raw("'' AS soluong"),
                DB::raw("'' AS tuan"),
                DB::raw("'' AS phong"),
                DB::raw("'' AS thu"),
                DB::raw("'' AS tiet"),
                DB::raw("'' AS idd"),
                DB::raw("'' AS ghichu")
            )
            ->orderBy('a.tenlop')
            ->get()
            ->toArray();
    }

    /**
     * Get student count for a LHP (parameterized - fixed SQL injection)
     */
    public function getStudentCountByLhp(int $lhpId): int
    {
        return DB::table('table_svlophocphan')->where('idlop', $lhpId)->count();
    }

    /**
     * Get doan nhom count (parameterized - fixed SQL injection)
     */
    public function getDoanNhomCount(int $lhpId): array
    {
        $soluongnhom = DB::table('table_doan')
            ->whereIn('sv_lophocphan_id', function ($q) use ($lhpId) {
                $q->select('id')->from('table_svlophocphan')->where('idlop', $lhpId);
            })
            ->whereNull('nhom')
            ->pluck('doan_chitiet_id');

        $lon = 0;
        $nho = 0;

        foreach ($soluongnhom as $chitietId) {
            $count = DB::table('table_doan')->where('nhom', $chitietId)->count();

            if ($count > 0) {
                $lon++;
            } else {
                $nho++;
            }
        }

        return [$lon, $nho];
    }

    /* ────────────── Khối lượng (parameterized - fixed SQL injection) ────────────── */

    /**
     * Build base enrollment query (consolidated from 4× duplicated queries)
     */
    public function buildEnrollmentQuery(int $namhocId, int $hocky): \Illuminate\Database\Query\Builder
    {
        return DB::table('table_svlophocphan AS dk')
            ->join('table_lophocphan AS lhp', 'lhp.id', '=', 'dk.idlop')
            ->join('table_sinhvien AS sv', 'sv.masv', '=', 'dk.masv')
            ->join('table_lopsh AS sh', 'sv.lopsh_id', '=', 'sh.id')
            ->join('table_nganh AS lsh', 'sv.nganh_id', '=', 'lsh.id')
            ->join('table_hocphan AS hp', 'hp.id', '=', 'lhp.id_hocphan')
            ->where('dk.namhoc', $namhocId)
            ->where('dk.hocky', $hocky)
            ->whereNull('lhp.lhp_id');
    }

    /**
     * Get enrollment by lanhoc type, excluding certain hocphan (parameterized)
     */
    public function getEnrollmentByLanhoc(int $namhocId, int $hocky, string $gdtcValues, string $dubiValues, int $lanhoc, bool $includeKhoahoc = true)
    {
        $gdtc = array_map('intval', explode(',', $gdtcValues));
        $dubi = array_map('intval', explode(',', $dubiValues));

        $query = $this->buildEnrollmentQuery($namhocId, $hocky)
            ->whereNotIn('lhp.id_hocphan', $gdtc)
            ->whereNotIn('lhp.id_hocphan', $dubi)
            ->where('dk.lanhoc', $lanhoc);

        if ($includeKhoahoc) {
            $query->join('table_khoahoc AS k', 'sv.khoahoc_id', '=', 'k.id');
        }

        $select = ['dk.masv', DB::raw("CONCAT(hodem,' ',ten) AS ten"), DB::raw('SUM(hp.sotc) AS sotc'), 'sh.tenlop AS lopsinhhoat', 'lsh.tennganh', 'lsh.id'];

        return $query->select($select)->groupBy('dk.masv')->orderBy('dk.masv')->get();
    }

    /**
     * Get enrollment filtered by hocphan type (gdtc or dubi) (parameterized)
     */
    public function getEnrollmentByHocPhanType(int $namhocId, int $hocky, string $hocphanValues, bool $includeKhoahoc = true, bool $lopshZero = false)
    {
        $ids = array_map('intval', explode(',', $hocphanValues));
        $query = $this->buildEnrollmentQuery($namhocId, $hocky)
            ->whereIn('lhp.id_hocphan', $ids);

        if ($includeKhoahoc) {
            $query->join('table_khoahoc AS k', 'sv.khoahoc_id', '=', 'k.id');
        }

        if ($lopshZero) {
            $query->where('sv.lopsh_id', 0);
        }

        $select = ['dk.masv', DB::raw("CONCAT(hodem,' ',ten) AS ten"), DB::raw('SUM(hp.sotc) AS sotc'), 'sh.tenlop AS lopsinhhoat', 'lsh.tennganh', 'lsh.id'];

        return $query->select($select)->groupBy('dk.masv')->orderBy('dk.masv')->get();
    }

    /**
     * Get enrollment detail chung (parameterized)
     */
    public function getEnrollmentChung(int $namhocId, int $hocky, bool $lopshZero = false)
    {
        $query = $this->buildEnrollmentQuery($namhocId, $hocky)
            ->join('table_khoahoc AS k', 'sv.khoahoc_id', '=', 'k.id');

        if ($lopshZero) {
            $query->where('sv.lopsh_id', 0);
        }

        return $query->select(
            'k.khoahoc',
            'dk.masv',
            'dk.lanhoc',
            DB::raw("CONCAT(hodem,' ',ten) AS ten"),
            'sh.tenlop AS lopsinhhoat',
            'hp.mahocphan',
            'lhp.tenlop',
            'hp.sotc',
            'dk.thoigiandk',
            'lsh.tennganh'
        )->orderBy('dk.masv')->get();
    }

    public function getFilteredEnrollmentForLopSH0($namhocId, $hocky, $stringGdtc, $stringDubi)
    {
        $gdtc = array_map('intval', explode(',', $stringGdtc));
        $dubi = array_map('intval', explode(',', $stringDubi));

        return $this->buildEnrollmentQuery($namhocId, $hocky)
            ->whereNotIn('lhp.id_hocphan', $gdtc)
            ->whereNotIn('lhp.id_hocphan', $dubi)
            ->where('sv.lopsh_id', 0)
            ->select(['dk.masv', DB::raw("CONCAT(hodem,' ',ten) AS ten"), DB::raw('SUM(hp.sotc) AS sotc'), 'sh.tenlop AS lopsinhhoat', 'lsh.tennganh', 'lsh.id'])
            ->groupBy('dk.masv')
            ->orderBy('dk.masv')
            ->get();
    }

    /* ────────────── Học phí (parameterized where needed) ────────────── */

    public function getHocPhiSVLSH(int $namhocId, int $hocky)
    {
        return DB::table('table_svlophocphan AS a')
            ->join('table_sinhvien AS b', 'a.masv', '=', 'b.masv')
            ->join('table_lopsh AS c', 'b.lopsh_id', '=', 'c.id')
            ->where('a.hocky', $hocky)
            ->where('a.namhoc', $namhocId)
            ->distinct()
            ->select('a.masv', 'b.hodem', 'b.ten', 'b.email', 'c.tenlop', 'b.nganh_id')
            ->get();
    }

    public function getTuyenSinhRieng(int $namhocId)
    {
        return DB::table('table_sinhvien_tuyensinhrieng')
            ->where('namhoc', $namhocId)
            ->pluck('masv');
    }

    /* ────────────── Lớp học phần (parameterized - fixed SQL injection) ────────────── */

    public function getLopHocPhan(int $namhocId, int $hocky, bool $includeChiaNhom = false)
    {
        $fields = ['id', 'thu', 'tuan', 'tiet', 'lhp_id', 'tenlop', 'id_hocphan', 'id_gv', 'soluong'];

        if ($includeChiaNhom) {
            $fields[] = 'chianhom';
        }

        return DB::table('table_lophocphan')
            ->where('namhoc', $namhocId)
            ->where('hocky', $hocky)
            ->select($fields)
            ->get()
            ->toArray();
    }

    public function getSLSVLopHocPhan(int $namhocId, int $hocky)
    {
        return DB::table('table_svlophocphan')
            ->where('namhoc', $namhocId)
            ->where('hocky', $hocky)
            ->select('masv', 'idlop', DB::raw('COUNT(id) AS soluong'))
            ->groupBy('idlop')
            ->get();
    }

    public function getSLSVLopHocPhan2(int $namhocId, int $hocky)
    {
        return DB::table('table_svlophocphan')
            ->where('namhoc', $namhocId)
            ->where('hocky', $hocky)
            ->where('lanhoc', 1)
            ->select('masv', 'idlop')
            ->get();
    }

    /* ────────────── Lớp HP Đồ án ────────────── */

    public function getDoanLopHP(int $namhocId, int $hocky)
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->whereNotIn('table_lophocphan.id_hocphan', [33, 18, 8, 63, 50])
            ->where('table_lophocphan.hocky', $hocky)
            ->where('table_lophocphan.namhoc', $namhocId)
            ->join('table_trongso_lhp', 'table_trongso_lhp.id_lhp', '=', 'table_lophocphan.id')
            ->join('table_doan_caidat', 'table_doan_caidat.doan_id', '=', 'table_lophocphan.id')
            ->where('table_trongso_lhp.id_trongso', 1)
            ->where(function ($q) {
                $q->where('table_trongso_lhp.trongso', 0.5)
                    ->orWhere('table_trongso_lhp.trongso', 1)
                    ->orWhere('table_trongso_lhp.trongso', 0.3);
            })
            ->orderBy('tenlop')
            ->select('table_giangvien.phongban_id', 'table_lophocphan.id_hocphan', 'table_lophocphan.id', 'table_lophocphan.lhp_id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten', 'thoigianxacnhan', 'thoigiannop')
            ->get();
    }

    public function getDoanChiTietSV(int $namhocId, int $hocky)
    {
        return DB::table('table_doan AS a')
            ->join('table_svlophocphan AS b', 'a.sv_lophocphan_id', '=', 'b.id')
            ->where('b.namhoc', $namhocId)
            ->where('b.hocky', $hocky)
            ->select('b.id', 'a.xacnhandecuong', 'b.idlop', 'a.nhom', 'a.tendetai', 'a.filedecuong', 'a.filebaocao', 'a.chophepbaove', 'a.doan_chitiet_id', 'b.diem_phu', 'a.ghichu')
            ->get();
    }

    public function getDoanNhomInfo(int $chitietId)
    {
        return DB::table('table_doan AS a')
            ->join('table_doan AS b', 'a.doan_chitiet_id', '=', 'b.nhom')
            ->where('b.doan_chitiet_id', $chitietId)
            ->select('a.tendetai', 'a.dinhhuong', 'a.ketquadukien', 'a.filedecuong', 'a.xacnhandecuong', 'a.filebaocao', 'a.chophepbaove')
            ->get();
    }

    public function getLopHocPhanByNamHoc($namhoc, $hocky)
    {
        // Equivalent to Lophocphan::query()->select(...)->where(...)->get()
        return DB::table('table_lophocphan')
            ->select('id', 'tenlop', 'id_hocphan', 'id_gv', 'tuan', 'namhoc', 'hocky', 'lhp_id', 'id_gv2', 'trangthai')
            ->where('namhoc', $namhoc)
            ->where('hocky', $hocky)
            ->get();
    }

    public function getThoiGianXacNhan()
    {
        return DB::select('SELECT DISTINCT(b.thoigianxacnhan) AS thoigianxacnhan, a.idlop FROM table_svlophocphan AS a, table_doan_caidat AS b WHERE a.idlop = b.doan_id');
        // Using distinct on field and selecting another field usually requires Group By or similar if many matches, but sticking to original query logic.
    }

    public function getAllLopSinhHoat()
    {
        return DB::table('table_lopsh')->get()->toArray();
    }

    public function getXuLyHocVu()
    {
        return DB::select('SELECT b.email, a.masv, a.type FROM table_hocvu_ketqua AS a, table_sinhvien AS b WHERE a.masv = b.masv AND a.type != 7');
    }

    /* ────────────── Hoc phi khoá hệ thống (parameterized - fixed SQL injection) ────────────── */

    public function getHocPhiKhoaHeThong(int $namhocId, int $hocky)
    {
        return DB::table('table_hocphi_thoigiankhoa')
            ->where('trangthai', 1)
            ->where('namhoc', $namhocId)
            ->where('hocky', $hocky)
            ->select('thoigiankhoa', 'except')
            ->get();
    }

    public function getDiemByNamHocHocKy($namhoc, $hocky)
    {
        return DB::table('table_svlophocphan')
            ->where('namhoc', $namhoc)
            ->where('hocky', $hocky)
            ->get();
    }

    public function getSvTungDangKy()
    {
        return DB::select("SELECT masv, hocphan_id FROM table_svlophocphan WHERE trangthai = 0 AND masv NOT IN ('SELECT masv FROM table_hocvu_ketqua')");
    }

    public function getLichTrinh($namhoc, $hocky)
    {
        return DB::select('SELECT a.*,b.*, b.id AS id_lophocphan FROM table_giangvien AS a, table_lophocphan AS b WHERE a.id = b.id_gv AND namhoc = ? AND hocky = ? ORDER BY b.tenlop, lhp_id ', [$namhoc, $hocky]);
    }

    public function getDsDkKhoiLuong($namhoc, $hocky)
    {
        return DB::select('SELECT SUM(d.soTC) AS sotc, a.*, c.id AS cid FROM table_svlophocphan AS a, table_sinhvien AS b, table_lopsh AS c, table_hocphan AS d, table_lophocphan AS e
		WHERE a.namhoc=? AND a.hocky=? AND a.masv = b.masv AND b.lopsh_id = c.id AND d.id = a.hocphan_id AND e.lhp_id is null AND a.idlop = e.id 
		GROUP BY masv HAVING a.trangthai <> 2', [$namhoc, $hocky]);
    }

    public function getDsDaNopHocPhi($namhoc, $hocky)
    {
        return DB::select('SELECT SUM(d.soTC), a.*, c.id AS cid FROM table_hocphi AS a, table_sinhvien AS b, table_lopsh AS c, table_hocphan AS d
		WHERE a.namhoc=? AND a.hocky=? AND a.masv = b.masv AND b.lopsh_id = c.id AND d.id = a.hocphan_id 
		GROUP BY masv HAVING a.trangthai = 0', [$namhoc, $hocky]);
    }

    public function getPhanLuong()
    {
        return DB::table('table_dangkytinchi_dot_nganh')->where('dot_id', 9)->get();
    }

    /* ────────────── Batch 1: Hoc Phi ────────────── */

    public function getMienGiamFull()
    {
        return DB::select('SELECT masv, namhoc, hocky FROM table_hocphi_miengiam');
    }

    public function getMienGiamByNamHocHocKy($namhoc, $hocky)
    {
        return DB::select('SELECT masv FROM table_hocphi_miengiam WHERE namhoc=? AND hocky=?', [$namhoc, $hocky]);
    }

    public function getGiaHanByNamHocHocKy($namhoc, $hocky)
    {
        return DB::select('SELECT masv FROM table_hocphi_giahan WHERE namhoc=? AND hocky=?', [$namhoc, $hocky]);
    }

    public function getHocVuKetQua()
    {
        return DB::select('SELECT DISTINCT(a.masv) FROM table_hocvu_ketqua AS a, table_sinhvien AS b, table_namhoc_hocky AS c WHERE a.masv = b.masv AND a.namhoc = c.id ORDER BY a.namhoc, a.hocky');
    }

    public function getDaNopHocPhi($namhoc, $hocky)
    {
        return DB::select('SELECT SUM(d.soTC), a.* FROM table_hocphi AS a, table_sinhvien AS b, table_lopsh AS c, table_hocphan AS d
		WHERE a.namhoc=? AND a.hocky=? AND a.masv = b.masv AND b.lopsh_id = c.id AND d.id = a.hocphan_id 
		GROUP BY masv HAVING a.trangthai = 0', [$namhoc, $hocky]);
    }

    public function getHocVuKetQuaFull()
    {
        return DB::select('SELECT a.*,b.nganh_id, b.lopsh_id, b.hodem, b.ten, c.nambatdau, c.namketthuc FROM table_hocvu_ketqua AS a, table_sinhvien AS b, table_namhoc_hocky AS c WHERE a.masv = b.masv AND a.namhoc = c.id ORDER BY a.namhoc, a.hocky');
    }

    /* ────────────── Batch 2: Dot Dang Ky ────────────── */

    public function getDotDangKyHienHanh()
    {
        return DB::table('table_dangkytinchi_dot')
            ->select('id', 'namhoc as id', 'hocky')
            ->where('status', 1)
            ->first();
    }

    public function getActiveKhaoSat()
    {
        return DB::table('table_khaosat')->where('status', '1')->select('id')->first();
    }

    /* ────────────── Batch 3: Dot Dang Ky Tin Chi & Khung Chuong Trinh ────────────── */

    public function getDotDangKyTinChi($namhoc, $hocky)
    {
        return DB::table('table_dangkytinchi_dot')
            ->join('table_dangkytinchi_dot_nganh', 'table_dangkytinchi_dot_nganh.dot_id', '=', 'table_dangkytinchi_dot.id')
            ->where('table_dangkytinchi_dot.namhoc', $namhoc)
            ->where('table_dangkytinchi_dot.hocky', $hocky)
            ->where('table_dangkytinchi_dot.loaidangky', 0)
            ->where('table_dangkytinchi_dot.status', 1)
            ->select('table_dangkytinchi_dot_nganh.khoahoc_id', 'table_dangkytinchi_dot_nganh.nganh_id', 'table_dangkytinchi_dot_nganh.thoigianketthuc as ngayketthuc', 'table_dangkytinchi_dot_nganh.thoigianbatdau as ngaybatdau', 'table_dangkytinchi_dot_nganh.batbuoc_combo', 'table_dangkytinchi_dot_nganh.chohoc_caithien', 'table_dangkytinchi_dot_nganh.dangkychung_combo', 'table_dangkytinchi_dot_nganh.thoigianbatdau', 'table_dangkytinchi_dot_nganh.thoigianketthuc', 'table_dangkytinchi_dot_nganh.thoigiantoantruongbatdau', 'table_dangkytinchi_dot_nganh.thoigiantoantruongketthuc', 'table_dangkytinchi_dot_nganh.thoigianhieuchinhbatdau', 'table_dangkytinchi_dot_nganh.thoigianhieuchinhketthuc', 'table_dangkytinchi_dot_nganh.array_combo', 'table_dangkytinchi_dot_nganh.array_monchung', 'table_dangkytinchi_dot_nganh.array_tuchon', 'table_dangkytinchi_dot_nganh.array_toantruong', 'table_dangkytinchi_dot_nganh.server', 'table_dangkytinchi_dot_nganh.ghichu')->get();
    }

    public function getKhungChuongTrinhFull()
    {
        return DB::select('SELECT a.*, b.*, b.id AS bid FROM table_khungchuongtrinh_hocphan a, table_khungchuongtrinh AS b WHERE a.id_khung = b.id');
    }

    /* ────────────── Batch 4: Sinh Vien ────────────── */

    public function getSinhVienBasic()
    {
        return DB::select('SELECT email, masv, khoahoc_id, nganh_id, hodem,ten FROM table_sinhvien');
    }

    public function getSinhVienBasicWithContact()
    {
        return DB::select('SELECT email, masv, khoahoc_id, nganh_id, hodem,ten,lopsh_id,dienthoai, dienthoaigiadinh FROM table_sinhvien');
    }

    public function getSinhVienBasic2()
    {
        return DB::select('SELECT masv, email,hodem, ten FROM table_sinhvien');
    }

    public function getSinhVienChiTiet()
    {
        return DB::select('SELECT masv, dienthoai, dienthoaigiadinh,noisinh FROM table_sinhvien_chitiet');
    }

    public function getSinhVienWithAnhthe()
    {
        return DB::table('table_sinhvien')
            ->select('table_sinhvien.id', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.masv', 'table_sinhvien.ngaysinh', 'table_sinhvien.gioitinh', 'table_khoahoc.khoahoc', 'table_nganh.tenNganh', 'table_lopsh.tenlop', 'table_khoa.tenKhoa')
            ->selectRaw("'' as uutien")
            ->selectRaw("CONCAT(?, '/uploads/sinhvien/', table_sinhvien.masv, '.jpg') AS anhthe", [config('app.url')])
            ->join('table_nganh', 'table_nganh.id', '=', 'table_sinhvien.nganh_id')
            ->join('table_khoa', 'table_khoa.id', '=', 'table_nganh.khoa_it')
            ->join('table_khoahoc', 'table_khoahoc.id', '=', 'table_sinhvien.khoahoc_id')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->get();
    }

    public function getAllMienGiamDescription()
    {
        return DB::select('SELECT DISTINCT(masv), description FROM table_hocphi_miengiam');
    }

    public function getSinhVienFullCombined()
    {
        return DB::table('table_sinhvien')
            ->join('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
            ->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->join('table_nganh', 'table_sinhvien.nganh_id', '=', 'table_nganh.id')
            ->leftJoin('table_nganh as table_nganh_nested', 'table_nganh.id_chuyennganh', '=', 'table_nganh_nested.id')
            ->select(
                'table_sinhvien.masv',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                'table_sinhvien.ngaysinh',
                'table_sinhvien.gioitinh',
                'table_sinhvien.email',
                'table_sinhvien_chitiet.dantoc',
                'table_sinhvien_chitiet.noisinh',
                'table_sinhvien_chitiet.tongiao',
                'table_sinhvien_chitiet.tinh_thanh',
                'table_sinhvien_chitiet.quan_huyen',
                'table_sinhvien_chitiet.xa_phuong',
                'table_sinhvien_chitiet.thon_to',
                'table_sinhvien_chitiet.dia_chi_lien_lac',
                'table_sinhvien_chitiet.email_khac',
                'table_sinhvien_chitiet.cmnd',
                'table_sinhvien_chitiet.ngaycap',
                'table_sinhvien_chitiet.noicap',
                'table_sinhvien_chitiet.cccd',
                'table_sinhvien_chitiet.cccd_ngaycap',
                'table_sinhvien_chitiet.cccd_noicap',
                'table_sinhvien_chitiet.hotencha',
                'table_sinhvien_chitiet.namsinhcha',
                'table_sinhvien_chitiet.dantoc_cha',
                'table_sinhvien_chitiet.cmnd_cha',
                'table_sinhvien_chitiet.nghenghiep_cha',
                'table_sinhvien_chitiet.diachi_cha',
                'table_sinhvien_chitiet.email_cha',
                'table_sinhvien_chitiet.sdt_cha',
                'table_sinhvien_chitiet.hotenme',
                'table_sinhvien_chitiet.namsinhme',
                'table_sinhvien_chitiet.dantoc_me',
                'table_sinhvien_chitiet.cmnd_me',
                'table_sinhvien_chitiet.nghenghiep_me',
                'table_sinhvien_chitiet.diachi_me',
                'table_sinhvien_chitiet.email_me',
                'table_sinhvien_chitiet.sdt_me',
                'table_sinhvien_chitiet.thanhphangiadinh',
                'table_sinhvien_chitiet.dienthoai',
                'table_sinhvien_chitiet.dienthoaigiadinh',
                'table_sinhvien_chitiet.avatar',
                'table_sinhvien_chitiet.facebook',
                'table_sinhvien_chitiet.zalo',
                'table_sinhvien_chitiet.ma_bhyt',
                'table_sinhvien_chitiet.sotaikhoan',
                'table_sinhvien_chitiet.nganhang',
                'table_sinhvien_chitiet.doanthe',
                'table_sinhvien_chitiet.ngayketnap',
                'table_lopsh.tenlop',
                'table_lopsh.khoaK',
                'table_nganh.tennganh as tenchuyennganh',
                'table_nganh_nested.tennganh as tennganh'
            )->get();
    }

    /* ────────────── Batch 5: Hoc Phan, Giang Vien, Don Gia ────────────── */

    public function getHocPhanBasic()
    {
        return DB::select('SELECT id, mahocphan, tenhocphan, soTC FROM table_hocphan');
    }

    public function getHocPhanFull()
    {
        return DB::select('SELECT id, mahocphan, tenhocphan, soTC, khoa FROM table_hocphan');
    }

    public function getGiangVienBasic()
    {
        return DB::select('SELECT id, hodem, ten, chucdanh FROM table_giangvien');
    }

    public function getGiangVienEmail()
    {
        return DB::select('SELECT id, email FROM table_giangvien');
    }

    public function getGiangVienFull()
    {
        return DB::select("SELECT id, hodem, ten, chucdanh, email, phongban_id, '' AS phutrach FROM table_giangvien");
    }

    public function getAllDonVi()
    {
        return DB::select('SELECT id, phutrach_id FROM table_donvi_phongban WHERE duplicate = 0');
    }

    public function getDonGiaHocPhi()
    {
        return DB::select('SELECT * FROM table_hocphi_dongia');
    }

    /**
     * Refresh option and room caches and notify registration mirrors.
     *
     * @return void
     */
    public function cacheOptionData(): void
    {
        $this->storeCacheJson('config/option.json', $this->getAllOptions());
        $this->storeCacheJson('config/table_phong.json', $this->getAllPhong());

        $dkServers = array_filter(array_map('trim', explode(',', setting('cache.dk_servers', 'dk1.vku.udn.vn,dk2.vku.udn.vn,dk3.vku-udn.edu.vn'))));

        foreach ($dkServers as $server) {
            @file_get_contents('http://' . $server . '/admincp/cache-all');
        }
    }

    /**
     * Refresh enrollment workload cache files for a term.
     *
     * @param int|null $namhocId
     * @param int|null $hocky
     *
     * @return void
     */
    public function cacheTongKhoiLuong(?int $namhocId = null, ?int $hocky = null): void
    {
        set_time_limit(0);
        $nh = $this->resolveCurrentTerm($namhocId, $hocky);
        $stringGdtc = CacheHelper::get('config/string_gdtc.json');
        $stringDubi = CacheHelper::get('config/string_tadb.json');

        $this->storeCacheJson("khoiluong/tong_hk{$nh->hocky}_{$nh->id}_lan1.json", $this->getEnrollmentByLanhoc($nh->id, $nh->hocky, $stringGdtc, $stringDubi, 1));
        $this->storeCacheJson("khoiluong/tong_hk{$nh->hocky}_{$nh->id}_lan2.json", $this->getEnrollmentByLanhoc($nh->id, $nh->hocky, $stringGdtc, $stringDubi, 2));
        $this->storeCacheJson("khoiluong/tong_hk{$nh->hocky}_{$nh->id}_gdtc.json", $this->getEnrollmentByHocPhanType($nh->id, $nh->hocky, $stringGdtc));
        $this->storeCacheJson("khoiluong/tong_hk{$nh->hocky}_{$nh->id}_tadb.json", $this->getEnrollmentByHocPhanType($nh->id, $nh->hocky, $stringDubi));
    }

    /**
     * Refresh merged-class enrollment workload cache files for a term.
     *
     * @param int|null $namhocId
     * @param int|null $hocky
     *
     * @return void
     */
    public function cacheTongKhoiLuong2(?int $namhocId = null, ?int $hocky = null): void
    {
        set_time_limit(0);
        $nh = $this->resolveCurrentTerm($namhocId, $hocky);
        $stringGdtc = CacheHelper::get('config/string_gdtc.json');
        $stringDubi = CacheHelper::get('config/string_tadb.json');

        $ds1Filtered = $this->getFilteredEnrollmentForLopSH0($nh->id, $nh->hocky, $stringGdtc, $stringDubi);
        $dstc = $this->getEnrollmentByHocPhanType($nh->id, $nh->hocky, $stringGdtc, false, true);

        $this->storeCacheJson("khoiluong/tong_hk{$nh->hocky}_{$nh->id}_lan1_2.json", $ds1Filtered);
        $this->storeCacheJson("khoiluong/tong_hk{$nh->hocky}_{$nh->id}_gdtc_2.json", $dstc);
    }

    /**
     * Refresh general enrollment workload cache file for a term.
     *
     * @param int|null $namhocId
     * @param int|null $hocky
     * @param bool $filterLopSh0
     *
     * @return void
     */
    public function cacheTongKhoiLuongChung(?int $namhocId = null, ?int $hocky = null, bool $filterLopSh0 = false): void
    {
        set_time_limit(0);
        $nh = $this->resolveCurrentTerm($namhocId, $hocky);
        $dsTong = $this->getEnrollmentChung($nh->id, $nh->hocky, $filterLopSh0);
        $suffix = $filterLopSh0 ? '_chung_2.json' : '_chung.json';

        $this->storeCacheJson("khoiluong/tong_hk{$nh->hocky}_{$nh->id}{$suffix}", $dsTong);
    }

    /**
     * Resolve current term with optional year and semester overrides.
     *
     * @param int|null $namhocId
     * @param int|null $hocky
     *
     * @return object
     */
    private function resolveCurrentTerm(?int $namhocId, ?int $hocky): object
    {
        $nh = $this->getNamhocHienHanhFull();

        if (null !== $namhocId) {
            $nh->id = $namhocId;
        }

        if (null !== $hocky) {
            $nh->hocky = $hocky;
        }

        return $nh;
    }

    /**
     * Store JSON data in the internal cache store.
     *
     * @param string $path
     * @param mixed $data
     *
     * @return void
     */
    private function storeCacheJson(string $path, mixed $data): void
    {
        CacheHelper::put($path, response()->json($data)->getContent());
    }
}
