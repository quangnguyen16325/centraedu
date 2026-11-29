<?php

namespace App\Service\Admin;

use App\Repository\Eloquent\Admin\ExamPostponementRepository;
use App\DTO\Admin\Exam\CheckExamPostponementDTO;
use App\DTO\Admin\Exam\SaveExamPostponementDTO;
use Carbon\Carbon;

/**
 * Exam Postponement Service - Reusable business logic for exam postponement
 */
class ExamPostponementService
{
    private $repository;

    public function __construct(ExamPostponementRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Check student exam postponement status
     */
    public function checkStudentPostponement(CheckExamPostponementDTO $dto, array $academicYears): array
    {
        // Validate DTO
        $errors = $dto->validate();

        if (!empty($errors)) {
            throw new \InvalidArgumentException(json_encode($errors));
        }

        // Get student courses with postponement status
        $courses = $this->repository->getStudentCoursesWithPostponement(
            $dto->maSV,
            $dto->namhoc,
            $dto->hocky
        );

        // Get student info
        $student = $this->repository->getStudentInfo($dto->maSV);

        if (!$student) {
            throw new \Exception('Không tìm thấy sinh viên');
        }

        // Get academic year info
        $academicYear = collect($academicYears)->firstWhere('id', $dto->namhoc);

        if (!$academicYear) {
            throw new \Exception('Không tìm thấy năm học');
        }

        $title = 'Học kỳ ' . $dto->hocky . ' Năm học ' .
                 $academicYear['nambatdau'] . ' - ' . $academicYear['namketthuc'];

        // Get current date
        $now = [
            'year' => Carbon::now()->year,
            'month' => Carbon::now()->month,
            'day' => Carbon::now()->day,
        ];

        return [
            'success' => true,
            'data' => [
                'lhp' => $courses,
                'sinhvien' => $student,
                'now' => $now,
                'tk' => $title,
            ],
        ];
    }

    /**
     * Save exam postponement
     */
    public function savePostponement(SaveExamPostponementDTO $dto): array
    {
        // Validate DTO
        $errors = $dto->validate();

        if (!empty($errors)) {
            throw new \InvalidArgumentException(json_encode($errors));
        }

        // Check if student exists
        $student = $this->repository->getStudentInfo($dto->masv);

        if (!$student) {
            throw new \Exception('Không tìm thấy sinh viên');
        }

        if (1 == $dto->type) {
            // Add postponement
            // Check if already exists
            $existing = $this->repository->postponementExists($dto->masv, $dto->lop);

            if ($existing) {
                throw new \Exception('Sinh viên đã được đăng ký hoãn thi cho lớp này');
            }

            $result = $this->repository->createPostponement(
                $dto->masv,
                $dto->lop,
                $dto->thongtin
            );

            return [
                'success' => $result,
                'message' => 'Đăng ký hoãn thi thành công',
            ];
        } else {
            // Remove postponement
            $result = $this->repository->deletePostponement(
                $dto->masv,
                $dto->lop
            );

            return [
                'success' => $result,
                'message' => 'Hủy hoãn thi thành công',
            ];
        }
    }
}
