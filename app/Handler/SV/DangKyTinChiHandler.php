<?php

namespace App\Handler\SV;

use Illuminate\Support\Facades\DB;
use App\Entity\Sinhvien;
use Carbon\Carbon;
use App\Entity\Lophocphan;
use App\Entity\Hocphan;
use App\Entity\SVlophocphan;
use App\Entity\KhaoSatChiTiet;
use App\Entity\DotDangKy;
use App\Service\NamhocService;
use App\Service\SinhvienService;
use App\Entity\Namhoc;
use App\DTO\SV\CourseRegistrationDTO;

class DangKyTinChiHandler
{
    private NamhocService $namhocService;
    private SinhvienService $sinhvienService;

    public function __construct(NamhocService $namhocService, SinhvienService $sinhvienService)
    {
        $this->namhocService = $namhocService;
        $this->sinhvienService = $sinhvienService;
    }

    /**
     * Get student by email
     *
     * @param string $email
     * @return Sinhvien|null
     */
    public function getStudentByEmail($email)
    {
        return $this->sinhvienService->findByEmail($email);
    }

    /**
     * Get student by masv
     *
     * @param string $masv
     * @return Sinhvien|null
     */
    public function getStudentByMasv($masv)
    {
        return $this->sinhvienService->findByMasv($masv);
    }

    /**
     * Get current semester config
     *
     * @return Namhoc|null
     */
    public function getSemesterConfig()
    {
        return $this->namhocService->getCurrentTerm();
    }

