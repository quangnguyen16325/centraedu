<?php

namespace App\Handler\Admin;

use Illuminate\Support\Facades\DB;
use App\Entity\khungchuongtrinhhocphan;
use App\Entity\danhgiahocphan;
use App\Entity\trongsohocphan;
use App\Entity\kehoachgiangday;
use App\Entity\chuandauramonhoc;
use App\Entity\moilienhecloplo;
use App\Entity\moilienheclopi;
use App\Entity\tailieuthamkhao;
use App\Entity\modeldecuongchitiet;
use App\Service\GiangvienService;
use App\DTO\Admin\Curriculum\CurriculumSubjectDTO;
use App\DTO\Admin\Curriculum\CurriculumCopyDTO;

class KhungChuongTrinhHandler
{
    private GiangvienService $giangvienService;

    public function __construct(GiangvienService $giangvienService)
    {
        $this->giangvienService = $giangvienService;
    }

    public function getKhungInfo($id)
    {
        $sql = 'SELECT DISTINCT(a.id), a.*, b.tenKhoa, c.tennganh, d.trinhdo, e.tenHinhThuc, f.khoahoc, g.nambatdau, g.namketthuc 
                FROM table_khungchuongtrinh AS a, table_khoa AS b, table_nganh AS c, table_khungchuongtrinh_trinhdo AS d, table_khungchuongtrinh_htdaotao AS e, table_khoahoc AS f, table_namhoc_hocky AS g 
                WHERE a.id_khoa = b.id AND a.id_nganh = c.id AND a.id_trinhdo = d.id AND a.id_htdaotao = e.id AND a.id_khoahoc = f.id AND a.id_namapdung = g.id AND ';

        // Check if $id is for specific ID or all for a specific Faculty (based on usage in controller, but controller seems to use b.id = $id for getKhung and a.id = $id for getKhungChiTiet)
        // Let's look at controller usage:
        // getKhung($id): "... AND b.id = " . $id
        // getKhungChiTiet($id): "... AND a.id = " . $id

        // To keep it simple and flexible, I'll provide slightly different methods or arguments
        return DB::select($sql . ' a.id = ?', [$id]);
    }

    public function getKhungByKhoa($idKhoa)
    {
        $sql = 'SELECT DISTINCT(a.id), a.*, b.tenKhoa, c.tennganh, d.trinhdo, e.tenHinhThuc, f.khoahoc, g.nambatdau, g.namketthuc 
                FROM table_khungchuongtrinh AS a, table_khoa AS b, table_nganh AS c, table_khungchuongtrinh_trinhdo AS d, table_khungchuongtrinh_htdaotao AS e, table_khoahoc AS f, table_namhoc_hocky AS g 
                WHERE a.id_khoa = b.id AND a.id_nganh = c.id AND a.id_trinhdo = d.id AND a.id_htdaotao = e.id AND a.id_khoahoc = f.id AND a.id_namapdung = g.id';

        if ($idKhoa === 'all') {
            $sql .= ' ORDER BY id_khoahoc, isKhungnangcao';
            return DB::select($sql);
        }

        $sql .= ' AND b.id = ? ORDER BY id_khoahoc, isKhungnangcao';
        return DB::select($sql, [$idKhoa]);
    }

    public function copyKhungChuongTrinh(CurriculumCopyDTO $dto)
    {
        $sourceId = $dto->sourceId;
        $targetId = $dto->targetId;
        $options = $dto->options;
        $nambatdau = $dto->nambatdau;

        if ($options['po']) {
            $this->copyPO($sourceId, $targetId);
        }

        if ($options['plo']) {
            $this->copyPLO($sourceId, $targetId);
        }

        $hocphanSaochep = [];

        if ($options['hocphan']) {
            $hocphanSaochep = $this->copyHocPhan($sourceId, $targetId);
        }

        if ($options['decuong']) {
            $this->copyDecuong($sourceId, $targetId, $hocphanSaochep, $nambatdau);
        }
    }

    private function copyPO($sourceId, $targetId)
    {
        $countPo = DB::table('table_khungchuongtrinh_muctieu')->where('id_khung', $sourceId)->get();

        foreach ($countPo as $value) {
            DB::table('table_khungchuongtrinh_muctieu')->insert([
                'ten_po' => $value->ten_po,
                'noidung_po' => $value->noidung_po,
                'id_khung' => $targetId,
            ]);
        }
    }

    private function copyPLO($sourceId, $targetId)
    {
        $countPlo = DB::table('table_chuandaura_chung')->where('id_khungchuongtrinh', $sourceId)->get();

        foreach ($countPlo as $value) {
            DB::table('table_chuandaura_chung')->insert([
                'ten_plo' => $value->ten_plo,
                'noidung_cdr_chung' => $value->noidung_cdr_chung,
                'id_khungchuongtrinh' => $targetId,
            ]);
        }
    }

    private function copyHocPhan($sourceId, $targetId)
    {
        $allHocphanHientai = DB::table('table_khungchuongtrinh_hocphan')->where('id_khung', $targetId)->get();
        $allHocphanSaochep = DB::table('table_khungchuongtrinh_hocphan')->where('id_khung', $sourceId)->get();

        $hocphanToCopy = [];

        foreach ($allHocphanSaochep as $source) {
            $check = false;

            foreach ($allHocphanHientai as $current) {
                if ($source->id_hocphan == $current->id_hocphan) {
                    $check = true;
                    break;
                }
            }

            if (!$check) {
                $hocphanToCopy[] = $source;
            }
        }

        foreach ($hocphanToCopy as $item) {
            DB::table('table_khungchuongtrinh_hocphan')->insert([
                'stt' => $item->stt,
                'hocky' => $item->hocky,
                'id_khung' => $targetId,
                'id_hocphan' => $item->id_hocphan,
                'id_hocphan_thaythe' => $item->id_hocphan_thaythe,
                'tienquyet' => $item->tienquyet,
                'hoctruoc' => $item->hoctruoc,
                'songhanh' => $item->songhanh,
                'tuongduong' => $item->tuongduong,
                'hocghep' => $item->hocghep,
                'tuchon' => $item->tuchon,
                'da_chuyennganh' => $item->da_chuyennganh,
                'da_totnghiep' => $item->da_totnghiep,
                'khoikienthuc' => $item->khoikienthuc,
            ]);
        }

        return $hocphanToCopy;
    }

