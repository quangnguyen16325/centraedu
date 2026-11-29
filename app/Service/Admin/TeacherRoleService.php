<?php

namespace App\Service\Admin;

use App\Repository\Eloquent\Admin\TeacherRoleRepository;
use App\DTO\Admin\Teacher\TeacherRoleDTO;

/**
 * Teacher Role Service - Reusable business logic for teacher role management
 */
class TeacherRoleService
{
    private $roleRepository;

    public function __construct(TeacherRoleRepository $roleRepository)
    {
        $this->roleRepository = $roleRepository;
    }

    /**
     * Create teacher role assignment
     */
    public function createRole(TeacherRoleDTO $dto): array
    {
        // Validate DTO
        $errors = $dto->validate();

        if (!empty($errors)) {
            throw new \InvalidArgumentException(json_encode($errors));
        }

        // Check if role already exists
        $existing = $this->roleRepository->getRoleByTeacherId($dto->id_gv);

        if ($existing) {
            throw new \Exception('Giảng viên đã có chức năng được gán');
        }

        // Create role
        $this->roleRepository->createRole($dto->toArray());

        return [
            'success' => true,
            'message' => 'Thêm chức năng thành công',
        ];
    }

    /**
     * Update teacher role assignment
     */
    public function updateRole(TeacherRoleDTO $dto): array
    {
        // Validate DTO
        $errors = $dto->validate();

        if (!empty($errors)) {
            throw new \InvalidArgumentException(json_encode($errors));
        }

        // Check if role exists
        $existing = $this->roleRepository->getRoleByTeacherId($dto->id_gv);

        if (!$existing) {
            throw new \Exception('Không tìm thấy chức năng của giảng viên');
        }

        // Update role
        $this->roleRepository->updateRole($dto->id_gv, $dto->toArray());

        return [
            'success' => true,
            'message' => 'Cập nhật chức năng thành công',
        ];
    }

    /**
     * Get role by teacher ID
     */
    public function getRoleByTeacherId(int $teacherId): ?object
    {
        return $this->roleRepository->getRoleByTeacherId($teacherId);
    }

    /**
     * Delete role
     */
    public function deleteRole(int $teacherId): array
    {
        $existing = $this->roleRepository->getRoleByTeacherId($teacherId);

        if (!$existing) {
            throw new \Exception('Không tìm thấy chức năng của giảng viên');
        }

        $this->roleRepository->deleteRole($teacherId);

        return [
            'success' => true,
            'message' => 'Xóa chức năng thành công',
        ];
    }
}
