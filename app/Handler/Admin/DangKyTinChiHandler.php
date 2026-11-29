<?php

namespace App\Handler\Admin;

use App\Service\Admin\CourseRegistrationService;
use App\Service\Admin\RegistrationValidationService;
use App\Service\Admin\ScheduleService;
use App\DTO\Admin\CourseRegistration\CourseConfirmationDTO;
use App\DTO\Admin\CourseRegistration\ScheduleQueryDTO;
use App\Entity\Namhoc;
use App\Entity\Lopsinhhoat;
use App\Entity\User;
use App\Service\SinhvienService;
use App\Service\GiangvienService;
use App\Traits\HasAuditTrail;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\DTO\Admin\CourseRegistration\RegistrationLoadDTO;
use App\DTO\Admin\CourseRegistration\RegistrationSearchDTO;
use App\DTO\Admin\CourseRegistration\RegistrationPeriodDTO;
use App\Helpers\CacheHelper;

class DangKyTinChiHandler
{
    use HasAuditTrail;

    private $courseRegistrationService;

    private $registrationValidationService;
    private $scheduleService;
    private SinhvienService $sinhvienService;
    private GiangvienService $giangvienService;
    private CacheHandler $cacheHandler;

    public function __construct(
        CourseRegistrationService $courseRegistrationService,
        RegistrationValidationService $registrationValidationService,
        ScheduleService $scheduleService,
        SinhvienService $sinhvienService,
        GiangvienService $giangvienService,
        CacheHandler $cacheHandler
    ) {
        $this->courseRegistrationService = $courseRegistrationService;
        $this->registrationValidationService = $registrationValidationService;
        $this->scheduleService = $scheduleService;
        $this->sinhvienService = $sinhvienService;
        $this->giangvienService = $giangvienService;
        $this->cacheHandler = $cacheHandler;
    }

    public function getNamHocHienHanh()
    {
        $nh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        return $nh ? $nh->toArray() : null;
    }