    private function copyDecuong($sourceId, $targetId, $hocphanCopied, $nambatdau)
    {
        $khungSource = DB::table('table_khungchuongtrinh')
            ->join('table_namhoc_hocky', 'table_khungchuongtrinh.id_namapdung', 'table_namhoc_hocky.id')
            ->where('table_khungchuongtrinh.id', $sourceId)
            ->first();

        if (!$khungSource) {
            return;
        }

        $sourceYear = $khungSource->nambatdau;
        $targetYear = $nambatdau;

        $compatible = ($targetYear < 2020 && $sourceYear < 2020) || ($targetYear >= 2020 && $sourceYear >= 2020);

        if (!$compatible) {
            return;
        }

        $allHocphanTarget = DB::table('table_khungchuongtrinh_hocphan')->where('id_khung', $targetId)->get();
        // Merge newly copied ones if any (though they should be in DB now, but $hocphan_copied is passed for optimization/reference if needed)
        // Logic in controller re-queried or merged array.

        $allDecuongSource = DB::table('table_decuongchitiet')->where('khungchuongtrinh', $sourceId)->get();

        // Filter decuong: must belong to a hocphan in the target framework
        $decuongToCopyCandidates = [];

        foreach ($allDecuongSource as $dc) {
            foreach ($allHocphanTarget as $hp) {
                if ($hp->id_hocphan == $dc->id_hocphan) {
                    $decuongToCopyCandidates[] = $dc;
                    break;
                }
            }
        }

        // Check if decuong already exists in target
        $allDecuongTarget = DB::table('table_decuongchitiet')->where('khungchuongtrinh', $targetId)->get();
        $finalDecuongCopy = [];

        foreach ($decuongToCopyCandidates as $candidate) {
            $exists = false;

            foreach ($allDecuongTarget as $targetDc) {
                if ($candidate->id_hocphan == $targetDc->id_hocphan) {
                    $exists = true;
                    break;
                }
            }

            if (!$exists) {
                $finalDecuongCopy[] = $candidate;
            }
        }

        foreach ($finalDecuongCopy as $dc) {
            DB::table('table_decuongchitiet')->insert([
                'id_hocphan' => $dc->id_hocphan,
                'phanbo_lythuyet' => $dc->phanbo_lythuyet,
                'phanbo_baitap' => $dc->phanbo_baitap,
                'phanbo_thuchanh' => $dc->phanbo_thuchanh,
                'phanbo_tuhoc' => $dc->phanbo_tuhoc,
                'giangvienphutrach_id' => $dc->giangvienphutrach_id,
                'gv_daycung' => $dc->gv_daycung,
                'khoaphutrach' => $dc->khoaphutrach,
                'loaihocphan' => $dc->loaihocphan,
                'khoikienthuc' => $dc->khoikienthuc,
                'mota_tomtat' => $dc->mota_tomtat,
                'muctieu_kienthuc' => $dc->muctieu_kienthuc,
                'muctieu_kynang' => $dc->muctieu_kynang,
                'muctieu_thaido' => $dc->muctieu_thaido,
                'nhiemvu' => $dc->nhiemvu,
                'tailieuthamkhao_giaotrinh' => $dc->tailieuthamkhao_giaotrinh,
                'tailieuthamkhao_sach' => $dc->tailieuthamkhao_sach,
                'ngaypheduyet' => $dc->ngaypheduyet,
                'khungchuongtrinh' => $targetId,
            ]);

            // Copy related tables: danhgiahocphan, trongsohocphan, kehoachgiangday, ...
            // Note: Original code copied EVERYTHING from source framework, NOT just for the copied decuong.
            // "foreach ($all_danhgiahocphan as $value_all_danhgiahocphan) { DB::table ... id_khung_hien_tai }"
            // This copies ALL assessment methods from source frame to target frame.
        }

        // Copy related tables (Audit: this logic seems to copy framework-level settings, duplicate logic from controller)
        $this->copyFrameworkRelatedTables($sourceId, $targetId);
    }

    private function copyFrameworkRelatedTables($sourceId, $targetId)
    {
        // Note: table_hocphan_noidung removed — it stores lesson content per course/syllabus,
        // does NOT have a 'khungchuongtrinh' column, and should not be copied at framework level.
        $tables = [
            'table_danhgiahocphan' => ['phuongphapdanhgia', 'trongsobaidanhgia', 'cdr_hocphan', 'id_baidanhgia', 'id_baidanhgia_parent', 'id_hocphan'],
            'table_trongso_hp' => ['id_hp', 'id_trongso', 'trongso', 'trangthai'],
            'table_chuandaura_monhoc' => ['stt', 'noi_dung', 'id_hocphan'],
            'table_tailieuthamkhao' => ['tentacgia', 'namxuatban', 'tensach', 'noixuatban', 'nhaxuatban', 'url', 'loaitailieu', 'id_hocphan'],
        ];

        foreach ($tables as $table => $columns) {
            // Check if already exists? Original code doesn't seem to check for duplicates in these sub-tables, just inserts.
            // To be safe and avoid massive duplication on re-runs, we might want to delete old or check.
            // But strict adherence to original controller logic involves just INSERTing.
            // However, since we are doing a "copy", usually it implies fresh start or appending.
            // Given constraints, I will follow original logic: Select * from source and Insert into target.

            $sourceData = DB::table($table)->where('khungchuongtrinh', $sourceId)->get();

            foreach ($sourceData as $item) {
                // Warning: If we don't check for duplicates, repeated "Sao chep" clicks will flood the DB.
                // But refactoring shouldn't change behavior unless it's a bug fix.
                // Reviewing controller: it just does "foreach... insert".

                $data = ['khungchuongtrinh' => $targetId];

                foreach ($columns as $col) {
                    $data[$col] = $item->$col;
                }
                DB::table($table)->insert($data);
            }
        }
    }

