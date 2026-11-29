<?php

namespace App\Handler\CTSV;

use App\Handler\BaseHandler;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Service\GiangvienService;
use App\DTO\CTSV\MeetingFilterDTO;

class AdQuanLyHopLopHandler extends BaseHandler
{
    private GiangvienService $giangvienService;

    public function __construct(GiangvienService $giangvienService)
    {
        $this->giangvienService = $giangvienService;
    }

    public function getCurrentAcademicYear()
    {
        $result = DB::table('table_namhoc_hocky')->where('hienhanh', 1)->first();

        return $result ? (array)$result : null;
    }

    public function getTeacherByEmail($email)
    {
        return $this->giangvienService->findByEmail($email);
    }

    public function getAllAcademicYears()
    {
        return DB::table('table_namhoc_hocky')->addSelect(['id', 'nambatdau', 'namketthuc'])->distinct()->get('id');
    }

    public function getAcademicYearById($id, $hocky)
    {
        return DB::table('table_namhoc_hocky')
            ->where('id', $id)
            ->where('hocky', $hocky)
            ->first();
    }

    public function getLopSH($emailPhuTrach = null)
    {
        $khoa = '' === $emailPhuTrach ? null : $emailPhuTrach;

        switch ($khoa) {
            case 3:
                $khoa = 1;
                break;
            case 4:
                $khoa = 3;
                break;
            case 5:
                $khoa = 2;
                break;
        }

        if (null !== $khoa) {
            return DB::table('table_lopsh')->where('khoa_id', $khoa)->get();
        }

        return DB::table('table_lopsh')->get();
    }

    public function getBienBanHopLop($lopshId, $thang, $namhoc, $hocky)
    {
        return DB::table('table_lopsh_hoplop')
            ->where('lopsh', $lopshId)
            ->where('thang', $thang)
            ->where('namhoc', $namhoc)
            ->where('hocky', $hocky)
            ->first();
    }

    public function getBienBanDetails($id)
    {
        return DB::table('table_lopsh_hoplop')
            ->join('table_lopsh', 'table_lopsh_hoplop.lopsh', '=', 'table_lopsh.id')
            ->join('table_namhoc_hocky', function ($join) {
                $join->on('table_lopsh_hoplop.namhoc', '=', 'table_namhoc_hocky.id');
                $join->on('table_lopsh_hoplop.hocky', '=', 'table_namhoc_hocky.hocky');
            })
            ->where('table_lopsh_hoplop.id', '=', $id)
            ->first([
                'table_lopsh_hoplop.id',
                'table_lopsh_hoplop.lopsh',
                'table_lopsh_hoplop.thoigianhop',
                'table_lopsh_hoplop.chuongtrinh',
                'table_lopsh_hoplop.noidung',
                'table_lopsh_hoplop.gopy',
                'table_lopsh_hoplop.gvcn_nhanxet',
                'table_lopsh_hoplop.xacnhan_loptruong',
                'table_lopsh_hoplop.xacnhan_bithu',
                'table_lopsh_hoplop.xacnhan_gvcn',
                'table_lopsh_hoplop.xacnhan_khoa',
                'table_lopsh_hoplop.xacnhan_bgh',
                'table_lopsh_hoplop.xacnhan_ctsv',
                'table_lopsh_hoplop.phanhoi',
                'table_lopsh_hoplop.phanhoi_khoa',
                'table_lopsh_hoplop.phanhoi_truong', // Added these fields as they were used in updates
                'table_lopsh_hoplop.thoigianphanhoi',
                'table_lopsh_hoplop.thoigianduyet',
                'table_lopsh.tenlop',
                'table_namhoc_hocky.nambatdau',
                'table_namhoc_hocky.namketthuc',
                'table_namhoc_hocky.hocky',
                'table_lopsh_hoplop.thang',
                'table_lopsh_hoplop.created_at',
            ]);
    }

