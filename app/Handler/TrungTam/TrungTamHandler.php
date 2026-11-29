<?php

namespace App\Handler\TrungTam;


use App\Helpers\CacheHelper;
use App\Entity\Lophocphan;
use App\Entity\Namhoc;
use App\Entity\DoanHoidong;
use Illuminate\Support\Facades\DB;
use App\DTO\TrungTam\ScheduleQueryDTO;

class TrungTamHandler
{
    /**
     * Get GDTC course IDs
     *
     * @return array
     */
    public function getGdtcCourseIds()
    {
        $gdtc = DB::table('table_hocphan_loai')
            ->select('values')
            ->where('type', '2')
            ->first();

        return $gdtc ? explode(',', $gdtc->values) : [];
    }

    /**
     * Get classes for a specific day.
     *
     * @param ScheduleQueryDTO $dto
     *
     * @return \Illuminate\Support\Collection
     */
    public function getClassesByDay(ScheduleQueryDTO $dto)
    {
        return Lophocphan::query()->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.hocky', $dto->hocky)
            ->where('table_lophocphan.namhoc', $dto->namhocId)
            ->where('table_lophocphan.thu', $dto->day)
            ->whereNotIn('table_lophocphan.id_hocphan', $dto->excludeCourseIds)
            ->whereNotIn('table_lophocphan.id_hocphan', [33, 18, 8, 63, 50])
            ->orderBy('tiet')
            ->select('table_lophocphan.id_elearning', 'table_lophocphan.id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten', 'id_gv')
            ->get();
    }

    /**
     * Get makeup classes for a specific date.
     *
     * @param ScheduleQueryDTO $dto
     *
     * @return array
     */
    public function getMakeupClasses(ScheduleQueryDTO $dto)
    {
        // Eloquent query equivalent to the raw SQL
        return Lophocphan::query()->from('table_lophocphan as a')
            ->join('table_daybu as b', 'a.id', '=', 'b.id_lhp')
            ->join('table_giangvien as c', 'a.id_gv', '=', 'c.id')
            ->join('table_phong as d', 'd.id', '=', 'b.phong')
            ->where('a.namhoc', $dto->namhocId)
            ->where('a.hocky', $dto->hocky)
            ->where('b.huy', 0)
            ->whereDate('b.ngaybaobu', $dto->date)
            ->orderBy('b.ngaybaobu', 'DESC')
            ->distinct()
            ->select([
                'a.tenlop',
                'b.id as bid',
                'a.id',
                'c.chucdanh',
                'c.hodem',
                'a.phong as tenphong',
                'a.tiet',
                'c.ten',
                'b.ngaybaobu',
                DB::raw('DATE(b.ngaybaobu) as ngay'),
                'a.id_gv',
                'd.tenphong',
                'b.tiet',
                'a.tuan',
                'a.thu',
            ])
            ->get()
            ->toArray();
    }

    /**
     * Get committee schedules for a specific date.
     *
     * @param ScheduleQueryDTO $dto
     *
     * @return array
     */
    public function getCommitteeSchedules(ScheduleQueryDTO $dto)
    {
        return DoanHoidong::query()->from('table_doan_hoidong as a')
            ->join('table_doan_dot as b', 'a.dot_id', '=', 'b.id')
            ->join('table_phong as c', 'a.phong_id', '=', 'c.id')
            ->join('table_giangvien as d', 'd.id', '=', 'a.thanhvien1')
            ->join('table_giangvien as e', 'e.id', '=', 'a.thanhvien2')
            ->where('b.namhoc', $dto->namhocId)
            ->where('b.hocky', $dto->hocky)
            ->whereDate('a.ngaybatdau', $dto->date)
            ->distinct()
            ->select([
                'c.tenphong as phong',
                'a.ten',
                'a.id',
                'b.ten as bten',
                DB::raw("CONCAT(d.chucdanh, ' ', d.hodem, ' ', d.ten) as tenthanhvien1"),
                DB::raw("CONCAT(e.chucdanh, ' ', e.hodem, ' ', e.ten) as tenthanhvien2"),
                'a.ngaybatdau',
                'a.giovaosang',
                'a.tiet',
            ])
            ->get()
            ->toArray();
    }

    /**
     * Get attendance records for a date
     *
     * @param string $date
     * @return \Illuminate\Support\Collection
     */
    public function getAttendanceByDate($date)
    {
        return Lophocphan::query()->join('table_diemdanh', 'table_diemdanh.idlop', '=', 'table_lophocphan.id')
            ->whereDate('table_diemdanh.ngaynghi', $date)
            ->groupBy('table_lophocphan.id')
            ->select('table_lophocphan.id')
            ->get();
    }

    /**
     * Get complete attendance records for a date
     *
     * @param string $date
     * @return \Illuminate\Support\Collection
     */
    public function getCompleteAttendanceByDate($date)
    {
        return Lophocphan::query()->join('table_diemdanh', 'table_diemdanh.idlop', '=', 'table_lophocphan.id')
            ->whereDate('table_diemdanh.ngaynghi', $date)
            ->where('table_diemdanh.trangthai', '1')
            ->groupBy('table_lophocphan.id')
            ->select('table_lophocphan.id')
            ->get();
    }

