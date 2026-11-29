<?php

namespace App\Handler\SV;

use Illuminate\Support\Facades\DB;
use App\Entity\SVlophocphan;
use App\Entity\Sinhvien;
use App\Entity\Namhoc;
use App\Entity\User;
use App\Entity\Giangvien;
use App\Service\NamhocService;
use App\Service\GiangvienService;
use Carbon\Carbon;
use PHPMailer\PHPMailer\PHPMailer;

class DangKyChuyenNganhHandler
{
    private NamhocService $namhocService;
    private GiangvienService $giangvienService;

    public function __construct(NamhocService $namhocService, GiangvienService $giangvienService)
    {
        $this->namhocService = $namhocService;
        $this->giangvienService = $giangvienService;
    }

    // ─── Đăng ký chuyên ngành ─────────────────────────────────────────────────

    /**
     * Lấy bản ghi đăng ký chuyên ngành của sinh viên theo đợt.
     */
    public function getDangKyByMasvAndDot(string $masv, int $dot): array
    {
        return DB::select(
            'SELECT * FROM table_nganh_chuyennganh_dangky WHERE masv=? AND dot=?',
            [$masv, $dot]
        );
    }

    /**
     * Thêm bản ghi đăng ký chuyên ngành (đợt 3 – 5 nguyện vọng).
     */
    public function insertDangKyChuyenNganh(int $dot, string $masv, $nv1, $nv2, $nv3, $nv4, $nv5): void
    {
        DB::insert(
            'INSERT INTO table_nganh_chuyennganh_dangky(dot, masv, nv1, nv2, nv3, nv4, nv5, thoigianxacnhan) VALUES(?,?,?,?,?,?,?,?)',
            [$dot, $masv, $nv1, $nv2, $nv3, $nv4, $nv5, Carbon::now()]
        );
    }

    /**
     * Thêm bản ghi đăng ký chuyên ngành (xác nhận – 6 nguyện vọng, không có dot).
     */
    public function insertXacNhanChuyenNganh(string $masv, $nv1, $nv2, $nv3, $nv4, $nv5, $nv6): void
    {
        DB::insert(
            'INSERT INTO table_nganh_chuyennganh_dangky(masv, nv1, nv2, nv3, nv4, nv5, nv6, thoigianxacnhan) VALUES(?,?,?,?,?,?,?,?)',
            [$masv, $nv1, $nv2, $nv3, $nv4, $nv5, $nv6, Carbon::now()]
        );
    }

    /**
     * Thêm bản ghi đăng ký chuyên ngành GCP (đợt 2 – 1 nguyện vọng).
     */
    public function insertDangKyChuyenNganhGCP(string $masv, $nv1): void
    {
        DB::insert(
            'INSERT INTO table_nganh_chuyennganh_dangky(dot, masv, nv1, thoigianxacnhan) VALUES(?,?,?,?)',
            [2, $masv, $nv1, Carbon::now()]
        );
    }

    /**
     * Lấy danh sách chuyên ngành.
     */
    public function getDanhSachChuyenNganh(): array
    {
        return DB::select('SELECT * FROM table_nganh_chuyennganh');
    }

    /**
     * Lấy danh sách đăng ký chuyên ngành (xuất).
     */
    public function getDanhSachChuyenNganhDangKy(): array
    {
        return DB::select('SELECT * FROM table_nganh_chuyennganh_dang_ky');
    }

    // ─── Thông tin GVCN ───────────────────────────────────────────────────────

    /**
     * Lấy thông tin giảng viên chủ nhiệm theo mã sinh viên.
     */
    public function getGVCNByMasv(string $masv): array
    {
        return DB::select(
            'SELECT a.chucdanh, a.hodem, a.ten, b.tenlop, a.email
FROM table_giangvien AS a, table_lopsh AS b, table_sinhvien AS c
WHERE c.lopsh_id = b.id AND a.id = b.gv_id AND c.masv = ?',
            [$masv]
        );
    }

    // ─── In điểm ─────────────────────────────────────────────────────────────

    /**
     * Lấy điểm sinh viên theo học kỳ/năm học.
     * $mode: 'all' | 'namhoc' | 'hocky'
     */
    public function getDiemSinhVien(string $masv, int $namhoc, int $hocky, string $mode = 'hocky')
    {
        $query = SVlophocphan::query()->select('*')
            ->join('table_hocphan', 'table_hocphan.id', 'hocphan_id')
            ->where('masv', $masv)
            ->whereNotNull('diemt4')
            ->where('ishocvu', 0);

        if ('all' === $mode) {
            return $query->get();
        }

        if ('namhoc' === $mode) {
            return $query->where('namhoc', $namhoc)->get();
        }

        return $query->where('namhoc', $namhoc)->where('hocky', $hocky)->get();
    }

    /**
     * Lấy thông tin sinh viên kèm lớp, ngành, khoá học.
     */
    public function getSinhVienWithProfile(string $masv)
    {
        return Sinhvien::query()->select('*')
            ->where('masv', $masv)
            ->join('table_khoahoc', 'khoahoc_id', 'table_khoahoc.id')
            ->join('table_lopsh', 'table_lopsh.id', 'lopsh_id')
            ->join('table_nganh', 'table_nganh.id', 'nganh_id')
            ->first();
    }