    public function getClassOfficers($lopshId)
    {
        $roles = DB::table('table_lopsh_roles')
            ->join('table_sinhvien', 'table_lopsh_roles.sinhvien_id', '=', 'table_sinhvien.id')
            ->where('table_lopsh_roles.lopsh_id', $lopshId)
            ->select('table_lopsh_roles.role_id', 'table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten')
            ->orderBy('table_lopsh_roles.role_id')
            ->get();

        $cansu = [];

        foreach ($roles as $role) {
            $chucvu = match ($role->role_id) {
                1 => 'Lớp trưởng',
                2 => 'Lớp phó',
                3 => 'Bí thư',
                4 => 'Phó bí thư',
                5 => 'UV BCH',
                default => 'Thành viên',
            };

            $cansu[] = (object)[
                'chucvu' => $chucvu,
                'masv' => $role->masv,
                'hodem' => $role->hodem,
                'ten' => $role->ten,
            ];
        }

        return $cansu;
    }

    public function updatePhanHoi($id, $field, $content)
    {
        return DB::table('table_lopsh_hoplop')->where('id', $id)->update([$field => $content]);
    }

    public function toggleApproval($id, $field)
    {
        $record = DB::table('table_lopsh_hoplop')->where('id', $id)->first();

        if (!$record) {
            return false;
        }

        $currentValue = $record->{$field};
        $newValue = $currentValue ? 0 : 1;

        return DB::table('table_lopsh_hoplop')->where('id', $id)->update([
            $field => $newValue,
            'updated_at' => Carbon::now(),
        ]);
    }

    public function getNoiDungDuKien($thang, $namhoc, $hocky)
    {
        return DB::table('table_gvcn_noidungdukien')
            ->where('thang', $thang)
            ->where('namhoc', $namhoc)
            ->where('hocky', $hocky)
            ->first();
    }

    public function createDuKien($data)
    {
        return DB::table('table_gvcn_noidungdukien')->insert($data);
    }

    public function updateDuKien($id, $data)
    {
        return DB::table('table_gvcn_noidungdukien')->where('id', $id)->update($data);
    }

