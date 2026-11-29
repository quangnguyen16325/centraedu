<?php

namespace App\Handler\Khoa;

use App\Entity\Dotnhapdiem;
use App\Entity\Lophocphan;
use App\Entity\TrongsoLHP;
use Illuminate\Support\Facades\DB;

class LophocphanDoAnHandler
{
    // -------------------------------------------------------------------------
    // LHP Do An CRUD
    // -------------------------------------------------------------------------

    /**
     * Lấy thông tin LHP đồ án để chỉnh sửa (join giangvien + hocphan)
     */
    public function getLhpDoAnForEdit(int $id): mixed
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
     * Tạo mới LHP đồ án
     */
    public function createLhpDoAn(
        string $tenlop,
        int $idHocphan,
        int $idGv,
        string $namhoc,
        string $hocky,
        string $tuan,
        string $phong,
        string $thu,
        string $tiet
    ): int {
        DB::update(
            'insert into table_lophocphan(tenlop, id_hocphan, lhp_id, id_gv, namhoc, hocky, tuan, phong, thu, tiet) VALUES(?,?,?,?,?,?,?,?,?,?)',
            [$tenlop, $idHocphan, $idHocphan, $idGv, $namhoc, $hocky, $tuan, $phong, $thu, $tiet]
        );

        return (int)DB::getPdo()->lastInsertId();
    }

    /**
     * Cập nhật LHP đồ án
     */
    public function updateLhpDoAn(
        int $id,
        string $tenlop,
        int $idHocphan,
        int $idGv,
        string $namhoc,
        string $hocky,
        string $tuan,
        string $phong,
        string $thu,
        string $tiet
    ): void {
        DB::update(
            'update table_lophocphan SET tenlop=?, id_hocphan=?, lhp_id=?, id_gv=?, namhoc=?, hocky=?, tuan=?, phong=?, thu=?, tiet=? WHERE id=?',
            [$tenlop, $idHocphan, $idHocphan, $idGv, $namhoc, $hocky, $tuan, $phong, $thu, $tiet, $id]
        );
    }

    // -------------------------------------------------------------------------
    // Danh sách sinh viên trong LHP đồ án
    // -------------------------------------------------------------------------

    /**
     * Danh sách sinh viên trong LHP đồ án (dùng cho getThemSVLHPDoAn)
     */
    public function getStudentsInLhpDoAn(int $idLop): mixed
    {
        return DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->join('table_doan', 'table_doan.sv_lophocphan_id', '=', 'table_svlophocphan.id')
            ->where('table_svlophocphan.idlop', $idLop)
            ->orderBy('table_svlophocphan.masv')
            ->orderBy('table_sinhvien.ten', 'asc')
            ->orderBy('table_sinhvien.hodem', 'ASC')
            ->select(
                'table_svlophocphan.id AS svlophpid',
                'table_doan.*',
                'table_sinhvien.masv',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                'table_lopsh.tenlop',
                'table_sinhvien.email'
            )
            ->get();
    }

    /**
     * Lấy LHP và id_hocphan từ table_lophocphan
     */
    public function getLhpById(int $id): mixed
    {
        return Lophocphan::query()
            ->select('id', 'tenlop', 'id_gv', 'sent', 'namhoc', 'hocky')
            ->where('id', $id)
            ->first();
    }

    /**
     * Lấy id_hocphan từ table_lophocphan
     */
    public function getHocphanIdByLhp(int $id): ?int
    {
        $row = DB::select('SELECT id_hocphan FROM table_lophocphan WHERE id = ?', [$id]);

        return isset($row[0]) ? (int)$row[0]->id_hocphan : null;
    }

    // -------------------------------------------------------------------------
    // Thêm SV vào LHP đồ án (postThemSVLHPDoAn)
    // -------------------------------------------------------------------------

