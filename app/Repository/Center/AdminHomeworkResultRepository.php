<?php

namespace App\Repository\Center;

use App\Constants\CenterHomeworkConstants;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Throwable;

class AdminHomeworkResultRepository
{
    /**
     * Get all submissions grouped by student.
     *
     * @param string|null $search
     * @param int|null $lopHocId
     * @param int|null $baiTapId
     * @param string|null $trangThai
     * @param string|null $homeworkSource
     *
     * @return Collection
     */
    public function getGroupedSubmissions(?string $search = null, ?int $lopHocId = null, ?int $baiTapId = null, ?string $trangThai = null, ?string $homeworkSource = null): Collection
    {
        $enrollmentClassMap = $this->buildEnrollmentProgramClassMap();
        $modernRows = CenterHomeworkConstants::SOURCE_LEGACY === $homeworkSource
            ? collect()
            : $this->getModernSubmissions($search, $lopHocId, $baiTapId, $trangThai, $enrollmentClassMap);
        $legacyRows = CenterHomeworkConstants::SOURCE_MODERN === $homeworkSource
            ? collect()
            : $this->getLegacySubmissions($search, $lopHocId, $baiTapId, $trangThai);
        $rows = $modernRows->concat($legacyRows);

        return $rows
            ->groupBy('masv')
            ->map(function (Collection $items, string $masv) {
                $first = $items->first();
                $submissions = $items->map(function (object $item) {
                    $homeworkTitle = $item->ten_baitap;

                    if (empty($homeworkTitle)) {
                        $homeworkTitle = null === $item->matched_homework_id && !empty($item->homework_id)
                            ? CenterHomeworkConstants::MISSING_HOMEWORK_LABEL . ' (#' . $item->homework_id . ')'
                            : 'Chưa cập nhật';
                    }

                    $resolvedTenLop = !empty($item->ten_lop) && !in_array($item->ten_lop, ['Chưa xác định lớp', 'Chưa xác định'], true)
                        ? (string)$item->ten_lop
                        : $this->resolveFallbackClassDisplayName($item);

                    return [
                        'id' => $item->id,
                        'ten_baitap' => $homeworkTitle,
                        'ten_lop' => $resolvedTenLop,
                        'ma_lop' => $item->ma_lop,
                        'source' => $item->source,
                        'file_dinh_kem' => $item->file_dinh_kem,
                        'diem' => $item->diem,
                        'nhan_xet' => $item->nhan_xet,
                        'ngay_nop' => $item->ngay_nop,
                        'ngay_cham' => $item->ngay_cham,
                        'created_at' => $item->created_at,
                    ];
                })->values();

                return [
                    'masv' => $masv,
                    'ten_hoc_vien' => $this->resolveStudentName($first),
                    'total_submitted' => $items->count(),
                    'total_graded' => $items->whereNotNull('diem')->count(),
                    'submissions' => $submissions,
                    'class_groups' => $this->buildClassGroups($submissions),
                    'latest_submitted_at' => $items->max(function (object $item) {
                        return $item->ngay_nop ?? $item->created_at;
                    }),
                ];
            })
            ->sortByDesc('latest_submitted_at')
            ->values();
    }

