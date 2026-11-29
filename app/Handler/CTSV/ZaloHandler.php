<?php

namespace App\Handler\CTSV;

use App\Helpers\Helper;
use App\Handler\BaseHandler;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Entity\Namhoc;
use App\Service\Admin\AcademicYearService;

use App\Helpers\CacheHelper;
class ZaloHandler extends BaseHandler
{
    private AcademicYearService $academicYearService;

    public function __construct(AcademicYearService $academicYearService)
    {
        $this->academicYearService = $academicYearService;
    }

    public function generateZaloTemp1Html()
    {
        ini_set('max_execution_time', 0);

        $nhHienhanh = $this->academicYearService->getCurrentAcademicYear();
        $nhHienhanh2 = Namhoc::query()->select('id', 'batdau', 'ketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        // Raw SQL query for absence count
        $ngaynghi = DB::select('SELECT masv, COUNT(masv) AS c FROM table_diemdanh WHERE trangthai = 0 AND ngaynghi > ? AND ngaynghi < ? GROUP BY masv', [$nhHienhanh2->batdau, $nhHienhanh2->ketthuc]);

        $masvHc = CacheHelper::get('config/xulyhocvu.json');
        $sinhvienSimple = CacheHelper::get('config/sinhvien.json');
        $sinhvien = CacheHelper::get('config/sinhvien3.json');
        $sinhvienDt = CacheHelper::get('config/sinhvien_chitiet.json');
        $sinhvienFull = CacheHelper::get('config/sinhvien_full.json');

        // Populate phone numbers
        foreach ($sinhvien as $s) {
            $s->dienthoai = '';
            $s->dienthoaigiadinh = '';

            foreach ($sinhvienDt as $dt) {
                if ($dt->masv == $s->masv) {
                    $s->dienthoai = $dt->dienthoai;
                    $s->dienthoaigiadinh = $dt->dienthoaigiadinh;
                }
            }

            foreach ($sinhvienFull as $dt) {
                if ($dt->masv == $s->masv) {
                    $s->tenNganh = $dt->tenNganh;
                }
            }
        }

        $output = '';
        $output .= "<table border='1'>";

        foreach ($sinhvien as $sv) {
            $songaynghi = 0;
            // Use Helper facade/class logic
            $hocphi = Helper::nohocphi($sinhvienSimple, $nhHienhanh, $sv->masv);

            foreach ($ngaynghi as $n) {
                if ($n->masv == $sv->masv) {
                    $songaynghi = $n->c;
                    break;
                }
            }

            if (!isset($sv->tenNganh)) {
                $sv->tenNganh = '';
            }
            $output .= '<tr>';
            $output .= '<td>' . $sv->dienthoaigiadinh . '</td>';
            $output .= '<td>' . $sv->hodem . ' ' . $sv->ten . '</td>';
            $output .= '<td>' . $sv->masv . '</td>';

            $output .= '<td>' . $sv->tenNganh . '</td>';
            $output .= '<td>' . $hocphi . '</td>';
            $output .= '<td>Số ngày nghỉ: ' . $songaynghi . '</td>';
            $output .= '<td>Không</td>';
            $output .= '<td>' . $sv->dienthoai . '</td>';
            $output .= '</tr>';
        }
        $output .= '</table>';

        return $output;
    }
}
