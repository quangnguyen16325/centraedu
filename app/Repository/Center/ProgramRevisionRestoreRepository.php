<?php

namespace App\Repository\Center;

use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterProgramVersionConstants;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use JsonException;
use RuntimeException;

class ProgramRevisionRestoreRepository
{
    private const PROGRAM_FIELDS = [
        'ma', 'ten', 'tac_gia', 'mota', 'video_intro_url', 'gia_tu', 'danh_muc_id',
        'level', 'muc_tieu', 'diem_manh', 'so_buoi_hoc', 'so_buoi_nghi_toi_da',
        'so_ngay_bao_luu', 'quy_dinh_dang_ky', 'yeu_cau_chuong_trinh',
        'dieu_kien_tot_nghiep', 'completion_config_id', 'cert_name', 'cert_desc', 'cert_template_id',
        'cert_required_subjects', 'coordinates_json', 'cert_bg_image', 'tags',
        'thumbnail', 'trang_thai', 'category_id', 'program_line',
    ];

    /**
     * Restore a historical snapshot and make that revision current.
     *
     * @param int $programId
     * @param int $sourceRevisionId
     * @param int $expectedCurrentRevisionId
     * @param array $snapshot
     * @param string $actor
     *
     * @return array
     */
    public function restore(
        int $programId,
        int $sourceRevisionId,
        int $expectedCurrentRevisionId,
        array $snapshot,
        string $actor
    ): array {
        return DB::transaction(function () use (
            $programId,
            $sourceRevisionId,
            $expectedCurrentRevisionId,
            $snapshot,
            $actor
        ): array {
            $program = DB::table('table_center_program')
                ->where('id', $programId)
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->first(['id', 'current_revision_id']);

            if (!$program || (int)$program->current_revision_id !== $expectedCurrentRevisionId) {
                throw new RuntimeException('Phiên bản đang sử dụng đã thay đổi. Vui lòng tải lại trang.');
            }

            if ($sourceRevisionId === $expectedCurrentRevisionId) {
                throw new RuntimeException('Không thể áp dụng lại phiên bản đang sử dụng.');
            }

            $source = DB::table('table_center_program_revisions')
                ->where('id', $sourceRevisionId)
                ->where('program_id', $programId)
                ->lockForUpdate()
                ->first([
                    'id', 'revision_number',
                ]);

            if (!$source) {
                throw new RuntimeException('Không tìm thấy phiên bản nguồn của chương trình.');
            }

            $now = now();

            $this->restoreProgramStructure($programId, $snapshot);

            DB::table('table_center_program')
                ->where('id', $programId)
                ->update([
                    'current_revision_id' => $sourceRevisionId,
                    'updated_at' => $now,
                ]);

            DB::table('table_center_program_revision_restore_operations')->insert([
                'program_id' => $programId,
                'from_revision_id' => $expectedCurrentRevisionId,
                'target_revision_id' => $sourceRevisionId,
                'performed_by' => $actor,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            return [
                'revision_id' => $sourceRevisionId,
                'revision_number' => (int)$source->revision_number,
                'previous_revision_id' => $expectedCurrentRevisionId,
            ];
        }, 3);
    }

    /**
     * List classes that currently use the selected program.
     *
     * @param int $programId
     * @param int $revisionId
     *
     * @return Collection
     */
    public function listEligibleClasses(int $programId, int $revisionId): Collection
    {
        $courseIds = DB::table('table_center_khoa_hoc_program')
            ->where('program_id', $programId)
            ->pluck('khoa_hoc_id')
            ->map(fn ($id): int => (int)$id)
            ->all();
        $legacyCourseIds = DB::table('table_center_khoa_hoc')
            ->whereNotNull('program_id')
            ->get(['id', 'program_id'])
            ->filter(function (object $course) use ($programId): bool {
                $programs = json_decode((string)$course->program_id, true);

                if (is_array($programs)) {
                    foreach ($programs as $program) {
                        $id = is_array($program) ? ($program['id'] ?? null) : $program;

                        if (is_numeric($id) && (int)$id === $programId) {
                            return true;
                        }
                    }

                    return false;
                }

                return is_numeric($course->program_id) && (int)$course->program_id === $programId;
            })->pluck('id')->map(fn ($id): int => (int)$id)->all();
        $courseIds = array_values(array_unique(array_merge($courseIds, $legacyCourseIds)));
        $classes = DB::table('table_center_lophocphan')
            ->whereNull('deleted_at')
            ->where(function ($query) use ($programId, $courseIds): void {
                $query->where('program_id', $programId)
                    ->orWhereNotNull('programs_json');

                if (!empty($courseIds)) {
                    $query->orWhereIn('khoa_hoc_id', $courseIds);
                }
            })
            ->orderByDesc('id')
            ->get([
                'id', 'ten_lop', 'ma_lop', 'program_id', 'programs_json',
                'khoa_hoc_id', 'trang_thai', 'ngay_bat_dau', 'ngay_ket_thuc',
                'curriculum_override_json',
            ])
            ->filter(fn (object $class): bool => in_array(
                $programId,
                $this->resolveClassProgramIds($class),
                true
            ))
            ->values();
        $studentCounts = DB::table('table_center_sv_lophocphan')
            ->whereIn('center_lhp_id', $classes->pluck('id')->all())
            ->where('trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->selectRaw('center_lhp_id, COUNT(DISTINCT masv) AS student_count')
            ->groupBy('center_lhp_id')
            ->pluck('student_count', 'center_lhp_id');
        $latestSynchronizations = DB::table('table_center_program_revision_sync_classes as sync_class')
            ->join(
                'table_center_program_revision_sync_operations as sync_operation',
                'sync_operation.id',
                '=',
                'sync_class.operation_id'
            )
            ->where('sync_operation.target_revision_id', $revisionId)
            ->where('sync_class.status', CenterProgramVersionConstants::SYNC_STATUS_COMPLETED)
            ->whereIn('sync_class.class_id', $classes->pluck('id')->all())
            ->orderByDesc('sync_operation.id')
            ->get([
                'sync_class.class_id',
                'sync_operation.mode',
                'sync_class.updated_at',
            ])
            ->unique('class_id')
            ->keyBy('class_id');

        return $classes->map(function (object $class) use ($studentCounts, $latestSynchronizations): object {
            $synchronization = $latestSynchronizations->get((int)$class->id);
            $class->student_count = (int)($studentCounts[(int)$class->id] ?? 0);
            $class->is_synced = null !== $synchronization;
            $class->synced_mode = $synchronization?->mode;
            $class->synced_at = $synchronization?->updated_at;

            return $class;
        });
    }

    /**
     * Create or load an idempotent synchronization operation.
     *
     * @param string $idempotencyKey
     * @param int $programId
     * @param int $revisionId
     * @param string $mode
     * @param string $actor
     *
     * @return array
     */
    public function claimOperation(
        string $idempotencyKey,
        int $programId,
        int $revisionId,
        string $mode,
        string $actor
    ): array {
        $inserted = DB::table('table_center_program_revision_sync_operations')->insertOrIgnore([
            'idempotency_key' => $idempotencyKey,
            'program_id' => $programId,
            'target_revision_id' => $revisionId,
            'mode' => $mode,
            'status' => CenterProgramVersionConstants::SYNC_STATUS_PROCESSING,
            'performed_by' => $actor,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $operation = DB::table('table_center_program_revision_sync_operations')
            ->where('idempotency_key', $idempotencyKey)
            ->first([
                'id', 'program_id', 'target_revision_id', 'mode', 'status',
                'class_count', 'student_count', 'result_json',
            ]);

        if (!$operation
            || (int)$operation->program_id !== $programId
            || (int)$operation->target_revision_id !== $revisionId
            || (string)$operation->mode !== $mode) {
            throw new RuntimeException('Yêu cầu đồng bộ không hợp lệ.');
        }

        return ['operation' => $operation, 'claimed' => 1 === $inserted];
    }

    /**
     * Synchronize one class and preserve its previous state for audit.
     *
     * @param int $operationId
     * @param int $classId
     * @param int $programId
     * @param int $revisionId
     * @param int $revisionNumber
     * @param string $expectedSnapshotSha256
     * @param array $fragment
     * @param bool $restartLearning
     *
     * @throws JsonException|RuntimeException
     *
     * @return array
     */
    public function synchronizeClass(
        int $operationId,
        int $classId,
        int $programId,
        int $revisionId,
        int $revisionNumber,
        string $expectedSnapshotSha256,
        array $fragment,
        bool $restartLearning
    ): array {
        return DB::transaction(function () use (
            $operationId,
            $classId,
            $programId,
            $revisionId,
            $revisionNumber,
            $expectedSnapshotSha256,
            $fragment,
            $restartLearning
        ): array {
            $class = DB::table('table_center_lophocphan')
                ->where('id', $classId)
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->first([
                    'id', 'program_id', 'programs_json', 'khoa_hoc_id',
                    'curriculum_override_json',
                ]);

            if (!$class || !in_array($programId, $this->resolveClassProgramIds($class), true)) {
                throw new RuntimeException('Lớp không còn sử dụng chương trình đã chọn.');
            }

            if (!hash_equals(
                $expectedSnapshotSha256,
                hash('sha256', (string)$class->curriculum_override_json)
            )) {
                throw new RuntimeException(
                    'Cấu trúc lớp vừa được thay đổi. Vui lòng tải lại trang và kiểm tra trước khi đồng bộ.'
                );
            }

            $before = $this->decodeClassCurriculumOverride($class->curriculum_override_json)
                ?? $this->buildClassCurriculumSnapshot($class);
            $after = $this->mergeProgramFragment(
                $before,
                $fragment,
                $programId,
                $revisionId,
                $revisionNumber
            );
            $progress = $restartLearning
                ? DB::table('table_center_progress')
                    ->where('center_lhp_id', $classId)
                    ->orderBy('id')
                    ->get([
                        'id', 'masv', 'center_lhp_id', 'content_type', 'content_id',
                        'completed', 'progress_pct', 'last_accessed', 'created_at', 'updated_at',
                    ])->map(fn (object $row): array => (array)$row)->all()
                : [];
            $studentCount = DB::table('table_center_sv_lophocphan')
                ->where('center_lhp_id', $classId)
                ->where('trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
                ->distinct()
                ->count('masv');

            DB::table('table_center_program_revision_sync_classes')->insert([
                'operation_id' => $operationId,
                'class_id' => $classId,
                'status' => CenterProgramVersionConstants::SYNC_STATUS_COMPLETED,
                'student_count' => $studentCount,
                'before_curriculum_json' => json_encode(
                    $before,
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
                ),
                'progress_snapshot_json' => $restartLearning
                    ? json_encode(
                        $progress,
                        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
                    )
                    : null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('table_center_lophocphan')
                ->where('id', $classId)
                ->update([
                    'curriculum_override_json' => json_encode(
                        $after,
                        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
                    ),
                    'updated_at' => now(),
                ]);

            if ($restartLearning) {
                DB::table('table_center_progress')
                    ->where('center_lhp_id', $classId)
                    ->delete();
            }

            return [
                'class_id' => $classId,
                'student_count' => (int)$studentCount,
                'progress_reset_count' => count($progress),
            ];
        }, 3);
    }

    /**
     * Record a failed class synchronization attempt.
     *
     * @param int $operationId
     * @param int $classId
     * @param string $message
     *
     * @return void
     */
    public function recordClassFailure(int $operationId, int $classId, string $message): void
    {
        DB::table('table_center_program_revision_sync_classes')->updateOrInsert(
            ['operation_id' => $operationId, 'class_id' => $classId],
            [
                'status' => CenterProgramVersionConstants::SYNC_STATUS_FAILED,
                'error_message' => mb_substr($message, 0, 1000),
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    /**
     * Complete a synchronization operation.
     *
     * @param int $operationId
     * @param string $status
     * @param int $classCount
     * @param int $studentCount
     * @param array $result
     *
     * @throws JsonException
     *
     * @return void
     */
    public function completeOperation(
        int $operationId,
        string $status,
        int $classCount,
        int $studentCount,
        array $result
    ): void {
        DB::table('table_center_program_revision_sync_operations')
            ->where('id', $operationId)
            ->update([
                'status' => $status,
                'class_count' => $classCount,
                'student_count' => $studentCount,
                'result_json' => json_encode(
                    $result,
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
                ),
                'updated_at' => now(),
            ]);
    }

    /**
     * Replace program-owned live structure from a verified revision snapshot.
     *
     * @param int $programId
     * @param array $snapshot
     *
     * @return void
     */
    private function restoreProgramStructure(int $programId, array $snapshot): void
    {
        $programData = array_intersect_key(
            $snapshot['program'] ?? [],
            array_flip(self::PROGRAM_FIELDS)
        );

        if (!empty($programData)) {
            $programData['completion_config_id'] = $snapshot['program']['completion_config_id'] ?? null;
            $programData['updated_at'] = now();
            DB::table('table_center_program')->where('id', $programId)->update($programData);
        }

        $this->replaceProgramRows(
            'table_center_program_hocphan',
            $programId,
            $snapshot['subject_assignments'] ?? [],
            ['id', 'created_at', 'updated_at']
        );
        $this->replaceProgramRows(
            'table_center_program_cdr',
            $programId,
            $snapshot['cdrs'] ?? [],
            ['id', 'created_at', 'updated_at']
        );
        $this->replaceProgramRows(
            'table_center_program_exam',
            $programId,
            $snapshot['program_exams'] ?? [],
            ['id', 'created_at', 'updated_at']
        );
        $this->replaceProgramRows(
            'table_center_program_survey',
            $programId,
            $snapshot['program_surveys'] ?? [],
            ['id', 'created_at', 'updated_at']
        );
        $programFaqs = array_values(array_filter(
            $snapshot['faqs'] ?? [],
            fn (array $faq): bool => (int)($faq['program_id'] ?? 0) === $programId
        ));
        $this->replaceProgramRows(
            'table_center_faq',
            $programId,
            $programFaqs,
            ['id', 'created_at', 'updated_at']
        );
    }

    /**
     * Replace rows owned directly by one program.
     *
     * @param string $table
     * @param int $programId
     * @param array $rows
     * @param array $discardedFields
     *
     * @return void
     */
    private function replaceProgramRows(
        string $table,
        int $programId,
        array $rows,
        array $discardedFields
    ): void {
        DB::table($table)->where('program_id', $programId)->delete();
        $insertRows = [];

        foreach ($rows as $row) {
            $data = array_diff_key($row, array_flip($discardedFields));
            $data['program_id'] = $programId;
            $insertRows[] = $data;
        }

        if (!empty($insertRows)) {
            DB::table($table)->insert($insertRows);
        }
    }

    /**
     * Merge one program revision into a class curriculum snapshot.
     *
     * @param array $snapshot
     * @param array $fragment
     * @param int $programId
     * @param int $revisionId
     * @param int $revisionNumber
     *
     * @return array
     */
    private function mergeProgramFragment(
        array $snapshot,
        array $fragment,
        int $programId,
        int $revisionId,
        int $revisionNumber
    ): array {
        $programIds = array_values(array_unique(array_merge(
            array_map('intval', $snapshot['program_ids'] ?? []),
            [$programId]
        )));
        $snapshot['program_ids'] = $programIds;

        foreach (['subjects', 'exams', 'surveys'] as $key) {
            $retained = array_values(array_filter(
                $snapshot[$key] ?? [],
                fn (array $row): bool => (int)($row['program_id'] ?? 0) !== $programId
            ));
            $snapshot[$key] = array_merge($retained, $fragment[$key] ?? []);
        }

        $snapshot['program_revisions'] = array_values(array_filter(
            $snapshot['program_revisions'] ?? [],
            fn (array $row): bool => (int)($row['program_id'] ?? 0) !== $programId
        ));
        $snapshot['program_revisions'][] = [
            'program_id' => $programId,
            'revision_id' => $revisionId,
            'revision_number' => $revisionNumber,
            'synced_at' => now()->toIso8601String(),
        ];

        return $snapshot;
    }

    /**
     * Decode a valid class curriculum snapshot.
     *
     * @param string|null $value
     *
     * @return array|null
     */
    private function decodeClassCurriculumOverride(?string $value): ?array
    {
        if (null === $value || '' === trim($value)) {
            return null;
        }

        $snapshot = json_decode($value, true);

        if (!is_array($snapshot)
            || !isset($snapshot['program_ids'], $snapshot['subjects'], $snapshot['exams'], $snapshot['surveys'])) {
            return null;
        }

        return $snapshot;
    }

    /**
     * Build a class curriculum snapshot from current program structures.
     *
     * @param object $class
     *
     * @return array
     */
    private function buildClassCurriculumSnapshot(object $class): array
    {
        $programIds = $this->resolveClassProgramIds($class);

        if (empty($programIds)) {
            return ['program_ids' => [], 'subjects' => [], 'exams' => [], 'surveys' => []];
        }

        $subjects = DB::table('table_center_program_hocphan AS assignment')
            ->join('table_center_monhoc AS subject', 'assignment.id_hocphan', '=', 'subject.id')
            ->whereIn('assignment.program_id', $programIds)
            ->orderBy('assignment.program_id')
            ->orderBy('assignment.thu_tu')
            ->orderBy('assignment.id')
            ->get([
                'assignment.program_id',
                'assignment.id_hocphan AS subject_id',
                'assignment.thu_tu AS sort_order',
                DB::raw('COALESCE(assignment.giao_trinh_files, subject.giao_trinh_files) AS giao_trinh_files'),
                DB::raw('COALESCE(assignment.sessions_json, subject.sessions_json) AS sessions_json'),
            ])->map(fn (object $subject): array => [
                'program_id' => (int)$subject->program_id,
                'subject_id' => (int)$subject->subject_id,
                'sort_order' => (int)$subject->sort_order,
                'sessions' => json_decode((string)$subject->sessions_json, true) ?: [],
                'giao_trinh_files' => array_values(array_filter(array_map(
                    'trim',
                    explode(',', (string)$subject->giao_trinh_files)
                ))),
            ])->all();
        $exams = DB::table('table_center_program_exam')
            ->whereIn('program_id', $programIds)
            ->orderBy('program_id')
            ->orderBy('thu_tu')
            ->get(['program_id', 'exam_id', 'thu_tu AS sort_order'])
            ->map(fn (object $row): array => (array)$row)->all();
        $surveys = DB::table('table_center_program_survey')
            ->whereIn('program_id', $programIds)
            ->orderBy('program_id')
            ->orderBy('thu_tu')
            ->get(['program_id', 'survey_id', 'thu_tu AS sort_order'])
            ->map(fn (object $row): array => (array)$row)->all();

        return [
            'program_ids' => $programIds,
            'subjects' => $subjects,
            'exams' => $exams,
            'surveys' => $surveys,
        ];
    }

    /**
     * Resolve ordered program identifiers used by one class.
     *
     * @param object $class
     *
     * @return array
     */
    private function resolveClassProgramIds(object $class): array
    {
        $programIds = [];
        $programs = json_decode((string)($class->programs_json ?? ''), true);

        if (is_array($programs)) {
            usort($programs, static fn ($left, $right): int => (int)(is_array($left) ? ($left['thu_tu'] ?? 0) : 0)
                <=> (int)(is_array($right) ? ($right['thu_tu'] ?? 0) : 0)
            );

            foreach ($programs as $program) {
                $programId = is_array($program) ? ($program['id'] ?? null) : $program;

                if (is_numeric($programId)) {
                    $programIds[] = (int)$programId;
                }
            }
        }

        if (empty($programIds) && !empty($class->khoa_hoc_id)) {
            $programIds = DB::table('table_center_khoa_hoc_program')
                ->where('khoa_hoc_id', (int)$class->khoa_hoc_id)
                ->orderBy('thu_tu')
                ->pluck('program_id')
                ->map(fn ($id): int => (int)$id)
                ->all();
        }

        if (empty($programIds) && !empty($class->khoa_hoc_id)) {
            $courseProgram = DB::table('table_center_khoa_hoc')
                ->where('id', (int)$class->khoa_hoc_id)
                ->value('program_id');
            $coursePrograms = json_decode((string)$courseProgram, true);

            if (is_array($coursePrograms)) {
                foreach ($coursePrograms as $program) {
                    $programId = is_array($program) ? ($program['id'] ?? null) : $program;

                    if (is_numeric($programId)) {
                        $programIds[] = (int)$programId;
                    }
                }
            } elseif (is_numeric($courseProgram)) {
                $programIds[] = (int)$courseProgram;
            }
        }

        if (empty($programIds) && !empty($class->program_id)) {
            $programIds[] = (int)$class->program_id;
        }

        return array_values(array_unique(array_filter($programIds)));
    }
}
