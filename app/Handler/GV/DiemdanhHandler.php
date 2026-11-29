<?php

namespace App\Handler\GV;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Entity\Namhoc;
use App\Entity\TrongsoLHP;
use App\Entity\Dotnhapdiem;
use App\Service\GiangvienService;
use App\Service\LophocphanService;
use App\Service\Admin\AcademicYearService;
use App\DTO\GV\AttendanceRecordDTO;

use App\Helpers\CacheHelper;
class DiemdanhHandler
{
    private GiangvienService $giangvienService;
    private LophocphanService $lophocphanService;
    private AcademicYearService $academicYearService;

    public function __construct(GiangvienService $giangvienService, LophocphanService $lophocphanService, AcademicYearService $academicYearService)
    {
        $this->giangvienService = $giangvienService;
        $this->lophocphanService = $lophocphanService;
        $this->academicYearService = $academicYearService;
    }

    /**
     * Standardize academic year and semester retrieval.
     */
    public function applySessionOverrides(?object $dto = null): array
    {
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();
        $namhocId = 1;
        $hocky = 1;

        if ($nhHienhanh) {
            $namhocId = ($nhHienhanh->id ?? null);
            $hocky = ($nhHienhanh->hocky ?? null);
        }

        if (session()->has('namhoc')) {
            $namhocId = session()->get('namhoc');
        }
        if (session()->has('hocky')) {
            $hocky = session()->get('hocky');
        }

        if ($dto) {
            if (isset($dto->namhoc) && $dto->namhoc) {
                $namhocId = (int)$dto->namhoc;
            }
            if (isset($dto->hocky) && $dto->hocky) {
                $hocky = (int)$dto->hocky;
            }
        }

        return ['id' => $namhocId, 'hocky' => $hocky, 'nambatdau' => $nhHienhanh->nambatdau ?? null, 'namketthuc' => $nhHienhanh->namketthuc ?? null];
    }