    /**
     * Lấy năm học theo id.
     */
    public function getNamHocById(int $id)
    {
        return $this->namhocService->findById($id);
    }

    // ─── Đăng ký nhóm / lớp học phần ─────────────────────────────────────────

    /**
     * Xoá tất cả đăng ký (trừ môn trọng tâm 166, 167) để đăng ký lại theo nhóm.
     */
    public function xoaDangKyTruTrongTam(string $masv, int $namhocId, int $hocky): void
    {
        DB::delete(
            'DELETE FROM table_svlophocphan WHERE masv = ? AND namhoc = ? AND hocky = ? AND hocphan_id != 166 AND hocphan_id != 167',
            [$masv, $namhocId, $hocky]
        );
    }

    /**
     * Xoá đăng ký một học phần cụ thể.
     */
    public function deleteDangKyHocPhan(int $hocphanId, string $masv, int $namhocId, int $hocky): void
    {
        DB::delete(
            'DELETE FROM table_svlophocphan WHERE hocphan_id = ? AND masv = ? AND namhoc = ? AND hocky = ?',
            [$hocphanId, $masv, $namhocId, $hocky]
        );
    }

    /**
     * Xoá đăng ký một lớp (theo hocphan_id, namhoc, hocky, masv).
     */
    public function deleteDangKyNhom(int $namhoc, int $hocky, int $hocphanId, string $masv): void
    {
        DB::delete(
            'DELETE FROM table_svlophocphan WHERE namhoc = ? AND hocky = ? AND hocphan_id = ? AND masv = ?',
            [$namhoc, $hocky, $hocphanId, $masv]
        );
    }

    /**
     * Chèn bản ghi vào table_svlophocphan.
     */
    public function insertSVLophocphan(
        int $idlop,
        int $hocphanId,
        string $masv,
        int $namhoc,
        int $hocky,
        int $lanhoc,
        string $diem,
        string $trangthai
    ): void {
        DB::insert(
            'INSERT INTO table_svlophocphan(idlop, hocphan_id, masv, namhoc, hocky, lanhoc, diem, diem_phu, trangthai, thoigiandk) VALUES(?,?,?,?,?,?,?,?,?,?)',
            [$idlop, $hocphanId, $masv, $namhoc, $hocky, $lanhoc, $diem, $diem, $trangthai, Carbon::now()]
        );
    }

    // ─── Đăng ký học phần (method dk) ────────────────────────────────────────

    /**
     * Kiểm tra sinh viên có bị xử lý học vụ không.
     */
    public function getHocVuKetQua(string $masv): array
    {
        return DB::select(
            'SELECT * FROM table_hocvu_ketqua WHERE masv=? AND type != 7',
            [$masv]
        );
    }

    /**
     * Đếm số sinh viên đang đăng ký trong một lớp học phần.
     */
    public function countSVInLop(int $idlop): int
    {
        $result = DB::select('SELECT COUNT(*) AS count FROM table_svlophocphan WHERE idlop = ?', [$idlop]);

        return $result[0]->count ?? 0;
    }

    /**
     * Lấy TKB hiện có của sinh viên (loại trừ các lớp đặc biệt).
     */
    public function getTKBHienCo(string $masv, int $namhocId, int $hocky): array
    {
        $aDoan = '17,32,48,66,87,98,116,5,29,40,57,72,84,102,53,118,170,171';

        return DB::select(
            "SELECT b.thu, b.tiet, b.tuan FROM table_svlophocphan AS a, table_lophocphan AS b
WHERE a.idlop = b.id AND a.masv=? AND a.namhoc = ? AND a.hocky = ?
AND b.thu != '_' AND lhp_id NOT IN({$aDoan})",
            [$masv, $namhocId, $hocky]
        );
    }

    /**
     * Kiểm tra sinh viên đã đăng ký một học phần chưa.
     */
    public function checkDaCoHP(string $masv, int $hocphanId): array
    {
        return DB::select(
            'SELECT * FROM table_svlophocphan WHERE masv=? AND hocphan_id = ?',
            [$masv, $hocphanId]
        );
    }

    /**
     * Lấy thông tin lớp học phần theo id.
     */
    public function getTenLop(int $idlop): array
    {
        return DB::select('SELECT * FROM table_lophocphan WHERE id = ?', [$idlop]);
    }

    /**
     * Lấy danh sách lớp thực hành (lhp_id = idlop cha).
     */
    public function getLopThucHanh(int $idlop): array
    {
        return DB::select('SELECT * FROM table_lophocphan WHERE lhp_id = ?', [$idlop]);
    }

