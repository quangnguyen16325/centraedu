<?php

namespace App\Repository\Center;

use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterClassTypeConstants;
use Closure;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use stdClass;

class CenterClassRepository
{
    private const PUBLIC_PROGRAM_MATERIAL_TYPES = [
        'pdf',
        'word',
        'ppt',
        'excel',
        'image',
        'file',
        'other',
    ];

    /**
     * Check whether an active class code exists.
     *
     * @param string $classCode
     * @param int|null $excludeId
     *
     * @return bool
     */
    public function classCodeExists(string $classCode, ?int $excludeId = null): bool
    {
        $query = DB::table('table_center_lophocphan')
            ->where('ma_lop', $classCode)
            ->whereNull('deleted_at');

        if (null !== $excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    /**
     * Create a class.
     *
     * @param array $data
     *
     * @return int
     */
    public function create(array $data): int
    {
        return DB::table('table_center_lophocphan')->insertGetId($data);
    }

    /**
     * Update a class.
     *
     * @param int $id
     * @param array $data
     *
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        return DB::table('table_center_lophocphan')
            ->where('id', $id)
            ->update($data) > 0;
    }

    /**
     * Update class visibility for assigned participants.
     *
     * @param int $classId
     * @param string $participantVisibility
     *
     * @return bool
     */
    public function updateParticipantVisibility(int $classId, string $participantVisibility): bool
    {
        return DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->whereNull('deleted_at')
            ->update([
                'participant_visibility' => $participantVisibility,
                'updated_at' => now(),
            ]) > 0;
    }

    /**
     * Get class details for management views.
     *
     * @param int $classId
     *
     * @return stdClass|null
     */
    public function getClassDetail(int $classId): ?stdClass
    {
        return DB::table('table_center_lophocphan AS class')
            ->leftJoin('table_center_khoa_hoc AS course', 'class.khoa_hoc_id', '=', 'course.id')
            ->leftJoin('table_giangvien AS teacher', 'class.id_gv', '=', 'teacher.id')
            ->leftJoin('table_center_classroom_config AS config', 'class.id', '=', 'config.center_lhp_id')
            ->where('class.id', $classId)
            ->whereNull('class.deleted_at')
            ->first([
                'class.id',
                'class.ten_lop',
                'class.ma_lop',
                'class.class_name_mode',
                'class.program_id',
                'class.programs_json',
                'class.khoa_hoc_id',
                'class.id_hocphan',
                'class.doanh_nghiep_id',
                'class.id_gv',
                'class.gv_chinh_json',
                'class.id_gv2',
                'class.gv_phu_json',
                'class.ngay_bat_dau',
                'class.ngay_ket_thuc',
                'class.lich_hoc',
                'class.phong',
                'class.so_luong_toi_da',
                'class.so_sv_toi_thieu',
                'class.so_gv_toi_thieu',
                'class.so_gv_toi_da',
                'class.center_config_baonghi_id',
                'class.so_buoi_hv_nghi_toi_da',
                'class.so_buoi_gv_nghi_toi_da',
                'class.trang_thai',
                'class.visibility',
                'class.participant_visibility',
                'class.ghi_chu',
                'class.mo_ta',
                'class.loai_hinh_hoc',
                'class.cau_hinh_truc_tuyen',
                'class.cau_hinh_truc_tiep',
                'class.cau_hinh_video',
                'class.thumbnail',
                'course.ten AS ten_khoa_hoc',
                'teacher.email AS teacher_email',
                'teacher.avatar_url AS teacher_avatar_url',
                'config.room_type',
                DB::raw(
                    "TRIM(CONCAT(IFNULL(teacher.chucdanh,''),' ',IFNULL(teacher.hodem,''),' ',IFNULL(teacher.ten,''))) AS ten_gv"
                ),
            ]);
    }

    /**
     * Get the company assigned to a class.
     */
    public function getClassCompany(int $classId): ?stdClass
    {
        return DB::table('table_center_lophocphan AS class')
            ->join('table_center_doanh_nghiep AS company', 'class.doanh_nghiep_id', '=', 'company.id')
            ->where('class.id', $classId)
            ->whereNull('class.deleted_at')
            ->first([
                'company.id',
                'company.ten',
                'company.ma_dn',
                'company.linh_vuc',
                'company.dia_chi',
                'company.nguoi_lien_he',
                'company.email',
                'company.sdt',
                'company.mo_ta',
            ]);
    }

    /**
     * Get curriculum session definitions for programs.
     *
     * @param array $programIds
     *
     * @return Collection
     */
    public function getProgramSessionDefinitions(array $programIds): Collection
    {
        if (empty($programIds)) {
            return collect();
        }

        return DB::table('table_center_program_hocphan AS program_subject')
            ->join(
                'table_center_monhoc AS subject',
                'program_subject.id_hocphan',
                '=',
                'subject.id'
            )
            ->whereIn('program_subject.program_id', $programIds)
            ->get([
                'program_subject.program_id',
                'program_subject.id_hocphan',
                'subject.ten_monhoc',
                DB::raw(
                    'COALESCE(program_subject.sessions_json, subject.sessions_json) AS sessions_json'
                ),
            ]);
    }

    /**
     * Get effective subject content for class curriculum fallback.
     *
     * @param array $programIds
     *
     * @return Collection
     */
    public function getProgramFallbackSubjects(array $programIds): Collection
    {
        return DB::table('table_center_program_hocphan AS ph')
            ->join('table_center_monhoc AS m', 'ph.id_hocphan', '=', 'm.id')
            ->whereIn('ph.program_id', $programIds)
            ->orderBy('ph.program_id')
            ->orderBy('ph.thu_tu')
            ->get([
                'ph.program_id',
                'ph.id_hocphan',
                'm.ten_monhoc',
                DB::raw('COALESCE(ph.giao_trinh_files, m.giao_trinh_files) AS giao_trinh_files'),
                DB::raw('COALESCE(ph.sessions_json, m.sessions_json) AS sessions_json'),
            ])
            ->groupBy('program_id');
    }

    /**
     * Get public downloadable materials for programs.
     *
     * @param array $programIds
     *
     * @return Collection
     */
    public function getPublicMaterialsForPrograms(array $programIds): Collection
    {
        $programIds = array_values(array_unique(array_filter(array_map('intval', $programIds))));

        if (empty($programIds)) {
            return collect();
        }

        return DB::table('table_center_tailieu')
            ->whereIn('program_id', $programIds)
            ->where('is_public', 1)
            ->whereIn('loai', self::PUBLIC_PROGRAM_MATERIAL_TYPES)
            ->whereNotNull('file_path')
            ->where('file_path', '!=', '')
            ->orderBy('program_id')
            ->orderBy('ten')
            ->get([
                'id',
                'ten',
                'mo_ta',
                'loai',
                'file_path',
                'file_name',
                'file_size',
                'program_id',
            ]);
    }

    /**
     * Get center exam durations by identifiers.
     *
     * @param array $examIds
     *
     * @return array
     */
    public function getCenterExamDurations(array $examIds): array
    {
        if (empty($examIds)) {
            return [];
        }

        return DB::table('table_center_exam')
            ->whereIn('id', $examIds)
            ->pluck('duration_minutes', 'id')
            ->map(fn ($duration): int => (int)$duration)
            ->toArray();
    }

    /**
     * Get legacy exam durations by identifiers.
     *
     * @param array $examIds
     *
     * @return array
     */
    public function getLegacyExamDurations(array $examIds): array
    {
        if (empty($examIds)) {
            return [];
        }

        return DB::table('table_center_de_thi')
            ->whereIn('id', $examIds)
            ->pluck('thoi_gian_phut', 'id')
            ->map(fn ($duration): int => (int)$duration)
            ->toArray();
    }

    /**
     * Get teacher leave requests for a class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getTeacherLeaves(int $classId): Collection
    {
        return DB::table('table_center_gv_baonghi AS leave_request')
            ->join('table_giangvien AS teacher', 'leave_request.gv_id', '=', 'teacher.id')
            ->where('leave_request.center_lhp_id', $classId)
            ->where('leave_request.huy', false)
            ->orderByDesc('leave_request.ngay_nghi')
            ->get([
                'leave_request.ngay_nghi',
                'leave_request.so_tiet_nghi',
                'leave_request.ly_do',
                'leave_request.trang_thai',
                DB::raw("CONCAT(teacher.hodem, ' ', teacher.ten) AS ho_ten_gv"),
            ]);
    }

    /**
     * Get active lecture library items.
     *
     * @return Collection
     */
    public function getActiveLectureLibrary(): Collection
    {
        return DB::table('table_center_baigiang')
            ->where('is_active', true)
            ->orderBy('ten')
            ->get(['id', 'ten', 'loai', 'url', 'file_path', 'file_name']);
    }

    /**
     * Get material library items.
     *
     * @return Collection
     */
    public function getMaterialLibrary(): Collection
    {
        return DB::table('table_center_tailieu')
            ->orderBy('ten')
            ->get([
                'id',
                'ten',
                'loai',
                DB::raw("CASE WHEN loai IN ('flashcard', 'dialogue', 'vocabulary') THEN payload ELSE NULL END AS payload"),
                'file_path',
                'file_name',
            ]);
    }

    /**
     * Find the program assignment context for a class.
     *
     * @param int $classId
     *
     * @return object|null
     */
    public function findClassProgramContext(int $classId): ?object
    {
        return DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->first([
                'id',
                'khoa_hoc_id',
                'program_id',
                'programs_json',
                'curriculum_override_json',
                'ngay_bat_dau',
                'ngay_ket_thuc',
                'cau_hinh_truc_tuyen',
                'cau_hinh_video',
            ]);
    }

    /**
     * Get the effective curriculum snapshot for a class.
     *
     * @param int $classId
     *
     * @return array|null
     */
    public function getClassCurriculumSnapshot(int $classId): ?array
    {
        $class = $this->findClassProgramContext($classId);

        if (!$class) {
            return null;
        }

        return $this->decodeClassCurriculumOverride($class->curriculum_override_json)
            ?? $this->buildClassCurriculumSnapshot($class);
    }

    /**
     * Get persisted curriculum overrides keyed by class identifier.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getClassCurriculumOverrides(array $classIds): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        return DB::table('table_center_lophocphan')
            ->whereIn('id', $classIds)
            ->whereNotNull('curriculum_override_json')
            ->get(['id', 'curriculum_override_json'])
            ->mapWithKeys(function (object $class): array {
                $snapshot = $this->decodeClassCurriculumOverride($class->curriculum_override_json);

                return null === $snapshot ? [] : [(int)$class->id => $snapshot];
            });
    }

    /**
     * Mutate a class curriculum snapshot while locking the class row.
     *
     * @param int $classId
     * @param Closure $mutator
     *
     * @return array|null
     */
    public function mutateClassCurriculumSnapshot(int $classId, Closure $mutator): ?array
    {
        return DB::transaction(function () use ($classId, $mutator): ?array {
            $class = DB::table('table_center_lophocphan')
                ->where('id', $classId)
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->first([
                    'id',
                    'khoa_hoc_id',
                    'program_id',
                    'programs_json',
                    'curriculum_override_json',
                ]);

            if (!$class) {
                return null;
            }

            $snapshot = $this->decodeClassCurriculumOverride($class->curriculum_override_json)
                ?? $this->buildClassCurriculumSnapshot($class);
            $snapshot = $mutator($snapshot);

            DB::table('table_center_lophocphan')
                ->where('id', $classId)
                ->update([
                    'curriculum_override_json' => json_encode($snapshot, JSON_UNESCAPED_UNICODE),
                    'updated_at' => now(),
                ]);

            return $snapshot;
        });
    }

    /**
     * Lock and find a content item in a class curriculum snapshot.
     *
     * @param int $classId
     * @param int $programId
     * @param int $subjectId
     * @param int $lessonIndex
     * @param int $itemIndex
     *
     * @return array|null
     */
    public function findClassCurriculumContentForUpdate(
        int $classId,
        int $programId,
        int $subjectId,
        int $lessonIndex,
        int $itemIndex
    ): ?array {
        $class = DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->whereNull('deleted_at')
            ->lockForUpdate()
            ->first([
                'id',
                'khoa_hoc_id',
                'program_id',
                'programs_json',
                'curriculum_override_json',
            ]);

        if (!$class) {
            return null;
        }

        $snapshot = $this->decodeClassCurriculumOverride($class->curriculum_override_json)
            ?? $this->buildClassCurriculumSnapshot($class);
        $subjectIndex = collect($snapshot['subjects'] ?? [])->search(
            fn (array $subject): bool => (int)($subject['program_id'] ?? 0) === $programId
                && (int)($subject['subject_id'] ?? 0) === $subjectId
        );

        if (false === $subjectIndex) {
            return null;
        }

        $item = $snapshot['subjects'][$subjectIndex]['sessions'][$lessonIndex]['comps'][$itemIndex] ?? null;

        if (!is_array($item)) {
            return null;
        }

        return [
            'class_id' => $classId,
            'snapshot' => $snapshot,
            'subject_index' => (int)$subjectIndex,
            'lesson_index' => $lessonIndex,
            'item_index' => $itemIndex,
            'item' => $item,
        ];
    }

    /**
     * Load the live lesson sessions of every subject in the given programs.
     *
     * @param array $programIds
     *
     * @return array
     */
    public function getProgramSubjectSessions(array $programIds): array
    {
        if (empty($programIds)) {
            return [];
        }

        return DB::table('table_center_program_hocphan AS program_subject')
            ->join('table_center_monhoc AS subject', 'program_subject.id_hocphan', '=', 'subject.id')
            ->whereIn('program_subject.program_id', $programIds)
            ->orderBy('program_subject.program_id')
            ->orderBy('program_subject.thu_tu')
            ->orderBy('program_subject.id')
            ->get([
                'program_subject.program_id',
                'program_subject.id_hocphan AS subject_id',
                'program_subject.thu_tu AS sort_order',
                DB::raw('COALESCE(program_subject.giao_trinh_files, subject.giao_trinh_files) AS giao_trinh_files'),
                DB::raw(
                    'COALESCE(program_subject.sessions_json, subject.sessions_json) AS sessions_json'
                ),
            ])
            ->map(function (object $subject): array {
                $sessions = json_decode((string)$subject->sessions_json, true);
                $files = array_values(array_unique(array_filter(array_map(
                    'trim',
                    explode(',', (string)$subject->giao_trinh_files)
                ))));

                return [
                    'program_id' => (int)$subject->program_id,
                    'subject_id' => (int)$subject->subject_id,
                    'sort_order' => (int)$subject->sort_order,
                    'sessions' => is_array($sessions) ? $sessions : [],
                    'giao_trinh_files' => $files,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Get ids of classes whose own curriculum copy includes a program.
     *
     * @param int $programId
     *
     * @return array
     */
    public function getClassIdsWithCurriculumOverrideForProgram(int $programId): array
    {
        return DB::table('table_center_lophocphan')
            ->whereNull('deleted_at')
            ->whereNotNull('curriculum_override_json')
            ->get(['id', 'curriculum_override_json'])
            ->filter(function (object $class) use ($programId): bool {
                $snapshot = $this->decodeClassCurriculumOverride($class->curriculum_override_json);

                return $snapshot && in_array($programId, array_map('intval', $snapshot['program_ids']), true);
            })
            ->pluck('id')
            ->map(fn ($id): int => (int)$id)
            ->values()
            ->all();
    }

    /**
     * Index program subject sessions by "programId-subjectId".
     *
     * @param array $subjects
     *
     * @return array
     */
    public function buildProgramBase(array $subjects): array
    {
        $base = [];

        foreach ($subjects as $subject) {
            $base[(int)$subject['program_id'] . '-' . (int)$subject['subject_id']] = $subject['sessions'] ?? [];
        }

        return $base;
    }

    /**
     * Attach a class-owned content copy to a locked curriculum snapshot.
     *
     * @param array $target
     * @param int $sourceId
     * @param int $snapshotId
     * @param string $name
     *
     * @return void
     */
    public function attachClassCurriculumContent(array $target, int $sourceId, int $snapshotId, string $name): void
    {
        $snapshot = $target['snapshot'];
        $item = &$snapshot['subjects'][$target['subject_index']]['sessions'][$target['lesson_index']]['comps'][$target['item_index']];
        $item['sourceId'] = $snapshotId;
        $item['snapshot_source_id'] = $sourceId;
        $item['name'] = $name;
        $item['class_copy'] = true;
        unset($item['program_copy']);

        DB::table('table_center_lophocphan')
            ->where('id', $target['class_id'])
            ->update([
                'curriculum_override_json' => json_encode($snapshot, JSON_UNESCAPED_UNICODE),
                'updated_at' => now(),
            ]);
    }

    /**
     * Keep a lecture reference or copy it when its resource changes in one class.
     *
     * @param int $sourceId
     * @param int $classId
     * @param string $type
     * @param string $name
     * @param string $url
     * @param string $description
     * @param bool $preserveStorage
     * @param string|null $createdBy
     *
     * @return int|null
     */
    public function resolveEditedLectureForClass(
        int $sourceId,
        int $classId,
        string $type,
        string $name,
        string $url,
        string $description,
        bool $preserveStorage,
        ?string $createdBy
    ): ?int {
        $source = DB::table('table_center_baigiang')->where('id', $sourceId)->first();

        if (!$source || $source->loai !== $type || (null !== $source->center_lhp_id && (int)$source->center_lhp_id !== $classId)) {
            return null;
        }

        if ($preserveStorage || $url === (string)$source->url || $url === (string)$source->file_path) {
            return $sourceId;
        }

        $data = (array)$source;
        unset($data['id']);
        $data['ten'] = $name;
        $data['mo_ta'] = $description;
        $data['url'] = $url;
        $data['duration_seconds'] = 0;

        if ('video' === $type) {
            $data['is_active'] = 0;
        }

        if (array_key_exists('program_id', $data)) {
            $data['program_id'] = null;
        }
        $data['monhoc_id'] = null;
        $data['center_lhp_id'] = $classId;
        $data['view_count'] = 0;

        if (array_key_exists('attach_count', $data)) {
            $data['attach_count'] = 0;
        }

        $data['created_by'] = $createdBy;
        $data['created_at'] = now();
        $data['updated_at'] = now();

        $data['file_path'] = null;
        $data['file_name'] = null;
        $data['storage_type'] = 'url';

        foreach (['r2_key', 'payload', 'thumbnail', 'scorm_version', 'scorm_package_url', 'scorm_entry_point', 'scorm_manifest_data', 'hls_master_path', 'hls_key_id', 'hls_error', 'hls_started_at', 'hls_completed_at'] as $column) {
            if (array_key_exists($column, $data)) {
                $data[$column] = null;
            }
        }

        if (array_key_exists('hls_status', $data)) {
            $data['hls_status'] = null;
        }

        return (int)DB::table('table_center_baigiang')->insertGetId($data);
    }

    /**
     * Get programs used by a curriculum snapshot.
     *
     * @param array $programIds
     *
     * @return Collection
     */
    public function getCurriculumPrograms(array $programIds): Collection
    {
        if (empty($programIds)) {
            return collect();
        }

        return DB::table('table_center_program')
            ->whereIn('id', $programIds)
            ->get(['id', 'ten', 'thumbnail', 'video_intro_url'])
            ->keyBy('id');
    }

    /**
     * Get subjects used by a curriculum snapshot.
     *
     * @param array $subjectIds
     *
     * @return Collection
     */
    public function getCurriculumSubjects(array $subjectIds): Collection
    {
        if (empty($subjectIds)) {
            return collect();
        }

        return DB::table('table_center_monhoc')
            ->whereIn('id', $subjectIds)
            ->get(['id', 'ma_monhoc', 'ten_monhoc', 'sessions_json', 'giao_trinh_files'])
            ->keyBy('id');
    }

    /**
     * Get exams used by a curriculum snapshot.
     *
     * @param array $examIds
     *
     * @return Collection
     */
    public function getCurriculumExams(array $examIds): Collection
    {
        if (empty($examIds)) {
            return collect();
        }

        return DB::table('table_center_exam')
            ->whereIn('id', $examIds)
            ->get(['id', 'title', 'duration_minutes'])
            ->keyBy('id');
    }

    /**
     * Get surveys used by a curriculum snapshot.
     *
     * @param array $surveyIds
     *
     * @return Collection
     */
    public function getCurriculumSurveys(array $surveyIds): Collection
    {
        if (empty($surveyIds)) {
            return collect();
        }

        return DB::table('khaosat_mau')
            ->whereIn('id', $surveyIds)
            ->get(['id', 'tenmau'])
            ->keyBy('id');
    }

    /**
     * Get active legacy exam library items.
     *
     * @return Collection
     */
    public function getActiveLegacyExamLibrary(): Collection
    {
        return DB::table('table_center_de_thi')
            ->where('is_active', true)
            ->orderBy('ten')
            ->get(['id', 'ten', 'thoi_gian_phut']);
    }

    /**
     * Get published center exam library items.
     *
     * @return Collection
     */
    public function getPublishedCenterExamLibrary(): Collection
    {
        return DB::table('table_center_exam')
            ->where('status', 'published')
            ->orderBy('title')
            ->get([
                'id',
                'title AS ten',
                'description',
                'duration_minutes',
                'status',
                'exam_kind',
                'total_score',
                'pass_score',
                'max_attempts',
                'center_lhp_id',
            ]);
    }

    /**
     * Get homework library items.
     *
     * @return Collection
     */
    public function getHomeworkLibrary(): Collection
    {
        return DB::table('table_center_bai_tap')
            ->where('is_program_snapshot', false)
            ->orderBy('ten')
            ->get(['id', 'ten', 'file_path', 'file_name', 'trang_thai']);
    }

    /**
     * Get all subjects for the "attach subject to program" select.
     *
     * @return Collection
     */
    public function getAllSubjects(): Collection
    {
        return DB::table('table_center_monhoc')
            ->orderBy('ten_monhoc')
            ->get(['id', 'ma_monhoc AS mahocphan', 'ten_monhoc AS tenhocphan', 'sessions_json', 'giao_trinh_files']);
    }

    /**
     * Get active survey templates for the "attach survey to program" select.
     *
     * @return Collection
     */
    public function getActiveSurveyTemplates(): Collection
    {
        return DB::table('khaosat_mau')
            ->where('trangthai', 1)
            ->orderBy('tenmau')
            ->get(['id', 'tenmau', 'trangthai']);
    }

    /**
     * Get paginated classes for management.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function paginateForManagement(array $filters, int $perPage): LengthAwarePaginator
    {
        $query = $this->buildManagementQuery($filters);
        $this->applyManagementSort($query, (string)($filters['sort'] ?? ''));

        $classes = $query
            ->paginate($perPage)
            ->withQueryString();
        $this->attachManagementStats($classes->getCollection());

        return $classes;
    }

    /**
     * Get class lifecycle totals for management.
     *
     * @param array $filters
     *
     * @return array
     */
    public function getManagementStats(array $filters): array
    {
        $results = $this->buildManagementBaseQuery($filters)
            ->select('clhp.trang_thai')
            ->selectRaw('COUNT(*) AS total')
            ->groupBy('clhp.trang_thai')
            ->get();
        $stats = array_fill_keys(CenterClassLifecycleConstants::ALLOWED_STATUSES, 0);
        $stats['total'] = 0;

        foreach ($results as $result) {
            $count = (int)$result->total;
            $stats['total'] += $count;

            if (array_key_exists($result->trang_thai, $stats)) {
                $stats[$result->trang_thai] = $count;
            }
        }

        return $stats;
    }

    /**
     * Get legacy class list results.
     *
     * @param array $filters
     *
     * @return Collection
     */
    public function getLegacyList(array $filters): Collection
    {
        return $this->buildLegacyListQuery($filters)
            ->orderByDesc('clhp.id')
            ->get();
    }

    /**
     * Get paginated legacy class list results.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function paginateLegacyList(array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->buildLegacyListQuery($filters)
            ->orderByDesc('clhp.id')
            ->paginate($perPage);
    }

    /**
     * Get active students for given class IDs.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getStudentsByClassIds(array $classIds): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_sinhvien AS student', 'student.masv', '=', 'enrollment.masv')
            ->whereIn('enrollment.center_lhp_id', $classIds)
            ->where('enrollment.trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->orderBy('enrollment.center_lhp_id')
            ->orderBy('enrollment.masv')
            ->get([
                'enrollment.center_lhp_id',
                'student.masv',
                'student.hodem',
                'student.ten',
            ]);
    }

    /**
     * Get the active student assigned to each single-student class.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getSingleStudentsByClassIds(array $classIds): Collection
    {
        return $this->getStudentsByClassIds($classIds);
    }

    /**
     * Find an active class by identifier.
     *
     * @param int $classId
     *
     * @return stdClass|null
     */
    public function findActiveById(int $classId): ?stdClass
    {
        return DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->whereNull('deleted_at')
            ->first();
    }

    /**
     * Lock and find an active class.
     *
     * @param int $classId
     *
     * @return stdClass|null
     */
    public function findActiveForUpdate(int $classId): ?stdClass
    {
        return DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->whereNull('deleted_at')
            ->lockForUpdate()
            ->first();
    }

    /**
     * Lock class enrollment settings.
     *
     * @param int $classId
     *
     * @return stdClass|null
     */
    public function findEnrollmentSettingsForUpdate(int $classId): ?stdClass
    {
        return DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->whereNull('deleted_at')
            ->lockForUpdate()
            ->first(['id', 'so_luong_toi_da', 'trang_thai', 'ngay_bat_dau', 'ngay_ket_thuc']);
    }

    /**
     * Get program filter options.
     *
     * @return Collection
     */
    public function getProgramOptions(): Collection
    {
        return DB::table('table_center_program')
            ->whereNull('deleted_at')
            ->orderBy('ten')
            ->get(['id', 'ten']);
    }

    /**
     * Get selectable courses ordered from newest to oldest.
     *
     * @param int|null $includeCourseId
     *
     * @return Collection
     */
    public function getCourseOptions(?int $includeCourseId = null): Collection
    {
        $today = Carbon::today()->toDateString();

        return DB::table('table_center_khoa_hoc')
            ->whereNull('deleted_at')
            ->where(function ($q) use ($today, $includeCourseId) {
                $q->whereNull('ngay_ket_thuc')
                    ->orWhere('ngay_ket_thuc', '>=', $today);

                if (null !== $includeCourseId && $includeCourseId > 0) {
                    $q->orWhere('id', $includeCourseId);
                }
            })
            ->where(function ($q) use ($includeCourseId) {
                $q->whereNotIn('trang_thai', ['da_ket_thuc', 'completed', 'cancelled', 'da_huy']);

                if (null !== $includeCourseId && $includeCourseId > 0) {
                    $q->orWhere('id', $includeCourseId);
                }
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get(['id', 'ten', 'program_id', 'ngay_bat_dau', 'ngay_ket_thuc'])
            ->map(function (stdClass $item) {
                $item->ngay_bat_dau_fmt = !empty($item->ngay_bat_dau) ? Carbon::parse($item->ngay_bat_dau)->format('d/m/Y') : '';
                $item->ngay_ket_thuc_fmt = !empty($item->ngay_ket_thuc) ? Carbon::parse($item->ngay_ket_thuc)->format('d/m/Y') : '';
                $item->ngay_bat_dau_iso = !empty($item->ngay_bat_dau) ? Carbon::parse($item->ngay_bat_dau)->format('Y-m-d') : '';
                $item->ngay_ket_thuc_iso = !empty($item->ngay_ket_thuc) ? Carbon::parse($item->ngay_ket_thuc)->format('Y-m-d') : '';

                return $item;
            });
    }

    /**
     * Get an active course name.
     *
     * @param int $courseId
     *
     * @return string|null
     */
    public function getCourseName(int $courseId): ?string
    {
        return DB::table('table_center_khoa_hoc')
            ->where('id', $courseId)
            ->whereNull('deleted_at')
            ->value('ten');
    }

    /**
     * Get teacher filter options.
     *
     * @return Collection
     */
    public function getTeacherOptions(): Collection
    {
        return DB::table('table_giangvien')
            ->where('is_center', 1)
            ->orderBy('ten')
            ->get(['id', 'ma_gv', 'chucdanh', 'hodem', 'ten', 'email']);
    }

    /**
     * Get subject options.
     *
     * @return Collection
     */
    public function getSubjectOptions(): Collection
    {
        return DB::table('table_center_monhoc')
            ->orderBy('ten_monhoc')
            ->get(['id', 'ma_monhoc', 'ten_monhoc']);
    }

    /**
     * Get selectable company options.
     *
     * @param int|null $selectedCompanyId
     *
     * @return Collection
     */
    public function getCompanyOptions(?int $selectedCompanyId = null): Collection
    {
        return DB::table('table_center_doanh_nghiep')
            ->where(function (Builder $query) use ($selectedCompanyId): void {
                $query->where('is_active', true);

                if (null !== $selectedCompanyId) {
                    $query->orWhere('id', $selectedCompanyId);
                }
            })
            ->orderBy('ten')
            ->get(['id', 'ten', 'ma_dn', 'is_active']);
    }

    /**
     * Get program identifiers configured for a course.
     *
     * @param int $courseId
     *
     * @return array
     */
    public function getCourseProgramIds(int $courseId): array
    {
        $programData = DB::table('table_center_khoa_hoc')
            ->where('id', $courseId)
            ->whereNull('deleted_at')
            ->value('program_id');

        if (empty($programData)) {
            return [];
        }

        $decodedPrograms = json_decode((string)$programData, true);
        $programs = is_array($decodedPrograms) ? $decodedPrograms : [$programData];

        return collect($programs)
            ->map(fn (mixed $program): int => (int)(is_array($program) ? ($program['id'] ?? 0) : $program))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Check whether a company can be selected for a class.
     *
     * @param int $companyId
     * @param int|null $currentCompanyId
     *
     * @return bool
     */
    public function companyCanBeSelected(int $companyId, ?int $currentCompanyId = null): bool
    {
        return DB::table('table_center_doanh_nghiep')
            ->where('id', $companyId)
            ->where(function (Builder $query) use ($currentCompanyId): void {
                $query->where('is_active', true);

                if (null !== $currentCompanyId) {
                    $query->orWhere('id', $currentCompanyId);
                }
            })
            ->exists();
    }

    /**
     * Get the company assigned to a class.
     *
     * @param int $classId
     *
     * @return int|null
     */
    public function getClassCompanyId(int $classId): ?int
    {
        $companyId = DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->whereNull('deleted_at')
            ->value('doanh_nghiep_id');

        return null !== $companyId ? (int)$companyId : null;
    }

    /**
     * Update a class lifecycle status conditionally.
     *
     * @param int $classId
     * @param array $currentStatuses
     * @param string $newStatus
     *
     * @return bool
     */
    public function updateLifecycleStatus(
        int $classId,
        array $currentStatuses,
        string $newStatus
    ): bool {
        return DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->whereNull('deleted_at')
            ->whereIn('trang_thai', $currentStatuses)
            ->update([
                'trang_thai' => $newStatus,
                'updated_at' => now(),
            ]) > 0;
    }

    /**
     * Synchronize class lifecycle statuses from session schedules.
     *
     * @param Carbon $timestamp
     *
     * @return void
     */
    public function synchronizeLifecycleStatuses(Carbon $timestamp): void
    {
        $now = $timestamp->format('Y-m-d H:i:s');

        DB::table('table_center_lophocphan')
            ->whereNull('deleted_at')
            ->where('trang_thai', CenterClassLifecycleConstants::STATUS_LOCKED)
            ->whereDate('ngay_ket_thuc', '>=', $timestamp->toDateString())
            ->whereDate('ngay_bat_dau', '<=', $timestamp->toDateString())
            ->update([
                'trang_thai' => CenterClassLifecycleConstants::STATUS_ACTIVE,
                'updated_at' => $timestamp,
            ]);

        DB::table('table_center_lophocphan')
            ->whereNull('deleted_at')
            ->where('trang_thai', CenterClassLifecycleConstants::STATUS_LOCKED)
            ->whereDate('ngay_ket_thuc', '>=', $timestamp->toDateString())
            ->whereDate('ngay_bat_dau', '>', $timestamp->toDateString())
            ->update([
                'trang_thai' => CenterClassLifecycleConstants::STATUS_DRAFT,
                'updated_at' => $timestamp,
            ]);

        $this->buildLifecycleSyncQuery()
            ->where(function (Builder $query) use ($now): void {
                $query->whereExists(function (Builder $sessionQuery) use ($now): void {
                    $this->applyActiveOnlineSessionConditions($sessionQuery, $now);
                })->orWhereExists(function (Builder $sessionQuery) use ($now): void {
                    $this->applyActiveOfflineSessionConditions($sessionQuery, $now);
                });
            })
            ->update([
                'trang_thai' => CenterClassLifecycleConstants::STATUS_ACTIVE,
                'updated_at' => $timestamp,
            ]);

        $this->buildLifecycleSyncQuery()
            ->whereDate('ngay_ket_thuc', '<', $timestamp->toDateString())
            ->where(function (Builder $query): void {
                $query->whereExists(function (Builder $sessionQuery): void {
                    $this->applyRelevantOnlineSessionConditions($sessionQuery);
                })->orWhereExists(function (Builder $sessionQuery): void {
                    $this->applyRelevantOfflineSessionConditions($sessionQuery);
                });
            })
            ->whereNotExists(function (Builder $sessionQuery) use ($now): void {
                $this->applyOpenOnlineSessionConditions($sessionQuery, $now);
            })
            ->whereNotExists(function (Builder $sessionQuery) use ($now): void {
                $this->applyOpenOfflineSessionConditions($sessionQuery, $now);
            })
            ->update([
                'trang_thai' => CenterClassLifecycleConstants::STATUS_LOCKED,
                'updated_at' => $timestamp,
            ]);
    }

    /**
     * Soft delete a class conditionally.
     *
     * @param int $classId
     *
     * @return bool
     */
    public function softDeleteActive(int $classId): bool
    {
        return DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->whereNull('deleted_at')
            ->update([
                'deleted_at' => now(),
                'updated_at' => now(),
            ]) > 0;
    }

    /**
     * Run class persistence in a transaction.
     *
     * @param Closure $callback
     *
     * @return mixed
     */
    public function transaction(Closure $callback): mixed
    {
        return DB::transaction($callback);
    }

    /**
     * Get teachers by identifiers.
     *
     * @param array $teacherIds
     *
     * @return Collection
     */
    public function getTeachersByIds(array $teacherIds): Collection
    {
        if (empty($teacherIds)) {
            return collect();
        }

        return DB::table('table_giangvien')
            ->whereIn('id', $teacherIds)
            ->select('id', 'ma_gv', 'chucdanh', 'hodem', 'ten', 'email')
            ->get()
            ->keyBy('id');
    }

    /**
     * Get standalone exams assigned to programs.
     *
     * @param array $programIds
     *
     * @return Collection
     */
    public function getProgramExams(array $programIds): Collection
    {
        if (empty($programIds)) {
            return collect();
        }

        return DB::table('table_center_program_exam AS program_exam')
            ->join(
                'table_center_exam AS exam',
                'program_exam.exam_id',
                '=',
                'exam.id'
            )
            ->whereIn('program_exam.program_id', $programIds)
            ->get([
                'exam.title',
                'exam.duration_minutes',
            ]);
    }

    /**
     * Get student enrolled classes for a specific course.
     *
     * @param array<int, int> $enrolledClassIds
     * @param int $courseId
     *
     * @return Collection<int, stdClass>
     */
    public function getStudentCourseClasses(array $enrolledClassIds, int $courseId): Collection
    {
        if (empty($enrolledClassIds)) {
            return collect();
        }

        $totalSessionCountSql = $this->getSessionCountSubquerySql('c.id');
        $pastSessionCountSql = $this->getSessionCountSubquerySql('c.id', true);

        return DB::table('table_center_lophocphan AS c')
            ->leftJoin('table_center_program AS p', 'c.program_id', '=', 'p.id')
            ->whereIn('c.id', $enrolledClassIds)
            ->where('c.khoa_hoc_id', $courseId)
            ->whereNull('c.deleted_at')
            ->select(
                'c.id',
                'c.ten_lop',
                'c.trang_thai',
                'c.ngay_bat_dau',
                'c.ngay_ket_thuc',
                'c.so_luong_toi_da',
                'p.ten AS ten_chuong_trinh',
                DB::raw('(SELECT COUNT(*) FROM table_center_lesson_contents WHERE center_lhp_id=c.id) AS lesson_count'),
                DB::raw("{$totalSessionCountSql} AS total_sessions"),
                DB::raw("{$pastSessionCountSql} AS past_sessions")
            )
            ->orderBy('p.ten')
            ->orderBy('c.id')
            ->get();
    }

    /**
     * Get course classes with teacher and session stats.
     *
     * @param int $courseId
     * @param array<int, string> $activeStatuses
     *
     * @return Collection<int, stdClass>
     */
    public function getCourseClassesWithStats(int $courseId, array $activeStatuses): Collection
    {
        $sessionCountSql = $this->getSessionCountSubquerySql('c.id');
        $nextSessionSql = $this->getNextSessionSubquerySql('c.id');
        $isLiveNowSql = $this->getIsLiveNowSubquerySql('c.id');

        return DB::table('table_center_lophocphan AS c')
            ->leftJoin('table_center_program AS p', 'c.program_id', '=', 'p.id')
            ->leftJoin('table_giangvien AS gv', 'c.id_gv', '=', 'gv.id')
            ->leftJoin('table_center_doanh_nghiep AS company', 'c.doanh_nghiep_id', '=', 'company.id')
            ->where('c.khoa_hoc_id', $courseId)
            ->whereNull('c.deleted_at')
            ->whereIn('c.trang_thai', $activeStatuses)
            ->where(fn (Builder $query) => $query->whereNull('c.participant_visibility')
                ->orWhere('c.participant_visibility', CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC))
            ->select(
                'c.id',
                'c.ten_lop',
                'c.program_id',
                'c.ngay_bat_dau',
                'c.ngay_ket_thuc',
                'c.thumbnail',
                'p.ten AS ten_chuong_trinh',
                'company.ten AS ten_doanh_nghiep',
                'gv.email AS teacher_email',
                DB::raw("TRIM(CONCAT(IFNULL(gv.chucdanh,''),' ',IFNULL(gv.hodem,''),' ',IFNULL(gv.ten,''))) AS ten_gv"),
                DB::raw('(SELECT COUNT(*) FROM table_center_lesson_contents WHERE center_lhp_id=c.id) AS lesson_count'),
                DB::raw("{$sessionCountSql} AS session_count"),
                DB::raw('(SELECT COUNT(*) FROM table_center_sv_lophocphan WHERE center_lhp_id=c.id AND trang_thai=0) AS sv_count'),
                DB::raw("{$nextSessionSql} AS next_session_time"),
                DB::raw("{$isLiveNowSql} AS is_live_now")
            )
            ->orderBy('p.ten')
            ->orderBy('c.id')
            ->get();
    }

    /**
     * Get student enrolled class details with program and course information.
     *
     * @param array<int, int> $enrolledIds
     * @param array<int, string> $activeStatuses
     *
     * @return Collection<int, stdClass>
     */
    public function getStudentEnrolledClassDetails(array $enrolledIds, array $activeStatuses): Collection
    {
        if (empty($enrolledIds)) {
            return collect();
        }

        $sessionCountSql = $this->getSessionCountSubquerySql('c.id');

        return DB::table('table_center_lophocphan AS c')
            ->leftJoin('table_center_program AS p', 'c.program_id', '=', 'p.id')
            ->leftJoin('table_center_khoa_hoc AS kh', 'c.khoa_hoc_id', '=', 'kh.id')
            ->leftJoin('table_hocphan AS hp', 'c.id_hocphan', '=', 'hp.id')
            ->leftJoin('table_giangvien AS gv', 'c.id_gv', '=', 'gv.id')
            ->leftJoin('table_center_doanh_nghiep AS company', 'c.doanh_nghiep_id', '=', 'company.id')
            ->whereIn('c.id', $enrolledIds)
            ->whereNull('c.deleted_at')
            ->whereIn('c.trang_thai', $activeStatuses)
            ->where(function (Builder $query): void {
                $query->whereNull('c.participant_visibility')
                    ->orWhere(
                        'c.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->select(
                'c.id',
                'c.ten_lop',
                'c.ma_lop',
                'c.program_id',
                'c.khoa_hoc_id',
                'c.id_hocphan',
                'c.ngay_bat_dau',
                'c.ngay_ket_thuc',
                'c.thumbnail',
                'c.so_luong_toi_da',
                'c.trang_thai',
                'c.cau_hinh_truc_tuyen',
                'p.ten AS ten_chuong_trinh',
                'p.thumbnail AS program_thumbnail',
                'kh.ten AS ten_khoa_hoc',
                'kh.thumbnail AS course_thumbnail',
                'kh.id AS khoa_hoc_id_val',
                'kh.trang_thai AS kh_trang_thai',
                'kh.ngay_bat_dau AS kh_ngay_bat_dau',
                'kh.ngay_ket_thuc AS kh_ngay_ket_thuc',
                'hp.tenhocphan',
                'company.ten AS ten_doanh_nghiep',
                'company.ma_dn AS ma_doanh_nghiep',
                'company.linh_vuc AS linh_vuc_doanh_nghiep',
                DB::raw("TRIM(CONCAT(IFNULL(gv.chucdanh,''),' ',IFNULL(gv.hodem,''),' ',IFNULL(gv.ten,''))) AS ten_gv"),
                DB::raw('(SELECT COUNT(*) FROM table_center_lesson_contents WHERE center_lhp_id=c.id) AS lesson_count'),
                DB::raw("{$sessionCountSql} AS session_count"),
                DB::raw('(SELECT COUNT(*) FROM table_center_sv_lophocphan WHERE center_lhp_id=c.id AND trang_thai=0) AS sv_count')
            )
            ->orderByDesc('c.id')
            ->get();
    }

    /**
     * Get course date boundaries.
     *
     * @param int $courseId
     *
     * @return stdClass|null
     */
    public function getCourseDates(int $courseId): ?stdClass
    {
        return DB::table('table_center_khoa_hoc')
            ->where('id', $courseId)
            ->whereNull('deleted_at')
            ->first(['id', 'ten', 'ngay_bat_dau', 'ngay_ket_thuc']);
    }

    /**
     * Get class detail with statistics for teacher view.
     *
     * @param int $classId
     *
     * @return stdClass|null
     */
    public function getClassDetailWithStats(int $classId): ?stdClass
    {
        $sessionCountSql = $this->getSessionCountSubquerySql('c.id');

        return DB::table('table_center_lophocphan AS c')
            ->leftJoin('table_center_program AS p', 'c.program_id', '=', 'p.id')
            ->leftJoin('table_hocphan AS hp', 'c.id_hocphan', '=', 'hp.id')
            ->where('c.id', $classId)
            ->select(
                'c.id',
                'c.ten_lop',
                'c.trang_thai',
                'p.ten AS ten_chuong_trinh',
                'hp.tenhocphan',
                DB::raw('(SELECT COUNT(*) FROM table_center_sv_lophocphan WHERE center_lhp_id=c.id AND trang_thai=0) AS sv_count'),
                DB::raw("{$sessionCountSql} AS session_count"),
                DB::raw('(SELECT COUNT(*) FROM table_center_lesson_contents WHERE center_lhp_id=c.id) AS lesson_count')
            )
            ->first();
    }

    /**
     * Build the legacy class list query.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function buildLegacyListQuery(array $filters): Builder
    {
        return $this->buildManagementBaseQuery($filters)
            ->leftJoin('table_giangvien AS teacher', 'clhp.id_gv', '=', 'teacher.id')
            ->leftJoin('table_giangvien AS assistant', 'clhp.id_gv2', '=', 'assistant.id')
            ->select(
                'clhp.id',
                'clhp.ten_lop',
                'clhp.ma_lop',
                'clhp.program_id',
                'clhp.khoa_hoc_id',
                'clhp.id_hocphan',
                'clhp.id_gv',
                'clhp.gv_chinh_json',
                'clhp.id_gv2',
                'clhp.gv_phu_json',
                'clhp.ngay_bat_dau',
                'clhp.ngay_ket_thuc',
                'clhp.lich_hoc',
                'clhp.so_luong_toi_da',
                'clhp.trang_thai',
                'clhp.visibility',
                'clhp.participant_visibility',
                'kh.ten AS ten_khoa_hoc',
                'cp.ten AS ten_chuong_trinh',
                'mh.ten_monhoc',
                'mh.ma_monhoc',
                'mh.so_tin_chi AS soTC',
                DB::raw(
                    "CONCAT(teacher.chucdanh, ' ', teacher.hodem, ' ', teacher.ten) AS ten_gv"
                ),
                DB::raw(
                    "CONCAT(assistant.chucdanh, ' ', assistant.hodem, ' ', assistant.ten) AS ten_gv2"
                ),
                DB::raw(
                    '(SELECT COUNT(*) FROM table_center_sv_lophocphan '
                    . 'WHERE center_lhp_id = clhp.id AND trang_thai = 0) AS student_count'
                ),
                DB::raw(
                    '(SELECT COUNT(*) FROM table_center_buoihoc '
                    . 'WHERE center_lhp_id = clhp.id AND trang_thai = "completed") AS taught_sessions'
                ),
                DB::raw(
                    '(SELECT COUNT(*) FROM table_center_buoihoc '
                    . 'WHERE center_lhp_id = clhp.id) AS total_sessions'
                )
            );
    }

    /**
     * Build the class query eligible for lifecycle synchronization.
     *
     * @return Builder
     */
    private function buildLifecycleSyncQuery(): Builder
    {
        return DB::table('table_center_lophocphan')
            ->whereNull('deleted_at')
            ->whereIn('trang_thai', CenterClassLifecycleConstants::OPEN_STATUSES);
    }

    /**
     * Apply relevant online session conditions.
     *
     * @param Builder $query
     *
     * @return void
     */
    private function applyRelevantOnlineSessionConditions(Builder $query): void
    {
        $query->from('table_center_online_session AS online_session')
            ->selectRaw('1')
            ->whereColumn('online_session.center_lhp_id', 'table_center_lophocphan.id')
            ->where(function (Builder $statusQuery): void {
                $statusQuery->whereNull('online_session.trang_thai')
                    ->orWhereNotIn('online_session.trang_thai', [
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                        CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
                    ]);
            });
    }

    /**
     * Apply relevant offline session conditions.
     *
     * @param Builder $query
     *
     * @return void
     */
    private function applyRelevantOfflineSessionConditions(Builder $query): void
    {
        $query->from('table_center_lich_day AS offline_session')
            ->selectRaw('1')
            ->whereColumn('offline_session.center_lhp_id', 'table_center_lophocphan.id')
            ->where(function (Builder $statusQuery): void {
                $statusQuery->whereNull('offline_session.trang_thai')
                    ->orWhere('offline_session.trang_thai', '!=', CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED);
            });
    }

    /**
     * Apply open online session conditions.
     *
     * @param Builder $query
     * @param string $now
     *
     * @return void
     */
    private function applyOpenOnlineSessionConditions(Builder $query, string $now): void
    {
        $this->applyRelevantOnlineSessionConditions($query);

        $query->where(function (Builder $statusQuery): void {
            $statusQuery->whereNull('online_session.trang_thai')
                ->orWhereNotIn('online_session.trang_thai', CenterClassSessionConstants::CLOSED_SESSION_STATUSES);
        })
            ->whereRaw(
                "TIMESTAMP(online_session.ngay_hoc, COALESCE(online_session.gio_ket_thuc, '23:59:59')) >= ?",
                [$now]
            );
    }

    /**
     * Apply open offline session conditions.
     *
     * @param Builder $query
     * @param string $now
     *
     * @return void
     */
    private function applyOpenOfflineSessionConditions(Builder $query, string $now): void
    {
        $this->applyRelevantOfflineSessionConditions($query);

        $query->where(function (Builder $statusQuery): void {
            $statusQuery->whereNull('offline_session.trang_thai')
                ->orWhereNotIn('offline_session.trang_thai', CenterClassSessionConstants::CLOSED_SESSION_STATUSES);
        })
            ->whereRaw(
                "TIMESTAMP(offline_session.ngay, COALESCE(offline_session.gio_ket_thuc, '23:59:59')) >= ?",
                [$now]
            );
    }

    /**
     * Apply active online session conditions.
     *
     * @param Builder $query
     * @param string $now
     *
     * @return void
     */
    private function applyActiveOnlineSessionConditions(Builder $query, string $now): void
    {
        $this->applyOpenOnlineSessionConditions($query, $now);

        $query->whereRaw(
            "TIMESTAMP(online_session.ngay_hoc, COALESCE(online_session.gio_bat_dau, '00:00:00')) <= ?",
            [$now]
        );
    }

    /**
     * Apply active offline session conditions.
     *
     * @param Builder $query
     * @param string $now
     *
     * @return void
     */
    private function applyActiveOfflineSessionConditions(Builder $query, string $now): void
    {
        $this->applyOpenOfflineSessionConditions($query, $now);

        $query->whereRaw(
            "TIMESTAMP(offline_session.ngay, COALESCE(offline_session.gio_bat_dau, '00:00:00')) <= ?",
            [$now]
        );
    }

    /**
     * Build the management class query.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function buildManagementQuery(array $filters): Builder
    {
        return $this->buildManagementBaseQuery($filters)
            ->select(
                'clhp.id',
                'clhp.program_id',
                'clhp.programs_json',
                'clhp.ten_lop',
                'clhp.ma_lop',
                'clhp.khoa_hoc_id',
                'clhp.id_gv',
                'clhp.id_gv2',
                'clhp.gv_chinh_json',
                'clhp.gv_phu_json',
                'clhp.ngay_bat_dau',
                'clhp.ngay_ket_thuc',
                'clhp.so_luong_toi_da',
                'clhp.trang_thai',
                DB::raw("COALESCE(clhp.participant_visibility, 'public') AS participant_visibility"),
                'kh.ten AS ten_khoa_hoc',
                'cp.so_buoi_hoc AS program_session_count'
            );
    }

    /**
     * Attach student and session stats to management class rows.
     *
     * @param Collection $classes
     *
     * @return void
     */
    private function attachManagementStats(Collection $classes): void
    {
        $classIds = $classes->pluck('id')->map(static fn ($id): int => (int)$id)->all();

        if (empty($classIds)) {
            return;
        }

        $programIdsFromJson = [];

        foreach ($classes as $class) {
            if (empty($class->program_session_count) && !empty($class->programs_json)) {
                $decoded = is_array($class->programs_json) ? $class->programs_json : json_decode((string)$class->programs_json, true);

                if (is_array($decoded)) {
                    foreach ($decoded as $pid) {
                        if (is_numeric($pid)) {
                            $programIdsFromJson[] = (int)$pid;
                        }
                    }
                }
            }
        }
        $programSessionSums = [];

        if (!empty($programIdsFromJson)) {
            $programSessionSums = DB::table('table_center_program')
                ->whereIn('id', array_unique($programIdsFromJson))
                ->pluck('so_buoi_hoc', 'id')
                ->all();
        }

        $studentStats = DB::table('table_center_sv_lophocphan')
            ->select('center_lhp_id')
            ->selectRaw('COUNT(DISTINCT masv) AS student_count')
            ->whereIn('center_lhp_id', $classIds)
            ->where('trang_thai', 0)
            ->groupBy('center_lhp_id')
            ->get()
            ->keyBy('center_lhp_id');
        $hasSoBaiDay = Schema::hasColumn('table_center_online_session', 'so_bai_day');
        $sessionExpr = $hasSoBaiDay ? 'COALESCE(so_bai_day, 1)' : '1';
        $onlineStats = DB::table('table_center_online_session')
            ->select('center_lhp_id')
            ->selectRaw('COUNT(*) AS total_sessions')
            ->selectRaw(
                "SUM(CASE WHEN trang_thai IN (?, ?, ?) OR diem_danh_status = ? THEN {$sessionExpr} ELSE 0 END) AS completed_sessions",
                [
                    CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
                    CenterClassSessionConstants::SESSION_STATUS_COMPLETED_LEGACY,
                    CenterClassSessionConstants::SESSION_STATUS_ENDED_LEGACY,
                    'da_diem_danh',
                ]
            )
            ->where(function (Builder $query): void {
                $query->whereNull('trang_thai')
                    ->orWhereNotIn('trang_thai', [
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED,
                        CenterClassSessionConstants::SESSION_STATUS_CANCELLED_LEGACY,
                        CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED,
                    ]);
            })
            ->whereIn('center_lhp_id', $classIds)
            ->groupBy('center_lhp_id')
            ->get()
            ->keyBy('center_lhp_id');
        $offlineStats = DB::table('table_center_lich_day')
            ->select('center_lhp_id')
            ->selectRaw('COUNT(*) AS total_sessions')
            ->selectRaw(
                'SUM(CASE WHEN trang_thai = ? THEN 1 ELSE 0 END) AS completed_sessions',
                [CenterClassSessionConstants::OFFLINE_SESSION_STATUS_COMPLETED]
            )
            ->where(function (Builder $query): void {
                $query->whereNull('trang_thai')
                    ->orWhere('trang_thai', '!=', CenterClassSessionConstants::OFFLINE_SESSION_STATUS_CANCELLED);
            })
            ->whereIn('center_lhp_id', $classIds)
            ->groupBy('center_lhp_id')
            ->get()
            ->keyBy('center_lhp_id');

        $classes->each(static function (stdClass $class) use ($studentStats, $onlineStats, $offlineStats, $programSessionSums): void {
            $online = $onlineStats->get($class->id);
            $offline = $offlineStats->get($class->id);
            $onlineTaught = (int)($online->completed_sessions ?? 0);
            $onlineTotal = (int)($online->total_sessions ?? 0);

            if (!empty($class->program_session_count) && (int)$class->program_session_count > 0) {
                $onlineTotal = (int)$class->program_session_count;
            } elseif (!empty($class->programs_json)) {
                $decoded = is_array($class->programs_json) ? $class->programs_json : json_decode((string)$class->programs_json, true);

                if (is_array($decoded) && !empty($decoded)) {
                    $sum = 0;

                    foreach ($decoded as $pid) {
                        $sum += (int)($programSessionSums[(int)$pid] ?? 0);
                    }

                    if ($sum > 0) {
                        $onlineTotal = $sum;
                    }
                }
            }

            $class->student_count = (int)($studentStats->get($class->id)->student_count ?? 0);
            $class->online_taught_sessions = $onlineTaught;
            $class->online_total_sessions = $onlineTotal;
            $class->taught_sessions = $onlineTaught + (int)($offline->completed_sessions ?? 0);
            $class->total_sessions = $onlineTotal + (int)($offline->total_sessions ?? 0);
        });
    }

    /**
     * Build the filtered management query.
     *
     * @param array $filters
     *
     * @return Builder
     */
    private function buildManagementBaseQuery(array $filters): Builder
    {
        $query = DB::table('table_center_lophocphan AS clhp')
            ->leftJoin('table_center_program AS cp', 'clhp.program_id', '=', 'cp.id')
            ->leftJoin('table_center_monhoc AS mh', 'clhp.id_hocphan', '=', 'mh.id')
            ->leftJoin('table_center_khoa_hoc AS kh', 'clhp.khoa_hoc_id', '=', 'kh.id')
            ->whereNull('clhp.deleted_at');
        $search = $filters['search'] ?? null;
        $status = $filters['status'] ?? null;
        $programId = $filters['program_id'] ?? null;
        $courseId = $filters['khoa_hoc_id'] ?? null;
        $teacherId = $filters['giang_vien_id'] ?? null;
        $classType = $filters['loai'] ?? null;

        if ($search) {
            $search = trim((string)$search);
            $query->where(function ($nestedQuery) use ($search): void {
                $nestedQuery->where('clhp.ten_lop', '=', $search)
                    ->orWhere('clhp.ma_lop', '=', $search)
                    ->orWhere('mh.ten_monhoc', '=', $search)
                    ->orWhere('kh.ten', '=', $search)
                    ->orWhereExists(function ($teacherQuery) use ($search): void {
                        $teacherQuery->select(DB::raw(1))
                            ->from('table_giangvien AS gv_search')
                            ->whereNull('gv_search.deleted_at')
                            ->where(function ($assignQuery): void {
                                $assignQuery->whereColumn('gv_search.id', 'clhp.id_gv')
                                    ->orWhereColumn('gv_search.id', 'clhp.id_gv2')
                                    ->orWhereRaw('JSON_CONTAINS(IF(JSON_VALID(clhp.gv_chinh_json), clhp.gv_chinh_json, "[]"), CAST(gv_search.id AS CHAR))')
                                    ->orWhereRaw('JSON_CONTAINS(IF(JSON_VALID(clhp.gv_chinh_json), clhp.gv_chinh_json, "[]"), JSON_QUOTE(CAST(gv_search.id AS CHAR)))')
                                    ->orWhereRaw('JSON_CONTAINS(IF(JSON_VALID(clhp.gv_phu_json), clhp.gv_phu_json, "[]"), CAST(gv_search.id AS CHAR))')
                                    ->orWhereRaw('JSON_CONTAINS(IF(JSON_VALID(clhp.gv_phu_json), clhp.gv_phu_json, "[]"), JSON_QUOTE(CAST(gv_search.id AS CHAR)))');
                            })
                            ->where(function ($matchQuery) use ($search): void {
                                $matchQuery->where('gv_search.ma_gv', '=', $search)
                                    ->orWhere('gv_search.email', '=', $search)
                                    ->orWhereRaw("CONCAT(COALESCE(gv_search.hodem, ''), ' ', COALESCE(gv_search.ten, '')) = ?", [$search])
                                    ->orWhereRaw("CONCAT(COALESCE(gv_search.chucdanh, ''), ' ', COALESCE(gv_search.hodem, ''), ' ', COALESCE(gv_search.ten, '')) = ?", [$search]);
                            });
                    })
                    ->orWhereExists(function ($studentQuery) use ($search): void {
                        $studentQuery->select(DB::raw(1))
                            ->from('table_center_sv_lophocphan AS sv_lhp')
                            ->join('table_sinhvien AS sv_search', function ($join): void {
                                $join->on(
                                    DB::raw('sv_search.masv COLLATE utf8mb4_unicode_ci'),
                                    '=',
                                    DB::raw('sv_lhp.masv COLLATE utf8mb4_unicode_ci')
                                )->whereNull('sv_search.deleted_at');
                            })
                            ->whereColumn('sv_lhp.center_lhp_id', 'clhp.id')
                            ->where('sv_lhp.trang_thai', 0)
                            ->where(function ($matchQuery) use ($search): void {
                                $matchQuery->where('sv_lhp.masv', '=', $search)
                                    ->orWhere('sv_search.masv', '=', $search)
                                    ->orWhere('sv_search.email', '=', $search)
                                    ->orWhereRaw("CONCAT(COALESCE(sv_search.hodem, ''), ' ', COALESCE(sv_search.ten, '')) = ?", [$search]);
                            });
                    });
            });
        }

        if ($status) {
            $query->where('clhp.trang_thai', $status);
        }

        if ($programId) {
            $query->where('clhp.program_id', $programId);
        }

        if ($courseId) {
            $query->where('clhp.khoa_hoc_id', $courseId);
        }

        if ($teacherId) {
            $query->where(function ($nestedQuery) use ($teacherId): void {
                $nestedQuery->where('clhp.id_gv', $teacherId)
                    ->orWhere('clhp.id_gv2', $teacherId)
                    ->orWhereJsonContains('clhp.gv_chinh_json', (int)$teacherId)
                    ->orWhereJsonContains('clhp.gv_chinh_json', (string)$teacherId)
                    ->orWhereJsonContains('clhp.gv_phu_json', (int)$teacherId)
                    ->orWhereJsonContains('clhp.gv_phu_json', (string)$teacherId);
            });
        }

        if (CenterClassTypeConstants::ONE_ON_ONE === $classType) {
            $query->where('clhp.so_luong_toi_da', CenterClassTypeConstants::ONE_ON_ONE_MAX_STUDENTS);
        }

        if (CenterClassTypeConstants::GROUP === $classType) {
            $query->where('clhp.so_luong_toi_da', '>', CenterClassTypeConstants::ONE_ON_ONE_MAX_STUDENTS);
        }

        return $query;
    }

    /**
     * Count non-deleted classes for dashboard KPI.
     *
     * @return int
     */
    public function countDashboardClasses(): int
    {
        return (int)DB::table('table_center_lophocphan')
            ->whereNull('deleted_at')
            ->count();
    }

    /**
     * Aggregate class counts by program line and class size type.
     *
     * @return array
     */
    public function getDashboardClassBreakdownCounts(): array
    {
        $sizeTypeExpression = sprintf(
            "CASE WHEN l.so_luong_toi_da = %d THEN '%s' ELSE '%s' END",
            CenterClassTypeConstants::ONE_ON_ONE_MAX_STUDENTS,
            CenterClassTypeConstants::ONE_ON_ONE,
            CenterClassTypeConstants::GROUP
        );
        $programLineExpression = $this->getResolvedProgramLineExpression();
        $breakdownKeyExpression = "CONCAT({$programLineExpression}, '|', {$sizeTypeExpression})";

        return DB::table('table_center_lophocphan AS l')
            ->leftJoin('table_center_program AS p', function ($join) {
                $join->on('p.id', '=', 'l.program_id')
                    ->whereNull('p.deleted_at');
            })
            ->whereNull('l.deleted_at')
            ->select(
                DB::raw($programLineExpression . ' AS program_line'),
                DB::raw($sizeTypeExpression . ' AS class_size_type'),
                DB::raw('COUNT(l.id) AS total'),
                DB::raw($breakdownKeyExpression . ' AS breakdown_key')
            )
            ->groupBy(
                DB::raw($programLineExpression),
                DB::raw($sizeTypeExpression)
            )
            ->pluck('total', 'breakdown_key')
            ->map(fn ($count) => (int)$count)
            ->all();
    }

    /**
     * Resolve Kaiwa/JLPT/Other line from stored value or program name/tags.
     *
     * @return string
     */
    private function getResolvedProgramLineExpression(): string
    {
        $kaiwa = CenterClassTypeConstants::PROGRAM_LINE_KAIWA;
        $jlpt = CenterClassTypeConstants::PROGRAM_LINE_JLPT;
        $other = CenterClassTypeConstants::PROGRAM_LINE_OTHER;

        return "CASE
            WHEN TRIM(COALESCE(p.program_line, '')) != ''
                THEN LOWER(TRIM(p.program_line))
            WHEN LOWER(CONCAT(COALESCE(p.ten, ''), ' ', COALESCE(p.tags, ''))) LIKE '%{$kaiwa}%'
                THEN '{$kaiwa}'
            WHEN LOWER(CONCAT(COALESCE(p.ten, ''), ' ', COALESCE(p.tags, ''))) LIKE '%{$jlpt}%'
                OR LOWER(CONCAT(COALESCE(p.ten, ''), ' ', COALESCE(p.tags, ''))) REGEXP '(^|[^a-z0-9])n[1-5]([^a-z0-9]|$)'
                THEN '{$jlpt}'
            ELSE '{$other}'
        END";
    }

    /**
     * Decode a persisted class curriculum override.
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
     * Build a class curriculum snapshot from its shared programs.
     *
     * @param object $class
     *
     * @return array
     */
    private function buildClassCurriculumSnapshot(object $class): array
    {
        $programIds = $this->resolveClassProgramIds($class);

        if (empty($programIds)) {
            return [
                'program_ids' => [],
                'subjects' => [],
                'exams' => [],
                'surveys' => [],
            ];
        }

        $subjects = $this->getProgramSubjectSessions($programIds);

        $exams = DB::table('table_center_program_exam')
            ->whereIn('program_id', $programIds)
            ->orderBy('program_id')
            ->orderBy('thu_tu')
            ->orderBy('id')
            ->get(['program_id', 'exam_id', 'thu_tu AS sort_order'])
            ->map(fn (object $exam): array => [
                'program_id' => (int)$exam->program_id,
                'exam_id' => (int)$exam->exam_id,
                'sort_order' => (int)$exam->sort_order,
            ])
            ->values()
            ->all();

        $surveys = DB::table('table_center_program_survey')
            ->whereIn('program_id', $programIds)
            ->orderBy('program_id')
            ->orderBy('thu_tu')
            ->orderBy('id')
            ->get(['program_id', 'survey_id', 'thu_tu AS sort_order'])
            ->map(fn (object $survey): array => [
                'program_id' => (int)$survey->program_id,
                'survey_id' => (int)$survey->survey_id,
                'sort_order' => (int)$survey->sort_order,
            ])
            ->values()
            ->all();

        return [
            'program_ids' => $programIds,
            'subjects' => $subjects,
            'exams' => $exams,
            'surveys' => $surveys,
            'program_base' => $this->buildProgramBase($subjects),
        ];
    }

    /**
     * Resolve ordered program identifiers for a class.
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
            usort($programs, static function ($left, $right): int {
                return (int)($left['thu_tu'] ?? 0) <=> (int)($right['thu_tu'] ?? 0);
            });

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
                ->map(fn ($programId): int => (int)$programId)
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

    /**
     * Get SQL condition for excluding holidays in session subqueries.
     *
     * @param string $dateColumn
     * @param string $classIdColumn
     *
     * @return string
     */
    private function getExcludeHolidaysSubquerySql(
        string $dateColumn = 'table_center_online_session.ngay_hoc',
        string $classIdColumn = 'c.id'
    ): string {
        return sprintf(
            'NOT EXISTS (SELECT 1 FROM table_center_holiday AS hol WHERE hol.ngay_bat_dau <= %s AND hol.ngay_ket_thuc >= %s AND (hol.center_lhp_id IS NULL OR hol.center_lhp_id = %s))',
            $dateColumn,
            $dateColumn,
            $classIdColumn
        );
    }

    /**
     * Get the combined online and offline session count SQL for a class.
     *
     * @param string $classIdColumn
     * @param bool $pastOnly
     *
     * @return string
     */
    private function getSessionCountSubquerySql(string $classIdColumn, bool $pastOnly = false): string
    {
        $onlineHolidaySql = $this->getExcludeHolidaysSubquerySql(
            'online_session.ngay_hoc',
            'online_session.center_lhp_id'
        );
        $offlineHolidaySql = $this->getExcludeHolidaysSubquerySql(
            'offline_session.ngay',
            'offline_session.center_lhp_id'
        );
        $onlinePastCondition = $pastOnly ? ' AND online_session.ngay_hoc < CURDATE()' : '';
        $offlinePastCondition = $pastOnly ? ' AND offline_session.ngay < CURDATE()' : '';

        return "((SELECT COUNT(*) FROM table_center_online_session AS online_session WHERE online_session.center_lhp_id={$classIdColumn} AND online_session.deleted_at IS NULL AND {$onlineHolidaySql}{$onlinePastCondition}) + (SELECT COUNT(*) FROM table_center_lich_day AS offline_session WHERE offline_session.center_lhp_id={$classIdColumn} AND {$offlineHolidaySql}{$offlinePastCondition}))";
    }

    /**
     * Get the earliest upcoming online or offline session SQL for a class.
     *
     * @param string $classIdColumn
     *
     * @return string
     */
    private function getNextSessionSubquerySql(string $classIdColumn): string
    {
        $onlineHolidaySql = $this->getExcludeHolidaysSubquerySql(
            'online_session.ngay_hoc',
            'online_session.center_lhp_id'
        );
        $offlineHolidaySql = $this->getExcludeHolidaysSubquerySql(
            'offline_session.ngay',
            'offline_session.center_lhp_id'
        );
        $closedStatuses = implode("', '", CenterClassSessionConstants::CLOSED_SESSION_STATUSES);
        $fallback = '9999-12-31 23:59:59';
        $onlineSessionSql = "SELECT CONCAT(online_session.ngay_hoc, ' ', IFNULL(online_session.gio_bat_dau, '00:00:00')) FROM table_center_online_session AS online_session WHERE online_session.center_lhp_id={$classIdColumn} AND online_session.deleted_at IS NULL AND (online_session.trang_thai IS NULL OR online_session.trang_thai NOT IN ('{$closedStatuses}')) AND (online_session.ngay_hoc > CURDATE() OR (online_session.ngay_hoc = CURDATE() AND (online_session.gio_ket_thuc IS NULL OR online_session.gio_ket_thuc >= CURTIME()))) AND {$onlineHolidaySql} ORDER BY online_session.ngay_hoc ASC, online_session.gio_bat_dau ASC LIMIT 1";
        $offlineSessionSql = "SELECT CONCAT(offline_session.ngay, ' ', IFNULL(offline_session.gio_bat_dau, '00:00:00')) FROM table_center_lich_day AS offline_session WHERE offline_session.center_lhp_id={$classIdColumn} AND (offline_session.trang_thai IS NULL OR offline_session.trang_thai NOT IN ('{$closedStatuses}')) AND (offline_session.ngay > CURDATE() OR (offline_session.ngay = CURDATE() AND (offline_session.gio_ket_thuc IS NULL OR offline_session.gio_ket_thuc >= CURTIME()))) AND {$offlineHolidaySql} ORDER BY offline_session.ngay ASC, offline_session.gio_bat_dau ASC LIMIT 1";

        return "NULLIF(LEAST(COALESCE(({$onlineSessionSql}), '{$fallback}'), COALESCE(({$offlineSessionSql}), '{$fallback}')), '{$fallback}')";
    }

    /**
     * Whether the class has an online or offline session happening right now
     * (today, with start_time <= now <= end_time). Paired with
     * getNextSessionSubquerySql(), which otherwise reports a live session's
     * start time the same way it reports a future one's.
     *
     * @param string $classIdColumn
     *
     * @return string
     */
    private function getIsLiveNowSubquerySql(string $classIdColumn): string
    {
        $onlineHolidaySql = $this->getExcludeHolidaysSubquerySql(
            'online_session.ngay_hoc',
            'online_session.center_lhp_id'
        );
        $offlineHolidaySql = $this->getExcludeHolidaysSubquerySql(
            'offline_session.ngay',
            'offline_session.center_lhp_id'
        );
        $closedStatuses = implode("', '", CenterClassSessionConstants::CLOSED_SESSION_STATUSES);
        $onlineLiveExistsSql = "EXISTS (SELECT 1 FROM table_center_online_session AS online_session WHERE online_session.center_lhp_id={$classIdColumn} AND online_session.deleted_at IS NULL AND (online_session.trang_thai IS NULL OR online_session.trang_thai NOT IN ('{$closedStatuses}')) AND online_session.ngay_hoc = CURDATE() AND IFNULL(online_session.gio_bat_dau, '00:00:00') <= CURTIME() AND (online_session.gio_ket_thuc IS NULL OR online_session.gio_ket_thuc >= CURTIME()) AND {$onlineHolidaySql})";
        $offlineLiveExistsSql = "EXISTS (SELECT 1 FROM table_center_lich_day AS offline_session WHERE offline_session.center_lhp_id={$classIdColumn} AND (offline_session.trang_thai IS NULL OR offline_session.trang_thai NOT IN ('{$closedStatuses}')) AND offline_session.ngay = CURDATE() AND IFNULL(offline_session.gio_bat_dau, '00:00:00') <= CURTIME() AND (offline_session.gio_ket_thuc IS NULL OR offline_session.gio_ket_thuc >= CURTIME()) AND {$offlineHolidaySql})";

        return "({$onlineLiveExistsSql} OR {$offlineLiveExistsSql})";
    }

    /**
     * Apply optional created_at date range filter.
     *
     * @param Builder $query
     * @param string|null $from
     * @param string|null $to
     * @param string $column
     *
     * @return void
     */
    private function applyCreatedAtRange(
        Builder $query,
        ?string $from,
        ?string $to,
        string $column = 'created_at'
    ): void {
        if ($from) {
            $query->whereDate($column, '>=', $from);
        }

        if ($to) {
            $query->whereDate($column, '<=', $to);
        }
    }

    /**
     * Apply sort order to the class management query.
     *
     * @param Builder $query
     * @param string $sort
     *
     * @return void
     */
    private function applyManagementSort(Builder $query, string $sort): void
    {
        switch ($sort) {
            case 'oldest':
                $query->orderBy('clhp.id');

                break;
            case 'name_asc':
                $query->orderBy('clhp.ten_lop')->orderByDesc('clhp.id');

                break;
            case 'start_desc':
                $query->orderByRaw('clhp.ngay_bat_dau IS NULL')->orderByDesc('clhp.ngay_bat_dau')->orderByDesc('clhp.id');

                break;
            case 'start_asc':
                $query->orderByRaw('clhp.ngay_bat_dau IS NULL')->orderBy('clhp.ngay_bat_dau')->orderByDesc('clhp.id');

                break;
            default:
                $query->orderByDesc('clhp.id');

                break;
        }
    }
}
