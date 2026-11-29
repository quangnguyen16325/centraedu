<?php

namespace App\Handler\Home;

use App\Entity\Namhoc;
use App\Entity\Giangvien;
use App\Entity\khungchuongtrinhhocphan;
use App\Service\GiangvienService;
use Illuminate\Support\Facades\DB;

class KhungChuongTrinhHandler
{
    private GiangvienService $giangvienService;

    public function __construct(GiangvienService $giangvienService)
    {
        $this->giangvienService = $giangvienService;
    }

    /**
     * Get the currently-active academic year (hienhanh = 1).
     */
    public function getNhHienHanh()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();
    }

    /**
     * Get all available academic years (trangthai = 0), ordered newest first.
     *
     * @return array
     */
    public function getNamhocList(): array
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->orderBy('nambatdau', 'desc')
            ->orderBy('id', 'desc')
            ->get()
            ->toArray();
    }

    /**
     * Get khung list for a given khoa id.
     */
    public function getKhungByKhoa(int $id): array
    {
        $sql = 'SELECT DISTINCT(a.id), a.*, b.tenKhoa, c.tennganh, d.trinhdo, e.tenHinhThuc, f.khoahoc,
                g.nambatdau, g.namketthuc, a.pdf
                FROM table_khungchuongtrinh AS a, table_khoa AS b, table_nganh AS c,
                     table_khungchuongtrinh_trinhdo AS d, table_khungchuongtrinh_htdaotao AS e,
                     table_khoahoc AS f, table_namhoc_hocky AS g
                WHERE a.id_khoa = b.id AND a.id_nganh = c.id AND a.id_trinhdo = d.id
                  AND a.id_htdaotao = e.id AND a.id_khoahoc = f.id AND a.id_namapdung = g.id
                  AND b.id = ' . $id . ' AND a.manganhts is not null
                ORDER BY id_khoahoc, isKhungnangcao';

        return DB::select($sql);
    }

    /**
     * Get a single khung by its own id.
     */
    public function getKhungById(int $id): array
    {
        $sql = 'SELECT DISTINCT(a.id), a.*, b.tenKhoa, c.tennganh, d.trinhdo, e.tenHinhThuc, f.khoahoc,
                g.nambatdau, g.namketthuc
                FROM table_khungchuongtrinh AS a, table_khoa AS b, table_nganh AS c,
                     table_khungchuongtrinh_trinhdo AS d, table_khungchuongtrinh_htdaotao AS e,
                     table_khoahoc AS f, table_namhoc_hocky AS g
                WHERE a.id_khoa = b.id AND a.id_nganh = c.id AND a.id_trinhdo = d.id
                  AND a.id_htdaotao = e.id AND a.id_khoahoc = f.id AND a.id_namapdung = g.id
                  AND a.id = ' . $id . '
                ORDER BY id_khoahoc, isKhungnangcao';

        return DB::select($sql);
    }

    /**
     * Get all khoa rows.
     */
    public function getAllKhoa(): array
    {
        return DB::select('SELECT * FROM table_khoa');
    }

    /**
     * Get survey/registration stats grouped by hp.
     */
    public function getSurveyStats(): array
    {
        return DB::select(
            'SELECT COUNT(*) AS dem, a.hp_id, a.dot_id, b.tenhocphan
             FROM table_khaosat_chitiet AS a, table_hocphan AS b, table_khaosat AS c
             WHERE a.dot_id = c.id AND a.hp_id = b.id
             GROUP BY a.hp_id ORDER BY dem DESC'
        );
    }

    /**
     * Get survey student list for a hocphan id.
     */
    public function getSurveyStudentList(int $id): array
    {
        $sql = "SELECT a.ngaydangky, a.hp_id, a.dot_id, b.tenhocphan, a.masv, d.hodem, d.ten, d.email
                FROM table_khaosat_chitiet AS a, table_hocphan AS b, table_khaosat AS c, table_sinhvien AS d
                WHERE a.masv = d.masv AND a.dot_id = c.id AND a.hp_id = b.id
                  AND c.loaikhaosat LIKE 'Mở lớp riêng' AND b.id = $id
                ORDER BY 'a.ngaydangky' ASC";

        return DB::select($sql);
    }

    /**
     * Get student TKB for a given masv in current semester.
     */
    public function getStudentTkb(string $masv, int $nhId, int $hocky)
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->leftJoin('table_phong', 'table_phong.tenphong', '=', 'table_lophocphan.phong')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $nhId)
            ->where('table_lophocphan.hocky', $hocky)
            ->select('table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.phong')
            ->get();
    }

    /**
     * Get all khoa records from table_khoa (used for layout).
     */
    public function getAllKhoaTable()
    {
        return DB::table('table_khoa')->get();
    }

    /**
     * Get a khoa by id.
     */
    public function getKhoaById(int $id)
    {
        return DB::table('table_khoa')->where('id', $id)->first();
    }

    /**
     * Get all nganh (khungchuongtrinh) for a khoa.
     */
    public function getAllNganh(int $idKhoa)
    {
        return DB::table('table_khungchuongtrinh')->where('id_khoa', $idKhoa)->get();
    }

    /**
     * Get khung detail joined with nganh, filtered by id and manganhts not null.
     */
    public function getKhungDetail(int $idKhung)
    {
        return DB::table('table_khungchuongtrinh')
            ->join('table_nganh', 'table_khungchuongtrinh.id_nganh', 'table_nganh.id')
            ->where('table_khungchuongtrinh.id', $idKhung)
            ->whereNotNull('table_khungchuongtrinh.manganhts')
            ->select('*', 'table_khungchuongtrinh.id as id_khung')
            ->first();
    }

    /**
     * Get distinct list of hocky in a khung.
     */
    public function getListHocky(int $idKhung)
    {
        return DB::table('table_khungchuongtrinh_hocphan')
            ->select('hocky')
            ->where('id_khung', $idKhung)
            ->DISTINCT()
            ->get();
    }

    /**
     * Get all khung (raw, unordered) for tree building.
     */
    public function getAllKhungList()
    {
        return DB::table('table_khungchuongtrinh')->get();
    }

    /**
     * Get a single khung joined with nganh (no manganhts filter).
     */
    public function getKhungForManage(int $idKhung)
    {
        return DB::table('table_khungchuongtrinh')
            ->join('table_nganh', 'table_khungchuongtrinh.id_nganh', 'table_nganh.id')
            ->where('table_khungchuongtrinh.id', $idKhung)
            ->first();
    }

    /**
     * Get a single khung by id (simple).
     */
    public function getKhungSimple(int $idKhung)
    {
        return DB::table('table_khungchuongtrinh')
            ->where('id', $idKhung)
            ->first();
    }

    /**
     * Get hocphan entry in a khung.
     */
    public function getHocPhanInKhung(int $idHocphan, int $idKhung)
    {
        return DB::table('table_hocphan')
            ->join('table_khungchuongtrinh_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', '=', 'table_hocphan.id')
            ->where('table_khungchuongtrinh_hocphan.id_hocphan', $idHocphan)
            ->where('table_khungchuongtrinh_hocphan.id_khung', $idKhung)
            ->first();
    }

    /**
     * Get hocphan list by an array of ids.
     */
    public function getHocPhanListByIds(array $ids): array
    {
        $result = [];

        foreach ($ids as $value) {
            $hp = DB::table('table_hocphan')->where('id', $value)->first();
            $result[] = $hp;
        }

        return $result;
    }

    /**
     * Get khoiluongkienthuc entries for a khung, with parent resolution.
     */
    public function getKhoiLuongKienThuc(int $idKhung)
    {
        $allKhoiluongkienthuc = DB::table('table_khungchuongtrinh_khoiluongkienthuc_chitiet')
            ->join(
                'table_khungchuongtrinh_khoiluongkienthuc',
                'table_khungchuongtrinh_khoiluongkienthuc_chitiet.id_khoiluongkienthuc',
                'table_khungchuongtrinh_khoiluongkienthuc.id'
            )
            ->where('table_khungchuongtrinh_khoiluongkienthuc_chitiet.id_khung', $idKhung)
            ->get();

        foreach ($allKhoiluongkienthuc as $item) {
            if (0 != $item->isKhoiluongkienthuc) {
                $khktParent = DB::table('table_khungchuongtrinh_khoiluongkienthuc')
                    ->where('id', $item->isKhoiluongkienthuc)
                    ->first();

                if (!$khktParent) {
                    continue;
                }

                $check = true;

                foreach ($allKhoiluongkienthuc as $value) {
                    if ($value->id == $khktParent->id) {
                        $check = false;
                        break;
                    }
                }

                if (true == $check) {
                    $allKhoiluongkienthuc[] = $khktParent;
                }
            }
        }

        return collect($allKhoiluongkienthuc)->sortBy('id');
    }

    /**
     * Update hocphan entry in khung.
     */
    public function updateHocPhanKhung(int $idKhung, int $idHocphan, array $data): void
    {
        $record = khungchuongtrinhhocphan::where('id_khung', $idKhung)
            ->where('id_hocphan', $idHocphan)
            ->first();

        $record->hocky = $data['hocky'];
        $record->id_khung = $idKhung;
        $record->id_hocphan = $idHocphan;
        $record->id_hocphan_thaythe = $data['id_hocphan_thaythe'];
        $record->tienquyet = $data['tienquyet'];
        $record->hoctruoc = $data['hoctruoc'];
        $record->songhanh = $data['songhanh'];
        $record->tuongduong = $data['tuongduong'];
        $record->hocghep = $data['hocghep'];
        $record->tuchon = $data['tuchon'];
        $record->khoikienthuc = $data['khoikienthuc'];
        $record->save();
    }

    /**
     * Get ordered hocphan list for a khung.
     */
    public function getKhungHocphanList(int $idKhung)
    {
        return DB::table('table_khungchuongtrinh_hocphan')
            ->join('table_khungchuongtrinh', 'table_khungchuongtrinh_hocphan.id_khung', 'table_khungchuongtrinh.id')
            ->join('table_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', 'table_hocphan.id')
            ->join('table_khoahoc', 'table_khungchuongtrinh.id_khoahoc', 'table_khoahoc.id')
            ->where('table_khungchuongtrinh_hocphan.id_khung', $idKhung)
            ->orderBy('table_khungchuongtrinh_hocphan.hocky', 'ASC')
            ->orderBy('table_khungchuongtrinh_hocphan.stt', 'ASC')
            ->get();
    }

    /**
     * Get all decuong records.
     */
    public function getAllDecuong()
    {
        return DB::table('table_decuongchitiet')->get();
    }

    /**
     * Check if kehoachgiangday exists for a hocphan in a khung.
     */
    public function checkKehoachgiangday(int $hocphan, int $khung)
    {
        return DB::table('table_decuongchitiet_noidunggiangday')
            ->where('id_hocphan', $hocphan)
            ->where('khungchuongtrinh_id', $khung)
            ->get();
    }

    /**
     * Get a single hocphan by id.
     */
    public function getHocPhanById(int $id)
    {
        return DB::table('table_hocphan')->where('id', $id)->first();
    }

    /**
     * Get hocphan_thaythe list for a khung.
     */
    public function getHocphanThaythe(int $idKhung)
    {
        return DB::table('table_khungchuongtrinh_hocphan')
            ->join('table_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', 'table_hocphan.id')
            ->where('table_khungchuongtrinh_hocphan.id_khung', $idKhung)
            ->where('table_khungchuongtrinh_hocphan.id_hocphan_thaythe', '!=', '')
            ->orderBy('table_khungchuongtrinh_hocphan.hocky', 'ASC')
            ->get();
    }

    /**
     * Get a single decuong by id_decuong.
     */
    public function getDecuongDetails(string $idDecuong)
    {
        return DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->where('id_decuong', $idDecuong)
            ->first();
    }

    /**
     * Get danhsach danhgiahocphan for a khung.
     */
    public function getDanhsachDanhgiahocphan(int $idKhung)
    {
        return DB::table('table_danhgiahocphan')
            ->select('id_hocphan', 'khungchuongtrinh')
            ->where('khungchuongtrinh', $idKhung)
            ->distinct()
            ->get();
    }

    /**
     * Get danhsach kehoachgiangday for a khung.
     */
    public function getDanhsachKehoachgiangday(int $idKhung)
    {
        return DB::table('table_decuongchitiet_noidunggiangday')
            ->select('id_hocphan', 'khungchuongtrinh_id')
            ->where('khungchuongtrinh_id', $idKhung)
            ->distinct()
            ->get();
    }

    /**
     * Get nambatdau of the applied namhoc for a khung.
     */
    public function getNamhocHientai(int $idKhung): ?int
    {
        $row = DB::table('table_khungchuongtrinh')
            ->join('table_namhoc_hocky', 'table_khungchuongtrinh.id_namapdung', 'table_namhoc_hocky.id')
            ->where('table_khungchuongtrinh.id', $idKhung)
            ->first();

        return $row ? (int)$row->nambatdau : null;
    }

    /**
     * Get decuong list for a hocphan (for test/nhanban).
     */
    public function getDecuongForHocphan(int $idHocphan)
    {
        return DB::table('table_decuongchitiet')
            ->select('mahocphan', 'tenhocphan', 'hodem', 'ten', 'tenKhoa', 'tenkhungchuongtrinh', 'id_decuong', 'nambatdau')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->join('table_khoa', 'table_khoa.id', 'table_decuongchitiet.khoaphutrach')
            ->join('table_khungchuongtrinh', 'table_khungchuongtrinh.id', 'table_decuongchitiet.khungchuongtrinh')
            ->join('table_namhoc_hocky', 'table_khungchuongtrinh.id_namapdung', 'table_namhoc_hocky.id')
            ->where('table_decuongchitiet.id_hocphan', $idHocphan)
            ->DISTINCT()
            ->get();
    }

    /**
     * Build a nested tree of khung (ordered by parent).
     */
    public function data_khungchuongtrinh($data, int $parentId = 0, int $level = 0): array
    {
        $result = [];

        foreach ($data as $item) {
            if ($item->isKhungnangcao == $parentId) {
                $item->level = $level;
                $item->hasChild = 0;
                $result[] = $item;
                $child = $this->data_khungchuongtrinh($data, $item->id, $level + 1);

                if ($child) {
                    $item->hasChild = 1;
                    $result = array_merge($result, $child);
                }
            }
        }

        return $result;
    }

    /**
     * Build a nested tree of khoiluongkienthuc.
     */
    public function data_khoiluongkienthuc($data, int $parentId = 0, int $level = 0): array
    {
        $result = [];

        foreach ($data as $item) {
            if ($item->isKhoiluongkienthuc == $parentId) {
                $item->level = $level;
                $result[] = $item;
                $child = $this->data_khoiluongkienthuc($data, $item->id, $level + 1);

                if ($child) {
                    $item->hasChild = 1;
                    $result = array_merge($result, $child);
                }
            }
        }

        return $result;
    }

    /**
     * Get giangvien by username.
     */
    public function getGiangVienByUsername(string $username)
    {
        return $this->giangvienService->findByUsername($username, ['id', 'hodem', 'ten', 'email']);
    }

    /**
     * Get aggregated TKB slots for a list of students.
     */
    public function getAggregatedStudentTkbSlots(array $studentList, int $nhId, int $hocky): array
    {
        $hoc = [];

        foreach ($studentList as $k) {
            $lophocphan = $this->getStudentTkb($k->masv, $nhId, $hocky);

            foreach ($lophocphan as $lhp) {
                $slot = $lhp->thu . '_' . $lhp->tiet;

                if (!in_array($slot, $hoc)) {
                    $hoc[] = $slot;
                }
            }
        }

        sort($hoc);

        return $hoc;
    }
}
