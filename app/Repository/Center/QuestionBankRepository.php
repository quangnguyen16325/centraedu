<?php

namespace App\Repository\Center;

use App\Constants\CenterQuestionBankConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class QuestionBankRepository
{
    /**
     * Get paginated question bank list with filters.
     *
     * @param array $filters
     *
     * @return LengthAwarePaginator
     */
    public function getPaginatedQuestions(array $filters): LengthAwarePaginator
    {
        $query = DB::table(CenterQuestionBankConstants::TABLE . ' AS qb')
            ->leftJoin(CenterQuestionBankConstants::SUBJECT_TABLE . ' AS m', 'qb.monhoc_id', '=', 'm.id')
            ->leftJoin(CenterQuestionBankConstants::CATEGORY_TABLE . ' AS c', 'qb.category_id', '=', 'c.id')
            ->select(array_merge(
                $this->prefixedQuestionColumns('qb'),
                ['m.ten_monhoc', 'c.ten AS ten_cat']
            ))
            ->whereNull('qb.parent_id');

        $this->applyListFilters($query, $filters);
        $this->applyListSort($query, $filters);

        return $query->paginate(CenterQuestionBankConstants::LIST_PER_PAGE)->withQueryString();
    }

    /**
     * Count root questions in the bank.
     *
     * @return int
     */
    public function countRootQuestions(): int
    {
        return (int)DB::table(CenterQuestionBankConstants::TABLE)
            ->whereNull('parent_id')
            ->count();
    }

    /**
     * Count root questions grouped by difficulty.
     *
     * @return Collection
     */
    public function countRootQuestionsByDifficulty(): Collection
    {
        return DB::table(CenterQuestionBankConstants::TABLE)
            ->select('do_kho', DB::raw('COUNT(*) as cnt'))
            ->whereNull('parent_id')
            ->groupBy('do_kho')
            ->get();
    }

    /**
     * Get subject options for question bank filters/forms.
     *
     * @return Collection
     */
    public function getSubjectOptions(): Collection
    {
        return DB::table(CenterQuestionBankConstants::SUBJECT_TABLE)
            ->orderBy('ten_monhoc')
            ->get(CenterQuestionBankConstants::SUBJECT_OPTION_COLUMNS);
    }

    /**
     * Get category options for question bank filters/forms.
     *
     * @param bool $questionBankOnly
     *
     * @return Collection
     */
    public function getCategoryOptions(bool $questionBankOnly = true): Collection
    {
        $query = DB::table(CenterQuestionBankConstants::CATEGORY_TABLE);

        if ($questionBankOnly) {
            $query->whereIn('loai', CenterQuestionBankConstants::CATEGORY_TYPES)
                ->where('is_active', 1)
                ->orderBy('thu_tu')
                ->orderBy('ten');
        } else {
            $query->where('is_active', 1)->orderBy('ten');
        }

        return $query->get(CenterQuestionBankConstants::CATEGORY_OPTION_COLUMNS);
    }

    /**
     * Get audio lecture options for question media pickers.
     *
     * @return Collection
     */
    public function getAudioLectureOptions(): Collection
    {
        return DB::table(CenterQuestionBankConstants::LECTURE_TABLE)
            ->where('loai', 'audio')
            ->orderBy('ten')
            ->get(CenterQuestionBankConstants::AUDIO_LECTURE_OPTION_COLUMNS);
    }

    /**
     * Search root questions by keyword for autocomplete.
     *
     * @param string $keyword
     *
     * @return Collection
     */
    public function searchRootQuestions(string $keyword): Collection
    {
        $query = DB::table(CenterQuestionBankConstants::TABLE)
            ->whereNull('parent_id')
            ->orderByDesc('id')
            ->limit(CenterQuestionBankConstants::SEARCH_LIMIT);

        if ('' !== $keyword) {
            $query->where('noi_dung', 'like', '%' . $keyword . '%');
        }

        return $query->get(['id', 'noi_dung']);
    }

    /**
     * Get standalone bank questions by IDs.
     *
     * @param array $ids
     *
     * @return Collection
     */
    public function getStandaloneQuestionsByIds(array $ids): Collection
    {
        return DB::table(CenterQuestionBankConstants::TABLE . ' AS qb')
            ->whereNull('qb.parent_id')
            ->whereNotExists(function ($subquery) {
                $subquery->selectRaw('1')
                    ->from(CenterQuestionBankConstants::TABLE . ' AS child')
                    ->whereColumn('child.parent_id', 'qb.id');
            })
            ->whereIn('qb.id', $ids)
            ->get(['qb.*']);
    }

    /**
     * Search standalone bank questions for a question group.
     *
     * @param string $keyword
     * @param array $subjectIds
     * @param int $limit
     *
     * @return Collection
     */
    public function searchStandaloneQuestionsForGroup(string $keyword, array $subjectIds = [], int $limit = 20): Collection
    {
        $query = DB::table(CenterQuestionBankConstants::TABLE . ' AS qb')
            ->whereNull('qb.parent_id')
            ->whereNotExists(function ($subquery) {
                $subquery->selectRaw('1')
                    ->from(CenterQuestionBankConstants::TABLE . ' AS child')
                    ->whereColumn('child.parent_id', 'qb.id');
            });

        if ('' !== $keyword) {
            $query->where('qb.noi_dung', 'like', '%' . $keyword . '%');
        }

        if ([] !== $subjectIds) {
            $query->whereIn('qb.monhoc_id', $subjectIds);
        }

        return $query->orderByDesc('qb.id')->limit($limit)->get([
            'qb.id', 'qb.noi_dung', 'qb.loai', 'qb.dap_an_dung', 'qb.options_json', 'qb.media_file',
        ]);
    }

    /**
     * Search question groups available as copy sources.
     *
     * @param string $keyword
     * @param int|null $exceptId
     * @param int $limit
     *
     * @return Collection
     */
    public function searchQuestionGroups(string $keyword, ?int $exceptId = null, int $limit = 20): Collection
    {
        $query = DB::table('table_center_question_group AS g')
            ->select('g.id', 'g.ten_nhom')
            ->selectSub(function ($subquery) {
                $subquery->from('table_center_question_group_item AS item')
                    ->whereColumn('item.group_id', 'g.id')
                    ->selectRaw('COUNT(*)');
            }, 'question_count');

        if (null !== $exceptId) {
            $query->where('g.id', '!=', $exceptId);
        }

        if ('' !== $keyword) {
            $query->where('g.ten_nhom', 'like', '%' . $keyword . '%');
        }

        return $query->orderByDesc('g.id')->limit($limit)->get();
    }

    /**
     * Determine whether a question group exists.
     *
     * @param int $groupId
     *
     * @return bool
     */
    public function questionGroupExists(int $groupId): bool
    {
        return DB::table('table_center_question_group')->where('id', $groupId)->exists();
    }

    /**
     * Get question group items.
     *
     * @param int $groupId
     *
     * @return Collection
     */
    public function getQuestionGroupItems(int $groupId): Collection
    {
        return DB::table('table_center_question_group_item')
            ->where('group_id', $groupId)
            ->orderBy('thu_tu')
            ->orderBy('id')
            ->get();
    }

    /**
     * Get question group items by IDs.
     *
     * @param array $ids
     * @param int|null $groupId
     *
     * @return Collection
     */
    public function getQuestionGroupItemsByIds(array $ids, ?int $groupId = null): Collection
    {
        $query = DB::table('table_center_question_group_item')->whereIn('id', $ids);

        if (null !== $groupId) {
            $query->where('group_id', $groupId);
        }

        return $query->get();
    }

    /**
     * Search root bank questions for homework picker.
     *
     * @param string $keyword
     * @param int $monHocId
     * @param int $categoryId
     * @param string $tag
     * @param int $page
     * @param int $perPage
     *
     * @return Collection
     */
    public function searchBankQuestionsForHomework(
        string $keyword,
        int $monHocId,
        int $categoryId,
        string $tag,
        int $page,
        int $perPage
    ): Collection {
        return DB::table(CenterQuestionBankConstants::TABLE . ' AS qb')
            ->leftJoin(CenterQuestionBankConstants::SUBJECT_TABLE . ' AS m', 'qb.monhoc_id', '=', 'm.id')
            ->select(
                'qb.id',
                'qb.noi_dung',
                'qb.loai',
                'qb.do_kho',
                'qb.monhoc_id',
                'qb.category_id',
                'qb.chuong',
                'qb.tag',
                'qb.giai_thich',
                'qb.dap_an_a',
                'qb.dap_an_b',
                'qb.dap_an_c',
                'qb.dap_an_d',
                'qb.dap_an_dung',
                'qb.options_json',
                'qb.pairs_json',
                'm.ten_monhoc AS mon_hoc_ten'
            )
            ->whereNull('qb.parent_id')
            ->where('qb.trang_thai', CenterQuestionBankConstants::STATUS_ACTIVE)
            ->where('qb.is_public', 1)
            ->when($monHocId > 0, fn (Builder $query) => $query->where('qb.monhoc_id', $monHocId))
            ->when($categoryId > 0, fn (Builder $query) => $query->where('qb.category_id', $categoryId))
            ->when('' !== $tag, fn (Builder $query) => $query->where('qb.tag', 'like', '%' . $tag . '%'))
            ->when('' !== $keyword, function (Builder $query) use ($keyword) {
                $query->where(function (Builder $subQuery) use ($keyword) {
                    $subQuery->where('qb.noi_dung', 'like', '%' . $keyword . '%')
                        ->orWhere('qb.tag', 'like', '%' . $keyword . '%')
                        ->orWhere('qb.giai_thich', 'like', '%' . $keyword . '%');
                });
            })
            ->orderByDesc('qb.id')
            ->offset(($page - 1) * $perPage)
            ->limit($perPage + 1)
            ->get();
    }

    /**
     * Search question groups for homework picker.
     *
     * @param string $keyword
     * @param int $monHocId
     * @param int $page
     * @param int $perPage
     *
     * @return Collection
     */
    public function searchQuestionGroupsForHomework(
        string $keyword,
        int $monHocId,
        int $page,
        int $perPage
    ): Collection {
        return DB::table('table_center_question_group AS g')
            ->leftJoin(CenterQuestionBankConstants::SUBJECT_TABLE . ' AS m', 'g.monhoc_id', '=', 'm.id')
            ->leftJoin('table_center_question_group_item AS gi', 'g.id', '=', 'gi.group_id')
            ->select(
                'g.id',
                DB::raw('COALESCE(g.tieu_de, g.ten_nhom) AS noi_dung'),
                DB::raw("'CUM_CAU_HOI' AS loai"),
                'g.monhoc_id AS monhoc_id',
                'm.ten_monhoc AS mon_hoc_ten',
                DB::raw('COUNT(gi.id) AS child_count')
            )
            ->groupBy('g.id', 'g.tieu_de', 'g.ten_nhom', 'g.monhoc_id', 'm.ten_monhoc')
            ->when($monHocId > 0, fn (Builder $query) => $query->where('g.monhoc_id', $monHocId))
            ->when('' !== $keyword, function (Builder $query) use ($keyword) {
                $query->where(function (Builder $subQuery) use ($keyword) {
                    $subQuery->where('g.tieu_de', 'like', '%' . $keyword . '%')
                        ->orWhere('g.ten_nhom', 'like', '%' . $keyword . '%')
                        ->orWhere('g.mo_ta', 'like', '%' . $keyword . '%');
                });
            })
            ->orderByDesc('g.id')
            ->offset(($page - 1) * $perPage)
            ->limit($perPage + 1)
            ->get();
    }

    /**
     * Get raw tag values from question bank.
     *
     * @return Collection
     */
    public function getRawTags(): Collection
    {
        return DB::table(CenterQuestionBankConstants::TABLE)
            ->whereNotNull('tag')
            ->where('tag', '<>', '')
            ->pluck('tag');
    }

    /**
     * Find a question by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findQuestionById(int $id): ?object
    {
        return DB::table(CenterQuestionBankConstants::TABLE)
            ->where('id', $id)
            ->first(CenterQuestionBankConstants::QUESTION_COLUMNS);
    }

    /**
     * Get child questions of a parent question.
     *
     * @param int $parentId
     *
     * @return Collection
     */
    public function getChildQuestionsByParentId(int $parentId): Collection
    {
        return DB::table(CenterQuestionBankConstants::TABLE)
            ->where('parent_id', $parentId)
            ->orderBy('id')
            ->get(CenterQuestionBankConstants::QUESTION_COLUMNS);
    }

    /**
     * Find an allowed question category by ID.
     *
     * @param int $categoryId
     *
     * @return object|null
     */
    public function findAllowedCategoryById(int $categoryId): ?object
    {
        return DB::table(CenterQuestionBankConstants::CATEGORY_TABLE)
            ->where('id', $categoryId)
            ->whereIn('loai', CenterQuestionBankConstants::CATEGORY_TYPES)
            ->first(CenterQuestionBankConstants::CATEGORY_OPTION_COLUMNS);
    }

    /**
     * Insert a question bank row.
     *
     * @param array $data
     *
     * @return int
     */
    public function insertQuestion(array $data): int
    {
        return (int)DB::table(CenterQuestionBankConstants::TABLE)->insertGetId($data);
    }

    /**
     * Update a question bank row.
     *
     * @param int $id
     * @param array $data
     *
     * @return int
     */
    public function updateQuestion(int $id, array $data): int
    {
        return DB::table(CenterQuestionBankConstants::TABLE)->where('id', $id)->update($data);
    }

    /**
     * Delete a question and its children.
     *
     * @param int $id
     *
     * @return void
     */
    public function deleteWithChildren(int $id): void
    {
        DB::table(CenterQuestionBankConstants::TABLE)->where('parent_id', $id)->delete();
        DB::table(CenterQuestionBankConstants::TABLE)->where('id', $id)->delete();
    }

    /**
     * Update status for a question bank row.
     *
     * @param int $id
     * @param string $status
     *
     * @return bool
     */
    public function updateQuestionStatus(int $id, string $status): bool
    {
        return DB::table(CenterQuestionBankConstants::TABLE)
            ->where('id', $id)
            ->update([
                'trang_thai' => $status,
                'is_public' => CenterQuestionBankConstants::STATUS_ACTIVE === $status ? 1 : 0,
                'access_scope' => CenterQuestionBankConstants::STATUS_ACTIVE === $status ? 'public' : 'private',
                'updated_at' => now(),
            ]) >= 0;
    }

    /**
     * Calculate total and correct attempts for a list of question IDs.
     *
     * @param array $questionIds
     *
     * @return array
     */
    public function getQuestionAttemptStatsMap(array $questionIds): array
    {
        $statsMap = [];

        foreach ($questionIds as $qId) {
            $statsMap[(int)$qId] = [
                'correct' => 0,
                'total' => 0,
            ];
        }

        if (empty($questionIds)) {
            return $statsMap;
        }

        $attemptRows = DB::table('table_center_exam_attempt_question AS eq')
            ->join('table_center_exam_attempt AS ea', 'eq.attempt_id', '=', 'ea.id')
            ->whereIn('eq.bank_question_id', $questionIds)
            ->whereIn('ea.status', ['submitted', 'graded', 'finished', 'completed'])
            ->select('eq.bank_question_id', 'ea.answers', 'eq.answers_snapshot_json', 'eq.question_snapshot_json')
            ->get();

        foreach ($attemptRows as $row) {
            $qId = (int)$row->bank_question_id;

            if (!isset($statsMap[$qId])) {
                continue;
            }

            $statsMap[$qId]['total']++;

            $answersMap = json_decode((string)$row->answers, true) ?: [];
            $userAns = $answersMap[$qId] ?? $answersMap[(string)$qId] ?? null;

            if (null === $userAns) {
                continue;
            }

            $answersSnapshot = json_decode((string)$row->answers_snapshot_json, true) ?: [];
            $isCorrect = false;

            if (!empty($answersSnapshot)) {
                $userAnsArr = is_array($userAns) ? $userAns : [$userAns];
                $correctOptionIds = [];

                foreach ($answersSnapshot as $opt) {
                    if (!empty($opt['is_correct'])) {
                        $correctOptionIds[] = (string)$opt['id'];
                    }
                }

                foreach ($userAnsArr as $val) {
                    if (in_array((string)$val, $correctOptionIds, true)) {
                        $isCorrect = true;
                        break;
                    }
                }
            } else {
                $qSnap = json_decode((string)$row->question_snapshot_json, true) ?: [];
                $dapAnDung = strtoupper(trim((string)($qSnap['dap_an_dung'] ?? '')));

                if ('' !== $dapAnDung) {
                    $userAnsStr = strtoupper(trim((string)(is_array($userAns) ? implode('', $userAns) : $userAns)));

                    if ($userAnsStr === $dapAnDung) {
                        $isCorrect = true;
                    }
                }
            }

            if ($isCorrect) {
                $statsMap[$qId]['correct']++;
            }
        }

        return $statsMap;
    }

    /**
     * Calculate count of distinct exams attached to each question ID.
     *
     * @param array $questionIds
     *
     * @return array
     */
    public function getExamUsageCountMap(array $questionIds): array
    {
        $usageMap = [];

        foreach ($questionIds as $qId) {
            $usageMap[(int)$qId] = 0;
        }

        if (empty($questionIds)) {
            return $usageMap;
        }

        $deThis = DB::table('table_center_de_thi')
            ->whereNotNull('noi_dung_json')
            ->get(['id', 'noi_dung_json']);

        $examTracker = [];

        foreach ($deThis as $dt) {
            $data = json_decode((string)$dt->noi_dung_json, true);
            $qList = array_map('intval', (array)($data['question_ids'] ?? []));

            foreach ($questionIds as $qId) {
                $intQId = (int)$qId;

                if (in_array($intQId, $qList, true)) {
                    $examTracker[$intQId]['dethi_' . $dt->id] = true;
                }
            }
        }

        $attemptExams = DB::table('table_center_exam_attempt_question AS eq')
            ->join('table_center_exam_attempt AS ea', 'eq.attempt_id', '=', 'ea.id')
            ->whereIn('eq.bank_question_id', $questionIds)
            ->whereNotNull('ea.exam_id')
            ->select('eq.bank_question_id', 'ea.exam_id')
            ->distinct()
            ->get();

        foreach ($attemptExams as $ae) {
            $intQId = (int)$ae->bank_question_id;

            if (isset($usageMap[$intQId])) {
                $examTracker[$intQId]['exam_' . $ae->exam_id] = true;
            }
        }

        foreach ($questionIds as $qId) {
            $intQId = (int)$qId;
            $usageMap[$intQId] = isset($examTracker[$intQId]) ? count($examTracker[$intQId]) : 0;
        }

        return $usageMap;
    }

    /**
     * Remove imported groups that duplicate existing names in the same subject.
     *
     * @param array $groups
     *
     * @return array
     */
    public function filterExistingQuestionGroups(array $groups): array
    {
        if ([] === $groups) {
            return [[], []];
        }

        $names = array_values(array_unique(array_map(
            static fn (array $group): string => mb_strtolower(trim((string)$group['info']['ten_nhom'])),
            $groups
        )));
        $existingGroups = DB::table('table_center_question_group')
            ->whereIn(DB::raw('LOWER(TRIM(ten_nhom))'), $names)
            ->get(['ten_nhom', 'monhoc_id']);
        $existingKeys = [];

        foreach ($existingGroups as $existingGroup) {
            $existingKeys[$this->questionGroupIdentityKey(
                (string)$existingGroup->ten_nhom,
                null === $existingGroup->monhoc_id ? null : (int)$existingGroup->monhoc_id
            )] = true;
        }

        $validGroups = [];
        $errors = [];

        foreach ($groups as $group) {
            $subjectId = $group['info']['monhoc_id'];
            $identityKey = $this->questionGroupIdentityKey(
                (string)$group['info']['ten_nhom'],
                null === $subjectId ? null : (int)$subjectId
            );

            if (isset($existingKeys[$identityKey])) {
                $errors[] = [
                    'row' => (int)$group['source_row'],
                    'reason' => 'Tên nhóm đã tồn tại trong môn học đã chọn.',
                ];

                continue;
            }

            $validGroups[] = $group;
        }

        return [$validGroups, $errors];
    }

    /**
     * Persist imported question groups and child questions.
     *
     * @param array $groups
     * @param string $createdBy
     *
     * @return array
     */
    public function importQuestionGroups(array $groups, string $createdBy): array
    {
        return DB::transaction(function () use ($groups, $createdBy): array {
            $groupCount = 0;
            $questionCount = 0;

            foreach ($groups as $group) {
                $groupId = DB::table('table_center_question_group')->insertGetId(array_merge(
                    $group['info'],
                    [
                        'created_by' => $createdBy,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                ));
                $groupCount++;

                foreach ($group['questions'] as $index => $question) {
                    DB::table('table_center_question_group_item')->insert([
                        'group_id' => $groupId,
                        'question_id' => null,
                        'loai_cau_hoi' => $question['loai_cau_hoi'],
                        'do_kho' => $question['do_kho'],
                        'noi_dung' => $question['noi_dung'],
                        'file_dinh_kem' => $question['file_dinh_kem'],
                        'dap_an' => json_encode([
                            'schema' => 'group_question_rich_v1',
                            'answers' => $question['answers'],
                            'dap_an_dung' => implode(',', $question['correct_letters']),
                            'giai_thich' => $question['giai_thich'],
                            'options_json' => null,
                            'pairs_json' => null,
                            'category_id' => $question['category_id'],
                        ], JSON_UNESCAPED_UNICODE),
                        'thu_tu' => $index,
                    ]);
                    $questionCount++;
                }
            }

            return [
                'group_count' => $groupCount,
                'question_count' => $questionCount,
                'errors' => [],
            ];
        });
    }

    /**
     * Build a stable identity key for a question group.
     *
     * @param string $name
     * @param int|null $subjectId
     *
     * @return string
     */
    private function questionGroupIdentityKey(string $name, ?int $subjectId): string
    {
        return ($subjectId ?? 0) . ':' . mb_strtolower(trim($name));
    }

    /**
     * Apply list filters.
     *
     * @param Builder $query
     * @param array $filters
     *
     * @return void
     */
    private function applyListFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['monhoc_id'])) {
            $query->where('qb.monhoc_id', (int)$filters['monhoc_id']);
        }

        if (!empty($filters['category_id'])) {
            $query->where('qb.category_id', (int)$filters['category_id']);
        }

        if (!empty($filters['loai'])) {
            $query->where('qb.loai', $filters['loai']);
        }

        if (!empty($filters['do_kho'])) {
            $query->where('qb.do_kho', $filters['do_kho']);
        }

        if (!empty($filters['chuong'])) {
            $query->where('qb.chuong', 'like', '%' . trim((string)$filters['chuong']) . '%');
        }

        if (!empty($filters['tag'])) {
            $query->where('qb.tag', 'like', '%' . trim((string)$filters['tag']) . '%');
        }

        if (!empty($filters['q'])) {
            $keyword = trim((string)$filters['q']);
            $query->where(function (Builder $subQuery) use ($keyword) {
                $subQuery->where('qb.noi_dung', 'like', '%' . $keyword . '%')
                    ->orWhere('qb.tag', 'like', '%' . $keyword . '%')
                    ->orWhere('qb.giai_thich', 'like', '%' . $keyword . '%')
                    ->orWhere('qb.mo_ta', 'like', '%' . $keyword . '%');
            });
        }

        if (array_key_exists(CenterQuestionBankConstants::FILTER_PARAM_ACCESS, $filters)
            && null !== $filters[CenterQuestionBankConstants::FILTER_PARAM_ACCESS]
            && '' !== $filters[CenterQuestionBankConstants::FILTER_PARAM_ACCESS]
        ) {
            $query->where(
                'qb.is_public',
                (int)$filters[CenterQuestionBankConstants::FILTER_PARAM_ACCESS]
            );
        }

        if (!empty($filters['trang_thai'])) {
            $query->where('qb.trang_thai', $filters['trang_thai']);
        }
    }

    /**
     * Apply sort for question bank list.
     *
     * @param Builder $query
     * @param array $filters
     *
     * @return void
     */
    private function applyListSort(Builder $query, array $filters): void
    {
        $sort = $filters[CenterQuestionBankConstants::FILTER_PARAM_SORT]
            ?? CenterQuestionBankConstants::DEFAULT_SORT;

        if (CenterQuestionBankConstants::SORT_OLDEST === $sort) {
            $query->orderBy('qb.id');

            return;
        }

        $query->orderByDesc('qb.id');
    }

    /**
     * Prefix question columns with a table alias.
     *
     * @param string $alias
     *
     * @return array
     */
    private function prefixedQuestionColumns(string $alias): array
    {
        return array_map(
            static fn (string $column) => $alias . '.' . $column,
            CenterQuestionBankConstants::QUESTION_COLUMNS
        );
    }
}
