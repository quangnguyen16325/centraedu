<?php

namespace App\Handler\Admin;

use App\Entity\Hocphan;
use App\Entity\Hocvu;
use App\Entity\Namhoc;
use App\Entity\Nganh;
use App\Entity\Sinhvien;
use App\Entity\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use App\DTO\Admin\Academic\AcademicQueryDTO;

class HocvuHandler
{
    public function getPersonalGrade($masv)
    {
        /** @var \App\Entity\User $authUser */
        $authUser = Auth::user();
        $user = $authUser->username;
        // $level = User::query()->select('id', 'level')->where('username', $user)->first(); // $level unused

        $infoSv = Sinhvien::query()->select('table_sinhvien.id', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.masv', 'table_sinhvien.ngaysinh')
            ->where('masv', $masv)->first();

        // $namhh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky')->where('hienhanh', 0)->get()->first(); // Unused

        $diem = DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.ID')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->orderBy('table_svlophocphan.namhoc', 'DESC')
            ->orderBy('table_svlophocphan.hocky')
            ->select('table_hocphan.tenhocphan', 'table_svlophocphan.lanhoc', 'table_svlophocphan.diem', 'table_svlophocphan.diemt10', 'table_svlophocphan.diemt4', 'table_svlophocphan.diemchu')
            ->get();
        $hocvu = Hocvu::query()->select('masv', 'namhoc', 'hocky', 'sotcDK', 'soTCMoi', 'diemTB4', 'diemTB10', 'diemHB', 'soTCTLhocki', 'diemTL4', 'diemTL10', 'soTCTL', 'xeploai')
            ->where('masv', $masv)
            ->orderBy('namhoc')->orderBy('hocky')->get()->toArray();

        return compact('infoSv', 'diem', 'hocvu');
    }

    public function getHocPhanList(AcademicQueryDTO $dto)
    {
        $hocky = $dto->hocky;
        $namhoc = $dto->namhoc;
        $page = $dto->page;

        $today = date('D');

        $days = [
            'Mon' => 'Hai',
            'Tue' => 'Ba',
            'Wed' => 'Tư',
            'Thu' => 'Năm',
            'Fri' => 'Sáu',
            'Sat' => 'Bảy',
            'Sun' => 'Chủ nhật',
        ];

        if (array_key_exists($today, $days)) {
            $today = $days[$today];
        } elseif ('Sat' == $today) { // Duplicate check in original code
            $today = 'Bảy';
        }

        $query = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.hocky', $hocky)
            ->where('table_lophocphan.namhoc', $namhoc)
            ->orderBy('tenlop')
            ->select('table_lophocphan.id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'ghichu', 'chucdanh', 'hodem', 'ten');

        if (1 == $page) {
            $query->where('table_lophocphan.thu', $today);
        }

        return $query->get();
    }

    public function getAddClassData()
    {
        $dshp = Hocphan::query()->select('id', 'tenhocphan', 'sotc')->get()->toArray();
        // The view doesn't seem to use $dshp passed to it in the original controller, but let's check view if I can.
        // Original: return view('admincp.lophocphan.ad_add_lophocphan');
        // It didn't pass compact('dshp'). So $dshp query was useless? I will keep it for now but not pass it if not used.
        return [];
    }

    public function getSvLopHocPhanViewData()
    {
        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('id', 'DESC')->get()->toArray();
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();
        $nganh = Nganh::query()->select('id', 'tennganh')->where('trangthai', 0)->get()->toArray();

        return compact('nhHienhanh', 'namhoc', 'nganh');
    }

    public function getAjaxSvLopHocPhan(AcademicQueryDTO $dto)
    {
        $hocky = $dto->hocky;
        $namhoc = $dto->namhoc;
        $nganh = $dto->nganh;

        $dsSvlophp = DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_svlophocphan.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_lophocphan.hocky', $hocky)
            ->where('table_lophocphan.namhoc', $namhoc)
            ->whereNotIn('table_sinhvien.type', [2, 3, 4, 5, 6])
            ->where('table_lophocphan.id_hocphan', '!=', '166')
            ->where('table_sinhvien.nganh_id', $nganh)
            ->groupBy('table_sinhvien.masv')->groupBy('table_lophocphan.tenlop')
            ->orderBy('table_lopsh.id')->orderBy('table_sinhvien.ten')->orderBy('table_sinhvien.hodem')->orderBy('table_sinhvien.masv')->orderBy('table_lophocphan.tenlop')
            ->select('table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_lopsh.tenlop as lopsh', 'table_hocphan.tenhocphan', 'table_lophocphan.tenlop', 'table_hocphan.sotc', 'table_svlophocphan.thoigiandk', 'table_svlophocphan.lanhoc')->get();

        $htmlLhp = '';

        foreach ($dsSvlophp as $item) {
            $htmlLhp .= '<tr class="even pointer">';
            $htmlLhp .= '<td>' . $item->masv . '</td>';
            $htmlLhp .= '<td>' . $item->hodem . '</td>';
            $htmlLhp .= '<td>' . $item->ten . '</td>';
            $htmlLhp .= '<td>' . $item->lopsh . '</td>';
            $htmlLhp .= '<td>' . $item->tenhocphan . '</td>';
            $htmlLhp .= '<td>' . $item->tenlop . '</td>';
            $htmlLhp .= '<td>' . $item->sotc . '</td>';
            $htmlLhp .= '<td>' . $item->thoigiandk . '</td>';
            $htmlLhp .= '<td>' . $item->lanhoc . '</td>';
            $htmlLhp .= '</tr>';
        }

        return $htmlLhp;
    }

    public function downloadExcel(AcademicQueryDTO $dto)
    {
        $hocky = $dto->hocky;
        $namhoc = $dto->namhoc;
        $nganh = $dto->nganh;

        $namhocTt = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('id', $namhoc)->first();
        $nganhTt = Nganh::query()->select('tennganh')->where('id', $nganh)->first();

        if (!$namhocTt || !$nganhTt) {
            return '';
        }

        $dsSvlophp = DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_svlophocphan.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_lophocphan.hocky', $hocky)
            ->where('table_lophocphan.namhoc', $namhoc)
            ->whereNotIn('table_sinhvien.type', [2, 3, 4, 5, 6])
            ->where('table_lophocphan.id_hocphan', '!=', '166')
            ->where('table_sinhvien.nganh_id', $nganh)
            ->groupBy('table_sinhvien.masv')->groupBy('table_lophocphan.tenlop')
            ->orderBy('table_lopsh.id')->orderBy('table_sinhvien.ten')->orderBy('table_sinhvien.hodem')->orderBy('table_sinhvien.masv')->orderBy('table_lophocphan.tenlop')
            ->select('table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_lopsh.tenlop as lopsh', 'table_hocphan.tenhocphan', 'table_lophocphan.tenlop', 'table_hocphan.sotc', 'table_svlophocphan.thoigiandk', 'table_lophocphan.lhp_id', 'table_svlophocphan.lanhoc')->get();

        $output = <<<EOF
        <table>
        <tr>
            <td align="center" colspan="9"><span style=" font-size:15px;" class="title"><b>DỮ LIỆU SINH VIÊN ĐĂNG KÝ KHỐI LƯỢNG HỌC TẬP HỌC KỲ {$hocky} NĂM HỌC {$namhocTt->nambatdau} - {$namhocTt->namketthuc}
            <br/>
            </b></span></td>
        </tr>
        <tr>
            <td align="center" colspan="9"><span style=" font-size:15px;" class="title"><b>{$nganhTt->tennganh}
            <br/>
            </b></span></td>
        </tr>
        </table>
<br/>
<br/>

        <table class="table table-striped jambo_table bulk_action" border="1">
          <thead>
          <tr>
            <th style="vertical-align: middle">Mã sinh viên</th>
            <th style="vertical-align: middle">Họ đệm</th>
            <th style="vertical-align: middle">Tên</th>
            <th style="vertical-align: middle">Lớp sinh hoạt</th>
            <th style="vertical-align: middle">Học phần</th>
            <th style="vertical-align: middle">Lớp học phần</th>
            <th style="vertical-align: middle">Lớp thực hành</th>
            <th style="vertical-align: middle">Số tín chỉ</th>
            <th style="vertical-align: middle">Thời gian ĐK</th>
            <th style="vertical-align: middle">Lần học</th>
            </tr>
          </thead>
          <tbody class="lophocphan">
EOF;

        foreach ($dsSvlophp as $item) {
            if ('' == $item->lhp_id || null == $item->lhp_id) {
                $thuchanh = '';
            } else {
                $thuchanh = 'Thực hành';
            }
            $output .= <<<EOF
                <tr class="even pointer">
                    <td>{$item->masv}</td>
                    <td>{$item->hodem}</td
                    <td>{$item->ten}</td>
                    <td align="center">{$item->lopsh}</td>
                    <td>{$item->tenhocphan}</td>
                    <td>{$item->tenlop}</td>
                    <td>{$thuchanh}</td>
                    <td align="center">{$item->sotc}</td>
                    <td>{$item->thoigiandk}</td>
                    <td align="center">{$item->lanhoc}</td>
                </tr>
            EOF;
        }

        return $output;
    }
}
