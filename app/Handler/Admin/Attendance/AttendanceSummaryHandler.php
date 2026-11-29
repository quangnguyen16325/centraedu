<?php

namespace App\Handler\Admin\Attendance;

use App\Handler\BaseHandler;
use App\Repository\Eloquent\Admin\AttendanceStatisticsRepository;
use App\Service\Admin\AcademicYearService;
use Illuminate\Support\Facades\DB;

class AttendanceSummaryHandler extends BaseHandler
{
    private $repository;
    private $academicYearService;

    public function __construct(
        AttendanceStatisticsRepository $repository,
        AcademicYearService $academicYearService
    ) {
        $this->repository = $repository;
        $this->academicYearService = $academicYearService;
    }

    /**
     * Get attendance summary for a class
     */
    public function getSummaryByClass(int $classId): array
    {
        try {
            $students = $this->repository->getStudentsByClassId($classId);
            $class = $this->repository->getClassById($classId);

            // Fetch total class absences
            $maxAbsence = DB::select('SELECT COUNT(DISTINCT(DATE(ngaynghi))) AS maxnghi FROM table_diemdanh WHERE idlop = ? AND (trangthai = 0 OR trangthai = 2)', [$classId]);
            $maxAbsenceVal = count($maxAbsence) > 0 ? $maxAbsence[0]->maxnghi : 0;

            // Fetch student absences (count)
            $absenceArray = DB::select("SELECT masv, COUNT(DISTINCT(DATE(ngaynghi))) AS 'solannghihoc' FROM table_diemdanh WHERE idlop = ? AND (trangthai = 0 OR trangthai = 2) GROUP BY masv", [$classId]);
            $absenceMap = [];

            foreach ($absenceArray as $a) {
                $absenceMap[$a->masv] = $a->solannghihoc;
            }

            // Fetch detailed student absences with lesson content
            $detailedAbsences = DB::select('
                SELECT d.masv, d.ngaynghi, MAX(n.noidung) as noidung
                FROM table_diemdanh d
                LEFT JOIN table_lophocphan_noidung n
                    ON DATE(n.ngaytao) = DATE(d.ngaynghi) AND n.lhp_id = d.idlop
                WHERE d.idlop = ? AND (d.trangthai = 0 OR d.trangthai = 2)
                GROUP BY d.masv, d.ngaynghi
                ORDER BY d.ngaynghi DESC
            ', [$classId]);

            $studentAbsenceDetails = [];

            foreach ($detailedAbsences as $abs) {
                if (!isset($studentAbsenceDetails[$abs->masv])) {
                    $studentAbsenceDetails[$abs->masv] = [];
                }
                $studentAbsenceDetails[$abs->masv][] = $abs;
            }

            // Fetch CC weight
            $ccWeight = DB::table('table_trongso_lhp')
                ->join('table_trongso', 'table_trongso.id', '=', 'table_trongso_lhp.id_trongso')
                ->where('table_trongso_lhp.id_lhp', $classId)
                ->where('table_trongso.matrongso', 'chuyen_can')
                ->value('table_trongso_lhp.trongso');

            $studentsArr = $students->toArray();

            foreach ($studentsArr as &$sv) {
                $masv = $sv['masv'];
                $sv['so_lan_nghi'] = isset($absenceMap[$masv]) ? $absenceMap[$masv] : 0;
                $sv['chitiet_vang'] = isset($studentAbsenceDetails[$masv]) ? $studentAbsenceDetails[$masv] : [];
                $sv['max_nghi'] = $maxAbsenceVal;

                // Parse diem_phu for CC
                $diem_cc = '';

                if (isset($sv['diem_phu']) && null !== $sv['diem_phu']) {
                    $diemParts = explode(',', $sv['diem_phu']);

                    if (count($diemParts) > 0 && '' !== trim($diemParts[0])) {
                        $diem_cc = trim($diemParts[0]);
                    }
                }
                $sv['diem_cc'] = $diem_cc;
                $sv['trongso_cc'] = $ccWeight ?: 0;
            }

            return [
                'dsSv' => $studentsArr,
                'lop' => $class,
            ];
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Get attendance statistics
     */
    public function getStatistics(?int $departmentId = null): array
    {
        try {
            $academicYears = json_decode(json_encode($this->academicYearService->getAllAcademicYears()));
            $currentAcademicYear = $this->academicYearService->getCurrentAcademicYear();

            if (!$currentAcademicYear) {
                throw new \Exception('Current academic year not found');
            }

            $classSections = $this->repository->getClassSectionsForStatistics(
                $currentAcademicYear->id,
                $currentAcademicYear->hocky,
                $departmentId
            );

            return [
                'dsLophp' => $classSections,
                'namhoc' => $academicYears,
                'nhHienhanh' => $currentAcademicYear,
            ];
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Get teacher info by email
     */
    public function getTeacherByEmail(string $email): ?object
    {
        return $this->repository->getTeacherByEmail($email);
    }

    /**
     * Get teacher info by username
     */
    public function getTeacherByUsername(string $username): ?object
    {
        return $this->repository->getTeacherByUsername($username);
    }

    /**
     * Get user level by username
     */
    public function getUserLevel(string $username): ?object
    {
        return $this->repository->getUserLevel($username);
    }
}
