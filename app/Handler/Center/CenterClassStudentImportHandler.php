<?php

namespace App\Handler\Center;

use App\Services\Center\CenterClassStudentAssignmentService;
use App\Services\Center\CenterClassStudentImportService;
use App\Services\ZoomService;
use App\Validators\Request\CenterLopHocPhanValidator;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CenterClassStudentImportHandler
{
    public function __construct(
        private readonly CenterClassStudentAssignmentService $studentAssignmentService,
        private readonly CenterClassStudentImportService $studentImportService,
        private readonly CenterLopHocPhanValidator $formValidator,
        private readonly ZoomService $zoomService
    ) {
    }

    /**
     * Import existing students into a class.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return string
     */
    public function importFromRequest(Request $request): string
    {
        $validated = $this->formValidator->validateStudentClassImport($request);
        $preview = $this->studentImportService->preview($validated['file']);

        if ($preview['has_errors']) {
            $messages = array_map(
                fn (array $error): string => sprintf(
                    'Dòng %d: %s',
                    $error['row'],
                    $error['message']
                ),
                $preview['errors']
            );

            throw ValidationException::withMessages([
                'file' => $messages,
            ]);
        }

        $classId = (int)$validated['center_lhp_id'];
        $studentIds = array_column($preview['students'], 'masv');
        $this->studentAssignmentService->validateExistingClassSchedule($classId, $studentIds);
        $imported = $this->studentAssignmentService->addStudents($classId, $studentIds);

        if ($imported > 0) {
            $this->zoomService->syncClassMeetingInvitees($classId);
        }

        return sprintf(
            'Đã import %d học viên%s.',
            $imported,
            empty($preview['duplicates'])
                ? ''
                : ', gộp ' . count($preview['duplicates']) . ' dòng trùng'
        );
    }
}