    /**
     * Get schedule with attendance info for lecturer (getLophocphan).
     */
    public function getScheduleWithAttendance($weekOverride = null, ?object $dto = null)
    {
        $email = session()->get('email');
        $context = $this->applySessionOverrides($dto);
        $currentTerm = (object)$context;
        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('hienhanh')->get()->toArray();

        $termConfig = \App\Helpers\NamHocHelper::getPreferredNamHoc();
        $startWeekDate = $termConfig->batdaunamhoc;


        $startDate = strtotime($startWeekDate);
        $timeDiff = time() - $startDate;
        $currentWeek = (int)ceil(($timeDiff / (60 * 60 * 24)) / 7);

        $currentWeek = null !== $weekOverride ? $weekOverride : $currentWeek;
        $currentWeek = (int)$currentWeek;

        $teacherInfo = $this->giangvienService->findByEmail($email);

        $classList = DB::select("SELECT a.lhp_id, a.id_hocphan, a.id AS id, a.tenlop, a.soluong,a.tuan, a.phong, a.thu, a.tiet, a.ghichu, a.id_gv FROM table_lophocphan AS a, table_giangvien AS b WHERE (a.id_gv = b.id OR a.id_gv2 = b.id) AND b.email = ? AND a.hocky = ? AND a.namhoc = ? ORDER BY a.id_hocphan", [$email, $currentTerm->hocky, $currentTerm->id]);

        if ($currentWeek >= 20 && $currentWeek <= 25) {
            $classList = DB::select("SELECT a.lhp_id, a.id_hocphan, a.id AS id, a.tenlop, a.soluong,a.tuan, a.phong, a.thu, a.tiet, a.ghichu, a.id_gv FROM table_lophocphan AS a, table_giangvien AS b WHERE (a.id_gv = b.id OR a.id_gv2 = b.id) AND b.email = ? AND a.namhoc = ? ORDER BY tenlop, lhp_id", [$email, $currentTerm->id]);
        }

        if (2 == $currentTerm->hocky) {
            $classList2 = DB::select("SELECT a.lhp_id, a.id_hocphan, a.id AS id, a.tenlop, a.soluong,a.tuan, a.phong, a.thu, a.tiet, a.ghichu, a.id_gv FROM table_lophocphan AS a, table_giangvien AS b WHERE (a.id_gv = b.id OR a.id_gv2 = b.id) AND b.email = ? AND a.hocky = 3 AND a.namhoc = ? ORDER BY tenlop, lhp_id", [$email, $currentTerm->id]);
            $classList = array_merge($classList, $classList2);
        }

        // Add thesis defense council schedules
        $thesisCouncils = CacheHelper::get('home/doan_info.json');
        $rooms = CacheHelper::get('config/table_phong.json');

        if ($thesisCouncils && (is_array($thesisCouncils) || is_object($thesisCouncils))) {
            foreach ($thesisCouncils as $council) {
                if (($council->thanhvien1 == $teacherInfo->id || $council->thanhvien2 == $teacherInfo->id) && $council->namhoc == $currentTerm->id && $council->hocky == $currentTerm->hocky) {
                    $newClass = (object)['lhp_id' => null, 'id' => null, 'tenlop' => null, 'soluong' => null, 'tuan' => null, 'phong' => null, 'thu' => null, 'tiet' => null, 'ghichu' => null];

                    $newClass->lhp_id = '167';
                    $newClass->id = '0';
                    $newClass->id_gv = $teacherInfo->id;
                    $newClass->id_hocphan = '167';
                    $newClass->tenlop = 'Hội đồng ' . $council->ten;
                    $councilTimeDiff = strtotime($council->ngaybatdau) - $startDate;
                    $newClass->tuan = ceil(($councilTimeDiff / (60 * 60 * 24)) / 7);

                    if ($rooms && (is_array($rooms) || is_object($rooms))) {
                        foreach ($rooms as $p) {
                            if ($council->phong_id == $p->id) {
                                $newClass->phong = 'Phòng<br/> ' . $p->tenphong;

                                break;
                            }
                        }
                    }

                    $weekday = date('l', strtotime($council->ngaybatdau));
                    $weekday = strtolower($weekday);

                    $weekday = match ($weekday) {
                        'monday' => 'Hai',
                        'tuesday' => 'Ba',
                        'wednesday' => 'Tư',
                        'thursday' => 'Năm',
                        'friday' => 'Sáu',
                        'saturday' => 'Bảy',
                        default => 'CN',
                    };

                    $newClass->thu = $weekday;
                    $newClass->tiet = str_replace('-', '->', $council->tiet);
                    $classList[] = $newClass;
                }
            }
        }

        $mondayDate = gmdate('Y-m-d', $startDate + ($currentWeek - 1) * 7 * 24 * 60 * 60 + 7 * 60 * 60);
        $sundayDate = gmdate('Y-m-d', $startDate + ($currentWeek - 1) * 7 * 24 * 60 * 60 + 7 * 24 * 60 * 60 + 7 * 60 * 60);

        $leaveNotices = DB::select("SELECT DISTINCT(a.tenlop),a.id_hocphan, a.id, c.chucdanh, c.hodem, c.ten,a.phong AS tenphong, a.tiet,  b.ngaybaonghi, a.id_gv FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaonghi) >= '" . $mondayDate . "' AND DATE(b.ngaybaonghi) < '" . $sundayDate . "'  ORDER BY b.ngaybaonghi DESC", [$currentTerm->id, $currentTerm->hocky]);

        $leaveList = [];
        $makeupList = [];

        foreach ($leaveNotices as $notice) {
            foreach ($classList as $class) {
                if ($notice->id == $class->id) {
                    $leaveList[] = $notice;
                    $class->tenlop = $class->tenlop . "<br/><img src='" . env('CDN_URL') . "/images/new.gif' /> ĐÃ BÁO NGHỈ TUẦN " . $currentWeek;
                }
            }
        }

        $makeupSchedule = DB::select("SELECT DISTINCT(a.tenlop), a.id_hocphan,b.id AS bid, a.id, c.chucdanh, c.hodem,a.phong AS tenphong, a.tiet,  c.ten, b.ngaybaobu, DATE(b.ngaybaobu) AS ngay, d.tenphong, b.tiet, a.tuan, a.thu, a.id_gv FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaobu) >= '" . $mondayDate . "' AND DATE(b.ngaybaobu) < '" . $sundayDate . "' AND b.huy = 0 ORDER BY ngaybaobu DESC", [$currentTerm->id, $currentTerm->hocky]);

        $processedIds = [];

        foreach ($makeupSchedule as $makeup) {
            foreach ($classList as $class) {
                if ($makeup->id == $class->id) {
                    $dayofweek = date('w', strtotime($makeup->ngaybaobu));
                    $weekday = '';

                    switch ($dayofweek) {
                        case 0:
                            $weekday = 'CN';
                            break;
                        case 1:
                            $weekday = 'Hai';
                            break;
                        case 2:
                            $weekday = 'Ba';
                            break;
                        case 3:
                            $weekday = 'Tư';
                            break;
                        case 4:
                            $weekday = 'Năm';
                            break;
                        case 5:
                            $weekday = 'Sáu';
                            break;
                        case 6:
                            $weekday = 'Bảy';
                            break;
                    }

                    $makeup->thu = $weekday;
                    $makeup->tuan = $currentWeek;
                    $makeup->phong = $makeup->tenphong;
                    $makeup->tiet = str_replace('-', '->', $makeup->tiet);

                    if (!in_array($makeup->bid, $processedIds)) {
                        $makeup->tenlop = $makeup->tenlop . "<br/><img src='" . env('CDN_URL') . "/images/new.gif' /> ĐÃ BÁO BÙ TUẦN " . $currentWeek;
                        $makeup->soluong = 0;

                        $processedIds[] = $makeup->bid;

                        $makeupList[] = $makeup;
                        $classList[] = $makeup;
                    }
                }
            }
        }
        $option = CacheHelper::get('config/option.json');

        return [
            'classList' => $classList,
            'academicYears' => $academicYears,
            'currentTerm' => $currentTerm,
            'teacherInfo' => $teacherInfo,
            'leaveList' => $leaveList,
            'makeupList' => $makeupList,
            'currentWeek' => $currentWeek,
            'option' => $option,
        ];
    }