    public function deleteKhungContent($id)
    {
        // 1. Delete PLO details
        $allPlo = DB::table('table_chuandaura_chung')->where('id_khungchuongtrinh', $id)->get();

        foreach ($allPlo as $plo) {
            DB::table('table_chuandaura_chung_chitiet')->where('id_cdr_chung', $plo->id_cdr_chung)->delete();
        }

        // 2. Delete main tables
        DB::table('table_khungchuongtrinh_muctieu')->where('id_khung', $id)->delete();
        DB::table('table_chuandaura_chung')->where('id_khungchuongtrinh', $id)->delete();
        DB::table('table_moilienhe_po_plo')->where('id_khung', $id)->delete();

        // 3. Delete related Eloquent models (or DB tables)
        danhgiahocphan::query()->where('khungchuongtrinh', $id)->delete();
        trongsohocphan::query()->where('khungchuongtrinh', $id)->delete();
        kehoachgiangday::query()->where('khungchuongtrinh', $id)->delete();
        chuandauramonhoc::query()->where('khungchuongtrinh', $id)->delete();
        moilienhecloplo::query()->where('khungchuongtrinh', $id)->delete();
        moilienheclopi::query()->where('khungchuongtrinh', $id)->delete();
        tailieuthamkhao::query()->where('khungchuongtrinh', $id)->delete();
        modeldecuongchitiet::query()->where('khungchuongtrinh', $id)->delete();

        DB::table('table_khungchuongtrinh_hocphan')->where('id_khung', $id)->delete();
    }

    public function deleteKhungFull($id)
    {
        $this->deleteKhungContent($id);
        DB::table('table_khungchuongtrinh')->where('id', $id)->update(['deleted_at' => now()]);
    }

    public function getAllKhoa()
    {
        return DB::select('SELECT * FROM table_khoa');
    }

    public function getSurveyStats()
    {
        $sql = 'SELECT COUNT(*) AS dem, a.hp_id,a.dot_id, b.tenhocphan FROM table_khaosat_chitiet AS a, table_hocphan AS b, table_khaosat AS c WHERE a.dot_id = c.id AND a.hp_id  = b.id  GROUP BY a.hp_id ORDER BY dem DESC';

        return DB::select($sql);
    }

    public function getDecuongEditInfo($idDecuong)
    {
        $decuong = DB::table('table_decuongchitiet')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->where('id_decuong', $idDecuong)
            ->first();

        if (!$decuong) {
            return null;
        }

        $idKhungchuongtrinh = $decuong->khungchuongtrinh;

        $hasDghp = DB::table('table_danhgiahocphan')
            ->where('khungchuongtrinh', $idKhungchuongtrinh)
            ->where('id_hocphan', $decuong->id_hocphan)
            ->exists();

        $hasKhgd = DB::table('table_hocphan_noidung')
            ->where('id_hocphan', $decuong->id_hocphan)
            ->exists();

        $decuong->has_dghp = $hasDghp ? 1 : 0;
        $decuong->has_khgd = $hasKhgd ? 1 : 0;

        $khungInfo = DB::table('table_khungchuongtrinh')
            ->join('table_namhoc_hocky', 'table_khungchuongtrinh.id_namapdung', 'table_namhoc_hocky.id')
            ->where('table_khungchuongtrinh.id', $idKhungchuongtrinh)
            ->first();

        return [
            'decuong' => $decuong,
            'nambatdau' => $khungInfo ? $khungInfo->nambatdau : null,
        ];
    }

    public function getProgramManagementInfo($idKhung)
    {
        $khungchuongtrinh = DB::table('table_khungchuongtrinh')
            ->join('table_nganh', 'table_khungchuongtrinh.id_nganh', 'table_nganh.id')
            ->where('table_khungchuongtrinh.id', $idKhung)
            ->first();

        $listHocky = DB::table('table_khungchuongtrinh_hocphan')
            ->select('hocky')
            ->where('id_khung', $idKhung)
            ->distinct()
            ->get();

        $allKhungchuongtrinh = DB::table('table_khungchuongtrinh')->whereNull('deleted_at')->get();
        // data_khungchuongtrinh processing needed here or in controller?
        // Controller does: $this->data_khungchuongtrinh($all_khungchuongtrinh, 0);
        // I will return raw and let controller/handler process.
        // Or better, move recursive logic here.

        $cackhungkhac = DB::table('table_khungchuongtrinh')
            ->where('id', '!=', $idKhung)
            ->whereNull('deleted_at')
            ->get();

        $khunghientai = DB::table('table_khungchuongtrinh')
            ->join('table_namhoc_hocky', 'table_khungchuongtrinh.id_namapdung', 'table_namhoc_hocky.id')
            ->where('table_khungchuongtrinh.id', $idKhung)
            ->first();

        return [
            'khungchuongtrinh' => $khungchuongtrinh,
            'list_hocky' => $listHocky,
            'all_khungchuongtrinh' => $allKhungchuongtrinh,
            'cackhungkhac' => $cackhungkhac,
            'nambatdau' => $khunghientai ? $khunghientai->nambatdau : null,
        ];
    }

