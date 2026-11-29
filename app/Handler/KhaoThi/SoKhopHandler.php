<?php

namespace App\Handler\KhaoThi;


use App\Helpers\CacheHelper;
use Illuminate\Support\Facades\DB;

class SoKhopHandler
{
    /**
     * Khóa sổ khớp lớp học phần thường (cập nhật trạng thái + đẩy điểm phụ)
     */
    public function soKhopLhp(int $id): void
    {
        DB::update('update table_lophocphan set khaothi_sokhop = ?, trangthai = 1 where id = ?', [date('Y-m-d h:m:s'), $id]);
        DB::update('update table_svlophocphan set diem = diem_phu WHERE idlop = ?', [$id]);
    }

    /**
     * Mở khóa lớp học phần thường (reset trạng thái + xóa điểm)
     */
    public function moKhoaLhp(int $id): void
    {
        DB::update('update table_lophocphan set khaothi_sokhop = ?, trangthai = 0 where id = ?', [date('Y-m-d h:m:s'), $id]);
        DB::update('update table_svlophocphan set diem = ? WHERE idlop = ?', [',,,,', $id]);
    }

    /**
     * Khóa sổ khớp lớp đồ án (cập nhật trạng thái)
     */
    public function soKhopDoan(int $id): void
    {
        DB::update('update table_doan_hoidong set khaothi_sokhop = ?, trangthai = 1 where id = ?', [date('Y-m-d h:m:s'), $id]);
        DB::update('update table_svlophocphan set diem = diem_phu WHERE idlop = ?', [$id]);
    }

    /**
     * Mở khóa lớp đồ án
     */
    public function moKhoaDoan(int $id): void
    {
        DB::update('update table_doan_hoidong set khaothi_sokhop = ?, trangthai = 0 where id = ?', [date('Y-m-d h:m:s'), $id]);
    }

    /**
     * Mở khóa nhập điểm theo loại (giuaky/thanhphan/cuoiky)
     */
    public function moKhoaNhapDiem(int $id, string $type): void
    {
        $xacnhan = '';

        if ('giuaky' === $type) {
            $xacnhan = 'xacnhangiuaky';
        } elseif ('thanhphan' === $type) {
            $xacnhan = 'xacnhanthanhphan';
        } elseif ('cuoiky' === $type) {
            $xacnhan = 'xacnhancuoiky';
        }

        if ('' !== $xacnhan) {
            DB::update('update table_khaothi_khoanhapdiem SET ' . $xacnhan . ' = null where idlop = ?', [$id]);
        }
    }

    /**
     * Khóa điểm toàn bộ theo năm học/học kỳ (cập nhật trạng thái 2 = đào tạo sổ khớp)
     */
    public function khoaDiemTheoNamHoc(string $namhoc, string $hocky): void
    {
        DB::update('UPDATE table_lophocphan SET daotao_sokhop = ?, trangthai = 2 WHERE trangthai = 1 AND id IN (SELECT id FROM table_lophocphan WHERE namhoc = ? AND hocky = ? AND lhp_id is null)', [date('Y-m-d h:m:s'), $namhoc, $hocky]);
    }

    public function getHocphanCache()
    {
        if (CacheHelper::exists('config/hp.json')) {
            return json_decode(CacheHelper::getRaw('config/hp.json'));
        }

        return [];
    }

    public function getClassesByCohort($namhoc, $hocky)
    {
        $hocphan_avoids = DB::select('SELECT `values` FROM table_hocphan_loai WHERE id > 1');
        $hocphan_avoid_string = '';

        foreach ($hocphan_avoids as $v) {
            $hocphan_avoid_string .= $v->values . ',';
        }
        $hocphan_avoid_array = explode(',', rtrim($hocphan_avoid_string, ','));

        $khoas = DB::select('SELECT DISTINCT(tenkhoa) AS tenkhoa FROM table_khoahoc AS a WHERE a.trangthai = 1');

        $cohortMap = [];

        foreach ($khoas as $k) {
            // tenkhoa is e.g. 'K17', 'K18'; masv is e.g. '17IT...', '18IT...'
            $numericPrefix = preg_replace('/^[Kk]/', '', $k->tenkhoa);

            $db = DB::select('SELECT DISTINCT(hocphan_id) FROM table_svlophocphan WHERE lanhoc = 1 AND namhoc = ? AND hocky = ? AND (masv LIKE ? OR masv LIKE ?)', [$namhoc, $hocky, $numericPrefix . '%', $k->tenkhoa . '%']);

            $validHocphanIds = [];
            foreach ($db as $sv) {
                if (!in_array($sv->hocphan_id, $hocphan_avoid_array)) {
                    $validHocphanIds[] = $sv->hocphan_id;
                }
            }

            if (empty($validHocphanIds)) {
                $cohortMap[$k->tenkhoa] = [];
                continue;
            }

            // Fetch actual class data for these hocphan IDs
            $placeholders = implode(',', array_fill(0, count($validHocphanIds), '?'));
            $params = array_merge([$namhoc, $hocky], $validHocphanIds);

            $classes = DB::select(
                "SELECT l.id, l.tenlop, l.id_hocphan, l.trangthai, l.soluong, l.lhp_id,
                        l.khaothi_sokhop, l.daotao_sokhop,
                        CONCAT(g.chucdanh, '.', g.hodem, ' ', g.ten) AS giangvien,
                        g.email AS gv_email,
                        (SELECT COUNT(*) FROM table_svlophocphan sv WHERE sv.idlop = l.id) AS siso
                 FROM table_lophocphan l
                 JOIN table_giangvien g ON g.id = l.id_gv
                 WHERE l.namhoc = ? AND l.hocky = ? AND l.id_hocphan IN ({$placeholders}) AND l.lhp_id IS NULL
                 ORDER BY l.tenlop ASC",
                $params
            );

            $cohortMap[$k->tenkhoa] = $classes;
        }

        return $cohortMap;
    }
}