    /**
     * Get class list for attendance recording (getLophocphanDiemDanh).
     */
    public function getAttendanceClassList(?object $dto = null)
    {
        $email = session()->get('email');
        $context = $this->applySessionOverrides($dto);
        $currentTerm = (object)$context;
        $academicYears = $this->academicYearService->getAllAcademicYears();

        $teacherInfo = $this->giangvienService->findByEmail($email);

        if (null == $teacherInfo) {
            return ['logout' => true];
        }

        $classList = DB::select("SELECT a.lhp_id, a.id_hocphan, a.id AS id, a.tenlop, a.soluong,a.tuan, a.phong, a.thu, a.tiet, a.ghichu FROM table_lophocphan AS a, table_giangvien AS b WHERE (a.id_gv = b.id OR a.id_gv2 = b.id) AND b.email = ? AND a.hocky = ? AND a.namhoc = ? ORDER BY tenlop, lhp_id", [$email, $currentTerm->hocky, $currentTerm->id]);

        if (2 == $currentTerm->hocky) {
            $classList2 = DB::select("SELECT a.lhp_id, a.id_hocphan, a.id AS id, a.tenlop, a.soluong,a.tuan, a.phong, a.thu, a.tiet, a.ghichu FROM table_lophocphan AS a, table_giangvien AS b WHERE (a.id_gv = b.id OR a.id_gv2 = b.id) AND b.email = ? AND a.hocky = 3 AND a.namhoc = ? ORDER BY tenlop, lhp_id", [$email, $currentTerm->id]);
            $classList = array_merge($classList, $classList2);
        }

        $currentWeek = 0;

        return [
            'classList' => $classList,
            'academicYears' => $academicYears,
            'teacherInfo' => $teacherInfo,
            'currentTerm' => $currentTerm,
            'currentWeek' => $currentWeek,
        ];
    }

    /**
     * Get teaching content data (getNoiDungGiangDay).
     */
    public function getTeachingContentData($id)
    {
        $currentTerm = $this->applySessionOverrides();
        $detailList = DB::select('SELECT * FROM table_lophocphan_noidung WHERE lhp_id=? GROUP BY DATE(ngaytao) ', [$id]);
        $classInfo = DB::select('SELECT * FROM table_lophocphan WHERE id=?', [$id]);

        if (null == $classInfo) {
            return null;
        }
        $schedule = DB::select('SELECT * FROM table_hocphan_noidung WHERE id_lhp = ? ORDER BY buoi ', [$classInfo[0]->id]);

        if (0 == count($schedule)) {
            $schedule = DB::select('SELECT * FROM table_hocphan_noidung WHERE id_hocphan = ?   ORDER BY buoi', [$classInfo[0]->id_hocphan]);
        }

        $subject = DB::select('SELECT * FROM table_hocphan WHERE id=?', [$classInfo[0]->id_hocphan]);

        if (null == $subject) {
            return null;
        }
        $currentWeek = 0;

        return [
            'danhsachchitiet' => $detailList,
            'lichtrinh' => $schedule,
            'nhHienhanh' => $currentTerm,
            'lophp' => $classInfo,
            'id' => $id,
            'hp' => $subject,
            'tuanhientai' => $currentWeek,
        ];
    }

    /**
     * Save new teaching content (postNoiDungGiangDay).
     */
    public function saveTeachingContent($id, $noidung, $hocphanNoidungId = null)
    {
        // Auto-lookup hocphan_noidung_id if not provided
        if (!$hocphanNoidungId) {
            $hocphanNoidungId = $this->resolveHocphanNoidungId($id);
        }
        DB::update('insert into table_lophocphan_noidung(lhp_id, noidung, hocphan_noidung_id, ngaytao) VALUES(?,?,?, now()) ', [$id, $noidung, $hocphanNoidungId]);
    }

