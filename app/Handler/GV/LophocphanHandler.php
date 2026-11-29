<?php

namespace App\Handler\GV;

use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Entity\Lophocphan;
use App\Entity\Namhoc;
use App\Entity\SVlophocphan;
use App\Entity\TrongsoLHP;
use App\Entity\Giaotrinh;
use App\Entity\Dotnhapdiem;
use App\Service\GiangvienService;
use App\Service\LophocphanService;
use stdClass;
use App\DTO\GV\GradingViewDTO;
use App\DTO\GV\AttendanceRecordDTO;
use App\DTO\GV\BatchScoreDTO;
use App\DTO\GV\TeachingMaterialDTO;

use App\Helpers\CacheHelper;
class LophocphanHandler
{
    private GiangvienService $giangvienService;
    private LophocphanService $lophocphanService;

    public function __construct(GiangvienService $giangvienService, LophocphanService $lophocphanService)
    {
        $this->giangvienService = $giangvienService;
        $this->lophocphanService = $lophocphanService;
    }

    /**
     * Standardize academic year and semester retrieval.
     */
    public function applySessionOverrides(?object $dto = null): array
    {
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();
        $namhocId = $nhHienhanh?->id ?? 1;
        $hocky = $nhHienhanh?->hocky ?? 1;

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

    public function saveCheckVangMat(AttendanceRecordDTO $dto)
    {
        if (empty($dto->masv)) {
            return;
        }

        $status = $dto->trangthai ? 1 : 0; // Trang thai: 1 (co phep?), 0 (khong phep?) - Original logic: if isset -> status=1

        $currentDate = $dto->currentDate;
        if (empty($currentDate)) {
            $now = getdate();
            $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'] . ' ' . $now['hours'] . ':' . $now['minutes'] . ':' . $now['seconds'];
        }

        DB::table('table_diemdanh')->insert(
            ['masv' => $dto->masv, 'idlop' => $dto->idlop, 'ngaynghi' => $currentDate, 'ghichu' => '', 'trangthai' => $status]
        );
    }

    public function saveCheckCoMat(AttendanceRecordDTO $dto)
    {
        if (empty($dto->masv)) {
            return;
        }

        $currentDate = $dto->currentDate;
        if (empty($currentDate)) {
            $now = getdate();
            $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];
        }

        DB::table('table_diemdanh')->where(['masv' => $dto->masv, 'idlop' => $dto->idlop])->whereDate('ngaynghi', $currentDate)->delete();
    }

    public function saveCheckPhep(AttendanceRecordDTO $dto)
    {
        if (empty($dto->masv)) {
            return;
        }

        $currentDate = $dto->currentDate;
        if (empty($currentDate)) {
            $now = getdate();
            $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];
        }

