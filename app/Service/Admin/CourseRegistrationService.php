<?php

namespace App\Service\Admin;

use App\DTO\Admin\CourseRegistration\CourseConfirmationDTO;
use Illuminate\Support\Facades\DB;
use App\Entity\Namhoc;
use App\Entity\Sinhvien;
use App\Entity\Hocphi;

/**
 * CourseRegistrationService
 *
 * Handles course registration confirmation and management
 * Extracted from DangKyTinChiController
 */
class CourseRegistrationService
{
    /**
     * Get student registration confirmation data
     * Replaces: xacnhanhoc() and dangkytinchi()
     */
    public function getStudentRegistrationConfirmation(CourseConfirmationDTO $dto): array
    {
        // Validate DTO
        $errors = $dto->validate();

        if (!empty($errors)) {
            throw new \InvalidArgumentException(json_encode($errors));
        }

        // Get academic year
        $academicYear = $this->getAcademicYear($dto->academicYearId);
        $semester = $dto->semester ?? $academicYear->hocky;

        // Get student info
        $student = Sinhvien::select('id', 'masv', 'hodem', 'ten', 'nganh_id', 'khoahoc_id')
            ->where('masv', $dto->studentId)
            ->firstOrFail();

        // Check confirmation status
        $confirmationStatus = $this->checkConfirmationStatus($dto->studentId, $academicYear->id, $semester);

        // Get tuition receipts
        $receipts = $this->getTuitionReceipts($dto->studentId, $academicYear->id, $semester);

        // Get course load
        $courseLoad = $this->getCourseLoad($dto->studentId, $academicYear->id, $semester);

        // Get schedule
        $schedule = $this->getStudentSchedule($dto->studentId, $academicYear->id, $semester);

        return [
            'student' => $student,
            'academicYear' => $academicYear,
            'semester' => $semester,
            'confirmationStatus' => $confirmationStatus,
            'receipts' => $receipts,
            'courseLoad' => $courseLoad,
            'schedule' => $schedule,
        ];
    }

    /**
     * Confirm student registration
     * Replaces: xacnhanok()
     */
    public function confirmRegistration(string $studentId, int $academicYearId, int $semester): array
    {
        try {
            DB::beginTransaction();

            // Update all student's course registrations to confirmed (trangthai = 1)
            $updated = DB::table('table_svlophocphan')
                ->where('masv', $studentId)
                ->where('namhoc', $academicYearId)
                ->where('hocky', $semester)
                ->update(['trangthai' => 1]);

            DB::commit();

            return [
                'success' => true,
                'message' => 'Xác nhận đăng ký thành công',
                'updated' => $updated,
            ];
        } catch (\Exception $e) {
            DB::rollBack();

            throw new \Exception('Lỗi khi xác nhận đăng ký: ' . $e->getMessage());
        }
    }

    /**
     * Delete registration confirmation
     * Replaces: xoaxacnhan()
     */
    public function deleteConfirmation(string $studentId, int $academicYearId, int $semester): array
    {
        try {
            DB::beginTransaction();

            // Update all student's course registrations to unconfirmed (trangthai = 0)
            $updated = DB::table('table_svlophocphan')
                ->where('masv', $studentId)
                ->where('namhoc', $academicYearId)
                ->where('hocky', $semester)
                ->update(['trangthai' => 0]);

            DB::commit();

            return [
                'success' => true,
                'message' => 'Hủy xác nhận thành công',
                'updated' => $updated,
            ];
        } catch (\Exception $e) {
            DB::rollBack();

            throw new \Exception('Lỗi khi hủy xác nhận: ' . $e->getMessage());
        }
    }

    /**
     * Delete course class registration
     * Replaces: xoalophocphan()
     */
    public function deleteCourseClass(int $registrationId): array
    {
        try {
            DB::beginTransaction();

            // Delete the specific registration
            $deleted = DB::table('table_svlophocphan')
                ->where('id', $registrationId)
                ->delete();

            DB::commit();

            return [
                'success' => true,
                'message' => 'Xóa lớp học phần thành công',
                'deleted' => $deleted,
            ];
        } catch (\Exception $e) {
            DB::rollBack();

            throw new \Exception('Lỗi khi xóa lớp học phần: ' . $e->getMessage());
        }
    }

