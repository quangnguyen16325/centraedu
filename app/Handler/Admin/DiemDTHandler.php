<?php

namespace App\Handler\Admin;

use App\Handler\BaseHandler;
use App\Entity\Namhoc;
use App\Service\LophocphanService;
use App\Service\HocphanService;
use Illuminate\Support\Facades\DB;
use App\DTO\Admin\Academic\ExamGradeQueryDTO;

/**
 * DiemDTHandler - Handles exam list and grade sheet operations
 */
class DiemDTHandler extends BaseHandler
{
    private LophocphanService $lophocphanService;
    private HocphanService $hocphanService;

    public function __construct(LophocphanService $lophocphanService, HocphanService $hocphanService)
    {
        $this->lophocphanService = $lophocphanService;
        $this->hocphanService = $hocphanService;
    }

    /**
     * Get student list for an LHP (with paid status = 0)
     */
    private function getStudentListForLHP(int $idlop, bool $sortByName = false, array $extraSelect = []): array
    {
        $baseSelect = [
            'table_svlophocphan.masv',
            'table_sinhvien.hodem',
            'table_sinhvien.ten',
            'table_sinhvien.ngaysinh',
            'table_lopsh.tenlop',
            'table_svlophocphan.diem',
            'table_svlophocphan.diem_phu',
            'table_svlophocphan.diemchu',
            'table_svlophocphan.diemt10',
        ];

        $select = array_merge($baseSelect, $extraSelect);

        $query = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->leftjoin('table_hocphi', 'table_hocphi.masv', '=', 'table_svlophocphan.masv')
            ->where('table_svlophocphan.idlop', $idlop)
            ->where('table_svlophocphan.trangthai', 0);

        if ($sortByName) {
            $query->groupBy('table_svlophocphan.masv')
                ->orderBy('table_sinhvien.ten')
                ->orderBy('table_sinhvien.hodem')
                ->orderBy('table_svlophocphan.masv');
        } else {
            $query->orderBy('table_svlophocphan.masv');
        }

        return $query->select($select)->get()->toArray();
    }

    /**
     * Get exempted (miễn giảm) student list
     */
    private function getExemptedStudents(int $idlop): array
    {
        return DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->join('table_hocphi_miengiam', 'table_hocphi_miengiam.masv', '=', 'table_sinhvien.masv')
            ->leftjoin('table_hocphi', 'table_hocphi.masv', '=', 'table_svlophocphan.masv')
            ->where('table_svlophocphan.idlop', $idlop)
            ->where('table_svlophocphan.trangthai', '1')
            ->orderBy('table_svlophocphan.masv')
            ->select(
                'table_svlophocphan.masv',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                'table_sinhvien.ngaysinh',
                'table_lopsh.tenlop',
                'table_svlophocphan.diem',
                'table_svlophocphan.diem_phu',
                'table_svlophocphan.diemchu',
                'table_svlophocphan.diemt10',
                'table_hocphi.trangthai'
            )
            ->distinct('masv')
            ->get()->toArray();
    }

    /**
     * Get extended payment (gia hạn) student list
     */
    private function getExtendedStudents(int $idlop): array
    {
        return DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->join('table_hocphi_giahan', 'table_hocphi_giahan.masv', '=', 'table_sinhvien.masv')
            ->leftjoin('table_hocphi', 'table_hocphi.masv', '=', 'table_svlophocphan.masv')
            ->where('table_svlophocphan.idlop', $idlop)
            ->where('table_svlophocphan.trangthai', '1')
            ->orderBy('table_svlophocphan.masv')
            ->select(
                'table_svlophocphan.masv',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                'table_sinhvien.ngaysinh',
                'table_lopsh.tenlop',
                'table_svlophocphan.diem',
                'table_svlophocphan.diem_phu',
                'table_svlophocphan.diemchu',
                'table_svlophocphan.diemt10',
                'table_hocphi.trangthai'
            )
            ->distinct('masv')
            ->get()->toArray();
    }

