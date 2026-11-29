<?php

namespace App\Handler\Home;

use Illuminate\Support\Facades\DB;
use App\Entity\Cms;
use App\Entity\Namhoc;
use App\Repository\CmsRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

class HomeHandler
{
    public function __construct(
        private readonly CmsRepository $cmsRepository
    ) {
    }

    public function getBaoNghi($namhocId, $hocky)
    {
        return DB::select('SELECT DISTINCT(a.tenlop), c.chucdanh, c.hodem, c.ten, b.ngaybaonghi FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? ORDER BY b.ngaybaonghi DESC', [$namhocId, $hocky]);
    }

    public function getBaoBu($namhocId, $hocky)
    {
        return DB::select('SELECT DISTINCT(a.tenlop), b.tiet, c.chucdanh, c.hodem, c.ten, b.ngaybaobu, d.tenphong FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND a.namhoc = ? AND a.hocky = ? ORDER BY ngaybaobu DESC', [$namhocId, $hocky]);
    }

    /**
     * Get normalized CMS articles for a category.
     *
     * @param int $categoryId
     * @param int $limit
     * @param int $offset
     *
     * @return SupportCollection
     */
    public function getCategoryCms(int $categoryId, int $limit, int $offset): SupportCollection
    {
        return $this->normalizeCmsDates($this->cmsRepository->getCategoryArticles($categoryId, $limit, $offset));
    }

    public function getCmsDetail($id)
    {
        $sql = 'SELECT *, Title_l0 AS Title, DateUpdated AS UpdatedDate, ViewedCount AS Count, Content_l0 AS Content  FROM table_cms WHERE CmsID = ?';
        $cms = DB::select($sql, [$id]);

        return count($cms) > 0 ? $cms[0] : null;
    }

    public function incrementCmsViewCount($id, $currentCount)
    {
        $dem = $currentCount + 1;
        DB::update("UPDATE table_cms SET ViewedCount = $dem WHERE CmsID = $id");
    }

    /**
     * Get normalized featured CMS articles.
     *
     * @param int $limit
     * @param int $offset
     *
     * @return SupportCollection
     */
    public function getCompactCmsNoiBat(int $limit, int $offset): SupportCollection
    {
        return $this->normalizeCmsDates($this->cmsRepository->getFeaturedArticles($limit, $offset));
    }

    public function getCmsById($id)
    {
        return Cms::query()->where('CmsID', $id)->first();
    }

    /**
     * Get normalized CMS articles for the student process page.
     *
     * @param int $limit
     * @param int $offset
     *
     * @return SupportCollection
     */
    public function getCmsQuyTrinh(int $limit, int $offset): SupportCollection
    {
        return $this->normalizeCmsDates($this->cmsRepository->getStudentProcessArticles(5, $limit, $offset));
    }

    public function getChiaNhomLophocphan($hocky, $namhocId)
    {
        return DB::select('SELECT DISTINCT(chianhom) FROM table_lophocphan WHERE hocky = ? AND namhoc = ? AND chianhom is not null AND chianhom != 100 ORDER BY chianhom ', [$hocky, $namhocId]);
    }