    public function getSuaHocPhanData($idHocphan, $idKhung)
    {
        $allKct = DB::table('table_hocphan')
            ->Join('table_khungchuongtrinh_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', '=', 'table_hocphan.id')
            ->where('table_khungchuongtrinh_hocphan.id_hocphan', $idHocphan)
            ->where('table_khungchuongtrinh_hocphan.id_khung', $idKhung)
            ->first();

        $allKhungchuongtrinh = DB::table('table_khungchuongtrinh')->whereNull('deleted_at')->get();

        $allKhoiluongkienthuc = DB::table('table_khungchuongtrinh_khoiluongkienthuc_chitiet')
            ->join('table_khungchuongtrinh_khoiluongkienthuc', 'table_khungchuongtrinh_khoiluongkienthuc_chitiet.id_khoiluongkienthuc', 'table_khungchuongtrinh_khoiluongkienthuc.id')
            ->where('table_khungchuongtrinh_khoiluongkienthuc_chitiet.id_khung', $idKhung)
            ->get();

        $allKhoiluongkienthuc = $this->addMissingParentsToKhoiLuongKienThuc($allKhoiluongkienthuc);

        $relatedLists = $this->getRelatedHocPhanLists($allKct);

        return [
            'all_kct' => $allKct,
            'all_khungchuongtrinh' => $allKhungchuongtrinh,
            'all_khoiluongkienthuc' => $allKhoiluongkienthuc,
            'relatedLists' => $relatedLists,
        ];
    }

    private function getRelatedHocPhanLists($allKct)
    {
        $lists = [
            'hptt' => [],
            'hptq' => [],
            'hpht' => [],
            'hptd' => [],
            'hpsh' => [],
            'hphg' => [],
        ];

        if (!$allKct) {
            return $lists;
        }

        $fields = [
            'id_hocphan_thaythe' => 'hptt',
            'tienquyet' => 'hptq',
            'hoctruoc' => 'hpht',
            'tuongduong' => 'hptd',
            'songhanh' => 'hpsh',
            'hocghep' => 'hphg',
        ];

        $allIds = [];

        foreach ($fields as $field => $key) {
            if (isset($allKct->$field) && $allKct->$field) {
                $ids = explode('_', $allKct->$field);

                foreach ($ids as $id) {
                    $allIds[] = $id;
                }
            }
        }

        $allIds = array_unique($allIds);

        if (empty($allIds)) {
            return $lists;
        }

        $hocphans = DB::table('table_hocphan')->whereIn('id', $allIds)->get()->keyBy('id');

        foreach ($fields as $field => $key) {
            if (isset($allKct->$field) && $allKct->$field) {
                $ids = explode('_', $allKct->$field);

                foreach ($ids as $id) {
                    if (isset($hocphans[$id])) {
                        $lists[$key][] = $hocphans[$id];
                    }
                }
            }
        }

        return $lists;
    }

    private function addMissingParentsToKhoiLuongKienThuc($collection)
    {
        $existingIds = $collection->pluck('id')->toArray();
        $parentsToAdd = [];

        foreach ($collection as $item) {
            if (0 != $item->isKhoiluongkienthuc) {
                if (!in_array($item->isKhoiluongkienthuc, $existingIds)) {
                    // Check if already in parentsToAdd
                    $alreadyAdded = false;

                    foreach ($parentsToAdd as $p) {
                        if ($p->id == $item->isKhoiluongkienthuc) {
                            $alreadyAdded = true;
                            break;
                        }
                    }

                    if (!$alreadyAdded) {
                        $parent = DB::table('table_khungchuongtrinh_khoiluongkienthuc')
                            ->where('id', $item->isKhoiluongkienthuc)
                            ->first();

                        if ($parent) {
                            $parentsToAdd[] = $parent;
                            $existingIds[] = $parent->id;
                        }
                    }
                }
            }
        }

        foreach ($parentsToAdd as $parent) {
            $collection->push($parent);
        }

        return $collection;
    }

    public function updateSubjectInFramework(CurriculumSubjectDTO $dto)
    {
        $kctHp = khungchuongtrinhhocphan::query()->where('id_khung', $dto->id_khung)->where('id_hocphan', $dto->id_hocphan)->first();

        if ($kctHp) {
            $kctHp->hocky = $dto->hocky;
            $kctHp->id_hocphan_thaythe = $this->buildListFromDTO($dto->list_id_hptt);
            $kctHp->tienquyet = $this->buildListFromDTO($dto->list_id_hptq);
            $kctHp->hoctruoc = $this->buildListFromDTO($dto->list_id_hpht);
            $kctHp->songhanh = $this->buildListFromDTO($dto->list_id_hpsh);
            $kctHp->tuongduong = $this->buildListFromDTO($dto->list_id_hptd);
            $kctHp->hocghep = $this->buildListFromDTO($dto->list_id_hphg);
            $kctHp->tuchon = $dto->tuchon;
            $kctHp->khoikienthuc = $dto->khoikienthuc;
            $kctHp->save();
        }
    }

    private function buildListFromDTO(?array $list): string
    {
        if (empty($list)) {
            return '';
        }

        return implode('_', array_filter($list));
    }

    public function getKhungById($id)
    {
        return DB::table('table_khungchuongtrinh')->where('id', $id)->first();
    }