    /**
     * Get trongso count for an LHP
     */
    private function getTrongSoCount(int $idlop): int
    {
        return DB::table('table_trongso_lhp')
            ->join('table_trongso', 'table_trongso.id', '=', 'table_trongso_lhp.id_trongso')
            ->where('table_trongso_lhp.id_lhp', $idlop)
            ->where('table_trongso_lhp.trongso', '<>', 0)
            ->orderBy('table_trongso.trongso')
            ->select('table_trongso.matrongso', 'table_trongso.trongso', 'tentrongso', 'table_trongso.id')
            ->count();
    }

    /**
     * Map exam time codes to readable format
     */
    private function mapExamTime(string $xuatThi): string
    {
        $map = [
            '1->2' => '7h30',
            '3->4' => '9h00',
            '6->7' => '13h30',
            '8->9' => '15h00',
        ];

        return $map[$xuatThi] ?? $xuatThi;
    }

    /**
     * Get formatted current date
     */
    private function getCurrentDate(): string
    {
        $now = getdate();

        return $now['mday'] . '-' . $now['mon'] . '-' . $now['year'];
    }

    // === Public methods ===

    /**
     * Get exam list export data (variant 1 - by LHP status)
     */
    public function getExamListData(ExamGradeQueryDTO $dto): array
    {
        $id = $dto->id;
        $lophp = $this->lophocphanService->findById($id, ['id', 'tenlop', 'id_hocphan']);

        $soluong = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_svlophocphan.idlop', $id)
            ->where('table_svlophocphan.trangthai', 0)
            ->orderBy('table_svlophocphan.masv')
            ->count();

        return compact('lophp', 'soluong');
    }

    /**
     * Get exam list export data (variant 2 - with tuition exemptions)
     */
    public function getExamListData2(ExamGradeQueryDTO $dto): array
    {
        $id = $dto->id;
        $lophp = $this->lophocphanService->findById($id, ['id', 'tenlop', 'id_hocphan', 'namhoc', 'hocky']);
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('id', $lophp['namhoc'])->where('hocky', $lophp['hocky'])->first();

        $ab = DB::select(
            'SELECT masv from table_svlophocphan WHERE (trangthai = 0 OR (trangthai = 1 AND (masv in (SELECT masv FROM table_hocphi_miengiam WHERE namhoc = ? AND hocky = ?)) OR masv in (SELECT masv FROM table_hocphi_giahan WHERE namhoc = ? AND hocky = ?))) AND idlop = ?',
            [($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), $id]
        );

        $soluong = count($ab);

        return compact('lophp', 'soluong');
    }

    /**
     * Get midterm grade sheet data
     */
    public function getBangDiemGiuaKy(ExamGradeQueryDTO $dto): array
    {
        $id = $dto->id;
        $lophp = $this->lophocphanService->findById($id, ['id', 'tenlop', 'id_hocphan', 'hocky', 'namhoc']);
        $sotc = $this->hocphanService->findByIdFields((int)$lophp->id_hocphan, ['soTC']);
        $currentDate2 = $this->getCurrentDate();

        $dssvlhp = $this->getStudentListForLHP($id, true, ['table_svlophocphan.namhoc', 'table_svlophocphan.hocky', 'table_svlophocphan.trangthai']);
        $dssvlhp = array_merge($dssvlhp, $this->getExemptedStudents($id));
        $dssvlhp = array_merge($dssvlhp, $this->getExtendedStudents($id));

        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('id', $lophp['namhoc'])->where('hocky', $lophp['hocky'])->first();

        $trongso = $this->getTrongSoCount($id);

        return compact('dssvlhp', 'lophp', 'currentDate2', 'nhHienhanh', 'sotc', 'trongso');
    }

