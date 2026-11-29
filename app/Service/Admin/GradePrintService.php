<?php

namespace App\Service\Admin;

use App\Repository\Eloquent\Admin\GradePrintRepository;
use App\DTO\Admin\Grade\PrintGradeDTO;
use Carbon\Carbon;

/**
 * Grade Print Service - Reusable business logic for grade printing
 */
class GradePrintService
{
    private $repository;

    public function __construct(GradePrintRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Process grade printing request
     */
    public function processGradePrint(PrintGradeDTO $dto): array
    {
        // Validate DTO
        $errors = $dto->validate();

        if (!empty($errors)) {
            throw new \InvalidArgumentException(json_encode($errors));
        }

        // Get student information first
        $student = $this->repository->getStudentFullInfo($dto->maSV);

        if (!$student) {
            throw new \Exception('Không tìm thấy sinh viên');
        }

        // Determine which grades to fetch
        if ($dto->ck) {
            // All passing grades (cumulative)
            $grades = $this->repository->getAllPassingGrades($dto->maSV);
            $title = '';
        } elseif ($dto->cn) {
            // Grades by academic year
            $grades = $this->repository->getGradesByAcademicYear($dto->maSV, $dto->namhoc);
            $academicYear = $this->repository->getAcademicYearById($dto->namhoc);
            $title = 'Năm học ' . $academicYear->nambatdau . ' - ' . $academicYear->namketthuc;
        } else {
            // Grades by semester
            $grades = $this->repository->getGradesBySemester($dto->maSV, $dto->namhoc, $dto->hocky);
            $academicYear = $this->repository->getAcademicYearById($dto->namhoc);
            $title = 'Học kỳ ' . $dto->hocky . ' Năm học ' . $academicYear->nambatdau . ' - ' . $academicYear->namketthuc;
        }

        // Get current date
        $now = [
            'year' => Carbon::now()->year,
            'month' => Carbon::now()->month,
            'day' => Carbon::now()->day,
        ];

        return [
            'success' => true,
            'data' => [
                'diem' => $grades,
                'sinhvien' => $student,
                'now' => $now,
                'tk' => $title,
            ],
        ];
    }

    /**
     * Get student grades summary
     */
    public function getStudentGradesSummary(string $studentId): array
    {
        $student = $this->repository->getStudentFullInfo($studentId);

        if (!$student) {
            throw new \Exception('Không tìm thấy sinh viên');
        }

        $allGrades = $this->repository->getAllPassingGrades($studentId);

        return [
            'success' => true,
            'student' => $student,
            'grades' => $allGrades,
            'total_credits' => $allGrades->sum('sotinchi'),
            'total_courses' => $allGrades->count(),
        ];
    }
}