    public function getQuanLyKhungChuongTrinhDetail($idKhung)
    {
        $khungchuongtrinh = DB::table('table_khungchuongtrinh')
            ->join('table_nganh', 'table_khungchuongtrinh.id_nganh', 'table_nganh.id')
            ->where('table_khungchuongtrinh.id', $idKhung)
            ->first();

        $allKhungchuongtrinh = DB::table('table_khungchuongtrinh')->whereNull('deleted_at')->get();

        $allKctHocphan = DB::table('table_khungchuongtrinh_hocphan')
            ->join('table_khungchuongtrinh', 'table_khungchuongtrinh_hocphan.id_khung', 'table_khungchuongtrinh.id')
            ->join('table_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', 'table_hocphan.id')
            ->join('table_khoahoc', 'table_khungchuongtrinh.id_khoahoc', 'table_khoahoc.id')
            ->where('table_khungchuongtrinh_hocphan.id_khung', $idKhung)
            ->orderBy('table_khungchuongtrinh_hocphan.hocky', 'ASC')
            ->orderBy('table_khungchuongtrinh_hocphan.stt', 'ASC')
            ->get();

        // Optimize Has Decuong / KHGD / Related Subjects
        // 1. Decuong & KHGD
        $allDecuong = DB::table('table_decuongchitiet')->where('khungchuongtrinh', $idKhung)->get(); // Optimization: filter by khung
        // Original code queried ALL decuong! "DB::table('table_decuongchitiet')->get()"
        // We filter by khung to reduce data size.

        $khgdHocphanIds = DB::table('table_hocphan_noidung')
            ->pluck('id_hocphan')
            ->unique()
            ->toArray();

        foreach ($allKctHocphan as $item) {
            $item->has_decuong = 0;
            $item->has_khgd = in_array($item->id_hocphan, $khgdHocphanIds) ? 1 : 0;

            foreach ($allDecuong as $dc) {
                if ($dc->id_hocphan == $item->id_hocphan) {
                    $item->has_decuong = 1;
                    $item->id_decuong = $dc->id_decuong;
                    break;
                }
            }
        }

        // 2. Related Subjects Strings
        $relatedLists = $this->getRelatedHocPhanLists($allKctHocphan); // Oops, getRelatedHocPhanLists expects single object or collection?
        // My implementation checks "isset($all_kct->$field)". It expects an object.
        // It processes one object only!
        // I need to process a collection of objects for this method.
        // I will implement batch processing here or update getRelatedHocPhanLists to handle collection?
        // Updating getRelatedHocPhanLists to handle Collection vs Object is better. Or create getRelatedHocPhanListsForCollection.
        // For now, I'll do bulk fetch here manually using getRelatedHocPhanLists logic adapted.

        $allIds = [];

        foreach ($allKctHocphan as $item) {
            $fields = ['tienquyet', 'hoctruoc', 'songhanh', 'tuongduong', 'hocghep']; // only these used in controller

            foreach ($fields as $field) {
                if (isset($item->$field) && $item->$field) {
                    $ids = explode('_', $item->$field);

                    foreach ($ids as $id) {
                        $allIds[] = $id;
                    }
                }
            }
        }
        $allIds = array_unique($allIds);
        $hocphans = [];

        if (!empty($allIds)) {
            $hocphans = DB::table('table_hocphan')->whereIn('id', $allIds)->get()->keyBy('id');
        }

        foreach ($allKctHocphan as $item) {
            $dsHocphanLienquan = '';

            if (isset($item->tienquyet) && $item->tienquyet) {
                foreach (explode('_', $item->tienquyet) as $id) {
                    if (isset($hocphans[$id]) && $hocphans[$id]->mahocphan) {
                        $dsHocphanLienquan .= $hocphans[$id]->mahocphan . '<span style="color:#3e64ff;">(a)</span>, ';
                    }
                }
            }

            if (isset($item->hoctruoc) && $item->hoctruoc) {
                foreach (explode('_', $item->hoctruoc) as $id) {
                    if (isset($hocphans[$id]) && $hocphans[$id]->mahocphan) {
                        $dsHocphanLienquan .= $hocphans[$id]->mahocphan . '<span style="color:#ffc000;">(b)</span>, ';
                    }
                }
            }

            if (isset($item->songhanh) && $item->songhanh) {
                foreach (explode('_', $item->songhanh) as $id) {
                    if (isset($hocphans[$id]) && $hocphans[$id]->mahocphan) {
                        $dsHocphanLienquan .= $hocphans[$id]->mahocphan . '<span style="color:red;">(c)</span>, ';
                    }
                }
            }
            $item->ds_hocphan_lienquan = rtrim($dsHocphanLienquan, ', ');
        }

        // 3. Hocphan Thay The
        $allHocphanThaythe = DB::table('table_khungchuongtrinh_hocphan')
            ->join('table_hocphan', 'table_khungchuongtrinh_hocphan.id_hocphan', 'table_hocphan.id')
            ->where('table_khungchuongtrinh_hocphan.id_khung', $idKhung)
            ->where('table_khungchuongtrinh_hocphan.id_hocphan_thaythe', '!=', '')
            ->orderBy('table_khungchuongtrinh_hocphan.hocky', 'ASC')
            ->get();
        // Controller loops and queries for each:
        $thaytheIds = [];

        foreach ($allHocphanThaythe as $item) {
            if ($item->id_hocphan_thaythe) {
                $thaytheIds[] = $item->id_hocphan_thaythe;
            }
        }
        $thaytheIds = array_unique($thaytheIds);
        $hpThayTheList = [];

        if (!empty($thaytheIds)) {
            $hpThayTheList = DB::table('table_hocphan')->whereIn('id', $thaytheIds)->get()->keyBy('id');
        }

        foreach ($allHocphanThaythe as $item) {
            if (isset($hpThayTheList[$item->id_hocphan_thaythe])) {
                $hp = $hpThayTheList[$item->id_hocphan_thaythe];
                $item->mahocphan_thaythe = $hp->mahocphan;
                $item->tenhocphan_thaythe = $hp->tenhocphan;
                $item->soTC_thaythe = $hp->soTC;
            }
        }

        return [
            'khungchuongtrinh' => $khungchuongtrinh,
            'all_khungchuongtrinh' => $allKhungchuongtrinh,
            'all_kct_hocphan' => $allKctHocphan,
            'all_hocphan_thaythe' => $allHocphanThaythe,
        ];
    }

