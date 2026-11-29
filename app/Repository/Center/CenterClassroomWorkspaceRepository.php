<?php

namespace App\Repository\Center;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassroomWorkspaceConstants;
use App\Constants\MeetingPlatformConstants;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CenterClassroomWorkspaceRepository
{
    /**
     * Get sessions that support workspace materials for a class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getClassSessions(int $classId): Collection
    {
        return DB::table('table_center_online_session AS session')
            ->leftJoin('table_center_classroom_config AS config', 'session.center_lhp_id', '=', 'config.center_lhp_id')
            ->where('session.center_lhp_id', $classId)
            ->where(function ($query) {
                $query->whereIn('session.meeting_platform', MeetingPlatformConstants::SESSION_MATERIAL_PLATFORMS)
                    ->orWhere(function ($fallback) {
                        $fallback->where(function ($platform) {
                            $platform->whereNull('session.meeting_platform')
                                ->orWhere('session.meeting_platform', '');
                        })->where(function ($roomType) {
                            $roomType->whereIn('config.room_type', MeetingPlatformConstants::SESSION_MATERIAL_PLATFORMS)
                                ->orWhereNull('config.room_type')
                                ->orWhere('config.room_type', '');
                        });
                    });
            })
            ->orderBy('session.ngay_hoc')
            ->orderBy('session.gio_bat_dau')
            ->get([
                'session.id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.noi_dung_giang AS title',
            ]);
    }

    /**
     * Find a session with its class and classroom configuration.
     *
     * @param int $sessionId
     *
     * @return object|null
     */
    public function findSessionContext(int $sessionId): ?object
    {
        return DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_classroom_config AS config', 'class.id', '=', 'config.center_lhp_id')
            ->where('session.id', $sessionId)
            ->whereNull('class.deleted_at')
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.meeting_platform',
                'class.ten_lop',
                'class.program_id',
                'class.id_hocphan',
                'class.id_gv',
                'class.id_gv2',
                'class.created_by',
                'class.gv_chinh_json',
                'class.gv_phu_json',
                'config.room_type',
                'config.room_name',
                'config.student_can_annotate',
            ])
            ->first();
    }

    /**
     * Check whether a teacher belongs to a class.
     *
     * @param object $session
     * @param string $email
     *
     * @return bool
     */
    public function teacherCanAccess(object $session, string $email): bool
    {
        if (!$this->participantCanAccessClass((int)($session->center_lhp_id ?? 0))) {
            return false;
        }

        $email = strtolower(trim($email));
        $teacherIds = array_filter([
            (int)($session->id_gv ?? 0),
            (int)($session->id_gv2 ?? 0),
            ...$this->decodeTeacherIds($session->gv_chinh_json ?? null),
            ...$this->decodeTeacherIds($session->gv_phu_json ?? null),
        ]);

        if (!empty($teacherIds) && DB::table('table_giangvien')
            ->whereIn('id', array_unique($teacherIds))
            ->whereRaw('LOWER(email) = ?', [$email])
            ->exists()) {
            return true;
        }

        return '' !== $email
            && strtolower(trim((string)($session->created_by ?? ''))) === $email;
    }

    /**
     * Check whether a student is actively enrolled in a class.
     *
     * @param int $classId
     * @param string $masv
     *
     * @return bool
     */
    public function studentCanAccess(int $classId, string $masv): bool
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
            ->where('enrollment.center_lhp_id', $classId)
            ->where('enrollment.masv', $masv)
            ->where(function ($query) {
                $query->where('enrollment.trang_thai', 0)
                    ->orWhere('enrollment.trang_thai', 'active');
            })
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->exists();
    }

    /**
     * Get materials attached to a session.
     *
     * @param int $sessionId
     *
     * @return Collection
     */
    public function getMaterials(int $sessionId): Collection
    {
        return $this->materialsQuery($sessionId)
            ->orderBy('mapping.sort_order')
            ->orderBy('mapping.id')
            ->get();
    }

    /**
     * Get material counts for online sessions.
     *
     * @param array $sessionIds
     *
     * @return Collection
     */
    public function getMaterialCountsBySessionIds(array $sessionIds): Collection
    {
        $sessionIds = array_values(array_unique(array_filter(array_map('intval', $sessionIds))));

        if (empty($sessionIds)) {
            return collect();
        }

        return DB::table('table_center_online_session_materials AS mapping')
            ->whereIn('mapping.online_session_id', $sessionIds)
            ->where('mapping.material_type', '!=', CenterClassroomWorkspaceConstants::MATERIAL_WHITEBOARD)
            ->groupBy('mapping.online_session_id')
            ->pluck(DB::raw('COUNT(*)'), 'mapping.online_session_id');
    }

    /**
     * Get attached learning materials for every session in a class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getMaterialsForClass(int $classId): Collection
    {
        return DB::table('table_center_online_session_materials AS mapping')
            ->join(
                'table_center_online_session AS session',
                'mapping.online_session_id',
                '=',
                'session.id'
            )
            ->leftJoin('table_center_classroom_config AS config', 'session.center_lhp_id', '=', 'config.center_lhp_id')
            ->leftJoin('table_center_online_session_presentations AS presentation', function ($join) {
                $join->on('presentation.online_session_id', '=', 'session.id');
            })
            ->leftJoin('table_center_tailieu AS document', function ($join) {
                $join->on('mapping.source_id', '=', 'document.id')
                    ->whereIn('mapping.source_type', [
                        CenterClassroomWorkspaceConstants::SOURCE_DOCUMENT,
                        CenterClassroomWorkspaceConstants::SOURCE_UPLOAD,
                    ]);
            })
            ->leftJoin('table_center_baitap AS homework', function ($join) {
                $join->on('mapping.source_id', '=', 'homework.id')
                    ->where('mapping.source_type', CenterClassroomWorkspaceConstants::SOURCE_HOMEWORK);
            })
            ->where('session.center_lhp_id', $classId)
            ->where(function ($query) {
                $query->whereIn('session.meeting_platform', MeetingPlatformConstants::SUPPORTED_ONLINE_PLATFORMS)
                    ->orWhere(function ($fallback) {
                        $fallback->where(function ($platform) {
                            $platform->whereNull('session.meeting_platform')
                                ->orWhere('session.meeting_platform', '');
                        })->where(function ($roomType) {
                            $roomType->whereIn('config.room_type', MeetingPlatformConstants::SUPPORTED_ONLINE_PLATFORMS)
                                ->orWhereNull('config.room_type')
                                ->orWhere('config.room_type', '');
                        });
                    });
            })
            ->where('mapping.material_type', '!=', CenterClassroomWorkspaceConstants::MATERIAL_WHITEBOARD)
            ->orderBy('session.ngay_hoc')
            ->orderBy('session.gio_bat_dau')
            ->orderBy('mapping.sort_order')
            ->orderBy('mapping.id')
            ->get([
                'mapping.id',
                'mapping.online_session_id',
                'mapping.source_type',
                'mapping.display_name',
                'mapping.material_type',
                'mapping.sort_order',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.noi_dung_giang AS session_title',
                DB::raw('COALESCE(document.file_name, homework.tieu_de, mapping.display_name) AS file_name'),
                'document.file_size',
                DB::raw('COALESCE(document.file_path, homework.file_dinh_kem) AS file_path'),
                DB::raw('CASE WHEN presentation.primary_material_id = mapping.id THEN 1 ELSE 0 END AS is_primary'),
            ]);
    }

    /**
     * Get one attached material.
     *
     * @param int $sessionId
     * @param int $materialId
     *
     * @return object|null
     */
    public function findMaterial(int $sessionId, int $materialId): ?object
    {
        return $this->materialsQuery($sessionId)
            ->where('mapping.id', $materialId)
            ->first();
    }

    /**
     * Get or create the internal whiteboard material for a session.
     *
     * @param int $sessionId
     * @param string $actorKey
     *
     * @return object
     */
    public function ensureWhiteboardMaterial(int $sessionId, string $actorKey): object
    {
        return DB::transaction(function () use ($sessionId, $actorKey) {
            DB::table('table_center_online_session_materials')->insertOrIgnore([
                'online_session_id' => $sessionId,
                'source_type' => CenterClassroomWorkspaceConstants::SOURCE_WHITEBOARD,
                'source_id' => $sessionId,
                'display_name' => 'Bảng trắng',
                'material_type' => CenterClassroomWorkspaceConstants::MATERIAL_WHITEBOARD,
                'sort_order' => 0,
                'assigned_by' => $actorKey,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $this->materialsQuery($sessionId)
                ->where('mapping.source_type', CenterClassroomWorkspaceConstants::SOURCE_WHITEBOARD)
                ->where('mapping.source_id', $sessionId)
                ->first();
        });
    }

    /**
     * Get attachable class and program resources.
     *
     * @param object $session
     *
     * @return array
     */
    public function getAvailableSources(object $session): array
    {
        $homeworks = DB::table('table_center_baitap')
            ->where('center_lhp_id', $session->center_lhp_id)
            ->whereNotNull('file_dinh_kem')
            ->orderByDesc('id')
            ->get(['id', 'tieu_de AS name', 'file_dinh_kem AS file_name']);

        return [
            'homeworks' => $homeworks,
        ];
    }

    /**
     * Search authorized library documents with a bounded result set.
     *
     * @param array $actor
     * @param string $query
     *
     * @return Collection
     */
    public function searchLibraryDocuments(array $actor, string $query): Collection
    {
        return $this->libraryDocumentsQuery($actor)
            ->leftJoin('table_center_program AS library_program', 'library_program.id', '=', 'table_center_tailieu.program_id')
            ->when('' !== $query, static function (Builder $builder) use ($query): void {
                $builder->where(function (Builder $search) use ($query): void {
                    $search->where('table_center_tailieu.ten', 'like', '%' . $query . '%')->orWhere('library_program.ten', 'like', '%' . $query . '%');
                });
            })
            ->orderByDesc('table_center_tailieu.id')->limit(30)
            ->get(['table_center_tailieu.id', 'table_center_tailieu.ten AS name', 'table_center_tailieu.file_name', 'library_program.ten AS program_name']);
    }

    /**
     * Recheck library permissions when attaching a document by identifier.
     *
     * @param array $actor
     * @param int $id
     *
     * @return object|null
     */
    public function findLibraryDocument(array $actor, int $id): ?object
    {
        return $this->libraryDocumentsQuery($actor)->where('id', $id)->first(['id', 'ten AS name', 'file_name', 'file_path']);
    }

    /**
     * Find an attachable resource scoped to a session.
     *
     * @param object $session
     * @param string $sourceType
     * @param int $sourceId
     * @param array $allowedDocumentIds
     *
     * @return object|null
     */
    public function findAvailableSource(object $session, string $sourceType, int $sourceId, array $allowedDocumentIds = []): ?object
    {
        if (CenterClassroomWorkspaceConstants::SOURCE_DOCUMENT === $sourceType) {
            if (!in_array($sourceId, $allowedDocumentIds, true)) {
                return null;
            }

            return DB::table('table_center_tailieu')
                ->where('id', $sourceId)
                ->whereNotNull('file_path')
                ->where('file_path', '!=', '')
                ->first(['id', 'ten AS name', 'loai AS type', 'file_name']);
        }

        if (CenterClassroomWorkspaceConstants::SOURCE_HOMEWORK === $sourceType) {
            return DB::table('table_center_baitap')
                ->where('id', $sourceId)
                ->where('center_lhp_id', $session->center_lhp_id)
                ->whereNotNull('file_dinh_kem')
                ->first(['id', 'tieu_de AS name', 'file_dinh_kem AS file_name']);
        }

        return null;
    }

    /**
     * Create and attach an uploaded document atomically.
     *
     * @param array $document
     * @param array $mapping
     *
     * @return int
     */
    public function createUploadedMaterial(array $document, array $mapping): int
    {
        return DB::transaction(function () use ($document, $mapping) {
            $this->lockSession((int)$mapping['online_session_id']);
            $documentId = DB::table('table_center_tailieu')->insertGetId($document);
            $mapping['source_id'] = $documentId;
            $mapping['sort_order'] = $this->nextMaterialSortOrder((int)$mapping['online_session_id']);

            return DB::table('table_center_online_session_materials')->insertGetId($mapping);
        });
    }

    /**
     * Delete a private document created by a session upload.
     *
     * @param int $documentId
     *
     * @return void
     */
    public function deleteUploadedDocument(int $documentId): void
    {
        DB::table('table_center_tailieu')->where('id', $documentId)->delete();
    }

    /**
     * Attach a source to a session.
     *
     * @param array $data
     *
     * @return int
     */
    public function attachMaterial(array $data): int
    {
        return DB::transaction(function () use ($data) {
            $this->lockSession((int)$data['online_session_id']);
            $data['sort_order'] = $this->nextMaterialSortOrder((int)$data['online_session_id']);
            $identity = [
                'online_session_id' => $data['online_session_id'],
                'source_type' => $data['source_type'],
                'source_id' => $data['source_id'],
            ];
            DB::table('table_center_online_session_materials')->insertOrIgnore($data);
            $material = DB::table('table_center_online_session_materials')
                ->where($identity)
                ->lockForUpdate()
                ->first();

            DB::table('table_center_online_session_materials')
                ->where('id', $material->id)
                ->update([
                    'display_name' => $data['display_name'],
                    'material_type' => $data['material_type'],
                    'assigned_by' => $data['assigned_by'],
                    'updated_at' => now(),
                ]);

            return (int)$material->id;
        });
    }

    /**
     * Reorder all attached session materials.
     *
     * @param int $sessionId
     * @param array $materialIds
     *
     * @return void
     */
    public function reorderMaterials(int $sessionId, array $materialIds): void
    {
        DB::transaction(function () use ($sessionId, $materialIds) {
            $existingIds = DB::table('table_center_online_session_materials')
                ->where('online_session_id', $sessionId)
                ->lockForUpdate()
                ->pluck('id')
                ->map(static fn ($id): int => (int)$id)
                ->all();
            $orderedIds = array_map('intval', $materialIds);

            if ($existingIds !== array_values(array_intersect($existingIds, $orderedIds))
                || count($existingIds) !== count($orderedIds)) {
                throw new RuntimeException('Danh sách sắp xếp tài liệu không hợp lệ.');
            }

            if (empty($orderedIds)) {
                return;
            }

            $cases = collect($orderedIds)
                ->map(static fn (int $id, int $index): string => "WHEN {$id} THEN {$index}")
                ->implode(' ');

            DB::table('table_center_online_session_materials')
                ->where('online_session_id', $sessionId)
                ->whereIn('id', $orderedIds)
                ->update([
                    'sort_order' => DB::raw("CASE id {$cases} END"),
                    'updated_at' => now(),
                ]);
        });
    }

    /**
     * Check whether a class is visible to assigned participants.
     *
     * @param int $classId
     *
     * @return bool
     */
    private function participantCanAccessClass(int $classId): bool
    {
        return $classId > 0 && DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->whereNull('deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('participant_visibility')
                    ->orWhere(
                        'participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->exists();
    }

    /**
     * Build the shared material projection query.
     *
     * @param int $sessionId
     *
     * @return Builder
     */
    private function materialsQuery(int $sessionId): Builder
    {
        return DB::table('table_center_online_session_materials AS mapping')
            ->leftJoin('table_center_tailieu AS document', function ($join) {
                $join->on('mapping.source_id', '=', 'document.id')
                    ->whereIn('mapping.source_type', [
                        CenterClassroomWorkspaceConstants::SOURCE_DOCUMENT,
                        CenterClassroomWorkspaceConstants::SOURCE_UPLOAD,
                    ]);
            })
            ->leftJoin('table_center_baitap AS homework', function ($join) {
                $join->on('mapping.source_id', '=', 'homework.id')
                    ->where('mapping.source_type', CenterClassroomWorkspaceConstants::SOURCE_HOMEWORK);
            })
            ->where('mapping.online_session_id', $sessionId)
            ->select([
                'mapping.id',
                'mapping.source_type',
                'mapping.source_id',
                'mapping.display_name',
                'mapping.material_type',
                'mapping.sort_order',
                DB::raw('COALESCE(document.file_name, homework.tieu_de, mapping.display_name) AS file_name'),
                DB::raw('COALESCE(document.file_path, homework.file_dinh_kem) AS file_path'),
                'document.file_size',
            ]);
    }

    /**
     * Restrict external library access to administrators, public files, or owned files.
     *
     * @param array $actor
     *
     * @return Builder
     */
    private function libraryDocumentsQuery(array $actor): Builder
    {
        $query = DB::table('table_center_tailieu')
            ->whereNotNull('table_center_tailieu.file_path')->where('table_center_tailieu.file_path', '!=', '')
            ->whereNotExists(static function (Builder $builder): void {
                $builder->select('session_upload.id')->from('table_center_online_session_materials AS session_upload')
                    ->whereColumn('session_upload.source_id', 'table_center_tailieu.id')
                    ->where('session_upload.source_type', CenterClassroomWorkspaceConstants::SOURCE_UPLOAD);
            });

        if (CenterClassroomWorkspaceConstants::ROLE_ADMIN !== $actor['role']) {
            $query->where(function (Builder $builder) use ($actor): void {
                $builder->where('table_center_tailieu.is_public', true)->orWhere('table_center_tailieu.uploaded_by', $actor['key']);
            });
        }

        return $query;
    }

    /**
     * Lock a session while allocating material order.
     *
     * @param int $sessionId
     *
     * @return void
     */
    private function lockSession(int $sessionId): void
    {
        $session = DB::table('table_center_online_session')
            ->where('id', $sessionId)
            ->lockForUpdate()
            ->first(['id']);

        if (!$session) {
            throw new RuntimeException('Buổi học không tồn tại.');
        }
    }

    /**
     * Get the next material order inside a session transaction.
     *
     * @param int $sessionId
     *
     * @return int
     */
    private function nextMaterialSortOrder(int $sessionId): int
    {
        return (int)DB::table('table_center_online_session_materials')
            ->where('online_session_id', $sessionId)
            ->max('sort_order') + 1;
    }

    /**
     * Decode teacher identifiers from a JSON field.
     *
     * @param mixed $value
     *
     * @return array
     */
    private function decodeTeacherIds(mixed $value): array
    {
        $ids = is_string($value) ? json_decode($value, true) : $value;

        return is_array($ids) ? array_map('intval', $ids) : [];
    }
}
