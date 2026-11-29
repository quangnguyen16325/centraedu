<?php

namespace App\Repository\Center;

use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassroomRecordingConstants;
use App\Constants\MeetingPlatformConstants;
use Illuminate\Database\Query\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

class ClassroomRecordingRepository
{
    /**
     * Check whether a student belongs to a class.
     *
     * @param string $studentId
     * @param int $classId
     *
     * @return bool
     */
    public function isStudentEnrolled(string $studentId, int $classId): bool
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'enrollment.center_lhp_id')
            ->where('enrollment.masv', $studentId)
            ->where('enrollment.center_lhp_id', $classId)
            ->where('enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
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
     * Find class information.
     *
     * @param int $classId
     *
     * @return stdClass|null
     */
    public function findClass(int $classId): ?object
    {
        return DB::table('table_center_lophocphan AS class')
            ->where('class.id', $classId)
            ->whereNull('class.deleted_at')
            ->select([
                'class.id',
                'class.ten_lop',
                'class.ma_lop',
            ])
            ->first();
    }

    /**
     * Get completed classroom recordings for a class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getCompletedByClass(int $classId): Collection
    {
        return $this->buildClassroomQuery($classId)
            ->where('recording.status', CenterClassroomRecordingConstants::STATUS_DONE)
            ->orderByDesc('recording.created_at')
            ->get();
    }

    /**
     * Get the latest completed recording for each session in a class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getLatestCompletedBySessionForClass(int $classId): Collection
    {
        return $this->getCompletedByClass($classId)
            ->filter(static fn (stdClass $recording): bool => !empty($recording->session_id))
            ->groupBy('session_id')
            ->map(static fn (Collection $recordings): stdClass => $recordings->first())
            ->keyBy(static fn (stdClass $recording): int => (int)$recording->session_id);
    }

    /**
     * Get Zoom recording sessions for a class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getZoomSessionsByClass(int $classId): Collection
    {
        return $this->buildZoomSessionQuery($classId)
            ->select([
                'session.id',
                'session.center_lhp_id',
                'session.meeting_url',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.meeting_platform',
                'session.zoom_meeting_id',
                'session.zoom_account_id',
                'session.recording_url',
                'session.actual_start_at',
                'session.actual_end_at',
                'session.trang_thai',
                'session.updated_at',
                'config.room_name',
                'config.room_type',
            ])
            ->orderByDesc('session.ngay_hoc')
            ->orderByDesc('session.id')
            ->get();
    }

    /**
     * Get Zoom sessions that can be configured for livestreaming.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getZoomSessionsForLivestream(int $classId): Collection
    {
        $query = DB::table('table_center_online_session AS session')
            ->leftJoin(
                'table_center_classroom_config AS config',
                'config.center_lhp_id',
                '=',
                'session.center_lhp_id'
            )
            ->where('session.center_lhp_id', $classId)
            ->whereNotNull('session.zoom_meeting_id')
            ->select([
                'session.id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.zoom_meeting_id',
            ])
            ->orderBy('session.ngay_hoc')
            ->orderBy('session.gio_bat_dau');

        return $this->applyZoomSessionFilter($query, 'session')->get();
    }

    /**
     * Find a completed recording available to a student.
     *
     * @param string $studentId
     * @param int $recordingId
     *
     * @return stdClass|null
     */
    public function findCompletedForStudent(string $studentId, int $recordingId): ?object
    {
        return DB::table('table_center_classroom_recordings AS recording')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'recording.center_lhp_id')
            ->join('table_center_sv_lophocphan AS enrollment', function ($join) use ($studentId) {
                $join->on('enrollment.center_lhp_id', '=', 'recording.center_lhp_id')
                    ->where('enrollment.masv', $studentId)
                    ->where(
                        'enrollment.trang_thai',
                        CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE
                    );
            })
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->where('recording.id', $recordingId)
            ->where('recording.status', CenterClassroomRecordingConstants::STATUS_DONE)
            ->select($this->recordingFields('recording'))
            ->first();
    }

    /**
     * Find a completed Zoom recording available to a student.
     *
     * @param string $studentId
     * @param int $sessionId
     *
     * @return stdClass|null
     */
    public function findCompletedZoomForStudent(string $studentId, int $sessionId): ?object
    {
        return $this->buildZoomSessionQuery(null, $studentId)
            ->where('session.id', $sessionId)
            ->select([
                'session.id AS record_id',
                'session.recording_url AS file_url',
            ])
            ->first();
    }

    /**
     * Find a completed Zoom recording for an administrator.
     *
     * @param int $sessionId
     *
     * @return stdClass|null
     */
    public function findCompletedZoomById(int $sessionId): ?object
    {
        return $this->buildZoomSessionQuery()
            ->where('session.id', $sessionId)
            ->select([
                'session.id AS record_id',
                'session.recording_url AS file_url',
            ])
            ->first();
    }

    /**
     * Get recordings for a class.
     *
     * @param int $classId
     * @param int $limit
     *
     * @return Collection
     */
    public function getByClass(int $classId, int $limit = CenterClassroomRecordingConstants::CLASS_PREVIEW_LIMIT): Collection
    {
        return $this->buildUnifiedRecordingQuery($classId)
            ->orderByDesc('recorded_at')
            ->orderByDesc('record_id')
            ->limit($limit)
            ->get();
    }

    /**
     * Get recordings across classes with legacy limit support.
     *
     * @param int $limit
     * @param int|null $classId
     * @param string|null $storageProvider
     *
     * @return Collection
     */
    public function getAll(
        int $limit,
        ?int $classId = null,
        ?string $storageProvider = null
    ): Collection {
        return $this->buildUnifiedRecordingQuery($classId, [
            'provider' => $storageProvider,
        ])
            ->orderByDesc('recorded_at')
            ->orderByDesc('record_id')
            ->limit($limit)
            ->get();
    }

    /**
     * Get the paginated administrator recording list.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function paginateForAdmin(array $filters, int $perPage): LengthAwarePaginator
    {
        $query = $this->buildFilteredRecordingQuery($filters)
            ->orderByDesc('recorded_at')
            ->orderByDesc('record_id');

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Get aggregate statistics for the administrator recording list.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getAdminStatistics(array $filters): array
    {
        $stats = $this->buildFilteredRecordingQuery($filters)
            ->selectRaw('COUNT(*) AS total_count')
            ->selectRaw('COALESCE(SUM(file_size_mb), 0) AS total_size')
            ->selectRaw('COALESCE(SUM(duration_minutes), 0) AS total_duration')
            ->selectRaw(
                'SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) AS completed_count',
                [CenterClassroomRecordingConstants::STATUS_DONE]
            )
            ->selectRaw(
                'SUM(CASE WHEN provider IN (?, ?, ?) THEN 1 ELSE 0 END) AS drive_count',
                CenterClassroomRecordingConstants::DRIVE_STORAGE_PROVIDERS
            )
            ->first();

        return [
            'total_count' => (int)($stats->total_count ?? 0),
            'total_size' => (float)($stats->total_size ?? 0),
            'total_duration' => (int)($stats->total_duration ?? 0),
            'completed_count' => (int)($stats->completed_count ?? 0),
            'drive_count' => (int)($stats->drive_count ?? 0),
        ];
    }

    /**
     * Get classes that have recording data.
     *
     * @return Collection
     */
    public function getClassesWithRecordings(): Collection
    {
        return DB::table('table_center_lophocphan AS class')
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereExists(function (Builder $recordingQuery): void {
                    $recordingQuery->select(DB::raw(1))
                        ->from('table_center_classroom_recordings AS recording')
                        ->whereColumn('recording.center_lhp_id', 'class.id');
                })->orWhereExists(function (Builder $sessionQuery): void {
                    $sessionQuery->select(DB::raw(1))
                        ->from('table_center_online_session AS session')
                        ->whereColumn('session.center_lhp_id', 'class.id')
                        ->whereNotNull('session.recording_url')
                        ->where('session.recording_url', '!=', '');
                });
            })
            ->orderBy('class.ten_lop')
            ->select([
                'class.id',
                'class.ten_lop',
                'class.ma_lop',
            ])
            ->get()
            ->mapWithKeys(static fn (stdClass $class): array => [
                (int)$class->id => trim($class->ten_lop . ($class->ma_lop ? ' (' . $class->ma_lop . ')' : '')),
            ]);
    }

    /**
     * Find completed recording counts by class.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getCompletedCountByClasses(array $classIds): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        $classroomCounts = DB::table('table_center_classroom_recordings')
            ->whereIn('center_lhp_id', $classIds)
            ->where('status', CenterClassroomRecordingConstants::STATUS_DONE)
            ->select('center_lhp_id')
            ->selectRaw('COUNT(*) AS recording_count')
            ->groupBy('center_lhp_id')
            ->get();
        $zoomCounts = DB::table('table_center_online_session AS session')
            ->leftJoin(
                'table_center_classroom_config AS config',
                'config.center_lhp_id',
                '=',
                'session.center_lhp_id'
            )
            ->whereIn('session.center_lhp_id', $classIds)
            ->whereNotNull('session.recording_url')
            ->where('session.recording_url', '!=', '')
            ->whereNotExists(function (Builder $recordingQuery): void {
                $recordingQuery->select(DB::raw(1))
                    ->from('table_center_classroom_recordings AS classroom_recording')
                    ->whereColumn('classroom_recording.session_id', 'session.id')
                    ->where(
                        'classroom_recording.status',
                        CenterClassroomRecordingConstants::STATUS_DONE
                    );
            })
            ->where(function (Builder $query): void {
                $this->applyZoomSessionFilter($query, 'session');
            })
            ->select('session.center_lhp_id')
            ->selectRaw('COUNT(*) AS recording_count')
            ->groupBy('session.center_lhp_id')
            ->get();

        return $classroomCounts
            ->concat($zoomCounts)
            ->groupBy('center_lhp_id')
            ->map(static fn (Collection $rows): int => $rows->sum('recording_count'));
    }

    /**
     * Get completed recordings for an enrolled student class.
     *
     * @param string $studentId
     * @param int $classId
     *
     * @return Collection
     */
    public function getCompletedForStudentClass(string $studentId, int $classId): Collection
    {
        return $this->buildUnifiedRecordingQuery($classId, [
            'status' => CenterClassroomRecordingConstants::STATUS_DONE,
        ], $studentId)
            ->orderByDesc('recorded_at')
            ->orderByDesc('record_id')
            ->get();
    }

    /**
     * Paginate completed recordings for an enrolled student class.
     *
     * @param string $studentId
     * @param int $classId
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function paginateCompletedForStudentClass(
        string $studentId,
        int $classId,
        array $filters,
        int $perPage
    ): LengthAwarePaginator {
        $query = $this->buildUnifiedRecordingQuery($classId, $filters, $studentId);

        if (!empty($filters['date_from'])) {
            $query->whereRaw('DATE(COALESCE(session_date, recorded_at)) >= ?', [$filters['date_from']]);
        }

        if (!empty($filters['date_to'])) {
            $query->whereRaw('DATE(COALESCE(session_date, recorded_at)) <= ?', [$filters['date_to']]);
        }

        if (!empty($filters['keyword'])) {
            $keyword = '%' . $filters['keyword'] . '%';
            $query->where(function (Builder $nestedQuery) use ($keyword): void {
                $nestedQuery->where('room_name', 'like', $keyword)
                    ->orWhere('class_name', 'like', $keyword)
                    ->orWhere('class_code', 'like', $keyword);
            });
        }

        return $query
            ->orderByDesc('recorded_at')
            ->orderByDesc('record_id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Get classes with completed recordings for an enrolled student.
     *
     * @param string $studentId
     *
     * @return Collection
     */
    public function getStudentRecordingClasses(string $studentId): Collection
    {
        $query = DB::query()->fromSub(
            $this->buildUnifiedRecordingQuery(
                null,
                ['status' => CenterClassroomRecordingConstants::STATUS_DONE],
                $studentId
            ),
            'recordings'
        );

        return $query
            ->select([
                'center_lhp_id',
                'class_name',
                'class_code',
            ])
            ->selectRaw('COUNT(*) AS recording_count')
            ->selectRaw('MAX(recorded_at) AS latest_recorded_at')
            ->groupBy('center_lhp_id', 'class_name', 'class_code')
            ->orderByDesc('latest_recorded_at')
            ->get();
    }

    /**
     * Paginate completed recording classes for an enrolled student.
     *
     * @param string $studentId
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function paginateStudentRecordingClasses(string $studentId, array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->buildFilteredRecordingQuery($filters, $studentId)
            ->select(['center_lhp_id', 'class_name', 'class_code'])
            ->selectRaw('COUNT(*) AS recording_count')
            ->selectRaw('MAX(recorded_at) AS latest_recorded_at')
            ->groupBy('center_lhp_id', 'class_name', 'class_code')
            ->orderByDesc('latest_recorded_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Get recording class filter options for an enrolled student.
     *
     * @param string $studentId
     *
     * @return Collection
     */
    public function getStudentRecordingClassOptions(string $studentId): Collection
    {
        return $this->getStudentRecordingClasses($studentId)
            ->mapWithKeys(static fn (stdClass $class): array => [
                (int)$class->center_lhp_id => trim($class->class_name . ($class->class_code ? ' (' . $class->class_code . ')' : '')),
            ]);
    }

    /**
     * Find a completed classroom recording.
     *
     * @param int $recordingId
     *
     * @return stdClass|null
     */
    public function findCompletedById(int $recordingId): ?object
    {
        return DB::table('table_center_classroom_recordings AS recording')
            ->where('recording.id', $recordingId)
            ->where('recording.status', CenterClassroomRecordingConstants::STATUS_DONE)
            ->select($this->recordingFields('recording'))
            ->first();
    }

    /**
     * Delete a recording and return its data.
     *
     * @param int $recordingId
     *
     * @return stdClass|null
     */
    public function deleteById(int $recordingId): ?object
    {
        return DB::transaction(function () use ($recordingId) {
            $recording = DB::table('table_center_classroom_recordings AS recording')
                ->where('recording.id', $recordingId)
                ->select($this->recordingFields('recording'))
                ->lockForUpdate()
                ->first();

            if (!$recording) {
                return null;
            }

            if (in_array($recording->source, [
                CenterClassroomRecordingConstants::SOURCE_ZOOM_CLOUD,
                CenterClassroomRecordingConstants::SOURCE_YOUTUBE_VOD,
            ], true)) {
                return null;
            }

            DB::table('table_center_classroom_recordings')
                ->where('id', $recordingId)
                ->delete();

            return $recording;
        });
    }

    /**
     * Build the classroom recording query.
     *
     * @param int $classId
     *
     * @return Builder
     */
    private function buildClassroomQuery(int $classId): Builder
    {
        return DB::table('table_center_classroom_recordings AS recording')
            ->leftJoin(
                'table_center_online_session AS session',
                'session.id',
                '=',
                'recording.session_id'
            )
            ->leftJoin(
                'table_center_classroom_config AS config',
                'config.center_lhp_id',
                '=',
                'recording.center_lhp_id'
            )
            ->where('recording.center_lhp_id', $classId)
            ->select($this->recordingFields('recording'));
    }

    /**
     * Build the legacy Zoom recording query.
     *
     * @param int|null $classId
     * @param string|null $studentId
     *
     * @return Builder
     */
    private function buildZoomSessionQuery(?int $classId = null, ?string $studentId = null): Builder
    {
        $query = DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'session.center_lhp_id')
            ->leftJoin(
                'table_center_classroom_config AS config',
                'config.center_lhp_id',
                '=',
                'session.center_lhp_id'
            )
            ->whereNotNull('session.recording_url')
            ->where('session.recording_url', '!=', '')
            ->whereNull('class.deleted_at');
        $query->whereNotExists(function (Builder $recordingQuery): void {
            $recordingQuery->select(DB::raw(1))
                ->from('table_center_classroom_recordings AS classroom_recording')
                ->whereColumn('classroom_recording.session_id', 'session.id')
                ->where(
                    'classroom_recording.status',
                    CenterClassroomRecordingConstants::STATUS_DONE
                );
        });

        if (null !== $classId) {
            $query->where('session.center_lhp_id', $classId);
        }

        if (null !== $studentId) {
            $query->join('table_center_sv_lophocphan AS enrollment', function ($join) use ($studentId) {
                $join->on('enrollment.center_lhp_id', '=', 'session.center_lhp_id')
                    ->where('enrollment.masv', $studentId)
                    ->where(
                        'enrollment.trang_thai',
                        CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE
                    );
            });
            $this->applyParticipantVisibility($query);
        }

        return $this->applyZoomSessionFilter($query, 'session');
    }

    /**
     * Build the unified recording query.
     *
     * @param int|null $classId
     * @param array $filters
     * @param string|null $studentId
     *
     * @return Builder
     */
    private function buildUnifiedRecordingQuery(
        ?int $classId = null,
        array $filters = [],
        ?string $studentId = null
    ): Builder {
        $classroom = DB::table('table_center_classroom_recordings AS recording')
            ->join('table_center_lophocphan AS class', 'class.id', '=', 'recording.center_lhp_id')
            ->leftJoin(
                'table_center_online_session AS session',
                'session.id',
                '=',
                'recording.session_id'
            )
            ->leftJoin(
                'table_center_classroom_config AS config',
                'config.center_lhp_id',
                '=',
                'recording.center_lhp_id'
            )
            ->whereNull('class.deleted_at');
        $zoom = $this->buildZoomSessionQuery(null, $studentId)
            ->select($this->zoomRecordingFields());

        if (null !== $classId) {
            $classroom->where('recording.center_lhp_id', $classId);
            $zoom->where('session.center_lhp_id', $classId);
        }

        if (null !== $studentId) {
            $classroom->join('table_center_sv_lophocphan AS enrollment', function ($join) use ($studentId) {
                $join->on('enrollment.center_lhp_id', '=', 'recording.center_lhp_id')
                    ->where('enrollment.masv', $studentId)
                    ->where(
                        'enrollment.trang_thai',
                        CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE
                    );
            });
            $this->applyParticipantVisibility($classroom);
        }

        $classroom->select($this->unifiedClassroomFields(null !== $studentId));
        $zoom->select($this->zoomRecordingFields());

        $query = DB::query()->fromSub(
            $classroom->unionAll($zoom),
            'recordings'
        );

        foreach (['platform', 'source', 'status', 'provider'] as $field) {
            if (!empty($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }

        return $query;
    }

    /**
     * Restrict a recording query to classes visible to participants.
     *
     * @param Builder $query
     *
     * @return void
     */
    private function applyParticipantVisibility(Builder $query): void
    {
        $query->where(function (Builder $query): void {
            $query->whereNull('class.participant_visibility')
                ->orWhere(
                    'class.participant_visibility',
                    CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                );
        });
    }

    /**
     * Build the filtered recording query.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function buildFilteredRecordingQuery(array $filters, ?string $studentId = null): Builder
    {
        $query = $this->buildUnifiedRecordingQuery(null, $filters, $studentId);

        if (!empty($filters['class'])) {
            $query->where('center_lhp_id', (int)$filters['class']);
        }

        foreach (['platform', 'source', 'status', 'provider'] as $field) {
            if (!empty($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }

        if (!empty($filters['date_from'])) {
            $query->whereRaw('DATE(COALESCE(session_date, recorded_at)) >= ?', [$filters['date_from']]);
        }

        if (!empty($filters['date_to'])) {
            $query->whereRaw('DATE(COALESCE(session_date, recorded_at)) <= ?', [$filters['date_to']]);
        }

        if (!empty($filters['keyword'])) {
            $keyword = '%' . $filters['keyword'] . '%';
            $query->where(function (Builder $nestedQuery) use ($keyword): void {
                $nestedQuery->where('class_name', 'like', $keyword)
                    ->orWhere('class_code', 'like', $keyword)
                    ->orWhere('room_name', 'like', $keyword);
            });
        }

        return $query;
    }

    /**
     * Build unified classroom recording fields.
     *
     * @param bool $hidePrivateFields
     *
     * @return array
     */
    private function unifiedClassroomFields(bool $hidePrivateFields): array
    {
        return [
            DB::raw("'" . CenterClassroomRecordingConstants::RECORD_TYPE_CLASSROOM . "' AS record_type"),
            'recording.id AS record_id',
            'recording.center_lhp_id',
            'recording.session_id',
            'recording.room_name',
            'recording.file_url',
            $hidePrivateFields ? DB::raw('NULL AS file_id') : 'recording.file_id',
            $hidePrivateFields ? DB::raw('NULL AS drive_url') : 'recording.drive_url',
            'recording.file_size_mb',
            'recording.duration_minutes',
            'recording.format',
            $hidePrivateFields
                ? DB::raw('NULL AS provider')
                : 'recording.storage_provider AS provider',
            'recording.status',
            'recording.bbb_stage',
            'recording.bbb_stage_at',
            'recording.started_at',
            'recording.ended_at',
            'recording.created_at',
            DB::raw(
                'COALESCE(recording.started_at, recording.created_at, recording.ended_at) AS recorded_at'
            ),
            'class.ten_lop AS class_name',
            'class.ma_lop AS class_code',
            'session.ngay_hoc AS session_date',
            'session.gio_bat_dau AS session_start',
            'session.gio_ket_thuc AS session_end',
            DB::raw(
                "CASE WHEN recording.source = '"
                . CenterClassroomRecordingConstants::SOURCE_ZOOM_CLOUD
                . "' THEN '"
                . MeetingPlatformConstants::ZOOM
                . "' ELSE COALESCE(NULLIF(session.meeting_platform, ''), NULLIF(config.room_type, ''), "
                . "CASE WHEN recording.bbb_recording_id IS NOT NULL THEN 'bbb' ELSE 'webrtc' END) END AS platform"
            ),
            DB::raw(
                "COALESCE(recording.source, CASE WHEN recording.bbb_recording_id IS NOT NULL THEN '"
                . CenterClassroomRecordingConstants::SOURCE_BBB_SERVER
                . "' WHEN recording.livekit_egress_id IS NOT NULL THEN '"
                . CenterClassroomRecordingConstants::SOURCE_WEBRTC_UPLOAD
                . "' ELSE '"
                . CenterClassroomRecordingConstants::SOURCE_CLASSROOM
                . "' END) AS source"
            ),
            $hidePrivateFields
                ? DB::raw('NULL AS error_message')
                : 'recording.bbb_error_message AS error_message',
        ];
    }

    /**
     * Build legacy Zoom recording fields.
     *
     * @return array
     */
    private function zoomRecordingFields(): array
    {
        return [
            DB::raw("'" . CenterClassroomRecordingConstants::RECORD_TYPE_ZOOM . "' AS record_type"),
            'session.id AS record_id',
            'session.center_lhp_id',
            'session.id AS session_id',
            'config.room_name',
            'session.recording_url AS file_url',
            DB::raw('NULL AS file_id'),
            DB::raw('NULL AS drive_url'),
            DB::raw('0 AS file_size_mb'),
            DB::raw('0 AS duration_minutes'),
            DB::raw("'mp4' AS format"),
            DB::raw('NULL AS provider'),
            DB::raw("'done' AS status"),
            DB::raw('NULL AS bbb_stage'),
            DB::raw('NULL AS bbb_stage_at'),
            DB::raw('NULL AS started_at'),
            DB::raw('NULL AS ended_at'),
            'session.updated_at AS created_at',
            DB::raw(
                'COALESCE(session.actual_end_at, session.updated_at, '
                . "CONCAT(session.ngay_hoc, ' ', COALESCE(session.gio_ket_thuc, '00:00:00'))) AS recorded_at"
            ),
            'class.ten_lop AS class_name',
            'class.ma_lop AS class_code',
            'session.ngay_hoc AS session_date',
            'session.gio_bat_dau AS session_start',
            'session.gio_ket_thuc AS session_end',
            DB::raw("'zoom' AS platform"),
            DB::raw(
                "'" . CenterClassroomRecordingConstants::SOURCE_ZOOM_CLOUD . "' AS source"
            ),
            DB::raw('NULL AS error_message'),
        ];
    }

    /**
     * Get recording fields for an alias.
     *
     * @param string $alias
     *
     * @return array
     */
    private function recordingFields(string $alias): array
    {
        return [
            $alias . '.id',
            $alias . '.center_lhp_id',
            $alias . '.session_id',
            $alias . '.room_name',
            $alias . '.file_url',
            $alias . '.file_id',
            $alias . '.drive_url',
            $alias . '.file_size_mb',
            $alias . '.duration_minutes',
            $alias . '.format',
            $alias . '.storage_provider',
            $alias . '.status',
            $alias . '.started_at',
            $alias . '.ended_at',
            $alias . '.created_at',
            $alias . '.bbb_error_message',
            $alias . '.source',
        ];
    }

    /**
     * Apply the Zoom session platform filter.
     *
     * @param Builder $query
     * @param string $sessionAlias
     *
     * @return Builder
     */
    private function applyZoomSessionFilter(Builder $query, string $sessionAlias): Builder
    {
        return $query->where(function (Builder $platformQuery) use ($sessionAlias): void {
            $platformQuery->where(
                $sessionAlias . '.meeting_platform',
                MeetingPlatformConstants::ZOOM
            )->orWhere(function (Builder $fallbackQuery) use ($sessionAlias): void {
                $fallbackQuery
                    ->where(function (Builder $emptyPlatformQuery) use ($sessionAlias): void {
                        $emptyPlatformQuery
                            ->whereNull($sessionAlias . '.meeting_platform')
                            ->orWhere($sessionAlias . '.meeting_platform', '');
                    })
                    ->where('config.room_type', MeetingPlatformConstants::ZOOM);
            });
        });
    }
}