    /**
     * Get students exempt from tuition
     * Replaces: svmienhocphi()
     */
    public function getStudentsExemptFromTuition(int $academicYearId, int $semester): array
    {
        $students = DB::table('table_svlophocphan')
            ->select('masv')
            ->where('namhoc', $academicYearId)
            ->where('hocky', $semester)
            ->where('miengiam', 1)
            ->distinct()
            ->get();

        return [
            'students' => $students,
            'count' => $students->count(),
        ];
    }

    /**
     * Get academic year by ID or current
     */
    private function getAcademicYear(?int $id): object
    {
        if ($id) {
            return Namhoc::findOrFail($id);
        }

        return Namhoc::where('hienhanh', 1)->firstOrFail();
    }

    /**
     * Check confirmation status
     */
    private function checkConfirmationStatus(string $studentId, int $academicYearId, int $semester): array
    {
        $totalCount = DB::table('table_svlophocphan')
            ->where('masv', $studentId)
            ->where('namhoc', $academicYearId)
            ->where('hocky', $semester)
            ->count();

        $confirmedCount = DB::table('table_svlophocphan')
            ->where('masv', $studentId)
            ->where('namhoc', $academicYearId)
            ->where('hocky', $semester)
            ->where('trangthai', 1)
            ->count();

        $unconfirmedCount = DB::table('table_svlophocphan')
            ->where('masv', $studentId)
            ->where('namhoc', $academicYearId)
            ->where('hocky', $semester)
            ->where('trangthai', 0)
            ->count();

        $isConfirmed = false;

        if ($confirmedCount > 0) {
            $isConfirmed = true;
        } elseif ($unconfirmedCount > 0) {
            $isConfirmed = 'HP'; // Has pending registrations
        }

        return [
            'total' => $totalCount,
            'confirmed' => $confirmedCount,
            'unconfirmed' => $unconfirmedCount,
            'status' => $isConfirmed,
        ];
    }

    /**
     * Get tuition receipts
     */
    private function getTuitionReceipts(string $studentId, int $academicYearId, int $semester): array
    {
        $receipts = Hocphi::select('sobienlai', 'hodem', 'ten', 'ngaythu', 'hocky_thuhocphi', 'namhoc_thuhocphi')
            ->where('masv', $studentId)
            ->join('users', 'table_hocphi.nguoithu', 'users.id')
            ->join('table_giangvien', 'table_giangvien.username', 'users.username')
            ->where('table_hocphi.namhoc', $academicYearId)
            ->where('table_hocphi.hocky', $semester)
            ->distinct()
            ->get();

        return $receipts->toArray();
    }

    /**
     * Get course load
     */
    private function getCourseLoad(string $studentId, int $academicYearId, int $semester): object
    {
        $courseLoad = DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $studentId)
            ->where('table_svlophocphan.namhoc', $academicYearId)
            ->where('table_svlophocphan.hocky', $semester)
            ->whereNull('table_lophocphan.lhp_id')
            ->select(DB::raw('SUM(table_hocphan.sotc) as sotc, COUNT(table_hocphan.id) as sohocphan'))
            ->first();

        return $courseLoad;
    }

    /**
     * Get student schedule
     */
    private function getStudentSchedule(string $studentId, int $academicYearId, int $semester): array
    {
        $schedule = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $studentId)
            ->where('table_lophocphan.namhoc', $academicYearId)
            ->where('table_lophocphan.hocky', $semester)
            ->whereNull('table_lophocphan.lhp_id')
            ->select(
                'table_svlophocphan.lanhoc',
                'table_svlophocphan.id AS svid',
                'table_lophocphan.tenlop',
                'table_hocphan.sotc',
                'table_giangvien.hodem',
                'table_giangvien.ten',
                'table_giangvien.chucdanh',
                'tuan',
                'phong',
                'thu',
                'tiet'
            )
            ->orderBy('table_svlophocphan.lanhoc')
            ->orderBy('table_lophocphan.tenlop')
            ->get();

        return $schedule->toArray();
    }
}
