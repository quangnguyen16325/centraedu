<?php

namespace App\Handler\Admin;

use App\Handler\BaseHandler;
use App\Entity\Sinhvien;
use App\Entity\Lopsinhhoat;
use App\Service\GiangvienService;
use App\Service\Admin\AcademicYearService;
use Illuminate\Support\Facades\DB;

class DiemdanhHandler extends BaseHandler
{
    private GiangvienService $giangvienService;
    private AcademicYearService $academicYearService;

    public function __construct(GiangvienService $giangvienService, AcademicYearService $academicYearService)
    {
        $this->giangvienService = $giangvienService;
        $this->academicYearService = $academicYearService;
    }

    public function getTongHopData(int $id, string $email): array
    {
        $ttGv = $this->giangvienService->findByEmail($email, ['id', 'hodem', 'ten']);

        $dsSv = Sinhvien::query()->select('table_sinhvien.id', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.masv', 'table_sinhvien.ngaysinh')
            ->where('lopsh_id', $id)->orderBy('ten')->get()->toArray();

        $lop = Lopsinhhoat::query()->select('tenlop')->where('id', $id)->first();

        return compact('dsSv', 'lop');
    }

    public function getThongKeData(?string $khoa): array
    {
        $namhoc = $this->academicYearService->getAllAcademicYears();
        $nhHienhanh = $this->academicYearService->getCurrentAcademicYear();

        $query = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.hocky', ($nhHienhanh->hocky ?? null))
            ->where('table_lophocphan.namhoc', ($nhHienhanh->id ?? null))
            ->where('table_lophocphan.id_hocphan', '<>', 33)
            ->where('table_lophocphan.id_hocphan', '<>', 18)
            ->where('table_lophocphan.id_hocphan', '<>', 8)
            ->where('table_lophocphan.id_hocphan', '<>', 63)
            ->where('table_lophocphan.id_hocphan', '<>', 50);

        if (null != $khoa) {
            $query = $query->where('table_giangvien.phongban_id', $khoa);
        }

        $dsLophp = $query->orderBy('id_gv')
            ->select('table_lophocphan.id', 'table_lophocphan.id_hocphan AS hocphan_id', 'table_lophocphan.lhp_id', 'chucdanh', 'phone', 'hodem', 'ten', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'ghichu')
            ->get();

        return compact('dsLophp', 'namhoc', 'nhHienhanh');
    }
}
