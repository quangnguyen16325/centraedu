<?php

namespace App\Handler\Khoa;

use Illuminate\Support\Facades\DB;
use App\Entity\Namhoc;
use App\Entity\Sinhvien;
use App\Entity\Lophocphan;
use App\Entity\Giangvien;
use Carbon\Carbon;

class LophocphanHandler
{
    public function getNamHocHienHanh()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();
    }

    public function getNamHocList()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->orderBy('nambatdau', 'desc')
            ->get()
            ->toArray();
    }

    public function getDsLopHpDiemDanh($idNamHoc, $hocKy, $today)
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.hocky', $hocKy)
            ->where('table_lophocphan.namhoc', $idNamHoc)
            ->where('table_lophocphan.thu', $today)
            ->whereNotIn('table_lophocphan.id_hocphan', [8, 18, 33, 50, 63])
            ->orderBy('tenlop')
            ->select('table_lophocphan.id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten')
            ->get();
    }

    public function getDiemDanhLopByDate($currentDate)
    {
        return DB::table('table_lophocphan')
            ->join('table_diemdanh', 'table_diemdanh.idlop', '=', 'table_lophocphan.id')
            ->whereDate('table_diemdanh.ngaynghi', $currentDate)
            ->groupBy('table_lophocphan.id')
            ->select('table_lophocphan.id')
            ->get();
    }

    public function getDiemDanhDayDuByDate($currentDate)
    {
        return DB::table('table_lophocphan')
            ->join('table_diemdanh', 'table_diemdanh.idlop', '=', 'table_lophocphan.id')
            ->whereDate('table_diemdanh.ngaynghi', $currentDate)
            ->where('table_diemdanh.trangthai', '1')
            ->groupBy('table_lophocphan.id')
            ->select('table_lophocphan.id')
            ->get();
    }

    public function getDsVangFull($namhocId, $hocky)
    {
        return DB::select("SELECT a.ngaynghi, CONCAT(b.hodem,' ', b.ten) AS hoten, b.masv, b.email, c.tenlop, d.tenlop AS tenlopsh FROM table_diemdanh AS a, table_sinhvien AS b, table_lophocphan AS c, table_lopsh AS d WHERE a.masv = b.masv AND a.idlop = c.id AND b.lopsh_id = d.id  AND c.namhoc = ? AND c.hocky = ? AND a.trangthai = 0 ", [$namhocId, $hocky]);
    }

    public function getDsVangHomNay($currentDate)
    {
        return collect(DB::select("SELECT a.ngaynghi, CONCAT(b.hodem,' ', b.ten) AS hoten, b.masv, c.tenlop, d.tenlop AS tenlopsh FROM table_diemdanh AS a, table_sinhvien AS b, table_lophocphan AS c, table_lopsh AS d WHERE a.masv = b.masv AND a.idlop = c.id AND b.lopsh_id = d.id  AND DATE(a.ngaynghi) = ?  AND a.trangthai = 0", [$currentDate]));
    }

    /**
     * Lấy thông tin lớp sinh hoạt theo id
     */
    public function getLopShById($id)
    {
        return DB::table('table_lopsh')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lopsh.gv_id')
            ->where('trangthai', 0)
            ->where('table_lopsh.id', $id)
            ->select('table_lopsh.id', 'table_lopsh.tenlop', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten')
            ->orderBy('table_lopsh.tenlop')
            ->first();
    }

    /**
     * Lấy DS sinh viên vắng theo lớp sinh hoạt (điểm danh)
     */
    public function getDsSvDiemDanhByLopSh($lopshId, $namhocId, $hocky)
    {
        return DB::table('table_sinhvien')
            ->join('table_diemdanh', 'table_diemdanh.masv', '=', 'table_sinhvien.masv')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_diemdanh.idlop')
            ->where('lopsh_id', $lopshId)
            ->where('namhoc', $namhocId)
            ->where('hocky', $hocky)
            ->select(
                'table_sinhvien.id',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                'table_sinhvien.masv',
                'table_sinhvien.ngaysinh',
                DB::raw('COUNT(table_diemdanh.idlop) as lannghi')
            )
            ->groupBy('table_sinhvien.masv')
            ->orderBy('table_sinhvien.masv')
            ->get();
    }

    /**
     * Lấy chi tiết vắng của một sinh viên
     */
    public function getChiTietVangSV($masv, $namhocId, $hocky)
    {
        return DB::table('table_sinhvien')
            ->join('table_diemdanh', 'table_diemdanh.masv', '=', 'table_sinhvien.masv')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_diemdanh.idlop')
            ->where('table_sinhvien.masv', $masv)
            ->where('namhoc', $namhocId)
            ->where('hocky', $hocky)
            ->select('table_diemdanh.ngaynghi', 'table_diemdanh.idlop', 'table_lophocphan.tenlop')
            ->orderBy('table_sinhvien.masv')
            ->get();
    }

    /**
     * Lấy thông tin sinh viên theo mã SV
     */
    public function getInfoSinhVien($masv)
    {
        return Sinhvien::query()
            ->select('table_sinhvien.id', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.masv', 'table_sinhvien.ngaysinh')
            ->where('masv', $masv)
            ->first();
    }

    /**
     * Lấy danh sách lớp sinh hoạt
     */
    public function getDsLopSh()
    {
        return DB::table('table_lopsh')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lopsh.gv_id')
            ->where('trangthai', 0)
            ->select('table_lopsh.id', 'table_lopsh.tenlop', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten')
            ->orderBy('table_lopsh.tenlop')
            ->get();
    }

    /**
     * Lấy DS lớp học phần theo năm học và học kỳ (có filter thu, sapxep)
     */
    public function getDsLopHP($nhId, $hocky, $thu = null, $sapxep = null)
    {
        $q = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->leftJoin('table_giangvien AS second', 'second.id', '=', 'table_lophocphan.id_gv2')
            ->where('table_lophocphan.hocky', $hocky)
            ->where('table_lophocphan.namhoc', $nhId);

        if ('' != $thu) {
            $q = $q->where('table_lophocphan.thu', $thu);
        }

        if ('' != $sapxep) {
            if ('sapxep_hocphan' == $sapxep) {
                $q = $q->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_giangvien' == $sapxep) {
                $q = $q->orderBy('id_gv', 'ASC')->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_phong' == $sapxep) {
                $q = $q->orderBy('phong', 'ASC')->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_ngaytao' == $sapxep) {
                $q = $q->orderBy('id', 'DESC')->orderBy('tenlop', 'ASC');
            }
        } else {
            $q = $q->orderBy('tenlop', 'ASC');
        }

        return $q->select(
            'table_lophocphan.id',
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
            'second.ten AS ten2'
        )->get();
    }

    /**
     * Lấy DS lớp Tiếng Anh
     */
    public function getDsLopTiengAnh()
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.hocky', 0)
            ->where('table_lophocphan.namhoc', 0)
            ->where('table_lophocphan.tenlop', 'LIKE', 'Tiếng Anh%')
            ->orderBy('tenlop')
            ->select('table_lophocphan.id', 'table_giangvien.email', 'table_lophocphan.id_hocphan AS hocphan_id', 'table_lophocphan.lhp_id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten')
            ->get();
    }

    /**
     * Lấy DS lớp GDQP
     */
    public function getDsLopGDQP()
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.hocky', 0)
            ->where('table_lophocphan.namhoc', 0)
            ->where('table_lophocphan.tenlop', 'LIKE', 'Giáo dục quốc phòng%')
            ->orderBy('tenlop')
            ->select('table_lophocphan.id', 'table_giangvien.email', 'table_lophocphan.id_hocphan AS hocphan_id', 'table_lophocphan.lhp_id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten')
            ->get();
    }

    /**
     * Cập nhật điểm A cho SV miễn Tiếng Anh trong một lớp
     */
    public function chodiemDsLopTiengAnh($id)
    {
        DB::update('update table_svlophocphan SET diem = ?, diem_phu = ?, namhoc=?, hocky=?, diemt4 = 4, diemt10=10, diemchu= ?, trangthai = 0 WHERE idlop=?', ['10,10,10,10,', '10,10,10,10,', 0, 0, 'A', $id]);
    }

    /**
     * Lấy thông tin giảng viên theo email
     */
    public function getGiangVienByEmail($email)
    {
        return Giangvien::query()->select('id', 'hodem', 'ten')->where('email', $email)->first();
    }

    /**
     * Lấy thông tin giảng viên theo username
     */
    public function getGiangVienByUsername($username)
    {
        return Giangvien::query()->select('id', 'hodem', 'ten')->where('username', $username)->first();
    }

    /**
     * Lấy thông tin lớp học phần theo id
     */
    public function getLopHPById($id, $extraFields = [])
    {
        $fields = array_merge(['id', 'tenlop', 'id_gv', 'namhoc', 'hocky'], $extraFields);

        return Lophocphan::query()->select($fields)->where('id', $id)->first();
    }

    /**
     * Lấy trọng số lớp học phần
     */
    public function getTrongsoByLopHP($id)
    {
        return DB::table('table_trongso')
            ->leftjoin(DB::raw('(select * from table_trongso_lhp where id_lhp=' . (int)$id . ') as b'), 'table_trongso.ID', '=', 'b.id_trongso')
            ->select('table_trongso.tentrongso', 'table_trongso.matrongso', 'b.id_trongso', 'b.trongso')
            ->get();
    }

    /**
     * Lưu hoặc cập nhật một trọng số cho lớp học phần
     */
    public function upsertTrongso($idLhp, $idTrongso, $value)
    {
        $existing = DB::select('SELECT * FROM table_trongso_lhp WHERE id_lhp=? AND id_trongso=?', [$idLhp, $idTrongso]);

        if (0 == count($existing)) {
            DB::update('insert into table_trongso_lhp(trongso,id_lhp, id_trongso) VALUES(?,?,?)', [$value, $idLhp, $idTrongso]);
        } else {
            DB::update('update table_trongso_lhp set trongso = ? where id_lhp =? and id_trongso = ?', [$value, $idLhp, $idTrongso]);
        }
    }

    /**
     * Lấy id_hocphan của lớp học phần
     */
    public function getHocPhanIdOfLopHP($id)
    {
        $result = DB::select('SELECT id_hocphan FROM table_lophocphan WHERE id = ? ', [$id]);

        return count($result) > 0 ? $result[0]->id_hocphan : null;
    }

    /**
     * Lấy DS sinh viên trong lớp học phần (cho màn hình thêm SV)
     */
    public function getDsSvTrongLopHP($idLop)
    {
        return DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_svlophocphan.idlop', $idLop)
            ->orderBy('table_svlophocphan.masv')
            ->orderBy('table_sinhvien.ten', 'asc')
            ->orderBy('table_sinhvien.hodem', 'ASC')
            ->select('table_svlophocphan.id AS svlophpid', 'table_svlophocphan.lanhoc', 'table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_lopsh.tenlop', 'table_sinhvien.email')
            ->get();
    }

    /**
     * Lấy DS sinh viên trong lớp học phần (đã xác nhận, trangthai=0)
     */
    public function getDsSvXacNhanTrongLopHP($idLop)
    {
        return DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_svlophocphan.idlop', $idLop)
            ->where('table_svlophocphan.trangthai', 0)
            ->orderBy('table_svlophocphan.masv')
            ->orderBy('table_sinhvien.ten', 'asc')
            ->orderBy('table_sinhvien.hodem', 'ASC')
            ->select('table_sinhvien.ten', 'table_lopsh.tenlop', 'table_sinhvien.email', 'table_sinhvien.masv')
            ->get();
    }

    /**
     * Kiểm tra sinh viên có hợp lệ không
     */
    public function checkSinhVienTonTai($masv)
    {
        return DB::select('SELECT * FROM table_sinhvien WHERE masv=?', [$masv]);
    }

    /**
     * Kiểm tra SV có bị xử lý học vụ không
     */
    public function checkHocVuKetQua($masv)
    {
        return DB::select('SELECT * FROM table_hocvu_ketqua WHERE masv=?  AND type != 7', [$masv]);
    }

    /**
     * Kiểm tra SV đã có trong lớp học phần chưa
     */
    public function checkSvDaTrongLopHP($idLop, $masv)
    {
        return DB::select('SELECT * FROM table_svlophocphan WHERE idlop=? AND masv=?', [$idLop, $masv]);
    }

    /**
     * Lấy thông tin TKB của lớp học phần (tuan, thu, tiet)
     */
    public function getTKBLopHP($id)
    {
        return DB::select('SELECT tuan,thu,tiet FROM table_lophocphan WHERE id= ?', [$id]);
    }

    /**
     * Lấy tất cả môn học của SV trong kỳ
     */
    public function getCacMonHocSvTrongKy($masv, $hocky, $namhoc)
    {
        return DB::select('SELECT b.tuan,b.thu,b.tiet, b.tenlop FROM table_svlophocphan AS a, table_lophocphan AS b WHERE a.idlop = b.id AND a.masv=? AND a.hocky=? AND a.namhoc=?', [$masv, $hocky, $namhoc]);
    }

    /**
     * Kiểm tra SV đã học học phần này lần nào chưa
     */
    public function kiemTraHocPhanSV($masv, $id)
    {
        return DB::select('SELECT c.masv, c.id AS dem, d.hocky, d.namhoc FROM table_svlophocphan AS c, table_lophocphan AS d WHERE c.idlop = d.id AND c.masv like ? AND c.hocphan_id = (SELECT id_hocphan FROM table_lophocphan WHERE id = ?) AND d.lhp_id is null', [$masv, $id]);
    }

    /**
     * Kiểm tra lớp thực hành
     */
    public function kiemTraLopThucHanh($id)
    {
        return DB::select('SELECT id FROM table_lophocphan WHERE id = ? AND lhp_id is not null', [$id]);
    }

    /**
     * Kiểm tra trạng thái đăng ký của SV trong kỳ
     */
    public function kiemTraTrangThaiDK($masv, $namhoc, $hocky)
    {
        return DB::select('SELECT COUNT(id) as count FROM table_svlophocphan WHERE masv LIKE ? AND namhoc = ? and hocky = ? AND (trangthai = 1 OR trangthai = 0)', [$masv, $namhoc, $hocky]);
    }

    /**
     * Thêm SV vào lớp học phần
     */
    public function themSvVaoLopHP($idLop, $hocphanId, $masv, $namhoc, $hocky, $lanhoc, $diem, $trangthai)
    {
        DB::update(
            'insert into table_svlophocphan(idlop, hocphan_id, masv,namhoc,hocky,lanhoc, diem, diem_phu, trangthai, thoigiandk) VALUES(?,?,?,?,?,?, ?, ?, ?, ?)',
            [$idLop, $hocphanId, $masv, $namhoc, $hocky, $lanhoc, $diem, $diem, $trangthai, Carbon::now()]
        );
    }

    /**
     * Xóa SV khỏi lớp học phần (1 bản ghi)
     */
    public function xoaSvKhoiLopHP($id, $hocky, $namhoc)
    {
        DB::update('DELETE FROM table_svlophocphan WHERE id=' . (int)$id . ' AND hocky = ' . (int)$hocky . ' AND namhoc = ' . (int)$namhoc);
    }

    /**
     * Xóa tất cả SV khỏi lớp học phần
     */
    public function xoaAllSvKhoiLopHP($idLop, $hocky, $namhoc)
    {
        DB::update('DELETE FROM table_svlophocphan WHERE idlop=' . (int)$idLop . ' AND hocky = ' . (int)$hocky . ' AND namhoc = ' . (int)$namhoc);
    }

    /**
     * Lấy thông tin SV trong lớp học phần để chuyển lớp
     */
    public function getSvLopHPForChuyen($svlophpId)
    {
        return DB::select('SELECT a.id AS svlophpid, a.*, b.* FROM table_svlophocphan AS a, table_sinhvien AS b WHERE a.masv = b.masv AND a.id = ? ', [$svlophpId]);
    }

    /**
     * Lấy DS lớp học phần có cùng học phần để chuyển
     */
    public function getDsLopHPCungHocPhan($namhoc, $hocky, $hocphanId)
    {
        return DB::select("SELECT a.id AS lhp_id, a.*, b.*, a.id AS idlop FROM table_lophocphan AS a, table_giangvien AS b WHERE a.id_gv = b.id AND namhoc = $namhoc AND hocky = $hocky AND a.id_hocphan = " . (int)$hocphanId);
    }

    /**
     * Chuyển SV sang lớp học phần khác
     */
    public function chuyenSvLopHP($idLop, $hocphanId, $svLophpId)
    {
        DB::update('update table_svlophocphan SET idlop = ?, hocphan_id =?  WHERE id = ?', [$idLop, $hocphanId, $svLophpId]);
    }

    /**
     * Thêm nhanh SV vào lớp học phần (không kiểm tra trùng TKB)
     */
    public function themNhanhSvVaoLopHP($idLop, $hocphanId, $masv, $namhoc, $hocky, $lanhoc)
    {
        $diem = ',,,,';
        DB::update(
            'insert into table_svlophocphan(idlop, hocphan_id, masv,namhoc,hocky,lanhoc, diem, diem_phu, thoigiandk) VALUES(?,?,?,?,?,?, ?, ?, ?)',
            [$idLop, $hocphanId, $masv, $namhoc, $hocky, $lanhoc, $diem, $diem, Carbon::now()]
        );
    }

    /**
     * Lấy thông tin chi tiết lớp học phần kèm học phần và giảng viên (để edit)
     */
    public function getLopHPDetailForEdit($id)
    {
        return DB::table('table_lophocphan')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.id', $id)
            ->select(
                'table_giangvien.id',
                'table_giangvien.ten',
                'table_lophocphan.id_gv',
                'table_hocphan.tenhocphan',
                'table_lophocphan.id_hocphan',
                'table_lophocphan.lhp_id',
                'table_lophocphan.id_gv2',
                'table_hocphan.id',
                'tenlop',
                'soluong',
                'tuan',
                'thu',
                'tiet',
                'username',
                'phong'
            )
            ->first();
    }

    /**
     * Thêm lớp học phần mới
     */
    public function themLopHP($tenlop, $idHocphan, $lhpId, $idGv, $namhocId, $hocky, $tuan, $phong, $thu, $tiet)
    {
        DB::update(
            'insert into table_lophocphan(tenlop, id_hocphan, lhp_id, id_gv, namhoc, hocky, tuan , phong , thu , tiet, trangthai) VALUES(?,?, ?,?,?,?,?,?,?,?, ?) ',
            [$tenlop, $idHocphan, $lhpId, $idGv, $namhocId, $hocky, $tuan, $phong, $thu, $tiet, 2]
        );

        return DB::getPdo()->lastInsertId();
    }

    /**
     * Cập nhật lớp học phần
     */
    public function capNhatLopHP($id, $tenlop, $idHocphan, $lhpId, $idGv, $idGv2, $tuan, $phong, $thu, $tiet)
    {
        DB::update(
            'update table_lophocphan SET tenlop = ?, id_hocphan = ?,lhp_id = ?, id_gv = ?, id_gv2 = ?, tuan = ?, phong = ?, thu = ?, tiet = ? WHERE id=?',
            [$tenlop, $idHocphan, $lhpId, $idGv, $idGv2, $tuan, $phong, $thu, $tiet, $id]
        );
    }

    // ---------------------------------------------------------------------------
    // DoAn methods
    // ---------------------------------------------------------------------------

    /**
     * Lấy DS sinh viên trong lớp đồ án theo hocphan_id (join doan)
     */
    public function getDsSvLopDoAn($hocphanId)
    {
        return DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->join('table_doan', 'table_doan.sv_lophocphan_id', '=', 'table_svlophocphan.id')
            ->where('table_svlophocphan.hocphan_id', $hocphanId)
            ->orderBy('table_svlophocphan.masv')
            ->orderBy('table_sinhvien.ten', 'asc')
            ->orderBy('table_sinhvien.hodem', 'ASC')
            ->select('table_doan.*', 'table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_lopsh.tenlop', 'table_sinhvien.email')
            ->get();
    }

    /**
     * Lấy DS lớp học phần đồ án (có trọng số 0.5 hoặc 0.3, loại trừ hp không phải đồ án)
     *
     * @param object $nhHienhanh Năm học hiện hành (->id, ->hocky)
     * @param int|null $hocphanId Lọc theo id học phần (null = lấy tất)
     * @param bool $strictJoinDoanCd true = inner join, false = left join với table_doan_caidat
     * @param bool $orderByTenlop Sắp xếp theo tên lớp
     * @param bool $withEmail Thêm cột email giảng viên vào select
     */
    public function getDsLopHPDoAn($nhHienhanh, $hocphanId = null, bool $strictJoinDoanCd = true, bool $orderByTenlop = false, bool $withEmail = false)
    {
        $excludedHocphan = [8, 18, 33, 50, 63];

        $q = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->whereNotIn('table_lophocphan.id_hocphan', $excludedHocphan)
            ->where('table_lophocphan.namhoc', ($nhHienhanh->id ?? null))
            ->where('table_lophocphan.hocky', ($nhHienhanh->hocky ?? null))
            ->join('table_trongso_lhp', 'table_trongso_lhp.id_lhp', '=', 'table_lophocphan.id')
            ->where('table_trongso_lhp.id_trongso', '=', 1)
            ->where(function ($query) {
                $query->where('table_trongso_lhp.trongso', '=', 0.5)
                    ->orWhere('table_trongso_lhp.trongso', '=', 0.3);
            });

        if ($strictJoinDoanCd) {
            $q->join('table_doan_caidat', 'table_doan_caidat.doan_id', '=', 'table_lophocphan.id');
        } else {
            $q->leftJoin('table_doan_caidat', 'table_doan_caidat.doan_id', '=', 'table_lophocphan.id');
        }

        if (null !== $hocphanId) {
            $q->where('table_lophocphan.id_hocphan', '=', $hocphanId);
        }

        if ($orderByTenlop) {
            $q->orderBy('tenlop');
        }

        $selectFields = [
            'table_lophocphan.id',
            'table_lophocphan.lhp_id',
            'tenlop',
            'soluong',
            'tuan',
            'phong',
            'thu',
            'tiet',
            'table_lophocphan.ghichu',
            'chucdanh',
            'hodem',
            'ten',
            'thoigianxacnhan',
            'thoigiannop',
        ];

        if ($withEmail) {
            $selectFields[] = 'email';
        }

        return $q->select($selectFields)->get();
    }

    /**
     * Lấy DS đồ án chi tiết (tất cả lớp, sắp xếp theo tên lớp) — dùng cho getDoAnChiTiet
     */
    public function getDsDoAnChiTiet($nhHienhanh)
    {
        return $this->getDsLopHPDoAn($nhHienhanh, null, false, true, false);
    }

    /**
     * Bulk insert table_doan cho tất cả SV trong lớp (theo idlop) nếu chưa tồn tại
     */
    public function bulkInsertDoAnByLop(int $idlop): void
    {
        $danhsachchitiet = DB::select('SELECT * FROM table_svlophocphan WHERE idlop=?', [$idlop]);

        foreach ($danhsachchitiet as $d) {
            $sv = DB::select('SELECT COUNT(*) AS count FROM table_doan WHERE sv_lophocphan_id = ?', [$d->id]);

            if (0 == $sv[0]->count) {
                DB::update('insert into table_doan(sv_lophocphan_id) VALUES(?)', [$d->id]);
            }
        }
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
    public function getTheoryClassIdByName(string $tenlop, $hocky, $namhoc): int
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

    /**
     * Load dropdown options for editing a class section.
     *
     * @param mixed $namhoc
     * @param mixed $hocky
     *
     * @return array
     */
    public function getEditLhpDropdownData($namhoc, $hocky): array
    {
        return [
            'dshp' => DB::select('SELECT * FROM table_hocphan WHERE trangthai = 0 ORDER BY tenhocphan'),
            'giangviens' => DB::select('SELECT * FROM table_giangvien ORDER BY ten'),
            'phongs' => DB::select('SELECT * FROM table_phong ORDER BY tenphong'),
            'loplythuyets' => DB::select(
                'SELECT a.* FROM table_lophocphan AS a WHERE a.lhp_id is null AND a.namhoc = ? AND a.hocky = ? ORDER BY a.tenlop',
                [$namhoc, $hocky]
            ),
        ];
    }
}