    /**
     * Get Data for List Hop Lop Index
     */
    public function getHopLopIndexData(MeetingFilterDTO $dto)
    {
        $kyhocHienhanh = $this->getCurrentAcademicYear();
        $listKyhoc = $this->getAllAcademicYears();

        $selected = [
            'namhoc' => ($dto->namhoc) ? $dto->namhoc : $kyhocHienhanh['id'],
            'hocky' => ($dto->hocky) ? $dto->hocky : $kyhocHienhanh['hocky'],
            'thang' => ($dto->thang) ? $dto->thang : (int)\Carbon\Carbon::now()->format('m'),
        ];

        $kyhocQuery = $this->getAcademicYearById($selected['namhoc'], $selected['hocky']);
        $kyhocHienhanh = $kyhocQuery;

        $result = CarbonPeriod::create($kyhocHienhanh->batdau, '1 month', $kyhocHienhanh->ketthuc)->toArray();

        $khoaEmail = '' == session()->get('emailphutrach') ? null : session()->get('emailphutrach');
        $lopsh = $this->getLopSH($khoaEmail);

        $arrayMonth = [];
        $thang = (null != $dto->thang) ? $dto->thang : date('m');
        $months = [];
        $thongke = [];

        $i = -1;

        foreach ($result as $dt) {
            $i++;

            if (2 == $kyhocHienhanh->hocky && 0 == $i) {
                continue;
            }
            array_push($months, $dt->format('m'));
        }

        $arrayBienBan = [];

        foreach ($lopsh as $key => $lopItem) {
            $data = $this->getBienBanHopLop($lopItem->id, $selected['thang'], $selected['namhoc'], $selected['hocky']);
            $arrayBienBan[$lopItem->tenlop] = $data;
        }

        $thongke = [
            'danop' => 0,
            'chuanop' => 0,
        ];

        foreach ($arrayBienBan as $item) {
            if (null != $item) {
                $thongke['danop']++;
            } else {
                $thongke['chuanop']++;
            }
        }

        array_push($arrayMonth, (object)[
            'thang' => $thang,
            'thang_text' => Carbon::create()->month((int)$thang)->format('M'),
            'bienban' => $arrayBienBan,
        ]);

        // Pre-load data for Blade template (moved from ListBienBan.blade.php)
        // Collect all hoplop IDs and lop names from bienban
        $hoplopIds = [];
        $lopshIds = [];
        $lopNames = [];

        foreach ($arrayBienBan as $lopName => $bienban) {
            $lopNames[] = $lopName;

            if (null !== $bienban) {
                $hoplopIds[] = $bienban->id;
                $lopshIds[] = $bienban->lopsh;
            }
        }

        // 1. Attendance counts per hoplop_id (absent students)
        $attendanceCounts = [];

        if (!empty($hoplopIds)) {
            $rows = DB::select(
                'SELECT hoplop_id, COUNT(*) as cnt FROM table_lopsh_diemdanh WHERE hoplop_id IN (' . implode(',', array_fill(0, count($hoplopIds), '?')) . ') GROUP BY hoplop_id',
                $hoplopIds
            );

            foreach ($rows as $row) {
                $attendanceCounts[$row->hoplop_id] = $row->cnt;
            }
        }

        // 2. Attendance details per hoplop_id (for student info table)
        $attendanceDetails = [];

        if (!empty($hoplopIds)) {
            $rows = DB::select(
                'SELECT a.*, b.hodem, b.ten, b.masv, c.tenlop FROM table_lopsh_diemdanh AS a, table_sinhvien AS b, table_lopsh AS c WHERE a.masv = b.masv AND b.lopsh_id = c.id AND a.hoplop_id IN (' . implode(',', array_fill(0, count($hoplopIds), '?')) . ')',
                $hoplopIds
            );

            foreach ($rows as $row) {
                $attendanceDetails[$row->hoplop_id][] = $row;
            }
        }

        // 3. Teacher info per class name (GVCN)
        $classTeachers = [];

        if (!empty($lopNames)) {
            $placeholders = implode(',', array_fill(0, count($lopNames), '?'));
            $rows = DB::select(
                "SELECT a.tenlop, b.hodem, b.ten, b.phone FROM table_lopsh AS a, table_giangvien AS b WHERE a.gv_id = b.id AND a.tenlop IN ({$placeholders})",
                $lopNames
            );

            foreach ($rows as $row) {
                $classTeachers[$row->tenlop] = $row;
            }
        }

        // 4. Student counts per lopsh_id (excluding graduated students)
        $studentCounts = [];

        if (!empty($lopshIds)) {
            $rows = DB::select(
                'SELECT lopsh_id, COUNT(*) as cnt FROM table_sinhvien WHERE lopsh_id IN (' . implode(',', array_fill(0, count($lopshIds), '?')) . ') AND masv NOT IN(SELECT masv FROM table_hocvu_ketqua) GROUP BY lopsh_id',
                $lopshIds
            );

            foreach ($rows as $row) {
                $studentCounts[$row->lopsh_id] = $row->cnt;
            }
        }

        return [
            'arrayMonth' => $arrayMonth,
            'kyhoc_hienhanh' => $kyhocHienhanh,
            'months' => $months,
            'thongke' => $thongke,
            'list_kyhoc' => $listKyhoc,
            'selected' => $selected,
            'attendanceCounts' => $attendanceCounts,
            'attendanceDetails' => $attendanceDetails,
            'classTeachers' => $classTeachers,
            'studentCounts' => $studentCounts,
        ];
    }