    /**
     * Get final grade sheet data
     */
    public function getBangDiemCuoiKy(ExamGradeQueryDTO $dto): array
    {
        $id = $dto->id;
        $lophp = $this->lophocphanService->findById($id, ['id', 'tenlop', 'id_hocphan', 'namhoc', 'hocky']);
        $sotc = $this->hocphanService->findByIdFields((int)$lophp->id_hocphan, ['sotc']);
        $currentDate2 = $this->getCurrentDate();
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('id', $lophp['namhoc'])->where('hocky', $lophp['hocky'])->first();

        $dssvlhp = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->leftjoin('table_hocphi', 'table_hocphi.masv', '=', 'table_svlophocphan.masv')
            ->where('table_svlophocphan.idlop', $id)
            ->where('table_svlophocphan.trangthai', '0')
            ->orderBy('table_svlophocphan.masv')
            ->select(
                'table_svlophocphan.masv',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                'table_sinhvien.ngaysinh',
                'table_lopsh.tenlop',
                'table_svlophocphan.diem',
                'table_svlophocphan.diem_phu',
                'table_svlophocphan.diemchu',
                'table_svlophocphan.diemt10',
                'table_hocphi.trangthai'
            )
            ->get();

        $dssvlhp = array_merge($dssvlhp->toArray(), $this->getExemptedStudents($id));
        $dssvlhp = array_merge($dssvlhp, $this->getExtendedStudents($id));

        return compact('dssvlhp', 'lophp', 'currentDate2', 'nhHienhanh', 'sotc');
    }

    /**
     * Get second variant of midterm grade sheet
     */
    public function getBangDiemCuoiKy2(ExamGradeQueryDTO $dto): array
    {
        $id = $dto->id;
        $lophp = $this->lophocphanService->findById($id, ['id', 'tenlop', 'id_hocphan', 'hocky', 'namhoc']);
        $sotc = $this->hocphanService->findByIdFields((int)$lophp->id_hocphan, ['soTC']);
        $currentDate2 = $this->getCurrentDate();

        $dssvlhp = $this->getStudentListForLHP($id, true, ['table_svlophocphan.namhoc', 'table_svlophocphan.hocky', 'table_svlophocphan.trangthai']);
        $dssvlhp = array_merge($dssvlhp, $this->getExemptedStudents($id));
        $dssvlhp = array_merge($dssvlhp, $this->getExtendedStudents($id));

        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('id', $lophp['namhoc'])->where('hocky', $lophp['hocky'])->first();

        $trongso = $this->getTrongSoCount($id);

        return compact('dssvlhp', 'lophp', 'currentDate2', 'nhHienhanh', 'sotc', 'trongso');
    }

