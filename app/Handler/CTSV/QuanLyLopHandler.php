<?php

namespace App\Handler\CTSV;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\DTO\CTSV\TrainingEvaluationDTO;

class QuanLyLopHandler
{
    public function getDanhSach()
    {
        $khoa = DB::table('table_lopsh')->distinct()->get('khoaK');
        $lopsh = DB::table('table_lopsh')->get();

        // Danh sách lớp nhóm theo khoá
        foreach ($khoa as $key1 => $item1) {
            $lop = [];

            foreach ($lopsh as $key2 => $item2) {
                if ($item2->khoaK == $item1->khoaK) {
                    array_push($lop, $item2);
                }
            }
            $item1->lopsh = $lop;
        }

        return compact('khoa', 'lopsh');
    }

    public function getChiTiet($lopId)
    {
        return DB::table('table_sinhvien')
            ->join('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
            ->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->where('table_lopsh.id', $lopId)
            ->get([
                'table_sinhvien.id',
                'table_sinhvien.masv',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                'table_sinhvien.masv',
                'table_sinhvien.ngaysinh',
                'table_sinhvien.gioitinh',
                'table_sinhvien.email',
                'table_sinhvien_chitiet.avatar',
            ]);
    }

    public function getKhenThuongKyLuat($lopId)
    {
        $khenthuong = DB::table('table_sinhvien')
            ->join('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
            ->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->join('table_sinhvien_khenthuong', 'table_sinhvien.masv', '=', 'table_sinhvien_khenthuong.masv')
            ->join('table_namhoc_hocky', function ($join) {
                $join->on('table_sinhvien_khenthuong.namhoc', '=', 'table_namhoc_hocky.id');
                $join->on('table_sinhvien_khenthuong.hocky', '=', 'table_namhoc_hocky.hocky');
            })
            ->where('table_lopsh.id', $lopId)
            ->get();

        $kyluat = DB::table('table_sinhvien')
            ->join('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
            ->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->join('table_sinhvien_kyluat', 'table_sinhvien.masv', '=', 'table_sinhvien_kyluat.masv')
            ->join('table_namhoc_hocky', function ($join) {
                $join->on('table_sinhvien_kyluat.namhoc', '=', 'table_namhoc_hocky.id');
                $join->on('table_sinhvien_kyluat.hocky', '=', 'table_namhoc_hocky.hocky');
            })
            ->where('table_lopsh.id', $lopId)
            ->get();

        return compact('khenthuong', 'kyluat');
    }

    public function getDiemRenLuyen(TrainingEvaluationDTO $dto)
    {
        $lopId = $dto->lop_id;
        $namhocHocky = [$dto->namhoc, $dto->hocky];

        // Lấy danh sách học kỳ
        $danhsachhocky = DB::table('table_danhgiarenluyen')
            ->join('table_sinhvien', 'table_danhgiarenluyen.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->join('table_namhoc_hocky', function ($join) {
                $join->on('table_danhgiarenluyen.namhoc', '=', 'table_namhoc_hocky.id');
                $join->on('table_danhgiarenluyen.hocky', '=', 'table_namhoc_hocky.hocky');
            })
            ->where('table_sinhvien.lopsh_id', $lopId)
            ->distinct()
            ->get(['table_danhgiarenluyen.namhoc', 'table_danhgiarenluyen.hocky', 'table_namhoc_hocky.nambatdau', 'table_namhoc_hocky.namketthuc']);

        if (!$dto->namhoc || !$dto->hocky) {
            return compact('danhsachhocky');
        }

        // Lấy kết quả theo lớp và năm học
        $ketquadanhgia = DB::table('table_danhgiarenluyen')
            ->join('table_sinhvien', 'table_danhgiarenluyen.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->join('table_namhoc_hocky', function ($join) {
                $join->on('table_danhgiarenluyen.namhoc', '=', 'table_namhoc_hocky.id');
                $join->on('table_danhgiarenluyen.hocky', '=', 'table_namhoc_hocky.hocky');
            })
            ->where('table_sinhvien.lopsh_id', $lopId)
            ->where('table_danhgiarenluyen.namhoc', $namhocHocky[0])
            ->where('table_danhgiarenluyen.hocky', $namhocHocky[1])
            ->get();

        $ketquadanhgiaThongke = ['xeploai' => [], 'soluong' => []];
        $ketquadanhgiaThongkeraw = DB::table('table_danhgiarenluyen')
            ->join('table_sinhvien', 'table_danhgiarenluyen.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->join('table_namhoc_hocky', function ($join) {
                $join->on('table_danhgiarenluyen.namhoc', '=', 'table_namhoc_hocky.id');
                $join->on('table_danhgiarenluyen.hocky', '=', 'table_namhoc_hocky.hocky');
            })
            ->where('table_sinhvien.lopsh_id', $lopId)
            ->where('table_danhgiarenluyen.namhoc', $namhocHocky[0])
            ->where('table_danhgiarenluyen.hocky', $namhocHocky[1])
            ->addSelect('table_danhgiarenluyen.xeploai')
            ->distinct()
            ->selectRaw('count(table_danhgiarenluyen.xeploai) as count')
            ->groupBy('table_danhgiarenluyen.xeploai')
            ->get();

        foreach ($ketquadanhgiaThongkeraw as $key => $value) {
            array_push($ketquadanhgiaThongke['xeploai'], $value->xeploai);
            array_push($ketquadanhgiaThongke['soluong'], $value->count);
        }

        $ketquadanhgia_thongke = null; // Auto-injected to fix PHPStan

        return compact('danhsachhocky', 'ketquadanhgia', 'ketquadanhgia_thongke');
    }

