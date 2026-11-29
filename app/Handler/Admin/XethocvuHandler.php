<?php

namespace App\Handler\Admin;

use App\Handler\BaseHandler;
use App\Entity\Lopsinhhoat;
use App\Entity\Namhoc;
use App\DTO\Admin\Academic\AcademicReviewDTO;
use Illuminate\Support\Facades\DB;

/**
 * XethocvuHandler - Handles academic review (xét học vụ) operations
 */
class XethocvuHandler extends BaseHandler
{
    /**
     * Common thongke select for semester performance
     */
    private function hockyStatsSelect(): array
    {
        return [
            DB::raw('SUM(IF(diemTB4<1,1,0)) as D'),
            DB::raw('SUM(IF(diemTB4<0.8,1,0)) as S'),
            DB::raw('SUM(IF(xeploai="Yếu",1,0)) as Y'),
            DB::raw('SUM(IF(xeploai="Trung bình",1,0)) as TB'),
            DB::raw('SUM(IF(xeploai="Khá",1,0)) as K'),
            DB::raw('SUM(IF(xeploai="Giỏi",1,0)) as G'),
            DB::raw('SUM(IF(xeploai="Xuất sắc",1,0)) as XS'),
            DB::raw('ROUND(SUM(IF(xeploai="Yếu",1,0))/COUNT(table_sinhvien.masv)*100,2) as YP'),
            DB::raw('ROUND(SUM(IF(xeploai="Trung bình",1,0))/COUNT(table_sinhvien.masv)*100,2) as TBP'),
            DB::raw('ROUND(SUM(IF(xeploai="Khá",1,0))/COUNT(table_sinhvien.masv)*100,2) as KP'),
            DB::raw('ROUND(SUM(IF(xeploai="Giỏi",1,0))/COUNT(table_sinhvien.masv)*100,2) as GP'),
            DB::raw('ROUND(SUM(IF(xeploai="Xuất sắc",1,0))/COUNT(table_sinhvien.masv)*100,2) as XSP'),
        ];
    }

    /**
     * Common thongke select for cumulative performance
     */
    private function tichLuyStatsSelect(): array
    {
        return [
            DB::raw('SUM(IF(xeploaiTL="Yếu",1,0)) as Y'),
            DB::raw('SUM(IF(xeploaiTL="Trung bình",1,0)) as TB'),
            DB::raw('SUM(IF(xeploaiTL="Khá",1,0)) as K'),
            DB::raw('SUM(IF(xeploaiTL="Giỏi",1,0)) as G'),
            DB::raw('SUM(IF(xeploaiTL="Xuất sắc",1,0)) as XS'),
            DB::raw('ROUND(SUM(IF(xeploaiTL="Yếu",1,0))/COUNT(table_sinhvien.masv)*100,2) as YP'),
            DB::raw('ROUND(SUM(IF(xeploaiTL="Trung bình",1,0))/COUNT(table_sinhvien.masv)*100,2) as TBP'),
            DB::raw('ROUND(SUM(IF(xeploaiTL="Khá",1,0))/COUNT(table_sinhvien.masv)*100,2) as KP'),
            DB::raw('ROUND(SUM(IF(xeploaiTL="Giỏi",1,0))/COUNT(table_sinhvien.masv)*100,2) as GP'),
            DB::raw('ROUND(SUM(IF(xeploaiTL="Xuất sắc",1,0))/COUNT(table_sinhvien.masv)*100,2) as XSP'),
        ];
    }

    /**
     * Classify GPA to academic ranking
     */
    private function classifyGPA(float $diem4): string
    {
        if ($diem4 < 2) {
            return 'Yếu';
        }

        if ($diem4 < 2.5) {
            return 'Trung bình';
        }

        if ($diem4 < 3.2) {
            return 'Khá';
        }

        if ($diem4 < 3.6) {
            return 'Giỏi';
        }

        return 'Xuất sắc';
    }