    /**
     * Fetch a single legacy submission with joined student and homework data.
     *
     * @param int $submissionId
     *
     * @return object|null
     */
    public function getLegacySubmissionDetail(int $submissionId): ?object
    {
        if (!Schema::hasTable('table_center_baitap_nop') || !Schema::hasTable('table_center_baitap')) {
            return null;
        }

        return DB::table('table_center_baitap_nop AS n')
            ->leftJoin('table_center_baitap AS bt', 'n.baitap_id', '=', 'bt.id')
            ->leftJoin('table_center_lophocphan AS l', 'bt.center_lhp_id', '=', 'l.id')
            ->leftJoin(
                'table_sinhvien AS sv',
                DB::raw('n.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('sv.masv COLLATE utf8mb4_unicode_ci')
            )
            ->where('n.id', $submissionId)
            ->select(
                'n.id',
                'n.baitap_id AS bai_tap_id',
                'n.masv',
                'n.noi_dung_bai_lam',
                'n.file_dinh_kem',
                'n.diem',
                'n.nhan_xet',
                'n.ngay_nop',
                'n.created_at',
                DB::raw('COALESCE(sv.ten, n.masv) AS ten'),
                DB::raw("COALESCE(sv.hodem, '') AS hodem"),
                'bt.id AS matched_homework_id',
                'bt.tieu_de AS tieu_de',
                'bt.noi_dung AS homework_description',
                'bt.file_dinh_kem AS homework_file_path',
                'l.ten_lop',
                'l.ma_lop'
            )
            ->first();
    }

    /**
     * @return Collection
     */
    /**
     * Get class options for dropdown filter.
     *
     * @return array
     */
    public function getClassFilterOptions(): array
    {
        if (!Schema::hasTable('table_center_lophocphan')) {
            return [];
        }

        return DB::table('table_center_lophocphan')
            ->select('id', 'ten_lop', 'ma_lop')
            ->orderBy('ten_lop')
            ->get()
            ->map(function (object $row) {
                $label = $row->ten_lop . (!empty($row->ma_lop) ? ' (' . $row->ma_lop . ')' : '');

                return [
                    'value' => (string)$row->id,
                    'label' => $label,
                    'title' => $label,
                    'attributes' => [],
                ];
            })
            ->toArray();
    }

    /**
     * Get homework options for dropdown filter.
     *
     * @return array
     */
    public function getHomeworkFilterOptions(): array
    {
        $rows = collect();

        if (Schema::hasTable('table_center_bai_tap')) {
            $rows = DB::table('table_center_bai_tap')
                ->select('id', 'ten AS tieu_de')
                ->orderBy('ten')
                ->get()
                ->map(function (object $row) {
                    $row->source = CenterHomeworkConstants::SOURCE_MODERN;

                    return $row;
                });
        }

        if (Schema::hasTable('table_center_baitap')) {
            $legacyRows = DB::table('table_center_baitap')
                ->select('id', 'tieu_de')
                ->orderBy('tieu_de')
                ->get()
                ->map(function (object $row) {
                    $row->source = CenterHomeworkConstants::SOURCE_LEGACY;

                    return $row;
                });
            $rows = $rows->concat($legacyRows);
        }

        return $rows
            ->map(function (object $row) {
                $label = $row->tieu_de ?: ('Bài tập #' . $row->id);

                if (CenterHomeworkConstants::SOURCE_LEGACY === $row->source) {
                    $label .= ' (Dữ liệu cũ)';
                }

                return [
                    'value' => $row->source . ':' . $row->id,
                    'label' => $label,
                    'title' => $label,
                    'attributes' => [],
                ];
            })
            ->toArray();
    }

    /**
     * Get submissions from the current homework tables.
     *
     * @param string|null $search
     * @param int|null $lopHocId
     * @param int|null $baiTapId
     * @param string|null $trangThai
     * @param Collection|null $enrollmentClassMap
     *
     * @return Collection
     */
    private function getModernSubmissions(?string $search = null, ?int $lopHocId = null, ?int $baiTapId = null, ?string $trangThai = null, ?Collection $enrollmentClassMap = null): Collection
    {
        if (!Schema::hasTable('table_center_bai_tap_nop') || !Schema::hasTable('table_center_bai_tap')) {
            return collect();
        }

        $enrollmentClassMap ??= collect();

        $query = DB::table('table_center_bai_tap_nop AS n')
            ->leftJoin('table_center_bai_tap AS bt', 'n.bai_tap_id', '=', 'bt.id');

        if (Schema::hasColumn('table_center_bai_tap_nop', 'center_lhp_id')) {
            $query->leftJoin('table_center_lophocphan AS l', function ($join) {
                $join->whereRaw('l.id = COALESCE(n.center_lhp_id, bt.center_lhp_id)');
            });
        } else {
            $query->leftJoin('table_center_lophocphan AS l', 'bt.center_lhp_id', '=', 'l.id');
        }

        $query->leftJoin('table_center_khoa_hoc AS kh', 'l.khoa_hoc_id', '=', 'kh.id')
            ->leftJoin('table_center_program AS p', 'bt.program_id', '=', 'p.id')
            ->leftJoin('table_center_program AS lp', 'l.program_id', '=', 'lp.id')
            ->leftJoin('table_center_program AS kp', 'kh.program_id', '=', 'kp.id')
            ->leftJoin(
                'table_sinhvien AS sv',
                DB::raw('n.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('sv.masv COLLATE utf8mb4_unicode_ci')
            );

        $subjectProgramSql = $this->buildSubjectProgramSql('bt', 'table_center_bai_tap');
        $resolvedProgramSql = "COALESCE(bt.program_id, l.program_id, kh.program_id, {$subjectProgramSql})";
        $courseFallbackSql = $this->buildCourseFallbackSql($resolvedProgramSql);
        $programFallbackSql = "COALESCE(p.ten, lp.ten, kp.ten, {$this->buildSubjectProgramNameSql('bt', 'table_center_bai_tap')})";
        $subjectFallbackSql = $this->buildSubjectFallbackSql('bt', 'table_center_bai_tap');

        $selectCols = [
            'n.id',
            'n.bai_tap_id AS homework_id',
            'n.masv',
            'n.file_dinh_kem',
            'n.diem',
            'n.nhan_xet',
            'n.ngay_nop',
            'n.ngay_cham',
            'n.created_at',
            'bt.id AS matched_homework_id',
            'bt.ten AS ten_baitap',
            'l.ten_lop',
            'l.ma_lop',
            'kh.ten AS class_course_name',
            'p.ten AS homework_program_name',
            DB::raw("{$resolvedProgramSql} AS resolved_program_id"),
            DB::raw("{$programFallbackSql} AS raw_program_name"),
            DB::raw("{$courseFallbackSql} AS raw_course_name"),
            DB::raw("{$subjectFallbackSql} AS raw_subject_name"),
            DB::raw("'modern' AS source"),
            DB::raw("TRIM(CONCAT(COALESCE(sv.hodem, ''), ' ', COALESCE(sv.ten, ''))) AS ten_hoc_vien"),
        ];

        if (Schema::hasTable('table_center_class_assignment_requests') && Schema::hasColumn('table_center_class_assignment_requests', 'course_name')) {
            $selectCols[] = DB::raw("(SELECT car.course_name FROM table_center_class_assignment_requests car WHERE car.masv = n.masv AND car.course_name IS NOT NULL AND car.course_name != '' AND car.trang_thai != 'cancelled' ORDER BY car.id DESC LIMIT 1) AS student_requested_course");
        }

        $query->select($selectCols)
            ->orderByDesc('n.ngay_nop')
            ->orderByDesc('n.created_at');

        $this->applyFilters($query, $search, $lopHocId, $baiTapId, $trangThai, 'modern');

        return $query->get()->map(function (object $item) use ($enrollmentClassMap) {
            if ($this->isDeterminedClassName($item->ten_lop ?? null)) {
                return $item;
            }

            if (!empty($item->resolved_program_id)) {
                $mappedClass = $enrollmentClassMap->get($this->buildEnrollmentMapKey((string)$item->masv, $item->resolved_program_id));

                if ($mappedClass) {
                    $item->ten_lop = $mappedClass['ten_lop'];
                    $item->ma_lop = $mappedClass['ma_lop'];

                    return $item;
                }
            }

            $item->ten_lop = $this->resolveFallbackClassDisplayName($item);
            $item->ma_lop = null;

            return $item;
        });
    }

    /**
     * Get submissions from legacy homework tables.
     *
     * @param string|null $search
     * @param int|null $lopHocId
     * @param int|null $baiTapId
     * @param string|null $trangThai
     *
     * @return Collection
     */
    private function getLegacySubmissions(?string $search = null, ?int $lopHocId = null, ?int $baiTapId = null, ?string $trangThai = null): Collection
    {
        if (!Schema::hasTable('table_center_baitap_nop') || !Schema::hasTable('table_center_baitap')) {
            return collect();
        }

        $subjectProgramSql = $this->buildSubjectProgramSql('bt', 'table_center_baitap');
        $resolvedProgramSql = "COALESCE(l.program_id, kh.program_id, {$subjectProgramSql})";
        $courseFallbackSql = $this->buildCourseFallbackSql($resolvedProgramSql);
        $programFallbackSql = "COALESCE(lp.ten, kp.ten, {$this->buildSubjectProgramNameSql('bt', 'table_center_baitap')})";
        $subjectFallbackSql = $this->buildSubjectFallbackSql('bt', 'table_center_baitap');

        $query = DB::table('table_center_baitap_nop AS n')
            ->leftJoin('table_center_baitap AS bt', 'n.baitap_id', '=', 'bt.id')
            ->leftJoin('table_center_lophocphan AS l', 'bt.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_center_khoa_hoc AS kh', 'l.khoa_hoc_id', '=', 'kh.id')
            ->leftJoin('table_center_program AS lp', 'l.program_id', '=', 'lp.id')
            ->leftJoin('table_center_program AS kp', 'kh.program_id', '=', 'kp.id')
            ->leftJoin(
                'table_sinhvien AS sv',
                DB::raw('n.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('sv.masv COLLATE utf8mb4_unicode_ci')
            )
            ->select(
                'n.id',
                'n.baitap_id AS homework_id',
                'n.masv',
                'n.file_dinh_kem',
                'n.diem',
                'n.nhan_xet',
                'n.ngay_nop',
                'n.ngay_cham',
                'n.created_at',
                'bt.id AS matched_homework_id',
                'bt.tieu_de AS ten_baitap',
                'l.ten_lop',
                'l.ma_lop',
                'kh.ten AS class_course_name',
                DB::raw("{$resolvedProgramSql} AS resolved_program_id"),
                DB::raw("{$programFallbackSql} AS raw_program_name"),
                DB::raw("{$courseFallbackSql} AS raw_course_name"),
                DB::raw("{$subjectFallbackSql} AS raw_subject_name"),
                DB::raw("'legacy' AS source"),
                DB::raw("TRIM(CONCAT(COALESCE(sv.hodem, ''), ' ', COALESCE(sv.ten, ''))) AS ten_hoc_vien")
            )
            ->orderByDesc('n.ngay_nop')
            ->orderByDesc('n.created_at');

        $this->applyFilters($query, $search, $lopHocId, $baiTapId, $trangThai, 'legacy');

        return $query->get()->map(function (object $item) {
            if ($this->isDeterminedClassName($item->ten_lop ?? null)) {
                return $item;
            }

            $item->ten_lop = $this->resolveFallbackClassDisplayName($item);
            $item->ma_lop = null;

            return $item;
        });
    }

    /**
     * @param object $submission
     *
     * @return string
     */
    private function resolveStudentName(object $submission): string
    {
        $name = trim((string)($submission->ten_hoc_vien ?? ''));

        return '' !== $name ? $name : 'Chua cap nhat hoc vien';
    }

    /**
     * @param Collection $submissions
     *
     * @return Collection
     */
    private function buildClassGroups(Collection $submissions): Collection
    {
        return $submissions
            ->groupBy(function (array $submission) {
                $tenLop = trim((string)($submission['ten_lop'] ?? ''));

                if ('' === $tenLop || in_array($tenLop, ['Chưa xác định lớp', 'Chưa xác định'], true)) {
                    $tenLop = 'Bài tập chung';
                }

                return $tenLop . '|' . ($submission['ma_lop'] ?: '');
            })
            ->map(function (Collection $items, string $groupKey) {
                [$tenLop, $maLop] = array_pad(explode('|', $groupKey, 2), 2, '');

                return [
                    'ten_lop' => $tenLop,
                    'ma_lop' => '' !== $maLop ? $maLop : null,
                    'total_submitted' => $items->count(),
                    'total_graded' => $items->whereNotNull('diem')->count(),
                    'latest_submitted_at' => $items->max(function (array $item) {
                        return $item['ngay_nop'] ?? $item['created_at'];
                    }),
                    'submissions' => $items->values(),
                ];
            })
            ->sortByDesc('latest_submitted_at')
            ->values();
    }

    /**
     * Build the program lookup SQL from a homework subject reference.
     *
     * @param string $homeworkAlias
     * @param string $homeworkTable
     *
     * @return string
     */
    private function buildSubjectProgramSql(string $homeworkAlias, string $homeworkTable): string
    {
        if (!Schema::hasTable('table_center_program_hocphan')) {
            return 'NULL';
        }

        $subjectColumns = [];

        foreach (['hocphan_id', 'monhoc_id'] as $column) {
            if (Schema::hasColumn($homeworkTable, $column)) {
                $subjectColumns[] = "NULLIF({$homeworkAlias}.{$column}, 0)";
            }
        }

        if (empty($subjectColumns)) {
            return 'NULL';
        }

        return '(SELECT ph.program_id FROM table_center_program_hocphan ph WHERE ph.id_hocphan = COALESCE('
            . implode(', ', $subjectColumns) . ') ORDER BY ph.id DESC LIMIT 1)';
    }

    /**
     * Build the program name lookup SQL from a homework subject reference.
     *
     * @param string $homeworkAlias
     * @param string $homeworkTable
     *
     * @return string
     */
    private function buildSubjectProgramNameSql(string $homeworkAlias, string $homeworkTable): string
    {
        $programSql = $this->buildSubjectProgramSql($homeworkAlias, $homeworkTable);

        if ('NULL' === $programSql) {
            return 'NULL';
        }

        return "(SELECT program.ten FROM table_center_program program WHERE program.id = {$programSql} LIMIT 1)";
    }

    /**
     * Build the course name lookup SQL from a resolved program expression.
     *
     * @param string $resolvedProgramSql
     *
     * @return string
     */
    private function buildCourseFallbackSql(string $resolvedProgramSql): string
    {
        $fallbacks = ['kh.ten'];

        if (Schema::hasTable('table_center_khoa_hoc_program')) {
            $fallbacks[] = "(SELECT piv_kh.ten FROM table_center_khoa_hoc piv_kh JOIN table_center_khoa_hoc_program piv_kp ON piv_kh.id = piv_kp.khoa_hoc_id WHERE piv_kp.program_id = {$resolvedProgramSql} AND piv_kh.deleted_at IS NULL ORDER BY piv_kh.id DESC LIMIT 1)";
        }

        $fallbacks[] = "(SELECT pkh.ten FROM table_center_khoa_hoc pkh WHERE pkh.program_id = {$resolvedProgramSql} AND pkh.deleted_at IS NULL ORDER BY pkh.id DESC LIMIT 1)";

        return 'COALESCE(' . implode(', ', $fallbacks) . ')';
    }

    /**
     * Check if a class string is an actual determined class name.
     *
     * @param string|null $tenLop
     *
     * @return bool
     */
    private function isDeterminedClassName(?string $tenLop): bool
    {
        $name = trim((string)$tenLop);

        return '' !== $name
            && 'Chưa xác định lớp' !== $name
            && 'Chưa xác định' !== $name
            && 'Bài tập chung' !== $name
            && !str_starts_with($name, 'Chương trình:')
            && !str_starts_with($name, 'Khóa học:')
            && !str_starts_with($name, 'Môn:');
    }

    /**
     * Resolve fallback class display name using course, program, or subject name.
     *
     * @param object $item
     *
     * @return string
     */
    private function resolveFallbackClassDisplayName(object $item): string
    {
        $classCourseName = trim((string)($item->class_course_name ?? ''));
        $homeworkProgramName = trim((string)($item->homework_program_name ?? ''));
        $studentCourseName = trim((string)($item->student_requested_course ?? ''));
        $rawCourseName = trim((string)($item->raw_course_name ?? ''));
        $rawProgramName = trim((string)($item->raw_program_name ?? ''));
        $rawSubjectName = trim((string)($item->raw_subject_name ?? $item->subject_name ?? ''));

        if ('' !== $homeworkProgramName && '' === $classCourseName && '' === $studentCourseName) {
            return $this->formatProgramDisplay($homeworkProgramName);
        }

        $chosenCourse = '' !== $classCourseName ? $classCourseName : ('' !== $studentCourseName ? $studentCourseName : $rawCourseName);

        if ('' !== $chosenCourse) {
            return $this->formatCourseDisplay($chosenCourse);
        }

        $chosenProgram = '' !== $homeworkProgramName ? $homeworkProgramName : $rawProgramName;

        if ('' !== $chosenProgram) {
            return $this->formatProgramDisplay($chosenProgram);
        }

        if ('' !== $rawSubjectName) {
            return $this->formatSubjectDisplay($rawSubjectName);
        }

        return 'Bài tập chung';
    }

    /**
     * Format course name with display prefix.
     *
     * @param string $name
     *
     * @return string
     */
    private function formatCourseDisplay(string $name): string
    {
        $trimmed = trim($name);

        if ('' === $trimmed) {
            return '';
        }

        if (str_starts_with($trimmed, 'Khóa học:')) {
            return $trimmed;
        }

        if (str_starts_with($trimmed, 'Khóa học ')) {
            return 'Khóa học: ' . trim(mb_substr($trimmed, mb_strlen('Khóa học ')));
        }

        return 'Khóa học: ' . $trimmed;
    }

    /**
     * Format program name with display prefix.
     *
     * @param string $name
     *
     * @return string
     */
    private function formatProgramDisplay(string $name): string
    {
        $trimmed = trim($name);

        if ('' === $trimmed) {
            return '';
        }

        if (str_starts_with($trimmed, 'Chương trình:')) {
            return $trimmed;
        }

        if (str_starts_with($trimmed, 'Chương trình ')) {
            return 'Chương trình: ' . trim(mb_substr($trimmed, mb_strlen('Chương trình ')));
        }

        return 'Chương trình: ' . $trimmed;
    }

    /**
     * Format subject name with display prefix.
     *
     * @param string $name
     *
     * @return string
     */
    private function formatSubjectDisplay(string $name): string
    {
        $trimmed = trim($name);

        if ('' === $trimmed) {
            return '';
        }

        $clean = $trimmed;

        if (str_starts_with($clean, 'Môn học:')) {
            $clean = trim(mb_substr($clean, mb_strlen('Môn học:')));
        } elseif (str_starts_with($clean, 'Môn học ')) {
            $clean = trim(mb_substr($clean, mb_strlen('Môn học ')));
        } elseif (str_starts_with($clean, 'Học phần:')) {
            $clean = trim(mb_substr($clean, mb_strlen('Học phần:')));
        } elseif (str_starts_with($clean, 'Học phần ')) {
            $clean = trim(mb_substr($clean, mb_strlen('Học phần ')));
        } elseif (str_starts_with($clean, 'Môn:')) {
            $clean = trim(mb_substr($clean, mb_strlen('Môn:')));
        } elseif (str_starts_with($clean, 'Môn ')) {
            $clean = trim(mb_substr($clean, mb_strlen('Môn ')));
        }

        if ('' === $clean) {
            return '';
        }

        return 'Môn: ' . $clean;
    }

    /**
     * Build the subject or course unit name lookup SQL from homework references.
     *
     * @param string $homeworkAlias
     * @param string $homeworkTable
     *
     * @return string
     */
    private function buildSubjectFallbackSql(string $homeworkAlias, string $homeworkTable): string
    {
        $fallbacks = [];

        if (Schema::hasTable('table_center_monhoc') && Schema::hasColumn('table_center_monhoc', 'ten_monhoc')) {
            $cols = [];

            foreach (['monhoc_id', 'hocphan_id'] as $col) {
                if (Schema::hasColumn($homeworkTable, $col)) {
                    $cols[] = "NULLIF({$homeworkAlias}.{$col}, 0)";
                }
            }

            if (!empty($cols)) {
                $coalesce = 1 === count($cols) ? $cols[0] : 'COALESCE(' . implode(', ', $cols) . ')';
                $fallbacks[] = "(SELECT cmh.ten_monhoc FROM table_center_monhoc cmh WHERE cmh.id = {$coalesce} LIMIT 1)";
            }
        }

        if (Schema::hasTable('table_hocphan') && Schema::hasColumn('table_hocphan', 'tenhocphan')) {
            $hpCols = [];

            foreach (['hocphan_id', 'monhoc_id'] as $col) {
                if (Schema::hasColumn($homeworkTable, $col)) {
                    $hpCols[] = "NULLIF({$homeworkAlias}.{$col}, 0)";
                }
            }

            if (Schema::hasTable('table_center_lophocphan') && Schema::hasColumn('table_center_lophocphan', 'id_hocphan')) {
                $hpCols[] = 'NULLIF(l.id_hocphan, 0)';
            }

            if (!empty($hpCols)) {
                $coalesceHp = 1 === count($hpCols) ? $hpCols[0] : 'COALESCE(' . implode(', ', $hpCols) . ')';
                $fallbacks[] = "(SELECT hp.tenhocphan FROM table_hocphan hp WHERE hp.id = {$coalesceHp} LIMIT 1)";
            }
        }

        if (Schema::hasColumn($homeworkTable, 'hocphan_noidung_id')
            && Schema::hasTable('table_hocphan_noidung')
            && Schema::hasTable('table_hocphan')
            && Schema::hasColumn('table_hocphan_noidung', 'id_hocphan')
            && Schema::hasColumn('table_hocphan', 'tenhocphan')) {
            $fallbacks[] = "(SELECT hp.tenhocphan FROM table_hocphan_noidung nd JOIN table_hocphan hp ON nd.id_hocphan = hp.id WHERE nd.id = {$homeworkAlias}.hocphan_noidung_id LIMIT 1)";
        }

        if (empty($fallbacks)) {
            return 'NULL';
        }

        return 1 === count($fallbacks) ? $fallbacks[0] : 'COALESCE(' . implode(', ', $fallbacks) . ')';
    }

    /**
     * @param object $query
     * @param string|null $search
     * @param int|null $lopHocId
     * @param int|null $baiTapId
     * @param string|null $trangThai
     * @param string $source
     *
     * @return void
     */
    private function applyFilters(object $query, ?string $search, ?int $lopHocId = null, ?int $baiTapId = null, ?string $trangThai = null, string $source = 'modern'): void
    {
        $keyword = null !== $search ? trim($search) : '';

        if ('' !== $keyword) {
            $like = '%' . $keyword . '%';
            $query->where(function ($subQuery) use ($like) {
                $subQuery->where('n.masv', 'LIKE', $like)
                    ->orWhere(DB::raw("TRIM(CONCAT(COALESCE(sv.hodem, ''), ' ', COALESCE(sv.ten, '')))"), 'LIKE', $like);
            });
        }

        if (null !== $lopHocId && $lopHocId > 0) {
            $query->where(function ($subQuery) use ($lopHocId, $source) {
                $subQuery->where('bt.center_lhp_id', $lopHocId)
                    ->orWhere('l.id', $lopHocId);

                if ('modern' === $source && Schema::hasColumn('table_center_bai_tap_nop', 'center_lhp_id')) {
                    $subQuery->orWhere('n.center_lhp_id', $lopHocId);
                }
            });
        }

        if (null !== $baiTapId && $baiTapId > 0) {
            if ('modern' === $source) {
                $query->where(function ($subQuery) use ($baiTapId) {
                    $subQuery->where('n.bai_tap_id', $baiTapId)
                        ->orWhere('bt.id', $baiTapId);
                });
            } else {
                $query->where(function ($subQuery) use ($baiTapId) {
                    $subQuery->where('n.baitap_id', $baiTapId)
                        ->orWhere('bt.id', $baiTapId);
                });
            }
        }

        if ('da_cham' === $trangThai) {
            $query->whereNotNull('n.diem');
        } elseif ('cho_cham' === $trangThai) {
            $query->whereNull('n.diem');
        }
    }

    /**
     * @return Collection
     */
    private function buildEnrollmentProgramClassMap(): Collection
    {
        if (!Schema::hasTable('table_center_sv_lophocphan') || !Schema::hasTable('table_center_lophocphan')) {
            return collect();
        }

        return DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_center_lophocphan AS l', 'sl.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_center_khoa_hoc AS kh', 'l.khoa_hoc_id', '=', 'kh.id')
            ->where('sl.trang_thai', 0)
            ->whereRaw('COALESCE(l.program_id, kh.program_id) IS NOT NULL')
            ->select(
                'sl.masv',
                'sl.created_at',
                'l.ten_lop',
                'l.ma_lop',
                DB::raw('COALESCE(l.program_id, kh.program_id) AS resolved_program_id')
            )
            ->orderByDesc('sl.created_at')
            ->get()
            ->groupBy(function (object $item) {
                return $this->buildEnrollmentMapKey((string)$item->masv, $item->resolved_program_id);
            })
            ->map(function (Collection $items) {
                $first = $items->first();

                return [
                    'ten_lop' => $first->ten_lop,
                    'ma_lop' => $first->ma_lop,
                ];
            });
    }

    /**
     * @param string $masv
     * @param mixed $programId
     *
     * @return string
     */
    private function buildEnrollmentMapKey(string $masv, mixed $programId): string
    {
        return $masv . '|' . (string)$programId;
    }

    /**
     * Delete associated attachment and audio recording files from storage.
     *
     * @param object $submission
     *
     * @return void
     */
    private function deleteSubmissionFiles(object $submission): void
    {
        $filesToDelete = collect();

        $mainFile = $submission->file_dinh_kem ?? $submission->file_path ?? null;

        if (!empty($mainFile)) {
            $filesToDelete->push((string)$mainFile);
        }

        if (!empty($submission->quiz_answers)) {
            $answers = json_decode((string)$submission->quiz_answers, true);

            if (is_array($answers)) {
                foreach ($answers as $val) {
                    if (is_string($val) && (str_contains($val, '/storage/')
                            || str_contains($val, 'center/homework/')
                            || str_starts_with($val, 'http'))) {
                        $filesToDelete->push($val);
                    } elseif (is_array($val)) {
                        foreach ($val as $subVal) {
                            if (is_string($subVal) && (str_contains($subVal, '/storage/')
                                    || str_contains($subVal, 'center/homework/')
                                    || str_starts_with($subVal, 'http'))) {
                                $filesToDelete->push($subVal);
                            }
                        }
                    }
                }
            }
        }

        foreach ($filesToDelete->unique() as $fileRef) {
            $this->removePhysicalFile($fileRef);
        }
    }

    /**
     * Remove a file from R2 disk, public disk, or local filesystem.
     *
     * @param string $fileRef
     *
     * @return void
     */
    private function removePhysicalFile(string $fileRef): void
    {
        $trimmed = trim($fileRef);

        if ('' === $trimmed) {
            return;
        }

        $r2Relative = $trimmed;

        if (str_contains($r2Relative, '/storage/')) {
            $r2Relative = ltrim(substr($r2Relative, strpos($r2Relative, '/storage/') + 9), '/');
        } elseif (str_starts_with($r2Relative, 'http')) {
            $pathOnly = parse_url($r2Relative, PHP_URL_PATH);
            $r2Relative = ltrim((string)$pathOnly, '/');
        }

        $r2Relative = ltrim($r2Relative, '/');

        try {
            if (Storage::disk('r2')->exists($r2Relative)) {
                Storage::disk('r2')->delete($r2Relative);
            }
        } catch (Throwable) {
        }

        $publicRelative = str_replace('/storage/', '', $trimmed);

        try {
            if (Storage::disk('public')->exists($publicRelative)) {
                Storage::disk('public')->delete($publicRelative);
            }
        } catch (Throwable) {
        }

        if (str_starts_with($trimmed, '/storage/')) {
            $localFullPath = public_path($trimmed);

            if (file_exists($localFullPath)) {
                @unlink($localFullPath);
            }
        }
    }

    /**
     * Recalculate or decrement the submission count on homework table if column exists.
     *
     * @param int $homeworkId
     *
     * @return void
     */
    private function syncHomeworkSubmissionCount(int $homeworkId): void
    {
        if (Schema::hasTable('table_center_bai_tap') && Schema::hasColumn('table_center_bai_tap', 'so_bai_nop')) {
            $cnt = 0;

            if (Schema::hasTable('table_center_bai_tap_nop')) {
                $cnt = DB::table('table_center_bai_tap_nop')->where('bai_tap_id', $homeworkId)->distinct('masv')->count('masv');
            }
            DB::table('table_center_bai_tap')->where('id', $homeworkId)->update(['so_bai_nop' => $cnt]);
        }

        if (Schema::hasTable('table_center_homework') && Schema::hasColumn('table_center_homework', 'so_bai_nop')) {
            $cnt = 0;

            if (Schema::hasTable('table_center_homework_submission')) {
                $cnt = DB::table('table_center_homework_submission')->where('homework_id', $homeworkId)->distinct('masv')->count('masv');
            }

            DB::table('table_center_homework')->where('id', $homeworkId)->update(['so_bai_nop' => $cnt]);
        }
    }

    /**
     * Update a submission when the target record exists.
     *
     * @param string $table
     * @param int $submissionId
     * @param array $payload
     *
     * @return bool
     */
    private function updateSubmission(string $table, int $submissionId, array $payload): bool
    {
        if (!Schema::hasTable($table)) {
            return false;
        }

        return DB::transaction(function () use ($table, $submissionId, $payload): bool {
            $submission = DB::table($table)
                ->where('id', $submissionId)
                ->lockForUpdate()
                ->first(['id']);

            if (!$submission) {
                return false;
            }

            DB::table($table)->where('id', $submissionId)->update($payload);

            return true;
        });
    }

    /**
     * Resolve the table containing a submission ID.
     *
     * @param int $submissionId
     *
     * @return string|null
     */
    private function findExistingSubmissionTable(int $submissionId): ?string
    {
        foreach (['table_center_bai_tap_nop', 'table_center_baitap_nop'] as $table) {
            if ($this->submissionExists($table, $submissionId)) {
                return $table;
            }
        }

        return null;
    }

    /**
     * Check whether a submission exists in a table.
     *
     * @param string $table
     * @param int $submissionId
     *
     * @return bool
     */
    private function submissionExists(string $table, int $submissionId): bool
    {
        return Schema::hasTable($table)
            && DB::table($table)->where('id', $submissionId)->exists();
    }
}
