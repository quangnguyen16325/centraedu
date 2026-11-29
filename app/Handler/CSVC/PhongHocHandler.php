<?php

namespace App\Handler\CSVC;

use Illuminate\Support\Facades\DB;
use App\Entity\Namhoc;
use App\Entity\PhongLoai;
use App\Entity\PhongPhanHoi;
use App\DTO\CSVC\RoomQueryDTO;

class PhongHocHandler
{
    public function getThongKe($loaiId = null)
    {
        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->get()->toArray();
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        $loaiPhongs = PhongLoai::query()->orderBy('id')->get();

        // Build room filter
        $roomFilter = '';
        if ($loaiId && is_numeric($loaiId)) {
            // Only show rooms of this type
            $roomFilter = " AND a.phong IN (SELECT tenphong FROM table_phong WHERE loai = " . intval($loaiId) . ")";
        }

        $sql = 'SELECT DISTINCT phong FROM table_lophocphan a WHERE namhoc = ' . ($nhHienhanh->id ?? 0) . ' AND hocky = ' . ($nhHienhanh->hocky ?? 0) . $roomFilter . " ORDER BY CASE WHEN phong = '' OR phong = '_' OR phong IS NULL THEN 1 ELSE 0 END, phong ASC";
        $thongke = DB::select($sql);

        $selectedLoai = $loaiId;

        return compact('thongke', 'nhHienhanh', 'namhoc', 'loaiPhongs', 'selectedLoai');
    }

    public function getDashboard()
    {
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        // Room count by type
        $roomsByType = DB::select('
            SELECT pl.id, pl.mota, pl.is_phong_lab, COUNT(p.id) as total,
                   SUM(CAST(p.socho AS UNSIGNED)) as tong_socho
            FROM table_phong_loai pl
            LEFT JOIN table_phong p ON p.loai = pl.id
            GROUP BY pl.id, pl.mota, pl.is_phong_lab
            ORDER BY pl.id
        ');

        // Room count by khu
        $roomsByKhu = DB::select('
            SELECT tenkhu, COUNT(*) as total
            FROM table_phong
            WHERE id != 0 AND tenkhu IS NOT NULL AND tenkhu != ""
            GROUP BY tenkhu
            ORDER BY tenkhu
        ');

        // Summary stats
        $totalRooms = DB::selectOne('SELECT COUNT(*) as cnt FROM table_phong WHERE id != 0');
        $totalLab = DB::selectOne('SELECT COUNT(*) as cnt FROM table_phong p JOIN table_phong_loai pl ON p.loai = pl.id WHERE pl.is_phong_lab = 1');
        $totalCapacity = DB::selectOne('SELECT SUM(CAST(socho AS UNSIGNED)) as total FROM table_phong WHERE id != 0');

        // Equipment stats
        $equipStats = DB::selectOne('
            SELECT
                SUM(CASE WHEN maychieu = 1 THEN 1 ELSE 0 END) as co_maychieu,
                SUM(CASE WHEN dieuhoa = 1 THEN 1 ELSE 0 END) as co_dieuhoa,
                SUM(CASE WHEN loa = 1 THEN 1 ELSE 0 END) as co_loa,
                COUNT(*) as tong
            FROM table_phong WHERE id != 0
        ');

        // Usage stats this semester - rooms with classes assigned
        $usedRooms = DB::selectOne('
            SELECT COUNT(DISTINCT phong) as cnt
            FROM table_lophocphan
            WHERE namhoc = ? AND hocky = ? AND phong IS NOT NULL AND phong != "" AND phong != "_"
        ', [$nhHienhanh->id ?? 0, $nhHienhanh->hocky ?? 0]);

        // Recent feedbacks
        $recentFeedbacks = PhongPhanHoi::query()
            ->leftJoin('table_phong', 'table_phong_phanhoi.phong_id', '=', 'table_phong.id')
            ->select('table_phong_phanhoi.*', 'table_phong.tenphong')
            ->orderBy('table_phong_phanhoi.created_at', 'desc')
            ->limit(10)
            ->get();

        return compact(
            'nhHienhanh', 'roomsByType', 'roomsByKhu',
            'totalRooms', 'totalLab', 'totalCapacity',
            'equipStats', 'usedRooms', 'recentFeedbacks'
        );
    }

    public function storeFeedback(array $data): PhongPhanHoi
    {
        return PhongPhanHoi::create($data);
    }

    public function getDanhSach(RoomQueryDTO $dto)
    {
        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->get()->toArray();
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        $roomId = $dto->roomId;
        $phongCondition = ($roomId === 'chuaxep' || $roomId === '' || $roomId === '_')
            ? "(a.phong = '' OR a.phong = '_')"
            : "a.phong = '" . addslashes($roomId) . "'";

        $sql = 'SELECT a.*, b.* FROM table_lophocphan AS a LEFT JOIN table_phong as b ON a.phong = b.id WHERE a.namhoc = ' . ($nhHienhanh->id ?? null) . ' AND a.hocky = ' . ($nhHienhanh->hocky ?? null) . " AND " . $phongCondition . " ORDER BY FIELD(a.thu, 'Hai', 'Ba', 'Tư', 'Năm', 'Sáu', 'Bảy', '_') ";
        $thongke = DB::select($sql);

        $id = $dto->roomId;
        return compact('thongke', 'nhHienhanh', 'namhoc', 'id');
    }

    public function getDanhSachHienThi(RoomQueryDTO $dto)
    {
        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->get()->toArray();
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        $roomId = $dto->roomId;
        $phongCondition = ($roomId === 'chuaxep' || $roomId === '' || $roomId === '_')
            ? "(a.phong = '' OR a.phong = '_')"
            : "a.phong = '" . addslashes($roomId) . "'";

        $sql = 'SELECT a.*, b.* FROM table_lophocphan AS a LEFT JOIN table_phong as b ON a.phong = b.id WHERE a.namhoc = ' . ($nhHienhanh->id ?? null) . ' AND a.hocky = ' . ($nhHienhanh->hocky ?? null) . " AND " . $phongCondition . " ORDER BY FIELD(a.thu, 'Hai', 'Ba', 'Tư', 'Năm', 'Sáu', 'Bảy', '_') ";
        $lophocphan = DB::select($sql);

        $id = $dto->roomId;
        return compact('lophocphan', 'nhHienhanh', 'namhoc', 'id');
    }

    public function getThongKeMoLop()
    {
        set_time_limit(0);
        ini_set('max_execution_time', 0);

        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->get()->toArray();
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        $sql = 'SELECT COUNT(*) AS dem, a.hp_id,a.dot_id, b.tenhocphan FROM table_khaosat_chitiet AS a, table_hocphan AS b, table_khaosat AS c WHERE a.dot_id = c.id AND a.hp_id  = b.id  GROUP BY a.hp_id ORDER BY dem DESC';
        $thongke = DB::select($sql);

        return compact('thongke', 'nhHienhanh', 'namhoc');
    }
}