    public function getLophocphanTKBQuery($hocky, $namhocId)
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->leftJoin('table_giangvien AS second', 'second.id', '=', 'table_lophocphan.id_gv2')
            ->where('table_lophocphan.hocky', $hocky)
            ->where('table_lophocphan.namhoc', $namhocId);
    }

    public function getNamHocChuaTrong()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->get()->toArray();
    }

    /**
     * Get academic years as objects for timetable dropdowns.
     *
     * @return Collection
     */
    public function getNamHocListForDropdown()
    {
        return Namhoc::query()
            ->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->get();
    }

    public function getNamHocHienHanhShort()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();
    }

    public function getNamHocHienHanhFull()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'batdaunamhoc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();
    }

    public function getDsLopSh($phongbanId)
    {
        return DB::select('SELECT a.*, b.hodem, b.ten, b.chucdanh FROM table_lopsh AS a, table_giangvien AS b WHERE a.trangthai = 1 AND a.gv_id = b.id AND phongban_id = ?', [$phongbanId]);
    }

    public function getEmailLopSinhHoat($id)
    {
        return DB::select('SELECT a.email, b.gv_id FROM table_sinhvien AS a, table_lopsh AS b WHERE b.id = a.lopsh_id AND  a.lopsh_id= ?', [$id]);
    }

    public function getEmailGiangVien($id)
    {
        $result = DB::select('SELECT email FROM table_giangvien WHERE id=?', [$id]);

        return count($result) > 0 ? $result[0]->email : null;
    }

    public function getGiangVienTkb($hocky, $namhocId)
    {
        return DB::select('SELECT DISTINCT(a.id_gv), b.*, c.* FROM table_giangvien AS b, table_lophocphan AS a, donvi AS c WHERE a.id_gv = b.id AND c.id = b.donvi_id AND a.hocky = ? AND a.namhoc = ? ORDER by b.ten', [$hocky, $namhocId]);
    }

    public function getGiangVienTkbIn($hocky, $namhocId, $idGvs)
    {
        return DB::select('SELECT DISTINCT(a.id_gv), b.*, c.* FROM table_giangvien AS b, table_lophocphan AS a, donvi AS c WHERE a.id_gv = b.id AND c.id = b.donvi_id AND a.hocky = ? AND a.namhoc = ? AND a.id_gv IN ' . $idGvs . ' ORDER by b.ten ', [$hocky, $namhocId]);
    }

    public function getLichTuanGV($hocky, $namhocId, $idGvs)
    {
        return DB::select('SELECT b.email, a.id_gv, a.id_gv2, b.chucdanh, b.hodem, b.ten, c.soTC, a.lhp_id, a.id AS id, a.tenlop, a.soluong,a.tuan, a.id_gv, a.phong, a.thu, a.tiet, a.id_hocphan AS idd, a.ghichu FROM table_lophocphan AS a, table_giangvien AS b, table_hocphan AS c WHERE (a.id_gv = b.id OR a.id_gv2 = b.id) AND a.id_hocphan = c.id AND b.id IN ' . $idGvs . '  AND a.hocky= ' . $hocky . ' AND a.namhoc = ' . $namhocId . ' ORDER BY tenlop ');
    }

    public function getNoiDungGiangDay($id)
    {
        return DB::select('SELECT * FROM table_lophocphan_noidung WHERE lhp_id=? GROUP BY DATE(ngaytao) ', [$id]);
    }

    public function getLophpById($id)
    {
        return DB::select('SELECT * FROM table_lophocphan WHERE id=?', [$id]);
    }

    public function getHocphanNoidungByLhp($lhpId)
    {
        return DB::select('SELECT * FROM table_hocphan_noidung WHERE id_lhp = ?  ORDER BY buoi ', [$lhpId]);
    }

    public function getHocphanNoidungByHp($hpId)
    {
        return DB::select('SELECT * FROM table_hocphan_noidung WHERE id_hocphan = ?   ORDER BY buoi', [$hpId]);
    }

    public function getHocphanById($hpId)
    {
        return DB::select('SELECT * FROM table_hocphan WHERE id=?', [$hpId]);
    }

    public function getLophocphanBaoBu($hocky, $namhocId)
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.hocky', $hocky)
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.id_hocphan', '<>', 33)
            ->where('table_lophocphan.id_hocphan', '<>', 18)
            ->where('table_lophocphan.id_hocphan', '<>', 8)
            ->where('table_lophocphan.id_hocphan', '<>', 63)
            ->where('table_lophocphan.id_hocphan', '<>', 50)
            ->orderBy('tenlop')
            ->select('table_lophocphan.id', 'chucdanh', 'hodem', 'ten', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'ghichu')
            ->get();
    }

    /**
     * Add safe display date fields to CMS articles.
     *
     * @param SupportCollection $articles
     *
     * @return SupportCollection
     */
    private function normalizeCmsDates(SupportCollection $articles): SupportCollection
    {
        return $articles->map(function (object $article): object {
            $updatedAt = $this->resolveCmsTimestamp($article->UpdatedDate ?? null);

            $article->updated_date_label = null === $updatedAt ? null : gmdate('d-m-Y', $updatedAt);
            $article->is_recent = null !== $updatedAt && $updatedAt > time() - 2 * 172800;

            return $article;
        });
    }

    /**
     * Resolve a legacy CMS date value to a timestamp.
     *
     * @param mixed $date
     *
     * @return int|null
     */
    private function resolveCmsTimestamp(mixed $date): ?int
    {
        if (null === $date || '' === $date) {
            return null;
        }

        if (is_numeric($date)) {
            return (int)$date;
        }

        $timestamp = strtotime((string)$date);

        return false === $timestamp ? null : $timestamp;
    }
}
