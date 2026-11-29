<?php

namespace App\Handler\TrungTam;

use App\Repository\Center\CenterMentorAssignmentRepository;

class CenterMentorHandler
{
    public function __construct(
        private readonly CenterMentorAssignmentRepository $repository
    ) {
    }

    /**
     * Get paginated assignments and filter dropdown options.
     *
     * @param string|null $search
     * @param string|null $type
     *
     * @return array
     */
    public function getIndexData(?string $search = null, ?string $type = null): array
    {
        return [
            'assignments' => $this->repository->getAssignmentsPaginated($search, $type, 30),
            'classes' => $this->repository->getActiveClassOptions(),
            'teachers' => $this->repository->getTeacherOptions(),
            'search' => $search,
            'loai' => $type,
        ];
    }

    /**
     * Create a new mentor assignment if not already active.
     *
     * @param array $data
     * @param string|null $assignedBy
     *
     * @return array
     */
    public function assign(array $data, ?string $assignedBy): array
    {
        $classId = !empty($data['center_lhp_id']) ? (int)$data['center_lhp_id'] : null;

        if ($this->repository->hasActiveAssignment((string)$data['masv'], (string)$data['mentor_email'], $classId)) {
            return [
                'success' => false,
                'message' => 'Phân công này đã tồn tại.',
            ];
        }

        $this->repository->createAssignment([
            'masv' => $data['masv'],
            'mentor_email' => $data['mentor_email'],
            'center_lhp_id' => $classId,
            'loai' => $data['loai'],
            'trang_thai' => 'active',
            'assigned_at' => now(),
            'assigned_by' => $assignedBy,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [
            'success' => true,
            'message' => '✅ Đã phân công Mentor/Trợ giảng thành công.',
        ];
    }

    /**
     * Update assignment status.
     *
     * @param int $id
     * @param string $status
     *
     * @return void
     */
    public function updateStatus(int $id, string $status): void
    {
        $this->repository->updateAssignmentStatus($id, $status);
    }

    /**
     * Delete a mentor assignment.
     *
     * @param int $id
     *
     * @return void
     */
    public function delete(int $id): void
    {
        $this->repository->deleteAssignmentById($id);
    }

    /**
     * Get assignment detail, notes, and messages.
     *
     * @param int $id
     *
     * @return array|null
     */
    public function getNotesData(int $id): ?array
    {
        $assignment = $this->repository->findAssignmentDetail($id);

        if (!$assignment) {
            return null;
        }

        return [
            'assignment' => $assignment,
            'notes' => $this->repository->getAssignmentNotes($id),
            'messages' => $this->repository->getAssignmentMessages($id),
        ];
    }

    /**
     * Store a new mentor note.
     *
     * @param int $assignmentId
     * @param array $data
     * @param string|null $createdBy
     *
     * @return void
     */
    public function storeNote(int $assignmentId, array $data, ?string $createdBy): void
    {
        $this->repository->createAssignmentNote([
            'assignment_id' => $assignmentId,
            'noi_dung' => $data['noi_dung'],
            'loai' => $data['loai'],
            'created_by' => $createdBy,
            'created_at' => now(),
        ]);
    }
}