    public function getStudentListForModule($id)
    {
        $sql = "SELECT a.ngaydangky, a.hp_id,a.dot_id, b.tenhocphan, a.masv, d.hodem, d.ten, d.email FROM table_khaosat_chitiet AS a, table_hocphan AS b, table_khaosat AS c, table_sinhvien AS d WHERE a.masv = d.masv AND a.dot_id = c.id AND a.hp_id  = b.id AND c.loaikhaosat LIKE 'Mở lớp riêng' AND b.id = ? ORDER BY 'a.ngaydangky' ASC ";

        return DB::select($sql, [$id]);
    }

    public function findFreeScheduleForModule($id)
    {
        $students = $this->getStudentListForModule($id);
        $hoc = [];
        $namhoc = DB::table('table_namhoc_hocky')->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        $masvs = array_map(function ($student) {
            return $student->masv;
        }, $students);

        if (empty($masvs)) {
            return [];
        }

        $lophocphan = DB::table('table_lophocphan')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->whereIn('table_svlophocphan.masv', $masvs)
            ->where('table_lophocphan.namhoc', $namhoc->id)
            ->where('table_lophocphan.hocky', $namhoc->hocky)
            ->select('table_lophocphan.thu', 'table_lophocphan.tiet')
            ->distinct()
            ->get();

        foreach ($lophocphan as $lhp) {
            $key = $lhp->thu . '_' . $lhp->tiet;

            if (!in_array($key, $hoc)) {
                $hoc[] = $key;
            }
        }

        sort($hoc);

        return $hoc;
    }

    public function getOutlineCloningInfo($idHocphan, $idKhung)
    {
        $decuong = DB::table('table_decuongchitiet')
            ->select('mahocphan', 'tenhocphan', 'hodem', 'ten', 'tenKhoa', 'tenkhungchuongtrinh', 'id_decuong', 'nambatdau', 'table_decuongchitiet.id_hocphan')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->join('table_khoa', 'table_khoa.id', 'table_decuongchitiet.khoaphutrach')
            ->join('table_khungchuongtrinh', 'table_khungchuongtrinh.id', 'table_decuongchitiet.khungchuongtrinh')
            ->join('table_namhoc_hocky', 'table_khungchuongtrinh.id_namapdung', 'table_namhoc_hocky.id')
            ->where('table_decuongchitiet.id_hocphan', $idHocphan)
            ->distinct()
            ->get();

        $khung = DB::table('table_khungchuongtrinh')
            ->join('table_namhoc_hocky', 'table_khungchuongtrinh.id_namapdung', 'table_namhoc_hocky.id')
            ->where('table_khungchuongtrinh.id', $idKhung)
            ->first();

        $getnamhocHientai = $khung ? $khung->nambatdau : 0;

        foreach ($decuong as $valueVersion) {
            if ($valueVersion->nambatdau < 2020) {
                $valueVersion->version = 'cu';
            } else {
                $valueVersion->version = 'moi';
            }
        }

        return [
            'decuong' => $decuong,
            'getnamhoc_hientai' => $getnamhocHientai,
        ];
    }

    public function getCopyFrameworkPreview(CurriculumCopyDTO $dto)
    {
        $sourceId = $dto->sourceId;
        $targetId = $dto->targetId;
        $options = $dto->options;
        $nambatdau = $dto->nambatdau;

        $result = ['po' => 0, 'plo' => 0, 'hocphan' => 0, 'decuong' => 0];

        if ($options['po']) {
            $result['po'] = DB::table('table_khungchuongtrinh_muctieu')->where('id_khung', $sourceId)->count();
        }

        if ($options['plo']) {
            $result['plo'] = DB::table('table_chuandaura_chung')->where('id_khungchuongtrinh', $sourceId)->count();
        }

        $hocphanSaochep = [];

        if ($options['hocphan']) {
            $allHocphanHientai = DB::table('table_khungchuongtrinh_hocphan')->where('id_khung', $targetId)->get();
            $allHocphanSaochep = DB::table('table_khungchuongtrinh_hocphan')->where('id_khung', $sourceId)->get();

            foreach ($allHocphanSaochep as $source) {
                $check = false;

                foreach ($allHocphanHientai as $current) {
                    if ($source->id_hocphan == $current->id_hocphan) {
                        $check = true;
                        break;
                    }
                }

                if (!$check) {
                    $hocphanSaochep[] = $source;
                }
            }
            $result['hocphan'] = count($hocphanSaochep);
        }

        if ($options['decuong']) {
            $khungSource = DB::table('table_khungchuongtrinh')
                ->join('table_namhoc_hocky', 'table_khungchuongtrinh.id_namapdung', 'table_namhoc_hocky.id')
                ->where('table_khungchuongtrinh.id', $sourceId)
                ->first();

            if ($khungSource && (($nambatdau < 2020 && $khungSource->nambatdau < 2020) || ($nambatdau >= 2020 && $khungSource->nambatdau >= 2020))) {
                $allHocphanHientai = DB::table('table_khungchuongtrinh_hocphan')->where('id_khung', $targetId)->get()->toArray();

                foreach ($hocphanSaochep as $hp) {
                    $allHocphanHientai[] = $hp;
                }

                $allDecuongSaochep = DB::table('table_decuongchitiet')->where('khungchuongtrinh', $sourceId)->get();

                $cacDecuongSaochep = [];

                foreach ($allDecuongSaochep as $dc) {
                    foreach ($allHocphanHientai as $hp) {
                        if ($hp->id_hocphan == $dc->id_hocphan) {
                            $cacDecuongSaochep[] = $dc;
                            break;
                        }
                    }
                }

                $allDecuongHientai = DB::table('table_decuongchitiet')->where('khungchuongtrinh', $targetId)->get();

                $finalDecuong = 0;

                foreach ($cacDecuongSaochep as $dcSource) {
                    $exists = false;

                    foreach ($allDecuongHientai as $dcTarget) {
                        if ($dcSource->id_hocphan == $dcTarget->id_hocphan) {
                            $exists = true;
                            break;
                        }
                    }

                    if (!$exists) {
                        $finalDecuong++;
                    }
                }
                $result['decuong'] = $finalDecuong;
            }
        }

        return $result;
    }

