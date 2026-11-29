<?php

namespace App\Handler\Admin\Grade;

use App\Handler\BaseHandler;
use App\DTO\Admin\Grade\PrintGradeDTO;
use App\Service\Admin\GradePrintService;
use App\Service\Admin\AcademicYearService;

class GradePrintHandler extends BaseHandler
{
    private $gradeService;
    private $academicYearService;

    public function __construct(
        GradePrintService $gradeService,
        AcademicYearService $academicYearService
    ) {
        $this->gradeService = $gradeService;
        $this->academicYearService = $academicYearService;
    }

    /**
     * Get form data for grade printing
     */
    public function getFormData(?int $selectedAcademicYear = null, ?int $selectedSemester = null): array
    {
        $academicYears = $this->academicYearService->getAllAcademicYears();
        $currentAcademicYear = $this->academicYearService->getCurrentAcademicYear();

        // Override with session values if provided
        if ($currentAcademicYear) {
            if ($selectedSemester) {
                $currentAcademicYear->hocky = $selectedSemester;
            }

            if ($selectedAcademicYear) {
                $currentAcademicYear->id = $selectedAcademicYear;
            }
        }

        return [
            'namhoc' => $academicYears,
            'nhHienhanh' => (array)$currentAcademicYear,
        ];
    }

    /**
     * Process grade printing request
     */
    public function processGradePrint(PrintGradeDTO $dto): array
    {
        try {
            $result = $this->gradeService->processGradePrint($dto);

            return $result['data'];
        } catch (\InvalidArgumentException $e) {
            $errors = json_decode($e->getMessage(), true);

            throw new \Exception(implode(', ', $errors));
        } catch (\Exception $e) {
            throw $e;
        }
    }
}
