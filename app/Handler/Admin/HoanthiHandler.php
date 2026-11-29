<?php

namespace App\Handler\Admin;

use App\Handler\BaseHandler;
use App\Entity\Namhoc;
use App\Entity\SVlophocphan;
use App\Entity\Sinhvien;
use App\Service\NamhocService;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\DTO\Admin\Academic\ExamGradeQueryDTO;

class HoanthiHandler extends BaseHandler
{
    private NamhocService $namhocService;

    public function __construct(NamhocService $namhocService)
    {
        $this->namhocService = $namhocService;
    }

    public function getCheckSVData(): array
    {
        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('hienhanh')->get()->toArray();
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 0)->first();

        return compact('namhoc', 'nhHienhanh');
    }

    public function getLHPForStudent(ExamGradeQueryDTO $dto): array
    {
        $masv = $dto->masv;
        $namhocId = $dto->namhocId;
        $hocky = $dto->hocky;
        $lhp = SVlophocphan::query()->select('tenlop', 'table_svlophocphan.*', 'table_hoanthi.masv as hoanthi')
            ->join('table_lophocphan', 'table_lophocphan.id', 'idlop')
            ->leftJoin('table_hoanthi', function ($join) {
                $join->on('table_hoanthi.masv', '=', 'table_svlophocphan.masv');
                $join->on('table_hoanthi.idlop', '=', 'table_svlophocphan.idlop');
            })
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.hocky', $hocky)
            ->whereNull('table_lophocphan.lhp_id')
            ->orderBy('table_lophocphan.id')
            ->get();

        $namhoc = $this->namhocService->findById($namhocId);
        $tk = 'Học kỳ ' . $hocky . ' Năm học ' . $namhoc->nambatdau . ' - ' . $namhoc->namketthuc;

        $sinhvien = Sinhvien::query()->select('*')
            ->where('masv', $masv)
            ->join('table_lopsh', 'table_lopsh.id', 'lopsh_id')
            ->first();

        $now = [
            'year' => Carbon::now()->year,
            'month' => Carbon::now()->month,
            'day' => Carbon::now()->day,
        ];

        return compact('lhp', 'sinhvien', 'now', 'tk');
    }

    public function saveHoanThi(ExamGradeQueryDTO $dto): void
    {
        $masv = $dto->masv;
        $lop = $dto->lop;
        $thongtin = $dto->thongtin;
        $loai = $dto->loai;
        if (0 == $loai) {
            DB::table('table_hoanthi')->insert([
                'masv' => $masv,
                'idlop' => $lop,
                'lydo' => $thongtin,
            ]);
        } else {
            DB::table('table_hoanthi')->where(['masv' => $masv, 'idlop' => $lop])->delete();
        }
    }
}