    /**
     * Get exam schedule print data from lichthi_chitiet
     */
    public function getExamSchedulePrintData(ExamGradeQueryDTO $dto): ?array
    {
        $id = $dto->id;
        $dacosv = DB::select('SELECT masv FROM table_lichthi_sv_chitiet WHERE lichthi_chitiet_id=?', [$id]);
        $hp = DB::select('SELECT a.phong_id, a.xuat_thi, a.ngay_thi, b.id_hocphan, c.tenphong FROM table_lichthi_chitiet AS a, table_lichthi AS b, table_phong AS c WHERE a.lichthi_id = b.id AND a.phong_id = c.id AND a.id =?', [$id]);

        if (0 == count($hp) || 0 == count($dacosv)) {
            return null;
        }

        $masvs = [];

        foreach ($dacosv as $cc) {
            $masvs[] = $cc->masv;
        }

        $hp[0]->xuat_thi = $this->mapExamTime($hp[0]->xuat_thi);

        $nam = substr($hp[0]->ngay_thi, 0, 4);
        $thang = substr($hp[0]->ngay_thi, 5, 2);
        $ngay = substr($hp[0]->ngay_thi, 8, 2);

        if ('A' == $hp[0]->tenphong[0] || 'B' == $hp[0]->tenphong[0]) {
            $hp[0]->tenphong = 'V.' . $hp[0]->tenphong;
        }

        $ngaythi = $ngay . '/' . $thang . '/' . $nam;
        $giothi = $hp[0]->xuat_thi;
        $phongthi = $hp[0]->tenphong;
        $soluongsv = count($dacosv);

        $lhp = DB::select('SELECT idlop AS id FROM table_svlophocphan WHERE masv=? AND hocphan_id = ?', [$dacosv[0]->masv, $hp[0]->id_hocphan]);

        if (null == $lhp || 0 == count($lhp)) {
            return null;
        }

        $lophp = $this->lophocphanService->findById($lhp[0]->id, ['id', 'tenlop', 'id_hocphan', 'hocky', 'namhoc']);
        $sotc = $this->hocphanService->findByIdFields((int)$lophp->id_hocphan, ['soTC']);
        $currentDate2 = $this->getCurrentDate();

        $dssvlhp = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->leftjoin('table_hocphi', 'table_hocphi.masv', '=', 'table_svlophocphan.masv')
            ->where('table_svlophocphan.hocphan_id', $hp[0]->id_hocphan)
            ->whereIn('table_svlophocphan.masv', $masvs)
            ->where('table_svlophocphan.trangthai', 0)
            ->groupBy('table_svlophocphan.masv')
            ->orderBy('table_sinhvien.ten')
            ->orderBy('table_sinhvien.hodem')
            ->orderBy('table_svlophocphan.masv')
            ->select(
                'table_svlophocphan.masv',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                'table_sinhvien.ngaysinh',
                'table_lopsh.tenlop',
                'table_svlophocphan.diem',
                'table_svlophocphan.namhoc',
                'table_svlophocphan.hocky',
                'table_svlophocphan.diem_phu',
                'table_svlophocphan.diemchu',
                'table_svlophocphan.diemt10',
                'table_svlophocphan.trangthai'
            )
            ->get()->toArray();

        $lopthi = $lophp->tenlop;
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('id', $lophp['namhoc'])->where('hocky', $lophp['hocky'])->first();

        $trongso = $this->getTrongSoCount($id);
        $loai = 1;

        return compact('dssvlhp', 'lophp', 'currentDate2', 'nhHienhanh', 'sotc', 'loai', 'soluongsv', 'ngaythi', 'giothi', 'phongthi', 'trongso', 'lopthi');
    }

    /**
     * Delete an exam schedule detail
     */
    public function deleteExamDetail(int $id): void
    {
        DB::table('table_lichthi_chitiet')->where('id', $id)->delete();
    }

    /**
     * Remove students from an exam schedule detail
     */
    public function removeExamStudents(int $id): void
    {
        DB::table('table_lichthi_sv_chitiet')->where('lichthi_chitiet_id', $id)->delete();
    }

    /**
     * Sync students into exam schedule detail (table_lichthi_sv_chitiet).
     * This replaces the DB::update DELETE + INSERT logic that was in dsthi.blade.php.
     *
     * @param array $lichthiIds Array of lichthi_chitiet IDs (one per exam room/page)
     * @param array $dssvlhp Array of student objects with ->masv property
     * @param int $solop Number of exam rooms/pages
     * @param array $soluongsv Array of student counts per room/page
     */
    public function syncExamStudents(array $lichthiIds, array $dssvlhp, int $solop, array $soluongsv): void
    {
        $count = 1;
        $tren = $soluongsv[0] ?? 0;
        array_push($soluongsv, '10');

        for ($i = 0; $i < $solop; $i++) {
            // Delete existing students for this lichthi_chitiet
            DB::table('table_lichthi_sv_chitiet')
                ->where('lichthi_chitiet_id', $lichthiIds[$i])
                ->delete();

            // Insert students that belong to this page/room
            foreach ($dssvlhp as $item) {
                if ($count <= $tren) {
                    DB::table('table_lichthi_sv_chitiet')->insert([
                        'lichthi_chitiet_id' => $lichthiIds[$i],
                        'masv' => $item->masv,
                    ]);
                    $count++;
                    unset($dssvlhp[$count - 2]);
                } else {
                    break;
                }
            }

            array_splice($soluongsv, 0, 1);
            $tren = $count + ($soluongsv[0] ?? 0) - 1;
        }
    }
}
