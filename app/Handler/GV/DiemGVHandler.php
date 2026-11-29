<?php

namespace App\Handler\GV;

use App\Entity\Lophocphan;
use App\Entity\Namhoc;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Service\GiangvienService;
use App\Service\HocphanService;
use App\DTO\GV\GradingReportDTO;

use App\Helpers\CacheHelper;
class DiemGVHandler
{
    private GiangvienService $giangvienService;
    private HocphanService $hocphanService;

    public function __construct(GiangvienService $giangvienService, HocphanService $hocphanService)
    {
        $this->giangvienService = $giangvienService;
        $this->hocphanService = $hocphanService;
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
     * Get basic class information
     */
    public function getClassInfo($id)
    {
        $classInfo = Lophocphan::query()->select(
            'table_lophocphan.id',
            'table_lophocphan.tenlop',
            'table_lophocphan.id_hocphan',
            'table_giangvien.hodem',
            'table_giangvien.ten',
            'table_giangvien.chucdanh',
            'table_lophocphan.namhoc',
            'table_lophocphan.hocky',
            'table_lophocphan.id_gv',
            'table_lophocphan.id_gv2',
            'table_lophocphan.trangthai',
            'table_lophocphan.lhp_id'
        )
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.id', $id)
            ->first();

        if (!$classInfo) {
            return null;
        }

        $credits = $this->hocphanService->findByIdFields($classInfo->id_hocphan, ['sotc']);

        return compact('classInfo', 'credits');
    }

    /**
     * Get the current academic year/semester context, respecting session overrides
     */
    public function getAcademicYearContext($classId, ?object $dto = null)
    {
        $context = $this->applySessionOverrides($dto);

        // If no explicit override from DTO or Session, fall back to class's own term
        if (!($dto && ($dto->namhoc || $dto->hocky)) && !session()->has('namhoc') && !session()->has('hocky')) {
            $classInfo = Lophocphan::query()->find($classId);

            if ($classInfo) {
                $context['id'] = $classInfo->namhoc;
                $context['hocky'] = $classInfo->hocky;
            }
        }

        return $context;
    }

    /**
     * Get grading weights for a class
     */
    public function getGradingWeights($classId, $filterZero = false)
    {
        $query = DB::table('table_trongso_lhp')
            ->join('table_trongso', 'table_trongso.id', '=', 'table_trongso_lhp.id_trongso')
            ->where('table_trongso_lhp.id_lhp', $classId)
            ->orderBy('table_trongso.trongso')
            ->select('table_trongso.matrongso', 'table_trongso.trongso', 'tentrongso', 'table_trongso.id', 'table_trongso_lhp.trongso as value');

        if ($filterZero) {
            $query->where('table_trongso_lhp.trongso', '<>', '0');
        }

        return $query->get();
    }

    public function getStudentGrades($classId, GradingReportDTO $dto = null, ?object $queryDto = null)
    {
        if (null === $dto) {
            $dto = new GradingReportDTO();
        }

        $query = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_svlophocphan.idlop', $classId)
            ->groupBy('table_svlophocphan.masv')
            ->orderBy('table_sinhvien.ten')
            ->orderBy('table_sinhvien.hodem')
            ->orderBy('table_svlophocphan.masv');

        $baseSelects = [
            'table_svlophocphan.masv',
            'table_sinhvien.hodem',
            'table_sinhvien.ten',
            'table_sinhvien.ngaysinh',
            'table_lopsh.tenlop',
            'table_svlophocphan.diem',
            'table_svlophocphan.diem_phu',
            'table_svlophocphan.diemchu',
            'table_svlophocphan.diemt10',
        ];

        $selects = $baseSelects;

        if (!empty($dto->additionalSelects)) {
            $selects = array_merge($selects, $dto->additionalSelects);
        }

        $query->select($selects);

        // Apply filters
        if ($dto->checkLock) {
            $lockTime = $this->getLockTime();

            if ($lockTime && $lockTime < time()) {
                $query->where('table_svlophocphan.trangthai', 0);
            }
        }

        $students = $query->get();

        // Merge special cases (Miengiam / Giahan)
        if ($dto->mergeSpecialCases) {
            $context = $this->getAcademicYearContext($classId, $queryDto);
            $studentsArray = $students->toArray();

            // Define selects for special cases to match structure
            $specialSelects = $selects;
            // Special cases usually join with table_hocphi so they might have 'table_hocphi.trangthai'
            if (!empty($dto->specialCaseSelects)) {
                $specialSelects = array_merge($selects, $dto->specialCaseSelects);
            }

            $studentsArray = $this->mergeSpecialCases($classId, $studentsArray, $context, $specialSelects);

            return $studentsArray;
        }

        return $students;
    }

    private function getLockTime()
    {
        try {
            $status = CacheHelper::get('config/hocphi_khoahethong.json');

            if ($status && isset($status[0]->thoigiankhoa)) {
                return strtotime($status[0]->thoigiankhoa);
            }
        } catch (\Exception $e) {
        }

        return null;
    }

    private function mergeSpecialCases($classId, $studentArray, $context, $selects)
    {
        $studentIds = array_column($studentArray, 'masv');
        $types = ['miengiam', 'giahan']; // table_hocphi_miengiam, table_hocphi_giahan

        foreach ($types as $type) {
            $table = "table_hocphi_{$type}";

            $specialQuery = DB::table('table_svlophocphan')
                ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
                ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
                ->join($table, "$table.masv", '=', 'table_sinhvien.masv')
                ->leftJoin('table_hocphi', 'table_hocphi.masv', '=', 'table_svlophocphan.masv')
                ->where('table_svlophocphan.idlop', $classId)
                ->where('table_svlophocphan.trangthai', '1')
                ->where("$table.namhoc", $context['id'])
                ->where("$table.hocky", $context['hocky'])
                ->orderBy('table_svlophocphan.masv')
                ->select($selects)
                ->distinct('masv')
                ->get()->toArray();

            foreach ($specialQuery as $key => $item) {
                if (in_array($item->masv, $studentIds)) {
                    unset($specialQuery[$key]);
                }
            }

            $studentArray = array_merge($studentArray, $specialQuery);
        }

        return $studentArray;
    }

    public function getSpecialCaseStudentIds($classId)
    {
        $context = $this->getAcademicYearContext($classId);
        $ids = [];
        $types = ['miengiam', 'giahan'];

        foreach ($types as $type) {
            $table = "table_hocphi_{$type}";
            $results = DB::table('table_svlophocphan')
                ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
                ->join($table, "$table.masv", '=', 'table_sinhvien.masv')
                ->where('table_svlophocphan.idlop', $classId)
                ->where('table_svlophocphan.trangthai', '1')
                ->where("$table.namhoc", $context['id'])
                ->where("$table.hocky", $context['hocky'])
                ->select('table_svlophocphan.masv')
                ->get();

            foreach ($results as $r) {
                $ids[] = $r->masv;
            }
        }

        return array_unique($ids);
    }

    /**
     * Get list of students eligible for exemption/extension (simple list of IDs)
     */
    public function getSpecialCaseIds($type, $yearId, $semester)
    {
        $list = [];

        try {
            $data = CacheHelper::get("config/{$type}_{$yearId}_{$semester}.json");

            if ($data) {
                foreach ($data as $m) {
                    $list[] = $m->masv;
                }
            }
        } catch (\Exception $e) {
        }

        return $list;
    }

    /**
     * Sort student list by name key or ID
     */
    public function sortStudentList($students, $typeSort)
    {
        $students = array_values((array)$students); // Ensure array keys are reset

        if (1 == $typeSort) { // Sort by Name
            usort($students, function ($a, $b) {
                $a = (object)$a;
                $b = (object)$b;

                $str = [
                    'a',
                    'a',
                    'a',
                    'a',
                    'a',
                    'a',
                    'a',
                    'a',
                    'a',
                    'a',
                    'a',
                    'a',
                    'a',
                    'a',
                    'a',
                    'a',
                    'a',
                    'e',
                    'e',
                    'e',
                    'e',
                    'e',
                    'e',
                    'e',
                    'e',
                    'e',
                    'e',
                    'e',
                    'i',
                    'i',
                    'i',
                    'i',
                    'i',
                    'o',
                    'o',
                    'o',
                    'o',
                    'o',
                    'o',
                    'o',
                    'o',
                    'o',
                    'o',
                    'o',
                    'o',
                    'o',
                    'o',
                    'o',
                    'o',
                    'o',
                    'u',
                    'u',
                    'u',
                    'u',
                    'u',
                    'u',
                    'u',
                    'u',
                    'u',
                    'u',
                    'u',
                    'y',
                    'y',
                    'y',
                    'y',
                    'y',
                    'd',
                    'A',
                    'A',
                    'A',
                    'A',
                    'A',
                    'A',
                    'A',
                    'A',
                    'A',
                    'A',
                    'A',
                    'A',
                    'A',
                    'A',
                    'A',
                    'A',
                    'A',
                    'E',
                    'E',
                    'E',
                    'E',
                    'E',
                    'E',
                    'E',
                    'E',
                    'E',
                    'E',
                    'E',
                    'I',
                    'I',
                    'I',
                    'I',
                    'I',
                    'O',
                    'O',
                    'O',
                    'O',
                    'O',
                    'O',
                    'O',
                    'O',
                    'O',
                    'O',
                    'O',
                    'O',
                    'O',
                    'O',
                    'O',
                    'O',
                    'O',
                    'U',
                    'U',
                    'U',
                    'U',
                    'U',
                    'U',
                    'U',
                    'U',
                    'U',
                    'U',
                    'U',
                    'Y',
                    'Y',
                    'Y',
                    'Y',
                    'Y',
                    'D',
                ];
                $str2 = [
                    'á',
                    'à',
                    'ả',
                    'ã',
                    'ạ',
                    'ă',
                    'ắ',
                    'ằ',
                    'ẳ',
                    'ẵ',
                    'ặ',
                    'â',
                    'ấ',
                    'ầ',
                    'ẩ',
                    'ẫ',
                    'ậ',
                    'é',
                    'è',
                    'ẻ',
                    'ẽ',
                    'ẹ',
                    'ê',
                    'ế',
                    'ề',
                    'ể',
                    'ễ',
                    'ệ',
                    'í',
                    'ì',
                    'ỉ',
                    'ĩ',
                    'ị',
                    'ó',
                    'ò',
                    'ỏ',
                    'õ',
                    'ọ',
                    'ô',
                    'ố',
                    'ồ',
                    'ổ',
                    'ỗ',
                    'ộ',
                    'ơ',
                    'ớ',
                    'ờ',
                    'ở',
                    'ỡ',
                    'ợ',
                    'ú',
                    'ù',
                    'ủ',
                    'ũ',
                    'ụ',
                    'ư',
                    'ứ',
                    'ừ',
                    'ử',
                    'ữ',
                    'ự',
                    'ý',
                    'ỳ',
                    'ỷ',
                    'ỹ',
                    'ỵ',
                    'đ',
                    'Á',
                    'À',
                    'Ả',
                    'Ã',
                    'Ạ',
                    'Ă',
                    'Ắ',
                    'Ằ',
                    'Ẳ',
                    'Ẵ',
                    'Ặ',
                    'Â',
                    'Ấ',
                    'Ầ',
                    'Ẩ',
                    'Ẫ',
                    'Ậ',
                    'É',
                    'È',
                    'Ẻ',
                    'Ẽ',
                    'Ẹ',
                    'Ê',
                    'Ế',
                    'Ề',
                    'Ể',
                    'Ễ',
                    'Ệ',
                    'Í',
                    'Ì',
                    'Ỉ',
                    'Ĩ',
                    'Ị',
                    'Ó',
                    'Ò',
                    'Ỏ',
                    'Õ',
                    'Ọ',
                    'Ô',
                    'Ố',
                    'Ồ',
                    'Ổ',
                    'ỗ',
                    'Ộ',
                    'Ơ',
                    'Ớ',
                    'Ờ',
                    'Ở',
                    'Ỡ',
                    'Ợ',
                    'Ú',
                    'Ù',
                    'Ủ',
                    'Ũ',
                    'Ụ',
                    'Ư',
                    'Ứ',
                    'Ừ',
                    'Ử',
                    'Ữ',
                    'Ự',
                    'Ý',
                    'Ỳ',
                    'Ỷ',
                    'Ỹ',
                    'Ỵ',
                    'Đ',
                ];

                $aTen = str_replace($str2, $str, $a->ten);
                $bTen = str_replace($str2, $str, $b->ten);

                if (0 == strcmp($aTen, $bTen)) {
                    $aHodem = str_replace($str2, $str, $a->hodem);
                    $bHodem = str_replace($str2, $str, $b->hodem);

                    return strcmp($aHodem, $bHodem);
                } else {
                    return strcmp($aTen, $bTen);
                }
            });
        } else {
            usort($students, function ($a, $b) {
                $a = (object)$a;
                $b = (object)$b;

                return strcmp($a->masv, $b->masv);
            });
        }

        return $students;
    }

    /**
     * Get data for General Grade Board (Bang diem tong hop)
     */
    public function getTongHopGrades($classId, ?object $queryDto = null)
    {
        $dto = new GradingReportDTO(
            checkLock: true,
            mergeSpecialCases: true,
            includeStatus: true,
            specialCaseSelects: ['table_hocphi.trangthai']
        );
 
        return $this->getStudentGrades($classId, $dto, $queryDto);
    }

    /**
     * Generate QR Code content and image
     */
    public function getQRGrades($classId, $type)
    {
        $dto = new GradingReportDTO(
            checkLock: true,
            mergeSpecialCases: true,
            specialCaseSelects: ['table_hocphi.trangthai']
        );

        $dssvlhp = $this->getStudentGrades($classId, $dto);

        $now = getdate();
        $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];

        $source = $classId . "\r\n";
        $source .= ('cuoiky' == $type ? 'cuoiky' : 'giuaky') . "\r\n";
        $source .= $currentDate . "\r\n";

        foreach ($dssvlhp as $item) {
            $diemItem = explode(',', $item->diem_phu);

            if ('cuoiky' == $type) {
                $diem = isset($diemItem[3]) ? $diemItem[3] : '';
            } else {
                $diem = isset($diemItem[2]) ? $diemItem[2] : '';
            }
            $source .= strtoupper($item->masv) . "\t" . $diem;
            $source .= "\r\n";
        }

        return $this->generateQRCode($source);
    }