    /**
     * Đăng ký một lớp học phần cho sinh viên (dk).
     * Trả về ['status' => 'success'|'error', 'message' => string].
     */
    public function registerHocPhan(
        int $hocphanId,
        int $idlop,
        int $max,
        string $masv,
        object $nhHienhanh,
        ?int $caithien = null
    ): array {
        // 1. Kiểm tra học vụ
        $dacosv = $this->getHocVuKetQua($masv);

        if (count($dacosv) > 0) {
            return [
                'status' => 'hocvu_error',
                'message' => "<span style='color: red'><b>Lỗi: </b>Mã SV {$masv} đã bị xử lý học vụ, {$dacosv[0]->status}</span><br />",
            ];
        }

        // 2. Kiểm tra số lượng
        $soluong = $this->countSVInLop($idlop);

        if ($max <= $soluong) {
            return [
                'status' => 'full',
                'message' => "<span style='color: red'><b>Lỗi: </b>Lớp học phần đã đăng ký đầy, {$soluong}/{$max}. Vui lòng chọn lớp học phần khác</span><br />",
            ];
        }

        // 3. Kiểm tra đã đăng ký chưa
        $cochua = $this->checkDaCoHP($masv, $hocphanId);

        if (count($cochua) > 0 && 1 != $caithien) {
            return [
                'status' => 'duplicate',
                'message' => "<span style='color: red'><b>Lỗi: </b>Bạn đã đăng ký học phần này rồi</span><br />",
            ];
        }

        $diem = ',,,,';
        $trangthai = '1';
        $tkbDetail = '';

        // 4. Lấy TKB hiện có
        $item = $this->getTKBHienCo($masv, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        // 5. Thông tin lớp
        $tenlop = $this->getTenLop($idlop);

        if (empty($tenlop)) {
            return ['status' => 'error', 'message' => 'Không tìm thấy lớp học phần.'];
        }
        $ten = $tenlop[0]->tenlop;
        $tkbDetail .= '<br />- ' . $tenlop[0]->tenlop . ' - ' . $tenlop[0]->thu . ' | Tiết ' . $tenlop[0]->tiet . ' | Tuần ' . $tenlop[0]->tuan;

        // 6. Lấy lớp thực hành liên quan
        $cothuchanhkhong = $this->getLopThucHanh($idlop);

        $idlopLythuyet = [];
        $idlopThuchanh1 = [];
        $idlopThuchanh2 = [];
        $thuchanh0Trunglich = false;
        $thuchanh1Trunglich = false;
        $thuchanh2Trunglich = false;

        foreach ($cothuchanhkhong as $th) {
            // Lớp lý thuyết
            if ($ten == $th->tenlop || $ten . '_' == $th->tenlop) {
                $idlopLythuyet[] = $th->id;
                $tkbDetail .= '<br />- ' . $th->tenlop . ' - ' . $th->thu . ' | Tiết ' . $th->tiet . ' | Tuần ' . $th->tuan;

                foreach ($item as $i) {
                    if (\App\Helpers\Helper::check_thu_tiet($i, $th)[2]) {
                        $thuchanh0Trunglich = true;
                        $tkbDetail .= " <span style='color:red'>Trùng</span>";
                        break;
                    }
                }
            }

            // Nhóm thực hành 1
            if ($ten . '_Nhóm 1' == $th->tenlop || $ten . '_nhóm 1' == $th->tenlop) {
                $idlopThuchanh1[] = $th->id;
                $tkbDetail .= '<br />- ' . $th->tenlop . ' - ' . $th->thu . ' | Tiết ' . $th->tiet . ' | Tuần ' . $th->tuan;
                $slNhom1 = $this->countSVInLop($th->id);

                if ($slNhom1 <= $th->soluong) {
                    foreach ($item as $i) {
                        if (\App\Helpers\Helper::check_thu_tiet($i, $th)[2]) {
                            $thuchanh1Trunglich = true;
                            $tkbDetail .= " <span style='color:red'>Trùng</span>";
                            break;
                        }
                    }
                } else {
                    $thuchanh1Trunglich = true;
                }
            }

            // Nhóm thực hành 2
            if ($ten . '_Nhóm 2' == $th->tenlop || $ten . '_nhóm 2' == $th->tenlop) {
                $idlopThuchanh2[] = $th->id;
                $tkbDetail .= '<br />- ' . $th->tenlop . ' - ' . $th->thu . ' | Tiết ' . $th->tiet . ' | Tuần ' . $th->tuan;

                foreach ($item as $i) {
                    if (\App\Helpers\Helper::check_thu_tiet($i, $th)[2]) {
                        $thuchanh2Trunglich = true;
                        $tkbDetail .= " <span style='color:red'>Trùng</span>";
                        break;
                    }
                }
            }
        }

        $lanhoc = (null == $caithien) ? 1 : 2;

        // 7. Insert lớp chính
        $this->insertSVLophocphan($idlop, $hocphanId, $masv, $tenlop[0]->namhoc, $tenlop[0]->hocky, $lanhoc, $diem, $trangthai);

        // 8. Xử lý trùng lịch lý thuyết
        if ($thuchanh0Trunglich) {
            $this->deleteDangKyNhom($tenlop[0]->namhoc, $tenlop[0]->hocky, $hocphanId, $masv);

            return [
                'status' => 'conflict',
                'message' => "<span style='color: red'><b>Lỗi: </b>Bạn không thể đăng ký lớp học phần này. <br />Lý do: TKB bị trùng. Vui lòng chọn lớp học phần khác</span><br /><br />" . $tkbDetail,
            ];
        }

        // 9. Thêm tất cả lớp lý thuyết cùng tên
        foreach ($idlopLythuyet as $n) {
            $this->insertSVLophocphan($n, $hocphanId, $masv, $tenlop[0]->namhoc, $tenlop[0]->hocky, $lanhoc, $diem, $trangthai);
        }

        // 10. Xử lý thực hành
        if ($thuchanh1Trunglich && $thuchanh2Trunglich) {
            $this->deleteDangKyNhom($tenlop[0]->namhoc, $tenlop[0]->hocky, $hocphanId, $masv);

            return [
                'status' => 'conflict',
                'message' => "<span style='color: red'><b>Lỗi: </b>Bạn không thể đăng ký lớp học phần này. <br />Lý do: TKB thực hành bị trùng. Vui lòng chọn lớp học phần khác</span><br /><br />" . $tkbDetail,
            ];
        }

        if ($thuchanh1Trunglich) {
            if (0 == count($idlopThuchanh2)) {
                $this->deleteDangKyNhom($tenlop[0]->namhoc, $tenlop[0]->hocky, $hocphanId, $masv);

                return [
                    'status' => 'conflict',
                    'message' => "<span style='color: red'><b>Lỗi: </b>Bạn không thể đăng ký lớp học phần này. <br />Lý do: TKB thực hành nhóm 1 bị trùng và không có nhóm 2. Vui lòng chọn lớp học phần khác</span><br /><br />" . $tkbDetail,
                ];
            }

            foreach ($idlopThuchanh2 as $n) {
                $this->insertSVLophocphan($n, $hocphanId, $masv, $tenlop[0]->namhoc, $tenlop[0]->hocky, $lanhoc, $diem, $trangthai);
            }
        } else {
            foreach ($idlopThuchanh1 as $n) {
                $this->insertSVLophocphan($n, $hocphanId, $masv, $tenlop[0]->namhoc, $tenlop[0]->hocky, $lanhoc, $diem, $trangthai);
            }
        }

        return ['status' => 'success', 'message' => ''];
    }

    // ─── Chọn nhóm ───────────────────────────────────────────────────────────

    /**
     * Lấy TKB của sinh viên trong học kỳ (dùng chọn nhóm).
     */
    public function getTKBSinhVien(string $masv, int $namhocId, int $hocky): array
    {
        return DB::select(
            "SELECT a.thu, a.tuan, a.tiet, a.id_hocphan
        FROM table_lophocphan AS a, table_svlophocphan AS c
        WHERE a.id = c.idlop AND c.masv = ? AND a.namhoc = ? AND a.hocky = ? AND thu != '_'",
            [$masv, $namhocId, $hocky]
        );
    }

    /**
     * Lấy các lớp học phần theo nhóm (chianhom).
     */
    public function getLopHPByChiaNhom(int $nhomId, int $namhocId, int $hocky): array
    {
        return DB::select(
            'SELECT a.*, b.soTC, c.hodem, c.ten, c.chucdanh
        FROM table_lophocphan AS a, table_hocphan AS b, table_giangvien AS c
        WHERE a.id_hocphan = b.id AND a.id_gv = c.id
        AND a.chianhom = ? AND a.namhoc = ? AND a.hocky = ? AND a.lhp_id IS NULL',
            [$nhomId, $namhocId, $hocky]
        );
    }

    /**
     * Lấy lớp học phần chung (chianhom chứa nhomId).
     */
    public function getLopHPChung(int $nhomId, int $namhocId, int $hocky): array
    {
        return DB::select(
            'SELECT a.*, b.soTC FROM table_lophocphan AS a, table_hocphan AS b
        WHERE a.id_hocphan = b.id AND a.chianhom LIKE ? AND a.namhoc = ? AND a.hocky = ?',
            ["%,{$nhomId},%", $namhocId, $hocky]
        );
    }

    // ─── Khảo sát / Học ghép ─────────────────────────────────────────────────

    /**
     * Lấy danh sách tất cả học phần.
     */
    public function getDanhSachHocPhan()
    {
        return DB::table('table_hocphan')
            ->select(
                'table_hocphan.id',
                'table_hocphan.mahocphan',
                'table_hocphan.tenhocphan',
                'table_hocphan.soTC',
                'table_hocphan.trangthai',
                'table_hocphan.trangthai AS dangky',
                'table_hocphan.trangthai AS hocky',
                'table_hocphan.trangthai AS namhoc'
            )
            ->get();
    }

    /**
     * Lấy điểm học phần của sinh viên (join lophocphan, không có lhp_id).
     */
    public function getDiemSVByMasv(string $masv)
    {
        return DB::table('table_hocphan')
            ->join('table_svlophocphan', 'table_svlophocphan.hocphan_id', '=', 'table_hocphan.id')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->where('table_svlophocphan.masv', $masv)
            ->whereNull('table_lophocphan.lhp_id')
            ->select(
                'table_hocphan.id',
                'table_hocphan.mahocphan',
                'table_hocphan.tenhocphan',
                'table_hocphan.soTC',
                'table_svlophocphan.diemchu',
                'table_svlophocphan.hocky',
                'table_svlophocphan.namhoc'
            )
            ->get();
    }

    /**
     * Lấy khảo sát chi tiết của sinh viên (khảo sát mở lớp).
     */
    public function getKhaoSatChiTietMoLop(string $masv)
    {
        return DB::table('table_khaosat_chitiet')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_khaosat_chitiet.hp_id')
            ->join('table_khaosat', 'table_khaosat.id', '=', 'table_khaosat_chitiet.dot_id')
            ->where('table_khaosat_chitiet.masv', $masv)
            ->select(
                'table_hocphan.mahocphan',
                'table_hocphan.tenhocphan',
                'table_hocphan.soTC',
                'table_khaosat_chitiet.hp_id',
                'table_khaosat_chitiet.trangthai',
                'table_khaosat.loaikhaosat'
            )
            ->get();
    }

    /**
     * Lấy ngành của sinh viên.
     */
    public function getNganhByMasv(string $masv)
    {
        return DB::table('table_nganh')
            ->join('table_sinhvien', 'table_sinhvien.nganh_id', '=', 'table_nganh.id')
            ->where('table_sinhvien.masv', $masv)
            ->select('table_nganh.tennganh')
            ->get();
    }

    /**
     * Lấy khảo sát theo id.
     */
    public function getKhaoSatById(int $id)
    {
        return DB::table('table_khaosat')
            ->select('table_khaosat.*')
            ->where('id', $id)
            ->get();
    }

    /**
     * Lấy khảo sát đang hoạt động.
     */
    public function getActiveKhaoSat()
    {
        return DB::table('table_khaosat')
            ->select('table_khaosat.*')
            ->where('status', 1)
            ->get();
    }

    /**
     * Kiểm tra sinh viên đã đăng ký khảo sát một học phần chưa.
     */
    public function checkKhaoSatExists(string $masv, int $hpId): array
    {
        return DB::select(
            'SELECT * FROM table_khaosat_chitiet WHERE masv=? AND hp_id = ?',
            [$masv, $hpId]
        );
    }

    /**
     * Thêm khảo sát chi tiết.
     */
    public function insertKhaoSatChiTiet(int $dotId, int $hpId, string $masv): void
    {
        DB::insert(
            'INSERT INTO table_khaosat_chitiet(dot_id, hp_id, masv, ngaydangky) VALUES(?,?,?,?)',
            [$dotId, $hpId, $masv, Carbon::now()]
        );
    }

    /**
     * Xoá khảo sát chi tiết.
     */
    public function deleteKhaoSatChiTiet(int $hpId, string $masv, int $dotId): void
    {
        DB::delete(
            'DELETE FROM table_khaosat_chitiet WHERE hp_id = ? AND masv = ? AND dot_id = ?',
            [$hpId, $masv, $dotId]
        );
    }

    /**
     * Lấy chi tiết đoàn/sinh viên cho view (getListKhaoSat).
     */
    public function getDoanChiTiet(int $id)
    {
        return DB::table('table_doan')
            ->join('table_svlophocphan', 'table_svlophocphan.id', '=', 'table_doan.sv_lophocphan_id')
            ->join('table_lophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->join('table_doan_caidat', 'table_doan_caidat.doan_id', '=', 'table_lophocphan.id')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_doan.doan_chitiet_id', $id)
            ->select('table_doan.*', 'table_svlophocphan.*', 'table_lophocphan.*', 'table_giangvien.*', 'table_doan_caidat.*')
            ->first();
    }

    /**
     * Lấy chi tiết học ghép của sinh viên (lanhoc = 2).
     */
    public function getKhaoSatHocGhepDetails(string $masv, int $namhocId, int $hocky): array
    {
        return DB::select(
            'SELECT c.id, a.id AS aid, b.id AS bid, a.lhp_id, a.tenlop, b.soTC, b.mahocphan,
        a.thu, a.tuan, a.tiet, a.phong, d.hodem, d.ten, d.chucdanh
        FROM table_lophocphan AS a, table_hocphan AS b, table_svlophocphan AS c, table_giangvien AS d
        WHERE c.hocphan_id = b.id AND a.id = c.idlop AND d.id = a.id_gv
        AND c.lanhoc = 2 AND c.masv = ? AND a.namhoc = ? AND a.hocky = ?',
            [$masv, $namhocId, $hocky]
        );
    }

    // ─── Thống kê chuyên ngành ────────────────────────────────────────────────

    /**
     * Helper mapping GPA into array
     */
    private function _mapGPA(array $students): array
    {
        if (empty($students)) {
            return [];
        }

        $masvList = array_map(function ($sv) {
            return $sv->masv;
        }, $students);

        $gpaRecords = DB::table('table_hocvu')
            ->whereIn('masv', $masvList)
            ->where('namhoc', 5)
            ->where('hocky', 1)
            ->select('masv', 'diemTL10')
            ->get();

        $gpaMap = [];

        foreach ($gpaRecords as $record) {
            $gpaMap[$record->masv] = $record->diemTL10;
        }

        return $gpaMap;
    }

    /**
     * Tinh toan du lieu cho man hinh thong ke dang ky chuyen nganh (K21)
     */
    public function getThongKeChuyenNganhData(): array
    {
        // Danh sách sinh viên 21IT đã đăng ký
        $it_dk_list = DB::select("SELECT masv FROM table_nganh_chuyennganh_dangky WHERE masv LIKE '21IT%'");
        $it_count = count($it_dk_list);

        // Tổng sinh viên 21IT hợp lệ
        $itt_list = DB::select("SELECT masv FROM table_sinhvien WHERE masv LIKE '21IT%' AND masv NOT IN(SELECT masv FROM table_hocvu_ketqua WHERE type != 7)");
        $itt_count = count($itt_list);

        // Chi tiết 21IT đã đăng ký
        $it = DB::select("SELECT a.*, b.*, c.*, a.email as aemail FROM table_sinhvien AS a, table_lopsh AS b, table_nganh_chuyennganh_dangky AS c WHERE a.lopsh_id = b.id AND c.masv = a.masv AND a.masv LIKE '21IT%' AND a.masv NOT IN(SELECT masv FROM table_hocvu_ketqua WHERE type != 7)");

        // Danh sách sinh viên 21BA đã đăng ký
        $de_dk_list = DB::select("SELECT masv FROM table_nganh_chuyennganh_dangky WHERE masv LIKE '21BA%'");
        $de_count = count($de_dk_list);

        // Tổng sinh viên 21BA hợp lệ
        $dee_list = DB::select("SELECT masv FROM table_sinhvien WHERE masv LIKE '21BA%' AND masv NOT IN(SELECT masv FROM table_hocvu_ketqua WHERE type != 7)");
        $dee_count = count($dee_list);

        // Chi tiết 21BA đã đăng ký
        $de = DB::select("SELECT a.*, b.*, c.*, a.email as aemail FROM table_sinhvien AS a, table_lopsh AS b, table_nganh_chuyennganh_dangky AS c WHERE a.lopsh_id = b.id AND c.masv = a.masv AND a.masv LIKE '21BA%' AND a.masv NOT IN(SELECT masv FROM table_hocvu_ketqua WHERE type != 7)");

        // Lấy thông kê nguyện vọng theo ngành (ID từ 18 đến 24)
        $nganh = DB::select('SELECT * FROM table_nganh_chuyennganh WHERE id < 25 AND id> 17');
        $nganhStats = [];

        // Tối ưu các counts NV bằng cách group by thay vì query chạy N lần
        $nv_counts_raw = DB::select('SELECT nv1, nv2, nv3, nv4, nv5, COUNT(*) as sl FROM table_nganh_chuyennganh_dangky GROUP BY nv1, nv2, nv3, nv4, nv5');

        // Map data để xử lý bằng PHP
        $dsChuyenNganh = DB::select('SELECT * FROM table_nganh_chuyennganh');
        $cnMap = [];

        foreach ($dsChuyenNganh as $cn) {
            $cnMap[$cn->id] = $cn->tenChuyenNganh;
        }

        // Tối ưu GPA using helper
        $it_gpa_map = $this->_mapGPA($it);
        $de_gpa_map = $this->_mapGPA($de);

        // Lọc chưa đăng ký IT
        $it_dk_map = array_column($it_dk_list, 'masv', 'masv');
        $it_cdk_masv = [];

        foreach ($itt_list as $sv) {
            if (!isset($it_dk_map[$sv->masv])) {
                $it_cdk_masv[] = $sv->masv;
            }
        }

        $chuadk_it = [];

        if (!empty($it_cdk_masv)) {
            $it_cdk_placeholders = implode(',', array_fill(0, count($it_cdk_masv), '?'));
            $chuadk_it = DB::select("SELECT a.*, b.tenlop FROM table_sinhvien AS a, table_lopsh AS b WHERE a.lopsh_id = b.id AND a.masv IN($it_cdk_placeholders)", $it_cdk_masv);
        }
        $chuadk_it_gpa_map = $this->_mapGPA($chuadk_it);

        // Lọc chưa đăng ký BA
        $de_dk_map = array_column($de_dk_list, 'masv', 'masv');
        $de_cdk_masv = [];

        foreach ($dee_list as $sv) {
            if (!isset($de_dk_map[$sv->masv])) {
                $de_cdk_masv[] = $sv->masv;
            }
        }

        $chuadk_de = [];

        if (!empty($de_cdk_masv)) {
            $de_cdk_placeholders = implode(',', array_fill(0, count($de_cdk_masv), '?'));
            $chuadk_de = DB::select("SELECT a.*, b.tenlop FROM table_sinhvien AS a, table_lopsh AS b WHERE a.lopsh_id = b.id AND a.masv IN($de_cdk_placeholders)", $de_cdk_masv);
        }
        $chuadk_de_gpa_map = $this->_mapGPA($chuadk_de);

        // Dem tat ca nguyen vong
        $nvMap = ['nv1' => [], 'nv2' => [], 'nv3' => [], 'nv4' => [], 'nv5' => []];
        $rawCount = DB::select("
            SELECT 'nv1' as type, nv1 as id, COUNT(*) as c FROM table_nganh_chuyennganh_dangky GROUP BY nv1
            UNION ALL SELECT 'nv2' as type, nv2 as id, COUNT(*) as c FROM table_nganh_chuyennganh_dangky GROUP BY nv2
            UNION ALL SELECT 'nv3' as type, nv3 as id, COUNT(*) as c FROM table_nganh_chuyennganh_dangky GROUP BY nv3
            UNION ALL SELECT 'nv4' as type, nv4 as id, COUNT(*) as c FROM table_nganh_chuyennganh_dangky GROUP BY nv4
            UNION ALL SELECT 'nv5' as type, nv5 as id, COUNT(*) as c FROM table_nganh_chuyennganh_dangky GROUP BY nv5
            ");

        foreach ($rawCount as $r) {
            if ($r->id) {
                $nvMap[$r->type][$r->id] = $r->c;
            }
        }

        return [
            'it_count' => $it_count,
            'itt_count' => $itt_count,
            'it_list' => $it,
            'de_count' => $de_count,
            'dee_count' => $dee_count,
            'de_list' => $de,
            'nganh' => $nganh,
            'cnMap' => $cnMap,
            'nvMap' => $nvMap,
            'it_gpa_map' => $it_gpa_map,
            'de_gpa_map' => $de_gpa_map,
            'chuadk_it' => $chuadk_it,
            'chuadk_it_gpa_map' => $chuadk_it_gpa_map,
            'chuadk_de' => $chuadk_de,
            'chuadk_de_gpa_map' => $chuadk_de_gpa_map,
        ];
    }

    /**
     * Helper mapping GPA for GCP (hocphan_id = 12) into array
     */
    private function _mapGpaGCP(array $students): array
    {
        if (empty($students)) {
            return [];
        }

        $masvList = array_map(function ($sv) {
            return $sv->masv;
        }, $students);

        $gpaRecords = DB::table('table_svlophocphan')
            ->whereIn('masv', $masvList)
            ->where('hocphan_id', 12)
            ->where('diemt10', '!=', '')
            ->select('masv', 'diemt10')
            ->get();

        $gpaMap = [];

        foreach ($gpaRecords as $record) {
            $gpaMap[$record->masv] = $record->diemt10;
        }

        return $gpaMap;
    }

    /**
     * Tinh toan du lieu cho man hinh thong ke dang ky chuyen nganh GCP (K20)
     */
    public function getThongKeChuyenNganhGCPData(): array
    {
        // Danh sách sinh viên 20IT đã đăng ký
        $it_dk_list = DB::select("SELECT masv FROM table_nganh_chuyennganh_dangky WHERE masv LIKE '20IT%' AND dot = 2");
        $it_count = count($it_dk_list);

        // Tổng sinh viên 20IT hợp lệ
        $itt_list = DB::select("SELECT masv FROM table_sinhvien WHERE masv LIKE '20IT%' AND masv NOT IN(SELECT masv FROM table_hocvu_ketqua WHERE type != 7)");
        $itt_count = count($itt_list);

        // Chi tiết 20IT đã đăng ký
        $it = DB::select("SELECT a.*, b.*, c.*, a.email as aemail FROM table_sinhvien AS a, table_lopsh AS b, table_nganh_chuyennganh_dangky AS c WHERE a.lopsh_id = b.id AND c.masv = a.masv AND a.masv LIKE '20IT%' AND c.dot = 2 AND a.masv NOT IN(SELECT masv FROM table_hocvu_ketqua WHERE type != 7)");

        // Danh sách sinh viên 20BA đã đăng ký
        $de_dk_list = DB::select("SELECT masv FROM table_nganh_chuyennganh_dangky WHERE masv LIKE '20BA%' AND dot = 2");
        $de_count = count($de_dk_list);

        // Tổng sinh viên 20BA hợp lệ
        $dee_list = DB::select("SELECT masv FROM table_sinhvien WHERE masv LIKE '20BA%' AND masv NOT IN(SELECT masv FROM table_hocvu_ketqua WHERE type != 7)");
        $dee_count = count($dee_list);

        // Chi tiết 20BA đã đăng ký
        $de = DB::select("SELECT a.*, b.*, c.*, a.email as aemail FROM table_sinhvien AS a, table_lopsh AS b, table_nganh_chuyennganh_dangky AS c WHERE a.lopsh_id = b.id AND c.masv = a.masv AND a.masv LIKE '20BA%' AND c.dot = 2 AND a.masv NOT IN(SELECT masv FROM table_hocvu_ketqua WHERE type != 7)");

        // Lấy thông kê nguyện vọng 1 theo ngành
        $nganh = DB::select('SELECT * FROM table_nganh_chuyennganh WHERE id > 15');

        $nv_counts_raw = DB::select('SELECT nv1, COUNT(*) as sl FROM table_nganh_chuyennganh_dangky WHERE dot = 2 GROUP BY nv1');
        $nvMap = [];

        foreach ($nv_counts_raw as $r) {
            if ($r->nv1) {
                $nvMap[$r->nv1] = $r->sl;
            }
        }

        $dsChuyenNganh = DB::select('SELECT * FROM table_nganh_chuyennganh');
        $cnMap = [];

        foreach ($dsChuyenNganh as $cn) {
            $cnMap[$cn->id] = $cn->tenChuyenNganh;
        }

        // GPA (Tieng Anh)
        $it_gpa_map = $this->_mapGpaGCP($it);
        $de_gpa_map = $this->_mapGpaGCP($de);

        return [
            'it_count' => $it_count,
            'itt_count' => $itt_count,
            'it_list' => $it,
            'de_count' => $de_count,
            'dee_count' => $dee_count,
            'de_list' => $de,
            'nganh' => $nganh,
            'cnMap' => $cnMap,
            'nvMap' => $nvMap,
            'it_gpa_map' => $it_gpa_map,
            'de_gpa_map' => $de_gpa_map,
        ];
    }

    /**
     * Get giangvien by username.
     */
    public function getGiangVienByUsername(string $username)
    {
        return $this->giangvienService->findByUsername($username);
    }

    /**
     * Get giangvien by email.
     */
    public function getGiangVienByEmail(string $email)
    {
        return $this->giangvienService->findByEmail($email);
    }

    /**
     * Get user level by username.
     */
    public function getUserLevel(string $username)
    {
        return User::query()->select('id', 'level')->where('username', $username)->first();
    }

    /**
     * Gửi email xác nhận đăng ký chuyên ngành.
     */
    public function sendMailDangKyChuyenNganh(array $params): void
    {
        $emailFrom = $params['emailFrom'];
        $tenFrom = $params['tenFrom'];
        $masv = $params['masv'];
        $lopsh = $params['lopsh'];
        $emailGVCN = $params['emailGVCN'] ?? '';
        $tenGVCN = $params['tenGVCN'] ?? '';
        $ccontent = $params['ccontent'];
        $type = $params['type'] ?? 'chuyennganh';
        $emailSV = $params['emailSV'] ?? '';
        $hotenSV = $params['hotenSV'] ?? '';

        $mail = new PHPMailer();
        $mail->IsSMTP();
        $mail->CharSet = 'utf-8';
        $mail->SMTPAuth = true;
        $mail->SMTPSecure = env('MAIL_ENCRYPTION', 'ssl');
        $mail->Host = env('MAIL_HOST', 'smtp.gmail.com');
        $mail->Port = env('MAIL_PORT', 465);
        $mail->Username = (string)config('mail.mailers.smtp.username', env('MAIL_USERNAME', 'no-reply@sict.udn.vn'));
        $mail->Password = (string)config('mail.mailers.smtp.password', env('MAIL_PASSWORD', ''));

        if ('gcp' === $type) {
            $hoten = $hotenSV;
            $text = 'Hệ thống quản lý đào tạo thông báo:<br /><br />Hệ thống ghi nhận đăng ký chương trình đào tạo kỹ sư/cử nhân Toàn cầu của sinh viên ' . $hoten . ' (' . $masv . ') - lớp sinh hoạt (' . $lopsh . ')</b>.<br />Thông tin cụ thể đăng ký như sau:<br /><br />- ' . $ccontent . '<br /> Thời gian đăng ký: ' . Carbon::now() . '<br /> <br /> Đây là email tự động, vui lòng không phản hồi lại email này.';
            $subject = '[Hệ thống quản lý đào tạo] Xác nhận đăng ký chương trình đào tạo kỹ sư toàn cầu của sinh viên ' . $hoten . ' (' . $masv . ')';
        } else {
            $hoten = $tenFrom;
            $text = 'Hệ thống quản lý đào tạo thông báo:<br /><br />Hệ thống ghi nhận đăng ký chuyên ngành của sinh viên ' . $hoten . ' (' . $masv . ') - lớp sinh hoạt (' . $lopsh . ')</b>.<br />Thông tin cụ thể đăng ký và thứ tự nguyện vọng như sau:<br /><br />- ' . $ccontent . '<br /> Thời gian đăng ký: ' . Carbon::now() . '<br /> <br /> Đây là email tự động, vui lòng không phản hồi lại email này.';
            $subject = '[Hệ thống quản lý đào tạo] Xác nhận đăng ký chuyên ngành của sinh viên ' . $hoten . ' (' . $masv . ')';
        }

        $mail->SetFrom($emailFrom, $tenFrom);
        $mail->Subject = $subject;
        $mail->IsHTML(true);

        if ('gcp' === $type) {
            $mail->AddAddress(setting('email.daotao', 'daotao@vku.udn.vn'), 'Phòng Đào tạo');
            $mail->AddAddress($emailFrom, $tenFrom);
        }

        if ('' != $emailGVCN) {
            $mail->AddAddress($emailGVCN, $tenGVCN);
        }

        if ('' != $emailSV) {
            $mail->AddAddress($emailSV, $hotenSV);
        } else {
            $mail->AddAddress($emailFrom, $tenFrom);
        }
        $mail->AddBCC(setting('email.bcc_admin', 'natuan@vku.udn.vn'));

        $mail->MsgHTML($text);
        $mail->Send();
    }
}