    /**
     * Get schedule for room view.
     *
     * @param ScheduleQueryDTO $dto
     *
     * @return \Illuminate\Support\Collection
     */
    public function getScheduleForRoomView(ScheduleQueryDTO $dto)
    {
        $query = Lophocphan::query()->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->leftJoin('table_giangvien as second', 'second.id', '=', 'table_lophocphan.id_gv2')
            ->where('table_lophocphan.hocky', $dto->hocky)
            ->where('table_lophocphan.namhoc', $dto->namhocId);

        if (!empty($dto->filters['giangvien'])) {
            $temp = explode(' ', $dto->filters['giangvien']);

            if (count($temp) > 1) {
                $query->where('table_giangvien.ten', 'LIKE', "%{$temp[count($temp) - 1]}%");
            } else {
                $query->where(function ($q) use ($dto) {
                    $q->where('table_giangvien.ten', 'LIKE', "%{$dto->filters['giangvien']}%")
                        ->orWhere('table_giangvien.hodem', 'LIKE', "%{$dto->filters['giangvien']}%");
                });
            }
        }

        if (!empty($dto->filters['khoa'])) {
            $query->where('table_giangvien.phongban_id', $dto->filters['khoa']);
        }

        return $query->select(
            'table_lophocphan.id',
            'table_lophocphan.id_gv',
            'table_lophocphan.id_hocphan as hocphan_id',
            'table_lophocphan.lhp_id',
            'tenlop',
            'tuan',
            'phong',
            'thu',
            'tiet',
            'soluong',
            'table_giangvien.chucdanh',
            'table_giangvien.hodem',
            'table_giangvien.ten'
        )->get();
    }

    /**
     * Get inactive semester for selection
     */
    public function getNamhocInactive()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->get();
    }

    /**
     * Get current semester
     */
    public function getNamhocHienhanh()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'batdaunamhoc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();
    }

    /**
     * Pre-load data for dashboard tkb.blade.php
     */
    public function getDashboardPreloadedData($namhocId, $hocky, $tuanhientai, $datenow, $dsLophp)
    {
        $option = json_decode(CacheHelper::getRaw('config/option.json'));
        // COVID Info (Removed)
        $covids_array = [];
        $gvcovids_array = [];

        $baonghi = DB::select('SELECT DISTINCT(a.tenlop), b.id AS bid, b.lydo, a.id, c.chucdanh, c.hodem, c.ten, a.phong, a.tiet, b.ngaybaonghi FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaonghi) = ? ORDER BY b.ngaybaonghi DESC', [$namhocId, $hocky, $datenow]);
        $baobu = DB::select('SELECT DISTINCT(a.tenlop), a.id, c.chucdanh, c.hodem, c.ten, a.phong, a.tiet, b.ngaybaobu, d.tenphong, b.tiet FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaobu) = ? ORDER BY ngaybaobu DESC', [$namhocId, $hocky, $datenow]);

        if (2 == $hocky && $tuanhientai <= 28) {
            $baonghi2 = DB::select('SELECT DISTINCT(a.tenlop), a.id, b.id AS bid, b.lydo, c.chucdanh, c.hodem, c.ten, a.phong, a.tiet, b.ngaybaonghi FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaonghi) = ? ORDER BY b.ngaybaonghi DESC', [$namhocId, 1, $datenow]);
            $baonghi = array_merge($baonghi2, $baonghi);

            $baobu2 = DB::select('SELECT DISTINCT(a.tenlop), b.id AS bid, b.thoidiembaobu, a.id, c.chucdanh, c.hodem, c.ten, a.phong, a.tiet, b.ngaybaobu, d.tenphong, b.tiet FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ? AND DATE(b.ngaybaobu) = ? ORDER BY ngaybaobu DESC', [$namhocId, 1, $datenow]);
            $baobu = array_merge($baobu2, $baobu);
        }

        $dsthi = DB::select('SELECT a.*, b.soTC, b.tenhocphan, c.tenhinhthuc FROM table_lichthi AS a, table_hocphan AS b, table_lichthi_hinhthuc AS c WHERE a.id_hocphan = b.id AND a.id_hinhthuc = c.id AND a.namhoc = ? AND a.hocky = ? AND date(a.ngaythi) = ?', [$namhocId, $hocky, $datenow]);

        $dsthi_chitiet_map = [];

        if (!empty($dsthi)) {
            $lichthiIds = array_column($dsthi, 'id');

            if (!empty($lichthiIds)) {
                $placeholders = implode(',', array_fill(0, count($lichthiIds), '?'));
                $dsData = DB::select("SELECT a.suat AS suatthi, a.id AS aid, a.*, b.*, c.* FROM table_lichthi_chitiet AS a, table_lichthi AS b, table_phong AS c WHERE a.lichthi_id = b.id AND a.phong_id = c.id AND b.id IN ($placeholders)", $lichthiIds);

                foreach ($dsData as $row) {
                    $dsthi_chitiet_map[$row->lichthi_id][] = $row;
                }
            }
        }

        // Pre-load COVID counts (Removed)
        $sv_covid_count_map = [];

        return compact('covids_array', 'gvcovids_array', 'baonghi', 'baobu', 'dsthi', 'dsthi_chitiet_map', 'sv_covid_count_map');
    }
}