    /**
     * Update teaching content for today (postEditNoiDungGiangDay).
     */
    public function updateTeachingContent($id, $noidung, $hocphanNoidungId = null)
    {
        // Auto-lookup hocphan_noidung_id if not provided
        if (!$hocphanNoidungId) {
            // Count existing records to determine which buoi this is
            $existingCount = DB::table('table_lophocphan_noidung')
                ->where('lhp_id', $id)
                ->whereRaw('DATE(ngaytao) < CURDATE()')
                ->count();
            $buoi = $existingCount + 1;
            $lhp = DB::table('table_lophocphan')->where('id', $id)->first();
            if ($lhp && $lhp->id_hocphan) {
                $match = DB::table('table_hocphan_noidung')
                    ->where('id_hocphan', $lhp->id_hocphan)
                    ->where('buoi', $buoi)
                    ->first();
                $hocphanNoidungId = $match ? $match->id : null;
            }
        }
        DB::update('DELETE FROM table_lophocphan_noidung WHERE lhp_id =? AND DATE(ngaytao) = CURDATE()', [$id]);
        DB::update('insert into table_lophocphan_noidung(lhp_id, noidung, hocphan_noidung_id, ngaytao) VALUES(?,?,?, now()) ', [$id, $noidung, $hocphanNoidungId]);
    }

    /**
     * Auto-resolve hocphan_noidung_id based on session position.
     */
    private function resolveHocphanNoidungId($lhpId): ?int
    {
        $lhp = DB::table('table_lophocphan')->where('id', $lhpId)->first();
        if (!$lhp || !$lhp->id_hocphan) {
            return null;
        }
        // Count existing sessions + 1 = current buoi
        $existingCount = DB::table('table_lophocphan_noidung')
            ->where('lhp_id', $lhpId)
            ->count();
        $buoi = $existingCount + 1;

        $match = DB::table('table_hocphan_noidung')
            ->where('id_hocphan', $lhp->id_hocphan)
            ->where('buoi', $buoi)
            ->first();

        return $match ? $match->id : null;
    }

    /**
     * Delete attendance records for a date (getXoaDiemDanh).
     */
    public function deleteAttendanceRecord(AttendanceRecordDTO $dto)
    {
        DB::update('DELETE FROM table_diemdanh WHERE idlop = ? AND DATE(ngaynghi) = ? ', [$dto->idlop, $dto->currentDate]);
    }