    private function generateQRCode($source)
    {
        $barcode = new \Com\Tecnick\Barcode\Barcode();
        $dir = 'storage/app/public/qrcode/';

        // Ensure directory exists
        if (!file_exists(base_path($dir))) {
            mkdir(base_path($dir), 0755, true);
        }

        $qrcodeObj = $barcode->getBarcodeObj('QRCODE,H', $source, -16, -16, 'black', [-2, -2, -2, -2])->setBackgroundColor('#f5f5f5');
        $imageData = $qrcodeObj->getPngData();

        return $imageData;
    }

    /**
     * Get grades for authorized exam students (Du thi)
     */
    public function getExamGrades($classId, $type)
    {
        $dto = new GradingReportDTO(
            checkLock: true,
            mergeSpecialCases: true,
            includeStatus: true,
            specialCaseSelects: ['table_hocphi.trangthai'],
            additionalSelects: ('cuoiky' == $type) ? ['table_svlophocphan.trangthai'] : []
        );

        $dssvlhp = $this->getStudentGrades($classId, $dto);

        if ('cuoiky' == $type) {
            $specialIds = $this->getSpecialCaseStudentIds($classId);
            $dssvlhp = array_filter((array)$dssvlhp, function ($s) use ($specialIds) {
                $tt = isset($s->trangthai) ? $s->trangthai : 0;

                return 0 == $tt || in_array($s->masv, $specialIds);
            });
        }

        return $dssvlhp;
    }