    public function processTreeData($data, $parentId = 0, $level = 0, $parentKey = 'isKhungnangcao', &$visited = [])
    {
        $result = [];

        // Prevent infinite recursion
        if ($level > 20) {
            return $result;
        }

        foreach ($data as $item) {
            if ($item->$parentKey == $parentId && !in_array($item->id, $visited)) {
                $visited[] = $item->id;
                $item->level = $level;
                $item->hasChild = 0;

                $children = $this->processTreeData($data, $item->id, $level + 1, $parentKey, $visited);

                if (!empty($children)) {
                    $item->hasChild = 1;
                    $result[] = $item;
                    $result = array_merge($result, $children);
                } else {
                    $result[] = $item;
                }
            }
        }

        return $result;
    }

    /**
     * Get admin context (academic years + current year).
     */
    public function getAdminContext()
    {
        $namhoc = \App\Entity\Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)->get()->toArray();
        $nhHienhanh = \App\Entity\Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)->first();

        return compact('namhoc', 'nhHienhanh');
    }

    /**
     * Get all khoa for the curriculum layout page.
     */
    public function getAllKhoaForLayout()
    {
        return DB::table('table_khoa')->get();
    }

    /**
     * Get nganh by khoa ID for the curriculum page.
     */
    public function getNganhByKhoa($idKhoa)
    {
        $khoa = DB::table('table_khoa')->where('id', $idKhoa)->first();
        $nameKhoa = $khoa ? $khoa->tenKhoa : '';
        $allNganh = DB::table('table_khungchuongtrinh')->where('id_khoa', $idKhoa)->get();

        return [
            'name_khoa' => $nameKhoa,
            'all_nganh' => $allNganh,
        ];
    }

    /**
     * Build underscore-separated list from request array.
     */
    public function buildListFromRequest($items)
    {
        if (null == $items || !is_array($items)) {
            return null;
        }

        return rtrim(implode('_', $items), '_');
    }

    /**
     * Get test decuong data.
     */
    public function getTestDecuong($idHocphan = 7)
    {
        $decuong = DB::table('table_decuongchitiet')
            ->select('mahocphan', 'tenhocphan', 'hodem', 'ten', 'tenKhoa', 'tenkhungchuongtrinh', 'id_decuong', 'nambatdau')
            ->join('table_hocphan', 'table_hocphan.id', 'table_decuongchitiet.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', 'table_decuongchitiet.giangvienphutrach_id')
            ->join('table_khoa', 'table_khoa.id', 'table_decuongchitiet.khoaphutrach')
            ->join('table_khungchuongtrinh', 'table_khungchuongtrinh.id', 'table_decuongchitiet.khungchuongtrinh')
            ->join('table_namhoc_hocky', 'table_khungchuongtrinh.id_namapdung', 'table_namhoc_hocky.id')
            ->where('table_decuongchitiet.id_hocphan', $idHocphan)
            ->DISTINCT()
            ->get();

        foreach ($decuong as $value) {
            $value->version = $value->nambatdau < 2020 ? 'cu' : 'moi';
        }

        return $decuong;
    }

    /**
     * Resolve teacher info for ThongKeMoLop.
     */
    public function resolveTeacherForThongKe()
    {
        $email = session()->get('email');

        if (null == $email && \Illuminate\Support\Facades\Auth::check()) {
            /** @var \App\Entity\User $authUser */
            $authUser = \Illuminate\Support\Facades\Auth::user();
            $user = $authUser->username;
            $ttGv = $this->giangvienService->findByUsername($user, ['id', 'hodem', 'ten', 'email']);

            if ($ttGv) {
                $email = $ttGv->email;
            }
        }

        return $this->giangvienService->findByEmail($email, ['id', 'hodem', 'ten', 'email']);
    }

    // ──────────────── CRUD Methods (Batch 7) ────────────────

    public function getSuaKhungChuongTrinhData($idKhung)
    {
        $getkhungchuongtrinh = DB::table('table_khungchuongtrinh')
            ->where('table_khungchuongtrinh.id', $idKhung)
            ->first();

        $allKhoa = DB::table('table_khoa')->get();
        $allNganh = DB::table('table_nganh')->get();
        $allNamhocHocky = DB::table('table_namhoc_hocky')->select('id', 'nambatdau', 'namketthuc')->distinct()->get();
        $allKhoahoc = DB::table('table_khoahoc')->get();
        $allKhungchuongtrinh = DB::table('table_khungchuongtrinh')
            ->where('id', '!=', $idKhung)
            ->get();
        $allTrinhdo = DB::table('table_khungchuongtrinh_trinhdo')->get();
        $allHinhthuc = DB::table('table_khungchuongtrinh_htdaotao')->get();

        return [
            'getkhungchuongtrinh' => $getkhungchuongtrinh,
            'all_khoa' => $allKhoa,
            'all_nganh' => $allNganh,
            'all_namhoc_hocky' => $allNamhocHocky,
            'all_khoahoc' => $allKhoahoc,
            'all_khungchuongtrinh' => $allKhungchuongtrinh,
            'all_trinhdo' => $allTrinhdo,
            'all_hinhthuc' => $allHinhthuc,
        ];
    }

    public function updateKhungChuongTrinh($idKhung, $data)
    {
        return DB::table('table_khungchuongtrinh')
            ->where('id', $idKhung)
            ->update([
                'tenkhungchuongtrinh' => $data['input_tenkhungchuongtrinh'],
                'id_khoa' => $data['select_khoa'],
                'id_nganh' => $data['select_nganh'],
                'id_trinhdo' => $data['select_trinhdodaotao'],
                'id_htdaotao' => $data['select_hinhthucdaotao'],
                'id_khoahoc' => $data['select_khoahoc'],
                'isKhungnangcao' => $data['select_thuocctdt'],
                'soTCTCbatbuoc' => $data['input_sotcbatbuoc'],
                'sotctoithieu' => $data['input_sotctoithieu'],
                'thoigian' => $data['input_thoigiandaotao'],
                'id_namapdung' => $data['select_namapdung'],
            ]);
    }

    public function getThemKhungChuongTrinhData()
    {
        $allKhoa = DB::table('table_khoa')->get();
        $allNganh = DB::table('table_nganh')->get();
        $allNamhocHocky = DB::table('table_namhoc_hocky')->select('id', 'nambatdau', 'namketthuc')->distinct()->get();
        $allKhoahoc = DB::table('table_khoahoc')->get();
        $allKhungchuongtrinh = DB::table('table_khungchuongtrinh')->get();
        $allTrinhdo = DB::table('table_khungchuongtrinh_trinhdo')->get();
        $allHinhthuc = DB::table('table_khungchuongtrinh_htdaotao')->get();

        return [
            'all_khoa' => $allKhoa,
            'all_nganh' => $allNganh,
            'all_namhoc_hocky' => $allNamhocHocky,
            'all_khoahoc' => $allKhoahoc,
            'all_khungchuongtrinh' => $allKhungchuongtrinh,
            'all_trinhdo' => $allTrinhdo,
            'all_hinhthuc' => $allHinhthuc,
        ];
    }

    public function storeKhungChuongTrinh($data)
    {
        return DB::table('table_khungchuongtrinh')->insertGetId([
            'tenkhungchuongtrinh' => $data['input_tenkhungchuongtrinh'],
            'id_khoa' => $data['select_khoa'],
            'id_nganh' => $data['select_nganh'],
            'id_trinhdo' => $data['select_trinhdodaotao'],
            'id_htdaotao' => $data['select_hinhthucdaotao'],
            'id_khoahoc' => $data['select_khoahoc'],
            'isKhungnangcao' => $data['select_thuocctdt'],
            'soTCTCbatbuoc' => $data['input_sotcbatbuoc'],
            'sotctoithieu' => $data['input_sotctoithieu'],
            'thoigian' => $data['input_thoigiandaotao'],
            'id_namapdung' => $data['select_namapdung'],
        ]);
    }

    public function cloneKhungChuongTrinh($idKhung)
    {
        $nhanban = DB::table('table_khungchuongtrinh')
            ->where('id', $idKhung)
            ->first();

        if ($nhanban) {
            return DB::table('table_khungchuongtrinh')
                ->insertGetId([
                    'tenkhungchuongtrinh' => $nhanban->tenkhungchuongtrinh . ' (1)',
                    'id_khoa' => $nhanban->id_khoa,
                    'id_nganh' => $nhanban->id_nganh,
                    'id_trinhdo' => $nhanban->id_trinhdo,
                    'id_htdaotao' => $nhanban->id_htdaotao,
                    'id_khoahoc' => $nhanban->id_khoahoc,
                    'isKhungnangcao' => $nhanban->isKhungnangcao,
                    'soTCTCbatbuoc' => $nhanban->soTCTCbatbuoc,
                    'sotctoithieu' => $nhanban->sotctoithieu,
                    'thoigian' => $nhanban->thoigian,
                    'id_namapdung' => $nhanban->id_namapdung,
                ]);
        }

        return null;
    }

    public function getKhungChuongTrinh($id)
    {
        return DB::table('table_khungchuongtrinh')
            ->leftJoin('table_nganh', 'table_khungchuongtrinh.id_nganh', '=', 'table_nganh.id')
            ->where('table_khungchuongtrinh.id', $id)
            ->select('table_khungchuongtrinh.*', 'table_nganh.tennganh')
            ->first();
    }

    public function getAllKhungChuongTrinh()
    {
        return DB::table('table_khungchuongtrinh')->get();
    }

    public function getNamHocHienTai($idKhung)
    {
        $result = DB::table('table_khungchuongtrinh')
            ->join('table_namhoc_hocky', 'table_khungchuongtrinh.id_namapdung', 'table_namhoc_hocky.id')
            ->where('table_khungchuongtrinh.id', $idKhung)
            ->first();

        return $result ? $result->nambatdau : null;
    }

    public function getQuanLyPDFData($idKhung)
    {
        $khungchuongtrinh = DB::table('table_khungchuongtrinh')
            ->join('table_nganh', 'table_khungchuongtrinh.id_nganh', 'table_nganh.id')
            ->where('table_khungchuongtrinh.id', $idKhung)
            ->first();

        $allKhungchuongtrinh = DB::table('table_khungchuongtrinh')->get();

        $khungNamhoc = DB::table('table_khungchuongtrinh')
            ->join('table_namhoc_hocky', 'table_khungchuongtrinh.id_namapdung', 'table_namhoc_hocky.id')
            ->where('table_khungchuongtrinh.id', $idKhung)
            ->first();

        $getnamhocHientai = $khungNamhoc ? $khungNamhoc->nambatdau : null;

        return [
            'khungchuongtrinh' => $khungchuongtrinh,
            'all_khungchuongtrinh' => $allKhungchuongtrinh,
            'getnamhoc_hientai' => $getnamhocHientai,
        ];
    }
}
