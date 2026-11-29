<?php

namespace App\Handler\GV;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Entity\Namhoc;
use App\Service\GiangvienService;

use App\Helpers\CacheHelper;
class GioGiangHandler
{
    private GiangvienService $giangvienService;

    public function __construct(GiangvienService $giangvienService)
    {
        $this->giangvienService = $giangvienService;
    }

    /**
     * Standardize academic year and semester retrieval.
     */
    public function applySessionOverrides(?object $dto = null): array
    {
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();
        $namhocId = $nhHienhanh?->id ?? 1;
        $hocky = $nhHienhanh?->hocky ?? 1;

        if (session()->has('namhoc')) {
            $namhocId = session()->get('namhoc');
        }
        if (session()->has('hocky')) {
            $hocky = session()->get('hocky');
        }

        if ($dto) {
            if (isset($dto->namhoc) && $dto->namhoc) {
                $namhocId = (int)$dto->namhoc;
            }
            if (isset($dto->hocky) && $dto->hocky) {
                $hocky = (int)$dto->hocky;
            }
        }

        return ['id' => $namhocId, 'hocky' => $hocky, 'nambatdau' => $nhHienhanh->nambatdau ?? null, 'namketthuc' => $nhHienhanh->namketthuc ?? null];
    }

    /**
     * Get academic year data (all and current).
     */
    public function getAcademicYearData(?object $dto = null)
    {
        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)->orderBy('id')->get()->toArray();

        $context = $this->applySessionOverrides($dto);
        $nhHienhanh = (object)$context;