    /**
     * Get grades for deferred exam students (Hoan thi)
     */
    public function getDeferredExamGrades($classId, ?object $queryDto = null)
    {
        $dsvangthi = DB::select('SELECT masv FROM table_hoanthi WHERE idlop = ?', [$classId]);
        $masvList = array_map(function ($item) {
            return $item->masv;
        }, $dsvangthi);

        if (empty($masvList)) {
            return [];
        }

        // Manual query strictly for Hoan Thi students as getStudentGrades might not filter by specific MASV list efficiently without modification
        // But we can reuse getStudentGrades if we pass a filter, or just query manually here since it's specific.
        // Let's reuse getStudentGrades but filter the result? Or modify getStudentGrades to accept 'masv_list'.
        // For speed, let's just query directly here similar to original logic but cleaner.

        $query = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_svlophocphan.idlop', $classId)
            ->whereIn('table_svlophocphan.masv', $masvList)
            ->select('table_svlophocphan.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.ngaysinh', 'table_lopsh.tenlop', 'table_svlophocphan.diem', 'table_svlophocphan.diem_phu', 'table_svlophocphan.diemchu', 'table_svlophocphan.diemt10')
            ->orderBy('table_sinhvien.ten')
            ->orderBy('table_sinhvien.hodem')
            ->get();

        return $query;
    }

    /**
     * Get teacher info + active year for auth check in bangDiemgiuaky/bangDiemcuoiky
     */
    public function getTeacherAuth(string $email, ?object $dto = null): array
    {
        $Teacher = $this->giangvienService->findByEmail($email);
        $activeYear = (object)$this->applySessionOverrides($dto);

        return [
            'teacher_info' => $Teacher,
            'active_year' => $activeYear,
        ];
    }

    /**
     * Get absent students (van gthi / hoan thi) for a class.
     */
    public function getAbsentStudents(int $classId): array
    {
        return DB::select('SELECT masv FROM table_hoanthi WHERE idlop = ?', [$classId]);
    }
}