    /**
     * Thêm danh sách sinh viên vào LHP đồ án
     * Trả về ['added' => int, 'doan_added' => int, 'error' => string]
     */
    public function addStudentsToLhpDoAn(
        int $lhpId,
        string $listsv,
        int $lanhoc,
        int $hocphanId,
        string $namhoc,
        string $hocky
    ): array {
        $masv = explode(PHP_EOL, $listsv);
        $ii = 0;
        $iii = 0;
        $error = '';

        foreach ($masv as $s) {
            $s = trim($s);

            if ('' === $s) {
                continue;
            }

            $s = strtoupper($s);
            $dacosv = DB::select('SELECT * FROM table_sinhvien WHERE masv=?', [$s]);

            if (0 === count($dacosv)) {
                $error .= "<span style='color: red'><b>Lỗi: </b>Mã SV " . $s . ' không có trên hệ thống</span><br/>';
                continue;
            }

            $dacosv = DB::select('SELECT * FROM table_hocvu_ketqua WHERE masv=?', [$s]);

            if (count($dacosv) > 0) {
                $error .= "<span style='color: red'><b>Lỗi: </b>Mã SV " . $s . ' đã bị xử lý học vụ, ' . $dacosv[0]->status . '</span><br/>';
                continue;
            }

            $daco = DB::select('SELECT * FROM table_svlophocphan WHERE idlop=? AND masv=?', [$lhpId, $s]);

            if (count($daco) > 0) {
                continue;
            }

            $dacosv = DB::select('SELECT * FROM table_sinhvien WHERE masv=?', [$s]);

            if (0 === count($dacosv)) {
                $error .= "<span style='color: red'><b>Lỗi: </b>Mã SV " . $s . ' không có trên hệ thống</span><br/>';
                continue;
            }

            // Tính lần học
            if (1 === $lanhoc) {
                $lanhoc = $this->calculateLanhoc($lhpId, $s, $namhoc, $hocky, $lanhoc);
            }

            $dacosv = DB::select('SELECT * FROM table_hocvu_ketqua WHERE masv=?', [$s]);

            if (count($dacosv) > 0) {
                $error .= "<span style='color: red'><b>Lỗi: </b>Mã SV " . $s . ' đã bị xử lý học vụ, ' . $dacosv[0]->status . '</span><br/>';
                continue;
            }

            $daco = DB::select('SELECT * FROM table_svlophocphan WHERE idlop=? AND masv=?', [$lhpId, $s]);

            if (0 === count($daco)) {
                $diem = ',,,,';
                DB::update(
                    'insert into table_svlophocphan(idlop, hocphan_id, masv, namhoc, hocky, lanhoc, diem, diem_phu, trangthai) VALUES(?,?,?,?,?,?,?,?,?)',
                    [$lhpId, $hocphanId, $s, $namhoc, $hocky, $lanhoc, $diem, $diem, 1]
                );
                $svLhpId = (int)DB::getPdo()->lastInsertId();
                $sv = DB::select('SELECT COUNT(*) AS count FROM table_doan WHERE sv_lophocphan_id = ?', [$svLhpId]);
                $ii++;

                if (0 === (int)$sv[0]->count) {
                    DB::update('insert into table_doan(sv_lophocphan_id) VALUES(?)', [$svLhpId]);
                    $iii++;
                }
            } else {
                $error .= "<span style='color: red'><b>Lỗi: </b>Mã SV " . $s . ' đã có trong lớp học phần đồ án này rồi</span><br/>';
            }
        }

        return ['added' => $ii, 'doan_added' => $iii, 'error' => $error];
    }

    /**
     * Tính lần học dựa vào lịch sử học
     */
    private function calculateLanhoc(int $lhpId, string $masv, string $namhoc, string $hocky, int $defaultLanhoc): int
    {
        if (1 !== $defaultLanhoc) {
            return $defaultLanhoc;
        }

        $kiemtrahocphan = DB::select(
            'SELECT c.masv, c.id AS dem, d.hocky, d.namhoc FROM table_svlophocphan AS c, table_lophocphan AS d WHERE c.idlop = d.id AND c.masv like ? AND c.hocphan_id = (SELECT id_hocphan FROM table_lophocphan WHERE id = ?) AND d.lhp_id is null',
            [$masv, $lhpId]
        );

        if (count($kiemtrahocphan) > 0) {
            $lthanh = DB::select('SELECT id FROM table_lophocphan WHERE id = ? AND lhp_id is not null', [$lhpId]);

            if (count($lthanh) > 0) {
                return 1;
            }

            if ($kiemtrahocphan[0]->namhoc == $namhoc) {
                if ($kiemtrahocphan[0]->hocky == $hocky) {
                    return 1;
                }
            } else {
                return 2;
            }
        }

        return 1;
    }

    // -------------------------------------------------------------------------
    // Duyệt / không duyệt đề cương
    // -------------------------------------------------------------------------

    /**
     * Cập nhật trạng thái xác nhận đề cương
     */
    public function updateDecuongStatus(int $id, int $status): void
    {
        DB::update('update table_doan SET xacnhandecuong = ? WHERE doan_chitiet_id =?', [$status, $id]);
    }

    // -------------------------------------------------------------------------
    // DS không được bảo vệ
    // -------------------------------------------------------------------------

    /**
     * Danh sách sinh viên không được bảo vệ theo hocphan_id
     */
    public function getStudentsKhongBaoVe(?int $hocphanId): mixed
    {
        $query = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->join('table_doan', 'table_doan.sv_lophocphan_id', '=', 'table_svlophocphan.id')
            ->orderBy('table_svlophocphan.masv')
            ->orderBy('table_sinhvien.ten', 'asc')
            ->orderBy('table_sinhvien.hodem', 'ASC')
            ->select(
                'table_doan.*',
                'table_sinhvien.masv',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                'table_lopsh.tenlop',
                'table_sinhvien.email'
            );

        if (null !== $hocphanId) {
            $query->where('table_svlophocphan.hocphan_id', $hocphanId);
        }

        return $query->get();
    }