    /**
     * Get Data for List Phan Hoi Index
     */
    public function getPhanHoiIndexData(MeetingFilterDTO $dto)
    {
        $kyhocHienhanh = $this->getCurrentAcademicYear();
        $listKyhoc = $this->getAllAcademicYears();

        $selected = [
            'namhoc' => ($dto->namhoc) ? $dto->namhoc : $kyhocHienhanh['id'],
            'hocky' => ($dto->hocky) ? $dto->hocky : $kyhocHienhanh['hocky'],
            'thang' => ($dto->thang) ? $dto->thang : (int)Carbon::now()->format('m'),
        ];

        $kyhocQuery = $this->getAcademicYearById($selected['namhoc'], $selected['hocky']);
        $kyhocHienhanh = $kyhocQuery;

        $result = CarbonPeriod::create($kyhocHienhanh->batdau, '1 month', $kyhocHienhanh->ketthuc)->toArray();

        $khoaEmail = '' == session()->get('emailphutrach') ? null : session()->get('emailphutrach');
        $lopsh = $this->getLopSH($khoaEmail);

        $arrayMonth = [];
        $thang = (null != $dto->thang) ? $dto->thang : date('m');
        $months = [];
        $thongke = [];

        $i = -1;

        foreach ($result as $dt) {
            $i++;

            if (2 == $kyhocHienhanh->hocky && 0 == $i) {
                continue;
            }
            array_push($months, $dt->format('m'));
        }

        $arrayBienBan = [];

        foreach ($lopsh as $key => $lopItem) {
            $data = $this->getBienBanHopLop($lopItem->id, $selected['thang'], $selected['namhoc'], $selected['hocky']);

            if ($data) {
                if ($data->gopy) {
                    $arrayBienBan[$lopItem->tenlop] = $data;
                }
            }
        }

        $thongke = [
            'danop' => 0,
            'chuanop' => 0,
            'tongso' => count($arrayBienBan),
        ];

        foreach ($arrayBienBan as $item) {
            if (null != $item) {
                $thongke['danop']++;
            } else {
                $thongke['chuanop']++;
            }
        }

        array_push($arrayMonth, (object)[
            'thang' => $thang,
            'thang_text' => Carbon::create()->month((int)$thang)->format('M'),
            'bienban' => $arrayBienBan,
        ]);

        return [
            'arrayMonth' => $arrayMonth,
            'kyhoc_hienhanh' => $kyhocHienhanh,
            'months' => $months,
            'thongke' => $thongke,
            'list_kyhoc' => $listKyhoc,
            'selected' => $selected,
        ];
    }

    /**
     * Get Data for Noi Dung De Xuat Index
     */
    public function getDeXuatIndexData(MeetingFilterDTO $dto)
    {
        $kyhocHienhanh = $this->getCurrentAcademicYear();
        $listKyhoc = $this->getAllAcademicYears();

        $selected = [
            'namhoc' => ($dto->namhoc) ? $dto->namhoc : $kyhocHienhanh['id'],
            'hocky' => ($dto->hocky) ? $dto->hocky : $kyhocHienhanh['hocky'],
            'thang' => ($dto->thang) ? $dto->thang : (int)Carbon::now()->format('m'),
        ];

        $kyhocQuery = $this->getAcademicYearById($selected['namhoc'], $selected['hocky']);
        $kyhocHienhanh = $kyhocQuery;

        $result = CarbonPeriod::create($kyhocHienhanh->batdau, '1 month', $kyhocHienhanh->ketthuc)->toArray();

        $khoaEmail = '' == session()->get('emailphutrach') ? null : session()->get('emailphutrach');
        $lopsh = $this->getLopSH($khoaEmail);

        $arrayMonth = [];
        $thang = (null != $dto->thang) ? $dto->thang : date('m');
        $months = [];

        $i = -1;

        foreach ($result as $dt) {
            $i++;

            if (2 == $kyhocHienhanh->hocky && 0 == $i) {
                continue;
            }
            array_push($months, $dt->format('m'));
        }

        $noidung = $this->getNoiDungDuKien($selected['thang'], $selected['namhoc'], $selected['hocky']);

        array_push($arrayMonth, (object)[
            'thang' => $thang,
            'thang_text' => Carbon::create()->month((int)$thang)->format('M'),
            'bienban' => $noidung,
        ]);

        return [
            'kyhoc_hienhanh' => $kyhocHienhanh,
            'noidung' => $noidung,
            'months' => $months,
            'list_kyhoc' => $listKyhoc,
            'selected' => $selected,
        ];
    }
}
