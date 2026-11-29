<?php

namespace App\Repository\Center;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterLeadConstants;
use App\Constants\KiemTraCuoiHocPhanConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ExamRepository
{
    public const CACHE_TTL_SECONDS = 300;
    private const RUNTIME_META_CACHE_PREFIX = 'center_exam:runtime_meta:v1:';
    private const PUBLISHED_QUESTIONS_CACHE_PREFIX = 'center_exam:published_questions:v1:';
    private const PUBLISHED_SECTIONS_CACHE_PREFIX = 'center_exam:published_sections:v1:';

    /**
     * Build the cache key for lightweight exam runtime metadata.
     *
     * @param int $examId
     *
     * @return string
     */
    public static function runtimeMetaCacheKey(int $examId): string
    {
        return self::RUNTIME_META_CACHE_PREFIX . $examId;
    }

    /**
     * Build the cache key for published fixed-mode exam questions.
     *
     * @param int $examId
     *
     * @return string
     */
    public static function publishedQuestionsCacheKey(int $examId): string
    {
        return self::PUBLISHED_QUESTIONS_CACHE_PREFIX . $examId;
    }

    /**
     * Build the cache key for exam sections.
     *
     * @param int $examId
     *
     * @return string
     */
    public static function publishedSectionsCacheKey(int $examId): string
    {
        return self::PUBLISHED_SECTIONS_CACHE_PREFIX . $examId;
    }

    /**
     * Invalidate all cached runtime payloads for one exam.
     *
     * @param int $examId
     *
     * @return void
     */
    public static function forgetExamCache(int $examId): void
    {
        if ($examId <= 0) {
            return;
        }

        Cache::forget(self::runtimeMetaCacheKey($examId));
        Cache::forget(self::publishedQuestionsCacheKey($examId));
        Cache::forget(self::publishedSectionsCacheKey($examId));
        CenterFrontendRepository::forgetPublicTestListCache();
    }

    /**
     * Load lightweight runtime metadata for draft saves and attempt question loading via cache.
     *
     * @param int $examId
     *
     * @return object|null
     */
    public function findRuntimeMetaCached(int $examId): ?object
    {
        if ($examId <= 0) {
            return null;
        }

        $cacheKey = self::runtimeMetaCacheKey($examId);
        $cached = Cache::get($cacheKey);

        if (is_array($cached)) {
            return (object)$cached;
        }

        $exam = $this->find($examId, [
            'id',
            'status',
            'question_generation_mode',
            'framework_code',
            'config_json',
            'duration_minutes',
        ]);

        if (!$exam) {
            return null;
        }

        Cache::put($cacheKey, (array)$exam, self::CACHE_TTL_SECONDS);

        return $exam;
    }
    /**
     * Load custom JFT scoring rows in question order.
     *
     * @param int $examId
     *
     * @return array
     */
    public function getJftQuestionPointRows(int $examId): array
    {
        $mondais = $this->getJftMondaiPoints($examId);

        if ($mondais->isEmpty()) {
            return [$mondais, collect()];
        }

        $questions = DB::table('table_center_exam_question')->where('exam_id', $examId)
            ->orderBy('sort_order')->orderBy('id')->get(['id', 'parent_id', 'mondai_id', 'type', 'points']);

        return [$mondais, $questions];
    }

    /**
     * Read custom Mondai score slots for JFT exams.
     *
     * @param int $examId
     *
     * @return Collection
     */
    public function getJftMondaiPoints(int $examId): Collection
    {
        return DB::table('table_center_exam_mondai AS m')
            ->join('table_center_exam AS e', 'e.id', '=', 'm.exam_id')
            ->where('e.id', $examId)
            ->where('e.framework_code', KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE)
            ->where('m.scoring_mode', 'custom')
            ->whereNotNull('m.question_points_json')
            ->get(['m.id', 'm.question_points_json'])->keyBy('id');
    }

    /**
     * Read the language of sections containing question snapshots.
     *
     * @param int $examId
     *
     * @return Collection
     */
    public function getPopulatedSectionLanguages(int $examId): Collection
    {
        return DB::table('table_center_exam_section AS s')
            ->where('s.exam_id', $examId)
            ->whereExists(function ($query) {
                $query->selectRaw('1')->from('table_center_exam_question AS q')
                    ->whereColumn('q.exam_id', 's.exam_id')
                    ->whereColumn('q.section_code', 's.section_code');
            })
            ->get(['s.section_code', 's.prompt_language_code'])->keyBy('section_code');
    }

    /**
     * Load existing prompts in changed sections with one query.
     *
     * @param int $examId
     * @param array $sectionCodes
     *
     * @return Collection
     */
    public function getSectionQuestionPrompts(int $examId, array $sectionCodes): Collection
    {
        return DB::table('table_center_exam_question')->where('exam_id', $examId)
            ->whereIn('section_code', $sectionCodes)
            ->orderBy('sort_order')->orderBy('id')
            ->get(['id', 'section_code', 'parent_id', 'type', 'content', 'content_translations_json']);
    }

    /**
     * Read the displayed question outline without answer or content payloads.
     *
     * @param int $examId
     *
     * @return Collection
     */
    public function getQuestionOutline(int $examId): Collection
    {
        return DB::table('table_center_exam_question AS q')
            ->leftJoin('table_center_exam_section AS s', function ($join) {
                $join->on('s.exam_id', '=', 'q.exam_id')->on('s.section_code', '=', 'q.section_code');
            })
            ->leftJoin('table_center_exam_mondai AS m', 'm.id', '=', 'q.mondai_id')
            ->where('q.exam_id', $examId)
            ->orderByRaw('COALESCE(s.sort_order, 999)')->orderByRaw('COALESCE(m.sort_order, 999)')
            ->orderBy('q.sort_order')->orderBy('q.id')
            ->get(['q.id', 'q.parent_id', 'q.type']);
    }

    /**
     * Read existing custom scores before score slots were introduced.
     *
     * @param int $examId
     *
     * @return Collection
     */
    public function getLegacyJftScoreRows(int $examId): Collection
    {
        return DB::table('table_center_exam_question AS q')
            ->join('table_center_exam_mondai AS m', 'm.id', '=', 'q.mondai_id')
            ->join('table_center_exam AS e', 'e.id', '=', 'q.exam_id')
            ->where('e.id', $examId)
            ->where('e.framework_code', KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE)
            ->where('m.scoring_mode', 'custom')->whereNull('m.question_points_json')
            ->orderBy('q.sort_order')->orderBy('q.id')
            ->get(['q.id', 'q.parent_id', 'q.mondai_id', 'q.type', 'q.points', 'm.question_count', 'm.total_score']);
    }

    /**
     * Read prompts for validating an exam-to-exam import before any insertion.
     *
     * @param array $ids
     *
     * @return Collection
     */
    public function getSourceQuestionPrompts(array $ids): Collection
    {
        return DB::table('table_center_exam_question')->whereIn('id', $ids)
            ->get(['id', 'content', 'content_translations_json', 'section_code']);
    }

    /**
     * Update question scores in bounded statements.
     *
     * @param int $examId
     * @param array $points
     *
     * @return void
     */
    public function updateConfiguredQuestionPoints(int $examId, array $points): void
    {
        foreach (array_chunk($points, 100, true) as $chunk) {
            $cases = [];
            $bindings = [];
            $ids = [];

            foreach ($chunk as $id => $point) {
                $cases[] = 'WHEN ? THEN ?';
                $bindings[] = (int)$id;
                $bindings[] = (float)$point;
                $ids[] = (int)$id;
            }

            DB::update('UPDATE table_center_exam_question SET points = CASE id ' . implode(' ', $cases)
                . ' ELSE points END WHERE exam_id = ? AND id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')',
                array_merge($bindings, [$examId], $ids));
        }

        self::forgetExamCache($examId);
    }

    /**
     * Load bounded benchmark samples with one spare for current-attempt exclusion.
     *
     * @param int $examId
     * @param float $passScore
     *
     * @return Collection
     */
    public function getJlptBenchmarkAttempts(int $examId, float $passScore): Collection
    {
        return DB::table('table_center_exam_attempt')
            ->where('exam_id', $examId)
            ->whereIn('status', [CenterLeadConstants::ATTEMPT_STATUS_SUBMITTED, CenterLeadConstants::ATTEMPT_STATUS_GRADED])
            ->where('score', '>=', $passScore)
            ->orderByDesc('submitted_at')
            ->orderByDesc('id')
            ->limit(KiemTraCuoiHocPhanConstants::JLPT_BENCHMARK_SAMPLE_LIMIT + 1)
            ->get(['id', 'answers']);
    }

    /**
     * Find an exam snapshot owned by the class.
     *
     * @param int $id
     * @param int $classId
     *
     * @return array|null
     */
    public function findClassSnapshot(int $id, int $classId): ?array
    {
        $exam = DB::table('table_center_exam')
            ->where('id', $id)
            ->where('center_lhp_id', $classId)
            ->first(['id', 'title']);

        return $exam ? ['id' => (int)$exam->id, 'title' => $exam->title] : null;
    }

    /**
     * Find an exam snapshot owned by the program.
     *
     * @param int $id
     * @param int $programId
     *
     * @return array|null
     */
    public function findProgramSnapshot(int $id, int $programId): ?array
    {
        $exam = DB::table('table_center_exam')
            ->where('id', $id)
            ->where('exam_code', 'like', 'CT-' . $programId . '-%')
            ->first(['id', 'title']);

        return $exam ? ['id' => (int) $exam->id, 'title' => $exam->title] : null;
    }

    /**
     * Copy an exam structure without copying attempts or scheduled sessions.
     *
     * @param int $sourceId
     * @param int $programId
     * @param string $createdBy
     *
     * @return array|null
     */
    public function copyForProgram(int $sourceId, int $programId, string $createdBy): ?array
    {
        return DB::transaction(function () use ($sourceId, $programId, $createdBy): ?array {
            $programExists = DB::table('table_center_program')
                ->where('id', $programId)
                ->whereNull('deleted_at')
                ->exists();
            $source = DB::table('table_center_exam')->where('id', $sourceId)->first();

            if (!$programExists || !$source) {
                return null;
            }

            $exam = (array) $source;
            unset($exam['id']);
            $exam['exam_code'] = 'CT-' . $programId . '-' . Str::upper(Str::random(16));
            $exam['center_lhp_id'] = null;
            $exam['start_time'] = null;
            $exam['end_time'] = null;
            $exam['created_by'] = $createdBy;
            $exam['created_at'] = now();
            $exam['updated_at'] = now();
            $copyId = DB::table('table_center_exam')->insertGetId($exam);

            $sectionIds = [];
            foreach (DB::table('table_center_exam_section')->where('exam_id', $sourceId)->orderBy('id')->get() as $sourceSection) {
                $section = (array) $sourceSection;
                unset($section['id']);
                $section['exam_id'] = $copyId;
                $section['created_at'] = now();
                $section['updated_at'] = now();
                $sectionIds[$sourceSection->id] = DB::table('table_center_exam_section')->insertGetId($section);
            }

            $mondaiIds = [];
            foreach (DB::table('table_center_exam_mondai')->where('exam_id', $sourceId)->orderBy('id')->get() as $sourceMondai) {
                $mondai = (array) $sourceMondai;
                unset($mondai['id']);
                $mondai['exam_id'] = $copyId;
                $mondai['section_id'] = $sectionIds[$sourceMondai->section_id];
                $mondai['created_at'] = now();
                $mondai['updated_at'] = now();
                $mondaiIds[$sourceMondai->id] = DB::table('table_center_exam_mondai')->insertGetId($mondai);
            }

            $questionIds = [];
            $parentIds = [];
            foreach (DB::table('table_center_exam_question')->where('exam_id', $sourceId)->orderBy('id')->get() as $sourceQuestion) {
                $question = (array) $sourceQuestion;
                unset($question['id']);
                $question['exam_id'] = $copyId;
                $question['parent_id'] = null;
                $question['mondai_id'] = $sourceQuestion->mondai_id ? ($mondaiIds[$sourceQuestion->mondai_id] ?? null) : null;
                $question['created_at'] = now();
                $question['updated_at'] = now();
                $questionIds[$sourceQuestion->id] = DB::table('table_center_exam_question')->insertGetId($question);

                if ($sourceQuestion->parent_id) {
                    $parentIds[$sourceQuestion->id] = $sourceQuestion->parent_id;
                }
            }

            foreach ($parentIds as $sourceQuestionId => $sourceParentId) {
                DB::table('table_center_exam_question')
                    ->where('id', $questionIds[$sourceQuestionId])
                    ->update(['parent_id' => $questionIds[$sourceParentId] ?? null]);
            }

            if ($questionIds !== []) {
                $answers = DB::table('table_center_exam_answer')->whereIn('question_id', array_keys($questionIds))->get()
                    ->map(function ($sourceAnswer) use ($questionIds): array {
                        $answer = (array) $sourceAnswer;
                        unset($answer['id']);
                        $answer['question_id'] = $questionIds[$sourceAnswer->question_id];
                        $answer['created_at'] = now();
                        $answer['updated_at'] = now();

                        return $answer;
                    });

                foreach ($answers->chunk(200) as $chunk) {
                    DB::table('table_center_exam_answer')->insert($chunk->all());
                }
            }

            return ['id' => $copyId, 'title' => $source->title];
        });
    }

    /**
     * Copy an exam structure into a class-owned record.
     *
     * @param int $sourceId
     * @param int $classId
     * @param string $createdBy
     *
     * @return array|null
     */
    public function copyForClass(int $sourceId, int $classId, string $createdBy): ?array
    {
        return DB::transaction(function () use ($sourceId, $classId, $createdBy): ?array {
            $classExists = DB::table('table_center_lophocphan')
                ->where('id', $classId)
                ->whereNull('deleted_at')
                ->exists();
            $source = DB::table('table_center_exam')->where('id', $sourceId)->first();

            if (!$classExists || !$source) {
                return null;
            }

            $exam = (array)$source;
            unset($exam['id']);
            $exam['exam_code'] = 'LH-' . $classId . '-' . Str::upper(Str::random(16));
            $exam['center_lhp_id'] = $classId;
            $exam['start_time'] = null;
            $exam['end_time'] = null;
            $exam['created_by'] = $createdBy;
            $exam['created_at'] = now();
            $exam['updated_at'] = now();
            $copyId = DB::table('table_center_exam')->insertGetId($exam);

            $sectionIds = [];
            foreach (DB::table('table_center_exam_section')->where('exam_id', $sourceId)->orderBy('id')->get() as $sourceSection) {
                $section = (array)$sourceSection;
                unset($section['id']);
                $section['exam_id'] = $copyId;
                $section['created_at'] = now();
                $section['updated_at'] = now();
                $sectionIds[$sourceSection->id] = DB::table('table_center_exam_section')->insertGetId($section);
            }

            $mondaiIds = [];
            foreach (DB::table('table_center_exam_mondai')->where('exam_id', $sourceId)->orderBy('id')->get() as $sourceMondai) {
                $mondai = (array)$sourceMondai;
                unset($mondai['id']);
                $mondai['exam_id'] = $copyId;
                $mondai['section_id'] = $sectionIds[$sourceMondai->section_id] ?? null;
                $mondai['created_at'] = now();
                $mondai['updated_at'] = now();
                $mondaiIds[$sourceMondai->id] = DB::table('table_center_exam_mondai')->insertGetId($mondai);
            }

            $questionIds = [];
            $parentIds = [];
            foreach (DB::table('table_center_exam_question')->where('exam_id', $sourceId)->orderBy('id')->get() as $sourceQuestion) {
                $question = (array)$sourceQuestion;
                unset($question['id']);
                $question['exam_id'] = $copyId;
                $question['parent_id'] = null;
                $question['mondai_id'] = $sourceQuestion->mondai_id ? ($mondaiIds[$sourceQuestion->mondai_id] ?? null) : null;
                $question['created_at'] = now();
                $question['updated_at'] = now();
                $questionIds[$sourceQuestion->id] = DB::table('table_center_exam_question')->insertGetId($question);

                if ($sourceQuestion->parent_id) {
                    $parentIds[$sourceQuestion->id] = $sourceQuestion->parent_id;
                }
            }

            foreach ($parentIds as $sourceQuestionId => $sourceParentId) {
                DB::table('table_center_exam_question')
                    ->where('id', $questionIds[$sourceQuestionId])
                    ->update(['parent_id' => $questionIds[$sourceParentId] ?? null]);
            }

            if ([] !== $questionIds) {
                $answers = DB::table('table_center_exam_answer')
                    ->whereIn('question_id', array_keys($questionIds))
                    ->get()
                    ->map(function (object $sourceAnswer) use ($questionIds): array {
                        $answer = (array)$sourceAnswer;
                        unset($answer['id']);
                        $answer['question_id'] = $questionIds[$sourceAnswer->question_id];
                        $answer['created_at'] = now();
                        $answer['updated_at'] = now();

                        return $answer;
                    });

                foreach ($answers->chunk(200) as $chunk) {
                    DB::table('table_center_exam_answer')->insert($chunk->all());
                }
            }

            return ['id' => $copyId, 'title' => $source->title];
        });
    }

    /**
     * Get exam list with program names, section counts and attempt stats.
     *
     * @param Request $request
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getList(Request $request, int $perPage = 12): LengthAwarePaginator
    {
        $query = DB::table('table_center_exam AS e')
            ->leftJoin('table_center_lophocphan AS clhp', 'e.center_lhp_id', '=', 'clhp.id')
            ->leftJoin('table_center_category AS cat', 'e.category_id', '=', 'cat.id')
            ->select('e.*', 'clhp.ten_lop', 'clhp.ma_lop', 'cat.ten AS category_name');

        $programNames = DB::table('table_center_program_exam AS pe')
            ->join('table_center_program AS prog', 'pe.program_id', '=', 'prog.id')
            ->select('pe.exam_id', DB::raw("GROUP_CONCAT(DISTINCT prog.ten ORDER BY pe.thu_tu SEPARATOR ', ') AS program_names"))
            ->groupBy('pe.exam_id');

        $query->leftJoinSub($programNames, 'pex', function ($join) {
            $join->on('pex.exam_id', '=', 'e.id');
        })->addSelect('pex.program_names');

        if (DB::getSchemaBuilder()->hasTable('table_center_exam_section')) {
            $sectionCounts = DB::table('table_center_exam_section')
                ->select('exam_id', DB::raw('COUNT(*) AS section_count'))
                ->groupBy('exam_id');

            $query->leftJoinSub($sectionCounts, 'sec', function ($join) {
                $join->on('sec.exam_id', '=', 'e.id');
            })->addSelect(DB::raw('COALESCE(sec.section_count, 0) AS section_count'));
        } else {
            $query->addSelect(DB::raw('0 AS section_count'));
        }

        $attemptStats = DB::table('table_center_exam_attempt AS att')
            ->join('table_center_exam AS att_exam', 'att.exam_id', '=', 'att_exam.id')
            ->whereIn('att.status', ['submitted', 'graded'])
            ->select(
                'att.exam_id',
                DB::raw('COUNT(DISTINCT att.masv) AS total_participants'),
                DB::raw('COUNT(DISTINCT CASE WHEN att.score >= COALESCE(att_exam.pass_points, (att_exam.total_score * att_exam.pass_score / 100), 0) THEN att.masv END) AS passed_participants')
            )
            ->groupBy('att.exam_id');

        $query->leftJoinSub($attemptStats, 'ats', function ($join) {
            $join->on('ats.exam_id', '=', 'e.id');
        })->addSelect(
            DB::raw('COALESCE(ats.total_participants, 0) AS total_participants'),
            DB::raw('COALESCE(ats.passed_participants, 0) AS passed_participants')
        );

        $lhpId = $request->input('lhp_id');

        if ($lhpId) {
            $query->where('e.center_lhp_id', $lhpId);
        }

        $status = $request->input('status');

        if ($status) {
            $query->where('e.status', $status);
        }

        $kind = $request->input('kind');

        if ($kind) {
            $query->where('e.exam_kind', $kind);
        }

        $doingStatus = $request->input('doing_status');

        if ($doingStatus) {
            $query->where('e.doing_status', $doingStatus);
        }

        $search = $request->input('q');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('e.title', 'LIKE', "%{$search}%")
                    ->orWhere('e.description', 'LIKE', "%{$search}%")
                    ->orWhere('clhp.ten_lop', 'LIKE', "%{$search}%")
                    ->orWhere('clhp.ma_lop', 'LIKE', "%{$search}%");
            });
        }

        $categoryId = $request->input('category_id');

        if ($categoryId) {
            if ($categoryId === 'none') {
                $query->whereNull('e.category_id');
            } else {
                $query->where('e.category_id', $categoryId);
            }
        }

        $dateFrom = $request->input('date_from');

        if ($dateFrom) {
            $query->whereDate('e.created_at', '>=', $dateFrom);
        }

        $dateTo = $request->input('date_to');

        if ($dateTo) {
            $query->whereDate('e.created_at', '<=', $dateTo);
        }

        $tabType = $request->input('tab_type', 'all');

        if ($tabType !== 'all') {
            if ($tabType === 'published') {
                $query->where('e.status', 'published');
            } else {
                $query->where('e.exam_type', $tabType);
            }
        }

        $sort = $request->input('sort', 'desc');

        if ($sort === 'asc') {
            $query->orderBy('e.created_at', 'asc');
        } else {
            $query->orderBy('e.created_at', 'desc');
        }

        $exams = $query->paginate($perPage);

        foreach ($exams as $exam) {
            $exam->difficulty_code = $this->resolveDominantDifficultyCode($exam);
            $exam->difficulty_label = $this->formatDifficultyLabel($exam->difficulty_code);
            $exam->pass_rate_percent = $exam->total_participants > 0
                ? (int)round(($exam->passed_participants / $exam->total_participants) * 100)
                : 0;
        }

        return $exams;
    }

    /**
     * Check if a table exists in the database.
     *
     * @param string $table
     *
     * @return bool
     */
    public function hasTable(string $table): bool
    {
        return DB::getSchemaBuilder()->hasTable($table);
    }

    /**
     * Check if a table column exists in the database.
     *
     * @param string $table
     * @param string $column
     *
     * @return bool
     */
    public function hasColumn(string $table, string $column): bool
    {
        return DB::getSchemaBuilder()->hasColumn($table, $column);
    }

    /**
     * Find exam by id.
     *
     * @param int $id
     * @param array $columns
     *
     * @return object|null
     */
    public function find(int $id, array $columns = ['*']): ?object
    {
        return DB::table('table_center_exam')
            ->where('id', $id)
            ->select($columns)
            ->first();
    }

    /**
     * Update exam by id.
     *
     * @param int $id
     * @param array $data
     *
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $updated = DB::table('table_center_exam')
            ->where('id', $id)
            ->update($data) >= 0;

        self::forgetExamCache($id);

        return $updated;
    }

    /**
     * Update exam by id inside a transaction and handle DB-specific schema logic.
     *
     * @param int $id
     * @param array $data
     * @param callable|null $callback
     *
     * @return bool
     */
    public function updateExam(int $id, array $data, ?callable $callback = null): bool
    {
        if (!DB::getSchemaBuilder()->hasColumn('table_center_exam', 'pass_points')) {
            unset($data['pass_points']);
        }

        return DB::transaction(function () use ($id, $data, $callback) {
            $result = $this->update($id, $data);

            if ($callback) {
                $callback();
            }

            return $result;
        });
    }

    /**
     * Get sections of an exam.
     *
     * @param int $examId
     *
     * @return Collection
     */
    public function getSections(int $examId): Collection
    {
        if (!DB::getSchemaBuilder()->hasTable('table_center_exam_section')) {
            return collect();
        }

        return DB::table('table_center_exam_section')
            ->where('exam_id', $examId)
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Get mondais of an exam.
     *
     * @param int $examId
     *
     * @return Collection
     */
    public function getMondais(int $examId): Collection
    {
        if (!DB::getSchemaBuilder()->hasTable('table_center_exam_mondai')) {
            return collect();
        }

        return DB::table('table_center_exam_mondai')
            ->where('exam_id', $examId)
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Get mondais of an exam grouped by section_id.
     *
     * @param int $examId
     *
     * @return Collection
     */
    public function getMondaisByExamId(int $examId): Collection
    {
        if (!DB::getSchemaBuilder()->hasTable('table_center_exam_mondai')) {
            return collect();
        }

        return DB::table('table_center_exam_mondai')
            ->where('exam_id', $examId)
            ->orderBy('sort_order')
            ->get()
            ->groupBy('section_id');
    }

    /**
     * Update section by id and exam_id.
     *
     * @param int $sectionId
     * @param int $examId
     * @param array $data
     *
     * @return bool
     */
    public function updateSection(int $sectionId, int $examId, array $data): bool
    {
        $updated = DB::table('table_center_exam_section')
            ->where('id', $sectionId)
            ->where('exam_id', $examId)
            ->update($data) >= 0;

        self::forgetExamCache($examId);

        return $updated;
    }

    /**
     * Insert section and get ID.
     *
     * @param array $data
     *
     * @return int
     */
    public function insertSection(array $data): int
    {
        $id = (int) DB::table('table_center_exam_section')->insertGetId($data);

        if (!empty($data['exam_id'])) {
            self::forgetExamCache((int)$data['exam_id']);
        }

        return $id;
    }

    /**
     * Update mondai by id and exam_id.
     *
     * @param int $mondaiId
     * @param int $examId
     * @param array $data
     *
     * @return bool
     */
    public function updateMondai(int $mondaiId, int $examId, array $data): bool
    {
        $updated = DB::table('table_center_exam_mondai')
            ->where('id', $mondaiId)
            ->where('exam_id', $examId)
            ->update($data) >= 0;

        self::forgetExamCache($examId);

        return $updated;
    }

    /**
     * Insert mondai and get ID.
     *
     * @param array $data
     *
     * @return int
     */
    public function insertMondai(array $data): int
    {
        $id = (int) DB::table('table_center_exam_mondai')->insertGetId($data);

        if (!empty($data['exam_id'])) {
            self::forgetExamCache((int)$data['exam_id']);
        }

        return $id;
    }

    /**
     * Delete sections of an exam except specified IDs.
     *
     * @param int $examId
     * @param array $keptIds
     *
     * @return int
     */
    public function deleteSectionsExcept(int $examId, array $keptIds): int
    {
        $query = DB::table('table_center_exam_section')->where('exam_id', $examId);

        if (!empty($keptIds)) {
            $query->whereNotIn('id', $keptIds);
        }

        $deleted = $query->delete();
        self::forgetExamCache($examId);

        return $deleted;
    }

    /**
     * Delete mondais of an exam except specified IDs.
     *
     * @param int $examId
     * @param array $keptIds
     *
     * @return int
     */
    public function deleteMondaisExcept(int $examId, array $keptIds): int
    {
        if (!DB::getSchemaBuilder()->hasTable('table_center_exam_mondai')) {
            return 0;
        }

        $query = DB::table('table_center_exam_mondai')->where('exam_id', $examId);

        if (!empty($keptIds)) {
            $query->whereNotIn('id', $keptIds);
        }

        $deleted = $query->delete();
        self::forgetExamCache($examId);

        return $deleted;
    }

    /**
     * Get mondais of an exam grouped by section_id and keyed by mondai_code.
     *
     * @param int $examId
     *
     * @return Collection
     */
    public function getMondaisGroupedBySectionAndCode(int $examId): Collection
    {
        return $this->getMondais($examId)
            ->filter(fn ($mondai) => !empty($mondai->section_id) && '' !== trim((string)$mondai->mondai_code))
            ->groupBy('section_id')
            ->map(fn ($items) => $items->keyBy('mondai_code'));
    }

    /**
     * Resolve the dominant difficulty from pct fields.
     *
     * @param object $exam
     * @return string
     */
    private function resolveDominantDifficultyCode(object $exam): string
    {
        $easy = (int)($exam->pct_easy ?? 0);
        $medium = (int)($exam->pct_medium ?? 0);
        $hard = (int)($exam->pct_hard ?? 0);
        $max = max($easy, $medium, $hard);

        if (0 === $max) {
            return 'trung_binh';
        }

        if ($hard === $max) {
            return 'kho';
        }

        if ($medium === $max) {
            return 'trung_binh';
        }

        return 'de';
    }

    /**
     * Get student enrolled class records.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getStudentEnrolledClasses(string $masv): Collection
    {
        $enrolledIds = DB::table('table_center_sv_lophocphan')
            ->where('masv', $masv)
            ->where('trang_thai', 0)
            ->pluck('center_lhp_id')
            ->filter()
            ->values()
            ->toArray();

        if (empty($enrolledIds)) {
            return collect();
        }

        return DB::table('table_center_lophocphan AS clhp')
            ->leftJoin('table_center_program AS p', 'clhp.program_id', '=', 'p.id')
            ->whereIn('clhp.id', $enrolledIds)
            ->whereNull('clhp.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('clhp.participant_visibility')
                    ->orWhere(
                        'clhp.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->select(
                'clhp.id',
                'clhp.ma_lop',
                'clhp.ten_lop',
                'clhp.khoa_hoc_id',
                'clhp.program_id',
                'clhp.programs_json',
                'clhp.trang_thai',
                'clhp.created_at',
                'clhp.updated_at',
                'p.ten AS ten_chuong_trinh'
            )
            ->get();
    }

    /**
     * Get published exams for specified class IDs.
     *
     * @param array $classIds
     *
     * @return Collection
     */
    public function getPublishedExamsByClassIds(array $classIds): Collection
    {
        if (empty($classIds)) {
            return collect();
        }

        return DB::table('table_center_exam')
            ->whereIn('center_lhp_id', $classIds)
            ->where('status', 'published')
            ->select('id', 'center_lhp_id')
            ->get();
    }

    /**
     * Get program mapping for specified course IDs.
     *
     * @param array $courseIds
     *
     * @return array
     */
    public function getProgramMappingByCourseIds(array $courseIds): array
    {
        if (empty($courseIds)) {
            return ['khProgram' => [], 'courseProgram' => [], 'courseNames' => []];
        }

        $khProgramRows = DB::table('table_center_khoa_hoc_program')
            ->whereIn('khoa_hoc_id', $courseIds)
            ->orderBy('thu_tu')
            ->select('khoa_hoc_id', 'program_id')
            ->get();

        $khProgramByCourse = [];
        foreach ($khProgramRows as $row) {
            $khProgramByCourse[(int)$row->khoa_hoc_id][] = (int)$row->program_id;
        }

        $courseRows = DB::table('table_center_khoa_hoc')
            ->whereIn('id', $courseIds)
            ->select('id', 'ten', 'program_id')
            ->get();

        $courseProgramByCourse = [];
        $courseNames = [];
        foreach ($courseRows as $row) {
            $courseNames[(int)$row->id] = $row->ten;
            $courseProgramByCourse[(int)$row->id] = $row->program_id;
        }

        return [
            'khProgram' => $khProgramByCourse,
            'courseProgram' => $courseProgramByCourse,
            'courseNames' => $courseNames,
        ];
    }

    /**
     * Get standalone exams and session rows for specified program IDs.
     *
     * @param array $programIds
     *
     * @return array
     */
    public function getProgramExamsAndSessions(array $programIds): array
    {
        if (empty($programIds)) {
            return ['standalone' => [], 'sessions' => []];
        }

        $standaloneRows = DB::table('table_center_program_exam')
            ->whereIn('program_id', $programIds)
            ->select('program_id', 'exam_id')
            ->get();

        $standaloneByProgram = [];
        foreach ($standaloneRows as $row) {
            $standaloneByProgram[(int)$row->program_id][] = (int)$row->exam_id;
        }

        $sessionRows = DB::table('table_center_program_hocphan AS ph')
            ->leftJoin('table_center_monhoc AS m', 'ph.id_hocphan', '=', 'm.id')
            ->whereIn('ph.program_id', $programIds)
            ->select('ph.program_id', DB::raw('COALESCE(ph.sessions_json, m.sessions_json) AS sessions_json'))
            ->get();

        $sessionsByProgram = [];
        foreach ($sessionRows as $row) {
            $sessionsByProgram[(int)$row->program_id][] = $row;
        }

        return [
            'standalone' => $standaloneByProgram,
            'sessions' => $sessionsByProgram,
        ];
    }

    /**
     * Get exam records with question stats and student attempt stats.
     *
     * @param array $examIds
     * @param string $masv
     *
     * @return Collection
     */
    public function getStudentExamsWithStats(array $examIds, string $masv): Collection
    {
        if (empty($examIds)) {
            return collect();
        }

        $attemptStats = DB::table('table_center_exam_attempt')
            ->where('masv', $masv)
            ->select(
                'exam_id',
                DB::raw('COUNT(*) AS my_attempts'),
                DB::raw("MAX(CASE WHEN status IN ('submitted', 'graded') THEN score END) AS best_score")
            )
            ->groupBy('exam_id');

        $questionStats = DB::table('table_center_exam_question')
            ->select('exam_id', DB::raw('COUNT(*) AS so_cau'))
            ->groupBy('exam_id');

        return DB::table('table_center_exam AS e')
            ->leftJoin('table_center_lophocphan AS clhp', 'e.center_lhp_id', '=', 'clhp.id')
            ->leftJoin('table_center_khoa_hoc AS kh', 'clhp.khoa_hoc_id', '=', 'kh.id')
            ->leftJoin('table_center_program AS pc', 'clhp.program_id', '=', 'pc.id')
            ->leftJoin('table_center_program AS pk', 'kh.program_id', '=', 'pk.id')
            ->leftJoinSub($questionStats, 'qs', function ($join) {
                $join->on('qs.exam_id', '=', 'e.id');
            })
            ->leftJoinSub($attemptStats, 'ats', function ($join) {
                $join->on('ats.exam_id', '=', 'e.id');
            })
            ->whereIn('e.id', $examIds)
            ->where('e.status', 'published')
            ->select(
                'e.id',
                'e.category_id',
                'e.center_lhp_id',
                'e.title',
                'e.description',
                'e.duration_minutes',
                'e.pass_score',
                'e.pass_points',
                'e.total_score',
                'e.max_attempts',
                'e.question_generation_mode',
                'e.publish_grade',
                'e.password',
                'e.start_time',
                'e.end_time',
                'e.status',
                'e.mc_count',
                'e.essay_count',
                'e.created_by',
                'e.created_at',
                'e.updated_at',
                'clhp.ten_lop',
                'clhp.ma_lop',
                'kh.ten AS ten_khoa_hoc',
                DB::raw('COALESCE(pc.ten, pk.ten) AS ten_chuong_trinh'),
                DB::raw('COALESCE(qs.so_cau, 0) AS so_cau'),
                DB::raw('COALESCE(ats.my_attempts, 0) AS my_attempts'),
                'ats.best_score'
            )
            ->orderByRaw('CASE WHEN e.start_time IS NULL THEN 1 ELSE 0 END')
            ->orderBy('e.start_time')
            ->orderByDesc('e.created_at')
            ->get();
    }

    /**
     * Get submitted attempt records for student and exams.
     *
     * @param array $examIds
     * @param string $masv
     *
     * @return Collection
     */
    public function getSubmittedAttemptsForExams(array $examIds, string $masv): Collection
    {
        if (empty($examIds)) {
            return collect();
        }

        return DB::table('table_center_exam_attempt')
            ->where('masv', $masv)
            ->whereIn('exam_id', $examIds)
            ->whereIn('status', ['submitted', 'graded'])
            ->orderByDesc('submitted_at')
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Reuse existing label formatting from handler via same logic here.
     * Kept simple to avoid cross-class coupling; handler still has formatDifficultyLabel().
     *
     * @param string $difficulty
     * @return string
     */
    private function formatDifficultyLabel(string $difficulty): string
    {
        return [
            'de' => 'Dễ',
            'trung_binh' => 'Trung bình',
            'kho' => 'Khó',
        ][trim($difficulty)] ?? trim($difficulty);
    }
}