        return compact('namhoc', 'nhHienhanh');
    }

    /**
     * Get teacher info and class data for gioGiang page.
     */
    public function getTeacherClassData($email, $nhHienhanh)
    {
        $ttGv = $this->giangvienService->findByEmail($email);

        if (null == $ttGv) {
            return null;
        }

        $lopsh = DB::table('table_hocphan_loai')->select('values')->where('type', '3')->first();

        if (null == $lopsh) {
            return null;
        }
        $idLopsh = (int)$lopsh->values;

        // GET LOP CHU NHIEM
        $lopchunhiem = DB::select("SELECT '0' AS lythuyet, '0' AS trongso, b.email,'' as id_gv, '' as id_gv2, a.gv_id, b.chucdanh, b.hodem, b.ten, '' AS soTC, 'lopsh' AS lhp_id, a.id, CONCAT('Chủ nhiệm lớp ',tenlop) AS tenlop, '' AS soluong, '' AS tuan, '' AS phong, '' AS thu, '' AS tiet, " . $idLopsh . " AS idd, '' AS ghichu FROM table_lopsh AS a, table_giangvien AS b WHERE (a.gv_id = b.id) AND b.email LIKE '" . $email . "' ORDER BY tenlop ");

        $dsLophp = DB::select("SELECT (SELECT COUNT(id) FROM table_lophocphan WHERE lhp_id = a.id) AS lythuyet, (SELECT trongso FROM table_trongso_lhp WHERE id_lhp = a.id AND trongso = '0.60' GROUP BY id_lhp) AS trongso, b.email, a.id_gv, a.id_gv2, a.id_hocphan, b.chucdanh, b.hodem, b.ten, c.soTC, a.lhp_id, a.id AS id, a.tenlop, a.soluong,a.tuan, a.id_gv, a.phong, a.thu, a.tiet, a.id_hocphan AS idd, a.ghichu 
        FROM table_lophocphan AS a, table_giangvien AS b, table_hocphan AS c 
        WHERE (a.id_gv = b.id OR a.id_gv2 = b.id) AND a.id_hocphan = c.id 
        AND b.email LIKE ? 
        AND a.hocky= ? 
        AND a.namhoc = ? 
        ORDER BY tenlop ", [$email, $nhHienhanh->hocky ?? ($nhHienhanh['hocky'] ?? null), $nhHienhanh->id ?? ($nhHienhanh['id'] ?? null)]);

        $dsLophp = array_merge($lopchunhiem, $dsLophp);

        return compact('ttGv', 'dsLophp');
    }

    /**
     * Get all teachers teaching in the current semester.
     */
    private function getDistinctTeacherIds($nhHienhanh)
    {
        $dsGv1 = DB::select("SELECT DISTINCT(a.id_gv) AS id, b.email FROM table_lophocphan AS a, table_giangvien AS b WHERE a.id_gv = b.id  AND b.email != '' AND hocky= " . ($nhHienhanh['hocky'] ?? null) . ' AND namhoc = ' . ($nhHienhanh['id'] ?? null));
        $dsGv2 = DB::select("SELECT DISTINCT(a.id_gv2) AS id, b.email FROM table_lophocphan AS a, table_giangvien AS b WHERE a.id_gv2 = b.id  AND b.email != ''AND  hocky= " . ($nhHienhanh['hocky'] ?? null) . ' AND namhoc = ' . ($nhHienhanh['id'] ?? null));

        $dsTong = [];

        foreach ($dsGv1 as $g) {
            if (is_numeric($g->id) && !in_array($g->id, $dsTong)) {
                $dsTong[] = $g->id;
            }
        }

        foreach ($dsGv2 as $g) {
            if (is_numeric($g->id) && !in_array($g->id, $dsTong)) {
                $dsTong[] = $g->id;
            }
        }

        return $dsTong;
    }

    /**
     * Build and cache admin teaching hours data (gioGiangAdmin with cache=true).
     */
    public function buildAdminCacheData($nhHienhanh)
    {
        $dsTong = $this->getDistinctTeacherIds($nhHienhanh);

        $dsLophp = DB::select("SELECT (SELECT COUNT(id) FROM table_lophocphan WHERE lhp_id = a.id) AS lythuyet, '' AS trongso, b.email, a.id_gv, a.id_gv2, b.chucdanh, b.hodem, b.ten, c.soTC, a.lhp_id, a.id AS id, a.tenlop, a.soluong,a.tuan, a.phong, a.thu, a.tiet, a.id_hocphan, a.id_hocphan AS idd, a.ghichu FROM table_lophocphan AS a, table_giangvien AS b, table_hocphan AS c WHERE (a.id_gv = b.id OR a.id_gv2 = b.id) AND a.id_hocphan = c.id AND b.id = " . $dsTong[0] . '  AND a.hocky= ' . ($nhHienhanh['hocky'] ?? null) . ' AND a.namhoc = ' . ($nhHienhanh['id'] ?? null) . ' ORDER BY tenlop ');

        $i = 0;

        foreach ($dsTong as $gvId) {
            $i++;

            if (1 == $i) {
                continue;
            }

            if ('' == $gvId) {
                continue;
            }

            // GET LOP CHU NHIEM
            $lopchunhiem = DB::select("SELECT '0' AS lythuyet, '' AS trongso, b.email, a.gv_id AS id_gv, '' as id_gv2, b.chucdanh, b.hodem, b.ten, '' AS soTC, 'lopsh' AS lhp_id, a.id, CONCAT('Chủ nhiệm lớp ',tenlop) AS tenlop, '' AS id_hocphan, '' AS soluong, '' AS tuan, '' AS phong, '' AS thu, '' AS tiet, '' AS idd, '' AS ghichu FROM table_lopsh AS a, table_giangvien AS b WHERE (a.gv_id = b.id) AND b.id = " . $gvId . ' ORDER BY tenlop ');

            $dsLophp = array_merge($lopchunhiem, $dsLophp);

            $lophp2 = DB::select("SELECT (SELECT COUNT(id) FROM table_lophocphan WHERE lhp_id = a.id) AS lythuyet,  (SELECT trongso FROM table_trongso_lhp WHERE id_lhp = a.id AND trongso = '0.60' GROUP BY id_lhp) AS trongso, b.email, a.id_gv, a.id_gv2, b.chucdanh, b.hodem, b.ten, c.soTC, a.lhp_id, a.id AS id, a.tenlop, a.soluong,a.tuan, a.phong, a.thu, a.tiet, a.id_hocphan, a.id_hocphan AS idd, a.ghichu FROM table_lophocphan AS a, table_giangvien AS b, table_hocphan AS c WHERE (a.id_gv = b.id OR a.id_gv2 = b.id) AND a.id_hocphan = c.id AND b.id = " . $gvId . ' AND a.hocky= ' . ($nhHienhanh['hocky'] ?? null) . ' AND a.namhoc = ' . ($nhHienhanh['id'] ?? null) . ' ORDER BY tenlop ');

            $dsLophp = array_merge($dsLophp, $lophp2);
        }

        // Save main JSON cache
        CacheHelper::put('giogiang/_giogiang_' . ($nhHienhanh['id'] ?? null) . '_' . ($nhHienhanh['hocky'] ?? null) . '.json', response()->json($dsLophp)->getContent());

        $output = 'Cached OK';
        $lhpArray = [];

        foreach ($dsLophp as $item) {
            $item->tenlop = str_replace('_', '', $item->tenlop);
            $item->tenlop = str_replace('*', ' (CĐ)', $item->tenlop);

            $tenlop = $item->tenlop . '_' . $item->id_gv;

            // Skip schedule and seminar
            if (isset($item->id_hocphan) && (166 == $item->id_hocphan || 167 == $item->id_hocphan)) {
                continue;
            }

            // Skip duplicate class names
            if (!in_array($tenlop, $lhpArray)) {
                $lhpArray[] = $tenlop;
            } else {
                continue;
            }

            if ('lopsh' != $item->lhp_id) {
                $soluong = $this->calculateClassSize($item);

                $tenlopSlug = str_slug($tenlop);
                CacheHelper::put('giogiang/' . ($nhHienhanh['id'] ?? null) . '_' . ($nhHienhanh['hocky'] ?? null) . ' ' . $tenlopSlug . '.json', response()->json($soluong)->getContent());
                $output .= '<br/>- ' . $tenlopSlug . ' - ' . $soluong . ' sv - Cached OK';
            }
        }

        return $output . '<br/>Finish';
    }

    /**
     * Calculate class size for a given class item.
     */
    private function calculateClassSize($item)
    {
        $doan = DB::table('table_hocphan_loai')->select('values')->where('type', '1')->first();
        $hocphanId = explode(',', $doan->values);

        $doan2 = DB::table('table_hocphan_loai')->select('values')->where('type', '7')->first();
        $hocphanDoantotnghiepId = explode(',', $doan2->values);

        if (false !== strpos($item->tenlop, '(CĐ)')) {
            $soluong = DB::select('select id from `table_svlophocphan`  where idlop = ' . $item->id . ' ');

            return count($soluong);
        }

        if (null != $item->lhp_id && in_array($item->lhp_id, $hocphanId)) {
            if (null != $item->lhp_id && in_array($item->lhp_id, $hocphanDoantotnghiepId)) {
                $tienganh = 0;
                $soluongnhom = DB::select('SELECT doan_chitiet_id FROM table_doan WHERE sv_lophocphan_id IN(SELECT id FROM table_svlophocphan WHERE idlop = ' . $item->id . ') AND nhom is null');

                foreach ($soluongnhom as $slnhom) {
                    $tienganh++;
                }

                return $tienganh;
            } else {
                $lon = 0;
                $nho = 0;

                $soluongnhom = DB::select('SELECT doan_chitiet_id FROM table_doan WHERE sv_lophocphan_id IN(SELECT id FROM table_svlophocphan WHERE idlop = ' . $item->id . ') AND nhom is null');

                foreach ($soluongnhom as $slnhom) {
                    $nhomlon = DB::select('SELECT COUNT(doan_chitiet_id) AS count FROM table_doan WHERE nhom = ' . $slnhom->doan_chitiet_id);

                    if (null != $nhomlon) {
                        if ($nhomlon[0]->count > 0) {
                            $lon++;
                        } else {
                            $nho++;
                        }
                    } else {
                        $nho++;
                    }
                }

                return $lon . '-' . $nho;
            }
        } elseif (null != $item->lhp_id) {
            $soluong = DB::select('select id from `table_svlophocphan`  where idlop = ' . $item->id . ' ');

            return count($soluong);
        } else {
            $soluong = DB::select('select id from `table_svlophocphan`  where idlop = ' . $item->id . ' and `trangthai` = 0 ');

            return count($soluong);
        }
    }

    /**
     * Load cached admin teaching hours data (gioGiangAdmin without cache).
     */
    public function loadCachedAdminData($nhHienhanh)
    {
        $path = 'giogiang/_giogiang_' . ($nhHienhanh['id'] ?? null) . '_' . ($nhHienhanh['hocky'] ?? null) . '.json';
        if (!CacheHelper::exists($path)) {
            return [];
        }
        return CacheHelper::getList($path);
    }

    /**
     * Get data for gioGiang2 page (all teachers' classes for admin).
     */
    public function getAllTeachersClassData($nhHienhanh)
    {
        $dsGv1 = DB::select("SELECT DISTINCT(a.id_gv), b.email FROM table_lophocphan AS a, table_giangvien AS b WHERE a.id_gv = b.id  AND b.email != '' AND hocky= " . ($nhHienhanh['hocky'] ?? null) . ' AND namhoc = ' . ($nhHienhanh['id'] ?? null));

        $dsTong = [];

        foreach ($dsGv1 as $g) {
            if (!in_array($g->id_gv, $dsTong)) {
                $dsTong[] = $g->id_gv;
            }
        }

        $dsLophp = [];

        foreach ($dsTong as $gvId) {
            if ('' == $gvId) {
                continue;
            }

            $lophp2 = DB::select('SELECT a.id_gv, c.soTC, a.lhp_id, a.id AS id, a.tenlop, a.soluong,a.id_hocphan FROM table_lophocphan AS a, table_hocphan AS c WHERE a.id_hocphan = c.id AND a.id_gv = ' . $gvId . ' AND a.hocky= ' . ($nhHienhanh['hocky'] ?? null) . ' AND a.namhoc = ' . ($nhHienhanh['id'] ?? null) . ' ORDER BY tenlop ');

            $dsLophp = array_merge($dsLophp, $lophp2);

            // GET LOP CHU NHIEM
            $lopchunhiem = DB::select("SELECT '0' AS lythuyet, b.email, a.gv_id AS id_gv, '' as id_gv2, '' AS soTC, 'lopsh' AS lhp_id, a.id, CONCAT('Chủ nhiệm lớp ',tenlop) AS tenlop, '' AS soluong, '' AS tiet FROM table_lopsh AS a, table_giangvien AS b WHERE (a.gv_id = b.id) AND b.id = " . $gvId . ' ORDER BY tenlop ');
            $dsLophp = array_merge($lopchunhiem, $dsLophp);
        }

        return $dsLophp;
    }

    /**
     * Get list of currently-teaching teachers (getGiangVien).
     */
    public function getTeachingTeachers($nhHienhanh)
    {
        return DB::select('SELECT a.tenlop, b.phone, b.email, b.chucdanh, b.hodem,b.ten, c.tendonvi FROM table_lophocphan AS a, table_giangvien AS b, table_donvi AS c
WHERE a.id_gv = b.id AND b.donvi_id = c.id AND  a.hocky= ' . ($nhHienhanh['hocky'] ?? null) . ' AND a.namhoc = ' . ($nhHienhanh['id'] ?? null));
    }

    /**
     * Get teacher info by email (for admin view).
     */
    public function getTeacherByEmail(string $email)
    {
        return $this->giangvienService->findByEmail($email);
    }
}
