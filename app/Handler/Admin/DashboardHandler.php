<?php

namespace App\Handler\Admin;

use Illuminate\Support\Facades\DB;

class DashboardHandler
{
    /**
     * Tinh toan thong ke COVID, Giang day cho TKB
     */
    public function getDashboardData(): array
    {
        // Thống kê sinh viên COVID (Removed)
        $covids_array = [];
        $covids_array1 = [];
        $covids_array2 = [];
        $covids_array3 = [];

        // Thống kê giảng viên COVID (Removed)
        $gvcovids_array = [];

        // Tình trạng lớp học phần
        $dsLophp = DB::select('SELECT * FROM table_lophocphan WHERE lhp_id is null AND namhoc = 5 AND hocky = 2');

        $total_bt = 0;
        $total_hockh = 0;
        $total_onlinesv = 0;
        $total_onlinegv = 0;

        $total_bt2 = 0;
        $total_hockh2 = 0;
        $total_onlinesv2 = 0;
        $total_onlinegv2 = 0;

        // Tối ưu N+1 query: Lấy tất cả sinh viên trong các lớp HP này trước
        $idLops = array_column($dsLophp, 'id');
        $svLhpMap = [];

        if (!empty($idLops)) {
            $idLopsStr = implode(',', $idLops);
            $allSvLhp = DB::select("SELECT idlop, masv FROM table_svlophocphan WHERE idlop IN ($idLopsStr)");

            foreach ($allSvLhp as $record) {
                if (!isset($svLhpMap[$record->idlop])) {
                    $svLhpMap[$record->idlop] = [];
                }
                $svLhpMap[$record->idlop][] = $record->masv;
            }
        }

        foreach ($dsLophp as $item) {
            $total_bt++;

            if ('Ba' == $item->thu) {
                $total_bt2++;
            }
        }

        // Cấp độ dịch và tiêm chủng (Removed)
        $vung4 = [];
        $vung3 = [];
        $vung2 = [];
        $lantiem1 = [];
        $lantiem2 = [];
        $lantiem3 = [];
        $vung4 = [];

        return [
            'covids_array' => $covids_array,
            'covids_array1' => $covids_array1,
            'covids_array2' => $covids_array2,
            'covids_array3' => $covids_array3,
            'gvcovids_array' => $gvcovids_array,

            'total_bt' => $total_bt,
            'total_hockh' => $total_hockh,
            'total_onlinesv' => $total_onlinesv,
            'total_onlinegv' => $total_onlinegv,

            'total_bt2' => $total_bt2,
            'total_hockh2' => $total_hockh2,
            'total_onlinesv2' => $total_onlinesv2,
            'total_onlinegv2' => $total_onlinegv2,

            'vung4' => count($vung4),
            'vung3' => count($vung3),
            'vung2' => count($vung2),
            'lantiem1' => count($lantiem1),
            'lantiem2' => count($lantiem2),
            'lantiem3' => count($lantiem3),
        ];
    }

    public function getAdminLoginPreloadedData($option, $dsLophp, $nhHienhanh, $currentDate)
    {
        $data = [
            'covids_array' => [],
            'gvcovids_array' => [],
            'tuanhientai' => 0,
            'dssang' => [],
            'dschieu' => [],
            'baonghi' => [],
            'baobu' => [],
            'covidSvCountMap' => [],
            'namhoc' => [],
        ];

        // 1. Covid Data (Removed)
        $data['covids_array'] = [];
        $data['gvcovids_array'] = [];

        // 2. Term & Week Calculation
        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();
        $namhoc = [$currentTerm]; // Keep as array of one object for compatibility with loop below
        $data['namhoc'] = $namhoc;


        if (null !== $currentTerm) {
            $data['tuanhientai'] = \App\Helpers\NamHocHelper::getCurrentWeek();

            // 3. Absences and Make-ups
            $datenow = date('Y-m-d', strtotime($currentDate));
            $data['baonghi'] = DB::select('SELECT DISTINCT(a.tenlop), a.id, b.id AS bid, b.lydo, c.chucdanh, c.hodem, c.ten, a.phong, a.tiet, b.ngaybaonghi FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaonghi) = ? ORDER BY b.ngaybaonghi DESC', [$namhoc[0]->id, $namhoc[0]->hocky, $datenow]);
            $data['baobu'] = DB::select('SELECT DISTINCT(a.tenlop), b.id AS bid, b.thoidiembaobu, a.id, c.chucdanh, c.hodem, c.ten, a.phong, a.tiet, b.ngaybaobu, d.tenphong, b.tiet FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ? AND DATE(b.ngaybaobu) = ? ORDER BY ngaybaobu DESC', [$namhoc[0]->id, $namhoc[0]->hocky, $datenow]);

            if (2 == ($nhHienhanh->hocky ?? null) && $data['tuanhientai'] <= 28) {
                $baonghi2 = DB::select('SELECT DISTINCT(a.tenlop), a.id, b.id AS bid, b.lydo, c.chucdanh, c.hodem, c.ten, a.phong, a.tiet, b.ngaybaonghi FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaonghi) = ? ORDER BY b.ngaybaonghi DESC', [$namhoc[0]->id, 1, $datenow]);
                $data['baonghi'] = array_merge($baonghi2, $data['baonghi']);

                $baobu2 = DB::select('SELECT DISTINCT(a.tenlop), b.id AS bid, b.thoidiembaobu, a.id, c.chucdanh, c.hodem, c.ten, a.phong, a.tiet, b.ngaybaobu, d.tenphong, b.tiet FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ? AND DATE(b.ngaybaobu) = ? ORDER BY ngaybaobu DESC', [$namhoc[0]->id, 1, $datenow]);
                $data['baobu'] = array_merge($baobu2, $data['baobu']);
            }
        }

        // 4. Split Morning / Afternoon + Covid DB per Subject
        foreach ($dsLophp as $item) {
            if (in_array($item->tiet, ['6->7', '6->8', '6->9', '7->8', '7->9', '8->9', '8->10', '9->10'])) {
                $data['dschieu'][] = $item;
            } elseif (!in_array($item->tiet, ['1->2', '1->3', '1->4', '2->3', '2->4', '3->4', '1->5', '3->5', '4->5'])) {
                $data['dssang'][] = $item;
                $data['dschieu'][] = $item; // If neither strictly morning nor afternoon format matches both skipped in initial code? Wait, initial logic split into two arrays.
                // Re-writing exact logic from blade
            }
            // Better exactly match Blade logic for splitting:
        }

        $dssang = [];
        $dschieu = [];

        foreach ($dsLophp as $a) {
            if ('6->7' == $a->tiet || '6->8' == $a->tiet || '6->9' == $a->tiet || '7->8' == $a->tiet || '7->9' == $a->tiet || '8->9' == $a->tiet || '8->10' == $a->tiet || '9->10' == $a->tiet) {
                continue;
            }
            $dssang[] = $a;
        }

        foreach ($dsLophp as $a) {
            if ('1->2' == $a->tiet || '1->3' == $a->tiet || '1->4' == $a->tiet || '2->3' == $a->tiet || '2->4' == $a->tiet || '3->4' == $a->tiet || '1->5' == $a->tiet || '3->5' == $a->tiet || '4->5' == $a->tiet) {
                continue;
            }
            $dschieu[] = $a;
        }

        if (date('H') > 12) {
            $data['dssang'] = $dschieu;
            $data['dschieu'] = $dssang;
        } else {
            $data['dssang'] = $dssang;
            $data['dschieu'] = $dschieu;
        }

        // 5. Calculate Covid Student count (Removed)
        $data['covidSvCountMap'] = [];

        return $data;
    }
}
