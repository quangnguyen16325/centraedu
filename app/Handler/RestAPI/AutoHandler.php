<?php

namespace App\Handler\RestAPI;

use Illuminate\Support\Facades\DB;
use App\Entity\Cms;
use App\Entity\Namhoc;
use App\Entity\Sinhvien;

class AutoHandler
{
    public function getStudentByEmail($email)
    {
        return Sinhvien::query()->select('id', 'hodem', 'ten', 'email', 'masv')->where('email', $email)->first();
    }

    public function getCurrentNamhoc()
    {
        return Namhoc::query()->select('id', 'hocky', 'nambatdau', 'namketthuc')->where('hienhanh', 1)->first();
    }

    public function getLophocphanTkb($masv, $namhocId, $hocky)
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.hocky', $hocky)
            ->select('table_lophocphan.tenlop', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_lophocphan.tuan', 'table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.phong')
            ->orderBy('table_lophocphan.tenlop')
            ->get();
    }

    public function getGiangVienList()
    {
        return DB::table('table_giangvien')
            ->join('table_donvi', 'table_donvi.id', '=', 'table_giangvien.donvi_id')
            ->where('is_gv', 1)->orderBy('ten')
            ->select('table_giangvien.id', 'hodem', 'ten', 'phone', 'chucdanh', 'table_giangvien.email', 'username', 'tendonvi')
            ->get();
    }

    public function getBaiMoiNhatNoibat($time)
    {
        $sqlNoibat = "SELECT a.*, b.* FROM table_cms a, table_cms_categories b WHERE a.CategoryID = b.CategoryID AND a.UpdatedDate > '" . $time . "' ORDER BY a.UpdatedDate DESC ";

        return DB::select($sqlNoibat);
    }

    public function getThongBaoNghi($time, $namhocId, $hocky)
    {
        return DB::select("SELECT DISTINCT(a.tenlop), c.chucdanh, c.hodem, c.ten, b.ngaybaonghi FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND ngaybaonghi > '" . $time . "' AND a.hocky = ? ORDER BY b.ngaybaonghi DESC", [$namhocId, $hocky]);
    }

    public function getThongBaoBu($namhocId, $hocky)
    {
        return DB::select('SELECT DISTINCT(a.tenlop), c.chucdanh, c.hodem, c.ten, b.ngaybaobu, d.tenphong FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND a.namhoc = ? AND a.hocky = ? ORDER BY ngaybaobu DESC', [$namhocId, $hocky]);
    }

    public function getCategoryStatsNoibat($limit, $offset)
    {
        $sqlNoibat = "SELECT a.*, b.* FROM table_cms a, table_cms_categories b WHERE a.CategoryID = b.CategoryID AND a.Status = 1 ORDER BY UpdatedDate DESC LIMIT $limit, $offset";

        return DB::select($sqlNoibat);
    }

    public function getCategoryBySlug($cSlug, $limit, $offset)
    {
        $sql = "SELECT a.*, b.* FROM table_cms a, table_cms_categories b WHERE a.CategoryID = b.CategoryID AND b.cSlug LIKE '$cSlug' ORDER BY UpdatedDate DESC LIMIT $limit, $offset";

        return DB::select($sql);
    }

    public function getCmsById($id)
    {
        return Cms::query()->where('CmsID', $id)->first();
    }
}