    public function getAllNamHoc()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->get()->toArray();
    }

    // --- Reporting (Khoi Luong) ---

    public function getKhoiLuongTongData(RegistrationLoadDTO $dto)
    {
        $context = $this->getNamHocHienHanh();
        $nhHienhanh = (object)[
            'id' => $dto->academicYearId ?? $context['id'],
            'hocky' => $dto->semester ?? $context['hocky'],
            'nambatdau' => $context['nambatdau'] ?? null,
            'namketthuc' => $context['namketthuc'] ?? null,
        ];

        $readJson = fn ($file) => CacheHelper::exists($file)
            ? (CacheHelper::getList($file))
            : [];

        // Combine logic (simplified from controller)
        $ds1 = $readJson('khoiluong/tong_hk' . ($nhHienhanh->hocky ?? null) . '_' . ($nhHienhanh->id ?? null) . '_lan1.json');
        $ds2 = $readJson('khoiluong/tong_hk' . ($nhHienhanh->hocky ?? null) . '_' . ($nhHienhanh->id ?? null) . '_lan2.json');
        $dstc = $readJson('khoiluong/tong_hk' . ($nhHienhanh->hocky ?? null) . '_' . ($nhHienhanh->id ?? null) . '_gdtc.json');
        $tadb = $readJson('khoiluong/tong_hk' . ($nhHienhanh->hocky ?? null) . '_' . ($nhHienhanh->id ?? null) . '_tadb.json');

        $dssv = [];
        $dsma = [];

        $processAcc = function ($source) use (&$dssv, &$dsma) {
            foreach ($source as $ds) {
                if (!in_array($ds->masv, $dsma)) {
                    $dsma[] = trim($ds->masv);
                    $dssv[] = [
                        trim($ds->masv),
                        $ds->ten,
                        $ds->lopsinhhoat,
                        $ds->tennganh,
                    ];
                }
            }
        };

        $processAcc($ds1);
        $processAcc($ds2);
        $processAcc($dstc);
        $processAcc($tadb);

        return compact('dssv', 'ds1', 'ds2', 'dstc', 'tadb', 'nhHienhanh');
    }

    public function getKhoiLuongTong2Data(RegistrationLoadDTO $dto)
    {
        $context = $this->getNamHocHienHanh();
        $nhHienhanh = (object)[
            'id' => $dto->academicYearId ?? $context['id'],
            'hocky' => $dto->semester ?? $context['hocky'],
        ];

        $ds1 = json_decode(CacheHelper::getRaw('khoiluong/tong_hk' . ($nhHienhanh->hocky ?? null) . '_' . ($nhHienhanh->id ?? null) . '_lan1_2.json')) ?? [];
        $dstc = json_decode(CacheHelper::getRaw('khoiluong/tong_hk' . ($nhHienhanh->hocky ?? null) . '_' . ($nhHienhanh->id ?? null) . '_gdtc_2.json')) ?? [];

        $dssv = [];
        $dsma = [];

        $processAcc = function ($source) use (&$dssv, &$dsma) {
            foreach ($source as $ds) {
                if (!in_array($ds->masv, $dsma)) {
                    $dsma[] = trim($ds->masv);
                    $dssv[] = [trim($ds->masv), $ds->ten, $ds->lopsinhhoat, $ds->tennganh];
                }
            }
        };
        $processAcc($ds1);
        $processAcc($dstc);

        return compact('dssv', 'ds1', 'dstc', 'nhHienhanh');
    }

    public function getKhoiLuongChungData(RegistrationLoadDTO $dto, $ver = 1)
    {
        $context = $this->getNamHocHienHanh();
        $nhHienhanh = [
            'id' => $dto->academicYearId ?? $context['id'],
            'hocky' => $dto->semester ?? $context['hocky'],
        ];

        $suffix = 2 == $ver ? '_2' : '';

        $file = 'khoiluong/tong_hk' . ($nhHienhanh['hocky'] ?? null) . '_' . ($nhHienhanh['id'] ?? null) . '_chung' . $suffix . '.json';
        $filename = storage_path('/app/public/' . $file);
        $time = file_exists($filename) ? date('F d Y H:i:s.', filemtime($filename)) : '';
        $ds = file_exists($filename) ? (json_decode(file_get_contents($filename)) ?? []) : [];

        return compact('time', 'ds', 'nhHienhanh');
    }

    // --- DKKL (Dang Ky Khoi Luong) ---

    public function getDKKLData(RegistrationLoadDTO $dto)
    {
        $context = $this->getNamHocHienHanh();
        $nhHienhanh = (object)[
            'id' => $dto->academicYearId ?? $context['id'],
            'hocky' => $dto->semester ?? $context['hocky'],
        ];

        $file = 'dangkykhoiluong/tong_hk' . ($nhHienhanh->hocky ?? null) . '_' . ($nhHienhanh->id ?? null) . '.json';
        $ds = CacheHelper::get($file);
        $filename = storage_path('/app/public/' . $file);
        $time = file_exists($filename) ? date('F d Y H:i:s.', filemtime($filename)) : '';

        return compact('time', 'ds', 'nhHienhanh');
    }

    public function getDKKLTheoLopData(RegistrationLoadDTO $dto)
    {
        $context = $this->getNamHocHienHanh();
        $nhHienhanh = (object)[
            'id' => $dto->academicYearId ?? $context['id'],
            'hocky' => $dto->semester ?? $context['hocky'],
        ];

        $file = 'dangkykhoiluong/tong_hk' . ($nhHienhanh->hocky ?? null) . '_' . ($nhHienhanh->id ?? null) . '_lop.json';
        $ds = CacheHelper::get($file);
        $filename = storage_path('/app/public/' . $file);
        $time = file_exists($filename) ? date('F d Y H:i:s.', filemtime($filename)) : '';

        return compact('time', 'ds', 'nhHienhanh');
    }

    public function getStudentRegistrationWithSchedule($masv)
    {
        if (!$masv) {
            return null;
        }

        $nhHienhanh = (object)$this->getNamHocHienHanh();

        // Use Service DTO - Fix: pass arguments individually, not as array
        $dto = new CourseConfirmationDTO(
            $masv,
            ($nhHienhanh->id ?? null),
            ($nhHienhanh->hocky ?? null)
        );

        return $this->courseRegistrationService->getStudentRegistrationConfirmation($dto);
    }

    public function exemptTuition($masv)
    {
        if (!$masv) {
            return;
        }
        $nhHienhanh = $this->getNamHocHienHanh();
        DB::update('UPDATE table_svlophocphan SET trangthai = 0  WHERE namhoc = ? AND hocky= ? AND masv = ? AND lanhoc = 1', [($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), $masv]);
        $this->trail('exemptTuition', ['masv' => $masv, 'namhoc' => $nhHienhanh->id ?? null, 'hocky' => $nhHienhanh->hocky ?? null]);
    }

    public function updateRegistrationStatus($masv, $status)
    {
        if (!$masv) {
            return;
        }
        $nhHienhanh = $this->getNamHocHienHanh();
        DB::update('UPDATE table_svlophocphan SET trangthai = ? WHERE namhoc = ? AND hocky= ? AND masv = ?', [$status, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), $masv]);
        $this->trail('updateRegistrationStatus', ['masv' => $masv, 'status' => $status]);
    }

    public function deleteRegistration($id)
    {
        if (!$id) {
            return;
        }
        $nhHienhanh = $this->getNamHocHienHanh();
        DB::update('DELETE FROM table_svlophocphan WHERE namhoc = ? AND hocky= ? AND id = ?', [($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), $id]);
        $this->trail('deleteRegistration', ['id' => $id]);
    }

    public function confirmRegistrationList($arrIds)
    {
        foreach ($arrIds as $id) {
            if (empty($id)) {
                continue;
            }
            DB::update('update table_svlophocphan SET trangthai = 1 WHERE id=?', [$id]);
        }
        $this->trail('confirmRegistrationList', ['ids' => $arrIds, 'count' => count($arrIds)]);
    }

    // --- Registration Periods (Dot DKTC) ---

    public function getDotDKTCDetail($id)
    {
        return DB::select('SELECT * FROM table_dangkytinchi_dot_nganh WHERE id = ?', [$id])[0] ?? null;
    }

    public function updateDotDKTC($id, RegistrationPeriodDTO $dto)
    {
        DB::table('table_dangkytinchi_dot_nganh')->where('id', $id)->update($dto->toArray());
        $this->trail('updateDotDKTC', ['id' => $id]);
    }

    // --- Search & Listing ---

    public function findStudentsNotRegistered(RegistrationSearchDTO $dto)
    {
        $lopsh = Lopsinhhoat::query()->select('id', 'tenlop')->orderBy('tenlop')->get();
        $hocphan = DB::table('table_hocphan')->select('id', 'tenhocphan')->orderBy('tenhocphan')->get();

        $selectedKhoa = $dto->khoaIds;
        $selectedHocphan = $dto->hocphanId;

        $dssinhvien = [];

        if (!empty($selectedKhoa) && !empty($selectedHocphan)) {
            $bonus = implode(',', array_map('intval', $selectedKhoa));

            // Exclude sv hoc vu
            $hocvu = DB::select('SELECT * FROM table_hocvu_ketqua WHERE checked = 1');
            $bonusHv = '';

            if (count($hocvu) > 0) {
                $hocvuMasvs = array_map(function ($k) {
                    return "'" . $k->masv . "'";
                }, $hocvu);
                $bonusHv = implode(',', $hocvuMasvs);
            }

            $sql = 'SELECT a.*, b.tenlop FROM table_sinhvien a LEFT JOIN table_lopsh b ON a.lopsh_id = b.id WHERE a.lopsh_id IN (' . $bonus . ')';

            if ('' !== $bonusHv) {
                $sql .= ' AND a.masv NOT IN (' . $bonusHv . ')';
            }
            $allSinhvien = DB::select($sql);
            $hocphanId = intval($selectedHocphan);

            foreach ($allSinhvien as $sv) {
                // Using exists for performance
                $exists = DB::table('table_svlophocphan')
                    ->where('masv', $sv->masv)
                    ->where('hocphan_id', $hocphanId)
                    ->exists();

                if (!$exists) {
                    $dssinhvien[] = $sv;
                }
            }
        }

        return compact('lopsh', 'hocphan', 'dssinhvien', 'selectedKhoa', 'selectedHocphan');
    }

    // --- Statistics ---

    public function getLichSuDangKy($id)
    {
        $sql = 'SELECT b.idlop, c.soluong, a.email, b.idlop as svlophpid, a.masv, a.hodem, a.ten, c.tenlop, d.tenlop as lopsinhhoat, b.thoigiandk, b.lanhoc FROM table_sinhvien AS a, table_svlophocphan AS b, table_lophocphan AS c , table_lopsh AS d WHERE a.masv = b.masv AND a.lopsh_id = d.id AND b.idlop = c.id AND b.idlop = ? ORDER BY b.thoigiandk ';

        return DB::select($sql, [$id]);
    }

    public function getThongKeDangKyThieu(RegistrationLoadDTO $dto)
    {
        $namhoc = Namhoc::query()->select('id', 'hocky', 'nambatdau', 'namketthuc')->where('hienhanh', 1)->first();
        $nhId = $dto->academicYearId ?? $namhoc->id;
        $nhHk = $dto->semester ?? $namhoc->hocky;

        $dssvlsh = DB::table('table_sinhvien')
            ->groupBy('table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten')
            ->orderByRaw('table_sinhvien.ten ASC, table_sinhvien.hodem ASC, table_sinhvien.masv ASC')
            ->select('table_sinhvien.id', 'table_sinhvien.masv', 'table_sinhvien.email', 'table_sinhvien.hodem', 'table_sinhvien.ten')
            ->get();

        $dsdkkhoiluong = DB::select('SELECT SUM(d.soTC) AS sotc, a.* FROM table_svlophocphan AS a, table_sinhvien AS b, table_lopsh AS c, table_hocphan AS d, table_lophocphan AS e
		WHERE a.namhoc=? AND a.hocky=? AND a.masv = b.masv AND b.lopsh_id = c.id AND d.id = a.hocphan_id  AND e.lhp_id is null AND a.idlop = e.id 
		GROUP BY a.masv 
		HAVING a.trangthai <> 2 AND sotc < 14', [$nhId, $nhHk]);

        return compact('dssvlsh', 'dsdkkhoiluong');
    }

    // --- Schedule ---

    public function getStudentSchedule($masv)
    {
        $nhHienhanh = (object)$this->getNamHocHienHanh();
        $dto = new ScheduleQueryDTO(
            $masv,
            ($nhHienhanh->id ?? null),
            ($nhHienhanh->hocky ?? null)
        );

        // Using schedule service
        $data = $this->scheduleService->getStudentSchedule($dto);

        // Transform if needed to match view requirements exactly or return raw
        return $data['schedule'];
    }

    public function getFullScheduleCalculated($masv, $tuan = null)
    {
        $nhHienhanh = (object)$this->getNamHocHienHanh();
        $dto = new ScheduleQueryDTO(
            $masv,
            ($nhHienhanh->id ?? null),
            ($nhHienhanh->hocky ?? null)
        );

        // Basic schedule
        $lophocphan = $this->scheduleService->getFullSchedule($dto)['schedule']; // Collection/Array
        // Service returns array, transform to objects if needed or use as is
        // The service returns array from toArray(). logic below expects objects?
        // DB::table returns objects. Service toArray returns arrays.
        // We might need to cast to object for compatibility or rewrite logic.
        $lophocphan = array_map(function ($item) {
            return (object)$item;
        }, $lophocphan);

        // NGHI & BU logic
        $nhHienhanh2 = \App\Helpers\NamHocHelper::getPreferredNamHoc();
        $ngaybatdau2 = strtotime($nhHienhanh2->batdaunamhoc);

        $tuanhientai = \App\Helpers\NamHocHelper::getCurrentWeek(
            isset($tuan) ? (int)$tuan : null
        );
        $tuanhientai2 = $tuanhientai;

        $ngaythu2 = gmdate('Y-m-d', $ngaybatdau2 + ($tuanhientai - 1) * 7 * 24 * 60 * 60 + 7 * 60 * 60);
        $ngaythu7 = gmdate('Y-m-d', $ngaybatdau2 + ($tuanhientai - 1) * 7 * 24 * 60 * 60 + 7 * 24 * 60 * 60 + 7 * 60 * 60);

        $baonghi2 = DB::select('SELECT DISTINCT(a.tenlop), a.id, c.chucdanh, c.hodem, c.ten, a.phong AS tenphong, a.tiet, b.ngaybaonghi FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ? AND DATE(b.ngaybaonghi) >= ? AND DATE(b.ngaybaonghi) < ? ORDER BY b.ngaybaonghi DESC', [($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), $ngaythu2, $ngaythu7]);

        $baonghi = [];
        $baobu = [];

        foreach ($baonghi2 as $b) {
            foreach ($lophocphan as $l) {
                if ($b->id == $l->lop_id) { // Service returns lop_id
                    $baonghi[] = $b;
                    // Modify tenlop for display
                    $l->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> NGHỈ HỌC <br/>" . $l->tenlop;
                }
            }
        }

        $baobu2 = DB::select('SELECT DISTINCT(a.tenlop), b.id AS bid, a.id, c.chucdanh, c.hodem, a.phong AS tenphong, d.loaiphong, a.tiet AS atiet, c.ten, b.ngaybaobu, DATE(b.ngaybaobu) AS ngay, d.tenphong, b.tiet, a.tuan, a.thu FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaobu) >= ? AND DATE(b.ngaybaobu) < ? ORDER BY ngaybaobu DESC', [($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), $ngaythu2, $ngaythu7]);

        $arrayId = [];

        foreach ($baobu2 as $b) {
            foreach ($lophocphan as $l) {
                if ($b->id == $l->lop_id) {
                    $dayofweek = date('w', strtotime($b->ngaybaobu));
                    $thu = '';

                    switch ($dayofweek) {
                        case 0:
                            $thu = 'CN';
                            break;
                        case 1:
                            $thu = 'Hai';
                            break;
                        case 2:
                            $thu = 'Ba';
                            break;
                        case 3:
                            $thu = 'Tư';
                            break;
                        case 4:
                            $thu = 'Năm';
                            break;
                        case 5:
                            $thu = 'Sáu';
                            break;
                        case 6:
                            $thu = 'Bảy';
                            break;
                    }
                    $b->thu = $thu;
                    $b->tuan = $tuanhientai2;
                    $b->phong = $b->tenphong;
                    $b->loaiphong = $b->tenphong;
                    $b->tiet = str_replace('-', '->', $b->tiet);
                    $b->tiet = str_replace('->>', '->', $b->tiet);

                    if (!in_array($b->bid, $arrayId)) {
                        $arrayId[] = $b->bid;
                        $b->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> HỌC BÙ <br/>" . $b->tenlop;
                        $baobu[] = $b;
                        $lophocphan[] = $b;
                    }
                }
            }
        }

        return compact('lophocphan', 'baonghi', 'baobu', 'nhHienhanh');
    }

    public function getCrossEnrollmentData($namhoc, $hocky)
    {
        // Use Service
        // Service: getCrossEnrollmentStatistics($academicYearId, $semester)
        // Returns: data (all rows), statistics

        // Controller logic (lines 1100-1105) does GROUP BY masv and returns counts.
        // "SELECT COUNT(a.masv) AS count... GROUP BY a.masv"
        // To emulate this using Service data (which is flat list):

        $serviceData = $this->scheduleService->getCrossEnrollmentStatistics($namhoc, $hocky);
        $rows = $serviceData['data']; // Collection of objects

        // Group by masv
        $grouped = [];

        foreach ($rows as $row) {
            $key = $row->masv;

            if (!isset($grouped[$key])) {
                $grouped[$key] = $row;
                $grouped[$key]->count = 0;
            }
            $grouped[$key]->count++;
        }

        return array_values($grouped);
    }

    public function getDetailedStudentSchedule($masv)
    {
        $nhHienhanh = $this->getNamHocHienHanh();

        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->leftJoin('table_phong', 'table_phong.tenphong', '=', 'table_lophocphan.phong')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', ($nhHienhanh->id ?? null))
            ->where('table_lophocphan.hocky', ($nhHienhanh->hocky ?? null))
            ->select('table_lophocphan.tenlop', 'table_phong.loaiphong', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_lophocphan.tuan', 'table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.phong', 'table_svlophocphan.trangthai', 'table_svlophocphan.masv')
            ->orderByRaw("FIELD(table_lophocphan.thu, 'Hai', 'Ba', 'Tư', 'Năm', 'Sáu', 'Bảy', '_') ASC")
            ->get();
    }

    public function getCheckDangKyInfo()
    {
        $namhh = DB::table('table_dangkytinchi_dot')->where('status', 1)->first();
        $namhh->id = $namhh->namhoc;

        $sql = 'SELECT DISTINCT(lhp_id) FROM table_lophocphan where namhoc = ' . $namhh->id . ' AND hocky = ' . $namhh->hocky . " AND (lhp_id is not null OR lhp_id  = '')";
        $thongtin = DB::select($sql);
        $server = DB::select("SELECT value1 FROM table_options where function ='dangkytinchi'");

        return compact('thongtin', 'namhh', 'server');
    }

    public function checkLopHocPhan(RegistrationLoadDTO $dto)
    {
        $namhh = DB::table('table_dangkytinchi_dot')->where('status', 1)->first();

        if (!$namhh) {
            $thongtin = [];
            $thongtin2 = [];
            $thongtin3 = [];
            $thongtin3b = [];
            $thongtin4 = [];
            $server = DB::select("SELECT value1 FROM table_options where function ='dangkytinchi'");
            $namhh = (object)['id' => null, 'hocky' => null, 'namhoc' => null];

            return compact('thongtin', 'thongtin2', 'thongtin3', 'thongtin3b', 'thongtin4', 'namhh', 'server');
        }

        $namhh->id = $dto->academicYearId ?? $namhh->namhoc;

        if ($dto->semester) {
            $namhh->hocky = $dto->semester;
        }

        $nhId = (int)$namhh->id;
        $nhHk = (int)$namhh->hocky;

        // Section 1: Lớp thực hành "Nhóm" không có lhp_id (orphan practice groups)
        $thongtin = DB::select(
            "SELECT a.* FROM table_lophocphan AS a WHERE a.lhp_id IS NULL AND a.namhoc = ? AND a.hocky = ? AND tenlop LIKE '%Nhóm%'",
            [$nhId, $nhHk]
        );

        // Prefetch parent class names for thongtin items (eliminate N+1 in view)
        if (!empty($thongtin)) {
            $hocphanIds = array_unique(array_map(fn ($t) => $t->id_hocphan, $thongtin));
            $parentClasses = DB::table('table_lophocphan')
                ->whereIn('id_hocphan', $hocphanIds)
                ->where('namhoc', $nhId)
                ->where('hocky', $nhHk)
                ->select('id', 'tenlop', 'id_hocphan')
                ->get()
                ->groupBy('id_hocphan');

            foreach ($thongtin as $item) {
                $parents = $parentClasses->get($item->id_hocphan);
                $item->parent_tenlop = $parents && $parents->isNotEmpty() ? $parents->first()->tenlop : '';
            }
        }

        // Section 2: Lớp lý thuyết trùng tên (duplicate tenlop)
        $thongtin2 = DB::select(
            'SELECT id, tenlop, COUNT(tenlop) AS count, id_hocphan, namhoc, hocky FROM table_lophocphan WHERE namhoc = ? AND hocky = ? AND lhp_id IS NULL GROUP BY tenlop HAVING COUNT(tenlop) > 1',
            [$nhId, $nhHk]
        );

        // Prefetch parent class info for thongtin2 items (eliminate N+1 in view)
        if (!empty($thongtin2)) {
            $hocphanIds2 = array_unique(array_map(fn ($t) => $t->id_hocphan, $thongtin2));
            $parentClasses2 = DB::table('table_lophocphan')
                ->whereIn('id_hocphan', $hocphanIds2)
                ->where('namhoc', $nhId)
                ->where('hocky', $nhHk)
                ->select('id', 'tenlop', 'id_hocphan')
                ->get()
                ->groupBy('id_hocphan');

            foreach ($thongtin2 as $item) {
                $parents2 = $parentClasses2->get($item->id_hocphan);
                $item->parent_tenlop = $parents2 && $parents2->isNotEmpty() ? $parents2->first()->tenlop : '';
                $item->parent_classes = $parents2 ? $parents2->toArray() : [];
            }
        }

        // Section 3: SV đăng ký không có hocphan_id (was inline query in view)
        $thongtin3 = DB::select(
            'SELECT a.*, b.tenlop FROM table_svlophocphan AS a JOIN table_lophocphan AS b ON a.idlop = b.id WHERE a.namhoc = ? AND a.hocky = ? AND a.hocphan_id IS NULL',
            [$nhId, $nhHk]
        );

        // Section 3b: SV đăng ký hocphan_id = 0 (was inline query in view)
        $thongtin3b = DB::select(
            'SELECT a.*, b.tenlop FROM table_svlophocphan AS a JOIN table_lophocphan AS b ON a.idlop = b.id WHERE a.namhoc = ? AND a.hocky = ? AND a.hocphan_id = 0',
            [$nhId, $nhHk]
        );

        // Section 4: SV có hocphan_id không khớp với lớp HP (was N+1 loop in view — 1 query per row!)
        // Single JOIN query replaces thousands of individual queries
        $thongtin4 = DB::select(
            'SELECT a.id AS svlhp_id, a.masv, a.hocphan_id, a.idlop, b.id AS lhp_id, b.tenlop, b.id_hocphan
             FROM table_svlophocphan AS a
             JOIN table_lophocphan AS b ON a.idlop = b.id
             WHERE a.namhoc = ? AND a.hocky = ? AND a.hocphan_id IS NOT NULL AND a.hocphan_id != b.id_hocphan',
            [$nhId, $nhHk]
        );

        $server = DB::select("SELECT value1 FROM table_options where function ='dangkytinchi'");

        return compact('thongtin', 'thongtin2', 'thongtin3', 'thongtin3b', 'thongtin4', 'namhh', 'server');
    }

    public function checkSVDangKyTrung()
    {
        $namhh = DB::table('table_dangkytinchi_dot')->where('status', 1)->first();
        $namhh->id = $namhh->namhoc;
        $server = DB::select("SELECT value1 FROM table_options where function ='dangkytinchi'");

        $sql = 'SELECT  COUNT(b.id_hocphan),a.id FROM table_svlophocphan as a, table_lophocphan as b  WHERE  a.namhoc = ' . $namhh->id . ' AND a.hocky = ' . $namhh->hocky . ' and a.idlop = b.id  GROUP BY masv, b.id_hocphan, idlop HAVING COUNT(b.id_hocphan)> 1';

        $thongtin = ('1' == ($server[0]->value1 ?? 0)) ? DB::connection('dktc')->select($sql) : DB::select($sql);

        return $thongtin;
    }

    public function deleteSVDangKyTrung($ids, $isDKTC = false)
    {
        if (empty($ids)) {
            return;
        }
        $cleanIds = array_values(array_filter(array_map('intval', $ids), static fn (int $id): bool => $id > 0));

        if (empty($cleanIds)) {
            return;
        }

        if ($isDKTC) {
            DB::connection('dktc')->table('table_svlophocphan')->whereIn('id', $cleanIds)->delete();
        } else {
            DB::table('table_svlophocphan')->whereIn('id', $cleanIds)->delete();
        }
        $this->trail('deleteSVDangKyTrung', ['ids' => $ids, 'isDKTC' => $isDKTC, 'count' => count($ids)]);
    }

    // --- DKKL View Helpers ---

    public function getDKKLViewData(Request $request)
    {
        $email = session()->get('email');

        $lopsh = Lopsinhhoat::query()->select('id', 'tenlop', 'ghichu')->get()->toArray();
        $ttGv = null;

        $namhoc = (object)$this->getNamHocHienHanh();
        $namhoc->hocky = 1;
        $namhoc->namhoc = 5; // Hardcoded in original controller

        return compact('lopsh', 'ttGv', 'namhoc');
    }

    public function getDKKLTheoLopViewData($id)
    {
        $email = session()->get('email');

        if (null == $email) {
            $user = \Illuminate\Support\Facades\Auth::user()->username;
            $level = User::query()->select('id', 'level')->where('username', $user)->first();
            $ttGv = $this->giangvienService->findByUsername($user, ['id', 'hodem', 'ten', 'email']);
            $email = $ttGv->email;
        }
        $ttGv = $this->giangvienService->findByEmail($email);
        $lopsh = Lopsinhhoat::query()->select('id', 'tenlop', 'ghichu', 'gv_id')->where('id', $id)->first();

        // Check ownership if not admin (logic from original controller)
        // If logic requires redirect, we return a status or null.
        // Controller checks: if ($lopsh->id_gv != $ttGv->id)

        $isOwner = ($lopsh->id_gv == $ttGv->id);

        $namhh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky')->where('hienhanh', 1)->first();
        $ngaybatdau = 1 == $namhh->hocky ? $namhh->nambatdau . '-08-10' : ($namhh->nambatdau) . '-12-24';

        $dssvlsh = DB::table('table_sinhvien')
            ->leftjoin('table_diemdanh', 'table_diemdanh.masv', '=', 'table_sinhvien.masv')
            ->where('table_sinhvien.lopsh_id', $id)
            ->groupBy('table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten')
            ->orderByRaw('table_sinhvien.ten ASC, table_sinhvien.hodem ASC, table_sinhvien.masv ASC')
            ->select('table_sinhvien.id', 'table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten')
            ->get();

        $namhoc = (object)$this->getNamHocHienHanh();
        $namhoc->hocky = 1;
        $namhoc->namhoc = 5;

        $dsdkkhoiluong = DB::select('SELECT SUM(d.soTC) as sotc, a.* FROM table_svlophocphan AS a, table_sinhvien AS b, table_lopsh AS c, table_hocphan AS d
		WHERE a.namhoc=? AND a.hocky=? AND a.masv = b.masv AND b.lopsh_id = c.id AND d.id = a.hocphan_id AND c.id=?
		GROUP BY masv 
		HAVING a.trangthai = 1', [$namhoc->id, $namhoc->hocky, $id]);

        $dsdanophocphi = DB::select('SELECT SUM(d.soTC) as sotc, a.* FROM table_hocphi AS a, table_sinhvien AS b, table_lopsh AS c, table_hocphan AS d
		WHERE a.namhoc=? AND a.hocky=? AND a.masv = b.masv AND b.lopsh_id = c.id AND d.id = a.hocphan_id AND c.id=?
		GROUP BY masv 
		HAVING a.trangthai = 0', [$namhoc->id, $namhoc->hocky, $id]);

        return compact('lopsh', 'dssvlsh', 'dsdkkhoiluong', 'dsdanophocphi', 'ttGv', 'ngaybatdau', 'isOwner');
    }

    /**
     * Helper to group a list of objects by a key (e.g., masv)
     * Returns: ['masv1' => [item1, item2], 'masv2' => [item3]]
     */
    public function groupDataByKey($data, $key = 'masv')
    {
        $grouped = [];

        foreach ($data as $item) {
            $k = is_object($item) ? ($item->$key ?? null) : ($item[$key] ?? null);

            if ($k) {
                $k = trim($k);

                if (!isset($grouped[$k])) {
                    $grouped[$k] = [];
                }
                $grouped[$k][] = $item;
            }
        }

        return $grouped;
    }

    /**
     * Get student basic info by masv.
     */
    public function getStudentByMasv($masv)
    {
        return $this->sinhvienService->findByMasv($masv);
    }

    /**
     * Resolve teacher email from session or Auth fallback.
     */
    public function resolveTeacherEmail()
    {
        $email = session()->get('email');

        if (null == $email) {
            $user = \Illuminate\Support\Facades\Auth::user()->username;
            $ttGv = $this->giangvienService->findByUsername($user, ['id', 'hodem', 'ten', 'email']);
            $email = $ttGv->email;
        }

        return $email;
    }

    /**
     * Get teacher by email.
     */
    public function getTeacherByEmail($email)
    {
        return $this->giangvienService->findByEmail($email, ['id', 'hodem', 'ten', 'email']);
    }

    /**
     * Update phan luong status and refresh cache.
     */
    public function updatePhanLuong($trangthai)
    {
        DB::update('UPDATE table_options SET value1 = ? WHERE id=5', [$trangthai]);
        $this->cacheHandler->cacheOptionData();
        $this->trail('updatePhanLuong', ['trangthai' => $trangthai]);
    }

    /**
     * Refresh enrollment workload caches via CacheHandler.
     *
     * @param string $mode
     * @param int|null $namhocId
     * @param int|null $hocky
     *
     * @return void
     */
    public function refreshKhoiLuongCache(string $mode, ?int $namhocId = null, ?int $hocky = null): void
    {
        match ($mode) {
            'tong' => $this->cacheHandler->cacheTongKhoiLuong($namhocId, $hocky),
            'tong2' => $this->cacheHandler->cacheTongKhoiLuong2($namhocId, $hocky),
            'chung' => $this->cacheHandler->cacheTongKhoiLuongChung($namhocId, $hocky, false),
            'chung2' => $this->cacheHandler->cacheTongKhoiLuongChung($namhocId, $hocky, true),
            default => null,
        };
    }

    /**
     * Generate HTML for Khoi Luong Tong Excel Export
     */
    public function generateKhoiLuongTongExcelHtml($dssv, $ds1, $ds2, $dstc, $tadb, $nhHienhanh)
    {
        $map1 = $this->groupDataByKey($ds1, 'masv');
        $map2 = $this->groupDataByKey($ds2, 'masv');
        $maptc = $this->groupDataByKey($dstc, 'masv');
        // $tadb is passed, previously called $dsdb in controller
        $mapdb = $this->groupDataByKey($tadb ?? [], 'masv');

        $output = <<<EOF
		<table width="100%" style="font-family: Times !important">
		<tr>
		<td colspan="3" align="center" width="55%">ĐẠI HỌC ĐÀ NẴNG</td>
		<td colspan="3" align="center" width="45%"><b>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</b></td>
		</tr>
		<tr>
		<td colspan="3" align="center"><b>TRƯỜNG ĐẠI HỌC CNTT & TT VIỆT - HÀN</b></td>
		<td colspan="3" align="center"><b>Độc lập - Tự do - Hạnh phúc</b></td>
		</tr>
		<tr>
		<td colspan="3" align="center">-----------------***-----------------</td>
		<td colspan="3" align="center">      -------------***-------------</td>
		</tr>
		<tr>
		<td align="center" colspan="7" height="100"><span style=" font-size:15px;" class="title"><b>DỮ LIỆU SINH VIÊN ĐĂNG KÝ KHỐI LƯỢNG HỌC TẬP HỌC KỲ {($nhHienhanh->hocky ?? null)} NĂM HỌC {$nhHienhanh->nambatdau} - {$nhHienhanh->namketthuc}
		<br/>
		</b></span></td>
		</tr>
		</table>
<br/>
<br/>

		<table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th style="vertical-align: middle" rowspan="2">STT</th>
            <th style="vertical-align: middle"  rowspan="2">Mã sinh viên</th>
            <th style="vertical-align: middle"  rowspan="2">Họ và tên</th>
            <th style="vertical-align: middle"  rowspan="2">Lớp sinh hoạt</th>
            <th style="vertical-align: middle; text-align:center"  colspan="4">TC đăng ký</th>
            <th style="vertical-align: middle"  rowspan="2">Tổng</th>
            <th style="vertical-align: middle"  rowspan="2">Ngành</th>
			</tr>
          <tr>
            <th>TC học lần 1</th>
            <th>TC học lại</th>
            <th>GDTC</th>
            <th>TADB</th>
		  </tr>
          </thead>
          <tbody class="lophocphan">
EOF;
        $stt = 0;
        $total1 = 0;
        $total2 = 0;
        $total3 = 0;
        $total4 = 0;

        foreach ($dssv as $item) {
            $total = 0;
            $stt++;
            $masv = trim($item[0]);

            $output .= <<<EOF
		     <tr class="even pointer">
                <td class=" ">{$stt}</a></td>
                <td class=" ">{$item[0]}</td> 
				<td class=" ">{$item[1]}</td>
				<td class=" ">{$item[2]}</td>
				<td class=" ">
EOF;

            // Column 1: Lan 1
            if (isset($map1[$masv])) {
                foreach ($map1[$masv] as $v) {
                    $total1 += $v->sotc;
                    $total += $v->sotc;
                    $output .= $v->sotc;
                }
            }
            $output .= '</td><td class="">';

            // Column 2: Hoc lai
            if (isset($map2[$masv])) {
                foreach ($map2[$masv] as $v) {
                    $total2 += $v->sotc;
                    $total += $v->sotc;
                    $output .= $v->sotc;
                }
            }
            $output .= '</td><td class=" ">';

            // Column 3: GDTC
            if (isset($maptc[$masv])) {
                foreach ($maptc[$masv] as $v) {
                    $total3 += $v->sotc;
                    $total += $v->sotc;
                    $output .= $v->sotc;
                }
            }
            $output .= '</td><td class=" ">';

            // Column 4: TADB
            if (isset($mapdb[$masv])) {
                foreach ($mapdb[$masv] as $v) {
                    $total4 += $v->sotc;
                    $total += $v->sotc;
                    $output .= $v->sotc;
                }
            }

            $output .= <<<EOF
				</td>
				<td class=" ">
                    {$total}
				</td>
				<td class=" ">
				{$item[3]}
EOF;
        }
        $output .= <<<EOF
				<tr>
					<td colspan="4" align="right">Tổng</td>
					<td><b>{$total1}</b></td>
					<td><b>{$total2}</b></td>
					<td><b>{$total3}</b></td>
					<td><b>{$total4}</b></td>
					<td></td>
				</tr>
          </tbody>
        </table>
EOF;

        return $output;
    }

    /**
     * Generate HTML for Khoi Luong Tong 2 Excel Export
     */
    public function generateKhoiLuongTong2ExcelHtml($dssv, $ds1, $dstc, $nhHienhanh)
    {
        $map1 = $this->groupDataByKey($ds1, 'masv');
        $maptc = $this->groupDataByKey($dstc, 'masv');
        $map2 = []; // ds2 is not returned by handler for this endpoint currently

        $output = <<<EOF
		<table width="100%" style="font-family: Times !important">
		<tr>
		<td colspan="3" align="center" width="55%">ĐẠI HỌC ĐÀ NẴNG</td>
		<td colspan="3" align="center" width="45%"><b>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</b></td>
		</tr>

		<tr>
		<td colspan="3" align="center"><b>TRƯỜNG ĐẠI HỌC CNTT & TT VIỆT - HÀN</b></td>
		<td colspan="3" align="center"><b>Độc lập - Tự do - Hạnh phúc</b></td>
		</tr>

		<tr>
		<td colspan="3" align="center">-----------------***-----------------</td>
		<td colspan="3" align="center">      -------------***-------------</td>
		</tr>

		<tr>
		<td align="center" colspan="7" height="100"><span style=" font-size:15px;" class="title"><b>DỮ LIỆU SINH VIÊN ĐĂNG KÝ KHỐI LƯỢNG HỌC TẬP HỌC KỲ 1 NĂM HỌC 2021 - 2022 <br/>HỌC GHÉP
		<br/>
		
		</b></span></td>
		</tr>
		</table>
<br/>
<br/>

		<table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th style="vertical-align: middle" rowspan="2">STT</th>
            <th style="vertical-align: middle"  rowspan="2">Mã sinh viên</th>
            <th style="vertical-align: middle"  rowspan="2">Họ và tên</th>
            <th style="vertical-align: middle"  rowspan="2">Lớp sinh hoạt</th>
            <th style="vertical-align: middle; text-align:center"  colspan="3">TC đăng ký</th>
            <th style="vertical-align: middle"  rowspan="2">Tổng</th>
            <th style="vertical-align: middle"  rowspan="2">Ngành</th>
			</tr>
          <tr>
            <th>TC học lần 1</th>
            <th>TC học lại</th>
            <th>GDTC</th>
            <th>TADB</th>
		  </tr>
          </thead>
          <tbody class="lophocphan">
EOF;
        $stt = 0;
        $total1 = 0;
        $total2 = 0;
        $total3 = 0;

        foreach ($dssv as $item) {
            $total = 0;
            $stt++;
            $masv = trim($item[0]);

            $output .= <<<EOF
		     <tr class="even pointer">
                <td class=" ">{$stt}</a></td>
                <td class=" ">{$item[0]}</td> 
				<td class=" ">{$item[1]}</td>
				<td class=" ">{$item[2]}</td>
				<td class=" ">
EOF;

            // Column 1: Lan 1
            if (isset($map1[$masv])) {
                foreach ($map1[$masv] as $v) {
                    $total1 += $v->sotc;
                    $total += $v->sotc;
                    $output .= $v->sotc;
                }
            }
            $output .= '</td><td class="">';

            // Column 2: Lan 2 (ds2 missing in handler, safely empty)
            if (isset($map2[$masv])) {
                foreach ($map2[$masv] as $v) {
                    $total2 += $v->sotc;
                    $total += $v->sotc;
                    $output .= $v->sotc;
                }
            }
            $output .= '</td><td class=" ">';

            // Column 3: GDTC
            if (isset($maptc[$masv])) {
                foreach ($maptc[$masv] as $v) {
                    $total3 += $v->sotc;
                    $total += $v->sotc;
                    $output .= $v->sotc;
                }
            }

            $output .= '</td><td class=" ">';
            // Column 4: TADB (empty)
            $output .= '</td><td class=" ">';

            $output .= $total;
            $output .= <<<EOF
				</td>
				<td class=" ">
				{$item[3]}
EOF;
        }
        $output .= <<<EOF
				<tr>
					<td colspan="4" align="right">Tổng</td>
					<td><b>{$total1}</b></td>
					<td><b>{$total2}</b></td>
					<td><b>{$total3}</b></td>
					<td></td>
				</tr>
          </tbody>
        </table>
EOF;

        return $output;
    }

    /**
     * Get active academic term date columns.
     *
     * @param string $columns
     *
     * @return array
     */
    public function getCurrentTermDates(string $columns = 'batdau'): array
    {
        $allowed = ['batdau', 'batdau, ketthuc', 'batdaunamhoc'];
        $selected = in_array($columns, $allowed, true) ? $columns : 'batdau';

        return DB::select('SELECT ' . $selected . ' FROM table_namhoc_hocky WHERE hienhanh = 1');
    }

    /**
     * Load prerequisite roadmap validation data for the current term.
     *
     * @param mixed $idCheckRoadmap
     *
     * @return array
     */
    public function getRoadmapCheckData($idCheckRoadmap = 0): array
    {
        $nhHienhanh = DB::table('table_namhoc_hocky')->where('hienhanh', 1)->first();
        $namhocId = $nhHienhanh->id ?? null;
        $hocky = $nhHienhanh->hocky ?? null;

        $hocphanTochucs = DB::select(
            "SELECT DISTINCT a.id_hocphan, b.tenhocphan
             FROM table_lophocphan AS a
             JOIN table_hocphan AS b ON a.id_hocphan = b.id
             WHERE a.namhoc = ? AND a.hocky = ? AND a.lhp_id IS NULL
               AND EXISTS (
                   SELECT 1 FROM table_khungchuongtrinh_hocphan AS kct
                   WHERE kct.id_hocphan = a.id_hocphan
                     AND kct.hoctruoc IS NOT NULL AND kct.hoctruoc != ''
               )
             ORDER BY b.tenhocphan",
            [$namhocId, $hocky]
        );

        $hocphan_tochucs = array_map(fn ($hp) => [$hp->id_hocphan, $hp->tenhocphan], $hocphanTochucs);
        $id_checkroadmap = $idCheckRoadmap ?? 0;

        $svgapvande = null;
        $lophocphan = [];
        $hoctruoc = 0;

        if ($id_checkroadmap) {
            $kctHp = DB::table('table_khungchuongtrinh_hocphan')
                ->where('id_hocphan', $id_checkroadmap)
                ->whereNotNull('hoctruoc')
                ->where('hoctruoc', '!=', '')
                ->first();
            $hoctruoc = $kctHp ? $kctHp->hoctruoc : 0;

            $lophocphan = DB::table('table_hocphan')->get();

            if ($hoctruoc) {
                $hoctruocIds = array_filter(explode('_', (string)$hoctruoc));
                $firstHoctruocId = (int)($hoctruocIds[0] ?? 0);

                $svDangHoc = DB::select(
                    'SELECT DISTINCT a.masv FROM table_svlophocphan AS a
                     JOIN table_lophocphan AS b ON a.idlop = b.id
                     WHERE b.id_hocphan = ? AND b.namhoc = ? AND b.hocky = ? AND b.lhp_id IS NULL',
                    [$id_checkroadmap, $namhocId, $hocky]
                );
                $svgapvande = [];

                foreach ($svDangHoc as $sv) {
                    $dadangky = DB::table('table_svlophocphan')
                        ->join('table_lophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
                        ->where('table_svlophocphan.masv', $sv->masv)
                        ->where('table_lophocphan.id_hocphan', $firstHoctruocId)
                        ->exists();

                    if (!$dadangky) {
                        $svgapvande[] = [$sv->masv];
                    }
                }
            }
        }

        return compact('hocphan_tochucs', 'svgapvande', 'lophocphan', 'hoctruoc', 'id_checkroadmap');
    }

    /**
     * Get substitute course classes organized in the current term.
     *
     * @return array
     */
    public function getSubstituteCourseClasses(): array
    {
        $nhHienhanh = DB::table('table_namhoc_hocky')->where('hienhanh', 1)->first();
        $namhocId = $nhHienhanh->id ?? null;
        $hocky = $nhHienhanh->hocky ?? null;

        return DB::select(
            "SELECT a.*, a.id AS lid, b.id AS hocphan_id, c.ten, c.hodem, c.chucdanh, c.id AS gv_id
             FROM table_lophocphan AS a
             JOIN table_hocphan AS b ON a.id_hocphan = b.id
             JOIN table_giangvien AS c ON a.id_gv = c.id
             WHERE a.namhoc = ? AND a.hocky = ?
               AND b.id IN (
                   SELECT DISTINCT CAST(id_hocphan_thaythe AS UNSIGNED)
                   FROM table_khungchuongtrinh_hocphan
                   WHERE id_hocphan_thaythe IS NOT NULL AND id_hocphan_thaythe != '' AND id_hocphan_thaythe != '0'
               )
             ORDER BY a.id_hocphan, a.tenlop",
            [$namhocId, $hocky]
        );
    }
}