        DB::table('table_diemdanh')->where(['masv' => $dto->masv, 'idlop' => $dto->idlop])->whereDate('ngaynghi', $currentDate)->delete();
        DB::table('table_diemdanh')->insert(
            ['masv' => $dto->masv, 'idlop' => $dto->idlop, 'ngaynghi' => $currentDate, 'ghichu' => '', 'trangthai' => 2]
        );
    }

    public function saveCheckDiTre(AttendanceRecordDTO $dto)
    {
        if (empty($dto->masv)) {
            return;
        }

        $currentDate = $dto->currentDate;
        if (empty($currentDate)) {
            $now = getdate();
            $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];
        }

        DB::table('table_diemdanh')->where(['masv' => $dto->masv, 'idlop' => $dto->idlop])->whereDate('ngaynghi', $currentDate)->delete();
        DB::table('table_diemdanh')->insert(
            ['masv' => $dto->masv, 'idlop' => $dto->idlop, 'ngaynghi' => $currentDate, 'ghichu' => '', 'trangthai' => 3]
        );
    }

    public function saveCheckHopLopVangMat(AttendanceRecordDTO $dto)
    {
        if (empty($dto->masv)) {
            return;
        }

        $status = $dto->trangthai ? 1 : 0;

        $currentDate = $dto->currentDate;
        if (empty($currentDate)) {
            $now = getdate();
            $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'] . ' ' . $now['hours'] . ':' . $now['minutes'] . ':' . $now['seconds'];
        }

        DB::table('table_lopsh_diemdanh')->insert(
            ['masv' => $dto->masv, 'hoplop_id' => $dto->idlop, 'ngaynghi' => $currentDate, 'ghichu' => '', 'trangthai' => $status]
        );
    }

    public function saveCheckHopLopCoMat(AttendanceRecordDTO $dto)
    {
        if (empty($dto->masv)) {
            return;
        }

        $currentDate = $dto->currentDate;
        if (empty($currentDate)) {
            $now = getdate();
            $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];
        }

        DB::table('table_lopsh_diemdanh')->where(['masv' => $dto->masv, 'hoplop_id' => $dto->idlop])->whereDate('ngaynghi', $currentDate)->delete();
    }

    public function getDSLHPData($email, ?object $dto = null)
    {
        $teacherInfo = $this->giangvienService->findByEmail($email);

        // Get Namhoc
        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('nambatdau', 'desc')->orderBy('id', 'desc')->get()->toArray();

        $context = $this->applySessionOverrides($dto);
        $currentTerm = (object)$context;

        // Query Lophocphan 1
        $classList = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.id_gv', '=', $teacherInfo->id)
            ->where('table_lophocphan.hocky', $currentTerm->hocky)
            ->where('table_lophocphan.namhoc', $currentTerm->id)
            ->whereNull('table_lophocphan.lhp_id')
            ->orderBy('tenlop')
            ->select('table_lophocphan.id', 'table_lophocphan.chianhom', 'table_lophocphan.trangthai', 'table_lophocphan.khaothi_sokhop', 'table_lophocphan.daotao_sokhop', 'table_lophocphan.lhp_id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'ghichu')->get();

        // Query Lophocphan 2
        $classList2 = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv2')
            ->where('table_lophocphan.id_gv2', '=', $teacherInfo->id)
            ->where('table_lophocphan.hocky', $currentTerm->hocky)
            ->where('table_lophocphan.namhoc', $currentTerm->id)
            ->whereNull('table_lophocphan.lhp_id')
            ->orderBy('tenlop')
            ->select('table_lophocphan.id', 'table_lophocphan.chianhom', 'table_lophocphan.trangthai', 'table_lophocphan.khaothi_sokhop', 'table_lophocphan.daotao_sokhop', 'table_lophocphan.lhp_id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'ghichu')->get();

        $classList = $classList2->merge($classList);

        if (2 == $currentTerm->hocky) {
            $classList2 = DB::table('table_lophocphan')
                ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
                ->where('table_lophocphan.id_gv', '=', $teacherInfo->id)
                ->where('table_lophocphan.hocky', 3)
                ->where('table_lophocphan.namhoc', $currentTerm->id)
                ->whereNull('table_lophocphan.lhp_id')
                ->orderBy('tenlop')
                ->select('table_lophocphan.id', 'table_lophocphan.chianhom', 'table_lophocphan.trangthai', 'table_lophocphan.khaothi_sokhop', 'table_lophocphan.daotao_sokhop', 'table_lophocphan.lhp_id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'ghichu')->get();

            $classList = $classList->merge($classList2);
        }

        $organizedClassList = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_giangvien.email', $email)
            ->where('table_lophocphan.hocky', '<>', $currentTerm->hocky)
            ->where('table_lophocphan.namhoc', '<>', $currentTerm->id)
            ->where('table_lophocphan.trangthai', 0)
            ->whereNotNull('table_lophocphan.khaothi_sokhop')
            ->whereNull('table_lophocphan.lhp_id')
            ->orderBy('tenlop')
            ->select('table_lophocphan.id', 'table_lophocphan.chianhom', 'table_lophocphan.trangthai', 'table_lophocphan.lhp_id', 'tenlop', 'namhoc', 'hocky', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'ghichu')->get();

        return compact('organizedClassList', 'classList', 'namhoc', 'teacherInfo', 'currentTerm');
    }

    public function getDSElearningData($email, ?object $dto = null)
    {
        $teacherInfo = $this->giangvienService->findByEmail($email);

        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->get()->toArray();
        $context = $this->applySessionOverrides($dto);
        $currentTerm = (object)$context;

        $classList = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_giangvien.email', $email)
            ->where('table_lophocphan.hocky', $currentTerm->hocky)
            ->where('table_lophocphan.namhoc', $currentTerm->id)
            ->whereNull('table_lophocphan.lhp_id')
            ->orderBy('tenlop')
            ->select('table_lophocphan.id', 'lhp_id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'ghichu')->get();

        return compact('classList', 'namhoc', 'teacherInfo', 'currentTerm');
    }

    public function saveDiemSingular($masv, $idlophp, $weightName, $scoreValue)
    {
        $scoreValue = str_replace(',', '.', $scoreValue);

        $scoreInfo = SVlophocphan::query()->select('diem_phu', 'diem')
            ->where('masv', $masv)
            ->where('idlop', $idlophp)
            ->first();

        if (!$scoreInfo) {
            return;
        }

        $scoreItems = explode(',', $scoreInfo->diem_phu);

        // Ensure array has enough elements
        while (count($scoreItems) < 5) {
            $scoreItems[] = 0;
        }

        if ('chuyen_can' == $weightName) {
            $scoreItems[0] = $scoreValue;
        }

        if ('bai_tap' == $weightName) {
            $scoreItems[1] = $scoreValue;
        }

        if ('giua_ky' == $weightName) {
            $scoreItems[2] = $scoreValue;
        }

        if ('cuoi_ky' == $weightName) {
            $scoreItems[3] = $scoreValue;
        }

        if ('do_an' == $weightName) {
            $scoreItems[4] = $scoreValue;
        }

        $scoreString = implode(',', $scoreItems);

        DB::update(
            'update table_svlophocphan set diem_phu = ? where masv = ? and idlop = ?',
            [$scoreString, $masv, $idlophp]
        );

        $this->recalculateScore($masv, $idlophp);

        return 1;
    }

    public function saveDiemMultiple(BatchScoreDTO $dto)
    {
        if (empty($dto->studentIdsString) || empty($dto->idlop)) {
            return;
        }

        $studentIdsArray = explode('_', $dto->studentIdsString);

        foreach ($studentIdsArray as $masv) {
            if ('' == $masv) {
                continue;
            }
            $this->recalculateScore($masv, $dto->idlop);
        }
    }

    public function saveDiemFromDiemDanh(BatchScoreDTO $dto)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        $studentIds = explode('_', $dto->studentIdsString);
        $scores = explode('_', $dto->scoresString);
        $idlop = $dto->idlop;

        for ($i = 0; $i < count($studentIds); $i++) {
            $masv = $studentIds[$i];
            $diem = $scores[$i];

            if ('' == $masv || '' == $diem) {
                continue;
            }

            $diem = str_replace(',', '.', $diem);

            $scoreInfo = SVlophocphan::query()->select('diem_phu', 'diem')
                ->where('masv', $masv)
                ->where('idlop', $idlop)
                ->first();

            if (!$scoreInfo) {
                continue;
            }

            $scoreItems = explode(',', $scoreInfo->diem_phu);

            if (isset($scoreItems[0])) {
                $scoreItems[0] = $diem;
            } else {
                $scoreItems = [$diem];
            }

            $scoreString = implode(',', $scoreItems);

            DB::update(
                'update table_svlophocphan set diem_phu = ? where masv = ? and idlop = ?',
                [$scoreString, $masv, $idlop]
            );

            $this->recalculateScore($masv, $idlop);
        }

        return 1;
    }

    private function recalculateScore($masv, $idlop)
    {
        $scoreInfo = SVlophocphan::query()->select('diem_phu')
            ->where('masv', $masv)
            ->where('idlop', $idlop)
            ->first();

        if (!$scoreInfo) {
            return;
        }

        $scoreItems = explode(',', $scoreInfo->diem_phu);
        $score10 = 0;

        $lhpWeights = TrongsoLHP::select('id', 'trongso', 'id_trongso')
            ->where('id_lhp', $idlop)
            ->orderBy('id_trongso')
            ->get()->toArray();

        foreach ($lhpWeights as $weightItem) {
            $idx = (int)$weightItem['id_trongso'] - 1;
            $val = isset($scoreItems[$idx]) ? (float)$scoreItems[$idx] : 0;
            $score10 += $weightItem['trongso'] * round($val, 1);
        }
        $score10 = round($score10, 1);

        if ($score10 < 4) {
            $scoreChar = 'F';
            $score4 = 0;
        } elseif ($score10 < 5.5 && $score10 >= 4) {
            $scoreChar = 'D';
            $score4 = 1;
        } elseif ($score10 < 7 && $score10 >= 5.5) {
            $scoreChar = 'C';
            $score4 = 2;
        } elseif ($score10 < 8.5 && $score10 >= 7) {
            $scoreChar = 'B';
            $score4 = 3;
        } else {
            $scoreChar = 'A';
            $score4 = 4;
        }

        DB::update(
            'update table_svlophocphan set diemt10 = ?, diemchu =? ,diemt4=? where masv = ? and idlop = ?',
            [$score10, $scoreChar, $score4, $masv, $idlop]
        );
    }

    public function getGradingViewData(GradingViewDTO $dto, $id)
    {
        if ('' == $dto->nhap) {
            return null;
        }

        $email = session()->get('emailgv');
        $adminEmail = session()->get('emailkhaothi');

        // Check authentication
        if ((!Auth::check() && null == session()->get('emailgv'))) {
            if ('' == $adminEmail) {
                return ['redirect' => '/gv/'];
            }
        }

        $now = getdate();
        $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];

        $context = $this->applySessionOverrides($dto);
        $currentTerm = (object)$context;

        $currentTermConfig = DB::select('SELECT namhoc, hocky FROM table_namhoc_hocky_hienhanh  WHERE email = ? ', [session()->get('email')]);

        if (count($currentTermConfig) > 0) {
            session()->put('namhoc', $currentTermConfig[0]->namhoc);
            session()->put('hocky', $currentTermConfig[0]->hocky);
            $currentTerm->id = $currentTermConfig[0]->namhoc;
            $currentTerm->hocky = $currentTermConfig[0]->hocky;
        }

        $classInfo = null;
        $teacherInfo = null;

        if ('' != $adminEmail) {
            if ($email) {
                $teacherInfo = $this->giangvienService->findByEmail($email);
            }
            $classInfo = $this->lophocphanService->findById($id, ['id', 'tenlop', 'id_gv', 'id_gv2', 'namhoc', 'hocky', 'trangthai']);
        } else {
            if (null != $email) {
                $teacherInfo = $this->giangvienService->findByEmail($email);

                $classInfo = $this->lophocphanService->findById($id, ['id', 'tenlop', 'id_gv', 'id_gv2', 'namhoc', 'hocky', 'trangthai', 'lhp_id']);

                if (!$classInfo) {
                    return null;
                }

                if ('' != $classInfo->lhp_id) {
                    return null; // Equivalent to exit() in controller
                }

                $currentYear = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky')->where('hienhanh', 1)->get()->first();

                if ($classInfo->namhoc != $currentYear->id || $classInfo->hocky != $currentYear->hocky) {
                    if (1 == $classInfo->trangthai) {
                        return ['error' => 'Liên hệ với Phòng Khảo thí & ĐBCLGD để thực hiện thao tác trong quá khứ hoặc mở điểm'];
                    }
                }

                try {
                    if ($classInfo->id_gv != $teacherInfo->id) {
                        if ('' == $adminEmail && ('' == $classInfo->id_gv2 || $classInfo->id_gv2 != $teacherInfo->id)) {
                            return null;
                        }
                    }
                } catch (\Exception $e) {
                    if ('' == $adminEmail) {
                        return null;
                    }
                }
            }
        }

        if (!$classInfo) {
            return null;
        }

        // Skip grade lock for admin/khaothi users — they can always access
        $isAdminOrKhaothi = !empty(session()->get('emailkhaothi')) || !empty(session()->get('emailadmin'));

        if (!$isAdminOrKhaothi) {
            $redirectUrl = $this->checkGradingLock($dto->nhap, $id);

            if ($redirectUrl) {
                if (isset($redirectUrl['flash_message'])) {
                    Session::flash('flash_message', $redirectUrl['flash_message']);

                    return ['redirect' => $redirectUrl['redirect']];
                }

                return ['redirect' => $redirectUrl];
            }
        }

        $gradingPeriod = Dotnhapdiem::select('id', 'tendot', 'idlop', 'trongso', 'ngaybatdau', 'ngayketthuc')->first();

        // Check tuition lock status
        $tuitionStatus = CacheHelper::get('config/hocphi_khoahethong.json');
        $lockTime = 0;

        if (null != $tuitionStatus) {
            $lockTime = strtotime($tuitionStatus[0]->thoigiankhoa);
        }

        $studentListQuery = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_svlophocphan.idlop', $id)
            ->groupBy('table_svlophocphan.masv')
            ->orderBy('table_sinhvien.ten')
            ->orderBy('table_sinhvien.hodem')
            ->orderBy('table_svlophocphan.masv')
            ->select('table_svlophocphan.masv', 'table_sinhvien.email', 'table_svlophocphan.trangthai', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_lopsh.tenlop', 'table_svlophocphan.diem', 'table_svlophocphan.diem_phu', 'table_svlophocphan.diemchu', 'table_svlophocphan.diemt10', 'table_svlophocphan.ghichu', 'table_svlophocphan.lanhoc', 'table_svlophocphan.hocphan_id')
            ->whereRaw('table_svlophocphan.masv NOT IN ("SELECT masv FROM table_hocvu_ketqua")');

        $studentList = $studentListQuery->get()->toArray();

        // Get Tuition Exemptions/Extensions
        $exemptionList = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->join('table_hocphi_miengiam', 'table_hocphi_miengiam.masv', '=', 'table_sinhvien.masv')
            ->leftjoin('table_hocphi', 'table_hocphi.masv', '=', 'table_svlophocphan.masv')
            ->where('table_svlophocphan.idlop', $id)
            ->where('table_svlophocphan.trangthai', '1')
            ->where('table_hocphi_miengiam.namhoc', $currentTerm->id)
            ->where('table_hocphi_miengiam.hocky', $currentTerm->hocky)
            ->orderBy('table_svlophocphan.masv')
            ->select('table_svlophocphan.masv', 'table_sinhvien.email', 'table_svlophocphan.namhoc', 'table_svlophocphan.hocky', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.ngaysinh', 'table_lopsh.tenlop', 'table_svlophocphan.diem', 'table_svlophocphan.diem_phu', 'table_svlophocphan.diemchu', 'table_svlophocphan.diemt10', 'table_hocphi.trangthai', 'table_svlophocphan.ghichu', 'table_svlophocphan.lanhoc', 'table_svlophocphan.hocphan_id')
            ->distinct('masv')
            ->get()->toArray();

        $extensionList = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->join('table_hocphi_giahan', 'table_hocphi_giahan.masv', '=', 'table_sinhvien.masv')
            ->leftjoin('table_hocphi', 'table_hocphi.masv', '=', 'table_svlophocphan.masv')
            ->where('table_svlophocphan.idlop', $id)
            ->where('table_hocphi_giahan.namhoc', $currentTerm->id)
            ->where('table_hocphi_giahan.hocky', $currentTerm->hocky)
            ->where('table_svlophocphan.trangthai', '1')
            ->orderBy('table_svlophocphan.masv')
            ->select('table_svlophocphan.masv', 'table_sinhvien.email', 'table_svlophocphan.namhoc', 'table_svlophocphan.hocky', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.ngaysinh', 'table_lopsh.tenlop', 'table_svlophocphan.diem', 'table_svlophocphan.diem_phu', 'table_svlophocphan.diemchu', 'table_svlophocphan.diemt10', 'table_hocphi.trangthai', 'table_svlophocphan.ghichu', 'table_svlophocphan.lanhoc', 'table_svlophocphan.hocphan_id')
            ->distinct('masv')
            ->get()->toArray();

        // Merge Logic
        $studentIdArray = array_column($studentList, 'masv');

        foreach ($exemptionList as $key => $item) {
            if (in_array($item->masv, $studentIdArray)) {
                foreach ($studentList as $sv) {
                    if ($sv->masv == $item->masv && '1' == $sv->lanhoc) {
                        $sv->ghichu = 'Đối tượng miễn giảm<br/>';
                        break;
                    }
                }
                unset($exemptionList[$key]);
            }
        }

        foreach ($extensionList as $key => $item) {
            if (in_array($item->masv, $studentIdArray)) {
                foreach ($studentList as $sv) {
                    if ($sv->masv == $item->masv && '1' == $sv->lanhoc) {
                        $sv->ghichu = 'Đối tượng gia hạn<br/>';
                        break;
                    }
                }
                unset($extensionList[$key]);
            }
        }

        $studentList = array_merge($studentList, $exemptionList, $extensionList);

        $weights = DB::table('table_trongso_lhp')
            ->join('table_trongso', 'table_trongso.id', '=', 'table_trongso_lhp.id_trongso')
            ->where('table_trongso_lhp.trongso', '<>', 0)
            ->where('table_trongso_lhp.id_lhp', $id)
            ->orderBy('table_trongso_lhp.id_trongso')
            ->select('table_trongso.matrongso', 'table_trongso_lhp.trongso', 'table_trongso_lhp.trongso AS trongsothat', 'tentrongso', 'table_trongso.id')
            ->get();

        $lhpWeights = TrongsoLHP::select('id', 'id_trongso', 'trongso')->where('id_lhp', $id)->where('trongso', '<>', 0)->orderBy('id_trongso')->get()->toArray();

        // Calculate absentee statistics
        $maxAbsence = DB::select("SELECT COUNT(DISTINCT(DATE(ngaynghi))) AS maxnghi, a.idlop, b.id_hocphan, b.lhp_id, tenlop, b.hocky, b.namhoc FROM  table_diemdanh AS a, table_lophocphan AS b WHERE a.idlop = b.id AND a.idlop = $id AND (a.trangthai = 0 OR a.trangthai = 1)");

        $absenceList = DB::select("SELECT b.masv, b.ngaynghi, b.trangthai FROM table_lophocphan a, table_diemdanh AS b WHERE a.id = b.idlop AND a.id= $id AND (b.trangthai = 0 OR b.trangthai = 2 OR b.trangthai = 3)");

        if (count($maxAbsence) > 0) {
            $name1 = $maxAbsence[0]->tenlop;
            $name2 = $maxAbsence[0]->tenlop . '_';

            if ('' == $maxAbsence[0]->lhp_id) {
                // Determine theory or practice based on class name/structure logic from controller
                $otherClasses = DB::select('SELECT id FROM table_lophocphan WHERE id_hocphan = ' . $maxAbsence[0]->id_hocphan . ' AND hocky = ' . $currentTerm->hocky . ' AND namhoc = ' . $currentTerm->id . " AND (tenlop LIKE '$name1' OR tenlop like '$name2') AND (trangthai = 0 OR trangthai = 2 OR trangthai = 3) AND lhp_id <> ''");

                foreach ($otherClasses as $otherClassId) {
                    $tempAbsence = DB::select("SELECT COUNT(DISTINCT(DATE(ngaynghi))) AS maxnghi, a.idlop, b.id_hocphan, b.lhp_id FROM  table_diemdanh AS a, table_lophocphan AS b WHERE a.idlop = b.id AND a.idlop = $otherClassId->id AND (a.trangthai = 0 OR a.trangthai = 2 OR a.trangthai = 3) AND b.tenlop NOT LIKE '%Nhóm%' ");

                    $tempAbsenceList = DB::select("SELECT b.masv, b.ngaynghi, b.trangthai FROM table_lophocphan a, table_diemdanh AS b WHERE a.id = b.idlop AND a.id= $otherClassId->id AND (b.trangthai = 0 OR b.trangthai = 2 OR b.trangthai = 3) AND a.tenlop NOT LIKE '%Nhóm%'");

                    if (null != $tempAbsenceList) {
                        $maxAbsence = array_merge($tempAbsence, $maxAbsence);
                        $absenceList = array_merge($tempAbsenceList, $absenceList);
                    }
                }
            }
        }

        $examAbsenceList = DB::select('SELECT masv FROM table_hoanthi WHERE idlop = ?', [$id]);

        $req = $dto;

        return compact('lockTime', 'classInfo', 'studentList', 'teacherInfo', 'weights', 'gradingPeriod', 'currentDate', 'lhpWeights', 'maxAbsence', 'absenceList', 'examAbsenceList', 'req');
    }

    private function checkGradingLock($type, $id)
    {
        if ('ck' == $type) {
            $scoreLock = DB::select('SELECT khoacuoiky_giahan FROM table_khaothi_khoanhapdiem WHERE idlop = ? AND xacnhancuoiky is not null ', [$id]);

            if ($scoreLock) {
                $finalTermExtension = Carbon::parse($scoreLock[0]->khoacuoiky_giahan);
                $extensionTime = strtotime($finalTermExtension);

                if (time() > $extensionTime + 24 * 3600) {
                    return '/gv/bang-diem-cuoi-ky/' . $id;
                }
            } else {
                return '/gv/bang-diem-cuoi-ky/' . $id;
            }
        } elseif ('tp' == $type) {
            $scoreLock = DB::select('SELECT khoathanhphan_giahan FROM table_khaothi_khoanhapdiem WHERE idlop = ? AND xacnhanthanhphan is not null ', [$id]);

            if ($scoreLock) {
                $componentExtension = Carbon::parse($scoreLock[0]->khoathanhphan_giahan);
                $extensionTime = strtotime($componentExtension);

                if (time() > $extensionTime + 24 * 3600) {
                    return ['flash_message' => 'Bạn đã thực hiện xác nhận khóa nhập điểm thành phần.<br/>GV không được phép chỉnh sửa điểm khi đã bấm xác nhận.<br/>Nếu GV muốn chỉnh sửa điểm thì phải có Đơn được xác nhận từ Trưởng Khoa.', 'redirect' => '/gv/lophp'];
                } else {
                    return '/gv/bang-diem-giua-ky/' . $id;
                }
            } else {
                return '/gv/lophp';
            }
        } elseif ('gk' == $type) {
            $scoreLock = DB::select('SELECT khoagiuaky_giahan FROM table_khaothi_khoanhapdiem WHERE idlop = ? AND xacnhangiuaky is not null ', [$id]);

            if ($scoreLock) {
                $midTermExtension = Carbon::parse($scoreLock[0]->khoagiuaky_giahan);
                $extensionTime = strtotime($midTermExtension);

                if (time() > $extensionTime + 24 * 3600) {
                    return ['flash_message' => 'Bạn đã thực hiện xác nhận khóa nhập điểm giữa kỳ.<br/>GV không được phép chỉnh sửa điểm khi đã bấm xác nhận.<br/>Nếu GV muốn chỉnh sửa điểm thì phải có Đơn được xác nhận từ Trưởng Khoa.', 'redirect' => '/gv/lophp'];
                } else {
                    return '/gv/bang-diem-giua-ky/' . $id;
                }
            } else {
                return ['flash_message' => 'Bạn đã thực hiện xác nhận khóa nhập điểm giữa kỳ.<br/>GV không được phép chỉnh sửa điểm khi đã bấm xác nhận.<br/>Nếu GV muốn chỉnh sửa điểm thì phải có Đơn được xác nhận từ Trưởng Khoa.', 'redirect' => '/gv/lophp'];
            }
        }

        return null; // No lock redirect
    }

    public function getTeachingMaterialsData($email)
    {
        $teacherInfo = $this->giangvienService->findByEmail($email);

        if (!$teacherInfo) {
            return ['redirect' => '/gv/'];
        }

        $materialList = Giaotrinh::select('id', 'tengiaotrinh', 'hocphan', 'mota', 'link', 'created_at')
            ->where('id_gv', $teacherInfo->id)
            ->where('trangthai', 0)->get()->toArray();

        return compact('teacherInfo', 'materialList');
    }

    public function getTeachingMaterialsAddData($email)
    {
        $teacherInfo = $this->giangvienService->findByEmail($email);

        return compact('teacherInfo');
    }

    public function handleTeachingMaterialCreation(TeachingMaterialDTO $dto, $email)
    {
        $teacherInfo = $this->giangvienService->findByEmail($email);

        $giaotrinh = new Giaotrinh();
        $giaotrinh->tengiaotrinh = $dto->giaotrinh;
        $giaotrinh->hocphan = $dto->hocphan;
        $giaotrinh->mota = $dto->mota;
        $giaotrinh->id_gv = $teacherInfo->id;

        if ($dto->files) {
            $file = $dto->files;
            $destinationPath = base_path() . '/public/upload/gv/giaotrinh/';

            $fileName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $fileName2 = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $giaotrinh->link = $fileName2;
            $file->move($destinationPath, $fileName . '.' . $extension);
        }
        $giaotrinh->save();

        return true;
    }

    public function handleTeachingMaterialDeletion($id)
    {
        $giaotrinh = Giaotrinh::find($id);

        if ($giaotrinh) {
            $giaotrinh->delete();

            return true;
        }

        return false;
    }

    public function getTeachingMaterialEditData($id, $email)
    {
        $teacherInfo = $this->giangvienService->findByEmail($email);

        try {
            $material = Giaotrinh::findOrFail($id)->toArray();
        } catch (\Exception $e) {
            return null;
        }

        return compact('id', 'material', 'teacherInfo');
    }

    public function handleTeachingMaterialUpdate(TeachingMaterialDTO $dto, $id)
    {
        $giaotrinh = Giaotrinh::find($id);

        if (!$giaotrinh) {
            return false;
        }

        $giaotrinh->tengiaotrinh = $dto->giaotrinh;
        $giaotrinh->hocphan = $dto->hocphan;
        $giaotrinh->mota = $dto->mota;

        if ($dto->files) {
            $file = $dto->files;
            $destinationPath = base_path() . '/public/upload/gv/giaotrinh/';

            $fileName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $fileName2 = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $giaotrinh->link = $fileName2;
            $file->move($destinationPath, $fileName . '.' . $extension);
        }

        $giaotrinh->save();

        return true;
    }

    public function getEmailToMaSV($listEmail)
    {
        $emails = explode('_', strtolower($listEmail));
        $response = '';

        foreach ($emails as $e) {
            if ('' == $e) {
                continue;
            }
            $sv = DB::select('SELECT masv FROM table_sinhvien WHERE email = ?', [$e]);

            if (count($sv) > 0) {
                $response .= $sv[0]->masv . '<br/>';
            }
        }

        return $response;
    }

    public function getMaSVToEmail($listMasv)
    {
        $masvs = explode(',', strtolower($listMasv));
        $response = '';

        foreach ($masvs as $e) {
            if ('' == $e) {
                continue;
            }
            $sv = DB::select('SELECT email FROM table_sinhvien WHERE masv = ?', [$e]);

            if (count($sv) > 0) {
                $response .= $sv[0]->email . ',<br/>';
            }
        }

        return $response;
    }

    public function getLopHocPhanByHocKyNamHoc($hocky, $namhoc, $gvId)
    {
        return DB::table('table_lophocphan')
            ->where(function ($query) use ($gvId) {
                $query->where('id_gv', $gvId)
                    ->orWhere('id_gv2', $gvId);
            })
            ->where('hocky', $hocky)
            ->where('namhoc', $namhoc)
            ->whereNull('lhp_id')
            ->orderBy('tenlop')
            ->select('id', 'chianhom', 'trangthai', 'khaothi_sokhop', 'daotao_sokhop', 'lhp_id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'ghichu')
            ->get();
    }

    public function getAjaxScheduleRows($hocky, $namhoc, $gvId, $page)
    {
        $classList = $this->getLopHocPhanByHocKyNamHoc($hocky, $namhoc, $gvId);
        $htmlClassList = '';
        $stt = 1;

        foreach ($classList as $item) {
            // Manual URL construction to match controller action logic
            // action('LophocphanController@getNhapdiem', $item->id) -> /gv/nhap-diem-lophocphan/{id}
            // action('LophocphanController@getDSSVLHP', $item->id) -> /gv/danh-sach-sinh-vien-lophocphan/{id}

            // We'll use relative paths assuming routes are stable
            $urlNhapdiem = '/gv/nhap-diem-lophocphan/' . $item->id;
            $urlDiemdanh = '/gv/danh-sach-sinh-vien-lophocphan/' . $item->id;

            $htmlClassList .= '<tr class="even pointer">';
            $htmlClassList .= '<td class=" " align="center">' . $stt++ . '</td>';
            $htmlClassList .= '<td class=" ">' . $item->tenlop . '</td>';
            $htmlClassList .= '<td class=" ">' . $item->soluong . '</td>';
            $htmlClassList .= '<td class=" ">Tuần' . $item->tuan . ' <br />Phòng ' . $item->phong . '<br /> Thứ ' . $item->thu . '<br> Tiết ' . $item->tiet . '</td>';

            if (1 == $page) {
                $htmlClassList .= '<td class=" "><code><a href="' . $urlNhapdiem . '" name="diem">Nhập điểm</a></code></td>';
            } elseif (2 == $page) {
                $htmlClassList .= '<td class=" "><a href="' . $urlDiemdanh . '" name="diem">Điểm danh</a></td>';
            }
            $htmlClassList .= '</tr>';
        }

        return $htmlClassList;
    }

    public function getStudentVoteData($masv)
    {
        if (null == session()->get('emailgv')) {
            return ['redirect' => '/gv/'];
        }

        $currentTerm = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        if (session()->get('hocky')) {
            $currentTerm->hocky = session()->get('hocky');
        }

        if (session()->get('namhoc')) {
            $currentTerm->id = session()->get('namhoc');
        }

        $ttSv = DB::table('table_sinhvien')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->join('table_nganh', 'table_nganh.id', '=', 'table_sinhvien.nganh_id')
            ->join('table_khoahoc', 'table_khoahoc.id', '=', 'table_sinhvien.khoahoc_id')
            ->where('table_sinhvien.masv', $masv)
            ->select('masv', 'hodem', 'ten', 'ngaysinh', 'tenlop', 'tennganh', 'khoahoc', 'nganh_id')->first();

        $khoiluong = DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_svlophocphan.namhoc', $currentTerm->id)
            ->where('table_svlophocphan.hocky', $currentTerm->hocky)
            ->whereNull('table_lophocphan.lhp_id')
            ->select(DB::raw('SUM(table_hocphan.sotc) as sotc, COUNT(table_hocphan.id) as sohocphan'))->first();

        $tkb = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $currentTerm->id)
            ->where('table_lophocphan.hocky', $currentTerm->hocky)
            ->select('table_lophocphan.tenlop', 'table_hocphan.sotc', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_giangvien.chucdanh', 'tuan', 'phong', 'thu', 'tiet')
            ->orderBy('table_lophocphan.tenlop')
            ->get();

        $nhHienhanh = $currentTerm;

        return compact('ttSv', 'khoiluong', 'tkb', 'nhHienhanh');
    }

    public function getClassVoteData($id)
    {
        if (null == session()->get('emailgv')) {
            return ['redirect' => '/gv/'];
        }

        $currentTerm = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        if (session()->get('hocky')) {
            $currentTerm->hocky = session()->get('hocky');
        }

        if (session()->get('namhoc')) {
            $currentTerm->id = session()->get('namhoc');
        }

        $ttSv = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_svlophocphan.masv')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->join('table_nganh', 'table_nganh.id', '=', 'table_sinhvien.nganh_id')
            ->join('table_khoahoc', 'table_khoahoc.id', '=', 'table_sinhvien.khoahoc_id')
            ->where('table_lopsh.id', $id)
            ->where('table_svlophocphan.namhoc', $currentTerm->id)
            ->where('table_svlophocphan.hocky', $currentTerm->hocky)
            ->whereNull('table_lophocphan.lhp_id')
            ->groupBy('table_sinhvien.masv')
            ->select('table_sinhvien.masv', 'hodem', 'ten', 'ngaysinh', 'table_lopsh.tenlop', 'tennganh', 'khoahoc', DB::raw('SUM(table_hocphan.sotc) as sotc, COUNT(table_hocphan.id) as sohocphan'))->get();

        $masvs = $ttSv->pluck('masv')->toArray();

        $tkbList = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->whereIn('table_svlophocphan.masv', $masvs)
            ->where('table_lophocphan.namhoc', $currentTerm->id)
            ->where('table_lophocphan.hocky', $currentTerm->hocky)
            ->whereNull('table_lophocphan.lhp_id')
            ->select('table_svlophocphan.masv', 'table_lophocphan.tenlop', 'table_hocphan.sotc', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_giangvien.chucdanh', 'tuan', 'phong', 'thu', 'tiet')
            ->orderBy('table_lophocphan.tenlop')
            ->get()
            ->groupBy('masv');

        foreach ($ttSv as $student) {
            $student->tkb = isset($tkbList[$student->masv]) ? $tkbList[$student->masv] : [];
        }

        $nhHienhanh = $currentTerm;

        return compact('ttSv', 'nhHienhanh');
    }

    public function getMakeupGradingViewData($id)
    {
        $email = session()->get('emailgv');
        $adminEmail = session()->get('emailkhaothi');

        // Check authentication
        if ((!Auth::check() && null == session()->get('emailgv'))) {
            if ('' == $adminEmail) {
                return ['redirect' => '/gv/'];
            }
        }

        $now = getdate();
        $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];

        $currentTerm = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();
        $currentTermConfig = DB::select('SELECT namhoc, hocky FROM table_namhoc_hocky_hienhanh  WHERE email = ? ', [session()->get('email')]);

        if (count($currentTermConfig) > 0) {
            session()->put('namhoc', $currentTermConfig[0]->namhoc);
            session()->put('hocky', $currentTermConfig[0]->hocky);
            $currentTerm->id = $currentTermConfig[0]->namhoc;
            $currentTerm->hocky = $currentTermConfig[0]->hocky;
        }

        $teacherInfo = null;
        $classInfo = null;

        if ('' != $adminEmail) {
            if ($email) {
                $teacherInfo = $this->giangvienService->findByEmail($email);
            }
            $classInfo = $this->lophocphanService->findById($id, ['id', 'tenlop', 'id_gv', 'id_gv2', 'namhoc', 'hocky', 'trangthai']);
        } else {
            if (null != $email) {
                $teacherInfo = $this->giangvienService->findByEmail($email);

                $classInfo = $this->lophocphanService->findById($id, ['id', 'tenlop', 'id_gv', 'id_gv2', 'namhoc', 'hocky', 'trangthai', 'lhp_id']);

                if (!$classInfo) {
                    return null;
                }

                if ('' != $classInfo->lhp_id) {
                    return null;
                }

                $currentYear = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky')->where('hienhanh', 1)->get()->first();

                try {
                    if ($classInfo->id_gv != $teacherInfo->id) {
                        if ('' == $adminEmail && ('' == $classInfo->id_gv2 || $classInfo->id_gv2 != $teacherInfo->id)) {
                            return null;
                        }
                    }
                } catch (\Exception $e) {
                    if ('' == $adminEmail) {
                        return null;
                    }
                }
            } else {
                return ['redirect' => '/gv/'];
            }
        }

        if (!$classInfo) {
            return null;
        }

        $lockStatus = DB::select('SELECT thoigiankhoa FROM table_hocphi_thoigiankhoa WHERE namhoc = ' . $currentTerm->id . ' AND hocky = ' . $currentTerm->hocky);

        $studentsWithMakeupExam = DB::select('SELECT masv FROM table_hoanthi WHERE idlop=?', [$id]);
        $makeupExamStudentIds = [];

        foreach ($studentsWithMakeupExam as $cc) {
            $makeupExamStudentIds[] = $cc->masv;
        }

        $studentList = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_svlophocphan.idlop', $id)
            ->whereIn('table_svlophocphan.masv', $makeupExamStudentIds)
            ->groupBy('table_svlophocphan.masv')
            ->orderBy('table_sinhvien.ten')
            ->orderBy('table_sinhvien.hodem')
            ->orderBy('table_svlophocphan.masv')
            ->select('table_svlophocphan.masv', 'table_sinhvien.email', 'table_svlophocphan.trangthai', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_lopsh.tenlop', 'table_svlophocphan.diem', 'table_svlophocphan.diem_phu', 'table_svlophocphan.diemchu', 'table_svlophocphan.diemt10', 'table_svlophocphan.ghichu', 'table_svlophocphan.lanhoc', 'table_svlophocphan.hocphan_id')
            ->whereRaw('table_svlophocphan.masv NOT IN ("SELECT masv FROM table_hocvu_ketqua")')
            ->get()->toArray();

        $exemptionList = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->join('table_hocphi_miengiam', 'table_hocphi_miengiam.masv', '=', 'table_sinhvien.masv')
            ->leftjoin('table_hocphi', 'table_hocphi.masv', '=', 'table_svlophocphan.masv')
            ->where('table_svlophocphan.idlop', $id)
            ->where('table_svlophocphan.trangthai', '1')
            ->where('table_hocphi_miengiam.namhoc', $currentTerm->id)
            ->where('table_hocphi_miengiam.hocky', $currentTerm->hocky)
            ->orderBy('table_svlophocphan.masv')
            ->select('table_svlophocphan.masv', 'table_sinhvien.email', 'table_svlophocphan.namhoc', 'table_svlophocphan.hocky', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.ngaysinh', 'table_lopsh.tenlop', 'table_svlophocphan.diem', 'table_svlophocphan.diem_phu', 'table_svlophocphan.diemchu', 'table_svlophocphan.diemt10', 'table_hocphi.trangthai', 'table_svlophocphan.ghichu', 'table_svlophocphan.lanhoc', 'table_svlophocphan.hocphan_id')
            ->distinct('masv')
            ->get()->toArray();

        $extensionList = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->join('table_hocphi_giahan', 'table_hocphi_giahan.masv', '=', 'table_sinhvien.masv')
            ->leftjoin('table_hocphi', 'table_hocphi.masv', '=', 'table_svlophocphan.masv')
            ->where('table_svlophocphan.idlop', $id)
            ->where('table_hocphi_giahan.namhoc', $currentTerm->id)
            ->where('table_hocphi_giahan.hocky', $currentTerm->hocky)
            ->where('table_svlophocphan.trangthai', '1')
            ->orderBy('table_svlophocphan.masv')
            ->select('table_svlophocphan.masv', 'table_sinhvien.email', 'table_svlophocphan.namhoc', 'table_svlophocphan.hocky', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.ngaysinh', 'table_lopsh.tenlop', 'table_svlophocphan.diem', 'table_svlophocphan.diem_phu', 'table_svlophocphan.diemchu', 'table_svlophocphan.diemt10', 'table_hocphi.trangthai', 'table_svlophocphan.ghichu', 'table_svlophocphan.lanhoc', 'table_svlophocphan.hocphan_id')
            ->distinct('masv')
            ->get()->toArray();

        $studentIdArray = array_map(function ($ds) {
            return $ds->masv;
        }, $studentList);

        foreach ($exemptionList as $key => $item) {
            if (in_array($item->masv, $studentIdArray)) {
                foreach ($studentList as $sv) {
                    if ($sv->masv == $item->masv && '1' == $sv->lanhoc) {
                        $sv->ghichu = 'Đối tượng miễn giảm<br/>';
                        break;
                    }
                }
                unset($exemptionList[$key]);
            }
        }

        foreach ($extensionList as $key => $item) {
            if (in_array($item->masv, $studentIdArray)) {
                foreach ($studentList as $sv) {
                    if ($sv->masv == $item->masv && '1' == $sv->lanhoc) {
                        $sv->ghichu = 'Đối tượng gia hạn<br/>';
                        break;
                    }
                }
                unset($extensionList[$key]);
            }
        }
        $studentList = array_merge($studentList, $exemptionList, $extensionList);

        $weights = DB::table('table_trongso_lhp')
            ->join('table_trongso', 'table_trongso.id', '=', 'table_trongso_lhp.id_trongso')
            ->where('table_trongso_lhp.trongso', '<>', 0)
            ->where('table_trongso_lhp.id_lhp', $id)
            ->orderBy('table_trongso_lhp.id_trongso')
            ->select('table_trongso.matrongso', 'table_trongso_lhp.trongso', 'table_trongso_lhp.trongso AS trongsothat', 'tentrongso', 'table_trongso.id')
            ->get();

        $lhpWeights = TrongsoLHP::select('id', 'id_trongso', 'trongso')->where('id_lhp', $id)->where('trongso', '<>', 0)->orderBy('id_trongso')->get()->toArray();

        $maxAbsence = DB::select("SELECT COUNT(DISTINCT(DATE(ngaynghi))) AS maxnghi, a.idlop, b.id_hocphan, b.lhp_id, tenlop, b.hocky, b.namhoc FROM  table_diemdanh AS a, table_lophocphan AS b WHERE a.idlop = b.id AND a.idlop = $id AND (a.trangthai = 0 OR a.trangthai = 1)");
        $absenceList = DB::select("SELECT b.masv, COUNT(DISTINCT(DATE(ngaynghi))) AS 'solannghihoc', b.masv FROM table_lophocphan a, table_diemdanh AS b WHERE a.id = b.idlop AND a.id= $id AND b.trangthai = 0 GROUP BY b.masv");

        if (count($maxAbsence) > 0) {
            $name1 = $maxAbsence[0]->tenlop;
            $name2 = $maxAbsence[0]->tenlop . '_';

            if ('' == $maxAbsence[0]->lhp_id) {
                $otherClasses = DB::select('SELECT id FROM table_lophocphan WHERE id_hocphan = ' . $maxAbsence[0]->id_hocphan . ' AND hocky = ' . $maxAbsence[0]->hocky . ' AND namhoc = ' . $maxAbsence[0]->namhoc . " AND (tenlop LIKE '$name1' OR tenlop like '$name2') AND trangthai = 0 AND lhp_id <> ''");

                foreach ($otherClasses as $otherClassId) {
                    $tempAbsence = DB::select("SELECT COUNT(DISTINCT(DATE(ngaynghi))) AS maxnghi, a.idlop, b.id_hocphan, b.lhp_id, tenlop, b.hocky, b.namhoc FROM  table_diemdanh AS a, table_lophocphan AS b WHERE a.idlop = b.id AND a.idlop = $otherClassId->id AND a.trangthai = 0 AND b.tenlop NOT LIKE '%Nhóm%' ");
                    $maxAbsence = array_merge($tempAbsence, $maxAbsence);
                    $tempAbsenceList = DB::select("SELECT b.masv, COUNT(DISTINCT(DATE(ngaynghi))) AS 'solannghihoc', b.masv FROM table_lophocphan a, table_diemdanh AS b WHERE a.id = b.idlop AND a.id= $otherClassId->id AND b.trangthai = 0 GROUP BY b.masv");

                    if ($tempAbsenceList) {
                        foreach ($absenceList as $a) {
                            foreach ($tempAbsenceList as $t) {
                                if ($t->masv == $a->masv) {
                                    $a->solannghihoc += $t->solannghihoc;
                                    break;
                                }
                            }
                        }
                    }
                }
            }
        }

        $gradingPeriod = Dotnhapdiem::select('id', 'tendot', 'idlop', 'trongso', 'ngaybatdau', 'ngayketthuc')->first();

        return compact('gradingPeriod', 'classInfo', 'studentList', 'teacherInfo', 'weights', 'currentDate', 'lhpWeights', 'maxAbsence', 'absenceList');
    }

    public function getGradingOverviewData()
    {
        $user = Auth::user()->username;
        $teacherInfo = $this->giangvienService->findByUsername($user);

        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->get()->toArray();

        $classList = Lophocphan::query()->select('id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'ghichu')
            ->orderBy('tenlop')
            ->get()
            ->toArray();

        return compact('classList', 'namhoc', 'teacherInfo');
    }

    public function getAdminScheduleRows($hocky, $namhoc, $gvId, $page)
    {
        // Custom query to include teacher info
        $classList = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->where(function ($query) use ($gvId) {
                $query->where('table_lophocphan.id_gv', $gvId)
                    ->orWhere('table_lophocphan.id_gv2', $gvId);
            })
            ->where('table_lophocphan.hocky', $hocky)
            ->where('table_lophocphan.namhoc', $namhoc)
            ->whereNull('table_lophocphan.lhp_id')
            ->orderBy('tenlop')
            ->select('table_lophocphan.*', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_giangvien.chucdanh')
            ->get();

        $htmlClassList = '';
        $stt = 1;

        if (1 == $page) {
            $now = getdate();
            $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];

            $attendanceChecked = DB::table('table_lophocphan')
                ->join('table_diemdanh', 'table_diemdanh.idlop', '=', 'table_lophocphan.id')
                ->where('table_diemdanh.ngaynghi', $currentDate)
                ->pluck('table_lophocphan.id')->toArray();

            foreach ($classList as $item) {
                // Manual check for nulls just in case
                $hodem = $item->hodem ?? '';
                $ten = $item->ten ?? '';

                $htmlClassList .= '<tr class="even pointer">';
                $htmlClassList .= '<td class=" " align="center">' . $stt++ . '</td>';
                $htmlClassList .= '<td class=" ">' . $item->tenlop . '</td>';
                $htmlClassList .= '<td class=" ">' . $item->soluong . '</td>';
                $htmlClassList .= '<td class=" ">' . $hodem . ' ' . $ten . '</td>';
                $htmlClassList .= '<td class=" ">' . $item->tuan . ' | ' . $item->phong . ' | ' . $item->thu . ' | ' . $item->tiet . '</td>';

                if (in_array($item->id, $attendanceChecked)) {
                    $htmlClassList .= '<td><div class="checkbox"><label><input type="checkbox" class="flat" checked="checked"></label></div></td>';
                } else {
                    $htmlClassList .= '<td class=" "></td>';
                }
                $htmlClassList .= '</tr>';
            }
        } elseif (2 == $page) {
            foreach ($classList as $item) {
                // Helper to generate URL equivalent to action()
                $urlGrade = '/gv/diem-lophocphan/' . $item->id;

                $hodem = $item->hodem ?? '';
                $ten = $item->ten ?? '';
                $chucdanh = $item->chucdanh ?? '';

                $htmlClassList .= '<tr class="even pointer">';
                $htmlClassList .= '<td class=" " align="center">' . $stt++ . '</td>';
                $htmlClassList .= '<td class=" "><a href="' . $urlGrade . '">' . $item->tenlop . '</td>';
                $htmlClassList .= '<td class=" ">' . $item->soluong . '</td>';
                $htmlClassList .= '<td class=" ">' . $chucdanh . '. ' . $hodem . ' ' . $ten . '</td>';
                $htmlClassList .= '<td class=" ">' . $item->tuan . ' | ' . $item->phong . ' | ' . $item->thu . ' | ' . $item->tiet . '</td>';
                $htmlClassList .= '<td class=" "><a href="/gv/bang-diem-giua-ky/' . $item->id . '">Xem</a></td>';
                $htmlClassList .= '<td class=" "><a href="/gv/bang-diem-cuoi-ky/' . $item->id . '">Xem</a></td>';
                $htmlClassList .= '<td class=" "><a href="/gv/nhapdiem/' . $item->id . '">Nhập điểm</a></td>';
                $htmlClassList .= '<td></td>';
                $htmlClassList .= '</tr>';
            }
        }

        return $htmlClassList;
    }

    public function getAvailableSlots($lhpId, $ngay, $day)
    {
        // Logic from getAjaxTietRanh and getAjaxTietRanh2
        // $lhpId: lophocphan id.
        // $ngay: date string.
        // $day: current date Y-m-d.

        $lophocphan = Lophocphan::query()->find($lhpId);

        if (!$lophocphan) {
            return '';
        }

        // Determine session (Morning/Afternoon/Evening) based on class scheduling

        $session = 0; // 0: sang, 1: chieu, 2: toi
        $startSlot = 1;
        $endSlot = 15;

        $gvId = $lophocphan->id_gv;
        $hocky = $lophocphan->hocky;
        $namhoc = $lophocphan->namhoc;

        $thu = Carbon::parse($ngay)->dayOfWeek;
        $thu = 0 == $thu ? 8 : $thu + 1; // CN=0 -> 8, Mon=1 -> 2

        $html = '';

        // Pre-fetch schedules to avoid queries in loop
        // Teacher Schedule (Recurring)
        $gvSchedule = DB::table('table_lophocphan')
            ->where('id_gv', $gvId)
            ->where('hocky', $hocky)
            ->where('namhoc', $namhoc)
            ->where('thu', $thu)
            ->whereNull('lhp_id')
            ->get();

        for ($i = 1; $i <= 15; $i++) {
            $isBusy = false;

            // Check recurring schedule
            foreach ($gvSchedule as $s) {
                $tiets = explode(',', $s->tiet);

                if (in_array($i, $tiets)) {
                    // Check if this recurring class is cancelled on this specific date
                    $isCancelled = DB::table('table_baonghi')
                        ->where('id_lhp', $s->id)
                        ->where('ngaynghi', $ngay)
                        ->exists();

                    if (!$isCancelled) {
                        $isBusy = true;
                        break;
                    }
                }
            }

            if ($isBusy) {
                continue; // Teacher busy with regular class
            }

            // Check 'Day bu' (Make-up class) on this date
            $isMakeup = DB::table('table_daybu')
                ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_daybu.id_lhp')
                ->where('table_lophocphan.id_gv', $gvId)
                ->where('table_daybu.ngaybu', $ngay)
                ->whereRaw('FIND_IN_SET(?, table_daybu.tiet)', [$i])
                ->exists();

            if ($isMakeup) {
                $isBusy = true;
                continue;
            }

            // If free, exclude past slots if today
            if ($ngay == $day) {
                // Logic to disable past slots
                // Assuming simple logic: current hour vs slot
            }

            // Build HTML option
            $html .= "<option value='$i'>Tiết $i</option>";
        }

        return $html;
    }

    public function getTeacherBusySlots($id, $tuan, $day)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        if (null == $id) {
            return '';
        }
        $email = session()->get('email');

        $namhoc = 0;
        $hocky = 0;
        $teacherInfo = null;

        // Determine Teacher, Namhoc, Hocky
        if ('' != session()->get('emailadmin')) {
            $ids = DB::select('SELECT id_gv, namhoc, hocky FROM table_lophocphan WHERE id = ?', [$id]);

            if (!empty($ids)) {
                $teacherInfo = (object)['id' => $ids[0]->id_gv];
                $namhoc = $ids[0]->namhoc;
                $hocky = $ids[0]->hocky;
            }
        } else {
            $teacherInfo = $this->giangvienService->findByEmail($email, ['id']);

            if (null == $teacherInfo) {
                return ''; // Or handle redirect in controller
            }
        }

        $currentTerm = \App\Helpers\NamHocHelper::getPreferredNamHoc();

        if (0 != $namhoc) {
            $currentTerm->id = $namhoc;
        }

        if (0 != $hocky) {
            $currentTerm->hocky = $hocky;
        }

        $projectString = CacheHelper::get('config/string_doan.json');
        $projectValues = explode(',', $projectString->values);
        $projectArray = [];

        foreach ($projectValues as $da) {
            if (!in_array($da, $projectArray)) {
                $projectArray[] = $da;
            }
        }

        $response = '';

        if (null != $teacherInfo) {
            // Check teacher's schedule
            $classList = DB::select("SELECT CONCAT(a.tiet, 'day') AS tiet, a.tuan, a.id_hocphan FROM table_lophocphan AS a, table_giangvien AS b WHERE (a.id_gv = b.id OR a.id_gv2 = b.id) AND b.id = " . $teacherInfo->id . " AND a.thu = '" . $day . "'  AND a.hocky= " . $currentTerm->hocky . ' AND a.namhoc = ' . $currentTerm->id . ' ORDER BY tenlop ');

            foreach ($classList as $item) {
                $weekConverted = \App\Helpers\Helper::convert_tuan($tuan);
                $weeks = explode(',', $weekConverted);
                $itemWeekConverted = \App\Helpers\Helper::convert_tuan($item->tuan);

                // Filter Project/Thesis classes
                if (in_array($item->id_hocphan, $projectArray)) {
                    continue;
                }

                $skipClass = false;
                // Check if weeks overlap
                foreach ($weeks as $currentWeek) {
                    if (false !== strpos(',' . $itemWeekConverted . ',', ',' . $currentWeek)) {
                        // Overlap found, keep item
                    } else {
                        $skipClass = true;
                        break;
                    }
                }

                if ($skipClass) {
                    continue;
                }

                $item->tiet = str_replace('day', '', $item->tiet);
                $response .= $item->tiet . '_' . $item->tuan . '_' . $item->id_hocphan . '|';
            }
        }

        return $response;
    }
}