    /**
     * Get attendance form data with student list (getDSSVLHP).
     */
    public function getAttendanceFormData($id, ?object $dto = null)
    {
        $email = session()->get('email');
        $emailAdmin = session()->get('emailadmin');

        try {
            $teacherCache = CacheHelper::get('config/giangvien2.json');
        } catch (\Illuminate\Contracts\Filesystem\FileNotFoundException $e) {
            return ['error' => 'Hệ thống chưa có dữ liệu cache.', 'error_file' => 'config/giangvien2.json'];
        }

        if (!is_array($teacherCache) && !is_object($teacherCache)) {
            return ['error' => 'File cache bị rỗng hoặc lỗi.', 'error_file' => 'config/giangvien2.json'];
        }

        $context = $this->applySessionOverrides($dto);
        $currentTerm = (object)$context;

        $teacherInfo = (object)['id' => null, 'hodem' => null, 'ten' => null];

        foreach ($teacherCache as $c) {
            if ($c->email == $email) {
                $teacherInfo->id = $c->id;
                $teacherInfo->hodem = $c->hodem;
                $teacherInfo->ten = $c->ten;
            }
        }

        try {
            $jsonFile = 'config/lophocphan2_' . $currentTerm->id . '_' . $currentTerm->hocky . '.json';
            $classCache = CacheHelper::get($jsonFile);
        } catch (\Illuminate\Contracts\Filesystem\FileNotFoundException $e) {
            return ['error' => 'File cache không tồn tại.', 'error_file' => $jsonFile];
        }

        if (!is_array($classCache) && !is_object($classCache)) {
            return ['error' => 'File cache bị rỗng hoặc lỗi.', 'error_file' => $jsonFile];
        }

        $classInfo = (object)['id' => null, 'tenlop' => null, 'id_hocphan' => null, 'id_gv' => null, 'tuan' => null, 'namhoc' => null, 'hocky' => null, 'lhp_id' => null, 'id_gv2' => null, 'trangthai' => null];

        foreach ($classCache as $l) {
            if ($l->id == $id) {
                $classInfo->id = $l->id;
                $classInfo->tenlop = $l->tenlop;
                $classInfo->id_hocphan = $l->id_hocphan;
                $classInfo->id_gv = $l->id_gv;
                $classInfo->namhoc = $l->namhoc;
                $classInfo->hocky = $l->hocky;
                $classInfo->lhp_id = $l->lhp_id;
                $classInfo->id_gv2 = $l->id_gv2;
                continue;
            }
        }

        if (null == $classInfo->id) {
            if (2 == $currentTerm->hocky) {
                $currentTerm->hocky = 1;
            } elseif (1 == $currentTerm->hocky) {
                $currentTerm->id--;
                $currentTerm->hocky = 2;
            }

            try {
                $jsonFile = 'config/lophocphan2_' . $currentTerm->id . '_' . $currentTerm->hocky . '.json';
                $classCache = CacheHelper::get($jsonFile);
            } catch (\Illuminate\Contracts\Filesystem\FileNotFoundException $e) {
                return ['error' => 'File cache không tồn tại.', 'error_file' => $jsonFile];
            }

            if (!is_array($classCache) && !is_object($classCache)) {
                return ['error' => 'File cache bị rỗng hoặc lỗi.', 'error_file' => $jsonFile];
            }

            foreach ($classCache as $l) {
                if ($l->id == $id) {
                    $classInfo->id = $l->id;
                    $classInfo->tenlop = $l->tenlop;
                    $classInfo->id_hocphan = $l->id_hocphan;
                    $classInfo->id_gv = $l->id_gv;
                    $classInfo->namhoc = $l->namhoc;
                    $classInfo->hocky = $l->hocky;
                    $classInfo->lhp_id = $l->lhp_id;
                    $classInfo->id_gv2 = $l->id_gv2;
                    continue;
                }
            }

            if (null == $classInfo->id) {
                return ['redirect' => '/gv/'];
            }
        }

        if (null == $classInfo || null == $teacherInfo) {
            return ['redirect' => '/gv/'];
        }

        if (null != $currentTerm && ($classInfo->namhoc != $currentTerm->id || $classInfo->hocky != $currentTerm->hocky)) {
            if ('admin' == $emailAdmin) {
            } else {
                if (1 == $classInfo->trangthai) {
                    return ['exit' => 'Liên hệ với Phòng Đào tạo để thực hiện thao tác trong quá khứ'];
                }
            }
        }

        try {
            if ($classInfo->id_gv != $teacherInfo->id) {
                if ('admin' == $emailAdmin) {
                } elseif ('' != $classInfo->id_gv2) {
                    if ($classInfo->id_gv2 == $teacherInfo->id) {
                    }
                } else {
                    return null;
                }
            }
        } catch (\Exception $e) {
            if ('admin' == $emailAdmin) {
            } else {
                return null;
            }
        }

        $now = getdate();
        $currentDate = !isset($_GET['currentDate']) ? $now['year'] . '-' . $now['mon'] . '-' . $now['mday'] : $_GET['currentDate'];

        $students = CacheHelper::get('config/sinhvien2.json');

        $studentList = DB::select('SELECT b.email,a.hocky, a.ghichu, a.id, a.trangthai, a.masv,b.hodem,b.ten,c.tenlop, 0 AS lannghi,  0 AS ngay FROM table_svlophocphan AS a, table_sinhvien AS b, table_lopsh AS c WHERE a.masv = b.masv AND b.lopsh_id = c.id AND a.idlop = ? ORDER BY b.ten, b.hodem,a.masv', [$id]);

        $absenceCount = DB::select('select masv,COUNT(DISTINCT(DATE(ngaynghi))) as lannghi from table_diemdanh where idlop = ? AND trangthai = 0 GROUP BY masv', [$id]);
        $permittedAbsenceCount = DB::select('select masv,COUNT(DISTINCT(DATE(ngaynghi))) as lannghi from table_diemdanh where idlop = ? AND trangthai = 2 GROUP BY masv', [$id]);

        $absences = DB::select('SELECT * FROM table_diemdanh WHERE idlop = ? AND DATE(table_diemdanh.ngaynghi) = ?', [$id, $currentDate]);

        foreach ($studentList as $item) {
            foreach ($absenceCount as $l) {
                if ($l->masv == $item->masv) {
                    $item->lannghi = $l->lannghi;
                }
            }

            foreach ($permittedAbsenceCount as $l2) {
                if ($l2->masv == $item->masv) {
                    $item->lannghi += $l2->lannghi / 2;
                }
            }

            foreach ($absences as $n) {
                if ($n->masv == $item->masv) {
                    if (0 == $n->trangthai) {
                        $item->ngay = 1;
                    }

                    if (2 == $n->trangthai) {
                        $item->ngay = 2;
                    }
                }
            }
        }

        $maxAbsence = DB::select("SELECT COUNT(DISTINCT(DATE(ngaynghi))) AS maxnghi FROM  table_diemdanh WHERE idlop = $id AND (trangthai = 0 OR trangthai = 1)");

        return [
            'id' => $id,
            'lophp' => $classInfo,
            'dssvlhp' => $studentList,
            'ttGv' => $teacherInfo,
            'max_vangnghi' => $maxAbsence,
            'namhh' => $currentTerm,
        ];
    }