    /**
     * Danh sách LHP đồ án không được bảo vệ (có filter namhoc/hocky/id)
     */
    public function getLhpKhongBaoVe(string $namhoc, string $hocky, ?int $hocphanId = null): mixed
    {
        $query = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.id_hocphan', '<>', 33)
            ->where('table_lophocphan.id_hocphan', '<>', 18)
            ->where('table_lophocphan.id_hocphan', '<>', 8)
            ->where('table_lophocphan.id_hocphan', '<>', 63)
            ->where('table_lophocphan.id_hocphan', '<>', 50)
            ->where('table_lophocphan.hocky', $hocky)
            ->where('table_lophocphan.namhoc', $namhoc)
            ->join('table_trongso_lhp', 'table_trongso_lhp.id_lhp', '=', 'table_lophocphan.id')
            ->leftJoin('table_doan_caidat', 'table_doan_caidat.doan_id', '=', 'table_lophocphan.id')
            ->where('table_trongso_lhp.id_trongso', '=', 1)
            ->where(function ($q) {
                $q->where('table_trongso_lhp.trongso', '=', 0.5)
                    ->orWhere('table_trongso_lhp.trongso', '=', 0.3);
            })
            ->orderBy('tenlop')
            ->select(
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
                'thoigiannop'
            );

        if (null !== $hocphanId) {
            $query->where('table_lophocphan.id_hocphan', '=', $hocphanId);
        }

        return $query->get();
    }

    // -------------------------------------------------------------------------
    // DS nhập điểm hội đồng
    // -------------------------------------------------------------------------