    public function getBanCanSu($lopId)
    {
        return DB::table('table_lopsh_bancansu')
            ->join('table_lopsh_chucvu', 'table_lopsh_bancansu.chucvu_id', '=', 'table_lopsh_chucvu.id')
            ->join('table_sinhvien', 'table_lopsh_bancansu.masv', '=', 'table_sinhvien.masv')
            ->join('table_sinhvien_chitiet', 'table_lopsh_bancansu.masv', '=', 'table_sinhvien_chitiet.masv')
            ->where('table_lopsh_bancansu.lopsh_id', $lopId)
            ->get();
    }

    public function getBoNhiemBanCanSuData($lopId)
    {
        $bancansu = DB::table('table_sinhvien')
            ->leftJoin('table_lopsh_bancansu', 'table_sinhvien.masv', '=', 'table_lopsh_bancansu.masv')
            ->leftJoin('table_lopsh_chucvu', 'table_lopsh_bancansu.chucvu_id', '=', 'table_lopsh_chucvu.id')
            ->where('table_sinhvien.lopsh_id', $lopId)
            ->orderBy('table_sinhvien.ten')
            ->get(['table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_lopsh_bancansu.chucvu_id']);
        $sinhvien = DB::table('table_sinhvien')->where('table_sinhvien.lopsh_id', $lopId)->get();
        $chucvu = DB::table('table_lopsh_chucvu')->get();

        return compact('bancansu', 'sinhvien', 'chucvu');
    }

    public function boNhiemBanCanSuStore($lopId, $data)
    {
        $success = 1;
        $outputData = [];

        foreach ($data as $keyChucvu => $masv) {
            if (null != $masv && '_token' != $keyChucvu) {
                $tmp = [];
                $tmp['lopsh_id'] = $lopId;
                $tmp['masv'] = $masv;
                $tmp['chucvu_id'] = $keyChucvu;
                $tmp['trangthai'] = 1;
                $tmp['created_at'] = Carbon::now();
                array_push($outputData, $tmp);
            }
        }

        foreach ($outputData as $key => $item) {
            $tontai = DB::table('table_lopsh_bancansu')
                ->where('lopsh_id', $item['lopsh_id'])
                ->where('chucvu_id', $item['chucvu_id'])
                ->first();

            if (null != $tontai) {
                if ($item['masv'] == $tontai->masv) {
                    continue;
                } else {
                    $update = DB::table('table_lopsh_bancansu')->where('id', $tontai->id)->update($item);

                    if (!$update) {
                        $success = 0;
                    }
                }
            } else {
                $insert = DB::table('table_lopsh_bancansu')->insert($item);

                if (!$insert) {
                    $success = 0;
                }
            }
        }

        return $success;
    }

    /**
     * Sinh viên chưa thuộc lớp sinh hoạt nào.
     */
    public function getSvChuaCoLop()
    {
        return DB::table('table_sinhvien')
            ->whereNull('lopsh_id')
            ->orWhere('lopsh_id', 0)
            ->orderBy('hodem')
            ->orderBy('ten')
            ->get(['masv', 'hodem', 'ten', 'email', 'ngaysinh', 'gioitinh']);
    }
}