    /**
     * Get attendance summary data (getTonghopDD).
     */
    public function getAttendanceSummaryData($id, ?object $dto = null)
    {
        $email = session()->get('email');
        $emailAdmin = session()->get('emailadmin');

        $teacherInfo = $this->giangvienService->findByEmail($email);

        if (null == $teacherInfo) {
            return ['redirect' => '/gv/'];
        }

        $classInfo = $this->lophocphanService->findById($id, ['id', 'tenlop', 'id_gv', 'tuan', 'thu', 'tiet', 'namhoc', 'hocky', 'lhp_id', 'id_gv2', 'trangthai']);

        $context = $this->applySessionOverrides($dto);
        $currentTerm = (object)$context;

        if ($classInfo->namhoc != $currentTerm->id || $classInfo->hocky != $currentTerm->hocky) {
            if ('admin' == $emailAdmin) {
            } else {
                if (1 == $classInfo->trangthai) {
                    return ['exit' => 'Liên hệ với Tổ Đào tạo để thực hiện thao tác trong quá khứ'];
                }
            }
        }

        try {
            if ($classInfo->id_gv != $teacherInfo->id) {
                if ('admin' == $emailAdmin) {
                } elseif ('' != $classInfo->id_gv2 && $classInfo->id_gv2 == $teacherInfo->id) {
                } else {
                    return null;
                }
            }
        } catch (\Exception $e) {
            if ('admin' == $emailAdmin) {
            } else {
                return null;
            }
        }

        $sql = "SELECT DATE(a.ngaynghi) AS ngaynghi_format, a.ngaynghi, CONCAT(b.hodem,' ', b.ten), b.masv, c.tenlop 
FROM table_diemdanh AS a, table_sinhvien AS b, table_lophocphan AS c 
WHERE a.masv = b.masv AND a.idlop = c.id AND idlop = $id ORDER BY DATE(a.ngaynghi)";
        $results = DB::select($sql);

        $now = getdate();
        $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];

        $studentList = DB::table('table_svlophocphan')
            ->leftjoin(DB::raw('(select masv,COUNT(DISTINCT(DATE(ngaynghi))) as lannghi from table_diemdanh where idlop = "' . $id . '" AND trangthai = 0 GROUP BY masv) as a'), 'a.masv', '=', 'table_svlophocphan.masv')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->leftjoin('table_diemdanh', 'table_diemdanh.masv', '=', 'table_sinhvien.masv')
            ->where('table_svlophocphan.idlop', $id)
            ->groupBy('table_svlophocphan.masv')
            ->orderBy('table_sinhvien.ten')
            ->orderBy('table_sinhvien.hodem')
            ->orderBy('table_svlophocphan.masv')
            ->select(
                'table_svlophocphan.ghichu',
                'table_sinhvien.email',
                'table_svlophocphan.id',
                'table_svlophocphan.trangthai',
                'table_svlophocphan.masv',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                'table_lopsh.tenlop',
                'a.lannghi',
                DB::raw('SUM(IF(DATE(table_diemdanh.ngaynghi)="' . $currentDate . '" AND table_diemdanh.trangthai=0,IF(table_diemdanh.idlop="' . $id . '",1,0),0)) as ngay')
            )
            ->get();

        $maxAbsence = DB::select("SELECT COUNT(DISTINCT(DATE(ngaynghi))) AS maxnghi FROM  table_diemdanh WHERE idlop = $id");
        $absenceArray = DB::select("SELECT b.masv, COUNT(DISTINCT(DATE(ngaynghi))) AS 'solannghihoc', a.* FROM table_lophocphan a, table_diemdanh AS b WHERE a.id = b.idlop AND a.id= $id GROUP BY b.masv");

