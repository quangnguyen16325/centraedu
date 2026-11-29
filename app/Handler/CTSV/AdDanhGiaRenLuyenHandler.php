<?php

namespace App\Handler\CTSV;

use App\Handler\BaseHandler;
use Illuminate\Support\Facades\DB;
use App\DTO\CTSV\TrainingEvaluationDTO;

class AdDanhGiaRenLuyenHandler extends BaseHandler
{
    public function getAllHocKy()
    {
        return DB::table('table_namhoc_hocky')->get();
    }

    public function processExcelImport($array, $listhocky)
    {
        $arrayExcelData = [];
        $regexHocky = "/HK(\d)\s*(\d*)-(\d*)/";
        $arrayHocky = [];
        $arrayLop = [];

        for ($i = 7; $i < sizeof($array[0]); $i++) {
            $item = $array[0][$i];

            if (null != $item[0]) {
                array_push($arrayExcelData, $item);
            }
        }

        // Lấy tất cả học kỳ trong list trên line 6
        foreach ($array[0][6] as $key => $value) {
            if ($key > 4 && null != $value) {
                $output = null;
                preg_match_all($regexHocky, $value, $output);
                $hocky = $output[1];
                $nambatdau = $output[2];
                $namketthuc = $output[3];
                $arrayHocky[$key]['text'] = $value;
                // Chuyển dạng học kỳ text sang key
                foreach ($listhocky as $key2 => $value2) {
                    if (($nambatdau[0] == $value2->nambatdau) && ($namketthuc[0] == $value2->namketthuc)) {
                        $arrayHocky[$key]['namhoc'] = $value2->id;
                    }
                }
                $arrayHocky[$key]['hocky'] = $hocky[0];
            }
        }

        for ($i = 7; $i < sizeof($array[0]); $i++) {
            $item = $array[0][$i];

            if (null != $item[0] && !in_array($item[4], $arrayLop)) {
                array_push($arrayLop, $item[4]);
            }
        }

        return [
            'excel_data' => $arrayExcelData,
            'hocky_data' => (object)$arrayHocky,
            'array_lop' => $arrayLop,
        ];
    }

    public function processExcelData($excelData, $hockyData, $isUpdate = false)
    {
        $output = [];
        $insertCount = 0;
        $updateCount = 0;
        $skipCount = 0;
        $errorCount = 0;
        // $total = 0; // Calculated from array size or loop
        $errorList = [];
        $createdList = [];
        $updatedList = [];
        $skipedList = [];

        // Prepare data
        foreach ($excelData as $key => $sinhvienData) {
            foreach ($hockyData as $hockyExcelKey => $hocky) {
                if (isset($sinhvienData[$hockyExcelKey]) && null !== $sinhvienData[$hockyExcelKey]) {
                    $output[] = [
                        'masv' => $sinhvienData[1],
                        'namhoc' => $hocky['namhoc'],
                        'hocky' => $hocky['hocky'],
                        'diem' => $sinhvienData[$hockyExcelKey],
                        /* @phpstan-ignore-next-line */
                        'xeploai' => \App\Helpers\Helper::xepLoai($sinhvienData[$hockyExcelKey]),
                    ];
                }
            }
        }

        $total = count($output);

        foreach ($output as $item) {
            $checkExist = DB::table('table_danhgiarenluyen')
                ->where('masv', $item['masv'])
                ->where('namhoc', $item['namhoc'])
                ->where('hocky', $item['hocky'])
                ->first();

            if ($checkExist) {
                if ($isUpdate) {
                    $response = DB::table('table_danhgiarenluyen')
                        ->where('id', $checkExist->id)
                        ->update($item);

                    if ($response) {
                        $updateCount++;
                        $updatedList[] = $item;
                    } else {
                        $skipCount++;
                        $skipedList[] = $item;
                    }
                } else {
                    $skipCount++;
                    $skipedList[] = $item;
                }
            } else {
                $response = DB::table('table_danhgiarenluyen')->insert($item);

                if ($response) {
                    $insertCount++;
                    $createdList[] = $item;
                } else {
                    $errorCount++;
                    $errorList[] = $item;
                }
            }
        }

        return [
            'taomoi' => $insertCount,
            'capnhat' => $updateCount,
            'boqua' => $skipCount,
            'loi' => $errorCount,
            'tongcong' => $total,
            'list_loi' => $errorList,
            'list_tao' => $createdList,
            'list_capnhat' => $updatedList,
            'list_boqua' => $skipedList,
        ];
    }

    public function getDanhSachHocKyByLop(TrainingEvaluationDTO $dto)
    {
        return DB::table('table_danhgiarenluyen')
            ->join('table_sinhvien', 'table_danhgiarenluyen.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->join('table_namhoc_hocky', function ($join) {
                $join->on('table_danhgiarenluyen.namhoc', '=', 'table_namhoc_hocky.id');
                $join->on('table_danhgiarenluyen.hocky', '=', 'table_namhoc_hocky.hocky');
            })
            ->where('table_sinhvien.lopsh_id', $dto->lop_id)
            ->distinct()
            ->get(['table_danhgiarenluyen.namhoc', 'table_danhgiarenluyen.hocky', 'table_namhoc_hocky.nambatdau', 'table_namhoc_hocky.namketthuc']);
    }

    public function getKetQuaDanhGia(TrainingEvaluationDTO $dto)
    {
        return DB::table('table_danhgiarenluyen')
            ->join('table_sinhvien', 'table_danhgiarenluyen.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->join('table_namhoc_hocky', function ($join) {
                $join->on('table_danhgiarenluyen.namhoc', '=', 'table_namhoc_hocky.id');
                $join->on('table_danhgiarenluyen.hocky', '=', 'table_namhoc_hocky.hocky');
            })
            ->where('table_sinhvien.lopsh_id', $dto->lop_id)
            ->where('table_danhgiarenluyen.namhoc', $dto->namhoc)
            ->where('table_danhgiarenluyen.hocky', $dto->hocky)
            ->get();
    }
}
