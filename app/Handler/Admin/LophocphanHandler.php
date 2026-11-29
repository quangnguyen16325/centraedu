<?php

namespace App\Handler\Admin;

use App\Helpers\CacheHelper;
use Illuminate\Support\Facades\DB;
use App\Entity\Lophocphan;
use App\Entity\Namhoc;
use App\Service\GiangvienService;
use App\Service\HocphanService;
use App\Helpers\NamHocHelper;
use App\Traits\HasAuditTrail;
use App\DTO\Admin\ClassManagement\AcademicContextDTO;
use App\DTO\Admin\ClassManagement\LophocphanFilterDTO;
use App\DTO\Admin\ClassManagement\ClassEnrollmentDTO;
use App\DTO\Admin\ClassManagement\ClassMemberQueryDTO;

class LophocphanHandler
{
    use HasAuditTrail;
    private GiangvienService $giangvienService;
    private HocphanService $hocphanService;

    public function __construct(GiangvienService $giangvienService, HocphanService $hocphanService)
    {
        $this->giangvienService = $giangvienService;
        $this->hocphanService = $hocphanService;
    }

    /**
     * Get current academic year context
     */
    public function getAdminContext()
    {
        return [
            'namhoc' => $this->getAcademicYearOptions(),
            'nhHienhanh' => $this->getCurrentAcademicYear(),
        ];
    }

