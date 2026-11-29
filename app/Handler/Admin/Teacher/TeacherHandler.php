<?php

namespace App\Handler\Admin\Teacher;

use App\Handler\BaseHandler;
use App\DTO\Admin\Teacher\CreateTeacherDTO;
use App\DTO\Admin\Teacher\UpdateTeacherDTO;
use App\Service\Admin\TeacherService;
use App\Repository\Eloquent\Admin\DepartmentRepository;
use Illuminate\Http\RedirectResponse;

/**
 * Teacher Handler - Orchestrates teacher operations
 * Delegates business logic to TeacherService for reusability
 */
class TeacherHandler extends BaseHandler
{
    private $teacherService;
    private $departmentRepository;

    public function __construct(
        TeacherService $teacherService,
        DepartmentRepository $departmentRepository
    ) {
        $this->teacherService = $teacherService;
        $this->departmentRepository = $departmentRepository;
    }

    /**
     * Get all teachers
     */
    public function getAllTeachers()
    {
        try {
            return $this->teacherService->getAllTeachers();
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Get filtered teachers
     */
    public function getFilteredTeachers(\App\DTO\Admin\Teacher\TeacherFilterDTO $filter)
    {
        try {
            return $this->teacherService->getFilteredTeachers($filter);
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Get teacher statistics
     */
    public function getStatistics()
    {
        try {
            return $this->teacherService->getStatistics();
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Get all staff
     */
    public function getAllStaff()
    {
        try {
            return $this->teacherService->getAllStaff();
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Get teachers by department
     */
    public function getTeachersByDepartment(string $slug)
    {
        try {
            // This could be moved to service if needed elsewhere
            $teachers = $this->teacherService->getAllTeachers()
                ->where('department_slug', $slug);
            $department = $this->departmentRepository->findBySlug($slug);

            return [
                'teachers' => $teachers,
                'department' => $department,
            ];
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Create a new teacher
     * Uses TeacherService for reusable business logic
     */
    public function createTeacher(CreateTeacherDTO $dto): RedirectResponse
    {
        try {
            // Service handles validation and business logic
            $result = $this->teacherService->createTeacher($dto);

            return redirect()
                ->route('ad.getgiangvien')
                ->with([
                    'flash_level' => 'success',
                    'flash_message' => $result['message'],
                ]);
        } catch (\InvalidArgumentException $e) {
            // Validation errors
            $errors = json_decode($e->getMessage(), true);

            return redirect()
                ->back()
                ->withErrors($errors)
                ->withInput();
        } catch (\Exception $e) {
            // Business logic errors
            return redirect()
                ->back()
                ->with([
                    'flash_level' => 'error',
                    'flash_message' => $e->getMessage(),
                ])
                ->withInput();
        }
    }

    /**
     * Update teacher information
     * Uses TeacherService for reusable business logic
     */
    public function updateTeacher(UpdateTeacherDTO $dto): RedirectResponse
    {
        try {
            // Service handles validation and business logic
            $result = $this->teacherService->updateTeacher($dto);

            return redirect()
                ->route('ad.getgiangvien')
                ->with([
                    'flash_level' => 'success',
                    'flash_message' => $result['message'],
                ]);
        } catch (\InvalidArgumentException $e) {
            // Validation errors
            $errors = json_decode($e->getMessage(), true);

            return redirect()
                ->back()
                ->withErrors($errors)
                ->withInput();
        } catch (\Exception $e) {
            // Business logic errors
            return redirect()
                ->back()
                ->with([
                    'flash_level' => 'error',
                    'flash_message' => $e->getMessage(),
                ])
                ->withInput();
        }
    }

    /**
     * Get teacher for editing
     */
    public function getTeacherForEdit(int $id)
    {
        try {
            $teacher = $this->teacherService->getTeacherById($id);
            $departments = $this->departmentRepository->getAllDepartments();

            if (!$teacher) {
                throw new \Exception('Không tìm thấy giảng viên');
            }

            return [
                'teacher' => $teacher,
                'departments' => $departments,
            ];
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Get departments for teacher creation
     */
    public function getDepartmentsForCreate()
    {
        try {
            return $this->departmentRepository->getAllDepartments();
        } catch (\Exception $e) {
            throw $e;
        }
    }

    /**
     * Delete teacher
     */
    public function deleteTeacher(int $id): RedirectResponse
    {
        try {
            $result = $this->teacherService->deleteTeacher($id);

            return redirect()
                ->route('ad.getgiangvien')
                ->with([
                    'flash_level' => 'success',
                    'flash_message' => $result['message'],
                ]);
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with([
                    'flash_level' => 'error',
                    'flash_message' => $e->getMessage(),
                ]);
        }
    }
}
