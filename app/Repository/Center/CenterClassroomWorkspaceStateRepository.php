<?php

namespace App\Repository\Center;

use App\Constants\CenterClassroomWorkspaceConstants;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CenterClassroomWorkspaceStateRepository
{
    /**
     * Get the current presentation record.
     *
     * @param int $sessionId
     *
     * @return object|null
     */
    public function getPresentation(int $sessionId): ?object
    {
        return DB::table('table_center_online_session_presentations')
            ->where('online_session_id', $sessionId)
            ->first();
    }

    /**
     * Select the primary material atomically.
     *
     * @param int $sessionId
     * @param int|null $materialId
     *
     * @return object
     */
    public function setPrimaryMaterial(int $sessionId, ?int $materialId): object
    {
        return DB::transaction(function () use ($sessionId, $materialId) {
            $presentation = $this->lockPresentation($sessionId);

            if ($materialId) {
                $this->lockSessionMaterial($sessionId, $materialId);
            }

            $updates = [
                'primary_material_id' => $materialId,
                'updated_at' => now(),
            ];

            if (!$presentation->active_material_id && $materialId) {
                $updates['active_material_id'] = $materialId;
                $updates['current_page'] = 1;
                $updates['sequence'] = (int)$presentation->sequence + 1;
            }

            DB::table('table_center_online_session_presentations')
                ->where('id', $presentation->id)
                ->update($updates);

            return DB::table('table_center_online_session_presentations')
                ->where('id', $presentation->id)
                ->first();
        });
    }

    /**
     * Update presentation state and increment its sequence.
     *
     * @param int $sessionId
     * @param int|null $materialId
     * @param int $page
     *
     * @return object
     */
    public function updatePresentation(int $sessionId, ?int $materialId, int $page): object
    {
        return DB::transaction(function () use ($sessionId, $materialId, $page) {
            $presentation = $this->lockPresentation($sessionId);

            if ($materialId) {
                $this->lockSessionMaterial($sessionId, $materialId);
            }

            DB::table('table_center_online_session_presentations')
                ->where('id', $presentation->id)
                ->update([
                    'active_material_id' => $materialId,
                    'current_page' => $page,
                    'sequence' => (int)$presentation->sequence + 1,
                    'updated_at' => now(),
                ]);

            return DB::table('table_center_online_session_presentations')
                ->where('id', $presentation->id)
                ->first();
        });
    }

    /**
     * Remove a session material and clear related presentation state.
     *
     * @param int $sessionId
     * @param int $materialId
     *
     * @return void
     */
    public function removeMaterial(int $sessionId, int $materialId): void
    {
        DB::transaction(function () use ($sessionId, $materialId) {
            $presentation = $this->lockPresentation($sessionId);
            $updates = ['updated_at' => now()];

            if ((int)$presentation->primary_material_id === $materialId) {
                $updates['primary_material_id'] = null;
            }

            if ((int)$presentation->active_material_id === $materialId) {
                $updates['active_material_id'] = null;
                $updates['current_page'] = 1;
                $updates['sequence'] = (int)$presentation->sequence + 1;
            }

            DB::table('table_center_online_session_presentations')
                ->where('id', $presentation->id)
                ->update($updates);
            DB::table('table_center_online_session_materials')
                ->where('online_session_id', $sessionId)
                ->where('id', $materialId)
                ->delete();
        });
    }

    /**
     * Get an annotation snapshot.
     *
     * @param int $sessionId
     * @param int $materialId
     * @param int $page
     *
     * @return object|null
     */
    public function getAnnotation(int $sessionId, int $materialId, int $page): ?object
    {
        return DB::table('table_center_online_session_annotations')
            ->where('online_session_id', $sessionId)
            ->where('material_id', $materialId)
            ->where('page', $page)
            ->first();
    }

    /**
     * Save an annotation snapshot and increment its revision.
     *
     * @param int $sessionId
     * @param int $materialId
     * @param int $page
     * @param string $snapshot
     * @param string $actorKey
     *
     * @return object
     */
    public function saveAnnotation(
        int $sessionId,
        int $materialId,
        int $page,
        string $snapshot,
        string $actorKey
    ): object {
        return DB::transaction(function () use ($sessionId, $materialId, $page, $snapshot, $actorKey) {
            DB::table('table_center_online_session_annotations')->insertOrIgnore([
                'online_session_id' => $sessionId,
                'material_id' => $materialId,
                'page' => $page,
                'snapshot' => '[]',
                'revision' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $annotation = DB::table('table_center_online_session_annotations')
                ->where('online_session_id', $sessionId)
                ->where('material_id', $materialId)
                ->where('page', $page)
                ->lockForUpdate()
                ->first();
            $revision = (int)($annotation->revision ?? 0) + 1;

            DB::table('table_center_online_session_annotations')
                ->where('id', $annotation->id)
                ->update([
                    'snapshot' => $snapshot,
                    'revision' => $revision,
                    'updated_by' => $actorKey,
                    'updated_at' => now(),
                ]);

            return $this->getAnnotation($sessionId, $materialId, $page);
        });
    }

    /**
     * Get a session note.
     *
     * @param int $sessionId
     * @param string $scope
     * @param string $ownerKey
     *
     * @return object|null
     */
    public function getNote(int $sessionId, string $scope, string $ownerKey): ?object
    {
        return DB::table('table_center_online_session_notes')
            ->where('online_session_id', $sessionId)
            ->where('scope', $scope)
            ->where('owner_key', $ownerKey)
            ->first();
    }

    /**
     * Save a session note and increment its revision.
     *
     * @param int $sessionId
     * @param string $scope
     * @param string $ownerKey
     * @param string $content
     *
     * @return object
     */
    public function saveNote(int $sessionId, string $scope, string $ownerKey, string $content): object
    {
        return DB::transaction(function () use ($sessionId, $scope, $ownerKey, $content) {
            DB::table('table_center_online_session_notes')->insertOrIgnore([
                'online_session_id' => $sessionId,
                'scope' => $scope,
                'owner_key' => $ownerKey,
                'content' => '',
                'revision' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $note = DB::table('table_center_online_session_notes')
                ->where('online_session_id', $sessionId)
                ->where('scope', $scope)
                ->where('owner_key', $ownerKey)
                ->lockForUpdate()
                ->first();
            $revision = (int)($note->revision ?? 0) + 1;

            DB::table('table_center_online_session_notes')
                ->where('id', $note->id)
                ->update([
                    'content' => $content,
                    'revision' => $revision,
                    'updated_at' => now(),
                ]);

            return $this->getNote($sessionId, $scope, $ownerKey);
        });
    }

    /**
     * Update student annotation permission for a class.
     *
     * @param int $classId
     * @param bool $allowed
     *
     * @return void
     */
    public function updateStudentAnnotationPermission(int $classId, bool $allowed): void
    {
        DB::table('table_center_classroom_config')
            ->where('center_lhp_id', $classId)
            ->update([
                CenterClassroomWorkspaceConstants::PERMISSION_STUDENT_ANNOTATE => $allowed,
                'updated_at' => now(),
            ]);
    }

    /**
     * Lock or create the presentation row for a session.
     *
     * @param int $sessionId
     *
     * @return object
     */
    private function lockPresentation(int $sessionId): object
    {
        DB::table('table_center_online_session_presentations')->insertOrIgnore([
            'online_session_id' => $sessionId,
            'current_page' => 1,
            'sequence' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('table_center_online_session_presentations')
            ->where('online_session_id', $sessionId)
            ->lockForUpdate()
            ->first();
    }

    /**
     * Lock a material attached to a session.
     *
     * @param int $sessionId
     * @param int $materialId
     *
     * @return object
     */
    private function lockSessionMaterial(int $sessionId, int $materialId): object
    {
        $material = DB::table('table_center_online_session_materials')
            ->where('online_session_id', $sessionId)
            ->where('id', $materialId)
            ->lockForUpdate()
            ->first();

        if (!$material) {
            throw new RuntimeException('Tài liệu không thuộc buổi học này.');
        }

        return $material;
    }
}