    public function getAcademicYearOptions()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->orderBy('nambatdau', 'desc')
            ->orderBy('id', 'desc')
            ->get();
    }

    public function getCurrentAcademicYear()
    {
        return NamHocHelper::getPreferredNamHoc();
    }

    public function getNhHienHanh()
    {
        return $this->getCurrentAcademicYear();
    }

    public function applySessionOverrides(?AcademicContextDTO $dto = null)
    {
        $namhocId = $dto?->academicYearId;
        $hocky = $dto?->semester;

        // Fallback to $_GET if info not in DTO (for legacy support during transition)
        if (!$namhocId && isset($_GET['namhoc'])) {
            $namhocId = $_GET['namhoc'];
        }

        if (!$hocky && isset($_GET['hocky'])) {
            $hocky = $_GET['hocky'];
        }

        // Delegate to helper
        return NamHocHelper::getPreferredNamHoc($namhocId, $hocky);
    }

    /**
     * Get makeup classes (Bao Bu) for today
     */
    public function getBaoBu(AcademicContextDTO $dto, $currentDate)
    {
        return DB::select(
            'SELECT DISTINCT(a.tenlop), b.id AS bid, a.id, c.phone, c.chucdanh, c.hodem, a.phong AS tenphong, a.tiet, c.ten, b.ngaybaobu, DATE(b.ngaybaobu) AS ngay, d.tenphong, b.tiet, a.tuan, a.thu
             FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d
             WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaobu) = ?
             ORDER BY ngaybaobu DESC',
            [$dto->academicYearId, $dto->semester, $currentDate]
        );
    }

    /**
     * Get thesis defense councils (Doan Hoi Dong) for today
     */
    public function getDoanDiemdanh(AcademicContextDTO $dto, $currentDate)
    {
        return DB::select(
            'SELECT DISTINCT(c.tenphong) AS phong, a.ten, b.ten AS bten, a.id, a.tiet
             FROM table_doan_hoidong AS a, table_doan_dot AS b, table_phong AS c
             WHERE a.dot_id = b.id AND a.phong_id = c.id AND b.namhoc = ? AND b.hocky = ? AND DATE(a.ngaybatdau) = ?',
            [$dto->academicYearId, $dto->semester, $currentDate]
        );
    }

    public function getDiemdanhStatus($currentDate)
    {
        return DB::table('table_lophocphan')
            ->join('table_diemdanh', 'table_diemdanh.idlop', '=', 'table_lophocphan.id')
            ->whereDate('table_diemdanh.ngaynghi', $currentDate)
            ->groupBy('table_lophocphan.id')
            ->select('table_lophocphan.id')->get();
    }

    public function getDiemdanhDayDu($currentDate)
    {
        return DB::table('table_lophocphan')
            ->join('table_diemdanh', 'table_diemdanh.idlop', '=', 'table_lophocphan.id')
            ->whereDate('table_diemdanh.ngaynghi', $currentDate)
            ->where('table_diemdanh.trangthai', '1')
            ->groupBy('table_lophocphan.id')
            ->select('table_lophocphan.id')->get();
    }

    /**
     * Helper to bulk calculate total absent days for a student in this term
     */
    private function assignSoNgayNghi($paginator, $namhocId, $hocky)
    {
        $items = is_array($paginator) ? collect($paginator) : $paginator;
        $masvList = array_unique($items->pluck('masv')->toArray());

        if (empty($masvList)) {
            return;
        }

        $counts = DB::table('table_diemdanh')
            ->join('table_lophocphan', 'table_diemdanh.idlop', '=', 'table_lophocphan.id')
            ->whereIn('table_diemdanh.masv', $masvList)
            ->where('table_diemdanh.trangthai', 0)
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.hocky', $hocky)
            ->select('table_diemdanh.masv', DB::raw('COUNT(DISTINCT DATE(table_diemdanh.ngaynghi)) as songaynghi'))
            ->groupBy('table_diemdanh.masv')
            ->pluck('songaynghi', 'masv')->toArray();

        foreach ($paginator as $v) {
            $v->songaynghi = $counts[$v->masv] ?? 0;
        }
    }

    /**
     * Get full list of absent students
     */
    public function getDSVangFull(?AcademicContextDTO $dto = null)
    {
        $currentTerm = $this->applySessionOverrides($dto);
        $namhoc = $this->getAcademicYearOptions();

        $dsvang = DB::table('table_diemdanh as a')
            ->join('table_sinhvien as b', 'a.masv', '=', 'b.masv')
            ->join('table_lophocphan as c', 'a.idlop', '=', 'c.id')
            ->leftJoin('table_lopsh as ls', 'b.lopsh_id', '=', 'ls.id')
            ->leftJoin('table_giangvien as gv', 'c.id_gv', '=', 'gv.id')
            ->where('a.trangthai', 0)
            ->where('c.namhoc', $currentTerm['id'])
            ->where('c.hocky', $currentTerm['hocky'])
            ->select('a.masv', DB::raw("CONCAT(b.hodem, ' ', b.ten) AS hoten"), 'c.tenlop', 'a.ngaynghi', 'a.idlop', 'a.ghichu AS lydo', 'b.ngaysinh', 'b.lopsh_id', 'c.id_gv', 'ls.tenlop AS tenlopsh', 'gv.ten AS tengv', 'b.dienthoai', 'b.dienthoaigiadinh', 'b.email')
            ->orderBy('a.masv', 'ASC')
            ->orderBy('a.ngaynghi', 'DESC')
            ->paginate(50);

        $this->assignSoNgayNghi($dsvang, $currentTerm['id'], $currentTerm['hocky']);

        return [
            'dsvang' => $dsvang,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
        ];
    }

    public function getDSVangByDate($date, ?AcademicContextDTO $dto = null)
    {
        $currentTerm = $this->applySessionOverrides($dto);
        $namhoc = $this->getAcademicYearOptions();

        $dsvang = DB::table('table_diemdanh as a')
            ->join('table_sinhvien as b', 'a.masv', '=', 'b.masv')
            ->join('table_lophocphan as c', 'a.idlop', '=', 'c.id')
            ->leftJoin('table_lopsh as ls', 'b.lopsh_id', '=', 'ls.id')
            ->leftJoin('table_giangvien as gv', 'c.id_gv', '=', 'gv.id')
            ->where('a.trangthai', 0)
            ->whereDate('a.ngaynghi', $date)
            ->where('c.namhoc', $currentTerm['id'])
            ->where('c.hocky', $currentTerm['hocky'])
            ->select('a.masv', DB::raw("CONCAT(b.hodem, ' ', b.ten) AS hoten"), 'c.tenlop', 'a.ngaynghi', 'a.idlop', 'a.ghichu AS lydo', 'b.ngaysinh', 'b.lopsh_id', 'c.id_gv', 'ls.tenlop AS tenlopsh', 'gv.ten AS tengv', 'b.dienthoai', 'b.dienthoaigiadinh', 'b.email')
            ->orderBy('a.ngaynghi', 'DESC')
            ->paginate(50);

        $this->assignSoNgayNghi($dsvang, $currentTerm['id'], $currentTerm['hocky']);

        return [
            'dsvang' => $dsvang,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
            'isview' => 'homnay',
        ];
    }

    public function getDSVangCurrentWeek(?AcademicContextDTO $dto = null)
    {
        $currentTerm = $this->applySessionOverrides($dto);
        $namhoc = $this->getAcademicYearOptions();

        $dsvang = DB::table('table_diemdanh as a')
            ->join('table_sinhvien as b', 'a.masv', '=', 'b.masv')
            ->join('table_lophocphan as c', 'a.idlop', '=', 'c.id')
            ->leftJoin('table_lopsh as ls', 'b.lopsh_id', '=', 'ls.id')
            ->leftJoin('table_giangvien as gv', 'c.id_gv', '=', 'gv.id')
            ->where('a.trangthai', 0)
            ->whereRaw('WEEKOFYEAR(a.ngaynghi) = WEEKOFYEAR(NOW())')
            ->whereRaw('YEAR(a.ngaynghi) = YEAR(NOW())')
            ->where('c.namhoc', $currentTerm['id'])
            ->where('c.hocky', $currentTerm['hocky'])
            ->select('a.masv', DB::raw("CONCAT(b.hodem, ' ', b.ten) AS hoten"), 'c.tenlop', 'a.ngaynghi', 'a.idlop', 'a.ghichu AS lydo', 'b.ngaysinh', 'b.lopsh_id', 'c.id_gv', 'ls.tenlop AS tenlopsh', 'gv.ten AS tengv', 'b.dienthoai', 'b.dienthoaigiadinh', 'b.email')
            ->orderBy('a.ngaynghi', 'DESC')
            ->paginate(50);

        $this->assignSoNgayNghi($dsvang, $currentTerm['id'], $currentTerm['hocky']);

        return [
            'dsvang' => $dsvang,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
            'isview' => 'tuannay',
        ];
    }

    public function filterLhpByContext(LophocphanFilterDTO $dto, $currentTerm)
    {
        if (!$currentTerm) {
            return collect([]);
        }

        $hocky = is_array($currentTerm) ? $currentTerm['hocky'] : $currentTerm->hocky;
        $namhocId = is_array($currentTerm) ? $currentTerm['id'] : $currentTerm->id;

        $hocphanIdsToExclude = AutoHandler::getExcludedHocphanIds();

        $query = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->leftJoin('table_giangvien as gv2', 'gv2.id', '=', 'table_lophocphan.id_gv2')
            ->leftJoin('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_lophocphan.hocky', $hocky)
            ->where('table_lophocphan.namhoc', $namhocId)
            ->whereNotIn('table_lophocphan.id_hocphan', $hocphanIdsToExclude);

        $query->select(
            'table_lophocphan.*',
            'table_lophocphan.id_hocphan as hocphan_id',
            'table_lophocphan.id_gv as gv_id',
            'table_lophocphan.id_gv2 as gv_id2',
            'table_giangvien.ten',
            'table_giangvien.hodem',
            'table_giangvien.chucdanh',
            'gv2.ten as ten2',
            'gv2.hodem as hodem2',
            'gv2.chucdanh as chucdanh2'
        );

        if ($dto->dayOfWeek) {
            $query->where('table_lophocphan.thu', $dto->dayOfWeek);
        }

        if ($dto->room) {
            $query->where('table_lophocphan.phong', $dto->room);
        }

        if ($dto->period) {
            $query->where('table_lophocphan.tiet', $dto->period);
        }

        if ($dto->query) {
            $query->where(function ($q) use ($dto) {
                $q->where('table_lophocphan.tenlop', 'like', '%' . $dto->query . '%')
                    ->orWhere('table_lophocphan.ma_lhp', 'like', '%' . $dto->query . '%')
                    ->orWhere('table_giangvien.ten', 'like', '%' . $dto->query . '%')
                    ->orWhere('table_giangvien.hodem', 'like', '%' . $dto->query . '%');
            });
        }

        $sortKey = 'table_lophocphan.tenlop';
        $sortDir = 'asc';

        if ($dto->sortBy) {
            switch ($dto->sortBy) {
                case 'sapxep_giangvien':
                    $sortKey = 'table_giangvien.ten';
                    break;
                case 'sapxep_phong':
                    $sortKey = 'table_lophocphan.phong';
                    break;
                case 'sapxep_ngaytao':
                    $sortKey = 'table_lophocphan.id';
                    $sortDir = 'desc';
                    break;
            }
        }
        $query->orderBy($sortKey, $sortDir);

        if ($dto->limit) {
            return $query->take($dto->limit)->get();
        }

        return $query->get();
    }

    public function getDSLopHP(LophocphanFilterDTO $dto)
    {
        $context = $this->getAdminContext();
        $currentTerm = $this->applySessionOverrides($dto->academicContext);
        $namhoc = $context['namhoc'];

        $classList = $this->filterLhpByContext($dto, $currentTerm);

        return [
            'dsLophp' => $classList,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
        ];
    }

    public function getDSLopHPCheck(LophocphanFilterDTO $dto)
    {
        $context = $this->getAdminContext();
        $currentTerm = $this->applySessionOverrides($dto->academicContext);
        $namhoc = $context['namhoc'];

        $classList = $this->filterLhpByContext($dto, $currentTerm);

        // Get IDs for bulk fetching related data
        $classIds = $classList->pluck('id')->toArray();

        // Bulk fetch student counts
        $studentCounts = $this->getStudentCounts($classIds);

        // Bulk fetch grading weights
        $gradingWeights = $this->getGradingWeights($classIds);

        // Get Doan course IDs
        $doanCourseIds = $this->getDoanCourseIds();

        // Attach data to LHP objects
        foreach ($classList as $lhp) {
            $lhp->siso = $studentCounts[$lhp->id] ?? 0;
            $lhp->trongso = $gradingWeights[$lhp->id] ?? collect([]);
        }

        return [
            'dsLophp' => $classList,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
            'doan_course_ids' => $doanCourseIds,
        ];
    }

    /**
     * Report logic (replaces Controller method)
     */
    public function getDSLopHPReport(LophocphanFilterDTO $dto)
    {
        $context = $this->getAdminContext();
        $currentTerm = $this->applySessionOverrides($dto->academicContext);
        $namhoc = $context['namhoc'];

        $classList = $this->filterLhpByContext($dto, $currentTerm);

        return [
            'dsLophp' => $classList,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
        ];
    }

    public function getDSLopHPReport2(LophocphanFilterDTO $dto)
    {
        // Similar to above but for report2 view.
        return $this->getDSLopHPReport($dto);
    }

    public function getDSLopHPReportExcelData(LophocphanFilterDTO $dto)
    {
        $context = $this->getAdminContext();
        $currentTerm = $this->applySessionOverrides($dto->academicContext);
        $namhoc = $context['namhoc'];

        // Reuse filtering logic
        $classList = $this->filterLhpByContext($dto, $currentTerm);

        // Get IDs for bulk fetching related data
        $classIds = $classList->pluck('id')->toArray();

        // Bulk fetch student counts
        $studentCounts = $this->getStudentCounts($classIds);

        // Bulk fetch grading weights
        $gradingWeights = $this->getGradingWeights($classIds);

        // Get Doan course IDs
        $doanCourseIds = $this->getDoanCourseIds();

        return [
            'dsLophp' => $classList,
            'grading_weights' => $gradingWeights,
            'student_counts' => $studentCounts,
            'doan_course_ids' => $doanCourseIds,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
        ];
    }

    public function getDSLopTiengAnh(?AcademicContextDTO $dto = null)
    {
        $context = $this->getAdminContext();
        $currentTerm = $this->applySessionOverrides($dto);
        $namhoc = $context['namhoc'];

        $limit = 50;

        $hocphanIdsToExclude = AutoHandler::getExcludedHocphanIds();

        // Custom query for Tieng Anh classes
        $query = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->leftJoin('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_lophocphan.hocky', $currentTerm['hocky'])
            ->where('table_lophocphan.namhoc', $currentTerm['id'])
            ->whereNotIn('table_lophocphan.id_hocphan', $hocphanIdsToExclude)
            // Assumption: Filter by name containing "Tiáº¿ng Anh" based on method name and context
            ->where('table_lophocphan.tenlop', 'like', '%Tiáº¿ng Anh%')
            ->select('table_lophocphan.id', 'table_lophocphan.id_hocphan AS hocphan_id', 'table_lophocphan.lhp_id', 'table_lophocphan.tenlop', 'table_lophocphan.soluong', 'table_lophocphan.tuan', 'table_lophocphan.phong', 'table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.ghichu', 'table_giangvien.ten', 'table_giangvien.hodem', 'table_giangvien.chucdanh');

        $classList = $query->orderBy('tenlop', 'asc')->paginate($limit);

        return [
            'dsLophp' => $classList,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
        ];
    }

    public function insertLophocphan($data)
    {
        $id = DB::table('table_lophocphan')->insertGetId($data);
        $this->trail('insertLophocphan', ['new_id' => $id, 'tenlop' => $data['tenlop'] ?? null]);

        return $id;
    }

    public function updateLophocphan($id, $data)
    {
        $result = DB::table('table_lophocphan')->where('id', $id)->update($data);
        $this->trail('updateLophocphan', ['id' => $id]);

        return $result;
    }

    public function getAllHocphan()
    {
        return $this->hocphanService->getAll(['id', 'tenhocphan', 'sotc']);
    }

    public function getLhpForEdit($id)
    {
        return Lophocphan::query()->find($id);
    }

    public function getSpecialSubjectTypes($type)
    {
        return DB::table('table_hocphan_loai')->where('type', $type)->first();
    }

    public function searchLopByName($tenlop, ?AcademicContextDTO $dto = null)
    {
        $term = $this->applySessionOverrides($dto);

        return DB::table('table_lophocphan')
            ->select('tenlop')
            ->where('tenlop', 'like', '%' . $tenlop . '%')
            ->where('namhoc', $term['id'])
            ->where('hocky', $term['hocky'])
            ->distinct()
            ->get();
    }

    public function searchGvByHocphan($hocphanId)
    {
        return DB::table('table_giangvien')
            ->join('table_lophocphan', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->where('table_lophocphan.id_hocphan', $hocphanId)
            ->select('table_giangvien.id', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten')
            ->distinct()
            ->get();
    }

    public function getDktcServer()
    {
        // TODO: distinct table name not found in codebase, assuming table_config or similar.
        // Returning dummy to prevent crash in controller.
        return [(object)['value1' => 0]];
    }

    public function addStudentsToClass(ClassEnrollmentDTO $dto)
    {
        $class = DB::table('table_lophocphan')->find($dto->classId);

        if (!$class) {
            return ['Class not found'];
        }

        $errors = [];

        foreach ($dto->studentIds as $masv) {
            $masv = trim($masv);

            if (empty($masv)) {
                continue;
            }

            $exists = DB::table('table_svlophocphan')
                ->where('masv', $masv)
                ->where('idlop', $dto->classId)
                ->exists();

            if ($exists) {
                continue;
            }

            // Basic insert without complex checks
            DB::table('table_svlophocphan')->insert([
                'masv' => $masv,
                'idlop' => $dto->classId,
                'lanhoc' => $dto->attemptNumber,
                'namhoc' => $class->namhoc,
                'hocky' => $class->hocky,
                'trangthai' => 0, // Default
            ]);
        }

        return $errors;
    }

    public function deleteSvLhp($id, $type = null)
    {
        // Assuming $id is table_svlophocphan.id
        $result = DB::table('table_svlophocphan')->where('id', $id)->delete();
        $this->trail('deleteSvLhp', ['id' => $id, 'type' => $type]);

        return $result;
    }

    public function deleteAllSvLhp($classId)
    {
        $result = DB::table('table_svlophocphan')->where('idlop', $classId)->delete();
        $this->trail('deleteAllSvLhp', ['classId' => $classId]);

        return $result;
    }

    public function transferStudentToClass($svLhpId, $newClassId, $hocphanId)
    {
        // Update the class ID for the student's registration
        return DB::table('table_svlophocphan')
            ->where('id', $svLhpId)
            ->update([
                'idlop' => $newClassId,
                'trangthai' => 0, // Reset status?
            ]);
    }

    public function addTransferStudent($classId, $studentId, $hocphanId, $namhoc, $hocky, $lanhoc = 1)
    {
        // Check if exists
        $exists = DB::table('table_svlophocphan')
            ->where('masv', $studentId)
            ->where('idlop', $classId)
            ->exists();

        if ($exists) {
            return false;
        }

        return DB::table('table_svlophocphan')->insert([
            'masv' => $studentId,
            'idlop' => $classId,
            'lanhoc' => $lanhoc,
            'namhoc' => $namhoc,
            'hocky' => $hocky,
            'trangthai' => 0,
        ]);
    }

    public function upsertTrongso($classId, $typeId, $value)
    {
        $result = DB::table('table_trongso_lhp')->updateOrInsert(
            ['id_lhp' => $classId, 'id_trongso' => $typeId],
            ['trongso' => $value]
        );
        $this->trail('upsertTrongso', ['classId' => $classId, 'typeId' => $typeId, 'value' => $value]);

        return $result;
    }

    /**
     * Get student counts for multiple classes
     */
    public function getStudentCounts(array $classIds): array
    {
        $counts = DB::table('table_svlophocphan')
            ->whereIn('idlop', $classIds)
            ->where('trangthai', 0)
            ->select('idlop', DB::raw('COUNT(*) as total'))
            ->groupBy('idlop')
            ->pluck('total', 'idlop')
            ->toArray();

        return $counts;
    }

    /**
     * Get grading weights for multiple classes
     */
    public function getGradingWeights(array $classIds): array
    {
        $weights = DB::table('table_trongso_lhp')
            ->join('table_trongso', 'table_trongso_lhp.id_trongso', '=', 'table_trongso.id')
            ->whereIn('id_lhp', $classIds)
            ->select('table_trongso_lhp.*', 'table_trongso.matrongso', 'table_trongso.tentrongso')
            ->get()
            ->groupBy('id_lhp')
            ->toArray();

        return $weights;
    }

    /**
     * Get Doan (thesis) course IDs
     */
    public function getDoanCourseIds(): array
    {
        $doan = DB::table('table_hocphan_loai')
            ->select('values')
            ->where('type', '1')
            ->first();

        if (!$doan) {
            return [];
        }

        return array_map('intval', explode(',', $doan->values));
    }

    public function getTrongsoDisplay($classId)
    {
        return DB::table('table_trongso')
            ->leftJoin('table_trongso_lhp', function ($join) use ($classId) {
                $join->on('table_trongso.id', '=', 'table_trongso_lhp.id_trongso')
                    ->where('table_trongso_lhp.id_lhp', '=', $classId);
            })
            ->select('table_trongso.id AS id_trongso', 'table_trongso.matrongso', 'table_trongso.tentrongso', 'table_trongso_lhp.trongso', 'table_trongso_lhp.id')
            ->get();
    }

    public function getTeacherByEmail($email)
    {
        if (empty($email)) {
            return null;
        }

        return $this->giangvienService->findByEmail($email, ['id', 'hodem', 'ten', 'email']);
    }

    public function getStudentsInClass($classId, $serverType = null)
    {
        $query = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->leftJoin('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_svlophocphan.idlop', $classId)
            ->select(
                'table_sinhvien.masv',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                'table_sinhvien.lopsh_id',
                'table_svlophocphan.lanhoc',
                'table_svlophocphan.trangthai',
                'table_svlophocphan.id',
                DB::raw('table_svlophocphan.id AS svlophpid'),
                DB::raw('COALESCE(table_lopsh.tenlop, \'\') AS tenlop')
            );

        // $serverType logic if needed, currently just fetching list

        return $query->orderBy('table_sinhvien.ten', 'asc')->get();
    }

    public function getStudentEmailsInClass($classId, $onlyActive = true)
    {
        $query = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->where('table_svlophocphan.idlop', $classId);

        if ($onlyActive) {
            $query->where('table_svlophocphan.trangthai', 0);
        }

        return $query->pluck('email');
    }

    public function getStudentIdsInClass($classId)
    {
        return DB::table('table_svlophocphan')
            ->where('idlop', $classId)
            ->pluck('masv');
    }

    public function getClassDetailsData($id, ClassMemberQueryDTO $dto)
    {
        // Get class info
        $lophp = DB::table('table_lophocphan')
            ->where('id', $id)
            ->first();

        if (!$lophp) {
            return ['error' => 'KhÃ´ng tÃ¬m tháº¥y lá»›p há»c pháº§n'];
        }

        // Load student data from cache
        $studentCache = [];

        if (CacheHelper::exists('config/sinhvien.json')) {
            $cacheData = json_decode(CacheHelper::getRaw('config/sinhvien.json'), true);

            // Load detail data for phone numbers
            $detailCache = [];

            if (CacheHelper::exists('config/sinhvien_chitiet.json')) {
                $detailData = json_decode(CacheHelper::getRaw('config/sinhvien_chitiet.json'), true);

                foreach ($detailData as $detailItem) {
                    if (isset($detailItem['masv'])) {
                        $detailCache[$detailItem['masv']] = $detailItem;
                    }
                }
            }

            // Index by masv for fast lookup and merge phone
            foreach ($cacheData as $studentItem) {
                if (isset($studentItem['masv'])) {
                    // Merge phone from detail cache
                    if (isset($detailCache[$studentItem['masv']]) && isset($detailCache[$studentItem['masv']]['dienthoai'])) {
                        $studentItem['dienthoai'] = $detailCache[$studentItem['masv']]['dienthoai'];
                    }
                    $studentCache[$studentItem['masv']] = $studentItem;
                }
            }
        }

        // Get student list from table_svlophocphan
        $students = DB::table('table_svlophocphan')
            ->where('idlop', $id)
            ->select('masv')
            ->get();

        // Map student data from cache
        $sinhvien = $students->map(function ($sv) use ($studentCache) {
            $masv = $sv->masv;
            $studentData = $studentCache[$masv] ?? null;

            if ($studentData) {
                return (object)[
                    'id' => $studentData['id'] ?? null,
                    'masv' => $masv,
                    'hoten' => ($studentData['hodem'] ?? '') . ' ' . ($studentData['ten'] ?? ''),
                    'gioitinh' => $studentData['gioitinh'] ?? null,
                    'ngaysinh' => $studentData['ngaysinh'] ?? null,
                    'dienthoai' => $studentData['dienthoai'] ?? null,
                    'detail_url' => '/admincp/quan-ly-sinh-vien/' . $masv . '/xem',
                ];
            }

            return (object)[
                'id' => null,
                'masv' => $masv,
                'hoten' => 'Chưa có thông tin',
                'gioitinh' => null,
                'ngaysinh' => null,
                'dienthoai' => null,
                'detail_url' => '#',
            ];
        });

        // Calculate exact date based on week and day
        $thu = $dto->dayOfWeek; // e.g., "Hai", "Ba", "Tư"
        $tuan = $dto->weekNumber; // week number

        // Get semester start date
        $currentTermConfig = NamHocHelper::getPreferredNamHoc();
        $tuanbatdau = $currentTermConfig->batdaunamhoc;

        // Calculate date for this specific week and day
        $checkDate = date('Y-m-d'); // default to today

        if ($tuan && $thu) {
            $ngaybatdau = strtotime($tuanbatdau);

            // Map Vietnamese day names to day numbers (0=Sunday, 1=Monday, etc.)
            $dayMap = [
                'Hai' => 1,
                'Ba' => 2,
                'Tư' => 3,
                'Năm' => 4,
                'Sáu' => 5,
                'Bảy' => 6,
                'CN' => 0,
            ];

            if (isset($dayMap[$thu])) {
                // Calculate the date: start date + (week-1)*7 days + day offset
                $weekOffset = ($tuan - 1) * 7;
                $startDayOfWeek = date('N', $ngaybatdau); // 1=Monday, 7=Sunday
                $targetDay = 0 == $dayMap[$thu] ? 7 : $dayMap[$thu]; // Convert Sunday to 7
                $dayOffset = $targetDay - $startDayOfWeek;

                $totalOffset = $weekOffset + $dayOffset;
                $checkDate = date('Y-m-d', strtotime($tuanbatdau . ' +' . $totalOffset . ' days'));
            }
        }

        // Check attendance status for the calculated date
        $diemdanh = DB::table('table_diemdanh')
            ->where('idlop', $id)
            ->whereDate('ngaynghi', $checkDate)
            ->first();

        // Check if entire class was marked present (status = 1)
        $allPresent = $diemdanh && 1 == $diemdanh->trangthai;

        if ($allPresent) {
            // Status = 1: All students present, show all students as "Có mặt"
            $formattedStudents = $sinhvien->map(function (\stdClass $sv) {
                $sv->trangthai = 'Có mặt';
                $sv->class = 'text-success'; // CSS class

                return $sv;
            });
        } elseif ($diemdanh && 0 == $diemdanh->trangthai) {
            // Status = 0: Attendance taken, some might be absent
            // Fetch absences for this date
            $absences = DB::table('table_diemdanh')
                ->where('idlop', $id)
                ->whereDate('ngaynghi', $checkDate)
                ->where('trangthai', 0)
                ->pluck('masv')
                ->toArray();

            $formattedStudents = $sinhvien->map(function (\stdClass $sv) use ($absences) {
                if (in_array($sv->masv, $absences)) {
                    $sv->trangthai = 'Vắng mặt';
                    $sv->class = 'text-danger';
                } else {
                    $sv->trangthai = 'Có mặt';
                    $sv->class = 'text-success';
                }

                return $sv;
            });
        } else {
            // No attendance record found or other status
            $formattedStudents = $sinhvien->map(function (\stdClass $sv) {
                $sv->trangthai = 'Chưa điểm danh';
                $sv->class = 'text-muted';

                return $sv;
            });
        }

        return [
            'lophp' => $lophp,
            'sinhvien' => $formattedStudents,
            'checkDate' => $checkDate,
            'diemdanh' => $diemdanh,
        ];
    }

    public function getRegularClassesForAttendance(LophocphanFilterDTO $dto)
    {
        $namhocId = $dto->academicContext->academicYearId;
        $hocky = $dto->academicContext->semester;
        $todayStr = $dto->dayOfWeek;
        $tuanhientai = $dto->weekNumber ?? 0;

        $excludedHocphans = [8, 18, 33, 50, 63];
        $ds_lophp = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->where('table_lophocphan.hocky', $hocky)
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.thu', $todayStr)
            ->where(function ($query) use ($excludedHocphans) {
                $query->whereNotIn('table_lophocphan.id_hocphan', $excludedHocphans)
                    ->orWhereNull('table_lophocphan.id_hocphan');
            })
            ->orderBy('tenlop')
            ->select('table_lophocphan.*', 'table_giangvien.ten', 'table_giangvien.hodem', 'table_giangvien.phone', 'table_giangvien.chucdanh')
            ->get();

        if (2 == $hocky && $tuanhientai < 25) {
            $ds_lophp2 = DB::table('table_lophocphan')
                ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
                ->where('table_lophocphan.hocky', 1)
                ->where('table_lophocphan.namhoc', $namhocId)
                ->where('table_lophocphan.thu', $todayStr)
                ->where(function ($query) use ($excludedHocphans) {
                    $query->whereNotIn('table_lophocphan.id_hocphan', $excludedHocphans)
                        ->orWhereNull('table_lophocphan.id_hocphan');
                })
                ->orderBy('tenlop')
                ->select('table_lophocphan.*', 'table_giangvien.ten', 'table_giangvien.hodem', 'table_giangvien.phone', 'table_giangvien.chucdanh')
                ->get();
            $ds_lophp = $ds_lophp->merge($ds_lophp2);
        }

        if (2 == $hocky) {
            $ds_lophp2 = DB::table('table_lophocphan')
                ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
                ->where('table_lophocphan.hocky', 3)
                ->where('table_lophocphan.namhoc', $namhocId)
                ->where('table_lophocphan.thu', $todayStr)
                ->where(function ($query) use ($excludedHocphans) {
                    $query->whereNotIn('table_lophocphan.id_hocphan', $excludedHocphans)
                        ->orWhereNull('table_lophocphan.id_hocphan');
                })
                ->orderBy('tiet')
                ->select('table_lophocphan.*', 'table_giangvien.ten', 'table_giangvien.hodem', 'table_giangvien.phone', 'table_giangvien.chucdanh')
                ->get();
            $ds_lophp = $ds_lophp->merge($ds_lophp2);
        }

        if (1 == $hocky && $tuanhientai >= 23) {
            $ds_lophp2 = DB::table('table_lophocphan')
                ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
                ->where('table_lophocphan.hocky', 2)
                ->where('table_lophocphan.namhoc', $namhocId)
                ->where('table_lophocphan.thu', $todayStr)
                ->where(function ($query) use ($excludedHocphans) {
                    $query->whereNotIn('table_lophocphan.id_hocphan', $excludedHocphans)
                        ->orWhereNull('table_lophocphan.id_hocphan');
                })
                ->orderBy('tiet')
                ->select('table_lophocphan.*', 'table_giangvien.ten', 'table_giangvien.hodem', 'table_giangvien.phone', 'table_giangvien.chucdanh')
                ->get();
            $ds_lophp = $ds_lophp->merge($ds_lophp2);
        }

        return $ds_lophp;
    }

    public function getClassAttendance($id)
    {
        $nh = NamHocHelper::getPreferredNamHoc();

        $lop = DB::table('table_lopsh')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lopsh.gv_id')
            ->where('trangthai', 0)
            ->where('table_lopsh.id', $id)
            ->select('table_lopsh.id', 'table_lopsh.tenlop', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten')
            ->orderBy('table_lopsh.tenlop')->first();

        $isLophp = false;

        if (!$lop) {
            $lop = DB::table('table_lophocphan')
                ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
                ->where('table_lophocphan.id', $id)
                ->select('table_lophocphan.id', 'table_lophocphan.tenlop', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten')
                ->first();
            $isLophp = true;
        }

        if ($isLophp && $lop) {
            // Attendance for a specific Lophocphan - Show all students and their absence count in THIS class
            $studentList = DB::table('table_svlophocphan')
                ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
                ->leftJoin('table_diemdanh', function ($join) use ($id) {
                    $join->on('table_diemdanh.masv', '=', 'table_sinhvien.masv')
                        ->where('table_diemdanh.idlop', '=', $id)
                        ->where('table_diemdanh.trangthai', '=', 0);
                })
                ->where('table_svlophocphan.idlop', $id)
                ->select(
                    'table_sinhvien.id',
                    'table_sinhvien.hodem',
                    'table_sinhvien.ten',
                    'table_sinhvien.masv',
                    'table_sinhvien.ngaysinh',
                    DB::raw('COUNT(table_diemdanh.id) as lannghi')
                )
                ->groupBy('table_svlophocphan.masv')
                ->orderBy('table_sinhvien.ten')
                ->orderBy('table_sinhvien.hodem')
                ->get();
        } else {
            // Original logic for Home Class (LopSinhHoat) - Aggregate absences for students in that class
            $studentList = DB::table('table_sinhvien')
                ->join('table_diemdanh', 'table_diemdanh.masv', '=', 'table_sinhvien.masv')
                ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_diemdanh.idlop')
                ->where('lopsh_id', $id)
                ->where('table_lophocphan.namhoc', $nh['id'])
                ->where('table_lophocphan.hocky', $nh['hocky'])
                ->select('table_sinhvien.id', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.masv', 'table_sinhvien.ngaysinh', DB::raw('COUNT(table_diemdanh.idlop) as lannghi'))
                ->groupBy('table_sinhvien.masv')
                ->orderBy('table_sinhvien.masv')->get();
        }

        return [
            'dsSv' => $studentList,
            'lop' => $lop,
        ];
    }

    public function getStudentAttendanceDetails($masv)
    {
        $nh = NamHocHelper::getPreferredNamHoc();

        $absenceDetails = DB::table('table_sinhvien')
            ->join('table_diemdanh', 'table_diemdanh.masv', '=', 'table_sinhvien.masv')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_diemdanh.idlop')
            ->leftJoin('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->leftJoin('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_sinhvien.masv', $masv)
            ->where('table_lophocphan.namhoc', $nh['id'])
            ->where('table_lophocphan.hocky', $nh['hocky'])
            ->select(
                'table_diemdanh.ngaynghi',
                'table_diemdanh.idlop',
                'table_lophocphan.tenlop',
                'table_lophocphan.namhoc',
                'table_lophocphan.hocky',
                'table_giangvien.hodem as gv_hodem',
                'table_giangvien.ten as gv_ten',
                'table_hocphan.tenhocphan as ten_hoc_phan'
            )
            ->orderBy('table_diemdanh.ngaynghi', 'desc')
            ->get();

        // Use Sinhvien model or DB table
        // Original: Sinhvien::select...
        // Handler should probably import Sinhvien if not already used properly, or use DB.
        // File header has `use App\Entity\Lophocphan;` etc. check for Sinhvien.
        // It's not in imports. Adding full qualifier or using DB.

        $studentInfo = DB::table('table_sinhvien')
            ->where('masv', $masv)
            ->select('hodem', 'ten', 'masv', 'ngaysinh')
            ->first();

        return [
            'chitietVang' => $absenceDetails,
            'infoSv' => $studentInfo,
        ];
    }

    public function getClassListForAttendance()
    {
        return DB::table('table_lopsh')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lopsh.gv_id')
            ->where('trangthai', 0)
            ->select('table_lopsh.id', 'table_lopsh.tenlop', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten')
            ->orderBy('table_lopsh.tenlop')->get();
    }

    public function updateTiengAnhGrades($classId)
    {
        $class = DB::table('table_lophocphan')->find($classId);

        if (!$class) {
            return;
        }

        $exemptions = DB::table('table_hocphi_miengiam')
            ->where('namhoc', $class->namhoc)
            ->where('hocky', $class->hocky)
            ->pluck('masv')
            ->toArray();

        if (empty($exemptions)) {
            return;
        }

        DB::table('table_svlophocphan')
            ->where('idlop', $classId)
            ->whereIn('masv', $exemptions)
            ->update([
                'diem' => 10,
                'diemchu' => 'A',
                'diemt10' => 10,
            ]);
    }

    public function getDSLopGDPG(?AcademicContextDTO $dto = null)
    {
        $context = $this->getAdminContext();
        $currentTerm = $this->applySessionOverrides($dto);
        $namhoc = $context['namhoc'];

        $classList = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->where('table_lophocphan.namhoc', $currentTerm['id'])
            ->where('table_lophocphan.hocky', $currentTerm['hocky'])
            ->where('table_lophocphan.tenlop', 'like', '%Giáo dục quốc phòng%')
            ->select('table_lophocphan.id', 'table_lophocphan.id_hocphan AS hocphan_id', 'table_lophocphan.lhp_id', 'table_lophocphan.tenlop', 'table_lophocphan.soluong', 'table_lophocphan.tuan', 'table_lophocphan.phong', 'table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.ghichu', 'table_giangvien.ten', 'table_giangvien.hodem', 'table_giangvien.chucdanh')
            ->orderBy('table_lophocphan.tenlop', 'asc')
            ->paginate(50);

        return [
            'dsLophp' => $classList,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
        ];
    }

    public function getDSLopGDTC(?AcademicContextDTO $dto = null)
    {
        $context = $this->getAdminContext();
        $currentTerm = $this->applySessionOverrides($dto);
        $namhoc = $context['namhoc'];

        $hocphanIds = [8, 18, 33, 50]; // Physical Education IDs

        $classList = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->where('table_lophocphan.namhoc', $currentTerm['id'])
            ->where('table_lophocphan.hocky', $currentTerm['hocky'])
            ->whereIn('table_lophocphan.id_hocphan', $hocphanIds)
            ->select('table_lophocphan.id', 'table_lophocphan.id_hocphan AS hocphan_id', 'table_lophocphan.lhp_id', 'table_lophocphan.tenlop', 'table_lophocphan.soluong', 'table_lophocphan.tuan', 'table_lophocphan.phong', 'table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.ghichu', 'table_giangvien.ten', 'table_giangvien.hodem', 'table_giangvien.chucdanh')
            ->orderBy('table_lophocphan.tenlop', 'asc')
            ->paginate(50);

        return [
            'dsLophp' => $classList,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
        ];
    }

    public function updateClassGradingWeights($classId, $weights)
    {
        $chuyencan = (float)($weights['chuyen_can'] ?? 0);
        $baitap = (float)($weights['bai_tap'] ?? 0);
        $giuaky = (float)($weights['giua_ky'] ?? 0);
        $cuoiky = (float)($weights['cuoi_ky'] ?? 0);
        $doan = (float)($weights['do_an'] ?? 0);

        if (abs(($chuyencan + $baitap + $giuaky + $cuoiky + $doan) - 1.0) > 0.001) {
            return false;
        }

        $this->upsertTrongso($classId, 1, $chuyencan);
        $this->upsertTrongso($classId, 2, $baitap);
        $this->upsertTrongso($classId, 3, $giuaky);
        $this->upsertTrongso($classId, 4, $cuoiky);
        $this->upsertTrongso($classId, 5, $doan);

        return true;
    }

    /**
     * Get student info for transfer (Restored from controller logic)
     */
    public function getStudentForTransfer($id)
    {
        $result = DB::select('SELECT a.id AS svlophpid, a.*, b.*, c.tenlop, d.hodem as gv_hodem, d.ten as gv_ten, d.chucdanh as gv_chucdanh, a.idlop 
                              FROM table_svlophocphan AS a
                              JOIN table_sinhvien AS b ON a.masv = b.masv
                              JOIN table_lophocphan AS c ON a.idlop = c.id
                              LEFT JOIN table_giangvien AS d ON c.id_gv = d.id
                              WHERE a.id = ? ', [$id]);

        return $result ? $result[0] : null;
    }

    /**
     * Get class list for transfer target (Restored from controller logic)
     */
    public function getLhpForChuyen($namhoc, $hocky, $hocphanId)
    {
        return DB::select('SELECT a.id AS lhp_id, a.*, b.*, a.id AS idlop, 
                            (SELECT COUNT(*) FROM table_svlophocphan WHERE idlop = a.id) as siso_hientai 
                            FROM table_lophocphan AS a, table_giangvien AS b 
                            WHERE a.id_gv = b.id AND namhoc = ? AND hocky = ? AND a.id_hocphan = ?', [$namhoc, $hocky, $hocphanId]);
    }

    /**
     * Get comprehensive class statistics for info box
     */
    public function getClassStats($classId)
    {
        $stats = DB::table('table_lophocphan as lhp')
            ->leftJoin('table_giangvien as gv', 'lhp.id_gv', '=', 'gv.id')
            ->where('lhp.id', $classId)
            ->select(
                'lhp.id',
                'lhp.tenlop',
                'lhp.soluong',
                'lhp.id_hocphan',
                'gv.hodem as gv_hodem',
                'gv.ten as gv_ten',
                'gv.chucdanh as gv_chucdanh'
            )
            ->first();

        if (!$stats) {
            return null;
        }

        // Count current students
        $stats->siso_hientai = DB::table('table_svlophocphan')
            ->where('idlop', $classId)
            ->count();

        // Count teaching sessions (noidunggiangday)
        $stats->so_buoi_da_day = DB::table('table_lophocphan_noidung')
            ->where('lhp_id', $classId)
            ->count();

        // Count attendance sessions (distinct dates)
        $attendanceResult = DB::select('SELECT COUNT(DISTINCT(DATE(ngaynghi))) AS so_lan FROM table_diemdanh WHERE idlop = ?', [$classId]);
        $stats->so_lan_diem_danh = $attendanceResult[0]->so_lan ?? 0;

        return $stats;
    }

    public function getLopThucHanh($namhoc, $hocky, $id)
    {
        return DB::table('table_lophocphan')
            ->where('lhp_id', $id)
            ->where('namhoc', $namhoc)
            ->where('hocky', $hocky)
            ->get();
    }

    public function toggleLanhoc($svid)
    {
        $sv = DB::table('table_svlophocphan')->where('id', $svid)->first();

        if ($sv) {
            $newlan = 1 == $sv->lanhoc ? 2 : 1;
            DB::table('table_svlophocphan')->where('id', $svid)->update(['lanhoc' => $newlan]);
        }
    }

    /**
     * Get formatted teacher title and full name by ID.
     *
     * @param mixed $gvId
     *
     * @return string
     */
    public function getTeacherFullNameById($gvId): string
    {
        $gv = DB::select('SELECT * FROM table_giangvien WHERE id = ?', [$gvId]);

        if (count($gv) > 0) {
            return $gv[0]->chucdanh . ' ' . $gv[0]->hodem . ' ' . $gv[0]->ten;
        }

        return '';
    }

    /**
     * Find matching theory class ID for a practice class section.
     *
     * @param string $tenlop
     * @param mixed $hocky
     * @param mixed $namhoc
     *
     * @return int
     */
    public function getTheoryClassIdByName(string $tenlop, $hocky, $namhoc): int
    {
        if ('_' !== substr($tenlop, -1)) {
            return 0;
        }

        $tenloplythuyet = str_replace('_', '', $tenlop);
        $danhsachchitiet = DB::select(
            'SELECT id FROM table_lophocphan WHERE tenlop = ? AND hocky = ? AND namhoc = ?',
            [$tenloplythuyet, $hocky, $namhoc]
        );

        return count($danhsachchitiet) > 0 ? (int)$danhsachchitiet[0]->id : 0;
    }

    /**
     * Load dropdown options for creating class sections and schedules.
     *
     * @param mixed $namhoc
     * @param mixed $hocky
     *
     * @return array
     */
    public function getAddLhpDropdownData($namhoc, $hocky): array
    {
        return [
            'dshp' => DB::select('SELECT * FROM table_hocphan ORDER BY tenhocphan'),
            'loplythuyets' => DB::select(
                'SELECT a.* FROM table_lophocphan AS a WHERE a.lhp_id is null AND a.namhoc = ? AND a.hocky = ? ORDER BY a.tenlop',
                [$namhoc, $hocky]
            ),
            'giangviens' => DB::select('SELECT * FROM table_giangvien ORDER BY ten'),
            'phongs' => DB::select("SELECT * FROM table_phong WHERE tenphong != '' ORDER BY tenphong"),
        ];
    }

    /**
     * Load specialized course dropdown options for NMN schedule creation.
     *
     * @param mixed $namhoc
     * @param mixed $hocky
     *
     * @return array
     */
    public function getAddLhpNmnDropdownData($namhoc, $hocky): array
    {
        $chuyennganh = DB::select('SELECT * FROM table_hocphan_loai WHERE type = 6');
        $cnIds = array_values(array_filter(array_map(
            static fn (string $v): int => (int)trim($v),
            explode(',', (string)($chuyennganh[0]->values ?? ''))
        ), static fn (int $v): bool => $v > 0));

        if (empty($cnIds)) {
            $dshp = [];
            $loplythuyets = [];
        } else {
            $placeholders = implode(',', array_fill(0, count($cnIds), '?'));
            $dshp = DB::select(
                'SELECT * FROM table_hocphan WHERE id IN (' . $placeholders . ') ORDER BY tenhocphan',
                $cnIds
            );
            $loplythuyets = DB::select(
                'SELECT a.* FROM table_lophocphan AS a WHERE a.id_hocphan IN (' . $placeholders . ') AND a.lhp_id IS NULL AND a.namhoc = ? AND a.hocky = ? ORDER BY a.tenlop',
                array_merge($cnIds, [$namhoc, $hocky])
            );
        }

        return [
            'dshp' => $dshp,
            'loplythuyets' => $loplythuyets,
            'giangviens' => DB::select('SELECT * FROM table_giangvien ORDER BY ten'),
            'phongs' => DB::select("SELECT * FROM table_phong WHERE tenphong != '' ORDER BY tenphong"),
        ];
    }

    /**
     * Load teachers and non-empty rooms for seminar schedule creation.
     *
     * @return array
     */
    public function getTeachersAndRoomsDropdownData(): array
    {
        return [
            'giangviens' => DB::select('SELECT * FROM table_giangvien ORDER BY ten'),
            'phongs' => DB::select("SELECT * FROM table_phong WHERE tenphong != '' ORDER BY tenphong"),
        ];
    }

    /**
     * Load dropdown options for editing class sections and room bookings.
     *
     * @param mixed $namhoc
     * @param mixed $hocky
     *
     * @return array
     */
    public function getEditLhpDropdownData($namhoc, $hocky): array
    {
        return [
            'dshp' => DB::select('SELECT * FROM table_hocphan WHERE trangthai = 0 ORDER BY tenhocphan'),
            'giangviens' => DB::select('SELECT * FROM table_giangvien ORDER BY ten'),
            'phongs' => DB::select('SELECT * FROM table_phong ORDER BY tenphong'),
            'loplythuyets' => DB::select(
                'SELECT a.* FROM table_lophocphan AS a WHERE a.lhp_id is null AND a.namhoc = ? AND a.hocky = ? ORDER BY a.tenlop',
                [$namhoc, $hocky]
            ),
        ];
    }
}