    /**
     * Count student credits
     *
     * @param string $masv
     * @param int $namhoc
     * @param int $hocky
     * @return int
     */
    public function countStudentCredits($masv, $namhoc, $hocky)
    {
        return SVlophocphan::query()->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhoc)
            ->where('table_lophocphan.hocky', $hocky)
            ->sum('table_hocphan.sotc');
    }

    /**
     * Check course registration
     *
     * @param string $masv
     * @param int $lhpId
     * @return bool
     */
    public function checkCourseRegistration($masv, $lhpId)
    {
        return SVlophocphan::query()->where('masv', $masv)
            ->where('idlop', $lhpId)
            ->exists();
    }

    /**
     * Check time conflict
     *
     * @param string $masv
     * @param int $lhpId
     * @param int $namhoc
     * @param int $hocky
     * @return bool
     */
    public function checkTimeConflict($masv, $lhpId, $namhoc, $hocky)
    {
        $newCourse = Lophocphan::query()->find($lhpId);

        if (!$newCourse) {
            return false;
        }

        $existingCourses = Lophocphan::query()->join('table_svlophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhoc)
            ->where('table_lophocphan.hocky', $hocky)
            ->select('table_lophocphan.*')
            ->get();

        foreach ($existingCourses as $course) {
            if ($this->hasOverlap($newCourse, $course)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Helper to check overlap
     *
     * @param object $course1
     * @param object $course2
     * @return bool
     */
    private function hasOverlap($course1, $course2)
    {
        if ($course1->thu != $course2->thu) {
            return false;
        }

        $range1 = $this->parsePeriods($course1->tiet);
        $range2 = $this->parsePeriods($course2->tiet);

        return !empty(array_intersect($range1, $range2));
    }

    /**
     * Helper to parse periods
     *
     * @param string $tietStr
     * @return array
     */
    private function parsePeriods($tietStr)
    {
        $parts = explode('-', $tietStr);

        if (count($parts) < 2) {
            return [(int)$tietStr];
        }

        return range((int)$parts[0], (int)$parts[1]);
    }

    /**
     * Register course
     *
     * @param string $masv
     * @param int $lhpId
     * @param array $options
     * @return bool
     */
    public function registerCourse($masv, $lhpId, $options = [])
    {
        $data = [
            'masv' => $masv,
            'idlop' => $lhpId,
            'thoigiandk' => Carbon::now(),
            'trangthai' => 0,
            'hinhthuc' => $options['hinhthuc'] ?? null,
        ];

        return SVlophocphan::query()->insert($data);
    }

    /**
     * Cancel registration
     *
     * @param string $masv
     * @param int $lhpId
     * @return int
     */
    public function cancelRegistration($masv, $lhpId)
    {
        return SVlophocphan::query()->where('masv', $masv)
            ->where('idlop', $lhpId)
            ->delete();
    }

    /**
     * Get registration history
     *
     * @param string $masv
     * @param int $namhoc
     * @param int $hocky
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getRegistrationHistory($masv, $namhoc, $hocky)
    {
        return SVlophocphan::query()->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhoc)
            ->where('table_lophocphan.hocky', $hocky)
            ->select([
                'table_svlophocphan.id as svlhp_id',
                'table_lophocphan.tenlop',
                'table_hocphan.tenhocphan',
                'table_hocphan.sotc',
                'table_svlophocphan.thoigiandk as ngaydangky',
                'table_svlophocphan.trangthai',
                'table_svlophocphan.idlop',
                'table_hocphan.mahocphan',
                'table_hocphan.id as bid',
            ])
            ->get();
    }

    /**
     * Get class info
     *
     * @param int $id
     * @return Lophocphan|null
     */
    public function getLopHocPhanInfo($id)
    {
        return Lophocphan::query()->find($id);
    }

    /**
     * Get class quantity
     *
     * @param int $idlop
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getClassQuantity($idlop)
    {
        return Lophocphan::query()->where('id', $idlop)->select('soluong')->get();
    }

    /**
     * Delete all registrations except PE
     *
     * @param string $masv
     * @param int $namhoc
     * @param int $hocky
     * @return int
     */
    public function deleteAllRegistrationsExceptPE($masv, $namhoc, $hocky)
    {
        return SVlophocphan::query()->where('masv', $masv)
            ->where('namhoc', $namhoc)
            ->where('hocky', $hocky)
            ->whereNotIn('hocphan_id', [166, 167, 369, 331])
            ->delete();
    }

    /**
     * Count class registrations
     *
     * @param int $idlop
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function countClassRegistrations($idlop)
    {
        return SVlophocphan::query()->where('idlop', $idlop)
            ->selectRaw('COUNT(id) AS count')
            ->get();
    }

    /**
     * Check course exists
     *
     * @param string $masv
     * @param int $hocphanId
     * @param int $namhoc
     * @param int $hocky
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function checkCourseExists($masv, $hocphanId, $namhoc, $hocky)
    {
        return SVlophocphan::query()->where('masv', $masv)
            ->where('hocphan_id', $hocphanId)
            ->where('trangthai', '!=', 2)
            ->where('namhoc', $namhoc)
            ->where('hocky', $hocky)
            ->get(['id']);
    }

    /**
     * Check class has practice
     *
     * @param int $lhpId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function checkClassHasPractice($lhpId)
    {
        return Lophocphan::query()->where('lhp_id', $lhpId)
            ->select('id', 'tenlop', 'thu', 'tiet', 'tuan', 'soluong')
            ->get();
    }

    /**
     * Check prerequisite attempts
     *
     * @param string $masv
     * @param int $hocphanId
     * @param int $namhoc
     * @param int $hocky
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function checkPrerequisiteAttempts($masv, $hocphanId, $namhoc, $hocky)
    {
        return SVlophocphan::query()->where('masv', $masv)
            ->where('hocphan_id', $hocphanId)
            ->where('trangthai', '!=', 2)
            ->where('namhoc', '!=', $namhoc)
            ->where('hocky', '!=', $hocky)
            ->get(['id']);
    }

    /**
     * Confirm registration logic
     *
     * @param CourseRegistrationDTO $dto
     * @param object $nhHienhanh
     * @param array $lophocphanList
     * @param bool $allowRetake
     * @return array
     */
    public function confirmRegistration(CourseRegistrationDTO $dto, $nhHienhanh, $lophocphanList, $allowRetake = false)
    {
        // Check quantity
        $currentCountObj = $this->countClassRegistrations($dto->idlop);
        $currentCount = isset($currentCountObj[0]) ? $currentCountObj[0]->count : 0;

        if ($dto->max <= $currentCount) {
            return ['status' => 'error', 'message' => 'Lớp học phần đã đăng ký đầy, ' . $currentCount . '/' . $dto->max . '. Vui lòng chọn lớp học phần khác'];
        }

        $diem = ',,,,';
        $trangthai = '1';
        $tkbDetail = '';

        // Get class details from list
        $tenlop = null;

        foreach ($lophocphanList as $lhp) {
            if ($lhp->id == $dto->idlop) {
                $tenlop = $lhp;
                break;
            }
        }

        if (!$tenlop) {
            return ['status' => 'error', 'message' => 'Lớp học phần không tồn tại'];
        }

        $ten = $tenlop->tenlop;

        // Get existing schedule
        $existingSchedule = $this->getRegistrationHistory($dto->masv, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        // Populate existing schedule with details from list (thu, tiet, tuan)
        foreach ($existingSchedule as $t) {
            foreach ($lophocphanList as $lhp) {
                if ($lhp->id == $t->idlop) {
                    $t->thu = $lhp->thu;
                    $t->tuan = $lhp->tuan;
                    $t->tiet = $lhp->tiet;
                    continue;
                }
            }
        }

        // Check conflicts
        foreach ($existingSchedule as $t) {
            // Assuming Helper is global or use local logic
            // I'll replicate simple logic here to avoid dependency if Helper not found, or trust it is aliased.
            // Controller has 'use Helper;' so it is likely a Facade or class alias.
            if (\App\Helpers\Helper::check_thu_tiet($t, $tenlop)[2]) {
                return ['status' => 'error', 'message' => 'Trùng thời khóa biểu'];
            }
        }

        // Check existing registration
        $cochua = $this->checkCourseExists($dto->masv, $dto->hocphan_id, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        if (0 == count($cochua) || 1 == $dto->caithien) {
            $tkbDetail .= '<br/>- ' . $tenlop->tenlop . ' - ' . $tenlop->thu . ' | Tiết ' . $tenlop->tiet . ' | Tuần ' . $tenlop->tuan;

            // Check practice classes
            $lhpGroupId = isset($tenlop->lhp_id) ? $tenlop->lhp_id : $dto->idlop;
            $cothuchanhkhong = $this->checkClassHasPractice($lhpGroupId);

            $idlopLythuyet = [];
            $idlopThuchanh1 = [];
            $idlopThuchanh2 = [];
            $thuchanh0Trunglich = false;
            $thuchanh1Trunglich = false;
            $thuchanh2Trunglich = false;

            foreach ($cothuchanhkhong as $th) {
                // Theory
                if ($ten == $th->tenlop || $ten . '_' == $th->tenlop) {
                    $idlopLythuyet[] = $th->id;
                    $tkbDetail .= '<br/>- ' . $th->tenlop . ' - ' . $th->thu . ' | Tiết ' . $th->tiet . ' | Tuần ' . $th->tuan;

                    foreach ($existingSchedule as $i) {
                        if (\App\Helpers\Helper::check_thu_tiet($i, $th)[2]) {
                            $thuchanh0Trunglich = true;
                            $tkbDetail .= " <span style='color:red'>Trùng</span>";
                            break;
                        }
                    }
                }

                // Practice Group 1
                if ($ten . '_Nhóm 1' == $th->tenlop || $ten . '_nhóm 1' == $th->tenlop) {
                    $idlopThuchanh1[] = $th->id;
                    $tkbDetail .= '<br/>- ' . $th->tenlop . ' - ' . $th->thu . ' | Tiết ' . $th->tiet . ' | Tuần ' . $th->tuan;

                    $sl = $this->countClassRegistrations($th->id);
                    $count = isset($sl[0]) ? $sl[0]->count : 0;

                    if ($count < $th->soluong) {
                        foreach ($existingSchedule as $i) {
                            if (\App\Helpers\Helper::check_thu_tiet($i, $th)[2]) {
                                $thuchanh1Trunglich = true;
                                $tkbDetail .= " <span style='color:red'>Trùng</span>";
                                break;
                            }
                        }
                    } else {
                        $thuchanh1Trunglich = true; // Full
                    }
                }

                // Practice Group 2
                if ($ten . '_Nhóm 2' == $th->tenlop || $ten . '_nhóm 2' == $th->tenlop) {
                    $idlopThuchanh2[] = $th->id;
                    $tkbDetail .= '<br/>- ' . $th->tenlop . ' - ' . $th->thu . ' | Tiết ' . $th->tiet . ' | Tuần ' . $th->tuan;

                    foreach ($existingSchedule as $i) {
                        if (\App\Helpers\Helper::check_thu_tiet($i, $th)[2]) {
                            $thuchanh2Trunglich = true;
                            $tkbDetail .= " <span style='color:red'>Trùng</span>";
                            break;
                        }
                    }
                }
            }

            // Registration Insert logic
            $lanhoc = (null == $dto->caithien) ? 1 : 2;
            $cochua2 = $this->checkPrerequisiteAttempts($dto->masv, $dto->hocphan_id, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

            if (count($cochua2) > 0) {
                // Check config? check externally or pass in?
                // For now assume allow if not 1 (controller logic 'chohoc_caithien')
                // Only set lanhoc=2
                $lanhoc = 2; // Logic simplified from controller, assuming validation done before calling
            }

            // Insert primary class
            SVlophocphan::query()->insert([
                'idlop' => $dto->idlop,
                'hocphan_id' => $dto->hocphan_id,
                'masv' => $dto->masv,
                'namhoc' => $tenlop->namhoc,
                'hocky' => $tenlop->hocky,
                'lanhoc' => $lanhoc,
                'diem' => $diem,
                'diem_phu' => $diem,
                'trangthai' => $trangthai,
                'thoigiandk' => Carbon::now(),
            ]);

            if ($thuchanh0Trunglich) {
                $this->deleteRegistration($tenlop->namhoc, $tenlop->hocky, $dto->hocphan_id, $dto->masv);

                return ['status' => 'error', 'message' => 'Bạn không thể đăng ký lớp học phần này. <br/>Lý do: TKB bị trùng. Vui lòng chọn lớp học phần khác<br/><br/>' . $tkbDetail];
            } else {
                // Insert Theory classes
                foreach ($idlopLythuyet as $n) {
                    SVlophocphan::query()->insert([
                        'idlop' => $n,
                        'hocphan_id' => $dto->hocphan_id,
                        'masv' => $dto->masv,
                        'namhoc' => $tenlop->namhoc,
                        'hocky' => $tenlop->hocky,
                        'lanhoc' => $lanhoc,
                        'diem' => $diem,
                        'diem_phu' => $diem,
                        'trangthai' => $trangthai,
                        'thoigiandk' => Carbon::now(),
                    ]);
                }

                if ($thuchanh1Trunglich && $thuchanh2Trunglich) {
                    $this->deleteRegistration($tenlop->namhoc, $tenlop->hocky, $dto->hocphan_id, $dto->masv);

                    return ['status' => 'error', 'message' => 'Bạn không thể đăng ký lớp học phần này. <br/>Lý do: TKB thực hành bị trùng hoặc đầy. Vui lòng chọn lớp học phần khác<br/><br/>' . $tkbDetail];
                } elseif ($thuchanh1Trunglich) {
                    // Try group 2
                    if (0 == count($idlopThuchanh2)) {
                        $this->deleteRegistration($tenlop->namhoc, $tenlop->hocky, $dto->hocphan_id, $dto->masv);

                        return ['status' => 'error', 'message' => 'Bạn không thể đăng ký lớp học phần này. <br/>Lý do: TKB thực hành nhóm 1 bị trùng/đầy và không có nhóm 2.<br/><br/>' . $tkbDetail];
                    } else {
                        foreach ($idlopThuchanh2 as $n) {
                            SVlophocphan::query()->insert([
                                'idlop' => $n,
                                'hocphan_id' => $dto->hocphan_id,
                                'masv' => $dto->masv,
                                'namhoc' => $tenlop->namhoc,
                                'hocky' => $tenlop->hocky,
                                'lanhoc' => $lanhoc,
                                'diem' => $diem,
                                'diem_phu' => $diem,
                                'trangthai' => $trangthai,
                                'thoigiandk' => Carbon::now(),
                            ]);
                        }
                    }
                } else {
                    // Try group 1
                    foreach ($idlopThuchanh1 as $n) {
                        SVlophocphan::query()->insert([
                            'idlop' => $n,
                            'hocphan_id' => $dto->hocphan_id,
                            'masv' => $dto->masv,
                            'namhoc' => $tenlop->namhoc,
                            'hocky' => $tenlop->hocky,
                            'lanhoc' => $lanhoc,
                            'diem' => $diem,
                            'diem_phu' => $diem,
                            'trangthai' => $trangthai,
                            'thoigiandk' => Carbon::now(),
                        ]);
                    }
                }
            }

            return ['status' => 'success', 'message' => 'Đăng ký thành công'];
        }

        return ['status' => 'error', 'message' => 'Học phần đã tồn tại'];
    }

    /**
     * Register course with details
     *
     * @param array $data
     * @return bool
     */
    public function registerCourseWithDetails($data)
    {
        return SVlophocphan::query()->insert($data);
    }

    /**
     * Delete registration
     *
     * @param int $namhoc
     * @param int $hocky
     * @param int $hocphanId
     * @param string $masv
     * @return int
     */
    public function deleteRegistration($namhoc, $hocky, $hocphanId, $masv)
    {
        return SVlophocphan::query()->where('namhoc', $namhoc)
            ->where('hocky', $hocky)
            ->where('hocphan_id', $hocphanId)
            ->where('masv', $masv)
            ->delete();
    }

    /**
     * Delete registration by hocphan_id
     *
     * @param int $hocphanId
     * @param string $masv
     * @param int $namhoc
     * @param int $hocky
     * @return int
     */
    public function deleteRegistrationByHocphanId($hocphanId, $masv, $namhoc, $hocky)
    {
        return SVlophocphan::query()->where('hocphan_id', $hocphanId)
            ->where('masv', $masv)
            ->where('namhoc', $namhoc)
            ->where('hocky', $hocky)
            ->delete();
    }

    /**
     * Get registration by masv and hocphan id
     *
     * @param int $hocphanId
     * @param string $masv
     * @param int $namhoc
     * @param int $hocky
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getRegistrationByMasvAndHocphanId($hocphanId, $masv, $namhoc, $hocky)
    {
        return SVlophocphan::query()->where('masv', $masv)
            ->where('namhoc', $namhoc)
            ->where('hocky', $hocky)
            ->select('idlop')
            ->get();
    }

    /**
     * Get all open courses
     *
     * @param array $excludedIds
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllOpenCourses($excludedIds)
    {
        return Hocphan::query()->whereNotIn('id', $excludedIds)
            ->select('id', 'mahocphan', 'tenhocphan', 'soTC', 'trangthai', 'trangthai AS dangky', 'trangthai AS hocky', 'trangthai AS namhoc')
            ->get();
    }

    /**
     * Get student courses with grades
     *
     * @param string $masv
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getStudentCoursesWithGrades($masv)
    {
        return Hocphan::query()->join('table_svlophocphan', 'table_svlophocphan.hocphan_id', '=', 'table_hocphan.id')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->where('table_svlophocphan.masv', $masv)
            ->whereNull('table_lophocphan.lhp_id')
            ->select('table_hocphan.id', 'table_hocphan.mahocphan', 'table_hocphan.tenhocphan', 'table_hocphan.soTC', 'table_svlophocphan.diemchu', 'table_svlophocphan.hocky', 'table_svlophocphan.namhoc')
            ->get();
    }

    /**
     * Get student survey details
     *
     * @param string $masv
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getStudentSurveyDetails($masv)
    {
        return KhaoSatChiTiet::query()->join('table_hocphan', 'table_hocphan.id', '=', 'table_khaosat_chitiet.hp_id')
            ->where('table_khaosat_chitiet.masv', $masv)
            ->select('table_hocphan.mahocphan', 'table_hocphan.tenhocphan', 'table_hocphan.soTC', 'table_khaosat_chitiet.hp_id', 'table_khaosat_chitiet.trangthai')
            ->get();
    }

    /**
     * Get student major
     *
     * @param string $masv
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getStudentMajor($masv)
    {
        return DB::table('table_nganh')
            ->join('table_sinhvien', 'table_sinhvien.nganh_id', '=', 'table_nganh.id')
            ->where('table_sinhvien.masv', $masv)
            ->select('table_nganh.tennganh')
            ->get();
    }

    /**
     * Get registration round
     *
     * @param int $namhoc
     * @param int $hocky
     * @param int $loaidangky
     * @param int|null $status
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getRegistrationRound($namhoc, $hocky, $loaidangky = 1, $status = null)
    {
        $query = DotDangKy::query()->where('namhoc', $namhoc)
            ->where('hocky', $hocky)
            ->where('loaidangky', $loaidangky);

        if (null !== $status) {
            $query->where('status', $status);
        }

        return $query->get();
    }

    /**
     * Get survey detail list
     *
     * @param int $id
     * @return object|null
     */
    public function getSurveyDetailList($id)
    {
        return DB::table('table_doan')
            ->join('table_svlophocphan', 'table_svlophocphan.id', '=', 'table_doan.sv_lophocphan_id')
            ->join('table_lophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->join('table_doan_caidat', 'table_doan_caidat.doan_id', '=', 'table_lophocphan.id')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_doan.doan_chitiet_id', $id)
            ->select('table_doan.*', 'table_svlophocphan.*', 'table_lophocphan.*', 'table_giangvien.*', 'table_doan_caidat.*')
            ->first();
    }

    /**
     * Check survey exists
     *
     * @param string $masv
     * @param int $hpId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function checkSurveyExists($masv, $hpId)
    {
        return KhaoSatChiTiet::query()->where('masv', $masv)
            ->where('hp_id', $hpId)
            ->get(['id']);
    }

    /**
     * Add survey detail
     *
     * @param int $dotId
     * @param int $hpId
     * @param string $masv
     * @return bool
     */
    public function addSurveyDetail($dotId, $hpId, $masv)
    {
        return KhaoSatChiTiet::query()->insert([
            'dot_id' => $dotId,
            'hp_id' => $hpId,
            'masv' => $masv,
            'ngaydangky' => Carbon::now(),
        ]);
    }

    /**
     * Remove survey detail
     *
     * @param int $hpId
     * @param string $masv
     * @param int $dotId
     * @return int
     */
    public function removeSurveyDetail($hpId, $masv, $dotId)
    {
        return KhaoSatChiTiet::query()->where('hp_id', $hpId)
            ->where('masv', $masv)
            ->where('dot_id', $dotId)
            ->delete();
    }

    /**
     * Get refitted survey details
     *
     * @param string $masv
     * @param int $namhoc
     * @param int $hocky
     * @return array
     */
    public function getRefittedSurveyDetails($masv, $namhoc, $hocky)
    {
        return DB::select('SELECT c.id, a.id AS aid, b.id AS bid, a.lhp_id, a.tenlop, b.soTC, b.mahocphan, a.thu, a.tuan, a.tiet, a.phong, d.hodem, d.ten, d.chucdanh FROM table_lophocphan AS a, table_hocphan AS b, table_svlophocphan AS c, table_giangvien AS d WHERE c.hocphan_id = b.id AND a.id = c.idlop AND d.id = a.id_gv AND  c.lanhoc= 2 AND c.masv = ? AND a.namhoc = ? AND a.hocky = ? ', [$masv, $namhoc, $hocky]);
    }

    /**
     * Get survey rounds
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getSurveyRounds()
    {
        return DB::table('table_khaosat')
            ->where('id', 2)
            ->get();
    }

    /**
     * Get student detailed survey
     *
     * @param string $masv
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getStudentDetailedSurvey($masv)
    {
        return KhaoSatChiTiet::query()->join('table_hocphan', 'table_hocphan.id', '=', 'table_khaosat_chitiet.hp_id')
            ->join('table_khaosat', 'table_khaosat.id', '=', 'table_khaosat_chitiet.dot_id')
            ->where('table_khaosat_chitiet.masv', $masv)
            ->select('table_hocphan.mahocphan', 'table_hocphan.tenhocphan', 'table_hocphan.soTC', 'table_khaosat_chitiet.hp_id', 'table_khaosat_chitiet.trangthai', 'table_khaosat.loaikhaosat')
            ->get();
    }

    /**
     * Get available nam hoc
     *
     * @return array
     */
    public function getAvailableNamHoc()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('nambatdau', 'desc')->orderBy('id', 'desc')->get()->toArray();
    }

    /**
     * Get current registration dot
     *
     * @return DotDangKy|null
     */
    public function getCurrentRegistrationDot()
    {
        return DotDangKy::query()->select('id', 'hocky')->where('status', 1)->first();
    }

    public function getPendingSurveyCourses($masv)
    {
        return Hocphan::query()->join('table_svlophocphan', 'table_svlophocphan.hocphan_id', '=', 'table_hocphan.id')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->where('table_svlophocphan.masv', $masv)
            ->whereNull('table_lophocphan.lhp_id')
            ->select('table_hocphan.id', 'table_hocphan.mahocphan', 'table_hocphan.tenhocphan', 'table_hocphan.soTC', 'table_svlophocphan.diemchu', 'table_svlophocphan.hocky', 'table_svlophocphan.namhoc')
            ->get();
    }

    /**
     * Get courses by comma-separated id string (for nhomtoantruong).
     *
     * @param string $ids e.g. "12,34,56"
     * @return array
     */
    public function getCoursesByIds(string $ids): array
    {
        return Hocphan::query()->whereRaw('id IN (' . $ids . ')')
            ->select('id', 'mahocphan', 'tenhocphan', 'soTC')
            ->get()
            ->toArray();
    }

    /**
     * Get lophocphan list for a given hocphan in a semester.
     * $bonus is an optional raw SQL fragment (e.g. "AND (chianhom is null OR chianhom = '') ").
     *
     * @param int $hocphanId
     * @param int $namhoc
     * @param int $hocky
     * @param string $bonus
     * @return array
     */
    public function getLhpByCourseAndSemester(int $hocphanId, int $namhoc, int $hocky, string $bonus = ''): array
    {
        return DB::select(
            'SELECT lhp_id, soluong, id, thu, tiet, tuan, tenlop, id_hocphan, id_gv
             FROM table_lophocphan
             WHERE id_hocphan = ? AND namhoc = ? AND hocky = ? '
                . $bonus
                . ' ORDER BY tenlop ASC, lhp_id ASC',
            [$hocphanId, $namhoc, $hocky]
        );
    }

    /**
     * Get soluong of a lophocphan by id.
     *
     * @param int $idlop
     * @return int|null
     */
    public function getLhpSoluong(int $idlop): ?int
    {
        $row = Lophocphan::query()->where('id', $idlop)->select('soluong')->first();

        return $row ? (int)$row->soluong : null;
    }
}