    /**
     * Lấy thông tin chi tiết hội đồng theo id
     */
    public function getCouncilDetail(int $id): array
    {
        return DB::select("SELECT a.*, b.*
                    , CONCAT(c.chucdanh, ' ' ,c.hodem, ' ', c.ten) AS tenthanhvien1
                    , CONCAT(d.chucdanh, ' ' ,d.hodem, ' ', d.ten) AS tenthanhvien2
        FROM table_doan_hoidong AS a, table_phong AS b,
        table_giangvien AS c, table_giangvien AS d
        WHERE c.id = a.thanhvien1  AND  d.id = a.thanhvien2 AND a.phong_id = b.id AND a.id=?", [$id]);
    }

    /**
     * Lấy chi tiết hội đồng với trường idhoidong (dùng cho getDSHoiDong)
     */
    public function getCouncilDetailWithAlias(int $id): array
    {
        return DB::select("SELECT a.id AS idhoidong, a.*, b.*
                    , CONCAT(c.chucdanh, ' ' ,c.hodem, ' ', c.ten) AS tenthanhvien1
                    , CONCAT(d.chucdanh, ' ' ,d.hodem, ' ', d.ten) AS tenthanhvien2
        FROM table_doan_hoidong AS a, table_phong AS b,
        table_giangvien AS c, table_giangvien AS d
        WHERE c.id = a.thanhvien1  AND  d.id = a.thanhvien2 AND a.phong_id = b.id AND a.dot_id=?", [$id]);
    }

    /**
     * Lấy danh sách SV theo hội đồng
     */
    public function getStudentsByCouncil(int $councilId): array
    {
        return DB::select(
            'SELECT a.*, b.*, c.*, d.* FROM table_doan AS a, table_svlophocphan AS b, table_sinhvien AS c, table_lopsh AS d WHERE a.sv_lophocphan_id = b.id AND b.masv = c.masv AND c.lopsh_id = d.id AND a.hoidong_id=?',
            [$councilId]
        );
    }

    /**
     * Lấy thông tin để nhập điểm hội đồng
     */
    public function getNhapDiemData(int $councilId): array
    {
        $danhsachchitiet = $this->getCouncilDetail($councilId);
        $dssvlhp = $this->getStudentsByCouncil($councilId);
        $dotnhapdiem = Dotnhapdiem::query()
            ->select('id', 'tendot', 'idlop', 'trongso', 'ngaybatdau', 'ngayketthuc')
            ->first();
        $tsLhp = TrongsoLHP::query()
            ->select('id', 'id_trongso', 'trongso')
            ->where('id_lhp', 752)
            ->orderBy('id_trongso')
            ->get()
            ->toArray();
        $trongso = DB::table('table_trongso_lhp')
            ->join('table_trongso', 'table_trongso.id', '=', 'table_trongso_lhp.id_trongso')
            ->where('table_trongso_lhp.id_lhp', 752)
            ->orderBy('table_trongso.trongso')
            ->select('table_trongso.matrongso', 'table_trongso.trongso', 'tentrongso', 'table_trongso.id')
            ->get();

        return compact('danhsachchitiet', 'dssvlhp', 'dotnhapdiem', 'tsLhp', 'trongso');
    }

    /**
     * Lấy thông tin hội đồng từ trang Home (join dot + namhoc)
     */
    public function getCouncilInfoHome(int $councilId): array
    {
        return DB::select(
            'SELECT * FROM table_doan_hoidong AS a, table_doan_dot AS b, table_namhoc_hocky AS c WHERE a.dot_id = b.id AND b.namhoc = c.id AND b.hocky = c.hocky AND a.id = ?',
            [$councilId]
        );
    }

    // -------------------------------------------------------------------------
    // DS lớp HP thực tập
    // -------------------------------------------------------------------------

    /**
     * Danh sách LHP thực tập theo namhoc/hocky (id_hocphan = 53 cố định)
     */
    public function getLhpThucTap(string $namhoc, string $hocky): mixed
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.id_hocphan', 53)
            ->where('table_lophocphan.hocky', $hocky)
            ->where('table_lophocphan.namhoc', $namhoc)
            ->orderBy('tenlop')
            ->select(
                'table_lophocphan.id',
                'table_giangvien.email',
                'table_lophocphan.id_hocphan AS hocphan_id',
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
                'ten'
            )
            ->get();
    }

    // -------------------------------------------------------------------------
    // Hội đồng CRUD
    // -------------------------------------------------------------------------

    /**
     * Tạo hội đồng mới
     */
    public function createHoidong(
        int $dotId,
        string $tenhoidong,
        int $phongId,
        int $thanhvien1,
        int $thanhvien2,
        int $thanhvien3
    ): int {
        DB::update(
            'insert into table_doan_hoidong(dot_id, ten, phong_id, ngaybatdau, ngayketthuc, giovaosang, thanhvien1, thanhvien2, thanhvien3, trangthai) VALUES(?,?,?,?,?,?,?,?,?,?)',
            [$dotId, $tenhoidong, $phongId, null, null, null, $thanhvien1, $thanhvien2, $thanhvien3, 1]
        );

        return (int)DB::getPdo()->lastInsertId();
    }

    // -------------------------------------------------------------------------
    // Thêm SV vào hội đồng (postThemSVVaoHoiDong)
    // -------------------------------------------------------------------------

    /**
     * Thêm danh sách SV vào hội đồng
     */
    public function addStudentsToHoidong(
        int $hoidongId,
        string $listsv,
        string $namhoc,
        string $hocky
    ): string {
        $masv = explode(PHP_EOL, $listsv);
        $error = '';

        foreach ($masv as $s) {
            if ('' === $s) {
                continue;
            }

            $s = strtoupper(trim($s));
            $dacosv = DB::select('SELECT * FROM table_sinhvien WHERE masv=?', [$s]);

            if (0 === count($dacosv)) {
                $error .= "<span style='color: red'><b>Lỗi: </b>Mã SV " . $s . ' không có trên hệ thống</span><br/>';
                continue;
            }

            $dacosv = DB::select('SELECT * FROM table_hocvu_ketqua WHERE masv=?', [$s]);

            if (count($dacosv) > 0) {
                $error .= "<span style='color: red'><b>Lỗi: </b>Mã SV " . $s . ' đã bị xử lý học vụ, ' . $dacosv[0]->status . '</span><br/>';
                continue;
            }

            $hocphanId = DB::select(
                'SELECT DISTINCT d.id_hocphan FROM table_doan AS b, table_doan_hoidong AS c, table_doan_dot AS d WHERE b.hoidong_id = c.id AND d.id = c.dot_id AND c.id = ?',
                [$hoidongId]
            );

            if (count($hocphanId) > 0) {
                $hocphanid = $hocphanId[0]->id_hocphan;
                $daco = DB::select(
                    'SELECT a.* FROM table_svlophocphan AS a, table_doan AS b WHERE a.id = b.sv_lophocphan_id AND a.hocky=? AND a.namhoc=? AND a.masv=? AND a.hocphan_id = ?',
                    [$hocky, $namhoc, $s, $hocphanid]
                );

                if (count($daco) > 0) {
                    DB::update('update table_doan SET hoidong_id = ? WHERE sv_lophocphan_id = ?', [$hoidongId, $daco[0]->id]);
                }
            } else {
                $daco = DB::select(
                    'SELECT a.* FROM table_svlophocphan AS a, table_doan AS b WHERE a.id = b.sv_lophocphan_id AND a.hocky=? AND a.namhoc=? AND a.masv=?',
                    [$hocky, $namhoc, $s]
                );

                if (count($daco) > 0) {
                    DB::update('update table_doan SET hoidong_id = ? WHERE sv_lophocphan_id = ?', [$hoidongId, $daco[0]->id]);
                }
            }
        }

        return $error;
    }
}
