<?php

namespace App\DTO\Admin\DeCuong;

use Illuminate\Http\Request;

class CourseAssessmentDTO
{
    public array $baiDanhGia;
    public array $chuanDauRa;
    public float $trongSoThanhPhan1;
    public float $trongSoThanhPhan2;
    public float $trongSoThanhPhan3;
    public float $trongSoThanhPhan4;

    public static function fromRequest(Request $request, ...$args): self
    {
        $dto = new self();
        $baiDanhGiaRaw = $request->input('bai_danh_gia', []);
        $dto->baiDanhGia = self::array2d($baiDanhGiaRaw, 4);
        
        $dto->chuanDauRa = $request->input('chuan_dau_ra', []);
        
        $dto->trongSoThanhPhan1 = (float)$request->input('trong_so_thanh_phan_1', 0);
        $dto->trongSoThanhPhan2 = (float)$request->input('trong_so_thanh_phan_2', 0);
        $dto->trongSoThanhPhan3 = (float)$request->input('trong_so_thanh_phan_3', 0);
        $dto->trongSoThanhPhan4 = (float)$request->input('trong_so_thanh_phan_4', 0);

        return $dto;
    }

    private static function array2d($array, $colCount = 2): array
    {
        $result = [];
        if (!empty($array) && is_array($array)) {
            $rowCount = ceil(count($array) / $colCount);
            $pointer = 0;
            for ($row = 0; $row < $rowCount; $row++) {
                for ($col = 0; $col < $colCount; $col++) {
                    if (isset($array[$pointer])) {
                        $result[$row][$col] = $array[$pointer];
                    }
                    $pointer++;
                }
            }
        }
        return $result;
    }
}
