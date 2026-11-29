<?php

namespace App\Repository\Center;

use App\Constants\CenterClassTypeConstants;
use App\Constants\CenterProgramConstants;
use App\Constants\CenterQuestionBankConstants;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ChuongTrinhRepository
{
    /**
     * Get reusable completion configurations.
     *
     * @return Collection
     */
    public function getProgramCompletionConfigs(): Collection
    {
        return DB::table('table_center_program_completion_configs')->orderBy('name')->orderBy('id')->get();
    }

    /**
     * Find a completion configuration.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findProgramCompletionConfig(int $id): ?object
    {
        return DB::table('table_center_program_completion_configs')->where('id', $id)->first();
    }

    /**
     * Create a reusable completion configuration.
     *
     * @param array $data
     *
     * @return object
     */
    public function createProgramCompletionConfig(array $data): object
    {
        $id = DB::table('table_center_program_completion_configs')->insertGetId($data + [
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return (object)(['id' => $id] + $data);
    }

    /**
     * Update the canonical program fields.
     *
     * @param int $programId
     * @param array $data
     *
     * @return void
     */
    public function updateWizardProgram(int $programId, array $data): void
    {
        DB::table('table_center_program')->where('id', $programId)->update($data);
    }

    /**
     * Replace standalone exam links for a program.
     *
     * @param int $programId
     * @param array $examIds
     *
     * @return void
     */
    public function replaceWizardProgramExams(int $programId, array $examIds): void
    {
        DB::table('table_center_program_exam')->where('program_id', $programId)->delete();

        if (empty($examIds)) {
            return;
        }

        $now = now();
        $rows = [];

        foreach ($examIds as $order => $examId) {
            $rows[] = [
                'program_id' => $programId,
                'exam_id' => (int)$examId,
                'thu_tu' => $order + 1,
                'created_at' => $now,
            ];
        }

        DB::table('table_center_program_exam')->insert($rows);
    }

    /**
     * Check whether program requirements column exists.
     *
     * @return bool
     */
    public function hasRequirementsColumn(): bool
    {
        return Schema::hasColumn(
            CenterProgramConstants::TABLE,
            CenterProgramConstants::COLUMN_YEU_CAU_CHUONG_TRINH
        );
    }

    /**
     * Check whether program strengths column exists.
     *
     * @return bool
     */
    public function hasStrengthsColumn(): bool
    {
        return Schema::hasColumn(
            CenterProgramConstants::TABLE,
            CenterProgramConstants::COLUMN_DIEM_MANH
        );
    }

    /**
     * Get a string field from a program row when present.
     *
     * @param object $program
     * @param string $column
     *
     * @return string|null
     */
    public function getProgramFieldText(object $program, string $column): ?string
    {
        if (!property_exists($program, $column)) {
            return null;
        }

        $value = $program->{$column};

        if (is_string($value)) {
            return $value;
        }

        if (is_numeric($value)) {
            return (string)$value;
        }

        return null;
    }

    /**
     * Get stored program requirements text from a program row.
     *
     * @param object $program
     *
     * @return string|null
     */
    public function getRequirementsText(object $program): ?string
    {
        return $this->getProgramFieldText(
            $program,
            CenterProgramConstants::COLUMN_YEU_CAU_CHUONG_TRINH
        );
    }

    /**
     * Merge requirements column into a payload when available.
     *
     * @param array $payload
     * @param string|null $requirements
     *
     * @return array
     */
    public function withRequirementsColumn(array $payload, ?string $requirements): array
    {
        if (!$this->hasRequirementsColumn()) {
            return $payload;
        }

        $payload[CenterProgramConstants::COLUMN_YEU_CAU_CHUONG_TRINH] = $requirements;

        return $payload;
    }

    /**
     * Merge strengths column into a payload when available.
     *
     * @param array $payload
     * @param string|null $strengths
     *
     * @return array
     */
    public function withStrengthsColumn(array $payload, ?string $strengths): array
    {
        if (!$this->hasStrengthsColumn()) {
            return $payload;
        }

        $payload[CenterProgramConstants::COLUMN_DIEM_MANH] = $strengths;

        return $payload;
    }

    /**
     * Merge category column into a payload when available.
     *
     * @param array $payload
     * @param int|null $categoryId
     *
     * @return array
     */
    public function withCategoryColumn(array $payload, ?int $categoryId): array
    {
        if (!Schema::hasColumn(CenterProgramConstants::TABLE, 'category_id')) {
            return $payload;
        }

        $payload['category_id'] = $categoryId;

        return $payload;
    }

    /**
     * Get program row fields used by detail pages.
     *
     * @param int $programId
     *
     * @return object|null
     */
    public function getProgramDetailById(int $programId): ?object
    {
        $columns = [
            'id',
            'ma',
            'ten',
            'tac_gia',
            CenterProgramConstants::COLUMN_MOTA,
            CenterProgramConstants::COLUMN_MUC_TIEU,
            CenterProgramConstants::COLUMN_TAGS,
            CenterProgramConstants::COLUMN_SO_BUOI_HOC,
            CenterProgramConstants::COLUMN_THUMBNAIL,
            CenterProgramConstants::COLUMN_QUY_DINH_DANG_KY,
            CenterProgramConstants::COLUMN_DIEU_KIEN_TOT_NGHIEP,
            'completion_config_id',
            CenterProgramConstants::COLUMN_SO_BUOI_NGHI_TOI_DA,
            CenterProgramConstants::COLUMN_CERT_NAME,
            CenterProgramConstants::COLUMN_CERT_TEMPLATE_ID,
            'current_revision_id',
            'trang_thai',
            'created_at',
            'updated_at',
            'category_id',
            'program_line',
            'gia_tu',
            'created_by',
        ];

        if ($this->hasRequirementsColumn()) {
            $columns[] = CenterProgramConstants::COLUMN_YEU_CAU_CHUONG_TRINH;
        }

        if ($this->hasStrengthsColumn()) {
            $columns[] = CenterProgramConstants::COLUMN_DIEM_MANH;
        }

        return DB::table(CenterProgramConstants::TABLE)
            ->where('id', $programId)
            ->whereNull('deleted_at')
            ->first($columns);
    }

    /**
     * Get CDR rows for a program.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getProgramCdrsByProgramId(int $programId): Collection
    {
        return DB::table('table_center_program_cdr')
            ->where('program_id', $programId)
            ->orderBy('thu_tu')
            ->get([
                'id',
                'program_id',
                'ten_cdr',
                'noidung',
                'thu_tu',
            ]);
    }

    /**
     * Get active FAQs for a program.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getActiveFaqsByProgramId(int $programId): Collection
    {
        return DB::table(CenterProgramConstants::FAQ_TABLE)
            ->where('program_id', $programId)
            ->where('is_active', true)
            ->orderBy('thu_tu')
            ->get([
                'id',
                'program_id',
                'cau_hoi',
                'tra_loi',
                'thu_tu',
                'is_active',
            ]);
    }

    /**
     * Get hocphan subjects for a program.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getProgramHocPhans(int $programId): Collection
    {
        return DB::table('table_center_program_hocphan AS ph')
            ->join('table_center_monhoc AS hp', 'ph.id_hocphan', '=', 'hp.id')
            ->where('ph.program_id', $programId)
            ->orderBy('ph.thu_tu')
            ->get([
                'hp.id',
                'hp.ma_monhoc AS mahocphan',
                'hp.ten_monhoc AS tenhocphan',
                'hp.so_tin_chi AS soTC',
                'ph.bat_buoc',
                'ph.id_hocphan',
                DB::raw('COALESCE(ph.sessions_json, hp.sessions_json) as sessions_json'),
            ]);
    }

    /**
     * Get subject overrides for the program editor.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getWizardEditSubjects(int $programId): Collection
    {
        return DB::table('table_center_program_hocphan AS ph')
            ->join('table_center_monhoc AS m', 'ph.id_hocphan', '=', 'm.id')
            ->where('ph.program_id', $programId)
            ->orderBy('ph.thu_tu')
            ->get([
                'm.id',
                'm.ma_monhoc AS mahocphan',
                'm.ten_monhoc AS tenhocphan',
                DB::raw('COALESCE(ph.sessions_json, m.sessions_json) AS sessions_json'),
                DB::raw('COALESCE(ph.giao_trinh_files, m.giao_trinh_files) AS giao_trinh_files'),
            ]);
    }

    /**
     * Get effective subject materials for the program learning page.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getProgramSubjectsWithMaterials(int $programId): Collection
    {
        return DB::table('table_center_program_hocphan AS ph')
            ->join('table_center_monhoc AS m', 'ph.id_hocphan', '=', 'm.id')
            ->where('ph.program_id', $programId)
            ->orderBy('ph.thu_tu')
            ->get([
                'm.id',
                'm.ten_monhoc',
                DB::raw('COALESCE(ph.giao_trinh_files, m.giao_trinh_files) AS giao_trinh_files'),
            ]);
    }

    /**
     * Keep existing program-subject overrides when the editor changes subject order.
     *
     * @param int $programId
     * @param array $subjectIds
     *
     * @return void
     */
    public function syncWizardSubjectLinks(int $programId, array $subjectIds): void
    {
        DB::transaction(function () use ($programId, $subjectIds): void {
            $ids = array_values(array_unique(array_map('intval', $subjectIds)));
            $query = DB::table('table_center_program_hocphan')->where('program_id', $programId);

            if (empty($ids)) {
                $query->delete();

                return;
            }

            $query->whereNotIn('id_hocphan', $ids)->delete();

            $timestamp = now();
            $rows = [];

            foreach ($ids as $index => $subjectId) {
                $rows[] = [
                    'program_id' => $programId,
                    'id_hocphan' => $subjectId,
                    'thu_tu' => $index + 1,
                    'bat_buoc' => true,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ];
            }

            DB::table('table_center_program_hocphan')->upsert(
                $rows,
                ['program_id', 'id_hocphan'],
                ['thu_tu', 'bat_buoc', 'updated_at']
            );
        });
    }

    /**
     * Save lesson overrides without changing the shared subject.
     *
     * @param array $rows
     *
     * @return void
     */
    public function saveWizardSubjectSessions(array $rows): void
    {
        if (!empty($rows)) {
            DB::table('table_center_program_hocphan')->upsert(
                $rows,
                ['program_id', 'id_hocphan'],
                ['sessions_json', 'updated_at']
            );
        }
    }

    /**
     * Get effective material lists for subjects linked to one program.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getWizardSubjectMaterials(int $programId): Collection
    {
        return DB::table('table_center_program_hocphan AS ph')
            ->join('table_center_monhoc AS m', 'ph.id_hocphan', '=', 'm.id')
            ->where('ph.program_id', $programId)
            ->get([
                'ph.id_hocphan',
                DB::raw('COALESCE(ph.giao_trinh_files, m.giao_trinh_files) AS giao_trinh_files'),
            ])
            ->keyBy('id_hocphan');
    }

    /**
     * Save material overrides without changing the shared subject.
     *
     * @param array $rows
     *
     * @return void
     */
    public function saveWizardSubjectMaterials(array $rows): void
    {
        if (!empty($rows)) {
            DB::table('table_center_program_hocphan')->upsert(
                $rows,
                ['program_id', 'id_hocphan'],
                ['giao_trinh_files', 'updated_at']
            );
        }
    }

    /**
     * Register material files uploaded through the program editor.
     *
     * @param array $rows
     *
     * @return void
     */
    public function insertWizardMaterialFiles(array $rows): void
    {
        if (!empty($rows)) {
            DB::table('table_center_tailieu')->insert($rows);
        }
    }

    /**
     * Get active survey templates for selection.
     *
     * @return Collection
     */
    public function getActiveKhaoSatMau(): Collection
    {
        return DB::table('khaosat_mau')
            ->where('trangthai', 1)
            ->orderBy('tenmau')
            ->get([
                'id',
                'tenmau',
                'trangthai',
            ]);
    }

    /**
     * Get active class count for a program.
     *
     * @param int $programId
     *
     * @return int
     */
    public function getProgramLopCount(int $programId): int
    {
        $stats = $this->getProgramEnrollmentStats([$programId]);

        return (int)($stats['class_counts'][$programId] ?? 0);
    }

    /**
     * Get class and student counts for program cards.
     *
     * @param array $programIds
     *
     * @return array
     */
    public function getProgramEnrollmentStats(array $programIds): array
    {
        $programIds = collect($programIds)
            ->map(fn ($programId) => (int)$programId)
            ->filter(fn (int $programId) => $programId > 0)
            ->unique()
            ->values()
            ->all();

        $classCounts = array_fill_keys($programIds, 0);
        $studentCounts = array_fill_keys($programIds, 0);

        if (empty($programIds)) {
            return [
                'class_counts' => $classCounts,
                'student_counts' => $studentCounts,
                'total_classes' => 0,
                'total_students' => 0,
            ];
        }

        $programLookup = array_fill_keys($programIds, true);
        $classes = DB::table('table_center_lophocphan')
            ->whereNull('deleted_at')
            ->where(function ($query) use ($programIds) {
                $query->whereIn('program_id', $programIds)
                    ->orWhereNotNull('programs_json');
            })
            ->get(['id', 'program_id', 'programs_json']);

        $programClassIds = array_fill_keys($programIds, []);
        $classProgramIds = [];

        foreach ($classes as $class) {
            $matchedProgramIds = array_values(array_filter(
                $this->resolveClassProgramIds($class),
                fn (int $programId) => isset($programLookup[$programId])
            ));

            if (empty($matchedProgramIds)) {
                continue;
            }

            $classId = (int)$class->id;
            $classProgramIds[$classId] = $matchedProgramIds;

            foreach ($matchedProgramIds as $programId) {
                $programClassIds[$programId][$classId] = true;
            }
        }

        foreach ($programClassIds as $programId => $classIds) {
            $classCounts[$programId] = count($classIds);
        }

        $studentIdsByProgram = array_fill_keys($programIds, []);
        $totalStudentIds = [];

        if (!empty($classProgramIds)) {
            $enrollments = DB::table('table_center_sv_lophocphan')
                ->whereIn('center_lhp_id', array_keys($classProgramIds))
                ->where('trang_thai', 0)
                ->get(['center_lhp_id', 'masv']);

            foreach ($enrollments as $enrollment) {
                $studentId = trim((string)$enrollment->masv);

                if ('' === $studentId) {
                    continue;
                }

                $totalStudentIds[$studentId] = true;

                foreach ($classProgramIds[(int)$enrollment->center_lhp_id] ?? [] as $programId) {
                    $studentIdsByProgram[$programId][$studentId] = true;
                }
            }
        }

        foreach ($studentIdsByProgram as $programId => $studentIds) {
            $studentCounts[$programId] = count($studentIds);
        }

        return [
            'class_counts' => $classCounts,
            'student_counts' => $studentCounts,
            'total_classes' => count($classProgramIds),
            'total_students' => count($totalStudentIds),
        ];
    }

    /**
     * Get distinct lesson count for a program.
     *
     * @param int $programId
     *
     * @return int
     */
    public function getProgramBaiGiangCount(int $programId): int
    {
        return DB::table('table_center_baigiang AS b')
            ->join('table_center_program_hocphan AS ph', 'b.monhoc_id', '=', 'ph.id_hocphan')
            ->where('ph.program_id', $programId)
            ->distinct()
            ->count('b.id');
    }

    /**
     * Get active linked courses for a program.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getProgramLinkedCourses(int $programId): Collection
    {
        return DB::table('table_center_khoa_hoc_program AS kp')
            ->join('table_center_khoa_hoc AS kh', 'kp.khoa_hoc_id', '=', 'kh.id')
            ->where('kp.program_id', $programId)
            ->whereNull('kh.deleted_at')
            ->orderBy('kp.thu_tu')
            ->orderBy('kh.id', 'desc')
            ->get([
                'kh.id',
                'kh.ten',
                'kh.trang_thai',
                'kh.hoc_phi',
                'kh.ngay_bat_dau',
                'kh.ngay_ket_thuc',
                'kp.thu_tu',
            ]);
    }

    /**
     * Get first active linked course for a program.
     *
     * @param int $programId
     *
     * @return object|null
     */
    public function getFirstLinkedCourse(int $programId): ?object
    {
        return DB::table('table_center_khoa_hoc_program AS kp')
            ->join('table_center_khoa_hoc AS kh', 'kp.khoa_hoc_id', '=', 'kh.id')
            ->where('kp.program_id', $programId)
            ->whereNull('kh.deleted_at')
            ->orderBy('kp.thu_tu')
            ->orderBy('kh.id', 'desc')
            ->first(['kh.id']);
    }

    /**
     * Get active program categories.
     *
     * @return Collection
     */
    /**
     * Get category name by ID.
     *
     * @param int|null $categoryId
     *
     * @return string|null
     */
    public function getCategoryNameById(?int $categoryId): ?string
    {
        if (!$categoryId) {
            return null;
        }

        return DB::table('table_center_category')
            ->where('id', $categoryId)
            ->value('ten');
    }

    /**
     * Get start date, end date, and max students for a program's classes.
     *
     * @param int $programId
     *
     * @return object|null
     */
    public function getClassAggregationsByProgramId(int $programId): ?object
    {
        return DB::table('table_center_lophocphan')
            ->where('program_id', $programId)
            ->whereNull('deleted_at')
            ->selectRaw('MIN(ngay_bat_dau) as start_date, MAX(ngay_ket_thuc) as end_date, MAX(so_luong_toi_da) as max_students')
            ->first();
    }

    public function getActiveProgramCategories(): Collection
    {
        return DB::table('table_center_category')
            ->whereIn('loai', ['chuong_trinh', 'general', 'khoa_hoc'])
            ->where('is_active', 1)
            ->orderBy('thu_tu')
            ->orderBy('ten')
            ->get(['id', 'ten', 'loai', 'parent_id', 'thu_tu', 'is_active']);
    }

    /**
     * Get active program lines from database.
     *
     * @return Collection
     */
    public function getActiveProgramLines(): Collection
    {
        if (!Schema::hasTable('table_center_category')) {
            return collect();
        }

        $lines = DB::table('table_center_category')
            ->where('loai', CenterClassTypeConstants::CATEGORY_TYPE_PROGRAM_LINE)
            ->where('is_active', 1)
            ->orderBy('thu_tu')
            ->orderBy('id')
            ->get(['id', 'ten', 'slug', 'thu_tu']);

        if ($lines->isNotEmpty()) {
            return $lines;
        }

        $now = now();
        $defaults = [
            [
                'ten' => 'Kaiwa',
                'slug' => CenterClassTypeConstants::PROGRAM_LINE_KAIWA,
                'loai' => CenterClassTypeConstants::CATEGORY_TYPE_PROGRAM_LINE,
                'thu_tu' => 1,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'ten' => 'JLPT',
                'slug' => CenterClassTypeConstants::PROGRAM_LINE_JLPT,
                'loai' => CenterClassTypeConstants::CATEGORY_TYPE_PROGRAM_LINE,
                'thu_tu' => 2,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('table_center_category')->insert($defaults);

        return DB::table('table_center_category')
            ->where('loai', CenterClassTypeConstants::CATEGORY_TYPE_PROGRAM_LINE)
            ->where('is_active', 1)
            ->orderBy('thu_tu')
            ->orderBy('id')
            ->get(['id', 'ten', 'slug', 'thu_tu']);
    }

    /**
     * Find program line label by slug or id.
     *
     * @param string|null $slugOrId
     *
     * @return string|null
     */
    public function findProgramLineLabel(?string $slugOrId): ?string
    {
        if (null === $slugOrId || '' === trim($slugOrId)) {
            return null;
        }

        if (Schema::hasTable('table_center_category')) {
            $name = DB::table('table_center_category')
                ->where('loai', CenterClassTypeConstants::CATEGORY_TYPE_PROGRAM_LINE)
                ->where(function ($query) use ($slugOrId): void {
                    $query->where('slug', $slugOrId)
                        ->orWhere('id', $slugOrId);
                })
                ->value('ten');

            if ($name) {
                return (string)$name;
            }
        }

        return CenterClassTypeConstants::PROGRAM_LINE_LABELS[$slugOrId] ?? ucfirst($slugOrId);
    }

    /**
     * Get total lesson duration in seconds for all lessons linked to a program.
     *
     * @param int $programId
     *
     * @return int
     */
    public function getProgramTotalDurationSeconds(int $programId): int
    {
        $lectures = DB::table('table_center_baigiang AS b')
            ->join('table_center_program_hocphan AS ph', 'b.monhoc_id', '=', 'ph.id_hocphan')
            ->where('ph.program_id', $programId)
            ->where('b.is_active', 1)
            ->select('b.id', 'b.duration_seconds')
            ->distinct();

        return (int) DB::query()
            ->fromSub($lectures, 'program_lectures')
            ->sum('duration_seconds');
    }

    /**
     * Count online classes (truc_tuyen) for a program.
     *
     * @param int $programId
     *
     * @return int
     */
    public function getProgramOnlineClassCount(int $programId): int
    {
        $query = DB::table('table_center_online_session AS online_session')
            ->join('table_center_lophocphan AS class', 'online_session.center_lhp_id', '=', 'class.id')
            ->where('class.program_id', $programId)
            ->whereNull('class.deleted_at')
            ->where('class.loai_hinh_hoc', 'LIKE', '%truc_tuyen%');

        if (!Schema::hasColumn('table_center_lophocphan', 'programs_json')) {
            return (int) $query->count();
        }

        $sessions = DB::table('table_center_online_session AS online_session')
            ->join('table_center_lophocphan AS class', 'online_session.center_lhp_id', '=', 'class.id')
            ->whereNull('class.deleted_at')
            ->where('class.loai_hinh_hoc', 'LIKE', '%truc_tuyen%')
            ->where(function ($builder) use ($programId) {
                $builder->where('class.program_id', $programId)
                    ->orWhereNotNull('class.programs_json');
            })
            ->get(['class.program_id', 'class.programs_json']);

        return $sessions->filter(function ($session) use ($programId) {
            if ((int) $session->program_id === $programId) {
                return true;
            }

            $programs = json_decode((string) $session->programs_json, true);

            if (!is_array($programs)) {
                return false;
            }

            return in_array($programId, array_map('intval', $programs), true);
        })->count();
    }

    /**
     * Get the aggregate counts displayed on a program detail page.
     *
     * @param int $programId
     *
     * @return array
     */
    public function getProgramDetailCounts(int $programId): array
    {
        $classIds = $this->getProgramClassIds($programId);

        return [
            'subject_count' => DB::table('table_center_program_hocphan')
                ->where('program_id', $programId)
                ->count(),
            'cdr_count' => DB::table('table_center_program_cdr')
                ->where('program_id', $programId)
                ->count(),
            'class_count' => $classIds->count(),
            'student_count' => $classIds->isEmpty()
                ? 0
                : DB::table('table_center_sv_lophocphan')
                    ->whereIn('center_lhp_id', $classIds)
                    ->distinct()
                    ->count('masv'),
        ];
    }

    /**
     * Get subject session data used to build program content statistics.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getProgramSubjectSessions(int $programId): Collection
    {
        return DB::table('table_center_program_hocphan AS ph')
            ->join('table_center_monhoc AS m', 'ph.id_hocphan', '=', 'm.id')
            ->where('ph.program_id', $programId)
            ->get([
                'm.ten_monhoc',
                DB::raw('COALESCE(ph.sessions_json, m.sessions_json) AS sessions_json'),
            ]);
    }

    /**
     * Count standalone exams assigned to a program.
     *
     * @param int $programId
     *
     * @return int
     */
    public function countProgramStandaloneExams(int $programId): int
    {
        try {
            return DB::table('table_center_program_exam')
                ->where('program_id', $programId)
                ->count();
        } catch (Exception $exception) {
            return 0;
        }
    }

    /**
     * Get IDs of active classes assigned to a program.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getProgramClassIds(int $programId): Collection
    {
        return DB::table('table_center_lophocphan')
            ->where('program_id', $programId)
            ->whereNull('deleted_at')
            ->pluck('id');
    }

    /**
     * Get courses linked through the legacy JSON program field.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getLegacyProgramLinkedCourses(int $programId): Collection
    {
        return DB::table('table_center_khoa_hoc AS kh')
            ->where('kh.program_id', 'LIKE', '%"' . $programId . '"%')
            ->whereNull('kh.deleted_at')
            ->orderByDesc('kh.id')
            ->get([
                'kh.id',
                'kh.ten',
                'kh.trang_thai',
                'kh.hoc_phi',
                'kh.ngay_bat_dau',
                'kh.ngay_ket_thuc',
            ]);
    }

    /**
     * Get active lecture counts keyed by subject ID.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getProgramLectureCountsBySubject(int $programId): Collection
    {
        return DB::table('table_center_baigiang AS b')
            ->join('table_center_program_hocphan AS ph', 'b.monhoc_id', '=', 'ph.id_hocphan')
            ->where('ph.program_id', $programId)
            ->where('b.is_active', 1)
            ->select('b.monhoc_id', DB::raw('COUNT(DISTINCT b.id) AS total'))
            ->groupBy('b.monhoc_id')
            ->pluck('total', 'monhoc_id');
    }

    /**
     * Get active classes shown on a program detail page.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getProgramClasses(int $programId): Collection
    {
        return DB::table('table_center_lophocphan AS lhp')
            ->where('lhp.program_id', $programId)
            ->whereNull('lhp.deleted_at')
            ->orderByDesc('lhp.id')
            ->get([
                'lhp.id',
                'lhp.ten_lop',
                'lhp.ma_lop',
                'lhp.program_id',
                'lhp.ngay_bat_dau',
                'lhp.ngay_ket_thuc',
                'lhp.trang_thai',
                'lhp.phong',
                'lhp.so_luong_toi_da',
                DB::raw('(SELECT COUNT(*) FROM table_center_sv_lophocphan WHERE center_lhp_id = lhp.id) AS sv_count'),
            ]);
    }

    /**
     * Get students enrolled in active classes of a program.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getProgramStudents(int $programId): Collection
    {
        $classIds = $this->getProgramClassIds($programId);

        if ($classIds->isEmpty()) {
            return collect();
        }

        return DB::table('table_center_sv_lophocphan AS sv')
            ->join('table_sinhvien AS s', 'sv.masv', '=', 's.masv')
            ->leftJoin('table_center_lophocphan AS lhp', 'sv.center_lhp_id', '=', 'lhp.id')
            ->whereIn('sv.center_lhp_id', $classIds)
            ->orderBy('s.masv')
            ->get([
                's.masv',
                DB::raw("CONCAT(s.hodem, ' ', s.ten) AS ho_ten"),
                'lhp.ten_lop',
                'sv.trang_thai',
            ]);
    }

    /**
     * Get standalone exams assigned to a program.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getProgramStandaloneExams(int $programId): Collection
    {
        try {
            return DB::table('table_center_program_exam AS pe')
                ->join('table_center_exam AS dt', 'pe.exam_id', '=', 'dt.id')
                ->where('pe.program_id', $programId)
                ->orderBy('pe.thu_tu')
                ->get([
                    'dt.id',
                    'pe.exam_id',
                    'dt.title AS ten',
                    'dt.duration_minutes AS thoi_gian_phut',
                    'pe.thu_tu',
                ]);
        } catch (Exception $exception) {
            return collect();
        }
    }

    /**
     * Get roadmap data: list of subjects with their document files and lesson list.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getProgramRoadmap(int $programId): Collection
    {
        return DB::table('table_center_program_hocphan AS ph')
            ->join('table_center_monhoc AS m', 'ph.id_hocphan', '=', 'm.id')
            ->where('ph.program_id', $programId)
            ->orderBy('ph.thu_tu')
            ->get([
                'm.id',
                'm.ten_monhoc',
                DB::raw('COALESCE(ph.giao_trinh_files, m.giao_trinh_files) AS giao_trinh_files'),
                DB::raw('COALESCE(ph.sessions_json, m.sessions_json) as sessions_json'),
            ]);
    }

    /**
     * Get active lessons grouped by subject for a program roadmap.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getProgramRoadmapLessons(int $programId): Collection
    {
        return DB::table('table_center_baigiang AS b')
            ->join('table_center_program_hocphan AS ph', 'b.monhoc_id', '=', 'ph.id_hocphan')
            ->where('ph.program_id', $programId)
            ->where('b.is_active', 1)
            ->orderBy('b.monhoc_id')
            ->orderBy('b.id')
            ->get([
                'b.id',
                'b.monhoc_id',
                'b.ten',
                'b.mo_ta',
                'b.file_path',
                'b.file_name',
                'b.url',
            ]);
    }

    /**
     * Get public materials attached to subjects in a program.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getProgramRoadmapMaterials(int $programId): Collection
    {
        return DB::table('table_center_tailieu AS t')
            ->join('table_center_program_hocphan AS ph', 't.monhoc_id', '=', 'ph.id_hocphan')
            ->where('ph.program_id', $programId)
            ->where('t.is_public', 1)
            ->whereNotNull('t.file_path')
            ->get([
                't.monhoc_id',
                't.file_path',
                't.file_name',
            ]);
    }

    /**
     * Get resources used by the program creation wizard.
     *
     * @param int|null $selectedCertTemplateId
     *
     * @return array
     */
    public function getProgramCreateResources(?int $selectedCertTemplateId = null): array
    {
        return [
            'categories' => $this->getActiveProgramCategories(),
            'certTemplates' => DB::table('table_center_cert_template')
                ->where(function ($query) use ($selectedCertTemplateId) {
                    $query->where('visibility', 'public');

                    if (!empty($selectedCertTemplateId)) {
                        $query->orWhere('id', $selectedCertTemplateId);
                    }
                })
                ->orderBy('id')
                ->get($this->existingColumns('table_center_cert_template', ['id', 'ten', 'html_content', 'orientation', 'paper_size', 'visibility', 'template_file_path', 'coordinates_json'])),
            'allBaiGiang' => DB::table('table_center_baigiang')
                ->where('is_active', 1)->orderBy('ten')
                ->get($this->existingColumns('table_center_baigiang', ['id', 'ten', 'mo_ta', 'loai', 'url', 'file_path', 'file_name', 'duration_seconds', 'monhoc_id', 'program_id', 'is_active'])),
            'allTaiLieu' => DB::table('table_center_tailieu')
                ->orderBy('ten')
                ->get($this->existingColumns('table_center_tailieu', ['id', 'ten', 'mo_ta', 'loai', 'payload', 'file_path', 'file_name', 'file_size', 'monhoc_id', 'program_id', 'is_public'])),
            'allDeThi' => DB::table('table_center_de_thi')
                ->where('is_active', 1)->orderBy('ten')
                ->get($this->existingColumns('table_center_de_thi', ['id', 'ten', 'mo_ta', 'monhoc_id', 'thoi_gian_phut', 'so_cau', 'diem_toi_da', 'loai', 'is_active'])),
            'allCenterExams' => DB::table('table_center_exam')
                ->where('status', 'published')->orderBy('title')
                ->select($this->existingColumns('table_center_exam', ['id', 'title AS ten', 'description', 'duration_minutes', 'status']))->get(),
            'allCenterExamLibrary' => DB::table('table_center_exam')
                ->whereIn('status', ['draft', 'published'])->orderBy('title')
                ->select($this->existingColumns('table_center_exam', ['id', 'title AS ten', 'description', 'duration_minutes', 'status']))->get(),
            'allBaiTap' => DB::table('table_center_bai_tap')
                ->when(
                    Schema::hasColumn('table_center_bai_tap', 'is_program_snapshot'),
                    fn ($query) => $query->where('is_program_snapshot', false)
                )
                ->orderBy('ten')
                ->get($this->existingColumns('table_center_bai_tap', ['id', 'ten', 'mo_ta', 'center_lhp_id', 'monhoc_id', 'ngay_giao', 'han_nop', 'file_path', 'file_name', 'trang_thai'])),
            'allHocPhan' => DB::table('table_center_monhoc')
                ->orderBy('ten_monhoc')
                ->select($this->existingColumns('table_center_monhoc', ['id', 'ma_monhoc AS mahocphan', 'ten_monhoc AS tenhocphan', 'so_tin_chi AS soTC', 'sessions_json', 'giao_trinh_files']))
                ->get()->toArray(),
            'subjects' => DB::table('table_center_monhoc')->orderBy('ten_monhoc')->get(['id', 'ten_monhoc'])->toArray(),
            'allKhaoSatMau' => $this->getActiveKhaoSatMau(),
        ];
    }

    /**
     * Get surveys configured for a program.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getProgramSurveysByProgramId(int $programId): Collection
    {
        return DB::table('table_center_program_survey AS ps')
            ->join('khaosat_mau AS ks', 'ps.survey_id', '=', 'ks.id')
            ->where('ps.program_id', $programId)
            ->orderBy('ps.thu_tu')
            ->select('ps.survey_id', 'ks.tenmau')
            ->get();
    }

    /**
     * Sync surveys for a program.
     *
     * @param int $programId
     * @param array $surveyIds
     *
     * @return void
     */
    public function syncProgramSurveys(int $programId, array $surveyIds): void
    {
        DB::table('table_center_program_survey')->where('program_id', $programId)->delete();

        if (empty($surveyIds)) {
            return;
        }

        try {
            foreach ($surveyIds as $order => $surveyId) {
                DB::table('table_center_program_survey')->insert([
                    'program_id' => $programId,
                    'survey_id' => (int)$surveyId,
                    'thu_tu' => $order + 1,
                    'created_at' => now(),
                ]);
            }
        } catch (Exception $e) {
        }
    }

    /**
     * Check whether de thi table has phan bo de column.
     *
     * @return bool
     */
    public function hasDeThiPhanBoDeColumn(): bool
    {
        return Schema::hasColumn('table_center_de_thi', 'phan_bo_de');
    }

    /**
     * Merge difficulty distribution columns into de thi payload when available.
     *
     * @param array $payload
     * @param string $doKho
     * @param int $soCau
     *
     * @return array
     */
    public function withDeThiDistribution(array $payload, string $doKho, int $soCau): array
    {
        if (!$this->hasDeThiPhanBoDeColumn()) {
            return $payload;
        }

        if (CenterQuestionBankConstants::DIFFICULTY_DE === $doKho) {
            $payload['phan_bo_de'] = $soCau;
            $payload['phan_bo_tb'] = 0;
            $payload['phan_bo_kho'] = 0;
        } elseif (CenterQuestionBankConstants::DIFFICULTY_KHO === $doKho) {
            $payload['phan_bo_de'] = 0;
            $payload['phan_bo_tb'] = 0;
            $payload['phan_bo_kho'] = $soCau;
        } else {
            $payload['phan_bo_de'] = (int)ceil($soCau * 0.3);
            $payload['phan_bo_tb'] = (int)ceil($soCau * 0.5);
            $payload['phan_bo_kho'] = max(0, $soCau - $payload['phan_bo_de'] - $payload['phan_bo_tb']);
        }

        return $payload;
    }

    /**
     * Insert a new de thi record and return its ID.
     *
     * @param array $data
     *
     * @return int
     */
    public function insertDeThi(array $data): int
    {
        return (int)DB::table('table_center_de_thi')->insertGetId($data);
    }

    /**
     * Get media source IDs already pinned in a program curriculum.
     *
     * @param int $programId
     *
     * @return array
     */
    public function getPinnedLectureIds(int $programId): array
    {
        $ids = [];

        foreach (DB::table('table_center_program_hocphan')->where('program_id', $programId)->pluck('sessions_json') as $sessionsJson) {
            $sessions = json_decode((string)$sessionsJson, true);

            foreach (is_array($sessions) ? $sessions : [] as $session) {
                $items = is_array($session) ? ($session['comps'] ?? $session['items'] ?? []) : [];

                foreach (is_array($items) ? $items : [] as $item) {
                    if (is_array($item) && !empty($item['program_copy']) && !empty($item['sourceId'])) {
                        $ids[(int)$item['sourceId']] = true;
                    }
                }
            }
        }

        return $ids;
    }

    /**
     * Get homework IDs owned by a program.
     *
     * @param int $programId
     *
     * @return array
     */
    public function getProgramOwnedHomeworkIds(int $programId): array
    {
        return DB::table('table_center_bai_tap')
            ->where('program_id', $programId)
            ->pluck('id')
            ->mapWithKeys(fn ($id) => [(int)$id => true])
            ->all();
    }

    /**
     * Get library lectures indexed by their IDs.
     *
     * @param array $ids
     *
     * @return array
     */
    public function getLecturesByIds(array $ids): array
    {
        if ([] === $ids) {
            return [];
        }

        return DB::table('table_center_baigiang')
            ->whereIn('id', array_values(array_unique($ids)))
            ->get()
            ->keyBy('id')
            ->all();
    }

    /**
     * Find a library lecture by its type and URL.
     *
     * @param string $type
     * @param string $url
     *
     * @return object|null
     */
    public function findLectureByTypeAndUrl(string $type, string $url): ?object
    {
        return DB::table('table_center_baigiang')
            ->where('loai', $type)
            ->where('url', $url)
            ->first();
    }

    /**
     * Save a lecture record for one program curriculum.
     *
     * @param array $data
     *
     * @return int
     */
    public function insertProgramLecture(array $data): int
    {
        return (int)DB::table('table_center_baigiang')->insertGetId($data);
    }

    /**
     * Keep resource queries compatible with deployed schema variants.
     *
     * @param string $table
     * @param array $columns
     *
     * @return array
     */
    private function existingColumns(string $table, array $columns): array
    {
        return array_values(array_filter($columns, function (string $column) use ($table): bool {
            $columnName = str_contains($column, ' AS ')
                ? trim(explode(' AS ', $column, 2)[0])
                : $column;

            return Schema::hasColumn($table, $columnName);
        }));
    }

    /**
     * Resolve all programs assigned to a class.
     *
     * @param object $class
     *
     * @return array
     */
    private function resolveClassProgramIds(object $class): array
    {
        $programIds = [];
        $primaryProgramId = (int)($class->program_id ?? 0);

        if ($primaryProgramId > 0) {
            $programIds[] = $primaryProgramId;
        }

        $assignedPrograms = json_decode((string)($class->programs_json ?? ''), true);

        if (is_array($assignedPrograms)) {
            if (isset($assignedPrograms['id']) || isset($assignedPrograms['program_id'])) {
                $assignedPrograms = [$assignedPrograms];
            }

            foreach ($assignedPrograms as $assignedProgram) {
                $programId = is_array($assignedProgram)
                    ? (int)($assignedProgram['id'] ?? $assignedProgram['program_id'] ?? 0)
                    : (int)$assignedProgram;

                if ($programId > 0) {
                    $programIds[] = $programId;
                }
            }
        }

        return array_values(array_unique($programIds));
    }
}
