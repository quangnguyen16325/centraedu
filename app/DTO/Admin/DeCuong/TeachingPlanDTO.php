<?php

namespace App\DTO\Admin\DeCuong;

use Illuminate\Http\Request;

class TeachingPlanDTO
{
    public array $keHoachGiangDay;
    public array $keHoachGiangDayThuchanh;
    public ?array $baiDanhGia;
    public ?array $chuanDauRa;
    public ?array $baiDanhGiaThuchanh;
    public ?array $chuanDauRaThuchanh;
    public ?string $namhoc;
    public ?string $hocky;

    public static function fromRequest(Request $request, ...$args): self
    {
        $dto = new self();
        
        $khgdRaw = $request->input('ke_hoach_giang_day', []);
        $dto->keHoachGiangDay = self::array2d($khgdRaw, 3);
        
        $khgdThRaw = $request->input('ke_hoach_giang_day_thuchanh', []);
        $dto->keHoachGiangDayThuchanh = self::array2d($khgdThRaw, 3);

        $dto->baiDanhGia = $request->input('bai_danh_gia');
        $dto->chuanDauRa = $request->input('chuan_dau_ra');
        
        $dto->baiDanhGiaThuchanh = $request->input('bai_danh_gia_thuchanh');
        $dto->chuanDauRaThuchanh = $request->input('chuan_dau_ra_thuchanh');
        
        $dto->namhoc = $request->input('namhoc');
        $dto->hocky = $request->input('hocky');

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
