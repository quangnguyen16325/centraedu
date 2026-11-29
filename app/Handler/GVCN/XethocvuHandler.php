<?php

namespace App\Handler\GVCN;

use App\Entity\Lopsinhhoat;
use App\Entity\Namhoc;
use App\Entity\Sinhvien;
use Illuminate\Support\Facades\DB;
use App\Service\GiangvienService;
use App\DTO\GV\HomeroomFilterDTO;

class XethocvuHandler
{
    private GiangvienService $giangvienService;

    public function __construct(GiangvienService $giangvienService)
    {
        $this->giangvienService = $giangvienService;
    }

    /**
     * Get homeroom classes for a teacher by email.
     */
    public function getLopshForGv(string $email)
    {
        $ttGv = $this->giangvienService->findByEmail($email);

        if (null == $ttGv) {
            return [
                'ttGv' => null,
                'ds_lopsh' => collect(),
            ];
        }

        $dslopsh = DB::table('table_lopsh')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lopsh.gv_id')
            ->where('table_giangvien.id', '=', $ttGv->id)
            ->select('table_lopsh.id', 'table_lopsh.tenlop', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten')
            ->orderBy('table_lopsh.tenlop')
            ->get();

        return [
            'ttGv' => $ttGv,
            'ds_lopsh' => $dslopsh,
        ];
    }

    /**
     * Get teacher info (for auth checks).
     */
    public function getGvByEmail(string $email)
    {
        return $this->giangvienService->findByEmail($email);
    }

    /**
     * Get students in a homeroom class.
     */
    public function getSinhVienByLopsh(int $lopshId)
    {
        return Sinhvien::query()->select('table_sinhvien.id', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.masv', 'table_sinhvien.ngaysinh')
            ->where('lopsh_id', $lopshId)
            ->orderBy('masv')
            ->get()
            ->toArray();
    }

    /**
     * Get homeroom class info.
     */
    public function getLopsinhhoat(int $id)
    {
        return Lopsinhhoat::query()->select('id', 'tenlop', 'khoaK', 'namhoc', 'gv_id')->where('id', $id)->first();
    }

    /**
     * Get active academic year.
     */
    public function getNamHocHienHanh()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 0)->first();
    }

