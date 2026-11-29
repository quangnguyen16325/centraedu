<?php

namespace App\Service\Admin;

use App\Repository\Eloquent\Admin\TeacherManagementRepository;
use App\DTO\Admin\Teacher\CreateTeacherDTO;
use App\DTO\Admin\Teacher\UpdateTeacherDTO;

/**
 * Teacher Service - Reusable business logic for teacher management
 * Can be used from web, API, CLI, or any other entry point
 */
class TeacherService
{
    private $teacherRepository;

    public function __construct(TeacherManagementRepository $teacherRepository)
    {
        $this->teacherRepository = $teacherRepository;
    }

    /**
     * Create a new teacher
     *
     * @param CreateTeacherDTO $dto
     * @return array
     * @throws \Exception
     */
    public function createTeacher(CreateTeacherDTO $dto): array
    {
        // Validate DTO
        $errors = $dto->validate();

        if (!empty($errors)) {
            throw new \InvalidArgumentException(json_encode($errors));
        }

        // Check if email already exists
        $existing = $this->teacherRepository->findByEmail($dto->email);

        if ($existing) {
            throw new \Exception('Email đã tồn tại trong hệ thống');
        }

        // Check if username already exists
        $existingUsername = $this->teacherRepository->findByUsername($dto->username);

        if ($existingUsername) {
            throw new \Exception('Username đã tồn tại trong hệ thống');
        }

        $data = $dto->toArray();

        // Handle avatar upload if exists
        if (request()->hasFile('avatar_file')) {
            $file = request()->file('avatar_file');
            $filename = strtolower($dto->username) . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('avatars', $filename, 'public');
            $data['avatar_url'] = 'storage/' . $path;
        }

        // Create teacher
        $teacher = $this->teacherRepository->createTeacher($data);

        return [
            'success' => true,
            'message' => 'Tạo giảng viên thành công',
            'data' => $teacher,
        ];
    }

    /**
     * Update teacher information
     *
     * @param UpdateTeacherDTO $dto
     * @return array
     * @throws \Exception
     */
    public function updateTeacher(UpdateTeacherDTO $dto): array
    {
        // Validate DTO
        $errors = $dto->validate();

        if (!empty($errors)) {
            throw new \InvalidArgumentException(json_encode($errors));
        }

        // Check if teacher exists
        $teacher = $this->teacherRepository->findById($dto->id);

        if (!$teacher) {
            throw new \Exception('Không tìm thấy giảng viên');
        }

        // Check if email is taken by another teacher
        $existingEmail = $this->teacherRepository->findByEmail($dto->email);

        if ($existingEmail && $existingEmail->id != $dto->id) {
            throw new \Exception('Email đã được sử dụng bởi giảng viên khác');
        }

        // Check if username is taken by another teacher
        $existingUsername = $this->teacherRepository->findByUsername($dto->username);

        if ($existingUsername && $existingUsername->id != $dto->id) {
            throw new \Exception('Username đã được sử dụng bởi giảng viên khác');
        }

        $data = $dto->toArray();

        // Handle avatar upload if exists
        if (request()->hasFile('avatar_file')) {
            $file = request()->file('avatar_file');
            $filename = strtolower($dto->username) . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('avatars', $filename, 'public');
            $data['avatar_url'] = 'storage/' . $path;
            
            // Optional: Delete old avatar if it exists and is local
            if ($teacher->avatar_url && str_contains($teacher->avatar_url, 'storage/avatars/')) {
                $oldPath = str_replace('storage/', '', $teacher->avatar_url);
                \Illuminate\Support\Facades\Storage::disk('public')->delete($oldPath);
            }
        }

        // Update teacher
        $updated = $this->teacherRepository->updateTeacher($dto->id, $data);

        return [
            'success' => true,
            'message' => 'Cập nhật giảng viên thành công',
            'data' => $updated,
        ];
    }

    /**
     * Delete teacher
     *
     * @param int $id
     * @return array
     * @throws \Exception
     */
    public function deleteTeacher(int $id): array
    {
        // Check if teacher exists
        $teacher = $this->teacherRepository->findById($id);

        if (!$teacher) {
            throw new \Exception('Không tìm thấy giảng viên');
        }

        // Check if teacher has active classes
        $hasActiveClasses = $this->teacherRepository->hasActiveClasses($id);

        if ($hasActiveClasses) {
            throw new \Exception('Không thể xóa giảng viên đang có lớp học phần');
        }

        // Delete teacher
        $this->teacherRepository->deleteTeacher($id);

        return [
            'success' => true,
            'message' => 'Xóa giảng viên thành công',
        ];
    }

    /**
     * Get teacher by ID
     *
     * @param int $id
     * @return object|null
     */
    public function getTeacherById(int $id): ?object
    {
        return $this->teacherRepository->findById($id);
    }

    /**
     * Get all teachers
     *
     * @return \Illuminate\Support\Collection
     */
    public function getAllTeachers()
    {
        return $this->teacherRepository->getAllTeachersWithDepartment();
    }

    /**
     * Get filtered teachers
     */
    public function getFilteredTeachers(\App\DTO\Admin\Teacher\TeacherFilterDTO $filter)
    {
        return $this->teacherRepository->getFilteredTeachers($filter);
    }

    /**
     * Get teacher statistics
     */
    public function getStatistics(): array
    {
        return $this->teacherRepository->getStatistics();
    }

    /**
     * Get all staff
     *
     * @return \Illuminate\Support\Collection
     */
    public function getAllStaff()
    {
        return $this->teacherRepository->getAllStaff();
    }

    /**
     * Search teachers by name or email
     *
     * @param string $query
     * @return \Illuminate\Support\Collection
     */
    public function searchTeachers(string $query)
    {
        return $this->teacherRepository->search($query);
    }
}