    /**
     * Get class list filtered by department (if applicable)
     */
    public function getClassList(?string $khoa)
    {
        $query = DB::table('table_lopsh')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lopsh.gv_id')
            ->where('trangthai', 1)
            ->select('table_lopsh.id', 'table_lopsh.tenlop', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten')
            ->orderBy('table_lopsh.tenlop');

        if (null != $khoa) {
            $query = $query->where('table_giangvien.phongban_id', $khoa);
        }

        return $query->get();
    }

    /**
     * Get semester academic review data for a class
     */
    public function getKyHocData(int $id): array
    {
        $lop = Lopsinhhoat::query()->select('id', 'tenlop', 'khoaK', 'namhoc')->where('id', $id)->first();
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();
        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('hienhanh')->get()->toArray();

        if (!$nhHienhanh) {
            return compact('namhoc', 'lop');
        }

        $hocvu = DB::table('table_hocvu')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu.masv')
            ->where('table_sinhvien.lopsh_id', $id)
            ->where('table_hocvu.hocky', ($nhHienhanh->hocky ?? null))
            ->where('table_hocvu.namhoc', ($nhHienhanh->id ?? null))
            ->select('table_sinhvien.masv', 'hodem', 'ten', 'diemTB4', 'diemTB10', 'soTCDK', 'soTCMoi', 'soTCTLhocki', 'xeploai', 'namhoc', 'hocky')
            ->get();

        $thongke = DB::table('table_hocvu')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu.masv')
            ->where('table_sinhvien.lopsh_id', $id)
            ->where('table_hocvu.hocky', ($nhHienhanh->hocky ?? null))
            ->where('table_hocvu.namhoc', ($nhHienhanh->id ?? null))
            ->select($this->hockyStatsSelect())
            ->first();

        return compact('hocvu', 'nhHienhanh', 'namhoc', 'lop', 'thongke');
    }

    /**
     * Process semester-level academic evaluation
     */
    public function processXetHocVu(AcademicReviewDTO $dto): void
    {
        $lopsh = $dto->lopshId;
        $namhoc = $dto->namhocId;
        $hocky = $dto->hocky;

        $dsSv = DB::table('table_sinhvien')
            ->join('table_svlophocphan', 'table_sinhvien.masv', '=', 'table_svlophocphan.masv')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_svlophocphan.hocphan_id')
            ->where('table_sinhvien.lopsh_id', $lopsh)
            ->where('table_svlophocphan.hocky', $hocky)
            ->where('table_svlophocphan.namhoc', $namhoc)
            ->where('table_sinhvien.trangthai', 0)
            ->where('table_svlophocphan.ishocvu', '!=', 1)
            ->groupBy('table_sinhvien.masv')
            ->orderBy('table_sinhvien.masv')
            ->select(
                'table_sinhvien.masv',
                DB::raw('Sum(IF(lanhoc=1,sotc,0)) as dkmoi'),
                DB::raw('ROUND(sum(diemt4*sotc)/sum(sotc),2) as diem4'),
                DB::raw('ROUND(sum(diemt10*sotc)/sum(sotc),2) as diem10'),
                DB::raw('Sum(sotc)-((Sum(sotc))-(Sum(IF(diemt10<4 OR diemt10 IS NULL,0,sotc)))) as tctlhk'),
                DB::raw('sum(sotc) as sotc')
            )
            ->get();

        foreach ($dsSv as $item) {
            $xeploai = $this->classifyGPA((float)$item->diem4);
            DB::table('table_hocvu')
                ->where('masv', $item->masv)
                ->where('namhoc', $namhoc)
                ->where('hocky', $hocky)
                ->update([
                    'soTCDK' => $item->sotc,
                    'soTCMoi' => $item->dkmoi,
                    'diemTB4' => $item->diem4,
                    'diemTB10' => $item->diem10,
                    'diemHB' => $item->diem10,
                    'soTCTLhocki' => $item->tctlhk,
                    'xeploai' => $xeploai,
                ]);
        }
    }

    /**
     * Get AJAX hocvu list HTML for a semester
     */
    public function getHocVuHocKyHtml(AcademicReviewDTO $dto): string
    {
        $lopsh = $dto->lopshId;
        $namhoc = $dto->namhocId;
        $hocky = $dto->hocky;

        $hocvu = DB::table('table_hocvu')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu.masv')
            ->where('table_sinhvien.lopsh_id', $lopsh)
            ->where('table_hocvu.hocky', $hocky)
            ->where('table_hocvu.namhoc', $namhoc)
            ->orderBy('table_sinhvien.ten')
            ->orderBy('table_sinhvien.hodem')
            ->orderBy('table_sinhvien.masv')
            ->select('table_sinhvien.masv', 'hodem', 'ten', 'diemTB4', 'diemTB10', 'soTCDK', 'soTCMoi', 'soTCTLhocki', 'xeploai', 'namhoc', 'hocky')
            ->get();

        $lop = Lopsinhhoat::query()->select('id', 'tenlop', 'khoaK', 'namhoc')->where('id', $lopsh)->first();
        $stt = 1;
        $htmlDs = '';

        foreach ($hocvu as $item) {
            $htmlDs .= '<tr class="even pointer">';
            $htmlDs .= '<td class=" " align="center">' . $stt++ . '</td>';
            $htmlDs .= '<td class=" ">' . $item->masv . '</td>';
            $htmlDs .= '<td class=" ">' . $item->hodem . '</td>';
            $htmlDs .= '<td class=" ">' . $item->ten . '</td>';
            $htmlDs .= '<td align="center">' . $item->soTCDK . '</td>';
            $htmlDs .= '<td align="center">' . $item->soTCMoi . '</td>';
            $htmlDs .= '<td align="center">' . $item->diemTB4 . '</td>';
            $htmlDs .= '<td align="center">' . $item->diemTB10 . '</td>';
            $htmlDs .= '<td align="center">' . $item->soTCTLhocki . '</td>';
            $htmlDs .= '<td>' . $item->xeploai . '</td>';

            if ($lop && $lop->namhoc == $item->namhoc && 1 == $item->hocky && $item->diemTB4 <= 0.8) {
                $htmlDs .= '<td><code>Điểm < 0.8</code></td>';
            } elseif ($lop && ($lop->namhoc != $item->namhoc || 1 != $item->hocky) && $item->diemTB4 <= 1) {
                $htmlDs .= '<td><code>Điểm < 1.0</code></td>';
            } else {
                $htmlDs .= '<td></td>';
            }
            $htmlDs .= '<td></td>';
            $htmlDs .= '</tr>';
        }

        return $htmlDs;
    }

    /**
     * Get semester statistics report as JSON
     */
    public function getHocVuReport(AcademicReviewDTO $dto)
    {
        $lopsh = $dto->lopshId;
        $namhoc = $dto->namhocId;
        $hocky = $dto->hocky;

        return DB::table('table_hocvu')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu.masv')
            ->where('table_sinhvien.lopsh_id', $lopsh)
            ->where('table_hocvu.hocky', $hocky)
            ->where('table_hocvu.namhoc', $namhoc)
            ->select($this->hockyStatsSelect())
            ->first();
    }

    /**
     * Get warning list (low GPA students)
     */
    public function getDSCanhBao(AcademicReviewDTO $dto): array
    {
        $lopsh = $dto->lopshId;
        $namhoc = $dto->namhocId;
        $hocky = $dto->hocky;

        $lop = Lopsinhhoat::query()->select('id', 'tenlop', 'khoaK', 'namhoc')->where('id', $lopsh)->first();

        $dsCb = DB::table('table_hocvu')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu.masv')
            ->where('table_sinhvien.lopsh_id', $lopsh)
            ->where('table_hocvu.hocky', $hocky)
            ->where('table_hocvu.namhoc', $namhoc)
            ->where('table_hocvu.diemTB4', '<=', 1)
            ->select('table_sinhvien.masv', 'hodem', 'ten', 'ngaysinh', 'email')
            ->get();

        return compact('dsCb', 'lop');
    }

    /**
     * Get cumulative performance data for a class
     */
    public function getTichLuyData(int $id): array
    {
        $lop = Lopsinhhoat::query()->select('id', 'tenlop', 'khoaK', 'namhoc')->where('id', $id)->first();
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();
        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('hienhanh')->get()->toArray();

        if (!$nhHienhanh) {
            return compact('namhoc', 'lop');
        }

        $tichluy = DB::table('table_hocvu')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu.masv')
            ->where('table_sinhvien.lopsh_id', $id)
            ->where('table_hocvu.hocky', ($nhHienhanh->hocky ?? null))
            ->where('table_hocvu.namhoc', ($nhHienhanh->id ?? null))
            ->select('table_sinhvien.masv', 'hodem', 'ten', 'ngaysinh', 'diemTL4', 'diemTL10', 'soTCTL', 'namhoc', 'hocky', 'xeploaiTL')
            ->orderBy('table_sinhvien.ten')
            ->get();

        $thongke = DB::table('table_hocvu')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu.masv')
            ->where('table_sinhvien.lopsh_id', $id)
            ->where('table_hocvu.hocky', ($nhHienhanh->hocky ?? null))
            ->where('table_hocvu.namhoc', ($nhHienhanh->id ?? null))
            ->select(array_merge(
                [DB::raw('SUM(IF(diemTL4<1,1,0)) as D'), DB::raw('SUM(IF(diemTL4<0.8,1,0)) as S')],
                $this->tichLuyStatsSelect()
            ))
            ->first();

        return compact('tichluy', 'nhHienhanh', 'namhoc', 'lop', 'thongke');
    }

    /**
     * Process cumulative academic evaluation
     */
    public function processTichLuy(AcademicReviewDTO $dto): void
    {
        $lopsh = $dto->lopshId;
        $namhoc = $dto->namhocId;
        $hocky = $dto->hocky;

        if (2 == $hocky) {
            $hockyXet = 1;
            $namhocXet = DB::table('table_namhoc_hocky')
                ->whereRaw('id = (select min(id) from table_namhoc_hocky where id > ?)', [$namhoc])
                ->select('id')->first();
            $namhocXet = $namhocXet ? $namhocXet->id : $namhoc;
        } else {
            $hockyXet = 2;
            $namhocXet = $namhoc;
        }

        $dsSv = DB::table('table_sinhvien')
            ->join('table_svlophocphan', 'table_sinhvien.masv', '=', 'table_svlophocphan.masv')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_svlophocphan.hocphan_id')
            ->where('table_sinhvien.lopsh_id', $lopsh)
            ->where('table_svlophocphan.namhoc', '<=', $namhocXet)
            ->whereRaw('(table_svlophocphan.namhoc != ? OR table_svlophocphan.hocky != ?)', [$namhocXet, $hockyXet])
            ->whereIn('table_sinhvien.trangthai', [0, 7])
            ->where('table_svlophocphan.ishocvu', '!=', 1)
            ->where('table_svlophocphan.ishocvu', 0)
            ->whereIn('table_svlophocphan.diemt4', ['1', '2', '3', '4'])
            ->groupBy('table_sinhvien.masv')
            ->orderBy('table_sinhvien.masv')
            ->select(
                'table_sinhvien.masv',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                DB::raw('ROUND(sum(diemt4*sotc)/sum(sotc),2) as diemTL4'),
                DB::raw('ROUND(sum(diemt10*sotc)/sum(sotc),2) as diemTL10'),
                DB::raw('Sum(sotc)-((Sum(sotc))-(Sum(IF(diemt10<4 OR diemt10 IS NULL,0,sotc)))) as soTCTL')
            )
            ->get();

        foreach ($dsSv as $item) {
            $xeploai = $this->classifyGPA((float)$item->diemTL4);
            DB::table('table_hocvu')
                ->where('masv', $item->masv)
                ->where('namhoc', $namhoc)
                ->where('hocky', $hocky)
                ->update([
                    'diemTL4' => $item->diemTL4,
                    'diemTL10' => $item->diemTL10,
                    'soTCTL' => $item->soTCTL,
                    'xeploaiTL' => $xeploai,
                ]);
        }
    }

    /**
     * Get AJAX cumulative list HTML
     */
    public function getTichLuyDsHtml(AcademicReviewDTO $dto): string
    {
        $lopsh = $dto->lopshId;
        $namhoc = $dto->namhocId;
        $hocky = $dto->hocky;

        $tichluy = DB::table('table_hocvu')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu.masv')
            ->where('table_sinhvien.lopsh_id', $lopsh)
            ->where('table_hocvu.hocky', $hocky)
            ->where('table_hocvu.namhoc', $namhoc)
            ->orderBy('table_sinhvien.ten')
            ->orderBy('table_sinhvien.hodem')
            ->orderBy('table_sinhvien.masv')
            ->select('table_sinhvien.masv', 'hodem', 'ten', 'ngaysinh', 'diemTL4', 'diemTL10', 'soTCTL', 'namhoc', 'hocky', 'xeploaiTL')
            ->get();

        $stt = 1;
        $htmlDs = '';

        foreach ($tichluy as $item) {
            $htmlDs .= '<tr class="even pointer">';
            $htmlDs .= '<td class=" " align="center">' . $stt++ . '</td>';
            $htmlDs .= '<td class=" ">' . $item->masv . '</td>';
            $htmlDs .= '<td class=" ">' . $item->hodem . '</td>';
            $htmlDs .= '<td class=" ">' . $item->ten . '</td>';
            $htmlDs .= '<td class=" ">' . $item->ngaysinh . '</td>';
            $htmlDs .= '<td align="center">' . $item->diemTL4 . '</td>';
            $htmlDs .= '<td align="center">' . $item->diemTL10 . '</td>';
            $htmlDs .= '<td align="center">' . $item->soTCTL . '</td>';
            $htmlDs .= '<td align="center">' . $item->xeploaiTL . '</td>';
            $htmlDs .= '</tr>';
        }

        return $htmlDs;
    }

    /**
     * Get cumulative statistics report
     */
    public function getTichLuyReport(AcademicReviewDTO $dto)
    {
        $lopsh = $dto->lopshId;
        $namhoc = $dto->namhocId;
        $hocky = $dto->hocky;

        return DB::table('table_hocvu')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu.masv')
            ->where('table_sinhvien.lopsh_id', $lopsh)
            ->where('table_hocvu.hocky', $hocky)
            ->where('table_hocvu.namhoc', $namhoc)
            ->select($this->tichLuyStatsSelect())
            ->first();
    }

    /**
     * Get weak cumulative students list
     */
    public function getDSTLYeu(AcademicReviewDTO $dto): array
    {
        $lopsh = $dto->lopshId;
        $namhoc = $dto->namhocId;
        $hocky = $dto->hocky;

        $lop = Lopsinhhoat::query()->select('id', 'tenlop', 'khoaK', 'namhoc')->where('id', $lopsh)->first();

        $dsCb = DB::table('table_hocvu')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu.masv')
            ->where('table_sinhvien.lopsh_id', $lopsh)
            ->where('table_hocvu.hocky', $hocky)
            ->where('table_hocvu.namhoc', $namhoc)
            ->where('table_hocvu.xeploaiTL', 'Yếu')
            ->select('table_sinhvien.masv', 'hodem', 'ten', 'ngaysinh', 'email')
            ->get();

        return compact('dsCb', 'lop');
    }

    /**
     * Create hocvu records for students in a class/semester
     */
    public function createHocVuRecords(AcademicReviewDTO $dto): void
    {
        $lopsh = $dto->lopshId;
        $namhoc = $dto->namhocId;
        $hocky = $dto->hocky;

        $dsSv = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_svlophocphan.masv')
            ->where('table_sinhvien.lopsh_id', $lopsh)
            ->where('table_svlophocphan.hocky', $hocky)
            ->where('table_svlophocphan.namhoc', $namhoc)
            ->where('table_sinhvien.trangthai', 0)
            ->where('table_svlophocphan.ishocvu', '!=', 1)
            ->groupBy('table_sinhvien.masv')
            ->orderBy('table_sinhvien.masv')
            ->select('table_svlophocphan.masv')
            ->get();

        foreach ($dsSv as $item) {
            DB::table('table_hocvu')->insert([
                'masv' => $item->masv,
                'namhoc' => $namhoc,
                'hocky' => $hocky,
            ]);
        }
    }
}