    /**
     * Get list of academic years.
     */
    public function getNamHocList()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->where('nambatdau', '<>', '_')
            ->orderBy('nambatdau', 'desc')
            ->get()
            ->toArray();
    }

    /**
     * Get academic results for a class in a semester.
     */
    public function getHocVuByLopsh(HomeroomFilterDTO $dto)
    {
        return DB::table('table_hocvu')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu.masv')
            ->where('table_sinhvien.lopsh_id', $dto->classId)
            ->where('table_hocvu.hocky', $dto->hocky)
            ->where('table_hocvu.namhoc', $dto->namhoc)
            ->select('table_sinhvien.masv', 'hodem', 'ten', 'diemTB4', 'diemTB10', 'soTCDK', 'soTCMoi', 'soTCTLhocki', 'xeploai', 'namhoc', 'hocky')
            ->get();
    }

    /**
     * Get statistics summary for a class semester.
     */
    public function getThongKeHocVu(HomeroomFilterDTO $dto)
    {
        return DB::table('table_hocvu')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu.masv')
            ->where('table_sinhvien.lopsh_id', $dto->classId)
            ->where('table_hocvu.hocky', $dto->hocky)
            ->where('table_hocvu.namhoc', $dto->namhoc)
            ->select(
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
                DB::raw('ROUND(SUM(IF(xeploai="Xuất sắc",1,0))/COUNT(table_sinhvien.masv)*100,2) as XSP')
            )
            ->first();
    }

    /**
     * Calculate and save semester academic results for a class.
     */
    public function postXetHocVu(HomeroomFilterDTO $dto): void
    {
        $dsSv = DB::table('table_sinhvien')
            ->join('table_svlophocphan', 'table_sinhvien.masv', '=', 'table_svlophocphan.masv')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_svlophocphan.hocphan_id')
            ->where('table_sinhvien.lopsh_id', $dto->classId)
            ->where('table_svlophocphan.hocky', $dto->hocky)
            ->where('table_svlophocphan.namhoc', $dto->namhoc)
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
            if ((float)$item->diem4 < 2) {
                $xeploai = 'Yếu';
            } elseif ((float)$item->diem4 < 2.5) {
                $xeploai = 'Trung bình';
            } elseif ((float)$item->diem4 < 3.2) {
                $xeploai = 'Khá';
            } elseif ((float)$item->diem4 < 3.6) {
                $xeploai = 'Giỏi';
            } else {
                $xeploai = 'Xuất sắc';
            }
            DB::update(
                'update table_hocvu set soTCDK = ?, soTCMoi = ?, diemTB4 = ?, diemTB10 = ?, diemHB = ?, soTCTLhocki = ?, xeploai = ? where masv = ? and namhoc = ? and hocky = ?',
                [$item->sotc, $item->dkmoi, $item->diem4, $item->diem10, $item->diem10, $item->tctlhk, $xeploai, $item->masv, $dto->namhoc, $dto->hocky]
            );
        }
    }

    /**
     * Get student warning list (diemTB4 <= 1).
     */
    public function getDsCanhBao(HomeroomFilterDTO $dto)
    {
        return DB::table('table_hocvu')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu.masv')
            ->where('table_sinhvien.lopsh_id', $dto->classId)
            ->where('table_hocvu.hocky', $dto->hocky)
            ->where('table_hocvu.namhoc', $dto->namhoc)
            ->where('table_hocvu.diemTB4', '<=', 1)
            ->select('table_sinhvien.masv', 'hodem', 'ten', 'ngaysinh', 'email')
            ->get();
    }

    /**
     * Get cumulative results for a class.
     */
    public function getTichLuyByLopsh(HomeroomFilterDTO $dto)
    {
        return DB::table('table_hocvu')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu.masv')
            ->where('table_sinhvien.lopsh_id', $dto->classId)
            ->where('table_hocvu.hocky', $dto->hocky)
            ->where('table_hocvu.namhoc', $dto->namhoc)
            ->select('table_sinhvien.masv', 'hodem', 'ten', 'ngaysinh', 'diemTL4', 'diemTL10', 'soTCTL', 'namhoc', 'hocky', 'xeploaiTL')
            ->orderBy('table_sinhvien.ten')
            ->get();
    }

    /**
     * Get cumulative statistics for a class.
     */
    public function getThongKeTichLuy(HomeroomFilterDTO $dto)
    {
        return DB::table('table_hocvu')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu.masv')
            ->where('table_sinhvien.lopsh_id', $dto->classId)
            ->where('table_hocvu.hocky', $dto->hocky)
            ->where('table_hocvu.namhoc', $dto->namhoc)
            ->select(
                DB::raw('SUM(IF(diemTL4<1,1,0)) as D'),
                DB::raw('SUM(IF(diemTL4<0.8,1,0)) as S'),
                DB::raw('SUM(IF(xeploaiTL="Yếu",1,0)) as Y'),
                DB::raw('SUM(IF(xeploaiTL="Trung bình",1,0)) as TB'),
                DB::raw('SUM(IF(xeploaiTL="Khá",1,0)) as K'),
                DB::raw('SUM(IF(xeploaiTL="Giỏi",1,0)) as G'),
                DB::raw('SUM(IF(xeploaiTL="Xuất sắc",1,0)) as XS'),
                DB::raw('ROUND(SUM(IF(xeploaiTL="Yếu",1,0))/COUNT(table_sinhvien.masv)*100,2) as YP'),
                DB::raw('ROUND(SUM(IF(xeploaiTL="Trung bình",1,0))/COUNT(table_sinhvien.masv)*100,2) as TBP'),
                DB::raw('ROUND(SUM(IF(xeploaiTL="Khá",1,0))/COUNT(table_sinhvien.masv)*100,2) as KP'),
                DB::raw('ROUND(SUM(IF(xeploaiTL="Giỏi",1,0))/COUNT(table_sinhvien.masv)*100,2) as GP'),
                DB::raw('ROUND(SUM(IF(xeploaiTL="Xuất sắc",1,0))/COUNT(table_sinhvien.masv)*100,2) as XSP')
            )
            ->first();
    }

    /**
     * Calculate and save cumulative academic results.
     */
    public function postTichLuy(int $lopshId, $namhoc, $hocky): void
    {
        if (2 == $hocky) {
            $hockyXet = 1;
            $namhocXetRow = DB::table('table_namhoc_hocky')
                ->whereRaw('id = (select min(id) from table_namhoc_hocky where id > ?)', [$namhoc])
                ->select('id')
                ->first();
            $namhocXet = $namhocXetRow->id;
        } elseif (1 == $hocky) {
            $hockyXet = 2;
            $namhocXet = $namhoc;
        }

        $dsSv = DB::table('table_sinhvien')
            ->join('table_svlophocphan', 'table_sinhvien.masv', '=', 'table_svlophocphan.masv')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_svlophocphan.hocphan_id')
            ->where('table_sinhvien.lopsh_id', $lopshId)
            ->where('table_svlophocphan.namhoc', '<=', $namhocXet)
            ->whereRaw('(table_svlophocphan.namhoc != ? OR table_svlophocphan.hocky != ?)', [$namhocXet, $hockyXet])
            ->where('table_sinhvien.trangthai', 0)
            ->where('table_svlophocphan.ishocvu', '!=', 1)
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
            if ((float)$item->diemTL4 < 2) {
                $xeploai = 'Yếu';
            } elseif ((float)$item->diemTL4 < 2.5) {
                $xeploai = 'Trung bình';
            } elseif ((float)$item->diemTL4 < 3.2) {
                $xeploai = 'Khá';
            } elseif ((float)$item->diemTL4 < 3.6) {
                $xeploai = 'Giỏi';
            } else {
                $xeploai = 'Xuất sắc';
            }
            DB::update(
                'update table_hocvu set diemTL4 = ?, diemTL10 = ?, soTCTL = ?, xeploaiTL = ? where masv = ? and namhoc = ? and hocky = ?',
                [$item->diemTL4, $item->diemTL10, $item->soTCTL, $xeploai, $item->masv, $namhoc, $hocky]
            );
        }
    }

    /**
     * Get weak students (xeploaiTL = Yếu).
     */
    public function getDsTlYeu(HomeroomFilterDTO $dto)
    {
        return DB::table('table_hocvu')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu.masv')
            ->where('table_sinhvien.lopsh_id', $dto->classId)
            ->where('table_hocvu.hocky', $dto->hocky)
            ->where('table_hocvu.namhoc', $dto->namhoc)
            ->where('table_hocvu.xeploaiTL', 'Yếu')
            ->select('table_sinhvien.masv', 'hodem', 'ten', 'ngaysinh', 'email')
            ->get();
    }

    /**
     * Sync hocvu records — insert missing rows for students in class.
     */
    public function updateDs(HomeroomFilterDTO $dto): void
    {
        $dsSv = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_svlophocphan.masv')
            ->where('table_sinhvien.lopsh_id', $dto->classId)
            ->where('table_svlophocphan.hocky', $dto->hocky)
            ->where('table_svlophocphan.namhoc', $dto->namhoc)
            ->where('table_sinhvien.trangthai', 0)
            ->where('table_svlophocphan.ishocvu', '!=', 1)
            ->groupBy('table_sinhvien.masv')
            ->orderBy('table_sinhvien.masv')
            ->select('table_svlophocphan.masv')
            ->get();

        foreach ($dsSv as $item) {
            $sv = DB::table('table_hocvu')
                ->where('namhoc', $dto->namhoc)
                ->where('hocky', $dto->hocky)
                ->where('masv', $item->masv)
                ->select('masv')
                ->first();
            $sinhvien = $sv ? $sv->masv : null;

            if ('' == $sinhvien || null == $sinhvien) {
                DB::table('table_hocvu')->insert(
                    ['masv' => $item->masv, 'namhoc' => $dto->namhoc, 'hocky' => $dto->hocky]
                );
            }
        }
    }
}
