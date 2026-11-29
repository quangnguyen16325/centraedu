<?php

namespace App\Handler\Admin\Exam;

use App\Handler\BaseHandler;
use App\DTO\Admin\Exam\CheckExamPostponementDTO;
use App\DTO\Admin\Exam\SaveExamPostponementDTO;
use App\Service\Admin\ExamPostponementService;
use App\Service\Admin\AcademicYearService;

class ExamPostponementHandler extends BaseHandler
{
    private $examService;
    private $academicYearService;

    public function __construct(
        ExamPostponementService $examService,
        AcademicYearService $academicYearService
    ) {
        $this->examService = $examService;
        $this->academicYearService = $academicYearService;
    }

    /**
     * Get form data for checking exam postponement
     */
    public function getCheckFormData(): array
    {
        $academicYears = $this->academicYearService->getAllAcademicYears();
        $currentAcademicYear = $this->academicYearService->getCurrentAcademicYear();

        return [
            'namhoc' => $academicYears,
            'nhHienhanh' => $currentAcademicYear,
        ];
    }

    /**
     * Check student exam postponement status
     */
    public function checkStudentPostponement(CheckExamPostponementDTO $dto): array
    {
        try {
            $academicYears = $this->academicYearService->getAllAcademicYears();
            $result = $this->examService->checkStudentPostponement($dto, $academicYears);

            return $result['data'];
        } catch (\InvalidArgumentException $e) {
            $errors = json_decode($e->getMessage(), true);

            throw new \Exception(implode(', ', $errors));
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Save exam postponement
     */
    public function savePostponement(SaveExamPostponementDTO $dto): bool
    {
        try {
            $result = $this->examService->savePostponement($dto);

            return $result['success'];
        } catch (\InvalidArgumentException $e) {
            $errors = json_decode($e->getMessage(), true);

            throw new \Exception(implode(', ', $errors));
        } catch (\Exception $e) {
            throw $e;
        }
    }
}