        return [
            'id' => $id,
            'lophp' => $classInfo,
            'dssvlhp' => $studentList,
            'ttGv' => $teacherInfo,
            'max_vangnghi' => $maxAbsence,
            'arr_vangnghi' => $absenceArray,
            'results' => $results,
            'namhh' => $currentTerm,
        ];
    }

    /**
     * Get full university schedule data (getTKBToanKhoa).
     */
    public function getFullScheduleData($req)
    {
        $email = session()->get('email');
        $teacherInfo = $this->giangvienService->findByEmail($email);

        if (null == $teacherInfo) {
            return ['redirect' => '/gv/'];
        }

        $term = $this->applySessionOverrides($req);
        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('id', 'DESC')->get()->toArray();
        $currentTerm = (object)$term;

        $thu = $req->thu;
        $sapxep = $req->sapxep;
        $giangvien = $req->giangvien;
        $hocphan = $req->hocphan;

        $classList = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->leftJoin('table_giangvien AS second', 'second.id', '=', 'table_lophocphan.id_gv2')
            ->where('table_lophocphan.hocky', $currentTerm['hocky'])
            ->where('table_lophocphan.namhoc', $currentTerm['id']);

        if ('' != $thu) {
            $classList = $classList->where('table_lophocphan.thu', $thu);
        }

        if ('' != $giangvien) {
            $temp = explode(' ', $giangvien);

            if (count($temp) > 1) {
                $classList = $classList->where('table_giangvien.ten', 'LIKE', "%{$temp[count($temp) - 1]}%");
            } else {
                $classList = $classList->where('table_giangvien.ten', 'LIKE', "%{$giangvien}%")
                    ->orWhere('table_giangvien.hodem', 'LIKE', "%{$giangvien}%");
            }
        }

        if ('' != $hocphan) {
            $classList = $classList->where('table_lophocphan.tenlop', 'LIKE', "%{$hocphan}%");
        }

        if ('' != $sapxep) {
            if ('sapxep_hocphan' == $sapxep) {
                $classList = $classList->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_giangvien' == $sapxep) {
                $classList = $classList->orderBy('id_gv', 'ASC');
            } elseif ('sapxep_phong' == $sapxep) {
                $classList = $classList->orderBy('phong', 'ASC');
            }
        } else {
            $classList = $classList->orderBy('tenlop', 'ASC');
        }

        $classList = $classList->select('table_lophocphan.id', 'table_lophocphan.id_hocphan AS hocphan_id', 'table_lophocphan.lhp_id', 'tenlop', 'tuan', 'phong', 'thu', 'tiet', 'soluong', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten')->get();

        return [
            'ttGv' => $teacherInfo,
            'dsLophp' => $classList,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $academicYears,
        ];
    }

    /**
     * Get attendance grading data (getNhapdiemDiemDanh).
     */
    public function getAttendanceGradingData($id, ?object $dto = null)
    {
        $email = session()->get('emailgv');
        $emailAdmin = session()->get('emailkhaothi');

        $context = $this->applySessionOverrides($dto);
        $currentTerm = (object)$context;

        if ('' != $emailAdmin) {
            $teacherInfo = $this->giangvienService->findByEmail($email);
            $classInfo = $this->lophocphanService->findById($id, ['id', 'tenlop', 'id_gv', 'namhoc', 'hocky']);
        } else {
            if (null != $email) {
                $teacherInfo = $this->giangvienService->findByEmail($email);
            } else {
                return null;
            }

            $classInfo = $this->lophocphanService->findById($id, ['id', 'tenlop', 'id_gv', 'namhoc', 'hocky', 'trangthai']);

            if ($classInfo->namhoc != $currentTerm->id || $classInfo->hocky != $currentTerm->hocky) {
                if (1 == $classInfo->trangthai) {
                    return ['exit' => 'Liên hệ với Phòng Khảo thí & ĐBCLGD để thực hiện thao tác trong quá khứ hoặc mở điểm'];
                }
            }

            try {
                if ($classInfo->id_gv != $teacherInfo->id) {
                    if ('' != $emailAdmin) {
                    } elseif ('' != $classInfo->id_gv2 && $classInfo->id_gv2 == $teacherInfo->id) {
                    } else {
                        return null;
                    }
                }
            } catch (\Exception $e) {
                if ('' != $emailAdmin) {
                } else {
                    return null;
                }
            }
        }

        $now = getdate();
        $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];

        $gradingPeriod = Dotnhapdiem::select('id', 'tendot', 'idlop', 'trongso', 'ngaybatdau', 'ngayketthuc')
            ->first();

        $studentList = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_svlophocphan.idlop', $id)
            ->groupBy('table_svlophocphan.masv')
            ->orderBy('table_sinhvien.ten')
            ->orderBy('table_sinhvien.hodem')
            ->orderBy('table_svlophocphan.masv')
            ->select('table_svlophocphan.masv', 'table_svlophocphan.trangthai', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_lopsh.tenlop', 'table_svlophocphan.diem', 'table_svlophocphan.diem_phu', 'table_svlophocphan.diemchu', 'table_svlophocphan.diemt10')
            ->whereRaw('table_svlophocphan.masv NOT IN ("SELECT masv FROM table_hocvu_ketqua")')
            ->get();

        $weights = DB::table('table_trongso_lhp')
            ->join('table_trongso', 'table_trongso.id', '=', 'table_trongso_lhp.id_trongso')
            ->where('table_trongso_lhp.trongso', '<>', 0)
            ->where('table_trongso_lhp.id_lhp', $id)
            ->orderBy('table_trongso_lhp.id_trongso')
            ->select('table_trongso.matrongso', 'table_trongso_lhp.trongso', 'table_trongso_lhp.trongso AS trongsothat', 'tentrongso', 'table_trongso.id')
            ->get();

        $classWeights = TrongsoLHP::select('id', 'id_trongso', 'trongso')->where('id_lhp', $id)->where('trongso', '<>', 0)->orderBy('id_trongso')->get()->toArray();

        $maxAbsence = DB::select("SELECT COUNT(DISTINCT(DATE(ngaynghi))) AS maxnghi, a.idlop, b.id_hocphan, b.lhp_id, tenlop FROM  table_diemdanh AS a, table_lophocphan AS b WHERE a.idlop = b.id AND a.idlop = $id AND (a.trangthai = 0 OR a.trangthai = 2)");

        $absenceArray = DB::select("SELECT b.masv, COUNT(DISTINCT(DATE(ngaynghi))) AS 'solannghihoc', a.* FROM table_lophocphan a, table_diemdanh AS b WHERE a.id = b.idlop AND a.id= $id AND (b.trangthai = 0 OR b.trangthai = 2) GROUP BY b.masv");

        // Cross-class absence counting
        if (count($maxAbsence) > 0) {
            $name1 = $maxAbsence[0]->tenlop;
            $name2 = $maxAbsence[0]->tenlop . '_';

            if ('' == $maxAbsence[0]->lhp_id) {
                $otherClasses = DB::select('SELECT id FROM table_lophocphan WHERE id_hocphan = ' . $maxAbsence[0]->id_hocphan . ' AND hocky = ' . $currentTerm->hocky . ' AND namhoc = ' . $currentTerm->id . " AND (tenlop LIKE '$name1' OR tenlop like '$name2') AND trangthai = 0 AND lhp_id <> ''");

                foreach ($otherClasses as $otherClassId) {
                    $temp = DB::select("SELECT COUNT(DISTINCT(DATE(ngaynghi))) AS maxnghi, a.idlop, b.id_hocphan, b.lhp_id FROM  table_diemdanh AS a, table_lophocphan AS b WHERE a.idlop = b.id AND a.idlop = $otherClassId->id AND (a.trangthai = 0 OR a.trangthai = 2) AND b.tenlop NOT LIKE '%Nhóm%' ");

                    $temp2 = DB::select("SELECT b.masv, COUNT(DISTINCT(DATE(ngaynghi))) AS 'solannghihoc', a.* FROM table_lophocphan a, table_diemdanh AS b WHERE a.id = b.idlop AND a.id= $otherClassId->id AND (b.trangthai = 0 OR b.trangthai = 2) AND a.tenlop NOT LIKE '%Nhóm%'  GROUP BY b.masv");

                    if (null != $temp2) {
                        $maxAbsence = array_merge($temp, $maxAbsence);
                        $absenceArray = array_merge($temp2, $absenceArray);
                    }
                }
            }
        }

        return [
            'lophp' => $classInfo,
            'dssvlhp' => $studentList,
            'ttGv' => $teacherInfo,
            'trongso' => $weights,
            'dotnhapdiem' => $gradingPeriod,
            'currentDate' => $currentDate,
            'tsLhp' => $classWeights,
            'max_vangnghi' => $maxAbsence,
            'arr_vangnghi' => $absenceArray,
        ];
    }

    /**
     * Get meeting schedule class list (getTKBLichGap).
     */
    public function getMeetingScheduleData(?object $dto = null)
    {
        $email = session()->get('email');

        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('hienhanh')->get()->toArray();
        $context = $this->applySessionOverrides($dto);
        $currentTerm = (object)$context;

        $teacherInfo = $this->giangvienService->findByEmail($email);

        if (null == $teacherInfo) {
            return ['logout' => true];
        }

        $classList = DB::select("SELECT a.lhp_id, a.id AS id, a.tenlop, a.soluong,a.tuan, a.phong, a.thu, a.tiet, a.ghichu FROM table_lophocphan AS a, table_giangvien AS b WHERE (a.id_gv = b.id OR a.id_gv2 = b.id) AND b.email = ? AND a.hocky = ? AND a.namhoc = ? ORDER BY tenlop ", [$email, $currentTerm->hocky, $currentTerm->id]);

        $namhoc2 = DB::select('SELECT batdaunamhoc FROM table_namhoc_hocky WHERE hienhanh = 1');
        $soluong_map = [];
        $doan_map = [];

        if ($classList) {
            foreach ($classList as $item) {
                // Number of students
                $sl = DB::select('SELECT COUNT(*) AS soluong FROM table_svlophocphan WHERE idlop = ?', [$item->id]);
                $soluong_map[$item->id] = $sl[0]->soluong ?? 0;

                // Is do_an
                $da = DB::select('SELECT COUNT(*) AS num FROM table_doan_caidat WHERE doan_id = ?', [$item->id]);
                $doan_map[$item->id] = $da[0]->num ?? 0;
            }
        }

        return [
            'dsLophp' => $classList,
            'namhoc' => $academicYears,
            'ttGv' => $teacherInfo,
            'nhHienhanh' => $currentTerm,
            'namhoc2' => $namhoc2,
            'soluong_map' => $soluong_map,
            'doan_map' => $doan_map,
        ];
    }
}
